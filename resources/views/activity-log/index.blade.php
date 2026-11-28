@extends('layouts.app')

@section('content')

<div class="activity-log-page">

    <div class="alp-header">
        <div class="alp-header-icon"><i class="bi bi-clock-history"></i></div>
        <div>
            <h1>Activity Log</h1>
            <nav class="alp-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Activity Log</span>
            </nav>
        </div>
    </div>

    <div class="alp-stats">
        <div class="alp-stat">
            <div class="alp-stat-icon blue"><i class="bi bi-list-check"></i></div>
            <div class="alp-stat-text">
                <span>Total Aktivitas</span>
                <h2>{{ $stats['total_all'] }}</h2>
            </div>
        </div>
        <div class="alp-stat">
            <div class="alp-stat-icon green"><i class="bi bi-calendar-day"></i></div>
            <div class="alp-stat-text">
                <span>Hari Ini</span>
                <h2>{{ $stats['total_today'] }}</h2>
            </div>
        </div>
        <div class="alp-stat">
            <div class="alp-stat-icon orange"><i class="bi bi-calendar-week"></i></div>
            <div class="alp-stat-text">
                <span>Minggu Ini</span>
                <h2>{{ $stats['total_week'] }}</h2>
            </div>
        </div>
        <div class="alp-stat">
            <div class="alp-stat-icon purple"><i class="bi bi-calendar-month"></i></div>
            <div class="alp-stat-text">
                <span>Bulan Ini</span>
                <h2>{{ $stats['total_month'] }}</h2>
            </div>
        </div>
    </div>

    <div class="alp-card" id="activityLogCard">

        <div class="alp-card-header">
            <h3>Daftar Aktivitas</h3>

            <div class="alp-tools">
                <div class="alp-search">
                    <i class="bi bi-search"></i>
                    <input id="activitySearchInput" type="text"
                           value="{{ $search }}" placeholder="Cari user, tenant, deskripsi...">
                </div>

                <select id="activityPeriodFilter" class="alp-select">
                    <option value="all"   {{ $period === 'all'   ? 'selected' : '' }}>Semua Waktu</option>
                    <option value="week"  {{ $period === 'week'  ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Bulan Ini</option>
                </select>

                <select id="activityTypeFilter" class="alp-select">
                    <option value="">Semua Tipe</option>
                    <option value="tenant_created"  {{ $type === 'tenant_created'  ? 'selected' : '' }}>Tenant Ditambahkan</option>
                    <option value="tenant_updated"  {{ $type === 'tenant_updated'  ? 'selected' : '' }}>Tenant Diperbarui</option>
                    <option value="tenant_deleted"  {{ $type === 'tenant_deleted'  ? 'selected' : '' }}>Tenant Dihapus</option>
                    <option value="tenant_restored" {{ $type === 'tenant_restored' ? 'selected' : '' }}>Tenant Dipulihkan</option>
                    <option value="user_login"      {{ $type === 'user_login'      ? 'selected' : '' }}>Login</option>
                    {{-- F8: kejadian keamanan --}}
                    <option value="login_failed"    {{ $type === 'login_failed'    ? 'selected' : '' }}>Login Gagal</option>
                    <option value="login_lockout"   {{ $type === 'login_lockout'   ? 'selected' : '' }}>Login Dikunci</option>
                    <option value="user_password_reset" {{ $type === 'user_password_reset' ? 'selected' : '' }}>Reset Password</option>
                    <option value="tenant_exported" {{ $type === 'tenant_exported' ? 'selected' : '' }}>Ekspor Data</option>
                    <option value="document_accessed" {{ $type === 'document_accessed' ? 'selected' : '' }}>Akses Dokumen</option>
                    <option value="tenant_force_deleted" {{ $type === 'tenant_force_deleted' ? 'selected' : '' }}>Hapus Permanen</option>
                </select>
            </div>
        </div>

        <div class="alp-timeline">
            @php
                $activityIcon = [
                    'tenant_created'  => 'bi-plus-lg',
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
                <div class="alp-item">
                    <div class="alp-item-icon alp-{{ $activity->type }}">
                        <i class="bi {{ $activityIcon[$activity->type] ?? 'bi-info-circle-fill' }}"></i>
                    </div>
                    <div class="alp-item-body">
                        <p>
                            <strong>{{ $activity->user->name ?? (in_array($activity->type, ['login_failed', 'login_lockout']) ? 'Tidak dikenal' : 'System') }}</strong>
                            <span class="alp-action">{{ $activityLabel[$activity->type] ?? ($activity->description ?? 'melakukan aktivitas') }}</span>
                            @if($activity->tenant_name)
                                <span class="alp-tenant-chip">{{ $activity->tenant_name }}</span>
                            @endif
                        </p>
                        <span class="alp-time">
                            {{ $activity->created_at->translatedFormat('d M Y, H:i') }}
                            <i class="bi bi-dot"></i>
                            {{ $activity->created_at->diffForHumans() }}
                            @if($activity->ip_address)
                                <i class="bi bi-dot"></i>
                                <i class="bi bi-globe2"></i> {{ $activity->ip_address }}
                            @endif
                        </span>
                    </div>
                </div>
            @empty
                <div class="alp-empty">
                    <i class="bi bi-inbox"></i>
                    <p>Tidak ada aktivitas pada rentang ini</p>
                </div>
            @endforelse
        </div>

        <div class="alp-footer">
            <div class="alp-footer-info">
                Menampilkan <strong>{{ $activities->firstItem() ?? 0 }}</strong> -
                <strong>{{ $activities->lastItem() ?? 0 }}</strong> dari
                <strong>{{ $activities->total() }}</strong> data
            </div>
            <div class="alp-pagination">
                {{ $activities->links('pagination.dashboard') }}
            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
(function(){
    const periodFilter = document.getElementById('activityPeriodFilter');
    const typeFilter    = document.getElementById('activityTypeFilter');
    const searchInput   = document.getElementById('activitySearchInput');

    function applyFilter(){
        const params = new URLSearchParams(window.location.search);
        params.set('period', periodFilter.value);
        if (typeFilter.value) params.set('type', typeFilter.value); else params.delete('type');
        if (searchInput.value.trim()) params.set('search', searchInput.value.trim()); else params.delete('search');
        params.delete('page');
        window.location.href = window.location.pathname + '?' + params.toString();
    }

    periodFilter?.addEventListener('change', applyFilter);
    typeFilter?.addEventListener('change', applyFilter);
    let debounce;
    searchInput?.addEventListener('input', function(){
        clearTimeout(debounce);
        debounce = setTimeout(applyFilter, 500);
    });
})();
</script>
@endpush