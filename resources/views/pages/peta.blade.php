@extends('layouts.app')
@section('title', 'Peta Lakon — '.config('lakon.nama'))

@push('head')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
@endpush

@section('content')
<section class="halaman-kepala">
    <div class="wrap">
        <span class="babak-no" style="justify-content:center">Babak IV</span>
        <h1>Peta Lakon</h1>
        <p class="lead">Destinasi di lima wilayah DIY. Klik penanda atau pilih dari daftar untuk terbang ke lokasinya. Titik peta bersifat perkiraan.</p>
    </div>
</section>
<section class="babak" style="padding-top:20px">
    <div class="wrap">
        <div class="peta-wrap">
            <div>
                <div id="peta" role="application" aria-label="Peta destinasi Yogyakarta"></div>
                <p class="peta-galat" id="peta-galat">Peta tidak dapat dimuat. Periksa koneksi internet, lalu muat ulang halaman. Daftar destinasi tetap bisa dibuka di samping.</p>
            </div>
            <aside class="peta-panel">
                <h3>Daftar Destinasi</h3>
                <div id="peta-daftar"></div>
            </aside>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
(function () {
    var titik = @json($titik);
    var PIN = @json($pin);
    var daftar = document.getElementById('peta-daftar');
    var galat = document.getElementById('peta-galat');
    var map = null, markers = [];

    if (window.L) {
        map = L.map('peta', { scrollWheelZoom: false, zoomControl: true }).setView([-7.85, 110.42], window.innerWidth < 700 ? 9 : 10);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO', subdomains: 'abcd', maxZoom: 18
        }).addTo(map);
        map.on('click', function () { map.scrollWheelZoom.enable(); });
        if (titik.length) map.fitBounds(titik.map(function (p) { return [p.lat, p.lng]; }), { padding: [40, 40], maxZoom: 11 });
    } else { galat.style.display = 'block'; document.getElementById('peta').style.display = 'none'; }

    function isi(p) {
        var box = document.createElement('div');
        var b = document.createElement('b'); b.textContent = p.nama; box.appendChild(b);
        var t = document.createElement('div'); t.textContent = p.tagline; t.style.margin = '.3rem 0'; box.appendChild(t);
        var d = document.createElement('a'); d.href = p.url; d.textContent = 'Buka lakon · ' + p.wilayah; box.appendChild(d);
        box.appendChild(document.createElement('br'));
        if (p.maps) { var m = document.createElement('a'); m.href = p.maps; m.target = '_blank'; m.rel = 'noopener'; m.textContent = 'Buka di Google Maps'; m.setAttribute('data-tanpa-tirai', ''); box.appendChild(m); }
        return box;
    }

    titik.forEach(function (p, i) {
        var mk = null;
        if (map) {
            mk = L.marker([p.lat, p.lng], { title: p.nama, icon: L.divIcon({ className: '', html: '<div class="peta-pin">' + PIN + '</div>', iconSize: [30, 30], iconAnchor: [15, 15], popupAnchor: [0, -14] }) }).addTo(map);
            mk.bindPopup(isi(p));
        }
        markers.push(mk);
        var btn = document.createElement('button');
        btn.type = 'button'; btn.className = 'peta-item';
        var em = document.createElement('span'); em.className = 'peta-ik'; em.innerHTML = PIN;
        var tx = document.createElement('span'); tx.textContent = p.nama;
        var sm = document.createElement('small'); sm.textContent = p.wilayah + (p.perkiraan ? ' · titik perkiraan' : ''); tx.appendChild(sm);
        btn.appendChild(em); btn.appendChild(tx);
        btn.addEventListener('click', function () {
            if (!map) return;
            map.flyTo([p.lat, p.lng], 12, { duration: 1.2 });
            markers[i].openPopup();
            document.getElementById('peta').scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
        daftar.appendChild(btn);
    });
})();
</script>
@endpush
