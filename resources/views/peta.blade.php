@extends('layouts.main')

@section('title', 'Peta Bank Sampah')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<style>
    .leaflet-routing-container {
        background: #fff; padding: 10px 12px; border-radius: 12px !important;
        box-shadow: 0 4px 20px rgba(0,0,0,.12) !important; border: 1px solid #e5e7eb;
        max-height: 240px; overflow-y: auto; font-size: 12px; font-family: 'Figtree', sans-serif !important;
    }
    .leaflet-routing-alt h3 { font-size: 12px !important; font-weight: 700 !important; }
    .leaflet-routing-alt table { font-size: 11px !important; }
    .leaflet-popup-content-wrapper { border-radius: 10px; }
    .leaflet-popup-content { margin: 12px 14px; font-family: 'Figtree', sans-serif; }
</style>

<div class="flex flex-col lg:h-[calc(100vh-6rem)] lg:flex-row">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="flex w-full flex-col border-b border-gray-200 bg-white lg:min-h-0 lg:w-[380px] lg:shrink-0 lg:border-b-0 lg:border-r">
        <div class="space-y-4 border-b border-gray-100 p-5">
            <div>
                <h1 class="text-lg font-bold tracking-tight">Peta bank sampah</h1>
                <p class="mt-1 text-sm text-gray-600">{{ count($banks) }} lokasi terdaftar. Pilih satu untuk melihat rute dari posisimu.</p>
            </div>

            <div class="relative">
                <x-ico name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                <input type="text" id="searchInput" class="field !pl-9" placeholder="Cari nama atau alamat" oninput="filterBanks(this.value)" aria-label="Cari bank sampah">
            </div>

            <div id="user-location-info" class="flex items-center gap-2 rounded-lg bg-gray-50 px-3 py-2 text-xs text-gray-600">
                <span class="loc-dot h-2 w-2 shrink-0 animate-pulse rounded-full bg-gray-400"></span>
                <span class="loc-text">Mendeteksi lokasimu...</span>
            </div>
        </div>

        <div id="bankList" class="max-h-96 flex-1 divide-y divide-gray-100 overflow-y-auto lg:max-h-none">
            @forelse ($banks as $bank)
                <div class="bank-card cursor-pointer border-l-2 border-transparent px-5 py-4 transition hover:bg-gray-50"
                     id="bank-card-{{ $bank->id }}"
                     data-lat="{{ $bank->latitude }}" data-lng="{{ $bank->longitude }}" data-id="{{ $bank->id }}" data-name="{{ $bank->name }}">

                    <h3 class="bank-card-name text-sm font-semibold">{{ $bank->name }}</h3>
                    <p class="bank-card-addr mt-1 flex items-start gap-1.5 text-xs leading-relaxed text-gray-500">
                        <x-ico name="pin" class="mt-0.5 h-3.5 w-3.5 shrink-0" /> <span>{{ $bank->address }}</span>
                    </p>
                    @if($bank->operating_hours)
                        <p class="mt-1 flex items-center gap-1.5 text-xs text-green-700">
                            <x-ico name="clock" class="h-3.5 w-3.5" /> {{ $bank->operating_hours }}
                        </p>
                    @endif

                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <button type="button" class="btn-see btn btn-secondary btn-sm">Lihat</button>
                        <button type="button" class="btn-route btn btn-primary btn-sm" id="route-btn-{{ $bank->id }}">Rute</button>
                    </div>
                </div>
            @empty
                <div class="px-5 py-12 text-center">
                    <x-ico name="pin" class="mx-auto h-9 w-9 text-gray-300" />
                    <p class="mt-3 text-sm font-medium text-gray-700">Belum ada data</p>
                    <p class="mt-1 text-xs text-gray-500">Bank sampah belum tersedia.</p>
                </div>
            @endforelse
        </div>
    </aside>

    {{-- ===== MAP ===== --}}
    <div class="relative isolate order-first h-[60vh] min-h-[340px] flex-none lg:order-none lg:h-auto lg:min-h-0 lg:flex-1">
        <div id="map" class="absolute inset-0"></div>

        <div class="absolute right-4 top-4 z-[400] rounded-lg border border-gray-200 bg-white px-3.5 py-3 text-xs shadow-sm">
            <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span> Lokasi kamu</div>
            <div class="mt-1.5 flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-green-600"></span> Bank sampah</div>
            <div id="route-legend" class="mt-1.5 hidden items-center gap-2"><span class="h-1 w-3 rounded bg-green-600"></span> Rute aktif</div>
        </div>

        <div id="routeActiveBar" class="absolute bottom-4 left-1/2 z-[400] hidden -translate-x-1/2 items-center gap-3 rounded-full bg-forest px-4 py-2 text-xs font-medium text-white shadow-lg">
            <span id="routeDestName" class="max-w-[200px] truncate">Menampilkan rute...</span>
            <button type="button" onclick="clearRoute()" class="rounded-full bg-white/15 px-2.5 py-1 hover:bg-white/25">Hapus rute</button>
        </div>
    </div>
</div>

<script>
    const DEFAULT_POS = [-7.9135, 113.8222];
    let userLat, userLng, routingControl = null, activeCardId = null;

    const map = L.map('map', { zoomControl: false }).setView(DEFAULT_POS, 13);

    // Hitung ulang ukuran peta saat layout berubah (rotasi layar, address bar mobile, dsb.)
    setTimeout(() => map.invalidateSize(), 250);
    window.addEventListener('resize', () => map.invalidateSize());
    window.addEventListener('orientationchange', () => setTimeout(() => map.invalidateSize(), 300));
    L.control.zoom({ position: 'bottomright' }).addTo(map);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>', maxZoom: 19
    }).addTo(map);

    const dotIcon = (color) => L.divIcon({
        className: '',
        html: `<span style="display:block;width:16px;height:16px;border-radius:9999px;background:${color};border:3px solid #fff;box-shadow:0 1px 5px rgba(0,0,0,.4)"></span>`,
        iconSize: [16, 16], iconAnchor: [8, 8], popupAnchor: [0, -10]
    });
    const greenIcon = dotIcon('#15803d');
    const blueIcon = dotIcon('#3b82f6');

    const escapeHtml = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    // ----- Status lokasi -----
    const locBar = document.getElementById('user-location-info');
    function setLoc(state, text) {
        const colors = { loading: 'bg-gray-400 animate-pulse', success: 'bg-green-600', error: 'bg-amber-500' };
        locBar.querySelector('.loc-dot').className = 'loc-dot h-2 w-2 shrink-0 rounded-full ' + colors[state];
        locBar.querySelector('.loc-text').textContent = text;
    }

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            userLat = pos.coords.latitude;
            userLng = pos.coords.longitude;
            L.marker([userLat, userLng], { icon: blueIcon }).addTo(map)
                .bindPopup('<strong>Kamu di sini</strong>').openPopup();
            setLoc('success', 'Lokasi berhasil dideteksi');
        }, () => {
            userLat = DEFAULT_POS[0]; userLng = DEFAULT_POS[1];
            setLoc('error', 'Lokasi tidak bisa diakses. Memakai titik pusat Bondowoso.');
        });
    } else {
        userLat = DEFAULT_POS[0]; userLng = DEFAULT_POS[1];
        setLoc('error', 'Browser tidak mendukung geolokasi.');
    }

    // ----- Marker bank sampah -----
    const banks = @json($banks);
    banks.forEach(bank => {
        if (!bank.latitude || !bank.longitude) return;
        L.marker([bank.latitude, bank.longitude], { icon: greenIcon }).addTo(map).bindPopup(`
            <div style="font-size:13px;min-width:160px">
                <p style="font-weight:700;margin-bottom:4px">${escapeHtml(bank.name)}</p>
                <p style="color:#6b7280;font-size:12px;margin-bottom:4px">${escapeHtml(bank.address)}</p>
                ${bank.operating_hours ? `<p style="color:#15803d;font-size:12px">${escapeHtml(bank.operating_hours)}</p>` : ''}
            </div>`);
    });

    // ----- Interaksi -----
    function flyToLocation(lat, lng, id) {
        // Di mobile, daftar ada di bawah peta: gulir ke peta agar hasilnya terlihat
        if (window.innerWidth < 1024) {
            document.getElementById('map').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        map.flyTo([lat, lng], 17, { duration: 1.2 });

        if (activeCardId) {
            const prev = document.getElementById('bank-card-' + activeCardId);
            if (prev) prev.classList.remove('border-green-600', 'bg-green-50');
        }
        activeCardId = id;
        const card = document.getElementById('bank-card-' + id);
        if (card) {
            card.classList.add('border-green-600', 'bg-green-50');
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function resetRouteButtons() {
        document.querySelectorAll('.btn-route').forEach(b => { b.disabled = false; b.textContent = 'Rute'; });
    }

    function getRoute(destLat, destLng, id, name) {
        if (!userLat || !userLng) {
            setLoc('loading', 'Tunggu sebentar, lokasimu belum terdeteksi.');
            return;
        }

        resetRouteButtons();
        const btn = document.getElementById('route-btn-' + id);
        if (btn) { btn.disabled = true; btn.textContent = 'Memuat...'; }

        if (routingControl) map.removeControl(routingControl);

        routingControl = L.Routing.control({
            waypoints: [L.latLng(userLat, userLng), L.latLng(destLat, destLng)],
            routeWhileDragging: false,
            show: true,
            lineOptions: { styles: [{ color: '#15803d', weight: 6, opacity: 0.9 }] },
            createMarker: () => null,
            addWaypoints: false,
            fitSelectedRoutes: true
        }).addTo(map);

        routingControl.on('routesfound', () => {
            if (btn) { btn.disabled = false; btn.textContent = 'Rute aktif'; }
            const bar = document.getElementById('routeActiveBar');
            bar.classList.remove('hidden'); bar.classList.add('flex');
            document.getElementById('routeDestName').textContent = name;
            const legend = document.getElementById('route-legend');
            legend.classList.remove('hidden'); legend.classList.add('flex');
        });

        setTimeout(() => map.fitBounds([[userLat, userLng], [destLat, destLng]], { padding: [60, 60] }), 600);
    }

    function clearRoute() {
        if (routingControl) { map.removeControl(routingControl); routingControl = null; }
        const bar = document.getElementById('routeActiveBar');
        bar.classList.add('hidden'); bar.classList.remove('flex');
        const legend = document.getElementById('route-legend');
        legend.classList.add('hidden'); legend.classList.remove('flex');
        resetRouteButtons();
    }

    function filterBanks(query) {
        const q = query.toLowerCase().trim();
        document.querySelectorAll('.bank-card').forEach(card => {
            const name = card.querySelector('.bank-card-name').textContent.toLowerCase();
            const addr = card.querySelector('.bank-card-addr').textContent.toLowerCase();
            card.style.display = (!q || name.includes(q) || addr.includes(q)) ? '' : 'none';
        });
    }

    document.querySelectorAll('.bank-card').forEach(card => {
        const { lat, lng, id, name } = card.dataset;
        card.addEventListener('click', () => flyToLocation(+lat, +lng, id));
        card.querySelector('.btn-see').addEventListener('click', e => { e.stopPropagation(); flyToLocation(+lat, +lng, id); });
        card.querySelector('.btn-route').addEventListener('click', e => { e.stopPropagation(); getRoute(+lat, +lng, id, name); });
    });
</script>
@endsection
