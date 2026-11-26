<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CoreTenant</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ file_exists(public_path('css/login.css')) ? filemtime(public_path('css/login.css')) : time() }}">
</head>
<body class="login-body">

    <div class="login-page">

        {{-- ===== BACKGROUND FULL-WIDTH + KEN BURNS EFFECT ===== --}}
        <div class="login-bg-wrapper">
            <div class="login-bg"></div>
        </div>
        <div class="login-bg-overlay"></div>

        {{-- ===== PARTIKEL BINTANG MELAYANG ===== --}}
        <div class="login-particles" id="loginParticles"></div>

        {{-- ===== KONTEN KIRI: LOGO + TEKS ===== --}}
        <div class="login-content">

            <div class="login-topbar animate-in" style="--delay: .1s">

                <div class="login-brand-logo login-brand-logo-bpbatam">
                    <img src="{{ asset('images/logo-bpbatam.png') }}" alt="BP Batam">
                </div>

                <span class="login-brand-divider"></span>

                <div class="login-brand-logo login-brand-logo-bit">
                    <img src="{{ asset('images/logo-bit.png') }}" alt="BIT">
                </div>

            </div>

            <div class="login-hero-text">

                <h1 class="animate-in" style="--delay: .25s">
                    Connect. Manage.<br>
                    <span>Empower.</span>
                </h1>

                <p class="animate-in" style="--delay: .4s">One platform to manage tenants and empower data centre operations.</p>

                <div class="login-feature-list">

                    <div class="login-feature animate-in" style="--delay: .55s">
                        <div class="login-feature-icon"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <strong>Secure</strong>
                            <span>Data Protection</span>
                        </div>
                    </div>

                    <div class="login-feature animate-in" style="--delay: .65s">
                        <div class="login-feature-icon"><i class="bi bi-hdd-network"></i></div>
                        <div>
                            <strong>Integrated</strong>
                            <span>System</span>
                        </div>
                    </div>

                    <div class="login-feature animate-in" style="--delay: .75s">
                        <div class="login-feature-icon"><i class="bi bi-graph-up-arrow"></i></div>
                        <div>
                            <strong>Real-time</strong>
                            <span>Analytics</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        {{-- ===== CARD LOGIN — MELAYANG DI ATAS FOTO ===== --}}
        <div class="login-form-side animate-in-right" style="--delay: .3s">

            <div class="login-form-card login-float">

                <div class="login-welcome-badge">
                    <i class="bi bi-shield-check"></i>
                    Welcome Back!
                </div>

                <h2>Sign in to your account</h2>
                <p class="login-subtitle">Access the CoreTenant Portal</p>

                @if ($errors->any())
                    <div class="login-alert-error">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf

                    <div class="login-field">
                        <label for="username">Username</label>
                        <div class="login-input-group">
                            <i class="bi bi-person"></i>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                autofocus
                                required>
                        </div>
                    </div>

                    <div class="login-field">
                        <label for="password">Password</label>
                        <div class="login-input-group">
                            <i class="bi bi-lock"></i>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                required>
                            <button type="button" class="login-toggle-password" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="login-row">
                        <label class="login-checkbox">
                            <input type="checkbox" name="remember">
                            <span>Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="login-forgot">Lupa password?</a>
                        @endif
                    </div>

                    <button type="submit" class="login-submit-btn">
                        <span>Masuk</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

            </div>
        </div>

    </div>

    <script>
        // Toggle password visibility
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        toggleBtn?.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            this.innerHTML = isPassword
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';
        });

        // Generate floating particles
        (function generateParticles(){
            const container = document.getElementById('loginParticles');
            if (!container) return;

            const count = 28;

            for (let i = 0; i < count; i++) {
                const dot = document.createElement('span');
                dot.className = 'login-particle';

                const size = (Math.random() * 2.5 + 1).toFixed(1);
                const left = (Math.random() * 100).toFixed(2);
                const duration = (Math.random() * 14 + 12).toFixed(1);
                const delay = (Math.random() * -20).toFixed(1);
                const opacity = (Math.random() * 0.4 + 0.15).toFixed(2);

                dot.style.width = size + 'px';
                dot.style.height = size + 'px';
                dot.style.left = left + '%';
                dot.style.animationDuration = duration + 's';
                dot.style.animationDelay = delay + 's';
                dot.style.opacity = opacity;

                container.appendChild(dot);
            }
        })();

        // Ripple effect on submit button click
        (function initRipple(){
            const btn = document.querySelector('.login-submit-btn');
            if (!btn) return;

            btn.addEventListener('click', function (e) {
                const rect = btn.getBoundingClientRect();
                const ripple = document.createElement('span');
                const size = Math.max(rect.width, rect.height) * 2;

                ripple.className = 'login-ripple';
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';

                btn.appendChild(ripple);

                setTimeout(() => ripple.remove(), 650);
            });
        })();

        // Subtle input focus micro-interaction
        document.querySelectorAll('.login-input-group input').forEach(function (input) {
            input.addEventListener('focus', function () {
                this.closest('.login-input-group').classList.add('is-focused');
            });
            input.addEventListener('blur', function () {
                this.closest('.login-input-group').classList.remove('is-focused');
            });
        });
    </script>

</body>
</html>