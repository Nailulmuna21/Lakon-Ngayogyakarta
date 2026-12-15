/* Lakon Ngayogyakarta — panggung tunggal: pilih lakon di sayap, langsung dipentaskan.
   Isi tiap babak dipecah otomatis menjadi beberapa halaman sesuai ukuran layar, jadi tidak perlu scroll. */
(function () {
  'use strict';
  var D = window.LAKON;
  if (!D) return;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s) { return document.querySelector(s); };
  var items = D.items || [];
  var ICON = D.ikon || {};
  var JUDUL = D.judul || document.title;
  var tiket = {};
  (D.tiket || []).forEach(function (k) { tiket[k] = true; });

  var pentas = $('#pentas'), sayap = $('#sayap'), daftar = $('#daftar');
  var st = { tab: 'hidangan', wilayah: '', q: '', cur: null, b: 0, p: 0, n: 1 };

  function el(tag, cls, txt) { var n = document.createElement(tag); if (cls) n.className = cls; if (txt != null) n.textContent = txt; return n; }
  function ikon(nama, cls) {
    var s = document.createElement('span'); s.className = 'ik-w' + (cls ? ' ' + cls : ''); s.setAttribute('aria-hidden', 'true');
    s.innerHTML = '<svg class="ik" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" focusable="false">' + (ICON[nama] || '') + '</svg>';
    return s;
  }
  function stagger(node, i, step) { node.style.animationDelay = (reduce ? 0 : i * step).toFixed(2) + 's'; return node; }
  function kunci(it) { return it.tipe + ':' + it.id; }
  function url(it) { return it.tipe + '/' + it.slug; }
  function jmlTiket() { return Object.keys(tiket).length; }
  function cari(tipe, slug) { for (var i = 0; i < items.length; i++) if (items[i].tipe === tipe && items[i].slug === slug) return items[i]; return null; }
  function tautan(href, teks) {
    var a = el('a', 'tautan', teks); a.href = href; a.target = '_blank'; a.rel = 'noopener'; a.setAttribute('data-tanpa-tirai', '');
    a.appendChild(ikon('luar', 'ik-kecil')); return a;
  }

  /* ---------- Sayap: daftar lakon ---------- */
  function terfilter() {
    var q = st.q.trim().toLowerCase();
    return items.filter(function (it) {
      if (st.tab === 'tiket' ? !tiket[kunci(it)] : it.tipe !== st.tab) return false;
      if (st.wilayah && it.wilayah_slug !== st.wilayah) return false;
      if (q && (it.nama + ' ' + it.tagline + ' ' + it.wilayah).toLowerCase().indexOf(q) === -1) return false;
      return true;
    });
  }

  function renderDaftar() {
    daftar.innerHTML = '';
    var list = terfilter();
    if (!list.length) {
      daftar.appendChild(el('div', 'sayap-kosong', st.tab === 'tiket' && !jmlTiket() ? (D.login ? 'Belum ada tiket. Pilih sebuah lakon, lalu tekan “Simpan Tiket”.' : 'Masuk dulu untuk melihat dan menyimpan tiketmu.') : 'Tidak ada lakon yang cocok.'));
      return;
    }
    list.forEach(function (it) {
      var b = el('button', 'baris' + (st.cur === it ? ' aktif' : '')); b.type = 'button'; b.setAttribute('role', 'listitem');
      b.appendChild(ikon(it.ik, 'em'));
      var t = el('span', 'baris-teks'); t.appendChild(el('b', '', it.nama)); t.appendChild(el('small', '', it.wilayah + ' · ' + it.tagline)); b.appendChild(t);
      if (tiket[kunci(it)]) b.appendChild(ikon('tiket', 'tk'));
      b.addEventListener('click', function () { pilih(it); });
      daftar.appendChild(b);
    });
  }

  function setTab(t) {
    st.tab = t;
    document.querySelectorAll('.tab-bar button').forEach(function (b) { b.classList.toggle('aktif', b.getAttribute('data-tab') === t); });
    renderDaftar();
  }
  function bukaSayap(buka) { sayap.classList.toggle('buka', buka); }

  /* ---------- Panggung ---------- */
  function ganti(fn) {
    if (reduce || !pentas.classList.contains('siap')) { fn(); return; }
    pentas.classList.add('tutup');
    setTimeout(function () { fn(); void pentas.offsetWidth; pentas.classList.remove('tutup'); }, 500);
  }

  function pilih(it) {
    bukaSayap(false);
    var h = '#' + url(it);
    if (location.hash === h) tampil(it, true); else location.hash = h;
  }

  function pembuka(animasi) {
    var f = function () {
      st.cur = null; stopVideo();
      $('#adegan-isi').hidden = true; $('#adegan-pembuka').hidden = false;
      pentas.style.setProperty('--ac', '#d9b25f'); $('#latar').innerHTML = '';
      document.title = JUDUL;
      renderDaftar();
    };
    animasi ? ganti(f) : f();
  }

  function tampil(it, animasi) {
    var f = function () {
      stopVideo();
      st.cur = it; st.b = 0; st.p = 0;
      $('#adegan-pembuka').hidden = true; $('#adegan-isi').hidden = false;
      pentas.style.setProperty('--ac', it.warna || '#d9b25f');
      var latar = $('#latar'); latar.innerHTML = '';
      if (it.gambar) { var ft = el('div', 'foto'); ft.style.backgroundImage = 'url("' + it.gambar.replace(/"/g, '%22') + '")'; latar.appendChild(ft); }
      var v = $('#visual'); v.innerHTML = '';
      if (it.gambar) { var im = el('img', 'visual-foto'); im.src = it.gambar; im.alt = it.nama; v.appendChild(im); }
      else if (it.ilustrasi) { var il = el('img', 'visual-ilustrasi'); il.src = it.ilustrasi; il.alt = 'Ilustrasi ' + it.nama; v.appendChild(il); }
      else { var ib = el('div', 'ikon-besar'); ib.appendChild(ikon(it.ik, 'ik-besar')); v.appendChild(ib); }
      var jenis = { hidangan: 'Hidangan', tradisi: 'Tradisi', destinasi: 'Destinasi' }[it.tipe];
      $('#remah').textContent = jenis + ' · ' + it.wilayah;
      $('#judul').textContent = it.nama;
      $('#tagline').textContent = it.tagline;
      var ch = $('#chips'); ch.innerHTML = '';
      if (it.chip) ch.appendChild(el('span', 'chip' + (it.tipe === 'hidangan' ? ' rasa-' + it.chip : ''), it.chip));
      if (it.chip2) ch.appendChild(el('span', 'chip', it.chip2));
      var dots = $('#titik-babak'); dots.innerHTML = '';
      it.babak.forEach(function (b, i) {
        var d = el('button'); d.type = 'button'; d.title = b.t + ' · ' + b.j; d.setAttribute('aria-label', b.t + ' · ' + b.j);
        d.addEventListener('click', function () { st.b = i; st.p = 0; babak(); });
        dots.appendChild(d);
      });
      var bt = $('#btn-tiket'), mp = $('#btn-maps');
      bt.hidden = it.tipe === 'destinasi';
      mp.hidden = it.tipe !== 'destinasi';
      if (it.maps) mp.href = it.maps;
      tandaiTiket();
      document.title = it.nama + ' — ' + JUDUL.split(':')[0];
      babak();
      renderDaftar();
      var aktif = daftar.querySelector('.baris.aktif'); if (aktif && aktif.scrollIntoView) aktif.scrollIntoView({ block: 'nearest' });
    };
    animasi ? ganti(f) : f();
  }

  /* ---------- Video: layar pertunjukan ---------- */
  function stopVideo() { var n = $('#narasi'); if (n) n.querySelectorAll('iframe').forEach(function (f) { f.src = 'about:blank'; }); }

  // YouTube IFrame API: suara dinyalakan setelah klik pengguna (kebijakan autoplay browser).
  function ytMuat() {
    if (window.YT && window.YT.Player) return Promise.resolve();
    return new Promise(function (res, rej) {
      var prev = window.onYouTubeIframeAPIReady;
      window.onYouTubeIframeAPIReady = function () { if (prev) prev(); res(); };
      if (!document.getElementById('yt-api')) {
        var sc = document.createElement('script'); sc.id = 'yt-api'; sc.src = 'https://www.youtube.com/iframe_api'; sc.onerror = rej;
        document.head.appendChild(sc);
      }
    });
  }

  function layarVideo(daftarVideo) {
    var vids = daftarVideo.slice().sort(function (a, b) { return (a.shorts ? 1 : 0) - (b.shorts ? 1 : 0); });
    var box = el('div', 'layar'), bingkai = el('div', 'layar-bingkai'), info = el('div', 'layar-info'), tabs = el('div', 'layar-tab');

    function tampilkan(i) {
      var v = vids[i];
      bingkai.innerHTML = '';
      bingkai.classList.toggle('tegak', !!v.shorts);
      var poster = el('button', 'layar-poster'); poster.type = 'button'; poster.setAttribute('aria-label', 'Putar video: ' + v.judul);
      var th = el('img'); th.src = 'https://i.ytimg.com/vi/' + v.id + '/hqdefault.jpg'; th.alt = ''; th.loading = 'lazy'; th.onerror = function () { th.style.display = 'none'; };
      poster.appendChild(th);
      var main = el('span', 'layar-main'); main.appendChild(ikon('play')); poster.appendChild(main);
      poster.addEventListener('click', function () {
        bingkai.innerHTML = '';
        var holder = el('div'); bingkai.appendChild(holder);
        var opsi = { autoplay: 1, rel: 0, modestbranding: 1, playsinline: 1, origin: location.origin };
        if (v.mulai) opsi.start = parseInt(v.mulai, 10);
        if (v.selesai) opsi.end = parseInt(v.selesai, 10);
        var cadangan = function () {
          bingkai.innerHTML = '';
          var f = el('iframe'); f.src = 'https://www.youtube-nocookie.com/embed/' + v.id + '?autoplay=1&rel=0&modestbranding=1&playsinline=1' + (v.mulai ? '&start=' + parseInt(v.mulai, 10) : '');
          f.title = v.judul; f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen'; f.allowFullscreen = true;
          bingkai.appendChild(f);
        };
        var timer = setTimeout(cadangan, 6000);
        ytMuat().then(function () {
          clearTimeout(timer);
          new YT.Player(holder, { videoId: v.id, playerVars: opsi, events: { onReady: function (e) { try { e.target.unMute(); e.target.setVolume(100); e.target.playVideo(); } catch (_) {} } } });
        }).catch(function () { clearTimeout(timer); cadangan(); });
      });
      bingkai.appendChild(poster);
      info.innerHTML = '';
      var l1 = el('div', 'l1'); l1.appendChild(el('b', '', v.judul)); l1.appendChild(el('span', '', ' · ' + v.saluran)); info.appendChild(l1);
      info.appendChild(tautan(v.url, 'Tidak tampil? Tonton di YouTube '));
      Array.prototype.forEach.call(tabs.children, function (b, k) { b.classList.toggle('aktif', k === i); });
    }
    if (vids.length > 1) vids.forEach(function (v, i) { var b = el('button', '', 'Video ' + (i + 1)); b.type = 'button'; b.addEventListener('click', function () { tampilkan(i); }); tabs.appendChild(b); });
    box.appendChild(bingkai); if (vids.length > 1) box.appendChild(tabs); box.appendChild(info);
    tampilkan(0);
    return box;
  }

  /* ---------- Babak: unit isi, penggambar, dan pemecah halaman ---------- */
  function kalimat(teks) {
    try { var a = String(teks).split(/(?<=[.!?])\s+(?=[A-Z0-9"“(])/); return a.length ? a : [String(teks)]; } catch (_) { return [String(teks)]; }
  }
  function units(b) {
    switch (b.k) {
      case 'teks': return kalimat(b.isi);
      case 'tabel': return b.isi.baris;
      case 'video': case 'fakta': return [b.isi];
      default: return b.isi;
    }
  }

  function isi(n, b, us, animasi, off) {
    n.innerHTML = '';
    if (b.ket) n.appendChild(el('p', 'ket', b.ket));
    var a = animasi ? 1 : 0;
    var st_ = function (node, i, step) { return a ? stagger(node, i, step) : node; };

    if (b.k === 'teks') {
      var p = el('p'), kata = us.join(' ').split(/\s+/);
      kata.forEach(function (w, k) { var s = el('span', 'kt', w + (k < kata.length - 1 ? ' ' : '')); st_(s, k, 0.03); p.appendChild(s); });
      n.appendChild(p);
    } else if (b.k === 'daftar') {
      var ul = el('ul', 'pemeran'); us.forEach(function (x, k) { ul.appendChild(st_(el('li', '', x), k, 0.12)); }); n.appendChild(ul);
    } else if (b.k === 'langkah') {
      var ol = el('ol', 'langkah'); ol.style.counterReset = 'lg ' + (off || 0);
      us.forEach(function (x, k) { var li = el('li'); li.appendChild(el('span', '', x.t)); if (x.s) li.appendChild(el('em', 'isyarat', x.s)); ol.appendChild(st_(li, k, 0.12)); });
      n.appendChild(ol);
    } else if (b.k === 'bahan') {
      var g = el('div', 'bahan-kartu');
      us.forEach(function (x, k) {
        var c = el('div', 'bk'), h = el('div', 'bk-h'); h.appendChild(el('b', '', x.n)); if (x.t) h.appendChild(el('span', 'bk-t', x.t)); c.appendChild(h);
        if (x.d) c.appendChild(el('p', '', x.d)); g.appendChild(st_(c, k, 0.06));
      });
      n.appendChild(g);
    } else if (b.k === 'kv') {
      var dl = el('dl', 'kv');
      us.forEach(function (x, k) { var w = el('div', 'kv-i'); w.appendChild(el('dt', '', x.n)); if (x.t) w.appendChild(el('dd', '', x.t)); dl.appendChild(st_(w, k, 0.08)); });
      n.appendChild(dl);
    } else if (b.k === 'blok') {
      us.forEach(function (x, k) {
        var w = el('section', 'blok'); w.appendChild(el('h4', '', x.h));
        if (x.teks) w.appendChild(el('p', '', x.teks));
        if (x.daftar) { var u = el('ul', 'blok-ul'); x.daftar.forEach(function (d) { u.appendChild(el('li', '', d)); }); w.appendChild(u); }
        if (x.link) w.appendChild(tautan(x.link.u, x.link.t + ' '));
        n.appendChild(st_(w, k, 0.12));
      });
    } else if (b.k === 'tabel') {
      var tk = el('div', 'tabel-kartu');
      us.forEach(function (r, k) {
        var c = el('div', 'tk-i'); c.appendChild(el('h4', '', r[0]));
        for (var j = 1; j < r.length; j++) { var pp = el('p'); pp.appendChild(el('b', '', b.isi.kolom[j] + ': ')); pp.appendChild(document.createTextNode(r[j])); c.appendChild(pp); }
        tk.appendChild(st_(c, k, 0.12));
      });
      n.appendChild(tk);
    } else if (b.k === 'video') {
      n.appendChild(layarVideo(b.isi));
    } else if (b.k === 'sumber') {
      var so = el('ol', 'sumber');
      us.forEach(function (s) { var li = el('li'); li.appendChild(tautan(s.url, s.judul)); if (s.penerbit) li.appendChild(el('span', 'pen', ' — ' + s.penerbit)); so.appendChild(li); });
      n.appendChild(so);
    } else {
      n.appendChild(el('p', 'fakta', us[0]));
    }
  }

  // Pecah isi babak menjadi halaman yang muat tanpa scroll pada ukuran panel saat ini.
  function halamanTeks(b, n) {
    var kata = String(b.isi).split(/\s+/), hal = [], mulai = 0;
    var muat = function (k) { isi(n, b, [kata.slice(mulai, mulai + k).join(' ')], false); return n.scrollHeight <= n.clientHeight + 1; };
    while (mulai < kata.length) {
      var sisa = kata.length - mulai, lo = 1, hi = sisa;
      if (muat(sisa)) { hal.push(kata.slice(mulai).join(' ')); break; }
      while (lo < hi) { var mid = Math.ceil((lo + hi) / 2); if (muat(mid)) lo = mid; else hi = mid - 1; }
      var k = lo;
      for (var j = k; j >= Math.ceil(k * 0.6); j--) { if (/[.!?]["”)]?$/.test(kata[mulai + j - 1])) { k = j; break; } }
      hal.push(kata.slice(mulai, mulai + k).join(' ')); mulai += k;
    }
    return hal.map(function (t) { return [t]; });
  }

  // Satu unit (kartu bahan, butir daftar, dst.) yang lebih tinggi dari panel dipecah per kata ke beberapa halaman.
  function pecahUnit(b, n, u, fld) {
    var kata = String(u[fld]).split(/\s+/), hasil = [], mulai = 0;
    var salin = function (k, lanjut) { var v = {}; for (var key in u) v[key] = u[key]; v[fld] = kata.slice(mulai, mulai + k).join(' '); if (lanjut && v.n) v.n = v.n + ' (lanjutan)'; if (lanjut && v.h) v.h = v.h + ' (lanjutan)'; return v; };
    var muat = function (k, lanjut) { isi(n, b, [salin(k, lanjut)], false); return n.scrollHeight <= n.clientHeight + 1; };
    while (mulai < kata.length) {
      var lanjut = mulai > 0, sisa = kata.length - mulai, lo = 1, hi = sisa;
      if (muat(sisa, lanjut)) { hasil.push(salin(sisa, lanjut)); break; }
      while (lo < hi) { var mid = Math.ceil((lo + hi) / 2); if (muat(mid, lanjut)) lo = mid; else hi = mid - 1; }
      hasil.push(salin(lo, lanjut)); mulai += lo;
    }
    return hasil;
  }

  function halaman(b, n) {
    if (b.k === 'video' || b.k === 'fakta') return [units(b)];
    n.classList.add('ukur');
    var hal;
    if (b.k === 'teks') hal = halamanTeks(b, n);
    else {
      var us = units(b);
      if (us.length <= 1 && !{ kv: 1, bahan: 1, blok: 1, langkah: 1 }[b.k]) hal = [us];
      else {
        var fld = { kv: 't', bahan: 'd', blok: 'teks', langkah: 't' }[b.k];
        var antre = us.slice(), cur = []; hal = [];
        while (antre.length) {
          var u = antre.shift(); cur.push(u); isi(n, b, cur, false);
          if (n.scrollHeight > n.clientHeight + 1) {
            if (cur.length > 1) { cur.pop(); hal.push(cur); cur = []; antre.unshift(u); }
            else if (fld && u[fld] && String(u[fld]).split(/\s+/).length > 1) {
              var bagian = pecahUnit(b, n, u, fld);
              if (bagian.length > 1) { antre = bagian.concat(antre); cur = []; }
            }
          }
        }
        if (cur.length) hal.push(cur);
        if (!hal.length) hal = [us];
      }
    }
    n.classList.remove('ukur');
    return hal;
  }

  function babak() {
    var it = st.cur; if (!it) return;
    var b = it.babak[st.b];
    stopVideo();
    var n = $('#narasi'); n.scrollTop = 0;
    $('#adegan-isi').classList.toggle('mode-video', b.k === 'video');
    var meluap = function () { n.classList.add('ukur'); var o = n.scrollHeight > n.clientHeight + 2; n.classList.remove('ukur'); return o; };
    n.classList.remove('padat', 'padat2');
    var hal = halaman(b, n), tampilHal = function () {
      if (st.p > hal.length - 1) st.p = hal.length - 1;
      if (st.p < 0) st.p = 0;
      st.n = hal.length;
      var off = 0; for (var q = 0; q < st.p; q++) off += hal[q].length;
      isi(n, b, hal[st.p], true, off);
    };
    tampilHal();
    if (b.k !== 'video' && meluap()) {   // satu unit terlalu tinggi: padatkan huruf lalu pecah ulang
      n.classList.add('padat'); hal = halaman(b, n); tampilHal();
      if (meluap()) { n.classList.add('padat2'); hal = halaman(b, n); tampilHal(); }
    }
    n.classList.toggle('panjang', meluap());

    $('#babak-label').textContent = b.t + ' · ' + b.j + (hal.length > 1 ? '  ·  ' + (st.p + 1) + ' / ' + hal.length : '');
    var dots = $('#titik-babak').children;
    for (var i = 0; i < dots.length; i++) dots[i].classList.toggle('aktif', i === st.b);
    $('#btn-prev').disabled = st.b === 0 && st.p === 0;
    var akhir = st.b === it.babak.length - 1 && st.p === hal.length - 1;
    $('#teks-next').textContent = akhir ? 'Lakon berikutnya' : 'Lanjut';
  }

  function berikutnya() {
    var it = st.cur; if (!it) return;
    if (st.p < st.n - 1) { st.p++; babak(); return; }
    if (st.b < it.babak.length - 1) { st.b++; st.p = 0; babak(); return; }
    var list = terfilter(); if (!list.length) list = items;
    var i = list.indexOf(it); pilih(list[(i + 1) % list.length]);
  }
  function sebelumnya() {
    if (!st.cur) return;
    if (st.p > 0) { st.p--; babak(); return; }
    if (st.b > 0) { st.b--; st.p = 1e6; babak(); }
  }

  /* ---------- Tiket ---------- */
  function tandaiTiket() {
    var it = st.cur, bt = $('#btn-tiket'); if (!it) return;
    var ada = !!tiket[kunci(it)];
    bt.classList.toggle('aktif', ada); bt.setAttribute('aria-pressed', ada ? 'true' : 'false');
    bt.querySelector('.tx').textContent = ada ? 'Di Tiketmu' : (D.login ? 'Simpan Tiket' : 'Masuk untuk Simpan Tiket');
  }
  function perbaruiJumlah() {
    var n = jmlTiket(); $('#jml-tiket').textContent = n;
    if (window.lakonLencana) window.lakonLencana(n);
  }
  function toggleTiket() {
    var it = st.cur; if (!it || it.tipe === 'destinasi') return;
    if (!D.login) { location.href = D.masukUrl + '?kembali=' + encodeURIComponent('/' + location.hash); return; }
    var tok = document.querySelector('meta[name="csrf-token"]');
    fetch(D.tiketUrl + '/' + it.tipe + '/' + it.id, { method: 'POST', credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': tok ? tok.content : '', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) {
        if (r.status === 401 || r.status === 419) { location.href = D.masukUrl + '?kembali=' + encodeURIComponent('/' + location.hash); throw new Error('login'); }
        if (!r.ok) throw new Error(r.status); return r.json();
      })
      .then(function (d) {
        if (d.ada) tiket[kunci(it)] = true; else delete tiket[kunci(it)];
        tandaiTiket(); perbaruiJumlah(); renderDaftar();
      })
      .catch(function (e) { if (e && e.message === 'login') return; alert('Tiket belum bisa disimpan. Muat ulang halaman, lalu coba lagi.'); });
  }

  /* ---------- Hash sebagai alamat lakon ---------- */
  function bacaHash(animasi) {
    var h = decodeURIComponent(location.hash.replace(/^#/, ''));
    if (!h) { pembuka(animasi); return; }
    var p = h.split('/');
    if (p.length === 1 && ['hidangan', 'tradisi', 'destinasi', 'tiket'].indexOf(p[0]) > -1) { setTab(p[0]); pembuka(animasi); return; }
    if (p[0] === 'wilayah' && p[1]) { st.wilayah = p[1]; $('#filter-daerah').value = p[1]; renderDaftar(); bukaSayap(true); pembuka(animasi); return; }
    var it = cari(p[0], p[1]);
    if (!it) { pembuka(animasi); return; }
    if (st.tab !== 'tiket') setTab(it.tipe);
    tampil(it, animasi);
  }

  /* ---------- Pasang peristiwa ---------- */
  document.querySelectorAll('.tab-bar button').forEach(function (b) { b.addEventListener('click', function () { setTab(b.getAttribute('data-tab')); }); });
  $('#cari').addEventListener('input', function (e) { st.q = e.target.value; renderDaftar(); });
  $('#filter-daerah').addEventListener('change', function (e) { st.wilayah = e.target.value; renderDaftar(); });
  $('#btn-next').addEventListener('click', berikutnya);
  $('#btn-prev').addEventListener('click', sebelumnya);
  $('#btn-tiket').addEventListener('click', toggleTiket);
  $('#btn-pembuka').addEventListener('click', function () { history.pushState(null, '', location.pathname + location.search); pembuka(true); });
  $('#btn-acak').addEventListener('click', function () { var it = items[Math.floor(Math.random() * items.length)]; if (it) { setTab(it.tipe); pilih(it); } });
  $('#buka-sayap').addEventListener('click', function () { bukaSayap(true); });
  $('#btn-buka-sayap-2').addEventListener('click', function () { bukaSayap(true); $('#cari').focus({ preventScroll: true }); });
  $('#tutup-sayap').addEventListener('click', function () { bukaSayap(false); });
  window.addEventListener('hashchange', function () { bacaHash(true); });

  var rt = null;
  window.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(function () { if (st.cur && !$('#narasi').querySelector('iframe')) babak(); }, 220); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { if (st.cur && !$('#narasi').querySelector('iframe')) babak(); });

  document.addEventListener('keydown', function (e) {
    var t = e.target && e.target.tagName;
    if (t === 'INPUT' || t === 'SELECT' || t === 'TEXTAREA' || t === 'IFRAME') return;
    if (e.key === 'ArrowRight') berikutnya(); else if (e.key === 'ArrowLeft') sebelumnya(); else if (e.key === 'Escape') bukaSayap(false);
  });

  var tx0 = null;
  pentas.addEventListener('touchstart', function (e) { if (e.target.closest && e.target.closest('.layar-bingkai, .tabel-wrap')) { tx0 = null; return; } tx0 = e.touches[0].clientX; }, { passive: true });
  pentas.addEventListener('touchend', function (e) {
    if (tx0 === null) return; var dx = e.changedTouches[0].clientX - tx0; tx0 = null;
    if (Math.abs(dx) > 60) { dx < 0 ? berikutnya() : sebelumnya(); }
  }, { passive: true });

  if (!reduce) {
    pentas.addEventListener('pointermove', function (e) {
      var r = pentas.getBoundingClientRect();
      pentas.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 100).toFixed(1) + '%');
      pentas.style.setProperty('--my', ((e.clientY - r.top) / r.height * 100).toFixed(1) + '%');
    });
  }

  /* ---------- Mulai ---------- */
  perbaruiJumlah();
  setTab('hidangan');
  bacaHash(false);
  setTimeout(function () { pentas.classList.add('siap'); }, 1200);
})();
