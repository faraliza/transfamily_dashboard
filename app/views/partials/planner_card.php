<?php
/** Kartu konten kecil di papan planner. Butuh variabel $c. */
$copyText = trim(caption_text($c['caption']) . "\n\n" . $c['hashtags']);
?>
<article class="pcard" draggable="true" data-id="<?= (int) $c['id'] ?>">
  <div class="pc-top"><span class="time"><?= e(date('H:i', strtotime($c['scheduled_at']))) ?></span><span class="chip <?= status_class($c['status']) ?>"><?= e($c['status']) ?></span></div>
  <a class="pc-title" href="<?= url('contents/show', ['id' => $c['id']]) ?>"><?= e($c['title']) ?></a>
  <div class="pc-meta"><?= icon(platform_icon($c['platform']), 14) ?> <?= e($c['platform']) ?></div>
  <?php if (trim(strip_tags((string) $c['caption'])) !== ''): ?><p class="pc-cap"><?= e(excerpt($c['caption'], 80)) ?></p><?php endif; ?>
  <?php if ($c['hashtags'] !== ''): ?><p class="pc-tags"><?= e($c['hashtags']) ?></p><?php endif; ?>
  <div class="pc-act">
    <button type="button" class="tbtn sm" data-copy="<?= e($copyText) ?>"><?= icon('copy', 14) ?> Salin</button>
    <a class="tbtn sm" href="<?= url('contents/edit', ['id' => $c['id']]) ?>"><?= icon('edit', 14) ?> Edit</a>
  </div>
</article>
