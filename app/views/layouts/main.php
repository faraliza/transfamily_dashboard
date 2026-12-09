<?php
/** LAYOUT utama (setelah login): sidebar kaca, top bar, tab bar HP, dan area isi halaman. */
$user     = Auth::user();
$flashOk  = Session::flash('success');
$flashErr = Session::flash('error');
$splash   = Session::flash('splash');
$active   = $active ?? '';
$scripts  = $scripts ?? [];
$nav = [
    ['dashboard',       'dashboard', 'Dashboard',      'grid'],
    ['planner',         'planner',   'Planner 7 Hari', 'calendar'],
    ['contents',        'contents',  'Daftar Konten',  'list'],
    ['contents/create', 'create',    'Tambah Konten',  'plus'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e(($title ?? 'Dashboard') . ' · ' . Config::get('app_name')) ?></title>
<link rel="icon" href="<?= asset('img/logo.jpg') ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= asset('css/base.css') ?>">
<link rel="stylesheet" href="<?= asset('css/layout.css') ?>">
<link rel="stylesheet" href="<?= asset('css/components.css') ?>">
<link rel="stylesheet" href="<?= asset('css/glass.css') ?>">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body<?= $splash ? ' data-splash="1"' : '' ?>>
<div class="bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i><i class="b3"></i><i class="b4"></i></div>
<?php if ($splash): ?>
<div id="splash" aria-hidden="true"><div class="sp-in"><img src="<?= asset('img/logo.jpg') ?>" alt=""><b>TRANS FAMILY</b><small>BAKERY &amp; CAKE · CONTENT PLANNER</small><i class="sp-bar"></i></div></div>
<?php endif; ?>

<div class="app">
  <!-- Sidebar kaca (laptop) -->
  <aside class="side" aria-label="Menu utama">
    <div class="brand"><img src="<?= asset('img/logo.jpg') ?>" alt="Logo Trans Family"><div><b>Trans Family</b><span>Content planner</span></div></div>
    <a class="side-add" href="<?= url('contents/create') ?>"><?= icon('plus', 18) ?> Tambah konten</a>
    <nav class="nav">
      <h4>Menu</h4>
      <?php foreach ($nav as [$route, $key, $label, $ico]): ?>
        <a href="<?= url($route) ?>"<?= $active === $key ? ' class="on"' : '' ?>><?= icon($ico, 19) ?> <?= e($label) ?></a>
      <?php endforeach; ?>
      <h4>Akun</h4>
      <form method="post" action="<?= url('auth/logout') ?>"><?= csrf_field() ?><button type="submit"><?= icon('logout', 19) ?> Keluar</button></form>
    </nav>
    <div class="side-user"><img src="<?= asset('img/logo.jpg') ?>" alt=""><div><b><?= e($user['name']) ?></b><span>@<?= e($user['username']) ?></span></div></div>
  </aside>

  <div class="content">
    <!-- Top bar (HP dan tablet) -->
    <header class="topbar">
      <div class="brand"><img src="<?= asset('img/logo.jpg') ?>" alt="Logo Trans Family"><div><b>Trans Family</b><span>Content Planner</span></div></div>
    </header>

    <main>
      <?php if ($flashOk): ?><div class="alert alert-success glass-alert" role="status"><?= e($flashOk) ?></div><?php endif; ?>
      <?php if ($flashErr): ?><div class="alert alert-danger glass-alert" role="alert"><?= e($flashErr) ?></div><?php endif; ?>
      <?= $content ?>
    </main>
  </div>

  <!-- Tab bar (HP dan tablet) -->
  <nav class="tabbar" aria-label="Menu">
    <a href="<?= url('dashboard') ?>"<?= $active === 'dashboard' ? ' class="on"' : '' ?>><?= icon('grid', 22) ?>Dashboard</a>
    <a href="<?= url('planner') ?>"<?= $active === 'planner' ? ' class="on"' : '' ?>><?= icon('calendar', 22) ?>Planner</a>
    <a class="fab" href="<?= url('contents/create') ?>" aria-label="Tambah konten"><i><?= icon('plus', 24) ?></i></a>
    <a href="<?= url('contents') ?>"<?= $active === 'contents' ? ' class="on"' : '' ?>><?= icon('list', 22) ?>Konten</a>
    <form method="post" action="<?= url('auth/logout') ?>"><?= csrf_field() ?><button type="submit"><?= icon('logout', 22) ?>Keluar</button></form>
  </nav>
</div>

<div id="toast" role="status"></div>
<script>window.APP = { token: <?= json_encode(Csrf::token()) ?>, statusUrl: <?= json_encode(url('contents/status')) ?> };</script>
<script src="<?= asset('js/app.js') ?>"></script>
<?php foreach ($scripts as $s): ?><script src="<?= asset('js/' . $s) ?>"></script>
<?php endforeach; ?>
</body>
</html>
