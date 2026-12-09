<?php
declare(strict_types=1);

/**
 * FRONT CONTROLLER: semua permintaan masuk lewat file ini.
 * Alur MVC: index.php -> Router -> Controller -> Model (data) -> View (tampilan)
 */
define('BASE_PATH', dirname(__DIR__));

$config = require BASE_PATH . '/config/config.php';
date_default_timezone_set($config['timezone']);
ini_set('display_errors', $config['debug'] ? '1' : '0');
error_reporting(E_ALL);

// Autoload sederhana: cari class di app/core, app/controllers, app/models
spl_autoload_register(function (string $class): void {
    foreach (['core', 'controllers', 'models'] as $dir) {
        $file = BASE_PATH . "/app/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require BASE_PATH . '/app/core/helpers.php';

Config::load($config);
Session::start();
try {
    (new Router())->dispatch();
} catch (PDOException $e) {
    // Biasanya: MySQL belum menyala, database belum di-import, atau config.php salah
    http_response_code(500);
    echo '<!DOCTYPE html><meta charset="utf-8"><body style="font-family:system-ui;max-width:640px;margin:60px auto;padding:0 20px">';
    echo '<h2>Database belum siap</h2><p>Pastikan MySQL menyala, file <code>database/schema.sql</code> dan <code>seed.sql</code> sudah di-import, dan <code>config/config.php</code> sudah benar.</p>';
    if ($config['debug']) {
        echo '<pre style="background:#f4eee6;padding:12px;border-radius:8px;white-space:pre-wrap">' . htmlspecialchars($e->getMessage()) . '</pre>';
    }
    echo '</body>';
}
