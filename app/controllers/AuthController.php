<?php
/** CONTROLLER Auth: halaman login dan logout. */
class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
        }
        $this->view('auth/login', ['title' => 'Masuk'], 'layouts/auth');
    }

    public function login(): void
    {
        // Pembatasan percobaan: 5 kali salah -> dikunci 60 detik
        $now  = time();
        $lock = (int) Session::get('login_lock', 0);
        if ($lock > $now) {
            Session::flash('error', 'Terlalu banyak percobaan. Coba lagi dalam ' . ($lock - $now) . ' detik.');
            $this->redirect('auth/login');
        }

        $username = $this->post('username');
        $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

        try {
            $user = User::findByUsername($username);
        } catch (PDOException $e) {
            Session::flash('error', 'Tidak bisa terhubung ke database. Periksa config/config.php dan pastikan MySQL sudah berjalan.');
            $this->redirect('auth/login');
        }

        if ($user && password_verify($password, $user['password_hash'])) {
            Session::set('login_fail', 0);
            Auth::login($user);
            Session::flash('splash', 1);
            Session::flash('success', 'Selamat datang, ' . $user['name'] . '!');
            $this->redirect('dashboard');
        }

        $fails = (int) Session::get('login_fail', 0) + 1;
        Session::set('login_fail', $fails);
        if ($fails >= 5) {
            Session::set('login_lock', $now + 60);
            Session::set('login_fail', 0);
        }
        Session::flash('error', 'Username atau password salah.');
        Session::flash('old', ['username' => $username]);
        $this->redirect('auth/login');
    }

    public function logout(): void
    {
        Auth::logout();
        Session::flash('success', 'Anda sudah keluar.');
        $this->redirect('auth/login');
    }
}
