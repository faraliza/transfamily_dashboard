<?php
/** @var array $days */
$todayYmd = date('Y-m-d');
?>
<header class="page-top">
  <div><h1>Planner 7 hari</h1><p><?= e(dmy($start)) ?> sampai <?= e(dmy($end)) ?> · seret kartu ke hari lain untuk memindahkan jadwal</p></div>
  <div class="planner-nav">
    <a class="tbtn glass" href="<?= url('planner', ['start' => $prev]) ?>" aria-label="7 hari sebelumnya">&lsaquo; Sebelumnya</a>
    <?php if (!$isToday): ?><a class="tbtn glass" href="<?= url('planner') ?>">Hari ini</a><?php endif; ?>
    <a class="tbtn glass" href="<?= url('planner', ['start' => $next]) ?>" aria-label="7 hari berikutnya">Berikutnya &rsaquo;</a>
    <a class="tbtn dark" href="<?= url('contents/create') ?>"><?= icon('plus', 17) ?> Tambah</a>
  </div>
</header>

<div class="board" id="board" data-move-url="<?= e(url('planner/move')) ?>">
  <?php foreach ($days as $d): $isT = $d['date'] === $todayYmd; ?>
    <section class="col-day card<?= $isT ? ' is-today' : '' ?>" id="d-<?= e($d['date']) ?>">
      <header>
        <div class="dd"><b><?= (int) date('j', strtotime($d['date'])) ?></b><span><strong><?= e(day_name($d['date'])) ?><?= $isT ? ' <em>Hari ini</em>' : '' ?></strong><small><?= e(month_name($d['date'])) ?></small></span></div>
        <a class="plus" href="<?= url('contents/create', ['date' => $d['date']]) ?>" title="Tambah konten di hari ini" aria-label="Tambah konten tanggal <?= e(dmy($d['date'])) ?>"><?= icon('plus', 18) ?></a>
      </header>
      <div class="slot" data-date="<?= e($d['date']) ?>">
        <?php foreach ($d['items'] as $c): include BASE_PATH . '/app/views/partials/planner_card.php'; endforeach; ?>
        <p class="slot-empty"<?= $d['items'] ? ' hidden' : '' ?>>Belum ada konten</p>
      </div>
    </section>
  <?php endforeach; ?>
</div>
