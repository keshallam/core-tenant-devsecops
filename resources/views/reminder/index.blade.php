@extends('layouts.app')

@section('title', 'Reminder Kontrak')

@section('content')

<link rel="stylesheet" href="{{ asset('css/reminder.css') }}">

<div class="reminder-page">

    {{-- HEADER --}}
    <div class="reminder-page-header">

        <div>

            <h2>Reminder Kontrak</h2>

            <p>
                Dashboard
                <i class="bi bi-chevron-right"></i>
                Reminder Kontrak
            </p>

        </div>

    </div>

    {{-- RINGKASAN ANGKA --}}
    <div class="stats-grid reminder-stats-grid">

        <div class="stats-card">

            <div class="stats-icon">
                <i class="bi bi-calendar-check"></i>
            </div>

            <div class="stat-text">
                <span>Total Kontrak</span>
                <h2>{{ $totalKontrak }}</h2>
            </div>

        </div>

        <div class="stats-card">

            <div class="stats-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>

            <div class="stat-text">
                <span>&le; 30 Hari Lagi</span>
                <h2>{{ $urgentCount }}</h2>
            </div>

        </div>

        <div class="stats-card">

            <div class="stats-icon">
                <i class="bi bi-clock-history"></i>
            </div>

            <div class="stat-text">
                <span>31 - 90 Hari Lagi</span>
                <h2>{{ $warningCount }}</h2>
            </div>

        </div>

        <div class="stats-card">

            <div class="stats-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>

            <div class="stat-text">
                <span>Sudah Berakhir</span>
                <h2>{{ $expiredCount }}</h2>
            </div>

        </div>

    </div>

    {{-- DAFTAR KONTRAK --}}
    <div class="tenant-card reminder-list-card">

        <div class="tenant-card-header">

            <div class="tenant-title">
                <h3>Daftar Kontrak</h3>
            </div>

            <div class="tenant-tools">

                <form method="GET" id="reminderFilterForm" class="reminder-filter-form">

                    <div class="dash-search">

                        <i class="bi bi-search dash-search-icon"></i>

                        <input
                            type="text"
                            name="search"
                            class="dash-search-input"
                            placeholder="Cari tenant, PIC, instansi..."
                            value="{{ request('search') }}">

                    </div>

                    <select
                        name="status"
                        class="table-filter"
                        onchange="document.getElementById('reminderFilterForm').submit()">

                        <option value="">Semua Status</option>

                        <option value="expired" @selected(request('status') == 'expired')>
                            Sudah Berakhir
                        </option>

                        <option value="urgent" @selected(request('status') == 'urgent')>
                            &le; 30 Hari Lagi
                        </option>

                        <option value="warning" @selected(request('status') == 'warning')>
                            31 - 90 Hari Lagi
                        </option>

                        <option value="safe" @selected(request('status') == 'safe')>
                            &gt; 90 Hari Lagi
                        </option>

                    </select>

                </form>

            </div>

        </div>

        <div class="reminder-page-grid">

            @forelse($tenants as $tenant)

                @php
                    $days = now()->startOfDay()->diffInDays($tenant->contract_end, false);
                @endphp

                <div class="reminder-page-item">

                    <div class="reminder-page-item-top">

                        <div class="reminder-page-item-text">

                            <h6>{{ $tenant->tenant_name }}</h6>

                            <span class="reminder-page-item-sub">
                                {{ $tenant->institution ?? '-' }} &middot; {{ $tenant->pic_name ?? '-' }}
                            </span>

                        </div>

                        <i class="bi bi-calendar-event"></i>

                    </div>

                    <div class="reminder-page-item-date">

                        Berakhir
                        {{ \Carbon\Carbon::parse($tenant->contract_end)->translatedFormat('d M Y') }}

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

                    <button
                        type="button"
                        class="reminder-page-item-link btn-detail"
                        data-id="{{ $tenant->id }}">

                        Lihat Detail
                        <i class="bi bi-arrow-right"></i>

                    </button>

                </div>

            @empty

                <div class="reminder-page-empty">

                    <i class="bi bi-calendar-x"></i>

                    <p>Tidak ada kontrak yang sesuai kriteria.</p>

                </div>

            @endforelse

        </div>
        {{-- /.reminder-page-grid --}}

        <div class="table-footer">

            <div class="table-info">

                Menampilkan

                <strong>{{ $tenants->firstItem() ?? 0 }}</strong>

                -

                <strong>{{ $tenants->lastItem() ?? 0 }}</strong>

                dari

                <strong>{{ $tenants->total() }}</strong>

                data

            </div>

            <div class="table-pagination">

                {{ $tenants->appends(request()->query())->links('pagination.dashboard') }}

            </div>

        </div>

    </div>
    {{-- /.reminder-list-card --}}

</div>
{{-- /.reminder-page --}}

@include('tenant.components.tenant-detail-modal')

@push('scripts')
<script>
    // Filter otomatis submit saat berhenti mengetik (debounce),
    // supaya kata kunci ikut ke query string tanpa perlu tombol cari.
    (function(){
        const input = document.querySelector('.reminder-filter-form .dash-search-input');
        const form = document.getElementById('reminderFilterForm');
        let debounce;

        if (input && form) {
            input.addEventListener('input', function(){
                clearTimeout(debounce);
                debounce = setTimeout(() => form.submit(), 500);
            });
        }
    })();
</script>
@endpush

@endsection