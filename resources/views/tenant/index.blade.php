@extends('layouts.app')

@section('title', 'Data Tenant')

@section('content')
<div class="tenant-page-header">

    <div>

        <h1>Data Tenant</h1>

        <p>Kelola seluruh data tenant Data Centre BP Batam</p>

    </div>

    <a href="{{ route('tenant.create') }}" class="btn-add-tenant">
    
        <span class="btn-icon-chip">
            <i class="bi bi-plus-lg"></i>
        </span>
    
        Tambah Tenant
    
    </a>
</div>

<!-- ===========================
        FILTER DATA
=========================== -->

<div class="tenant-filter-card">

    <!-- Header Filter -->
    <div class="tenant-filter-header">

        <div class="filter-title">

            <i class="bi bi-funnel"></i>

            <span>Filter Data</span>

        </div>

        <button
            type="button"
            id="toggleFilter"
            class="filter-toggle">

            <i class="bi bi-chevron-down"></i>

        </button>

    </div>

    <!-- Body Filter -->
    <div
        id="filterBody"
        class="tenant-filter-body">

        <form
            method="GET"
            action="{{ route('tenant.index') }}">

            <div class="filter-grid">

                <!-- Status PKS -->
                <div class="form-group-modern">

                    <label>Status PKS</label>

                    <select
                        name="status"
                        class="filter-select">

                        <option value="">Semua Status</option>

                        <option value="Sudah"
                            {{ request('status')=='Sudah' ? 'selected' : '' }}>
                            Sudah PKS
                        </option>

                        <option value="Belum"
                            {{ request('status')=='Belum' ? 'selected' : '' }}>
                            Belum PKS
                        </option>

                    </select>

                </div>

                <!-- Instansi -->
                <div class="form-group-modern">

                    <label>Instansi</label>

                    <select
                        name="institution"
                        class="filter-select">

                        <option value="">Semua Instansi</option>

                        <option value="BUMN"
                            {{ request('institution')=='BUMN' ? 'selected' : '' }}>
                            BUMN
                        </option>

                        <option value="BUMD"
                            {{ request('institution')=='BUMD' ? 'selected' : '' }}>
                            BUMD
                        </option>

                        <option value="Pemerintahan"
                            {{ request('institution')=='Pemerintahan' ? 'selected' : '' }}>
                            Pemerintahan
                        </option>

                        <option value="Swasta"
                            {{ request('institution')=='Swasta' ? 'selected' : '' }}>
                            Swasta
                        </option>

                        <option value="Lainnya"
                            {{ request('institution')=='Lainnya' ? 'selected' : '' }}>
                            Lainnya
                        </option>

                    </select>

                </div>

                <!-- Lokasi Penempatan -->
                <div class="form-group-modern">

                    <label>Lokasi Penempatan</label>

                    <select
                        name="room_name"
                        class="filter-select">

                        <option value="">Semua Lokasi</option>

                        <option value="Kalimantan" {{ request('room_name')=='Kalimantan' ? 'selected' : '' }}>Kalimantan</option>

                        <option value="Jawa" {{ request('room_name')=='Jawa' ? 'selected' : '' }}>Jawa</option>

                        <option value="Sulawesi" {{ request('room_name')=='Sulawesi' ? 'selected' : '' }}>Sulawesi</option>

                        <option value="Maluku" {{ request('room_name')=='Maluku' ? 'selected' : '' }}>Maluku</option>

                        <option value="Papua" {{ request('room_name')=='Papua' ? 'selected' : '' }}>Papua</option>

                        <option value="Bali" {{ request('room_name')=='Bali' ? 'selected' : '' }}>Bali</option>

                        <option value="Nusantara" {{ request('room_name')=='Nusantara' ? 'selected' : '' }}>Nusantara</option>

                    </select>

                </div>

                <!-- Jenis Layanan -->
                <div class="form-group-modern">

                    <label>Jenis Layanan</label>

                    <select
                        name="service_type"
                        class="filter-select">

                        <option value="">Semua Layanan</option>

                        <option value="Colocation"
                            {{ request('service_type')=='Colocation' ? 'selected' : '' }}>
                            Colocation
                        </option>

                        <option value="VPS"
                            {{ request('service_type')=='VPS' ? 'selected' : '' }}>
                            VPS
                        </option>

                    </select>

                </div>

                <!-- Urutkan -->
                <div class="form-group-modern">

                    <label>Urutkan</label>

                    <select
                        name="sort"
                        class="filter-select">

                        <option value="latest"
                            {{ request('sort')=='latest' ? 'selected' : '' }}>
                            Terbaru
                        </option>

                        <option value="oldest"
                            {{ request('sort')=='oldest' ? 'selected' : '' }}>
                            Terlama
                        </option>

                        <option value="name_asc"
                            {{ request('sort')=='name_asc' ? 'selected' : '' }}>
                            A - Z
                        </option>

                        <option value="name_desc"
                            {{ request('sort')=='name_desc' ? 'selected' : '' }}>
                            Z - A
                        </option>

                    </select>

                </div>

            </div>

            <!-- Footer Filter -->
            <div class="filter-footer">

                <a
                    href="{{ route('tenant.index') }}"
                    class="btn-refresh">

                    <i class="bi bi-arrow-clockwise"></i>

                    Refresh

                </a>

                <button
                    type="submit"
                    class="btn-filter">
                
                    <span class="btn-icon-chip">
                        <i class="bi bi-funnel"></i>
                    </span>
                
                    Terapkan Filter
                
                </button>

            </div>

        </form>

    </div>

</div>
<div class="tenant-table-card">

    <!-- Header -->

    <div class="tenant-table-header">

        <div class="table-title">

            <div class="table-title-icon">

                <i class="bi bi-layout-text-sidebar-reverse"></i>

            </div>

            <span>Daftar Tenant</span>

        </div>

        <div class="table-toolbar">

            <div class="table-search">

                <i class="bi bi-search"></i>

                <input
                    id="liveSearch"
                    type="text"
                    placeholder="Cari tenant, PIC, nomor PKS...">

            </div>

            <button class="btn-export excel">

                <i class="bi bi-file-earmark-excel"></i>

                Excel

            </button>

            <button class="btn-export pdf">

                <i class="bi bi-file-earmark-pdf"></i>

                PDF

            </button>

        </div>

    </div>

    <!-- Body -->

    <div class="tenant-card-body">

        <div class="tenant-table-wrapper">

            <table class="tenant-table">

                <thead>

                    <tr>

                    <th width="38">No</th>

                    <th width="190">Nama Tenant</th>

                    <th width="120">PIC</th>

                    <th width="110">No HP</th>

                    <th width="90">Instansi</th>

                    <th width="100">Status</th>

                    <th width="120">Berakhir Kontrak</th>

                    <th width="110">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($tenants as $tenant)

                        <tr>

                            <td>
                                {{ $tenants->firstItem() + $loop->index }}
                            </td>

                            <td>

                                <div class="tenant-info">

                                    <div class="tenant-logo">

                                        @if($tenant->tenant_photo)

                                            <img
                                                src="{{ asset('storage/'.$tenant->tenant_photo) }}"
                                                alt="Tenant">

                                        @else

                                            <span>
                                                {{ strtoupper(substr($tenant->tenant_name,0,2)) }}
                                            </span>

                                        @endif

                                    </div>

                                    <div>

                                        <div class="tenant-name">
                                            {{ $tenant->tenant_name }}
                                        </div>

                                        <div class="tenant-location">

                                            <i class="bi bi-geo-alt"></i>

                                            {{ $tenant->room_name }}

                                        </div>

                                        <div class="tenant-rack">

                                            Rack {{ $tenant->rack_number }}

                                            <span>|</span>

                                            <span class="service-mini">
                                                {{ $tenant->service_type }}
                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>{{ $tenant->pic_name }}</td>

                            <td>{{ $tenant->pic_phone }}</td>

                            <td>

                                @switch($tenant->institution)

                                    @case('Pemerintahan')
                                        <span class="institution-badge government">
                                            Pemerintahan
                                        </span>
                                        @break

                                    @case('BUMN')
                                        <span class="institution-badge bumn">
                                            BUMN
                                        </span>
                                        @break

                                    @case('BUMD')
                                        <span class="institution-badge bumd">
                                            BUMD
                                        </span>
                                        @break

                                    @case('Swasta')
                                        <span class="institution-badge private">
                                            Swasta
                                        </span>
                                        @break

                                    @default
                                        <span class="institution-badge other">
                                            {{ $tenant->institution }}
                                        </span>

                                @endswitch

                            </td>

                            <td>

                                @if($tenant->pks_status == 'Sudah')

                                    <span class="status-badge success">

                                        <span class="dot"></span>

                                        Sudah PKS

                                    </span>

                                @else

                                    <span class="status-badge warning">

                                        <span class="dot"></span>

                                        Belum PKS

                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($tenant->contract_end)

                                    {{ \Carbon\Carbon::parse($tenant->contract_end)->format('d M Y') }}

                                @else

                                    -

                                @endif

                            </td>

                            <td>

                                <div class="table-actions">

                                    <button
                                        class="action-btn view btn-detail"
                                        data-id="{{ $tenant->id }}">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                    <a
                                        href="{{ route('tenant.edit',$tenant->id) }}"
                                        class="action-btn edit">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                    {{--
                                        UPDATED — ganti onclick="confirm(...)" bawaan
                                        browser dengan modal custom (lihat
                                        partials.confirm-modal di bawah).
                                    --}}
                                    <form
                                        action="{{ route('tenant.destroy',$tenant->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        data-confirm
                                        data-variant="danger"
                                        data-confirm-icon="bi-trash3"
                                        data-confirm-title="Hapus tenant ini?"
                                        data-confirm-message="&quot;{{ $tenant->tenant_name }}&quot; akan dipindahkan ke Recycle Bin. Kamu masih bisa memulihkannya nanti."
                                        data-confirm-button="Ya, Hapus">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-btn delete">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="text-center">

                                Belum ada data tenant

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="tenant-table-footer">

            <div class="table-info">

                Menampilkan

                <strong>{{ $tenants->firstItem() }}</strong>

                -

                <strong>{{ $tenants->lastItem() }}</strong>

                dari

                <strong>{{ $tenants->total() }}</strong>

                data

            </div>

            <div class="table-pagination">

                {{ $tenants->links('pagination::bootstrap-4') }}

            </div>

            <div class="table-limit">

                <select
                    name="per_page"
                    class="table-limit-select"
                    onchange="this.form.submit()">

                    <option
                        value="20"
                        {{ request('per_page',20)==20?'selected':'' }}>
                        20 / halaman
                    </option>

                    <option
                        value="50"
                        {{ request('per_page')==50?'selected':'' }}>
                        50 / halaman
                    </option>

                    <option
                        value="100"
                        {{ request('per_page')==100?'selected':'' }}>
                        100 / halaman
                    </option>

                </select>

            </div>

        </div>

    </div>

</div>

{{--
    UPDATED — komponen popup baru (floating card, sama persis dengan
    yang dipakai di dashboard). Path include TIDAK berubah, hanya isi
    filenya yang diganti total.
--}}
@include('tenant.components.tenant-detail-modal')
@include('components.export-modal')
{{-- Modal konfirmasi generik (dipakai tombol hapus di atas) --}}
@include('partials.confirm-modal')

@push('scripts')
<script>

/*
    UPDATED — PENTING:
    Blok lama di sini dulu berisi:
        document.querySelectorAll('.btn-detail').forEach(...)
        ... fetch('/tenant/'+id) ... bootstrap.Offcanvas ...
    itu DIHAPUS karena sekarang penanganan klik tombol detail + fetch
    + render popup SUDAH ditangani otomatis oleh script di dalam
    tenant-detail-modal.blade.php (event delegation berbasis
    document.addEventListener('click', ...)). Jadi popup di halaman
    ini otomatis identik dengan popup di dashboard, tanpa duplikasi
    kode dan tanpa risiko bentrok/error lagi.
*/

// ===========================
// FILTER TOGGLE
// ===========================

const toggleFilter = document.getElementById('toggleFilter');
const filterBody = document.getElementById('filterBody');

if(toggleFilter && filterBody){

    toggleFilter.addEventListener('click', function(){

        filterBody.classList.toggle('show');

        const icon = this.querySelector('i');

        icon.classList.toggle('bi-chevron-down');
        icon.classList.toggle('bi-chevron-up');

    });

}

// ===========================
// ENTERPRISE LIVE SEARCH
// Nama Tenant | PIC | No HP
// ===========================

const searchInput = document.getElementById("liveSearch");

if (searchInput) {

    let debounce;

    const tbody = document.querySelector(".tenant-table tbody");

    searchInput.addEventListener("input", function () {

        clearTimeout(debounce);

        debounce = setTimeout(() => {

            const keyword = this.value.trim().toLowerCase();

            const rows = tbody.querySelectorAll("tr");

            let visible = 0;

            rows.forEach(row => {

                const cells = row.querySelectorAll("td");

                // Lewati row kosong
                if (cells.length < 8) return;

                // ===========================
                // Hanya cari 3 kolom
                // ===========================

                const tenantName = cells[1].innerText.toLowerCase();
                const picName    = cells[2].innerText.toLowerCase();
                const picPhone   = cells[3].innerText.toLowerCase();

                if (
                    tenantName.includes(keyword) ||
                    picName.includes(keyword) ||
                    picPhone.includes(keyword)
                ) {

                    row.style.display = "";
                    row.style.opacity = "0";

                    requestAnimationFrame(() => {

                        row.style.transition = ".2s";
                        row.style.opacity = "1";

                    });

                    visible++;

                } else {

                    row.style.display = "none";

                }

            });

            // ===========================
            // Empty State
            // ===========================

            let emptyRow = document.getElementById("search-empty");

            if (visible === 0) {

                if (!emptyRow) {

                    emptyRow = document.createElement("tr");

                    emptyRow.id = "search-empty";

                    emptyRow.innerHTML = `
                        <td colspan="8" style="padding:55px;text-align:center;">
                            <i class="bi bi-search" style="font-size:34px;color:#CBD5E1;"></i>

                            <div style="margin-top:12px;font-size:15px;font-weight:600;color:#334155;">
                                Tenant tidak ditemukan
                            </div>

                            <div style="margin-top:4px;font-size:12px;color:#94A3B8;">
                                Cari berdasarkan Nama Tenant, Nama PIC, atau No HP PIC.
                            </div>
                        </td>
                    `;

                    tbody.appendChild(emptyRow);

                }

            } else {

                emptyRow?.remove();

            }

        }, 250);

    });

}
</script>
@endpush

@endsection