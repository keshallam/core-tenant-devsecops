{{--
    ============================================================
    COMPONENT: address-picker (v2 — self-contained style)
    ============================================================
    Dipakai di tenant/create.blade.php dan tenant/edit.blade.php.

      @include('tenant.components.address-picker')                          -> create (kosong)
      @include('tenant.components.address-picker', [
          'alamatValue' => old('alamat', $tenant->alamat),
          'latValue'    => old('latitude', $tenant->latitude),
          'lngValue'    => old('longitude', $tenant->longitude),
      ])                                                                     -> edit (prefill)

    CATATAN PENTING:
    Semua CSS krusial (z-index, tinggi peta, posisi dropdown saran)
    sekarang ditulis LANGSUNG di dalam komponen ini (bukan lagi
    mengandalkan public/css/tenant-create.css) supaya tidak ada lagi
    konflik cascade/urutan <link> antara halaman create & edit.
    Kamu BOLEH biarkan patch lama di tenant-create.css tetap ada,
    tidak akan bentrok — tapi tidak wajib dipakai lagi.

    UPDATED — tile peta disamakan dengan peta "Tenant Location" di
    dashboard (CARTO Voyager, gaya soft/pastel), supaya tampilan peta
    konsisten di seluruh halaman. Attribution CARTO tetap ditampilkan
    sesuai ketentuan penggunaan, jadi attributionControl tidak
    dimatikan.
    ============================================================
--}}

@php
    $alamatValue = $alamatValue ?? old('alamat');
    $latValue    = $latValue ?? old('latitude');
    $lngValue    = $lngValue ?? old('longitude');
    $hasCoords   = $latValue && $lngValue;
@endphp

<div class="form-group-modern mt-3 cts-address-picker" id="addressPicker">

    <label>Alamat <span class="text-danger">*</span></label>

    <div class="cts-address-autocomplete-wrap" id="addressAutocompleteWrap">

        <input
            type="text"
            id="alamatInput"
            name="alamat"
            class="modern-input"
            autocomplete="off"
            placeholder="Contoh: Nagoya Hill Batam"
            value="{{ $alamatValue }}">

        <div class="cts-address-suggestions" id="addressSuggestions"></div>

    </div>

    {{-- Hidden — diisi otomatis oleh JS, TIDAK ditampilkan ke admin --}}
    <input type="hidden" name="latitude" id="latitudeInput" value="{{ $latValue }}">
    <input type="hidden" name="longitude" id="longitudeInput" value="{{ $lngValue }}">

    <div class="cts-address-map-wrap" id="addressMapWrap" style="display:{{ $hasCoords ? 'block' : 'none' }};">

        <div id="addressMiniMap" class="cts-address-mini-map"></div>

        <div class="cts-address-map-hint">
            <i class="bi bi-info-circle"></i>
            Geser pin atau klik pada peta apabila lokasi kurang tepat.
        </div>

    </div>

</div>

{{-- ============================================================
     STYLE — sengaja ditulis di sini (bukan file CSS terpisah)
     supaya tidak tergantung urutan load CSS di layout manapun.
============================================================ --}}
<style>

    /* Wrapper utama — jadi acuan posisi absolute utk dropdown saran */
    .cts-address-picker{
        position:relative;
    }

    .cts-address-autocomplete-wrap{
        position:relative;
        z-index:50; /* wrapper input berada di atas wrapper peta di bawahnya */
    }

    /* Dropdown saran alamat — SELALU paling atas, di atas peta */
    .cts-address-suggestions{
        position:absolute;
        left:0;
        right:0;
        top:calc(100% + 4px);
        z-index:99999 !important;
        background:#FFFFFF;
        border:1px solid #E5E7EB;
        border-radius:12px;
        box-shadow:0 16px 36px rgba(15,23,42,.16);
        max-height:220px;
        overflow-y:auto;
        display:none;
    }

    .cts-address-suggestions.show{
        display:block;
    }

    .cts-address-suggestions .address-suggestion-item{
        display:flex;
        align-items:flex-start;
        gap:10px;
        padding:10px 12px;
        cursor:pointer;
        font-size:11.5px;
        color:#334155;
        border-bottom:1px solid #F1F5F9;
        transition:.15s;
    }

    .cts-address-suggestions .address-suggestion-item:last-child{
        border-bottom:none;
    }

    .cts-address-suggestions .address-suggestion-item:hover{
        background:#F8FAFC;
    }

    .cts-address-suggestions .address-suggestion-item i{
        color:#2563EB;
        font-size:12px;
        margin-top:1px;
        flex-shrink:0;
    }

    .cts-address-suggestions .address-suggestion-empty{
        padding:14px 12px;
        text-align:center;
        font-size:11px;
        color:#94A3B8;
    }

    /* Wrapper peta — dibuat stacking context TERKUNCI di z-index rendah,
       supaya pane internal Leaflet (yang bisa sampai z-index 700) tidak
       pernah bisa menembus di atas dropdown saran alamat. */
    .cts-address-map-wrap{
        position:relative;
        z-index:1;
        isolation:isolate;
        margin-top:10px;
    }

    .cts-address-mini-map{
        position:relative;
        width:100%;
        height:200px;
        min-height:200px !important;
        border-radius:14px;
        overflow:hidden;
        border:1px solid #E5E7EB;
        background:#EEF2F7; /* fallback: tetap kelihatan sbg kotak walau tile belum/gagal load */
    }

    .cts-address-mini-map .leaflet-container{
        width:100%;
        height:100%;
        font: inherit;
    }

    /* Attribution OpenTopoMap dirapikan supaya kecil & tidak menutupi peta */
    .cts-address-mini-map .leaflet-control-attribution{
        font-size:9px;
        background:rgba(255,255,255,.85);
        padding:0 5px;
    }

    .cts-address-map-hint{
        display:flex;
        align-items:center;
        gap:6px;
        margin:8px 0 0;
        font-size:10.5px;
        color:#94A3B8;
    }

    .cts-address-map-hint i{
        color:#4F7DF3;
    }

    .cts-address-map-error{
        display:flex;
        align-items:center;
        justify-content:center;
        height:100%;
        padding:0 14px;
        text-align:center;
        font-size:10.5px;
        color:#DC2626;
    }

</style>

@once
    @push('scripts')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" integrity="sha384-sHL9NAb7lN7rfvG5lfHpm643Xkcjzp4jFvuavGOndn6pjVqS6ny56CAt3nsEVT4H" crossorigin="anonymous" />
        <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" integrity="sha384-cxOPjt7s7Iz04uaHJceBmS+qpjv2JkIHNVcuOrM+YHwZOmJGBXI00mdUXEq65HTH" crossorigin="anonymous"></script>
    @endpush
@endonce

@push('scripts')
<script>
(function () {

    const wrapper       = document.getElementById('addressPicker');
    if (!wrapper) return;

    const input          = document.getElementById('alamatInput');
    const suggestionsBox = document.getElementById('addressSuggestions');
    const latInput        = document.getElementById('latitudeInput');
    const lngInput         = document.getElementById('longitudeInput');
    const mapWrap          = document.getElementById('addressMapWrap');
    const mapContainer     = document.getElementById('addressMiniMap');

    const AUTOCOMPLETE_URL = "{{ route('geocode.autocomplete') }}";

    let map, marker, debounceTimer, activeRequest;

    function showMapError(message) {
        mapWrap.style.display = 'block';
        mapContainer.innerHTML = `<div class="cts-address-map-error">${message}</div>`;
    }

    // ==========================================================
    // INIT MAP
    // ==========================================================
    function ensureMap(lat, lng) {

        if (typeof L === 'undefined') {
            console.error('[address-picker] Leaflet (L) tidak ter-load. Cek koneksi internet / CDN diblokir.');
            showMapError('Peta gagal dimuat (Leaflet tidak ter-load). Cek koneksi internet.');
            return false;
        }

        if (map) {
            map.invalidateSize();
            return true;
        }

        mapContainer.innerHTML = ''; // bersihkan pesan error kalau ada, sebelum init ulang

        map = L.map(mapContainer, {
            zoomControl: true,
            attributionControl: true // wajib tampil untuk lisensi OpenTopoMap
        }).setView([lat, lng], 16);

        // Tile CARTO kini mewajibkan API key -> pakai tile OpenStreetMap (sama dengan Peta Lokasi)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            subdomains: 'abc',
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        marker = L.marker([lat, lng], { draggable: true }).addTo(map);

        marker.on('dragend', function (e) {
            const pos = e.target.getLatLng();
            setCoordinates(pos.lat, pos.lng);
        });

        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            setCoordinates(e.latlng.lat, e.latlng.lng);
        });

        setTimeout(() => map.invalidateSize(), 200);

        return true;
    }

    function showMap(lat, lng) {

        mapWrap.style.display = 'block';

        const ok = ensureMap(lat, lng);

        if (!ok) return;

        map.setView([lat, lng], 16);
        marker.setLatLng([lat, lng]);
        setTimeout(() => map.invalidateSize(), 150);
    }

    function setCoordinates(lat, lng) {
        latInput.value = lat;
        lngInput.value = lng;
    }

    // ==========================================================
    // AUTOCOMPLETE
    // ==========================================================
    function renderSuggestions(items) {

        if (!items || items.length === 0) {
            suggestionsBox.innerHTML = `
                <div class="address-suggestion-empty">
                    Alamat tidak ditemukan, coba kata kunci lain.
                </div>`;
            suggestionsBox.classList.add('show');
            return;
        }

        suggestionsBox.innerHTML = items.map(function (item, index) {

            const label = item.display_name || item.address || item.formatted || 'Alamat tidak diketahui';

            // F12: label berasal dari API pihak ketiga (LocationIQ) -> escape sebelum masuk innerHTML
            const safeLabel = String(label).replace(/[&<>"']/g, function (c) {
                return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
            });

            return `
                <div class="address-suggestion-item" data-index="${index}">
                    <i class="bi bi-geo-alt"></i>
                    <span>${safeLabel}</span>
                </div>`;

        }).join('');

        suggestionsBox.classList.add('show');

        suggestionsBox.querySelectorAll('.address-suggestion-item').forEach(function (el) {

            el.addEventListener('click', function () {

                const item = items[parseInt(this.dataset.index, 10)];

                const lat = parseFloat(item.lat);
                const lng = parseFloat(item.lon ?? item.lng);

                const label = item.display_name || item.address || item.formatted || input.value;

                input.value = label;
                setCoordinates(lat, lng);
                showMap(lat, lng);

                suggestionsBox.classList.remove('show');
                suggestionsBox.innerHTML = '';

            });

        });
    }

    function fetchSuggestions(query) {

        if (activeRequest) {
            activeRequest.abort();
        }

        const controller = new AbortController();
        activeRequest = controller;

        fetch(AUTOCOMPLETE_URL + '?q=' + encodeURIComponent(query), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: controller.signal
        })
            .then(function (res) {
                if (!res.ok) throw new Error('Gagal mengambil data alamat');
                return res.json();
            })
            .then(function (data) {
                const items = Array.isArray(data) ? data : (data.data || data.results || []);
                renderSuggestions(items);
            })
            .catch(function (err) {
                if (err.name === 'AbortError') return;
                console.error('Geocoding autocomplete error:', err);
                suggestionsBox.innerHTML = `
                    <div class="address-suggestion-empty">
                        Gagal memuat saran alamat. Periksa koneksi atau konfigurasi API key.
                    </div>`;
                suggestionsBox.classList.add('show');
            });
    }

    input.addEventListener('input', function () {

        const query = this.value.trim();

        clearTimeout(debounceTimer);

        if (query.length < 3) {
            suggestionsBox.classList.remove('show');
            suggestionsBox.innerHTML = '';
            return;
        }

        debounceTimer = setTimeout(function () {
            fetchSuggestions(query);
        }, 350);

    });

    // Suggestions dropdown juga muncul lagi kalau user klik ulang
    // input yang sudah ada isinya (misal mau cari alamat baru)
    input.addEventListener('focus', function () {
        if (this.value.trim().length >= 3 && suggestionsBox.innerHTML.trim() !== '') {
            suggestionsBox.classList.add('show');
        }
    });

    document.addEventListener('click', function (e) {
        if (!wrapper.contains(e.target)) {
            suggestionsBox.classList.remove('show');
        }
    });

    // ==========================================================
    // PREFILL (mode edit — sudah ada lat/lng tersimpan)
    // ==========================================================
    const initialLat = parseFloat(latInput.value);
    const initialLng = parseFloat(lngInput.value);

    if (!isNaN(initialLat) && !isNaN(initialLng)) {
        setTimeout(function () {
            showMap(initialLat, initialLng);
        }, 150);
    }

})();
</script>
@endpush