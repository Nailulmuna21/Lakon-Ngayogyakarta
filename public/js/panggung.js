/* Lakon Ngayogyakarta — interaksi panggung (tanpa dependensi) */
(function () {
  'use strict';
  var doc = document.documentElement;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ---- 1. Tirai: buka saat masuk, tutup saat pindah halaman ---- */
  function bukaTirai() {
    void doc.offsetWidth;
    doc.classList.remove('tirai-awal');
    setTimeout(function () { doc.classList.remove('tirai-tutup'); }, 120);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', bukaTirai); else bukaTirai();

  window.addEventListener('pageshow', function (e) {
    if (e.persisted) { doc.classList.remove('tirai-awal', 'tirai-tutup'); }
  });

  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    if (a.target && a.target !== '_self') return;
    if (a.hasAttribute('download') || a.hasAttribute('data-tanpa-tirai')) return;
    var url;
    try { url = new URL(a.href, location.href); } catch (_) { return; }
    if (url.origin !== location.origin) return;
    if (url.pathname === location.pathname && url.search === location.search) return; // anchor/hash di halaman sama
    if (reduce) return;
    e.preventDefault();
    doc.classList.add('tirai-tutup');
    setTimeout(function () { location.href = url.href; }, 720);
  });

  /* ---- 2. Navigasi ---- */
  var nav = $('.nav');
  function onScroll() { if (nav) nav.classList.toggle('solid', window.scrollY > 24); }
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  var tog = $('.nav-toggle'), links = $('.nav-links');
  if (tog && links) {
    tog.addEventListener('click', function () {
      var buka = links.classList.toggle('buka');
      tog.setAttribute('aria-expanded', buka ? 'true' : 'false');
    });
  }

  /* ---- 3. Reveal saat scroll ---- */
  var rev = $$('.reveal');
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (ents) {
      ents.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('masuk'); io.unobserve(en.target); } });
    }, { threshold: .12, rootMargin: '0px 0px -6% 0px' });
    rev.forEach(function (el) { io.observe(el); });
  } else { rev.forEach(function (el) { el.classList.add('masuk'); }); }

  /* ---- 4. Judul hero: huruf muncul satu-satu ---- */
  var judul = $('[data-huruf]');
  if (judul) {
    var teks = judul.getAttribute('data-huruf'), n = 0, html = '';
    teks.split(' ').forEach(function (kata, i) {
      html += '<span class="kata">';
      kata.split('').forEach(function (h) {
        html += '<span class="huruf" style="animation-delay:' + (0.85 + n * 0.055).toFixed(3) + 's">' + h + '</span>'; n++;
      });
      html += '</span>' + (i < teks.split(' ').length - 1 ? ' ' : '');
    });
    judul.innerHTML = html;
    judul.setAttribute('aria-label', teks);
  }

  /* ---- 5. Sorot lampu mengikuti kursor ---- */
  var hero = $('.hero');
  if (hero && !reduce) {
    hero.addEventListener('pointermove', function (e) {
      var r = hero.getBoundingClientRect();
      hero.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 100).toFixed(1) + '%');
      hero.style.setProperty('--my', ((e.clientY - r.top) / r.height * 100).toFixed(1) + '%');
    });
  }

  /* ---- 6. Debu emas di udara panggung ---- */
  var cv = $('#debu');
  if (cv && cv.getContext && !reduce) {
    var cx = cv.getContext('2d'), W = 0, H = 0, P = [], jalan = true;
    var resize = function () { W = cv.width = cv.offsetWidth; H = cv.height = cv.offsetHeight; };
    resize(); window.addEventListener('resize', resize);
    var jml = Math.min(70, Math.round(window.innerWidth / 18));
    for (var i = 0; i < jml; i++) P.push({ x: Math.random() * W, y: Math.random() * H, r: Math.random() * 1.8 + .4, v: Math.random() * .35 + .08, a: Math.random() * Math.PI * 2 });
    (function gambar() {
      if (jalan) {
        cx.clearRect(0, 0, W, H);
        P.forEach(function (p) {
          p.y -= p.v; p.a += .02; p.x += Math.sin(p.a) * .25;
          if (p.y < -5) { p.y = H + 5; p.x = Math.random() * W; }
          cx.beginPath(); cx.arc(p.x, p.y, p.r, 0, 6.283);
          cx.fillStyle = 'rgba(246,226,166,' + (0.25 + 0.35 * Math.abs(Math.sin(p.a))).toFixed(2) + ')'; cx.fill();
        });
      }
      requestAnimationFrame(gambar);
    })();
    document.addEventListener('visibilitychange', function () { jalan = !document.hidden; });
  }

  /* ---- 7. Kartu miring 3D ---- */
  if (!reduce && window.matchMedia('(hover: hover)').matches) {
    $$('[data-tilt]').forEach(function (el) {
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        el.style.transform = 'perspective(900px) rotateX(' + (-y * 7).toFixed(2) + 'deg) rotateY(' + (x * 9).toFixed(2) + 'deg) translateY(-4px)';
      });
      el.addEventListener('pointerleave', function () { el.style.transform = ''; });
    });
  }

  /* ---- 8. Penunjuk babak (scroll-spy) ---- */
  var dots = $$('.babak-nav a');
  if (dots.length && 'IntersectionObserver' in window) {
    var peta = {};
    dots.forEach(function (d) { peta[d.getAttribute('href').slice(1)] = d; });
    var spy = new IntersectionObserver(function (ents) {
      ents.forEach(function (en) {
        if (en.isIntersecting) { dots.forEach(function (d) { d.classList.remove('aktif'); }); var d = peta[en.target.id]; if (d) d.classList.add('aktif'); }
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    Object.keys(peta).forEach(function (id) { var s = document.getElementById(id); if (s) spy.observe(s); });
  }

  /* ---- 9. Hitung naik ---- */
  $$('[data-hitung]').forEach(function (el) {
    var akhir = parseInt(el.getAttribute('data-hitung'), 10) || 0;
    if (reduce || !('IntersectionObserver' in window)) { el.textContent = akhir; return; }
    var o = new IntersectionObserver(function (ents) {
      if (!ents[0].isIntersecting) return; o.disconnect();
      var t0 = performance.now();
      (function step(t) { var k = Math.min(1, (t - t0) / 1400); el.textContent = Math.round(akhir * (1 - Math.pow(1 - k, 3))); if (k < 1) requestAnimationFrame(step); })(t0);
    }); o.observe(el);
  });

  /* ---- 10. Tiket Pertunjukan (favorit) tanpa muat ulang ---- */
  var csrf = $('meta[name="csrf-token"]');
  function setLencana(n) { $$('[data-jumlah-tiket]').forEach(function (b) { b.textContent = n; b.style.display = n > 0 ? '' : 'none'; }); }
  window.lakonLencana = setLencana;
  document.addEventListener('submit', function (e) {
    var f = e.target.closest && e.target.closest('form[data-tiket]');
    if (!f || !window.fetch) return;
    e.preventDefault();
    var btn = $('.btn-tiket', f);
    fetch(f.action, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf ? csrf.content : '', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
      .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
      .then(function (d) {
        btn.classList.toggle('aktif', d.ada); btn.setAttribute('aria-pressed', d.ada ? 'true' : 'false');
        var tx = $('.tx', btn); if (tx) tx.textContent = d.ada ? 'Di Tiketmu' : 'Simpan Tiket';
        setLencana(d.jumlah);
      })
      .catch(function () { f.submit(); });
  });
})();
