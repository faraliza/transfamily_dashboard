<?php
/** Kartu konten di halaman daftar. Butuh $c dan $bestId. */
$copyText = trim(caption_text($c['caption']) . "\n\n" . $c['hashtags']);
$ts = strtotime($c['scheduled_at']);
?>
<article class="card item">
  <div class="item-head">
    <div class="pico"><?= icon(platform_icon($c['platform']), 22) ?></div>
    <div class="grow">
      <div class="item-top"><h3><a href="<?= url('contents/show', ['id' => $c['id']]) ?>"><?= e($c['title']) ?></a></h3><span class="chip <?= status_class($c['status']) ?>"><?= e($c['status']) ?></span></div>
      <div class="tags">
        <span class="tag"><?= e($c['platform']) ?></span><span class="tag"><?= e($c['pillar']) ?></span>
        <span class="date"><?= e(dmy($c['scheduled_at'])) ?> · <?= date('H:i', $ts) ?></span>
        <?php if ((int) $c['id'] === (int) $bestId): ?><span class="hot"><?= icon('flame', 13) ?> Terlaris</span><?php endif; ?>
      </div>
      <?php if (trim(strip_tags((string) $c['caption'])) !== ''): ?><p class="note"><?= e(excerpt($c['caption'], 120)) ?></p><?php endif; ?>
      <?php if ($c['hashtags'] !== ''): ?><p class="hash-line"><?= e($c['hashtags']) ?></p><?php endif; ?>
    </div>
  </div>
  <div class="metrics">
    <div><b><?= fmt($c['views']) ?></b><small>Views</small></div>
    <div><b><?= fmt($c['likes']) ?></b><small>Like</small></div>
    <div><b><?= fmt($c['comments']) ?></b><small>Komentar</small></div>
    <div><b><?= e(engagement($c)) ?></b><small>Engagement</small></div>
  </div>
  <div class="actions">
    <a class="tbtn sm primary" href="<?= url('contents/show', ['id' => $c['id']]) ?>">Lihat</a>
    <button type="button" class="tbtn sm" data-copy="<?= e($copyText) ?>"><?= icon('copy', 15) ?> Salin</button>
    <a class="tbtn sm" href="<?= url('contents/edit', ['id' => $c['id']]) ?>">Edit</a>
    <form method="post" action="<?= url('contents/delete') ?>" data-confirm="Hapus konten ini?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><button type="submit" class="tbtn sm danger">Hapus</button></form>
  </div>
</article>
