@extends('layouts.app')

@section('title', 'Peta Lokasi Tenant')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tenant-map.css') }}">
@endpush

@section('content')

<div class="tmap-page">

    <!-- ===================== HEADER ===================== -->
    <div class="tmap-header">
        <div>
            <h2 class="tmap-title">Peta Lokasi Tenant</h2>
            <p class="tmap-breadcrumb">Dashboard / <span>Peta Lokasi Tenant</span></p>
        </div>

        <div class="tmap-header-stats">
            <div class="tmap-stat">
                <strong>{{ $totalMapped }}</strong>
                <span>Tenant Terpetakan</span>
            </div>
            <div class="tmap-stat-divider"></div>
            <div class="tmap-stat">
                <strong>{{ $totalTenant }}</strong>
                <span>Total Tenant</span>
            </div>
        </div>
    </div>

    <!-- ===================== TOOLBAR FILTER ===================== -->
    <div class="tmap-toolbar">

        <div class="tmap-search">
            <i class="bi bi-search"></i>
            <input type="text" id="tmapSearchInput" placeholder="Cari tenant, PIC, instansi...">
        </div>

        <select id="tmapStatusFilter" class="tmap-select">
            <option value="">Semua Status</option>
            <option value="Sudah">Sudah PKS</option>
            <option value="Belum">Belum PKS</option>
        </select>

        <select id="tmapInstitutionFilter" class="tmap-select">
            <option value="">Semua Instansi</option>
            <option value="BUMN">BUMN</option>
            <option value="BUMD">BUMD</option>
            <option value="Pemerintahan">Pemerintahan</option>
            <option value="Swasta">Swasta</option>
            <option value="Lainnya">Lainnya</option>
        </select>

        <div class="tmap-toolbar-count">
            <i class="bi bi-geo-alt-fill"></i>
            <span id="tmapVisibleCount">{{ $totalMapped }}</span> lokasi ditampilkan
        </div>

    </div>

    <!-- ===================== PETA FULL-WIDTH + PANEL MENGAMBANG ===================== -->
    <div class="tmap-map-wrapper">

        <div id="tenantFullMap" class="tmap-map"></div>

        <div class="tmap-float-panel">
            <div class="tmap-float-header">
                <h3>Daftar Lokasi</h3>
                <span class="tmap-float-count" id="tmapListCount">{{ $totalMapped }}</span>
            </div>

            <div class="tmap-float-body" id="tmapListBody">
                @forelse($tenants as $tenant)
                    <div class="tmap-list-item"
                         data-id="{{ $tenant->id }}"
                         data-name="{{ strtolower($tenant->tenant_name) }}"
                         data-pic="{{ strtolower($tenant->pic_name) }}"
                         data-institution="{{ $tenant->institution }}"
                         data-status="{{ $tenant->pks_status }}">

                        <div class="tmap-list-icon">
                            <i class="bi bi-building"></i>
                        </div>

                        <div class="tmap-list-info">
                            <div class="tmap-list-name">{{ $tenant->tenant_name }}</div>
                            <div class="tmap-list-address">
                                <i class="bi bi-geo-alt"></i> {{ $tenant->alamat ?? '-' }}
                            </div>
                            <div class="tmap-list-meta">
                                <span class="tmap-list-institution">{{ $tenant->institution ?? '-' }}</span>
                                @if($tenant->pks_status == 'Sudah')
                                    <span class="tmap-status-badge success">Sudah PKS</span>
                                @else
                                    <span class="tmap-status-badge warning">Belum PKS</span>
                                @endif
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="tmap-empty">
                        <i class="bi bi-pin-map"></i>
                        <p>Belum ada tenant dengan titik lokasi.</p>
                        <span>Isi alamat lewat form Tambah/Edit Tenant.</span>
                    </div>
                @endforelse

                <div class="tmap-empty" id="tmapSearchEmpty" style="display:none;">
                    <i class="bi bi-search"></i>
                    <p>Tenant tidak ditemukan</p>
                    <span>Coba ubah kata kunci pencarian atau filter.</span>
                </div>
            </div>
        </div>

    </div>

    <!-- ===================== TABEL FULL-WIDTH DI BAWAH PETA ===================== -->
    <div class="tmap-table-card">

        <div class="tmap-table-header">
            <h3>Detail Lokasi Tenant</h3>
            <span class="tmap-table-count">{{ $totalMapped }} data</span>
        </div>

        <div class="table-wrapper">
            <table class="modern-table" id="tmapTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tenant</th>
                        <th>Alamat</th>
                        <th>Instansi</th>
                        <th>Rack</th>
                        <th>Status PKS</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenants as $index => $tenant)
                        <tr class="tmap-table-row"
                            data-id="{{ $tenant->id }}"
                            data-name="{{ strtolower($tenant->tenant_name) }}"
                            data-pic="{{ strtolower($tenant->pic_name) }}"
                            data-institution="{{ $tenant->institution }}"
                            data-status="{{ $tenant->pks_status }}">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td style="text-align:left;">{{ $tenant->tenant_name }}</td>
                            <td style="text-align:left;">{{ $tenant->alamat ?? '-' }}</td>
                            <td>{{ $tenant->institution ?? '-' }}</td>
                            <td>{{ $tenant->rack_number ?? '-' }}</td>
                            <td>
                                @if($tenant->pks_status == 'Sudah')
                                    <span class="status-badge success"><span class="dot"></span>Sudah PKS</span>
                                @else
                                    <span class="status-badge warning"><span class="dot"></span>Belum PKS</span>
                                @endif
                            </td>
                            <td>
                                <button class="action-btn tmap-locate-btn" data-id="{{ $tenant->id }}" title="Lihat di peta">
                                    <i class="bi bi-geo-alt"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:40px;text-align:center;color:#94A3B8;">
                                Belum ada data lokasi tenant.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection

@push('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" integrity="sha384-sHL9NAb7lN7rfvG5lfHpm643Xkcjzp4jFvuavGOndn6pjVqS6ny56CAt3nsEVT4H" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" integrity="sha384-pmjIAcz2bAn0xukfxADbZIb3t8oRT9Sv0rvO+BR5Csr6Dhqq+nZs59P0pPKQJkEV" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" integrity="sha384-wgw+aLYNQ7dlhK47ZPK7FRACiq7ROZwgFNg0m04avm4CaXS+Z9Y7nMu8yNjBKYC+" crossorigin="anonymous" />
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" integrity="sha384-cxOPjt7s7Iz04uaHJceBmS+qpjv2JkIHNVcuOrM+YHwZOmJGBXI00mdUXEq65HTH" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" integrity="sha384-eXVCORTRlv4FUUgS/xmOyr66XBVraen8ATNLMESp92FKXLAMiKkerixTiBvXriZr" crossorigin="anonymous"></script>

    <script>
    (function(){

        const tenants = @json($tenants);

        const map = L.map('tenantFullMap', {
            zoomControl: true,
            attributionControl: true,
            scrollWheelZoom: true
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const clusterGroup = L.markerClusterGroup({
            iconCreateFunction: function (cluster) {
                return L.divIcon({
                    html: `<div class="tmap-cluster-icon">${cluster.getChildCount()}</div>`,
                    className: '',
                    iconSize: L.point(38, 38)
                });
            }
        });

        const markerById = {};
        const bounds = [];

        // F4: escape data tenant sebelum dimasukkan ke HTML popup (cegah Stored XSS)
        function escapeHtml(value){
            return String(value ?? '').replace(/[&<>"']/g, function(c){
                return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
            });
        }

        tenants.forEach(function (tenant) {
            const lat = parseFloat(tenant.latitude);
            const lng = parseFloat(tenant.longitude);
            if (isNaN(lat) || isNaN(lng)) return;

            bounds.push([lat, lng]);

            const marker = L.marker([lat, lng]);
            const statusLabel = tenant.pks_status === 'Sudah' ? 'Sudah PKS' : 'Belum PKS';
            const statusClass = tenant.pks_status === 'Sudah' ? 'success' : 'warning';

            marker.bindPopup(`
                <div class="tmap-popup">
                    <strong>${escapeHtml(tenant.tenant_name)}</strong>
                    <p>${escapeHtml(tenant.alamat ?? '-')}</p>
                    <div class="tmap-popup-footer">
                        <span class="tmap-popup-status ${statusClass}">${statusLabel}</span>
                        <span class="tmap-popup-inst">${escapeHtml(tenant.institution ?? '-')}</span>
                    </div>
                </div>
            `, { maxWidth: 220, minWidth: 180 });

            markerById[tenant.id] = marker;
            clusterGroup.addLayer(marker);
        });

        map.addLayer(clusterGroup);

        if (bounds.length === 1) {
            map.setView(bounds[0], 15);
        } else if (bounds.length > 1) {
            map.fitBounds(bounds, { padding: [40, 40] });
        } else {
            map.setView([-6.2, 106.8], 5);
        }

        setTimeout(() => map.invalidateSize(), 200);

        function flyToTenant(id){
            const marker = markerById[id];
            if (!marker) return;

            clusterGroup.zoomToShowLayer(marker, function () {
                map.setView(marker.getLatLng(), 16, { animate: true });
                marker.openPopup();
            });
        }

        document.querySelectorAll('.tmap-list-item').forEach(function(item){
            item.addEventListener('click', function(){
                document.querySelectorAll('.tmap-list-item').forEach(el => el.classList.remove('active'));
                this.classList.add('active');
                flyToTenant(this.dataset.id);
            });
        });

        document.querySelectorAll('.tmap-locate-btn').forEach(function(btn){
            btn.addEventListener('click', function(){
                flyToTenant(this.dataset.id);
                document.querySelector('.tmap-map-wrapper')?.scrollIntoView({ behavior:'smooth', block:'center' });
            });
        });

        const searchInput  = document.getElementById('tmapSearchInput');
        const statusFilter = document.getElementById('tmapStatusFilter');
        const instFilter   = document.getElementById('tmapInstitutionFilter');
        const emptyState    = document.getElementById('tmapSearchEmpty');
        const visibleCountEl = document.getElementById('tmapVisibleCount');
        const listCountEl    = document.getElementById('tmapListCount');

        let debounce;

        function matches(el, keyword, status, inst){
            const matchKeyword = !keyword
                || el.dataset.name.includes(keyword)
                || el.dataset.pic.includes(keyword);
            const matchStatus = !status || el.dataset.status === status;
            const matchInst   = !inst || el.dataset.institution === inst;
            return matchKeyword && matchStatus && matchInst;
        }

        function applyFilter(){
            const keyword = (searchInput.value || '').trim().toLowerCase();
            const status  = statusFilter.value;
            const inst    = instFilter.value;

            let visible = 0;

            document.querySelectorAll('.tmap-list-item').forEach(function(item){
                const show = matches(item, keyword, status, inst);
                item.style.display = show ? '' : 'none';

                const marker = markerById[item.dataset.id];
                if (marker) {
                    show ? clusterGroup.addLayer(marker) : clusterGroup.removeLayer(marker);
                }

                if (show) visible++;
            });

            document.querySelectorAll('.tmap-table-row').forEach(function(row){
                const show = matches(row, keyword, status, inst);
                row.style.display = show ? '' : 'none';
            });

            emptyState.style.display = visible === 0 ? 'flex' : 'none';
            visibleCountEl.textContent = visible;
            listCountEl.textContent = visible;
        }

        searchInput?.addEventListener('input', function(){
            clearTimeout(debounce);
            debounce = setTimeout(applyFilter, 200);
        });
        statusFilter?.addEventListener('change', applyFilter);
        instFilter?.addEventListener('change', applyFilter);

    })();
    </script>
@endpush