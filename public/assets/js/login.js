/* LOGIN.JS: tombol mata untuk melihat password + pemeriksaan isian kosong. */
(function () {
  'use strict';
  var pw = document.getElementById('password'), btn = document.getElementById('togglePw'), form = document.getElementById('loginForm');
  if (btn && pw) {
    btn.addEventListener('click', function () {
      var show = pw.type === 'password';
      pw.type = show ? 'text' : 'password';
      btn.setAttribute('aria-pressed', String(show));
      btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
      btn.querySelector('.eye-show').hidden = show;
      btn.querySelector('.eye-hide').hidden = !show;
      pw.focus();
    });
  }
  if (form) {
    form.addEventListener('submit', function (e) {
      var ok = true;
      [['username', true], ['password', false]].forEach(function (p) {
        var f = document.getElementById(p[0]); if (!f) return;
        var empty = (p[1] ? f.value.trim() : f.value) === '';
        f.classList.toggle('is-invalid', empty);
        if (empty) ok = false;
      });
      if (!ok) e.preventDefault();
    });
  }
})();
