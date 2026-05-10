<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Login — SIPEDULI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html, body { height:100%; font-family:'Outfit',sans-serif; }

        :root {
            --g1:    #14532d;
            --g2:    #16a34a;
            --g3:    #4ade80;
            --amber: #fbbf24;
            --ink:   #0f172a;
            --slate: #64748b;
            --line:  #e2e8f0;
            --bg:    #f8fafc;
            --r:     12px;
        }

        /* ══ WRAPPER ══ */
        .wrap {
            min-height: 100svh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg);
            padding: 1.25rem;
        }

        .card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            max-width: 860px;
            min-height: 540px;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.04), 0 20px 60px rgba(0,0,0,0.10);
        }

        /* ══ LEFT ══ */
        .left {
            background: linear-gradient(160deg, var(--g1) 0%, var(--g2) 55%, #22c55e 100%);
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left::before {
            content:'';
            position:absolute;
            width:280px; height:280px;
            background:rgba(255,255,255,0.06);
            border-radius:50%;
            bottom:-80px; right:-80px;
            pointer-events:none;
        }
        .left::after {
            content:'';
            position:absolute;
            width:160px; height:160px;
            background:rgba(255,255,255,0.04);
            border-radius:50%;
            top:-40px; left:-40px;
            pointer-events:none;
        }

        /* Brand */
        .brand {
            display:flex; align-items:center; gap:0.5rem;
            text-decoration:none; position:relative; z-index:1;
        }
        .brand-icon {
            width:36px; height:36px;
            background:rgba(255,255,255,0.15);
            border:1px solid rgba(255,255,255,0.25);
            border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            color:#fff; font-size:0.95rem;
        }
        .brand-name {
            font-size:1.1rem; font-weight:800;
            color:#fff; letter-spacing:-0.3px;
        }

        /* Ilustrasi */
        .left-body { position:relative; z-index:1; text-align:center; }
        .left-body img {
            width:110px;
            margin-bottom:1.25rem;
            filter:drop-shadow(0 12px 20px rgba(0,0,0,0.2));
            animation:float 5s ease-in-out infinite;
        }
        @keyframes float {
            0%,100% { transform:translateY(0); }
            50%      { transform:translateY(-8px); }
        }
        .left-body h2 {
            font-size:1.5rem; font-weight:800;
            color:#fff; line-height:1.25;
            letter-spacing:-0.4px; margin-bottom:0.5rem;
        }
        .left-body p {
            font-size:0.82rem; color:rgba(255,255,255,0.65);
            line-height:1.6;
        }

        /* Badge */
        .left-badge {
            position:relative; z-index:1;
            display:inline-flex; align-items:center; gap:0.5rem;
            background:rgba(255,255,255,0.12);
            border:1px solid rgba(255,255,255,0.18);
            border-radius:50px;
            padding:0.35rem 0.9rem;
            font-size:0.75rem; font-weight:600;
            color:rgba(255,255,255,0.8);
        }
        .badge-dot {
            width:6px; height:6px; border-radius:50%;
            background:var(--amber);
            animation:pulse 2s ease infinite;
        }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.3} }

        /* ══ RIGHT ══ */
        .right {
            padding: 2.5rem 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-title {
            font-size:1.4rem; font-weight:800;
            color:var(--ink); letter-spacing:-0.4px;
            margin-bottom:0.3rem;
        }
        .right-sub {
            font-size:0.85rem; color:var(--slate);
            margin-bottom:1.75rem;
        }

        /* Alert */
        .alert {
            display:flex; align-items:center; gap:0.5rem;
            padding:0.75rem 1rem; border-radius:var(--r);
            font-size:0.83rem; margin-bottom:1.25rem;
        }
        .alert-danger  { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }
        .alert-success { background:#f0fdf4; color:var(--g2); border:1px solid #bbf7d0; }

        /* Field */
        .field { margin-bottom:1rem; }
        .field label {
            display:block; font-size:0.78rem;
            font-weight:600; color:var(--slate);
            text-transform:uppercase; letter-spacing:0.04em;
            margin-bottom:0.4rem;
        }
        .shell { position:relative; }
        .shell .ico {
            position:absolute; left:0.9rem; top:50%;
            transform:translateY(-50%);
            color:var(--line); font-size:0.82rem;
            pointer-events:none; transition:color 0.2s;
        }
        .shell input {
            width:100%;
            padding:0.72rem 0.9rem 0.72rem 2.4rem;
            border:1.5px solid var(--line);
            border-radius:var(--r);
            font-family:'Outfit',sans-serif;
            font-size:0.9rem; color:var(--ink);
            background:var(--bg);
            outline:none;
            transition:border-color 0.2s, box-shadow 0.2s, background 0.2s;
            -webkit-appearance:none;
        }
        .shell input::placeholder { color:#c0ccd4; }
        .shell input:focus {
            border-color:var(--g2);
            background:#fff;
            box-shadow:0 0 0 3px rgba(22,163,74,0.12);
        }
        .shell:focus-within .ico { color:var(--g2); }
        .shell input.is-invalid { border-color:#dc2626; }
        .shell input.is-invalid:focus { box-shadow:0 0 0 3px rgba(220,38,38,0.1); }
        .eye {
            position:absolute; right:0.85rem; top:50%;
            transform:translateY(-50%);
            background:none; border:none;
            color:#c0ccd4; cursor:pointer;
            font-size:0.82rem; padding:0.2rem;
            transition:color 0.15s;
        }
        .eye:hover { color:var(--slate); }
        .field-err {
            font-size:0.75rem; color:#dc2626;
            margin-top:0.35rem;
            display:flex; align-items:center; gap:0.3rem;
        }

        /* Row */
        .meta {
            display:flex; align-items:center;
            justify-content:space-between;
            margin:0.25rem 0 1.4rem;
        }
        .check {
            display:flex; align-items:center; gap:0.4rem;
            cursor:pointer; font-size:0.82rem; color:var(--slate);
        }
        .check input { accent-color:var(--g2); cursor:pointer; }
        .forgot {
            font-size:0.82rem; color:var(--g2);
            font-weight:600; text-decoration:none;
        }
        .forgot:hover { text-decoration:underline; }

        /* Btn */
        .btn {
            width:100%; background:var(--g2); color:#fff;
            border:none; border-radius:var(--r);
            padding:0.85rem; font-family:'Outfit',sans-serif;
            font-size:0.92rem; font-weight:700;
            cursor:pointer; transition:all 0.2s;
            display:flex; align-items:center;
            justify-content:center; gap:0.5rem;
            -webkit-tap-highlight-color:transparent;
        }
        .btn:hover {
            background:#15803d;
            transform:translateY(-1px);
            box-shadow:0 6px 20px rgba(22,163,74,0.28);
        }
        .btn:active { transform:scale(0.98); box-shadow:none; }
        .btn.loading { pointer-events:none; opacity:0.75; }
        .btn.loading .btn-text { display:none; }
        .btn .spin { display:none; }
        .btn.loading .spin { display:inline-block; }
        .spin {
            width:18px; height:18px;
            border:2.5px solid rgba(255,255,255,0.3);
            border-top-color:#fff; border-radius:50%;
            animation:rot 0.7s linear infinite;
        }
        @keyframes rot { to { transform:rotate(360deg); } }

        /* Register */
        .reg {
            margin-top:1.25rem;
            text-align:center;
            font-size:0.83rem; color:var(--slate);
        }
        .reg a { color:var(--g2); font-weight:700; text-decoration:none; }
        .reg a:hover { text-decoration:underline; }

        /* Back */
        .back {
            display:inline-flex; align-items:center; gap:0.35rem;
            margin-top:1rem;
            font-size:0.78rem; color:var(--slate);
            text-decoration:none; transition:color 0.15s;
        }
        .back:hover { color:var(--ink); }

        /* ══ MOBILE ══ */
        @media(max-width:640px) {
            .card {
                grid-template-columns:1fr;
                border-radius:20px;
                max-width:420px;
            }
            /* Di mobile, panel kiri jadi header compact */
            .left {
                padding:1.5rem;
                flex-direction:row;
                align-items:center;
                gap:1rem;
                min-height:auto;
            }
            .left::before { width:160px; height:160px; bottom:-40px; right:-40px; }
            .left::after  { display:none; }
            .left-body {
                text-align:left; flex:1;
            }
            .left-body img  { display:none; }
            .left-body h2   { font-size:1rem; margin-bottom:0.15rem; }
            .left-body p    { font-size:0.73rem; }
            .left-badge     { display:none; }
            .right          { padding:1.75rem 1.5rem; }
            .right-title    { font-size:1.2rem; }
            .right-sub      { margin-bottom:1.25rem; }
        }

        /* Fade-in */
        .card { animation:up 0.45s ease both; }
        @keyframes up {
            from { opacity:0; transform:translateY(18px); }
            to   { opacity:1; transform:translateY(0); }
        }
    </style>
</head>
<body>
<div class="wrap">
<div class="card">

    {{-- ── KIRI ── --}}
    <div class="left">
        <a href="{{ route('home') }}" class="brand">
            <div class="brand-icon"><i class="fas fa-leaf"></i></div>
            <span class="brand-name">SIPEDULI</span>
        </a>

        <div class="left-body">
            <img src="https://cdn-icons-png.flaticon.com/512/3062/3062634.png" alt="SIPEDULI">
            <h2>Bersama Jaga<br>Kota Ambon</h2>
            <p>Platform pelaporan sampah ilegal berbasis GIS untuk Kota Ambon yang lebih bersih.</p>
        </div>

        <div class="left-badge">
            <span class="badge-dot"></span>
            Sistem aktif 24/7
        </div>
    </div>

    {{-- ── KANAN ── --}}
    <div class="right">
        <h2 class="right-title">Selamat Datang 👋</h2>
        <p class="right-sub">Silakan login untuk melanjutkan</p>

        @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        @if(session('status'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('status') }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            {{-- Email --}}
            <div class="field">
                <label for="email">Email</label>
                <div class="shell">
                    <i class="fas fa-envelope ico"></i>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                           required autofocus autocomplete="email">
                </div>
                @error('email')
                <div class="field-err"><i class="fas fa-circle-xmark"></i> {{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="field">
                <label for="password">Password</label>
                <div class="shell">
                    <i class="fas fa-lock ico"></i>
                    <input type="password" id="password" name="password"
                           placeholder="Masukkan password"
                           class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                           required autocomplete="current-password">
                    <button type="button" class="eye" id="eyeBtn">
                        <i class="fas fa-eye" id="eyeIco"></i>
                    </button>
                </div>
                @error('password')
                <div class="field-err"><i class="fas fa-circle-xmark"></i> {{ $message }}</div>
                @enderror
            </div>

            {{-- Meta --}}
            <div class="meta">
                <label class="check">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Ingat saya
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="btn" id="loginBtn">
                <div class="spin"></div>
                <span class="btn-text">
                    <i class="fas fa-arrow-right-to-bracket"></i> Masuk
                </span>
            </button>

        </form>

        <div class="reg">
            Masyarakat bisa <a href="{{ route('masyarakat.laporan.create') }}">buat laporan tanpa akun</a>
        </div>

        <a href="{{ route('home') }}" class="back">
            <i class="fas fa-arrow-left"></i> Kembali ke beranda
        </a>
    </div>

</div>
</div>

<script>
document.getElementById('eyeBtn').addEventListener('click', function () {
    const pw   = document.getElementById('password');
    const ico  = document.getElementById('eyeIco');
    const show = pw.type === 'password';
    pw.type    = show ? 'text' : 'password';
    ico.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
});

document.getElementById('loginForm').addEventListener('submit', function () {
    document.getElementById('loginBtn').classList.add('loading');
});
</script>
</body>
</html>
