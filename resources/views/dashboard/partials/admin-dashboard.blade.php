<div class="dashboard-grid">

    <div class="dashboard-left">

        <div class="stats-grid">

            <div class="stats-card blue">
                <div class="stats-icon"><i class="bi bi-buildings"></i></div>
                <div class="stat-text">
                    <span>Total Tenant</span>
                    <h2>{{ $totalTenant }}</h2>
                </div>
            </div>

            <div class="stats-card green">
                <div class="stats-icon"><i class="bi bi-patch-check"></i></div>
                <div class="stat-text">
                    <span>Sudah PKS</span>
                    <h2>{{ $sudahPKS }}</h2>
                </div>
            </div>

            <div class="stats-card orange">
                <div class="stats-icon"><i class="bi bi-file-earmark-text"></i></div>
                <div class="stat-text">
                    <span>Belum PKS</span>
                    <h2>{{ $belumPKS }}</h2>
                </div>
            </div>

            <div class="stats-card red">
                <div class="stats-icon"><i class="bi bi-calendar-event"></i></div>
                <div class="stat-text">
                    <span>Kontrak Berakhir</span>
                    <h2>{{ $akanBerakhir }}</h2>
                </div>
            </div>

        </div>

        <!-- LOCATION ANALYTICS (admin only) -->
        <div class="analytics-card">
            <div class="analytics-header">
                <div>
                    <h3>Presentase Location</h3>
                    <p>Persentase tenant berdasarkan lokasi penempatan</p>
                </div>
                <div class="analytics-date">Update {{ now()->translatedFormat('d M Y') }}</div>
            </div>

            <div class="analytics-body">

                <div class="analytics-left">
                    <div class="analytics-summary">
                        <div class="analytics-number">{{ number_format($locationPercentage,1) }}%</div>
                        <div class="analytics-info">
                            <strong>{{ $totalLocation }} / {{ $totalTenant }}</strong>
                            <span>Tenant Terdistribusi</span>
                        </div>
                    </div>
                    <div class="location-chart">
                        <canvas id="locationChart"></canvas>
                    </div>
                </div>

                <div class="analytics-right">
                    <div class="top-title">
                        <h5>Top 10 Tenant</h5>
                        <small>Berdasarkan Nilai Abonemen</small>
                    </div>
                    <div class="top-tenant-list">
                        @forelse($topTenants as $tenant)
                            <div class="top-tenant-item">
                                <div class="tenant-rank">{{ sprintf('%02d', $loop->iteration) }}</div>
                                <div class="tenant-detail">
                                    <strong>{{ $tenant->tenant_name }}</strong>
                                    <span>Rp {{ number_format($tenant->nilai_abonemen,0,',','.') }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted mt-4">Belum ada data</div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

        {{--
            UPDATED — ditambahkan id="adminTenantCard" di sini.
            Elemen ini adalah "batas" area yang akan diganti isinya lewat
            AJAX setiap kali pagination diklik, TANPA reload halaman
            penuh — jadi posisi scroll tidak akan pernah lompat ke atas.
        --}}
        <div class="tenant-card" id="adminTenantCard">

            <div class="tenant-card-header">
                <div class="tenant-title"><h3>Data Tenant Terbaru</h3></div>

                <div class="tenant-tools">
                    <div class="dash-search">
                        <i class="bi bi-search dash-search-icon"></i>
                        <input id="dashSearchInput" type="text" class="dash-search-input"
                               placeholder="Cari tenant, PIC, instansi...">
                    </div>

                    <select id="dashStatusFilter" class="table-filter">
                        <option value="">Semua Status</option>
                        <option value="Sudah PKS">Sudah PKS</option>
                        <option value="Belum PKS">Belum PKS</option>
                    </select>

                    <select id="dashInstitutionFilter" class="table-filter">
                        <option value="">Semua Instansi</option>
                        <option value="BUMN">BUMN</option>
                        <option value="BUMD">BUMD</option>
                        <option value="Pemerintahan">Pemerintahan</option>
                        <option value="Swasta">Swasta</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>

                    <button type="button" class="btn-export" title="Export"><i class="bi bi-download"></i></button>

                    <a href="{{ route('tenant.index') }}" class="btn-all">Lihat Semua</a>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="modern-table" id="dashTenantTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tenant</th>
                            <th>PIC</th>
                            <th>No HP PIC</th>
                            <th>Instansi</th>
                            <th>Status PKS</th>
                            <th>Berakhir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestTenant as $tenant)
                        <tr>
                            <td class="text-center">{{ $latestTenant->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="tenant-info">
                                    <div class="tenant-logo">
                                        @if($tenant->tenant_photo)
                                            <img src="{{ asset('storage/'.$tenant->tenant_photo) }}" alt="Tenant">
                                        @else
                                            <span>{{ strtoupper(substr($tenant->tenant_name,0,2)) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="tenant-name">{{ $tenant->tenant_name }}</div>
                                        <div class="tenant-location">
                                            <i class="bi bi-geo-alt"></i> {{ $tenant->room_name ?? '-' }}
                                        </div>
                                        <div class="tenant-rack">
                                            Rack {{ $tenant->rack_number ?? '-' }}
                                            <span>|</span>
                                            <span class="service-mini">{{ $tenant->service_type ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $tenant->pic_name }}</td>
                            <td>{{ $tenant->pic_phone }}</td>
                            <td>{{ $tenant->institution }}</td>
                            <td>
                                @if($tenant->pks_status == 'Sudah')
                                    <span class="status-badge success"><span class="dot"></span>Sudah PKS</span>
                                @else
                                    <span class="status-badge warning"><span class="dot"></span>Belum PKS</span>
                                @endif
                            </td>
                            <td>
                                @if($tenant->contract_end)
                                    {{ \Carbon\Carbon::parse($tenant->contract_end)->translatedFormat('d M Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <button class="action-btn btn-detail" data-id="{{ $tenant->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>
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
                    <strong>{{ $latestTenant->total() }}</strong> data
                </div>
                <div class="table-pagination">
                    {{ $latestTenant->links('pagination.dashboard') }}
                </div>
            </div>

        </div>

    </div>
    {{-- /.dashboard-left --}}

    <!-- REMINDER CARD (admin only) -->
    <div class="dashboard-card reminder-card">
        <div class="reminder-sections">

            <div class="reminder-section reminder-section-contract">
                <div class="reminder-section-header">
                    <h6>Contract Reminder</h6>
                    <span class="reminder-section-count">{{ $reminder->count() }}</span>
                </div>
                <div class="reminder-list">
                @forelse($reminder as $tenant)
                    @php
                        $days = now()->diffInDays($tenant->contract_end, false);
                        $reminderTier = $days < 0
                            ? 'danger'
                            : ($days <= 30
                                ? 'danger'
                                : ($days <= 90 ? 'warning' : 'safe'));
                    @endphp
                    <div class="reminder-item reminder-item-{{ $reminderTier }}">
                            <div class="reminder-header">
                                <div class="reminder-text">
                                    <h6>{{ $tenant->tenant_name }}</h6>
                                    <p>Berakhir {{ \Carbon\Carbon::parse($tenant->contract_end)->format('d M Y') }}</p>
                                </div>
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            @if($days < 0)
                                <span class="status-chip danger">Kontrak Berakhir</span>
                            @elseif($days <= 30)
                                <span class="status-chip danger">{{ $days }} Hari Lagi</span>
                            @elseif($days <= 90)
                                <span class="status-chip warning">{{ $days }} Hari Lagi</span>
                            @else
                                <span class="status-chip success">{{ $days }} Hari Lagi</span>
                            @endif
                        </div>
                    @empty
                        <p class="activity-empty">Tidak ada kontrak.</p>
                    @endforelse
                </div>
            </div>

            <div class="reminder-section reminder-section-activity">
                <div class="reminder-section-header">
                    <h6>Activity Log</h6>
                    <span class="reminder-section-count">{{ $activities->count() }}</span>
                </div>
                <div class="activity-feed">
                    @php
                        $activityIcon = [
                            'tenant_created'  => 'bi-plus-circle-fill',
                            'tenant_updated'  => 'bi-pencil-fill',
                            'tenant_deleted'  => 'bi-trash-fill',
                            'tenant_restored' => 'bi-arrow-counterclockwise',
                            'user_login'      => 'bi-box-arrow-in-right',
                        ];
                        $activityLabel = [
                            'tenant_created'  => 'menambahkan tenant',
                            'tenant_updated'  => 'memperbarui data tenant',
                            'tenant_deleted'  => 'menghapus tenant',
                            'tenant_restored' => 'mengaktifkan kembali tenant',
                            'user_login'      => 'login ke sistem',
                        ];
                    @endphp
                    @forelse($activities as $activity)
                        <div class="activity-item">
                            <div class="activity-icon activity-{{ $activity->type }}">
                                <i class="bi {{ $activityIcon[$activity->type] ?? 'bi-info-circle-fill' }}"></i>
                            </div>
                            <div class="activity-body">
                                <p>
                                    <strong>{{ $activity->user->name ?? 'System' }}</strong>
                                    {{ $activityLabel[$activity->type] ?? ($activity->description ?? 'melakukan aktivitas') }}
                                    @if($activity->tenant_name)
                                        <span class="activity-tenant">{{ $activity->tenant_name }}</span>
                                    @endif
                                </p>
                                <span class="activity-time">{{ $activity->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="activity-empty">Belum ada aktivitas.</div>
                    @endforelse
                </div>
            </div>

            <div class="reminder-section reminder-section-map">
                <div class="reminder-section-header">
                    <h6>Tenant Location</h6>
                    <span class="reminder-section-count">{{ $tenantMapMarkers->count() }}</span>
                </div>
                <div id="tenantLocationMap" class="tenant-location-map"></div>
            </div>

        </div>
    </div>

</div>

@include('tenant.components.tenant-detail-modal')
@include('components.export-modal')

<div id="locationOverlay" class="location-overlay">
    <div class="location-overlay-backdrop" id="locationOverlayBackdrop"></div>
    <div class="location-overlay-inner">
        <div class="location-overlay-header">
            <div class="location-overlay-header-left">
                <div class="location-overlay-icon"><i class="bi bi-geo-alt-fill"></i></div>
                <div>
                    <h2 class="location-overlay-title" id="locationOverlayTitle">-</h2>
                    <p class="location-overlay-subtitle" id="locationOverlaySubtitle">-</p>
                </div>
            </div>
            <button type="button" class="location-overlay-close" id="locationOverlayClose">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="location-tenant-list" id="locationTenantGrid"></div>
    </div>
</div>

@once
    @push('scripts')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" integrity="sha384-sHL9NAb7lN7rfvG5lfHpm643Xkcjzp4jFvuavGOndn6pjVqS6ny56CAt3nsEVT4H" crossorigin="anonymous" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" integrity="sha384-pmjIAcz2bAn0xukfxADbZIb3t8oRT9Sv0rvO+BR5Csr6Dhqq+nZs59P0pPKQJkEV" crossorigin="anonymous" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" integrity="sha384-wgw+aLYNQ7dlhK47ZPK7FRACiq7ROZwgFNg0m04avm4CaXS+Z9Y7nMu8yNjBKYC+" crossorigin="anonymous" />
        <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" integrity="sha384-cxOPjt7s7Iz04uaHJceBmS+qpjv2JkIHNVcuOrM+YHwZOmJGBXI00mdUXEq65HTH" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" integrity="sha384-eXVCORTRlv4FUUgS/xmOyr66XBVraen8ATNLMESp92FKXLAMiKkerixTiBvXriZr" crossorigin="anonymous"></script>
    @endpush
@endonce

@push('scripts')
<script>
const locationChartData = @json($locationChart);
const locationDetail = @json($locationDetail);
const tenantMapMarkers = @json($tenantMapMarkers);

/* ===== LOCATION CHART — versi lebih hidup =====
   - Tiap bar punya warna sendiri (bukan satu warna oranye flat),
     nuansa dingin (indigo/blue/sky/emerald) senada dengan aksen
     "91.7%" & radial glow di card ini.
   - Animasi masuk bertahap (cascade) per bar, bukan semua muncul
     bersamaan.
   - Label angka kecil muncul di atas tiap bar mengikuti tinggi bar
     saat animasi berjalan.
   - Bar dengan nilai tertinggi otomatis dapat penanda "★ Terbanyak".
   - Saat di-hover, shadow di bawah bar ikut menyala sesuai warna
     bar itu sendiri (highlight per bar, bukan satu warna generik).
*/
const ctx = document.getElementById('locationChart');

function drawRoundedBar(ctx, x, y, width, height, radius){
    const r = Math.min(radius, width / 2, Math.abs(height) / 2);
    ctx.beginPath();
    ctx.moveTo(x, y + height - r);
    ctx.lineTo(x, y + r);
    ctx.quadraticCurveTo(x, y, x + r, y);
    ctx.lineTo(x + width - r, y);
    ctx.quadraticCurveTo(x + width, y, x + width, y + r);
    ctx.lineTo(x + width, y + height - r);
    ctx.quadraticCurveTo(x + width, y + height, x + width - r, y + height);
    ctx.lineTo(x + r, y + height);
    ctx.quadraticCurveTo(x, y + height, x, y + height - r);
    ctx.closePath();
}

function hexToRgba(hex, alpha){
    const h = hex.replace('#','');
    const r = parseInt(h.substring(0,2),16);
    const g = parseInt(h.substring(2,4),16);
    const b = parseInt(h.substring(4,6),16);
    return `rgba(${r},${g},${b},${alpha})`;
}

// Palet warna berbeda per bar
const barPalette = [
    { base:'#818CF8', light:'#A5B4FC' },
    { base:'#60A5FA', light:'#93C5FD' },
    { base:'#38BDF8', light:'#7DD3FC' },
    { base:'#34D399', light:'#6EE7B7' },
    { base:'#FBBF24', light:'#FCD34D' },
    { base:'#FB923C', light:'#FDBA74' },
    { base:'#F472B6', light:'#F9A8D4' },
    { base:'#A78BFA', light:'#C4B5FD' },
];

const barLabelsArr   = Object.keys(locationChartData);
const barColors      = barLabelsArr.map((_, i) => barPalette[i % barPalette.length].base);
const barColorsLight = barLabelsArr.map((_, i) => barPalette[i % barPalette.length].light);

const trackPlugin = {
    id:'trackPlugin',
    beforeDatasetsDraw(chart){
        const {ctx, chartArea:{top, bottom}} = chart;
        const meta = chart.getDatasetMeta(0);
        ctx.save();
        meta.data.forEach(function(bar){
            const width = bar.width;
            const x = bar.x - width / 2;
            drawRoundedBar(ctx, x, top, width, bottom - top, width / 2);
            ctx.fillStyle = '#E5E7EB';
            ctx.fill();
        });
        ctx.restore();
    }
};

// Bar + shadow-nya digambar manual di sini (bukan lewat backgroundColor
// bawaan Chart.js) supaya shadow-nya bisa ikut warna bar masing-masing,
// dan menyala lebih terang saat bar itu di-hover.
const shadowPlugin = {
    id:'shadowPlugin',
    beforeDatasetsDraw(chart){
        const {ctx} = chart;
        const meta = chart.getDatasetMeta(0);
        const active = chart.getActiveElements();
        const hoverIndex = active.length ? active[0].index : null;

        meta.data.forEach(function(bar, i){
            const isHover = i === hoverIndex;
            const color = isHover ? (barColorsLight[i] || barColors[i]) : (barColors[i] || '#818CF8');

            ctx.save();
            ctx.shadowColor = hexToRgba(barColors[i] || '#818CF8', isHover ? .55 : .25);
            ctx.shadowBlur = isHover ? 26 : 14;
            ctx.shadowOffsetY = 8;

            const width = bar.width;
            const x = bar.x - width / 2;
            drawRoundedBar(ctx, x, bar.y, width, bar.base - bar.y, width / 2);
            ctx.fillStyle = color;
            ctx.fill();
            ctx.restore();
        });
    }
};

// Label angka kecil di atas tiap bar
const valueLabelPlugin = {
    id:'valueLabelPlugin',
    afterDatasetsDraw(chart){
        const {ctx} = chart;
        const meta = chart.getDatasetMeta(0);
        ctx.save();
        ctx.font = '700 10px Inter, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'bottom';
        meta.data.forEach(function(bar, i){
            const value = chart.data.datasets[0].data[i];
            if (!value) return;
            ctx.fillStyle = 'rgba(255,255,255,.85)';
            ctx.fillText(value, bar.x, bar.y - 6);
        });
        ctx.restore();
    }
};

// Penanda "★ Terbanyak" di atas bar dengan nilai tertinggi
const topBadgePlugin = {
    id:'topBadgePlugin',
    afterDatasetsDraw(chart){
        const data = chart.data.datasets[0].data;
        const maxVal = Math.max(...data);
        if (!maxVal) return;
        const topIndex = data.indexOf(maxVal);
        const meta = chart.getDatasetMeta(0);
        const bar = meta.data[topIndex];
        if (!bar) return;

        const {ctx} = chart;
        ctx.save();
        ctx.font = '600 8.5px Inter, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillStyle = barColors[topIndex] || '#818CF8';
        ctx.fillText('★ Terbanyak', bar.x, bar.y - 20);
        ctx.restore();
    }
};

let chart;

if (ctx) {
    ctx.style.cursor = 'pointer';

    chart = new Chart(ctx, {
        plugins:[trackPlugin, shadowPlugin, valueLabelPlugin, topBadgePlugin],
        type: 'bar',
        data: {
            labels: barLabelsArr,
            datasets: [{
                label: 'value',
                data: Object.values(locationChartData),
                backgroundColor: barColors,
                hoverBackgroundColor: barColorsLight,
                borderRadius: 100,
                borderSkipped: false,
                barThickness: 8,
                maxBarThickness: 10,
                categoryPercentage: .42,
                barPercentage: .75
            }]
        },
        options: {
            responsive: true,
            animation:{
                duration: 900,
                easing: 'easeOutQuart',
                delay(context){
                    // Cascade: tiap bar mulai tumbuh 90ms lebih lambat
                    // dari bar sebelumnya, bukan semua bersamaan.
                    return context.type === 'data' ? context.dataIndex * 90 : 0;
                }
            },
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip:{
                    backgroundColor:'#0F172A',
                    padding:12,
                    cornerRadius:12,
                    displayColors:false,
                    titleFont:{ size:11, weight:'600' },
                    bodyFont:{ size:11 },
                    callbacks:{ label(context){ return context.raw+' Tenant'; } }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks:{ color:'#64748B', font:{ size:10, weight:'600' } }
                },
                y: {
                    beginAtZero: true,
                    ticks: { maxTicksLimit: 5, precision: 0, font: { size: 10 }, color: '#94A3B8' },
                    grid: { color: 'rgba(148,163,184,.15)', drawBorder: false },
                    border: { display: false }
                }
            }
        }
    });

    ctx.onclick = function(evt){
        const points = chart.getElementsAtEventForMode(evt, 'nearest', { intersect:true }, true);
        if(points.length){
            const index = points[0].index;
            const location = chart.data.labels[index];
            openLocationOverlay(location);
        }
    };
}

/* ===== POPUP LOKASI ===== */
const locationOverlay = document.getElementById('locationOverlay');
const locationOverlayBackdrop = document.getElementById('locationOverlayBackdrop');
const locationOverlayClose = document.getElementById('locationOverlayClose');
const locationOverlayTitle = document.getElementById('locationOverlayTitle');
const locationOverlaySubtitle = document.getElementById('locationOverlaySubtitle');
const locationTenantGrid = document.getElementById('locationTenantGrid');

if (locationOverlay && locationOverlay.parentElement !== document.body) {
    document.body.appendChild(locationOverlay);
}

function openLocationOverlay(location){
    if(!locationOverlay) return;
    locationOverlayTitle.textContent = location;
    const tenants = locationDetail[location] || [];

    if(locationOverlaySubtitle){
        locationOverlaySubtitle.textContent = tenants.length
            ? tenants.length+' Tenant terdaftar di lokasi ini'
            : 'Belum ada tenant terdaftar';
    }

    // F4: escape data tenant sebelum dimasukkan ke innerHTML (cegah Stored XSS)
    function escapeHtml(value){
        return String(value ?? '').replace(/[&<>"']/g, function(c){
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
        });
    }

    if(tenants.length){
        locationTenantGrid.innerHTML = tenants.map(function(tenant, index){
            return `
                <div class="location-tenant-row" style="animation-delay:${index * 40}ms">
                    <div class="location-tenant-icon"><i class="bi bi-building"></i></div>
                    <div class="location-tenant-info">
                        <div class="location-tenant-name">${escapeHtml(tenant.tenant_name)}</div>
                        <div class="location-tenant-rack">
                            <i class="bi bi-hdd-rack"></i> No. Rack: ${escapeHtml(tenant.rack_number ?? '-')}
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }else{
        locationTenantGrid.innerHTML = `<div class="location-empty">Belum ada tenant di lokasi ini.</div>`;
    }

    locationOverlay.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeLocationOverlay(){
    if(!locationOverlay) return;
    locationOverlay.classList.remove('show');
    document.body.style.overflow = '';
}

locationOverlayClose?.addEventListener('click', closeLocationOverlay);
locationOverlayBackdrop?.addEventListener('click', closeLocationOverlay);
document.addEventListener('keydown', function(e){ if(e.key === 'Escape') closeLocationOverlay(); });

/* ===== TENANT LOCATION MAP ===== */
(function initTenantLocationMap(){
    const container = document.getElementById('tenantLocationMap');
    if (!container) return;

    if (!tenantMapMarkers || tenantMapMarkers.length === 0) {
        container.innerHTML = `
            <div style="display:flex;align-items:center;justify-content:center;height:100%;
                        color:rgba(255,255,255,.4);font-size:11px;text-align:center;padding:0 12px;">
                Belum ada tenant dengan titik lokasi.<br>Isi alamat lewat form Tambah/Edit Tenant.
            </div>
        `;
        return;
    }

    const map = L.map(container, { zoomControl: true, attributionControl: false, scrollWheelZoom: true });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const clusterGroup = L.markerClusterGroup({
        iconCreateFunction: function (cluster) {
            return L.divIcon({
                html: `<div class="leaflet-cluster-custom" style="width:36px;height:36px;">${cluster.getChildCount()}</div>`,
                className: '',
                iconSize: L.point(36, 36)
            });
        }
    });

    const bounds = [];

    tenantMapMarkers.forEach(function (tenant) {
        const lat = parseFloat(tenant.latitude);
        const lng = parseFloat(tenant.longitude);
        if (isNaN(lat) || isNaN(lng)) return;
        bounds.push([lat, lng]);

        const marker = L.marker([lat, lng]);
        const statusLabel = tenant.pks_status === 'Sudah' ? 'Sudah PKS' : 'Belum PKS';

        marker.bindPopup(`
            <div class="tenant-map-popup">
                <strong>${tenant.tenant_name}</strong>
                <p>${tenant.alamat ?? '-'}</p>
                <span class="tenant-map-popup-inst">${tenant.institution ?? '-'}</span>
                <span class="tenant-map-popup-status">${statusLabel}</span>
                <button type="button" class="tenant-map-popup-btn btn-detail" data-id="${tenant.id}">
                    Lihat Detail
                </button>
            </div>
        `, { maxWidth: 200, minWidth: 160, autoPan: true, autoPanPadding: [10, 10], className: 'tenant-map-popup-compact' });

        clusterGroup.addLayer(marker);
    });

    map.addLayer(clusterGroup);

    if (bounds.length === 1) {
        map.setView(bounds[0], 15);
    } else if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [30, 30] });
    } else {
        map.setView([-6.2, 106.8], 5);
    }

    setTimeout(() => map.invalidateSize(), 200);
})();

/* =====================================================
   UPDATED — "Data Tenant Terbaru": SEARCH + FILTER + AJAX PAGINATION
   =====================================================
   Ditulis ulang jadi satu IIFE supaya:
   1. tbody selalu di-ambil ULANG tiap kali dibutuhkan (bukan disimpan
      sekali di variabel), supaya tetap valid setelah AJAX pagination
      mengganti isi tabel.
   2. Klik nomor halaman / Next / Prev TIDAK reload halaman penuh —
      hanya isi #adminTenantCard yang diganti lewat fetch(), sehingga
      posisi scroll tidak akan pernah lompat ke atas.
===================================================== */
(function(){

    const container = document.getElementById('adminTenantCard');
    if (!container) return;

    function getTbody(){
        const table = container.querySelector('#dashTenantTable');
        return table ? table.querySelector('tbody') : null;
    }

    const dashSearchInput       = document.getElementById('dashSearchInput');
    const dashStatusFilter      = document.getElementById('dashStatusFilter');
    const dashInstitutionFilter = document.getElementById('dashInstitutionFilter');

    let dashDebounce;

    function runDashFilter(){

        const dashTbody = getTbody();
        if (!dashTbody) return;

        const keyword        = (dashSearchInput?.value || '').trim().toLowerCase();
        const statusVal       = dashStatusFilter?.value || '';
        const institutionVal  = dashInstitutionFilter?.value || '';

        const rows = dashTbody.querySelectorAll('tr');
        let visible = 0;

        rows.forEach(row => {
            if (row.id === 'dash-search-empty') return;

            const cells = row.querySelectorAll('td');
            if (cells.length < 8) return;

            const tenantName   = cells[1].innerText.toLowerCase();
            const picName      = cells[2].innerText.toLowerCase();
            const picPhone     = cells[3].innerText.toLowerCase();
            const institution  = cells[4].innerText.trim();
            const status       = cells[5].innerText.trim();

            const matchKeyword     = !keyword || tenantName.includes(keyword) || picName.includes(keyword) || picPhone.includes(keyword);
            const matchStatus      = !statusVal || status === statusVal;
            const matchInstitution = !institutionVal || institution === institutionVal;

            if (matchKeyword && matchStatus && matchInstitution) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        let emptyRow = document.getElementById('dash-search-empty');

        if (visible === 0) {
            if (!emptyRow) {
                emptyRow = document.createElement('tr');
                emptyRow.id = 'dash-search-empty';
                emptyRow.innerHTML = `
                    <td colspan="8" style="padding:40px;text-align:center;">
                        <i class="bi bi-search" style="font-size:26px;color:#CBD5E1;"></i>
                        <div style="margin-top:10px;font-size:12px;font-weight:600;color:#334155;">
                            Tenant tidak ditemukan
                        </div>
                        <div style="margin-top:3px;font-size:10.5px;color:#94A3B8;">
                            Coba ubah kata kunci pencarian atau filter yang dipilih.
                        </div>
                    </td>
                `;
                dashTbody.appendChild(emptyRow);
            }
        } else {
            emptyRow?.remove();
        }
    }

    dashSearchInput?.addEventListener('input', function () {
        clearTimeout(dashDebounce);
        dashDebounce = setTimeout(runDashFilter, 250);
    });

    dashStatusFilter?.addEventListener('change', runDashFilter);
    dashInstitutionFilter?.addEventListener('change', runDashFilter);

    // ============ AJAX PAGINATION ============

    function loadPage(url){

        container.classList.add('is-loading');

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(res){ return res.text(); })
        .then(function(html){

            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newContainer = doc.getElementById('adminTenantCard');

            if (newContainer) {

                container.innerHTML = newContainer.innerHTML;

                window.history.pushState({}, '', url);

                runDashFilter();

            } else {
                window.location.href = url;
            }

        })
        .catch(function(){
            window.location.href = url;
        })
        .finally(function(){
            container.classList.remove('is-loading');
        });

    }

    // Event delegation: menangkap klik pagination, termasuk link baru
    // yang ikut terganti setelah AJAX (karena pakai delegation di
    // container, bukan addEventListener langsung ke tiap <a>)
    container.addEventListener('click', function(e){

        const link = e.target.closest('.table-pagination a');
        if (!link) return;

        e.preventDefault();

        const href = link.getAttribute('href');
        if (!href || href === '#') return;

        loadPage(href);

    });

    window.addEventListener('popstate', function(){
        loadPage(window.location.href);
    });

})();
</script>
@endpush