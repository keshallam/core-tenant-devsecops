<div class="user-welcome">
    <h1>Selamat datang, {{ explode(' ', auth()->user()->name)[0] }}.</h1>
    <p>Berikut ringkasan data tenant hingga saat ini.</p>
</div>

<div class="user-top-grid">

    <div class="user-card user-total-card">
        <span class="user-total-label">TOTAL TENANT</span>
        <div class="user-total-body">
            <h2 class="user-total-number">{{ $totalTenant }}</h2>
            <div class="user-total-icon"><i class="bi bi-people"></i></div>
        </div>
        <p class="user-total-desc">
            Jumlah total tenant yang terinput di sistem BP Batam Data Centre.
        </p>
    </div>

    <div class="user-card user-toptenant-card">
        <div class="top-title">
            <div class="top-title-icon"><i class="bi bi-trophy-fill"></i></div>
            <div>
                <h5>Top 10 Tenant</h5>
                <small>Berdasarkan nilai abonemen yang diberikan kepada BP Batam</small>
            </div>
        </div>

        <div class="user-top-table-wrapper">
            <table class="user-top-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Tenant</th>
                        <th>Lokasi Penempatan</th>
                        <th class="text-right">Nilai Abonemen (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topTenants as $tenant)
                        <tr>
                            <td>
                                <div class="user-top-rank-badge rank-{{ $loop->iteration }}">
                                    @if($loop->iteration == 1)
                                        <i class="bi bi-trophy-fill"></i>
                                    @elseif($loop->iteration == 2)
                                        <i class="bi bi-award-fill"></i>
                                    @elseif($loop->iteration == 3)
                                        <i class="bi bi-award-fill"></i>
                                    @else
                                        {{ $loop->iteration }}
                                    @endif
                                </div>
                            </td>
                            <td class="user-top-name">{{ $tenant->tenant_name }}</td>
                            <td>{{ $tenant->room_name ?? '-' }}</td>
                            <td class="text-right user-top-value">
                                {{ number_format($tenant->nilai_abonemen,0,',','.') }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@php
    // Ambil opsi filter unik dari data tenant yang sedang tampil di halaman ini
    $locationOptions = $latestTenant->pluck('room_name')->filter()->unique()->sort()->values();
    $rackOptions      = $latestTenant->pluck('rack_number')->filter()->unique()->sort()->values();
    $serviceOptions   = $latestTenant->pluck('service_type')->filter()->unique()->sort()->values();
@endphp

<div class="user-toolbar">

    <div class="user-search-box">
        <i class="bi bi-search"></i>
        <input id="userSearchInput" type="text" placeholder="Cari tenant berdasarkan nama...">
    </div>

    @include('components.custom-select', [
        'id'          => 'userLocationFilter',
        'name'        => 'location_filter',
        'placeholder' => 'Semua Lokasi',
        'options'     => $locationOptions,
    ])

    @include('components.custom-select', [
        'id'          => 'userRackFilter',
        'name'        => 'rack_filter',
        'placeholder' => 'Semua Rack',
        'options'     => $rackOptions,
    ])

    @include('components.custom-select', [
        'id'          => 'userServiceFilter',
        'name'        => 'service_filter',
        'placeholder' => 'Semua Layanan',
        'options'     => $serviceOptions,
    ])

</div>

{{--
    UPDATED — ditambahkan id="userTenantCard" di sini.
    Elemen ini adalah "batas" area yang akan diganti isinya lewat AJAX
    setiap kali pagination diklik, TANPA reload halaman penuh — jadi
    posisi scroll kamu tidak akan pernah lompat ke atas lagi.
--}}
<div class="tenant-card user-tenant-card" id="userTenantCard">

    <div class="table-wrapper">
        <table class="user-simple-table" id="userTenantTable">
            <thead>
                <tr>
                    <th>NAMA TENANT</th>
                    <th>LOKASI PENEMPATAN</th>
                    <th>NOMOR RACK</th>
                    <th>JENIS LAYANAN</th>
                </tr>
            </thead>
            <tbody>
                @foreach($latestTenant as $tenant)
                    <tr
                        data-name="{{ strtolower($tenant->tenant_name) }}"
                        data-location="{{ $tenant->room_name ?? '' }}"
                        data-rack="{{ $tenant->rack_number ?? '' }}"
                        data-service="{{ $tenant->service_type ?? '' }}"
                    >
                        <td>
                            <div class="tenant-info">
                                <div class="tenant-logo">
                                    @if($tenant->tenant_photo)
                                        <img src="{{ asset('storage/'.$tenant->tenant_photo) }}" alt="Tenant">
                                    @else
                                        <span>{{ strtoupper(substr($tenant->tenant_name,0,2)) }}</span>
                                    @endif
                                </div>
                                <div class="user-tenant-name">{{ $tenant->tenant_name }}</div>
                            </div>
                        </td>
                        <td>{{ $tenant->room_name ?? '-' }}</td>
                        <td>{{ $tenant->rack_number ?? '-' }}</td>
                        <td>
                            @php
                                $serviceClass = match($tenant->service_type) {
                                    'Dedicated Rack'  => 'dedicated',
                                    'Colocation'      => 'colocation',
                                    'Managed Service' => 'managed',
                                    'VPS'             => 'vps',
                                    default           => 'dedicated',
                                };
                            @endphp
                            <span class="service-badge {{ $serviceClass }}">
                                {{ $tenant->service_type ?? '-' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <div class="table-info">
            Menampilkan <strong>{{ $latestTenant->firstItem() }}</strong> -
            <strong>{{ $latestTenant->lastItem() }}</strong> dari
            <strong>{{ $latestTenant->total() }}</strong> tenant
        </div>
        <div class="table-pagination">
            {{ $latestTenant->links('pagination.pill') }}
        </div>
    </div>

</div>

@push('scripts')
<script>
(function(){

    const container = document.getElementById('userTenantCard');
    if (!container) return;

    function getTbody(){
        const table = container.querySelector('#userTenantTable');
        return table ? table.querySelector('tbody') : null;
    }

    // =====================================================
    // SEARCH + FILTER (Nama, Lokasi, Rack, Layanan)
    // UPDATED: tbody sekarang di-ambil ULANG setiap kali fungsi
    // dipanggil (bukan disimpan sekali di variabel), supaya tetap
    // valid walaupun isi tabel baru saja diganti oleh AJAX pagination.
    // =====================================================

    const userSearchInput    = document.getElementById('userSearchInput');
    const userLocationFilter = document.getElementById('userLocationFilter');
    const userRackFilter     = document.getElementById('userRackFilter');
    const userServiceFilter  = document.getElementById('userServiceFilter');

    let debounce;

    function runUserFilter(){

        const tbody = getTbody();
        if (!tbody) return;

        const keyword     = (userSearchInput?.value || '').trim().toLowerCase();
        const locationVal  = userLocationFilter?.value || '';
        const rackVal      = userRackFilter?.value || '';
        const serviceVal   = userServiceFilter?.value || '';

        const rows = tbody.querySelectorAll('tr');
        let visible = 0;

        rows.forEach(row => {

            if (row.id === 'user-search-empty') return;

            const name     = row.dataset.name || '';
            const location = row.dataset.location || '';
            const rack     = row.dataset.rack || '';
            const service  = row.dataset.service || '';

            const matchKeyword  = !keyword || name.includes(keyword);
            const matchLocation = !locationVal || location === locationVal;
            const matchRack     = !rackVal || rack === rackVal;
            const matchService  = !serviceVal || service === serviceVal;

            if (matchKeyword && matchLocation && matchRack && matchService) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }

        });

        let emptyRow = document.getElementById('user-search-empty');

        if (visible === 0) {
            if (!emptyRow) {
                emptyRow = document.createElement('tr');
                emptyRow.id = 'user-search-empty';
                emptyRow.innerHTML = `
                    <td colspan="4" style="padding:40px;text-align:center;">
                        <i class="bi bi-search" style="font-size:24px;color:#CBD5E1;"></i>
                        <div style="margin-top:8px;font-size:12px;font-weight:600;color:#334155;">
                            Tenant tidak ditemukan
                        </div>
                    </td>
                `;
                tbody.appendChild(emptyRow);
            }
        } else {
            emptyRow?.remove();
        }
    }

    userSearchInput?.addEventListener('input', function () {
        clearTimeout(debounce);
        debounce = setTimeout(runUserFilter, 250);
    });

    userLocationFilter?.addEventListener('change', runUserFilter);
    userRackFilter?.addEventListener('change', runUserFilter);
    userServiceFilter?.addEventListener('change', runUserFilter);

    // =====================================================
    // AJAX PAGINATION — inti dari perbaikan yang diminta.
    // Klik nomor halaman / Next / Prev TIDAK reload halaman penuh,
    // hanya isi #userTenantCard yang diganti, sehingga posisi scroll
    // tidak pernah lompat ke atas.
    // =====================================================

    function loadPage(url){

        container.classList.add('is-loading');

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(res){ return res.text(); })
        .then(function(html){

            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newContainer = doc.getElementById('userTenantCard');

            if (newContainer) {

                container.innerHTML = newContainer.innerHTML;

                // Update URL di address bar tanpa reload (supaya bisa
                // di-refresh / di-share tetap di halaman yang sama)
                window.history.pushState({}, '', url);

                // Terapkan lagi filter/pencarian yang mungkin sedang aktif,
                // supaya konsisten di halaman baru
                runUserFilter();

            } else {
                // Fallback kalau struktur halaman tidak dikenali
                window.location.href = url;
            }

        })
        .catch(function(){
            // Fallback kalau AJAX gagal (misal koneksi terputus)
            window.location.href = url;
        })
        .finally(function(){
            container.classList.remove('is-loading');
        });

    }

    // Event delegation: menangani klik pada link pagination, TERMASUK
    // link baru yang ikut terganti setelah AJAX (karena pakai delegation
    // di container, bukan addEventListener langsung ke tiap <a>)
    container.addEventListener('click', function(e){

        const link = e.target.closest('.table-pagination a');
        if (!link) return;

        e.preventDefault();

        const href = link.getAttribute('href');
        if (!href || href === '#') return;

        loadPage(href);

    });

    // Dukungan tombol Back/Forward browser, supaya tetap konsisten
    // dengan history yang di-push di atas
    window.addEventListener('popstate', function(){
        loadPage(window.location.href);
    });

})();
</script>
@endpush