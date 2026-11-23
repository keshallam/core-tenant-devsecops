<nav class="topbar">

    <div class="topbar-left">

        <button class="menu-toggle">
            <i class="bi bi-list"></i>
        </button>

        <div class="page-title">

            <h2>@yield('page-title', 'Dashboard')</h2>

            <div class="page-breadcrumb">

                @yield('breadcrumb')

            </div>

        </div>

    </div>

    <div class="topbar-right">

        {{-- UPDATED: tombol notification (bell + notif-dot) dihapus sesuai permintaan --}}

        {{-- UPDATED: tombol dark mode sekarang difungsikan lewat script di bawah --}}
        <button class="icon-btn" id="darkModeToggle" title="Mode Gelap">
            <i class="bi bi-moon" id="darkModeIcon"></i>
        </button>

        {{-- UPDATED: bagian akun dibungkus jadi card bulat, senada dengan tombol dark mode di sebelahnya --}}
        <div class="account-card">

            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}">

            <div>

                <strong>{{ Auth::user()->name }}</strong>

                <span>Administrator</span>

            </div>

        </div>

    </div>

</nav>

<script>
(function(){

    const root = document.documentElement;
    const toggleBtn = document.getElementById('darkModeToggle');
    const icon = document.getElementById('darkModeIcon');

    function applyTheme(theme){
        if(theme === 'dark'){
            root.setAttribute('data-theme','dark');
            icon.classList.remove('bi-moon');
            icon.classList.add('bi-sun-fill');
        }else{
            root.removeAttribute('data-theme');
            icon.classList.remove('bi-sun-fill');
            icon.classList.add('bi-moon');
        }
    }

    applyTheme(localStorage.getItem('dcams-theme') || 'light');

    toggleBtn.addEventListener('click', function(){
        const current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        localStorage.setItem('dcams-theme', next);
        applyTheme(next);
    });

})();
</script>