/* APP.JS: fungsi umum semua halaman: layar pembuka, animasi, salin teks, ubah status, konfirmasi hapus. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduced = function () { return window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches; };

  /* ---- Notifikasi kecil ---- */
  var toastTimer;
  window.toast = function (msg) {
    var t = $('#toast'); if (!t) return;
    t.textContent = msg; t.classList.add('show');
    clearTimeout(toastTimer); toastTimer = setTimeout(function () { t.classList.remove('show'); }, 2200);
  };

  /* ---- Salin teks (tombol dengan atribut data-copy) ---- */
  function fallbackCopy(text) {
    var ta = document.createElement('textarea');
    ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta); ta.select();
    var ok = false; try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
    ta.remove(); return ok;
  }
  function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) {
      return navigator.clipboard.writeText(text).then(function () { return true; }, function () { return fallbackCopy(text); });
    }
    return Promise.resolve(fallbackCopy(text));
  }
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-copy]'); if (!b) return;
    copyText(b.getAttribute('data-copy')).then(function (ok) { window.toast(ok ? 'Berhasil disalin' : 'Gagal menyalin'); });
  });

  /* ---- Konfirmasi sebelum hapus (form dengan atribut data-confirm) ---- */
  document.addEventListener('submit', function (e) {
    var f = e.target, msg = f.getAttribute && f.getAttribute('data-confirm');
    if (msg && !window.confirm(msg)) e.preventDefault();
  });

  /* ---- Ubah status cepat (select dengan atribut data-status-select) ---- */
  $$('[data-status-select]').forEach(function (sel) {
    sel.addEventListener('change', function () {
      var fd = new FormData();
      fd.append('_token', window.APP.token); fd.append('id', sel.getAttribute('data-id')); fd.append('status', sel.value);
      fetch(window.APP.statusUrl, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'fetch' } })
        .then(function (r) { return r.json(); })
        .then(function (j) { window.toast(j.ok ? 'Status diperbarui' : (j.message || 'Gagal memperbarui')); })
        .catch(function () { window.toast('Tidak bisa terhubung ke server'); });
    });
  });

  /* ---- Pesan peringatan hilang sendiri ---- */
  $$('.glass-alert').forEach(function (a) {
    setTimeout(function () { a.style.transition = 'opacity .6s'; a.style.opacity = '0'; setTimeout(function () { a.remove(); }, 700); }, 6000);
  });

  /* ---- Animasi: kartu muncul saat terlihat, angka berhitung naik ---- */
  function reveal() {
    if (reduced() || !('IntersectionObserver' in window)) return;
    var els = $$('.hero,.card'); els.forEach(function (e) { e.classList.add('rv'); });
    var io = new IntersectionObserver(function (entries) {
      entries.filter(function (x) { return x.isIntersecting; }).forEach(function (x, i) {
        var t = x.target, d = i * 90; io.unobserve(t); t.style.transitionDelay = d + 'ms'; t.classList.add('in');
        setTimeout(function () { t.classList.remove('rv', 'in'); t.style.transitionDelay = ''; }, 1700 + d);
      });
    }, { threshold: 0.06 });
    els.forEach(function (e) { io.observe(e); });
  }
  function countUp() {
    if (reduced()) return;
    var nf = new Intl.NumberFormat('id-ID');
    $$('.kpi b, .hero-stats b, .ring-c b').forEach(function (el) {
      var node = el.firstChild && el.firstChild.nodeType === 3 ? el.firstChild : null; if (!node) return;
      var m = node.nodeValue.match(/^(\D*?)([\d.]+)(%?)(\D*)$/); if (!m) return;
      var dec = m[3] === '%' && /^\d+\.\d$/.test(m[2]);
      var end = dec ? parseFloat(m[2]) : parseInt(m[2].replace(/\./g, ''), 10);
      if (!isFinite(end) || end === 0) return;
      var fmt = function (v) { return m[1] + (dec ? v.toFixed(1) : nf.format(Math.round(v))) + m[3] + m[4]; };
      var t0 = performance.now(), dur = 1300;
      var tick = function (now) {
        var p = Math.min(1, (now - t0) / dur), e = 1 - Math.pow(1 - p, 3);
        node.nodeValue = fmt(end * e); if (p < 1) requestAnimationFrame(tick);
      };
      node.nodeValue = fmt(0); requestAnimationFrame(tick);
    });
  }
  function intro() {
    if (document.body.classList.contains('auth-page')) return;
    var sp = $('#splash');
    if (!sp || reduced()) { if (sp) sp.remove(); reveal(); countUp(); return; }
    document.body.classList.add('loading');
    setTimeout(function () {
      sp.classList.add('out'); document.body.classList.remove('loading'); reveal(); countUp();
      setTimeout(function () { sp.remove(); }, 900);
    }, 2000);
  }
  intro();
})();
