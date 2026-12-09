/* HASHTAGS.JS: input hashtag berbentuk chip. Ketik lalu Enter/spasi/koma; klik x untuk hapus.
   Nilai akhir disimpan di input tersembunyi "hashtags" (contoh: "#kuenatal #brownies"). */
(function () {
  'use strict';
  var box = document.getElementById('tagsBox');
  if (!box) return;
  var chips = document.getElementById('tagChips'), input = document.getElementById('tagInput'), hidden = document.getElementById('hashtagsInput'),
      count = document.getElementById('tagCount'), sugg = document.getElementById('tagSuggest');
  var MAX = 30, tags = [];

  function clean(s) { return s.replace(/^#+/, '').replace(/[^\p{L}\p{N}_]/gu, '').toLowerCase(); }

  function render() {
    chips.innerHTML = '';
    tags.forEach(function (t, i) {
      var s = document.createElement('span'); s.className = 'chip-tag'; s.textContent = '#' + t;
      var x = document.createElement('button'); x.type = 'button'; x.textContent = '×'; x.setAttribute('aria-label', 'Hapus hashtag ' + t);
      x.addEventListener('click', function (e) { e.stopPropagation(); tags.splice(i, 1); render(); input.focus(); });
      s.appendChild(x); chips.appendChild(s);
    });
    hidden.value = tags.map(function (t) { return '#' + t; }).join(' ');
    count.textContent = tags.length + ' hashtag' + (tags.length >= MAX ? ' (batas maksimal)' : '');
    Array.prototype.forEach.call(sugg.querySelectorAll('[data-tag]'), function (b) { b.classList.toggle('used', tags.indexOf(b.getAttribute('data-tag')) !== -1); });
  }

  function add(raw) {
    raw.split(/[\s,]+/).forEach(function (p) {
      var t = clean(p);
      if (t && tags.indexOf(t) === -1 && tags.length < MAX) tags.push(t);
    });
    render();
  }

  input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' || e.key === ' ' || e.key === ',') {
      if (input.value.trim() !== '') { e.preventDefault(); add(input.value); input.value = ''; }
      else if (e.key === 'Enter') e.preventDefault(); // Enter kosong jangan mengirim form
    } else if (e.key === 'Backspace' && input.value === '' && tags.length) { tags.pop(); render(); }
  });
  input.addEventListener('blur', function () { if (input.value.trim() !== '') { add(input.value); input.value = ''; } });
  input.addEventListener('paste', function (e) {
    var t = (e.clipboardData || window.clipboardData).getData('text');
    if (/[\s,#]/.test(t.trim())) { e.preventDefault(); add(t); }
  });
  sugg.addEventListener('click', function (e) {
    var b = e.target.closest('[data-tag]'); if (!b) return;
    var t = b.getAttribute('data-tag'), i = tags.indexOf(t);
    if (i >= 0) tags.splice(i, 1); else if (tags.length < MAX) tags.push(t);
    render();
  });
  box.addEventListener('click', function () { input.focus(); });

  add(hidden.value || '');
})();
