<?php
/** Halaman detail konten: caption, hashtag, tombol salin, ubah status. */
$ts       = strtotime($c['scheduled_at']);
$copyAll  = trim(caption_text($c['caption']) . "\n\n" . $c['hashtags']);
$tags     = $c['hashtags'] !== '' ? explode(' ', $c['hashtags']) : [];
$hasCap   = trim(strip_tags((string) $c['caption'])) !== '';
?>
<header class="page-top">
  <div><h1><?= e($c['title']) ?></h1><p><?= e(day_name(date('Y-m-d', $ts))) ?>, <?= e(dmy($c['scheduled_at'])) ?> · <?= date('H:i', $ts) ?> · <?= e($c['platform']) ?></p></div>
  <div class="planner-nav">
    <a class="tbtn glass" href="<?= url('contents') ?>">Semua konten</a>
    <a class="tbtn dark" href="<?= url('contents/edit', ['id' => $c['id']]) ?>"><?= icon('edit', 17) ?> Edit</a>
  </div>
</header>

<div class="row g-3">
  <div class="col-12 col-xl-8">
    <div class="card form-card mb-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h3 class="m-0">Caption</h3>
        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="tbtn sm" data-copy="<?= e(caption_text($c['caption'])) ?>"><?= icon('copy', 15) ?> Salin caption</button>
          <button type="button" class="tbtn sm" data-copy="<?= e($c['hashtags']) ?>"><?= icon('copy', 15) ?> Salin hashtag</button>
          <button type="button" class="tbtn sm primary" data-copy="<?= e($copyAll) ?>"><?= icon('copy', 15) ?> Salin semuanya</button>
        </div>
      </div>
      <?php if ($hasCap): ?><div class="caption-view"><?= safe_html($c['caption']) ?></div>
      <?php else: ?><p class="muted mb-0">Caption belum ditulis. <a href="<?= url('contents/edit', ['id' => $c['id']]) ?>">Tulis sekarang</a></p><?php endif; ?>
      <?php if ($tags): ?>
        <div class="hash-chips mt-3"><?php foreach ($tags as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></div>
      <?php endif; ?>
    </div>

    <div class="card form-card">
      <h3 class="mb-3">Performa</h3>
      <div class="metrics metrics-6">
        <div><b><?= fmt($c['views']) ?></b><small>Views</small></div>
        <div><b><?= fmt($c['likes']) ?></b><small>Like</small></div>
        <div><b><?= fmt($c['comments']) ?></b><small>Komentar</small></div>
        <div><b><?= fmt($c['shares']) ?></b><small>Share</small></div>
        <div><b><?= fmt($c['saves']) ?></b><small>Save</small></div>
        <div><b><?= e(engagement($c)) ?></b><small>Engagement</small></div>
        <div><b><?= fmt($c['leads']) ?></b><small>Lead WhatsApp</small></div>
        <div><b><?= e(rupiah($c['revenue'])) ?></b><small>Revenue</small></div>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-4">
    <div class="card form-card mb-3">
      <h3 class="mb-3">Status</h3>
      <label class="form-label" for="statusSelect">Ubah status konten</label>
      <select class="form-select" id="statusSelect" data-status-select data-id="<?= (int) $c['id'] ?>">
        <?php foreach ($statuses as $s): ?><option<?= $c['status'] === $s ? ' selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
      </select>
      <p class="form-text mb-0">Perubahan tersimpan otomatis.</p>
      <hr>
      <dl class="info">
        <dt>Pilar konten</dt><dd><?= e($c['pillar']) ?></dd>
        <dt>Jadwal tayang</dt><dd><?= e(dmy($c['scheduled_at'])) ?>, <?= date('H:i', $ts) ?></dd>
        <dt>Link video</dt><dd><?php if ($c['video_url']): ?><a href="<?= e($c['video_url']) ?>" target="_blank" rel="noopener noreferrer"><?= icon('link', 15) ?> Buka video</a><?php else: ?><span class="muted">Belum ada</span><?php endif; ?></dd>
      </dl>
    </div>
    <div class="card form-card">
      <h3 class="mb-2">Hapus konten</h3>
      <p class="muted">Konten yang dihapus tidak bisa dikembalikan.</p>
      <form method="post" action="<?= url('contents/delete') ?>" data-confirm="Hapus konten ini?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><button type="submit" class="tbtn danger w-100"><?= icon('trash', 16) ?> Hapus konten</button></form>
    </div>
  </div>
</div>
