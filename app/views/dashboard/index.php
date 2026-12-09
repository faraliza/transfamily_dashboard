<?php
/** @var array $stats, $monthly, $days, $upcoming, $counts, $platforms, $topPlatforms, $statuses */
$user  = Auth::user();
$first = explode(' ', $user['name'])[0];
$today = date('Y-m-d');
$ser   = fn(string $k): array => array_column($monthly, $k);
$open  = $stats['total'] - $stats['published'];
$circ  = 2 * M_PI * 78;
$off   = $circ * (1 - $stats['pct'] / 100);
$angles = [-65, 25, 115, 205];
$todayItems = $days[0]['items'];
$stage  = ['#E8C9A0', '#F6C85F', '#F4A340', '#C97B2A', '#A0673F', '#5A2E1F'];
$platCol = ['#F4A340', '#5A2E1F', '#C98F56', '#A0673F', '#F6C85F', '#7A4B33', '#E8C9A0'];
$maxP = max(1, ...array_merge([1], $ser('planned')));
$kpis = [
    ['Total konten',  'film',  fmt($stats['total']),     'dari semua status',                       'planned', '', false],
    ['Sudah tayang',  'check', fmt($stats['published']), $stats['pct'] . '% dari total konten',     'published', '', true],
    ['Total views',   'eye',   fmt($stats['views']),     'engagement ' . $stats['eng'],             'views', '', true],
    ['Revenue',       'coin',  rupiah($stats['revenue']), fmt($stats['leads']) . ' lead WhatsApp',  'revenue', ' hl', true],
];
?>
<header class="page-top">
  <div><h1><?= e(greeting()) ?>, <?= e($first) ?></h1><p><?= e(day_name($today)) ?>, <?= (int) date('j') ?> <?= e(month_name($today)) ?> <?= date('Y') ?></p></div>
  <div class="top-btns">
    <a class="tbtn glass" href="<?= url('planner') ?>"><?= icon('calendar', 17) ?> Planner 7 hari</a>
    <a class="tbtn dark" href="<?= url('contents/create') ?>"><?= icon('plus', 17) ?> Tambah konten</a>
  </div>
</header>

<div class="row g-3 mb-3">
  <div class="col-12 col-xl-8">
    <div class="hero h-100">
      <div class="hero-txt">
        <span class="pill"><?= icon('clock', 14) ?> <?= (int) $open ?> konten belum tayang</span>
        <h2 class="hero-h">Ide hari ini, <em>konten laris</em> besok</h2>
        <p>Rencanakan konten, tulis caption dan hashtag, lalu pantau hasilnya di satu tempat.</p>
        <div class="hero-stats">
          <div><b><?= fmt($stats['published']) ?></b><small>sudah tayang</small></div>
          <div><b><?= fmt($stats['ideas']) ?></b><small>ide menunggu</small></div>
          <div><b><?= e($stats['eng']) ?></b><small>engagement</small></div>
        </div>
        <div class="hero-cta">
          <a class="tbtn white" href="<?= url('contents/create') ?>"><?= icon('bulb', 17) ?> Tambah konten</a>
          <a class="tbtn ghost-w" href="<?= url('planner') ?>">Lihat planner</a>
        </div>
      </div>
      <div class="ring" aria-hidden="true">
        <svg viewBox="0 0 200 200"><circle class="rt" cx="100" cy="100" r="78"/><circle class="rp" cx="100" cy="100" r="78" transform="rotate(-90 100 100)" style="stroke-dasharray:<?= round($circ, 1) ?>;stroke-dashoffset:<?= round($off, 1) ?>"/></svg>
        <div class="ring-c"><b><?= (int) $stats['pct'] ?>%</b><small>sudah tayang</small></div>
        <div class="orbit">
          <?php foreach ($topPlatforms as $i => $p): ?>
            <span class="orb" style="--a:<?= $angles[$i] ?>deg" title="<?= e($p) ?>"><i><?= icon(platform_icon($p), 17) ?></i></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-4">
    <div class="card week h-100">
      <div class="card-head">
        <div class="dayhead"><b><?= date('d') ?></b><span><strong><?= e(day_name($today)) ?></strong><small><?= e(month_name($today)) ?> <?= date('Y') ?> · <?= count($todayItems) ?> konten</small></span></div>
      </div>
      <div class="days">
        <?php foreach ($days as $i => $d): ?>
          <a class="day<?= $i === 0 ? ' sel' : '' ?>" href="<?= url('planner', ['start' => $today]) ?>#d-<?= e($d['date']) ?>" aria-label="<?= e(day_name($d['date'])) ?>, <?= count($d['items']) ?> konten">
            <small><?= e(day_short($d['date'])) ?></small><b><?= (int) date('j', strtotime($d['date'])) ?></b><i class="<?= $d['items'] ? 'dot' : '' ?>"></i>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="events">
        <?php foreach (array_slice($todayItems, 0, 3) as $c): ?>
          <a class="ev" href="<?= url('contents/show', ['id' => $c['id']]) ?>">
            <i style="background:<?= $c['status'] === 'Published' ? '#2F6B3A' : '#F4A340' ?>"></i>
            <span><b><?= e($c['title']) ?></b><small><?= e(date('H:i', strtotime($c['scheduled_at']))) ?> · <?= e($c['platform']) ?> · <?= e($c['status']) ?></small></span>
          </a>
        <?php endforeach; ?>
        <?php if (!$todayItems): ?><div class="ev-empty">Belum ada konten hari ini. <a href="<?= url('contents/create', ['date' => $today]) ?>">Tambah sekarang</a></div><?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <?php foreach ($kpis as [$label, $ico, $val, $sub, $key, $cls, $badge]): ?>
    <div class="col-12 col-sm-6 col-xl-3">
      <article class="card kpi h-100<?= $cls ?>">
        <div class="kpi-top"><i class="ico"><?= icon($ico, 18) ?></i><?= $badge ? change_badge($ser($key)) : '' ?></div>
        <b><?= e($val) ?></b><strong><?= e($label) ?></strong><small><?= e($sub) ?></small>
        <?= spark($ser($key)) ?>
      </article>
    </div>
  <?php endforeach; ?>
</div>

<div class="row g-3 mb-3">
  <div class="col-12 col-xl-7">
    <div class="card pipecard h-100">
      <h3>Alur produksi</h3><p class="sub">Dari ide sampai tayang. Ketuk satu tahap untuk melihat kontennya.</p>
      <div class="stripe" id="pipeStripe">
        <?php foreach ($statuses as $i => $s): if (!empty($counts[$s])): ?><i title="<?= e($s) ?>: <?= (int) $counts[$s] ?>" style="flex:<?= (int) $counts[$s] ?>;background:<?= $stage[$i] ?>"></i><?php endif; endforeach; ?>
      </div>
      <div class="pipe">
        <?php foreach ($statuses as $i => $s): ?>
          <a class="step" href="<?= url('contents', ['status' => $s]) ?>"><span><i style="background:<?= $stage[$i] ?>"></i><?= e($s) ?></span><b><?= (int) ($counts[$s] ?? 0) ?></b></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <div class="col-12 col-xl-5">
    <div class="card upcard h-100">
      <h3>Jadwal terdekat</h3><p class="sub">Konten yang belum tayang. Ketuk untuk membuka.</p>
      <div id="upcoming">
        <?php foreach ($upcoming as $c): $ts = strtotime($c['scheduled_at']); ?>
          <a class="up" href="<?= url('contents/show', ['id' => $c['id']]) ?>">
            <span class="dt"><b><?= date('j', $ts) ?></b><small><?= e(month_short(date('Y-m-d', $ts))) ?></small></span>
            <span class="tx"><b><?= e($c['title']) ?></b><small><?= icon(platform_icon($c['platform']), 14) ?> <?= e($c['platform']) ?> · <?= date('H:i', $ts) ?></small></span>
            <span class="chip <?= status_class($c['status']) ?>"><?= e($c['status']) ?></span>
          </a>
        <?php endforeach; ?>
        <?php if (!$upcoming): ?><div class="empty">Semua konten sudah tayang. Tambahkan ide baru.</div><?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-xl-7">
    <div class="card panel h-100">
      <h3>Rencana vs Published</h3><p class="sub">Jumlah konten per bulan</p>
      <?php if ($monthly): ?>
        <div class="mbars">
          <?php foreach ($monthly as $m): ?>
            <div class="mb">
              <div class="mb-bars">
                <i class="a" style="height:<?= max(4, round($m['planned'] / $maxP * 100)) ?>%"><em><?= (int) $m['planned'] ?></em></i>
                <i class="b" style="height:<?= $m['published'] > 0 ? max(4, round($m['published'] / $maxP * 100)) : 0 ?>%"><em><?= $m['published'] > 0 ? (int) $m['published'] : '' ?></em></i>
              </div>
              <small><?= e(month_short($m['ym'] . '-01')) ?> <?= e(substr($m['ym'], 2, 2)) ?></small>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="legend"><span><i style="background:#F4A340"></i>Rencana</span><span><i style="background:#5A2E1F"></i>Published</span></div>
      <?php else: ?><div class="empty">Belum ada data.</div><?php endif; ?>
    </div>
  </div>
  <div class="col-12 col-xl-5">
    <div class="card panel h-100">
      <h3>Views per platform</h3><p class="sub">Platform dengan views terbanyak</p>
      <?php $withViews = array_values(array_filter($platforms, fn($p) => (int) $p['views'] > 0)); $maxV = max(1, ...array_merge([1], array_map('intval', array_column($withViews, 'views')))); $totV = max(1, array_sum(array_column($withViews, 'views'))); ?>
      <?php foreach ($withViews as $i => $p): ?>
        <div class="hb">
          <div class="hb-top"><span><?= icon(platform_icon($p['platform']), 17) ?> <?= e($p['platform']) ?></span><b><?= fmt($p['views']) ?> <small><?= (int) round($p['views'] / $totV * 100) ?>%</small></b></div>
          <div class="track"><i style="width:<?= max(3, round($p['views'] / $maxV * 100)) ?>%;background:<?= $platCol[$i % count($platCol)] ?>"></i></div>
        </div>
      <?php endforeach; ?>
      <?php if (!$withViews): ?><div class="empty">Belum ada data views.</div><?php endif; ?>
    </div>
  </div>
</div>
