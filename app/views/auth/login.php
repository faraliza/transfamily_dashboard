<?php
$err = Session::flash('error');
$ok  = Session::flash('success');
?>
<main class="auth-wrap">
  <div class="card auth-card">
    <div class="auth-logo"><img src="<?= asset('img/logo.jpg') ?>" alt="Logo Trans Family"></div>
    <h1>Masuk</h1>
    <p class="muted mb-3">Trans Family Content Planner</p>

    <?php if ($err): ?><div class="alert alert-danger glass-alert" role="alert"><?= e($err) ?></div><?php endif; ?>
    <?php if ($ok): ?><div class="alert alert-success glass-alert" role="status"><?= e($ok) ?></div><?php endif; ?>

    <form method="post" action="<?= url('auth/login') ?>" id="loginForm" novalidate>
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input class="form-control" type="text" id="username" name="username" value="<?= e(old('username')) ?>" autocomplete="username" autocapitalize="none" required autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <div class="input-group">
          <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required>
          <button class="eye" type="button" id="togglePw" aria-label="Tampilkan password" aria-pressed="false">
            <span class="eye-show"><?= icon('eye', 20) ?></span>
            <span class="eye-hide" hidden><?= icon('eyeoff', 20) ?></span>
          </button>
        </div>
      </div>
      <button class="tbtn primary w-100" type="submit">Masuk</button>
    </form>
  </div>
</main>
