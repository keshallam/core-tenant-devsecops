<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk | CoreTenant</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">

    <link rel="icon" type="image/png" href="{{ asset('images/logo-coretenant.png') }}">

    {{-- app.css bawaan Vite/Breeze tetap dimuat (reset dasar),
         tapi seluruh tampilan guest page ini pakai <style> sendiri
         di bawah supaya gak kebentur utility class Tailwind --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="guest-body">

    <div class="guest-glow guest-glow-1"></div>
    <div class="guest-glow guest-glow-2"></div>

    <div class="guest-wrapper">

        <div class="guest-card">

            <div class="guest-brand">

                <img src="{{ asset('images/logo-coretenant.png') }}" alt="CoreTenant" class="guest-logo">

                <span class="guest-brand-text">Core<span class="guest-brand-accent">Tenant</span></span>

            </div>

            {{ $slot }}

        </div>

        <p class="guest-footnote">
            &copy; {{ date('Y') }} BP Batam Data Centre. All rights reserved.
        </p>

    </div>

<style>

/* ====================================================================
   GUEST LAYOUT — dark glassmorphic (Login / Forgot Password / dll)
   ==================================================================== */

*{
    box-sizing:border-box;
}

.guest-body{
    margin:0;
    min-height:100vh;
    font-family:'Inter', sans-serif;
    color:#F1F5F9;
    background:#05070D;
    position:relative;
    overflow-x:hidden;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* glow ambient di belakang card, mirip referensi mockup */
.guest-glow{
    position:fixed;
    border-radius:50%;
    filter:blur(90px);
    pointer-events:none;
    z-index:0;
}

.guest-glow-1{
    width:520px;
    height:520px;
    top:-160px;
    left:50%;
    transform:translateX(-50%);
    background:radial-gradient(circle, rgba(37,99,235,.45) 0%, rgba(37,99,235,0) 70%);
}

.guest-glow-2{
    width:420px;
    height:420px;
    bottom:-140px;
    right:8%;
    background:radial-gradient(circle, rgba(34,211,238,.28) 0%, rgba(34,211,238,0) 70%);
}

.guest-wrapper{
    position:relative;
    z-index:1;
    width:100%;
    max-width:420px;
    padding:32px 20px;
    display:flex;
    flex-direction:column;
    align-items:center;
}

/* ================= CARD ================= */

.guest-card{
    width:100%;
    background:rgba(255,255,255,.05);
    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,.10);
    border-radius:24px;
    padding:36px 32px;
    box-shadow:
        0 30px 70px rgba(0,0,0,.55),
        inset 0 1px 0 rgba(255,255,255,.06);
}

.guest-brand{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    margin-bottom:26px;
}

.guest-logo{
    width:28px;
    height:28px;
    object-fit:contain;
    filter:drop-shadow(0 0 8px rgba(34,211,238,.5));
}

.guest-brand-text{
    font-size:14px;
    font-weight:700;
    color:#F1F5F9;
    letter-spacing:.2px;
}

.guest-brand-accent{
    color:#22D3EE;
}

.guest-footnote{
    position:relative;
    z-index:1;
    margin-top:22px;
    font-size:11px;
    color:rgba(241,245,249,.4);
    text-align:center;
}

/* ================= AUTH FORM ================= */

.auth-title{
    margin:0 0 6px;
    font-size:24px;
    font-weight:800;
    color:#FFFFFF;
    text-align:center;
    letter-spacing:.2px;
}

.auth-subtitle{
    margin:0 0 26px;
    font-size:12.5px;
    line-height:1.6;
    color:rgba(241,245,249,.55);
    text-align:center;
}

.auth-status{
    margin-bottom:18px;
    padding:10px 14px;
    border-radius:12px;
    background:rgba(34,197,94,.12);
    border:1px solid rgba(34,197,94,.3);
    color:#4ADE80;
    font-size:12px;
    font-weight:600;
    text-align:center;
}

.auth-field{
    margin-bottom:16px;
}

.auth-field label{
    display:block;
    margin-bottom:7px;
    font-size:11.5px;
    font-weight:600;
    color:rgba(241,245,249,.6);
    text-transform:uppercase;
    letter-spacing:.5px;
}

.auth-input-group{
    position:relative;
    display:flex;
    align-items:center;
}

.auth-input-icon{
    position:absolute;
    left:16px;
    font-size:14px;
    color:rgba(241,245,249,.35);
    pointer-events:none;
    transition:.2s;
}

.auth-input{
    width:100%;
    height:48px;
    padding:0 16px 0 44px;
    border:1px solid rgba(255,255,255,.10);
    border-radius:14px;
    background:rgba(255,255,255,.04);
    font-size:13.5px;
    font-family:inherit;
    color:#F1F5F9;
    transition:.2s;
}

.auth-input::placeholder{
    color:rgba(241,245,249,.28);
}

.auth-input:focus{
    outline:none;
    border-color:#2563EB;
    background:rgba(37,99,235,.06);
    box-shadow:0 0 0 4px rgba(37,99,235,.15);
}

.auth-input:focus ~ .auth-input-icon,
.auth-input-group:focus-within .auth-input-icon{
    color:#60A5FA;
}

.auth-toggle-password{
    position:absolute;
    right:14px;
    background:none;
    border:none;
    padding:4px;
    font-size:14px;
    color:rgba(241,245,249,.4);
    cursor:pointer;
    transition:.2s;
}

.auth-toggle-password:hover{
    color:rgba(241,245,249,.75);
}

.auth-error{
    display:block;
    margin-top:7px;
    font-size:11.5px;
    color:#F87171;
}

.auth-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin:20px 0 24px;
    flex-wrap:wrap;
    gap:8px;
}

.auth-remember{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:12px;
    color:rgba(241,245,249,.6);
    cursor:pointer;
}

.auth-remember input{
    width:15px;
    height:15px;
    accent-color:#2563EB;
}

.auth-link{
    font-size:12px;
    font-weight:600;
    color:#60A5FA;
    text-decoration:none;
}

.auth-link:hover{
    color:#93C5FD;
    text-decoration:underline;
}

.auth-submit{
    width:100%;
    height:48px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg, #2563EB 0%, #0891B2 100%);
    color:#FFFFFF;
    font-size:13.5px;
    font-weight:700;
    letter-spacing:.2px;
    cursor:pointer;
    transition:.2s;
    box-shadow:0 10px 25px rgba(37,99,235,.35);
}

.auth-submit:hover{
    transform:translateY(-1px);
    box-shadow:0 14px 32px rgba(37,99,235,.45);
}

.auth-submit:active{
    transform:translateY(0);
}

.auth-alt{
    margin-top:22px;
    text-align:center;
    font-size:12px;
    color:rgba(241,245,249,.45);
}

.auth-alt a{
    color:#60A5FA;
    font-weight:600;
    text-decoration:none;
}

.auth-alt a:hover{
    text-decoration:underline;
}

</style>

<script>

document.querySelectorAll('.auth-toggle-password').forEach(function(btn){

    btn.addEventListener('click', function(){

        const input = document.getElementById(this.dataset.target);

        if(!input) return;

        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';

        this.innerHTML = isHidden
            ? '<i class="bi bi-eye-slash"></i>'
            : '<i class="bi bi-eye"></i>';

    });

});

</script>

</body>

</html>