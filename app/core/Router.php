<?php
/**
 * ROUTER: membaca ?r=... dari URL lalu memanggil Controller@method yang sesuai.
 * Contoh: index.php?r=contents/edit&id=3  ->  ContentController::edit()
 * Untuk menambah halaman baru, tambahkan satu baris di tabel $routes.
 */
class Router
{
    private array $routes = [
        'GET' => [
            'auth/login'      => ['AuthController', 'loginForm'],
            'dashboard'       => ['DashboardController', 'index'],
            'planner'         => ['PlannerController', 'index'],
            'contents'        => ['ContentController', 'index'],
            'contents/create' => ['ContentController', 'create'],
            'contents/edit'   => ['ContentController', 'edit'],
            'contents/show'   => ['ContentController', 'show'],
        ],
        'POST' => [
            'auth/login'      => ['AuthController', 'login'],
            'auth/logout'     => ['AuthController', 'logout'],
            'contents/store'  => ['ContentController', 'store'],
            'contents/update' => ['ContentController', 'update'],
            'contents/delete' => ['ContentController', 'delete'],
            'contents/status' => ['ContentController', 'status'],
            'planner/move'    => ['PlannerController', 'move'],
        ],
    ];

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] === 'POST' ? 'POST' : 'GET';
        $route  = isset($_GET['r']) && is_string($_GET['r']) ? trim($_GET['r'], '/') : 'dashboard';

        if (!isset($this->routes[$method][$route])) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Halaman tidak ditemukan'], Auth::check() ? 'layouts/main' : 'layouts/auth');
            return;
        }

        // Semua halaman wajib login, kecuali halaman login itu sendiri
        if ($route !== 'auth/login' && !Auth::check()) {
            Session::flash('error', 'Silakan login terlebih dahulu.');
            header('Location: ' . url('auth/login'));
            exit;
        }

        // Semua POST wajib membawa token CSRF yang benar
        if ($method === 'POST' && !Csrf::verify()) {
            http_response_code(419);
            if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'message' => 'Sesi kedaluwarsa. Muat ulang halaman.']);
            } else {
                Session::flash('error', 'Sesi kedaluwarsa. Silakan coba lagi.');
                header('Location: ' . url(Auth::check() ? 'dashboard' : 'auth/login'));
            }
            exit;
        }

        [$class, $action] = $this->routes[$method][$route];
        (new $class())->$action();
    }
}
