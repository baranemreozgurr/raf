(function () {
  // Mobil menü
  var t = document.querySelector('.nav-toggle'), n = document.getElementById('nav');
  if (t && n) t.addEventListener('click', function () {
    var o = n.classList.toggle('open'); t.setAttribute('aria-expanded', o);
  });

  // Slider
  var slides = document.querySelectorAll('.slide'), dots = document.querySelectorAll('.dots button'), i = 0, timer;
  function go(k) {
    slides[i].classList.remove('on'); if (dots[i]) dots[i].classList.remove('on');
    i = (k + slides.length) % slides.length;
    slides[i].classList.add('on'); if (dots[i]) dots[i].classList.add('on');
  }
  if (slides.length > 1) {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var start = function () { if (!reduce) timer = setInterval(function () { go(i + 1); }, 6000); };
    dots.forEach(function (d, k) { d.addEventListener('click', function () { clearInterval(timer); go(k); start(); }); });
    start();
  }

  // Galeri büyütme
  document.querySelectorAll('[data-lightbox]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      var o = document.createElement('div'); o.className = 'lb';
      o.innerHTML = '<img alt="">'; o.firstChild.src = a.href;
      var close = function () { o.remove(); document.removeEventListener('keydown', esc); };
      var esc = function (ev) { if (ev.key === 'Escape') close(); };
      o.addEventListener('click', close); document.addEventListener('keydown', esc);
      document.body.appendChild(o);
    });
  });
})();
