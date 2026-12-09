<?php /** @var array $items, $filters, $lists */ ?>
<header class="page-top">
  <div><h1>Daftar konten</h1><p><?= count($items) ?> konten<?= ($filters['q'] || $filters['platform'] || $filters['status']) ? ' (hasil saringan)' : '' ?></p></div>
  <div class="planner-nav"><a class="tbtn dark" href="<?= url('contents/create') ?>"><?= icon('plus', 17) ?> Tambah konten</a></div>
</header>

<form method="get" action="<?= e(base_url() . '/index.php') ?>" class="card filter-card mb-3">
  <input type="hidden" name="r" value="contents">
  <div class="row g-2">
    <div class="col-12 col-md-5"><input class="form-control" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Cari judul konten" aria-label="Cari judul"></div>
    <div class="col-6 col-md-3">
      <select class="form-select" name="platform" aria-label="Filter platform">
        <option value="">Semua platform</option>
        <?php foreach ($lists['platforms'] as $p): ?><option<?= $filters['platform'] === $p ? ' selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <select class="form-select" name="status" aria-label="Filter status">
        <option value="">Semua status</option>
        <?php foreach ($lists['statuses'] as $s): ?><option<?= $filters['status'] === $s ? ' selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-12 col-md-2 d-flex gap-2"><button class="tbtn primary flex-fill" type="submit">Cari</button><a class="tbtn flex-fill" href="<?= url('contents') ?>">Reset</a></div>
  </div>
</form>

<div class="list">
  <?php foreach ($items as $c): include BASE_PATH . '/app/views/partials/content_card.php'; endforeach; ?>
  <?php if (!$items): ?><div class="card empty">Belum ada konten. <a href="<?= url('contents/create') ?>">Tambah konten pertama</a></div><?php endif; ?>
</div>
