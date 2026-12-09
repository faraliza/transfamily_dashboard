/* EDITOR.JS: rich text editor ringan (tebal, miring, daftar, emoji) tanpa library.
   Isi editor disalin ke input tersembunyi "caption" sebelum form dikirim. PHP membersihkan HTML-nya lagi. */
(function () {
  'use strict';
  var area = document.getElementById('rteArea');
  if (!area) return;
  var input = document.getElementById('captionInput'), count = document.getElementById('capCount'),
      bar = document.querySelector('.rte-bar'), pop = document.getElementById('emojiPop'), form = document.getElementById('contentForm');
  var STATE_CMDS = ['bold', 'italic', 'underline', 'strikeThrough', 'insertUnorderedList', 'insertOrderedList'];
  var EMOJIS = ['🍰', '🎂', '🧁', '🍪', '🍩', '🍞', '🥐', '☕', '🎉', '✨', '❤️', '🔥', '👉', '📍', '📞', '🛒', '🎄', '🎁'];

  try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) { /* abaikan */ }

  function textLength() { return (area.innerText || '').replace(/\n$/, '').length; }

  function updateState() {
    Array.prototype.forEach.call(bar.querySelectorAll('[data-cmd]'), function (b) {
      var c = b.getAttribute('data-cmd');
      if (STATE_CMDS.indexOf(c) === -1) return;
      var on = false; try { on = document.queryCommandState(c); } catch (e) { on = false; }
      b.classList.toggle('on', on);
    });
  }

  function sync() {
    if (textLength() === 0 && area.querySelector('img') === null) area.innerHTML = ''; // agar placeholder muncul lagi
    input.value = area.innerHTML;
    var len = textLength();
    count.textContent = len;
    count.parentElement.classList.toggle('over', len > 2200);
  }

  // Toolbar: mousedown dicegah agar seleksi teks di editor tidak hilang
  bar.addEventListener('mousedown', function (e) { if (e.target.closest('button')) e.preventDefault(); });
  bar.addEventListener('click', function (e) {
    var cmd = e.target.closest('[data-cmd]');
    if (cmd) { area.focus(); document.execCommand(cmd.getAttribute('data-cmd'), false, null); sync(); updateState(); return; }
    if (e.target.closest('[data-emoji-toggle]')) pop.hidden = !pop.hidden;
  });

  // Daftar emoji
  EMOJIS.forEach(function (em) {
    var b = document.createElement('button'); b.type = 'button'; b.textContent = em; b.setAttribute('aria-label', 'Sisipkan ' + em);
    b.addEventListener('mousedown', function (e) { e.preventDefault(); });
    b.addEventListener('click', function () { area.focus(); document.execCommand('insertText', false, em); sync(); });
    pop.appendChild(b);
  });
  document.addEventListener('click', function (e) { if (!pop.hidden && !e.target.closest('.rte-bar') && !e.target.closest('#emojiPop')) pop.hidden = true; });

  // Tempel sebagai teks biasa agar format dari aplikasi lain tidak ikut
  area.addEventListener('paste', function (e) {
    e.preventDefault();
    var text = (e.clipboardData || window.clipboardData).getData('text/plain');
    document.execCommand('insertText', false, text);
  });
  area.addEventListener('input', function () { sync(); updateState(); });
  area.addEventListener('keyup', updateState);
  area.addEventListener('mouseup', updateState);
  if (form) form.addEventListener('submit', sync);
  sync();
})();
