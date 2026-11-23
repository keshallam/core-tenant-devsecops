<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | CoreTenant</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo-coretenant.png') }}">

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/designsystem.css') }}">
    <link rel="stylesheet" href="{{ asset('css/scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tenant.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tenant-create.css') }}">
    
    <link rel="stylesheet" href="{{ asset('css/reminder.css') }}">
    <link rel="stylesheet" href="{{ asset('css/activity-log.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom-select.css') }}">
    @stack('styles')

</head>

<body>

<script>
    // Terapkan state collapsed SEBELUM sidebar sempat digambar lebar,
    // supaya gak ada efek "kedip" (lebar dulu baru nyempit) tiap
    // pindah halaman / reload.
    (function () {
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }
    })();
</script>

<div class="wrapper">

    @include('partials.sidebar')

    <div class="main-content">

        @include('partials.navbar')

        <div class="page-content">

            @yield('content')

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="{{ asset('js/custom-select.js') }}"></script>
<script>
    // Toggle sidebar collapse/expand lewat tombol hamburger di navbar.
    // Pakai event delegation (dengar klik di seluruh document) supaya
    // gak tergantung timing kapan tombolnya ada di DOM — lebih kebal
    // dibanding querySelector + addEventListener biasa.
    document.addEventListener('click', function (e) {

        const toggleBtn = e.target.closest('.menu-toggle');

        if (!toggleBtn) return;

        document.body.classList.toggle('sidebar-collapsed');

        localStorage.setItem(
            'sidebarCollapsed',
            document.body.classList.contains('sidebar-collapsed')
        );

    });
</script>

@stack('scripts')

</body>

</html>