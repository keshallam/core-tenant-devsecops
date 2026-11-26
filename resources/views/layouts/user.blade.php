<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - CoreTenant</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom-select.css') }}">
</head>
<body class="user-layout-body">

    @php
        $nameParts = explode(' ', auth()->user()->name);
        $initials  = strtoupper(substr($nameParts[0] ?? '', 0, 1) . substr($nameParts[1] ?? '', 0, 1));
    @endphp

    <header class="user-topbar">

        <div class="user-topbar-brand">
            <img src="{{ asset('images/logo-bpbatam.png') }}" class="user-topbar-logo-img" alt="BP Batam">
            <div class="user-topbar-brand-text">
                <strong>BP BATAM</strong>
                <span>DATA CENTRE</span>
            </div>
        </div>

        <div class="user-topbar-divider"></div>

        <div class="user-topbar-title">
            <img src="{{ asset('images/logo-coretenant.png') }}" class="user-topbar-title-logo" alt="CoreTenant">
            <span>CoreTenant</span>
        </div>

        <div class="user-topbar-account">

            <div class="user-topbar-account-text">
                <strong>{{ $nameParts[0] }} {{ $nameParts[1] ?? '' }}</strong>
                <span>{{ ucfirst(auth()->user()->role) }}</span>
            </div>

            <div class="user-topbar-avatar">{{ $initials }}</div>

            <form action="{{ route('logout') }}" method="POST" class="user-logout-form">
                @csrf
                <button type="submit" class="user-logout-btn" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>

        </div>

    </header>

    <main class="user-main-content">
        @yield('content')
    </main>

    @stack('scripts')

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js" integrity="sha384-FcQlsUOd0TJjROrBxhJdUhXTUgNJQxTMcxZe6nHbaEfFL1zjQ+bq/uRoBQxb0KMo" crossorigin="anonymous"></script>
<script src="{{ asset('js/custom-select.js') }}"></script>
</body>
</html>