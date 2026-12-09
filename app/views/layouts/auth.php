<?php /** LAYOUT halaman login (tanpa sidebar). */ $scripts = $scripts ?? []; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e(($title ?? 'Masuk') . ' · ' . Config::get('app_name')) ?></title>
<link rel="icon" href="<?= asset('img/logo.jpg') ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= asset('css/base.css') ?>">
<link rel="stylesheet" href="<?= asset('css/layout.css') ?>">
<link rel="stylesheet" href="<?= asset('css/components.css') ?>">
<link rel="stylesheet" href="<?= asset('css/glass.css') ?>">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="auth-page">
<div class="bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i><i class="b3"></i><i class="b4"></i></div>
<?= $content ?>
<script src="<?= asset('js/app.js') ?>"></script>
<script src="<?= asset('js/login.js') ?>"></script>
</body>
</html>
