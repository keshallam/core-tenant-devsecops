<div class="sidebar">

    <div class="sidebar-brand">

        <img
            src="{{ asset('images/logo-coretenant.png') }}"
            class="sidebar-logo"
            alt="CoreTenant">

        <div class="sidebar-brand-text">

            <h2>CoreTenant</h2>

            <span>by BP Batam</span>

        </div>

    </div>

    {{--
        UPDATED — ROLE-BASED MENU:
        Section "MAIN MENU" (Data Tenant, Recycle Bin) dan "MONITORING"
        (Reminder Kontrak) sekarang HANYA muncul untuk role admin.
        Role user cuma melihat "Dashboard" saja. Ditambahkan juga
        section baru "ADMINISTRASI" berisi link "Management User",
        khusus admin.
    --}}

    <div class="sidebar-section">

        <p class="sidebar-title">
            MAIN MENU
        </p>

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           title="Dashboard">

            <i class="bi bi-grid-fill"></i>

            <span class="sidebar-label">Dashboard</span>

        </a>

        @if(auth()->user()->role === 'admin')

        {{--
            UPDATED — FIX ACTIVE STATE:
            Sebelumnya pakai request()->routeIs('tenant.*') yang juga
            match route 'tenant.recycle' (karena sama-sama diawali
            "tenant."), jadi link ini ikut nyala saat lagi di halaman
            Recycle Bin. Sekarang di-whitelist eksplisit hanya ke
            route CRUD tenant biasa, tidak termasuk recycle/restore/
            forceDelete.
        --}}
        <a href="{{ route('tenant.index') }}"
           class="sidebar-link {{ request()->routeIs(['tenant.index','tenant.create','tenant.store','tenant.show','tenant.edit','tenant.update','tenant.destroy']) ? 'active' : '' }}"
           title="Data Tenant">

            <i class="bi bi-buildings-fill"></i>

            <span class="sidebar-label">Data Tenant</span>

        </a>

        <a href="{{ route('tenant.map') }}"
            class="sidebar-link {{ request()->routeIs('tenant.map') ? 'active' : '' }}"
            title="Peta Lokasi">

            <i class="bi bi-map-fill"></i>

            <span class="sidebar-label">Peta Lokasi</span>

        </a>

        <a href="{{ route('tenant.recycle') }}"
           class="sidebar-link {{ request()->routeIs('tenant.recycle') ? 'active' : '' }}"
           title="Recycle Bin">

            <i class="bi bi-trash-fill"></i>

            <span class="sidebar-label">Recycle Bin</span>

        </a>

        @endif

    </div>

    @if(auth()->user()->role === 'admin')

    <div class="sidebar-section">

        <p class="sidebar-title">
            MONITORING
        </p>

        <a href="{{ route('reminder.index') }}" class="sidebar-link {{ request()->routeIs('reminder.index') ? 'active' : '' }}">
            <i class="bi bi-bell"></i>
            <span class="sidebar-label">Reminder Kontrak</span>
        </a>
        
        <a href="{{ route('activity-log.index') }}" class="sidebar-link {{ request()->routeIs('activity-log.index') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            <span class="sidebar-label">Activity Log</span>
        </a>

    </div>

    <div class="sidebar-section">

        <p class="sidebar-title">
            ADMINISTRASI
        </p>

        <a href="{{ route('user-management.index') }}"
           class="sidebar-link {{ request()->routeIs('user-management.*') ? 'active' : '' }}"
           title="Management User">

            <i class="bi bi-people-fill"></i>

            <span class="sidebar-label">Management User</span>

        </a>

    </div>

    @endif

    <div class="sidebar-profile">

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="logout-btn" title="Logout">

                <i class="bi bi-box-arrow-right"></i>

                <span class="sidebar-label">Logout</span>

            </button>

        </form>

    </div>

</div>