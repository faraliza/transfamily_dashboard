/* PLANNER.JS: seret kartu konten ke hari lain untuk memindahkan jadwal (HTML5 drag and drop + fetch).
   Catatan: seret-lepas tidak tersedia di layar sentuh; di HP gunakan tombol Edit untuk mengganti tanggal. */
(function () {
  'use strict';
  var board = document.getElementById('board');
  if (!board) return;
  var url = board.getAttribute('data-move-url'), dragging = null, origin = null;

  function updateEmpty() {
    Array.prototype.forEach.call(board.querySelectorAll('.slot'), function (s) {
      var empty = s.querySelector('.slot-empty');
      if (empty) empty.hidden = s.querySelectorAll('.pcard').length > 0;
    });
  }

  board.addEventListener('dragstart', function (e) {
    var c = e.target.closest('.pcard'); if (!c) return;
    dragging = c; origin = { slot: c.parentElement, next: c.nextElementSibling };
    c.classList.add('dragging'); e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', c.getAttribute('data-id'));
  });
  board.addEventListener('dragend', function () {
    if (dragging) dragging.classList.remove('dragging');
    Array.prototype.forEach.call(board.querySelectorAll('.slot.over'), function (s) { s.classList.remove('over'); });
    dragging = null;
  });
  board.addEventListener('dragover', function (e) {
    var s = e.target.closest('.slot'); if (!s || !dragging) return;
    e.preventDefault(); e.dataTransfer.dropEffect = 'move';
    Array.prototype.forEach.call(board.querySelectorAll('.slot.over'), function (x) { if (x !== s) x.classList.remove('over'); });
    s.classList.add('over');
  });
  board.addEventListener('drop', function (e) {
    var s = e.target.closest('.slot'); if (!s || !dragging) return;
    e.preventDefault(); s.classList.remove('over');
    if (s === origin.slot) return;
    var card = dragging, from = origin;
    s.insertBefore(card, s.querySelector('.slot-empty')); updateEmpty();

    var fd = new FormData();
    fd.append('_token', window.APP.token); fd.append('id', card.getAttribute('data-id')); fd.append('date', s.getAttribute('data-date'));
    fetch(url, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'fetch' } })
      .then(function (r) { return r.json(); })
      .then(function (j) { if (!j.ok) throw new Error(j.message || 'gagal'); window.toast('Jadwal dipindahkan'); })
      .catch(function (err) {
        // gagal: kembalikan kartu ke tempat semula
        var ref = from.next && from.next.parentElement === from.slot ? from.next : from.slot.querySelector('.slot-empty');
        from.slot.insertBefore(card, ref); updateEmpty();
        window.toast('Gagal memindahkan: ' + (err.message || ''));
      });
  });
})();
