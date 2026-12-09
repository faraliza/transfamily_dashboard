<?php
/** Form tambah / edit konten. $content = null saat menambah. */
$isEdit  = $content !== null;
$g       = fn(string $k, $d = '') => old($k, $isEdit ? ($content[$k] ?? $d) : $d);
$sdate   = old('scheduled_date', $isEdit ? substr($content['scheduled_at'], 0, 10) : $defaultDate);
$stime   = old('scheduled_time', $isEdit ? substr($content['scheduled_at'], 11, 5) : '09:00');
$caption = safe_html(old('caption', $isEdit ? ($content['caption'] ?? '') : ''));
$hashtags = (string) old('hashtags', $isEdit ? $content['hashtags'] : '');
?>
<header class="page-top">
  <div><h1><?= $isEdit ? 'Edit konten' : 'Tambah konten' ?></h1><p>Isi jadwal, caption, dan hashtag. Angka performa bisa diisi nanti setelah konten tayang.</p></div>
  <div class="planner-nav"><a class="tbtn glass" href="<?= $isEdit ? url('contents/show', ['id' => $content['id']]) : url('contents') ?>">Batal</a></div>
</header>

<form method="post" action="<?= url($isEdit ? 'contents/update' : 'contents/store') ?>" id="contentForm" novalidate>
  <?= csrf_field() ?>
  <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $content['id'] ?>"><?php endif; ?>

  <div class="row g-3">
    <div class="col-12 col-xl-8">
      <div class="card form-card">
        <h3 class="mb-3">Detail konten</h3>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label" for="title">Judul konten</label>
            <input class="form-control" id="title" name="title" maxlength="140" required value="<?= e($g('title')) ?>" placeholder="Contoh: Parcel Natal 2026, isi dan harga">
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label" for="platform">Platform</label>
            <select class="form-select" id="platform" name="platform"><?php foreach ($lists['platforms'] as $p): ?><option<?= $g('platform') === $p ? ' selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?></select>
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label" for="pillar">Pilar konten</label>
            <select class="form-select" id="pillar" name="pillar"><?php foreach ($lists['pillars'] as $p): ?><option<?= $g('pillar') === $p ? ' selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?></select>
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status"><?php foreach ($lists['statuses'] as $s): ?><option<?= $g('status', 'Ide') === $s ? ' selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select>
          </div>
          <div class="col-6 col-md-4">
            <label class="form-label" for="scheduled_date">Tanggal tayang</label>
            <input class="form-control" type="date" id="scheduled_date" name="scheduled_date" required value="<?= e($sdate) ?>">
          </div>
          <div class="col-6 col-md-4">
            <label class="form-label" for="scheduled_time">Jam tayang</label>
            <input class="form-control" type="time" id="scheduled_time" name="scheduled_time" required value="<?= e($stime) ?>">
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label" for="video_url">Link video (opsional)</label>
            <input class="form-control" type="url" id="video_url" name="video_url" placeholder="https://" value="<?= e($g('video_url')) ?>">
          </div>

          <div class="col-12">
            <label class="form-label" id="captionLabel">Caption</label>
            <div class="rte" id="rte">
              <div class="rte-bar" role="toolbar" aria-label="Format caption">
                <button type="button" data-cmd="bold" title="Tebal (Ctrl+B)"><b>B</b></button>
                <button type="button" data-cmd="italic" title="Miring (Ctrl+I)"><i>I</i></button>
                <button type="button" data-cmd="underline" title="Garis bawah (Ctrl+U)"><u>U</u></button>
                <button type="button" data-cmd="strikeThrough" title="Coret"><s>S</s></button>
                <span class="sep"></span>
                <button type="button" data-cmd="insertUnorderedList" title="Daftar poin">&bull; Poin</button>
                <button type="button" data-cmd="insertOrderedList" title="Daftar nomor">1. Nomor</button>
                <span class="sep"></span>
                <button type="button" data-emoji-toggle title="Sisipkan emoji">Emoji</button>
                <button type="button" data-cmd="removeFormat" title="Hapus format">Bersihkan</button>
              </div>
              <div class="emoji-pop" id="emojiPop" hidden></div>
              <div class="rte-area" id="rteArea" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="captionLabel" data-placeholder="Tulis caption di sini. Contoh: Parcel Natal sudah bisa dipesan! Pesan lewat WhatsApp ya."><?= $caption ?></div>
              <div class="rte-foot"><span id="capCount">0</span> / 2200 karakter</div>
            </div>
            <input type="hidden" name="caption" id="captionInput">
          </div>

          <div class="col-12">
            <label class="form-label" for="tagInput">Hashtag</label>
            <div class="tags-input" id="tagsBox">
              <span class="chips" id="tagChips"></span>
              <input type="text" id="tagInput" placeholder="Ketik hashtag, lalu tekan Enter atau spasi" autocomplete="off" autocapitalize="none">
            </div>
            <input type="hidden" name="hashtags" id="hashtagsInput" value="<?= e($hashtags) ?>">
            <div class="tag-suggest" id="tagSuggest"><span class="muted">Saran:</span>
              <?php foreach ($suggestions as $s): ?><button type="button" data-tag="<?= e($s) ?>">#<?= e($s) ?></button><?php endforeach; ?>
            </div>
            <div class="form-text" id="tagCount">0 hashtag</div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-xl-4">
      <div class="card form-card mb-3">
        <h3 class="mb-1">Performa</h3>
        <p class="sub mb-3">Isi setelah konten tayang. Boleh dikosongkan.</p>
        <div class="row g-2">
          <?php foreach ([['views', 'Views'], ['likes', 'Like'], ['comments', 'Komentar'], ['shares', 'Share'], ['saves', 'Save'], ['leads', 'Lead WhatsApp']] as [$f, $lb]): ?>
            <div class="col-6"><label class="form-label" for="<?= $f ?>"><?= $lb ?></label><input class="form-control" type="number" min="0" inputmode="numeric" id="<?= $f ?>" name="<?= $f ?>" value="<?= e($g($f, 0)) ?>"></div>
          <?php endforeach; ?>
          <div class="col-12"><label class="form-label" for="revenue">Revenue (Rp)</label><input class="form-control" type="number" min="0" inputmode="numeric" id="revenue" name="revenue" value="<?= e($g('revenue', 0)) ?>"></div>
        </div>
      </div>
      <div class="card form-card tips">
        <h3 class="mb-2">Tips caption</h3>
        <ul class="mb-0">
          <li>Kalimat pertama harus menarik, karena itu yang terlihat sebelum "selengkapnya".</li>
          <li>Tutup dengan ajakan, misalnya "Pesan lewat WhatsApp ya".</li>
          <li>Pakai 5 sampai 10 hashtag yang relevan.</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="form-bar">
    <a class="tbtn" href="<?= $isEdit ? url('contents/show', ['id' => $content['id']]) : url('contents') ?>">Batal</a>
    <button class="tbtn primary" type="submit"><?= $isEdit ? 'Simpan perubahan' : 'Simpan konten' ?></button>
  </div>
</form>
