<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Daftar — SIPEDULI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html, body { height:100%; font-family:'Outfit',sans-serif; }

        :root {
            --g1:    #14532d;
            --g2:    #16a34a;
            --amber: #fbbf24;
            --ink:   #0f172a;
            --slate: #64748b;
            --line:  #e2e8f0;
            --bg:    #f8fafc;
            --red:   #dc2626;
            --r:     12px;
        }

        /* ══ WRAP ══ */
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
            grid-template-columns: 1fr 1.15fr;
            width: 100%;
            max-width: 900px;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.04), 0 20px 60px rgba(0,0,0,0.10);
            animation: up 0.45s ease both;
        }
        @keyframes up {
            from { opacity:0; transform:translateY(18px); }
            to   { opacity:1; transform:translateY(0); }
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
            content:''; position:absolute;
            width:280px; height:280px;
            background:rgba(255,255,255,0.06); border-radius:50%;
            bottom:-80px; right:-80px; pointer-events:none;
        }
        .left::after {
            content:''; position:absolute;
            width:160px; height:160px;
            background:rgba(255,255,255,0.04); border-radius:50%;
            top:-40px; left:-40px; pointer-events:none;
        }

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
        .brand-name { font-size:1.1rem; font-weight:800; color:#fff; letter-spacing:-0.3px; }

        .left-body { position:relative; z-index:1; text-align:center; }
        .left-body img {
            width:100px; margin-bottom:1.25rem;
            filter:drop-shadow(0 12px 20px rgba(0,0,0,0.2));
            animation:float 5s ease-in-out infinite;
        }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
        .left-body h2 {
            font-size:1.4rem; font-weight:800; color:#fff;
            line-height:1.25; letter-spacing:-0.4px; margin-bottom:0.5rem;
        }
        .left-body p { font-size:0.82rem; color:rgba(255,255,255,0.65); line-height:1.6; }

        /* Step indicator kiri */
        .left-steps { position:relative; z-index:1; }
        .left-step {
            display:flex; align-items:center; gap:0.75rem;
            padding:0.55rem 0;
            border-bottom:1px solid rgba(255,255,255,0.1);
        }
        .left-step:last-child { border-bottom:none; }
        .step-num {
            width:28px; height:28px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            font-size:0.78rem; font-weight:700; flex-shrink:0;
            background:rgba(255,255,255,0.15);
            border:1.5px solid rgba(255,255,255,0.25);
            color:rgba(255,255,255,0.7);
            transition:all 0.3s;
        }
        .step-num.active {
            background:#fff; color:var(--g2);
            border-color:#fff;
            box-shadow:0 4px 12px rgba(0,0,0,0.15);
        }
        .step-num.done { background:rgba(255,255,255,0.3); color:#fff; border-color:rgba(255,255,255,0.5); }
        .step-label { font-size:0.82rem; color:rgba(255,255,255,0.7); font-weight:500; }
        .step-label.active { color:#fff; font-weight:600; }

        /* ══ RIGHT ══ */
        .right {
            padding: 2.25rem 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Header step */
        .step-header { margin-bottom:1.5rem; }
        .step-header h2 {
            font-size:1.3rem; font-weight:800;
            color:var(--ink); letter-spacing:-0.4px; margin-bottom:0.2rem;
        }
        .step-header p { font-size:0.83rem; color:var(--slate); }

        /* Progress bar tipis */
        .progress-bar {
            height:3px; background:var(--line);
            border-radius:2px; margin-bottom:1.5rem; overflow:hidden;
        }
        .progress-fill {
            height:3px; border-radius:2px;
            background:linear-gradient(90deg, var(--g2), #4ade80);
            transition:width 0.4s ease;
        }

        /* Alert */
        .alert {
            display:flex; align-items:center; gap:0.5rem;
            padding:0.75rem 1rem; border-radius:var(--r);
            font-size:0.83rem; margin-bottom:1.25rem;
        }
        .alert-danger  { background:#fef2f2; color:var(--red); border:1px solid #fecaca; }
        .alert-success { background:#f0fdf4; color:var(--g2); border:1px solid #bbf7d0; }

        /* Field */
        .field { margin-bottom:0.9rem; }
        .field label {
            display:block; font-size:0.78rem; font-weight:600;
            color:var(--slate); text-transform:uppercase;
            letter-spacing:0.04em; margin-bottom:0.38rem;
        }
        .req { color:var(--red); }
        .shell { position:relative; }
        .shell .ico {
            position:absolute; left:0.9rem; top:50%;
            transform:translateY(-50%);
            color:var(--line); font-size:0.82rem;
            pointer-events:none; transition:color 0.2s;
        }
        .shell input, .shell textarea {
            width:100%;
            padding:0.7rem 0.9rem 0.7rem 2.4rem;
            border:1.5px solid var(--line); border-radius:var(--r);
            font-family:'Outfit',sans-serif; font-size:0.88rem;
            color:var(--ink); background:var(--bg); outline:none;
            transition:border-color 0.2s, box-shadow 0.2s, background 0.2s;
            -webkit-appearance:none;
        }
        .shell textarea {
            padding:0.7rem 0.9rem 0.7rem 2.4rem;
            resize:none; height:72px;
        }
        .shell input::placeholder,
        .shell textarea::placeholder { color:#c0ccd4; }
        .shell input:focus, .shell textarea:focus {
            border-color:var(--g2); background:#fff;
            box-shadow:0 0 0 3px rgba(22,163,74,0.12);
        }
        .shell:focus-within .ico { color:var(--g2); }
        .shell input.is-invalid { border-color:var(--red); }
        .shell input.is-invalid:focus { box-shadow:0 0 0 3px rgba(220,38,38,0.1); }
        .eye {
            position:absolute; right:0.85rem; top:50%;
            transform:translateY(-50%);
            background:none; border:none; color:#c0ccd4;
            cursor:pointer; font-size:0.82rem; padding:0.2rem;
            transition:color 0.15s;
        }
        .eye:hover { color:var(--slate); }
        .field-err {
            font-size:0.74rem; color:var(--red);
            margin-top:0.3rem; display:flex; align-items:center; gap:0.3rem;
        }

        /* 2 col */
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:0.75rem; }

        /* Konfirmasi summary */
        .summary {
            background:var(--bg); border-radius:var(--r);
            border:1px solid var(--line); padding:1rem 1.1rem;
            margin-bottom:1rem;
        }
        .sum-row {
            display:flex; gap:0.5rem; font-size:0.83rem;
            padding:0.35rem 0; border-bottom:1px solid var(--line);
        }
        .sum-row:last-child { border-bottom:none; padding-bottom:0; }
        .sum-key { color:var(--slate); font-weight:600; min-width:70px; flex-shrink:0; }
        .sum-val { color:var(--ink); font-weight:500; }

        /* Terms */
        .terms {
            display:flex; align-items:flex-start; gap:0.5rem;
            font-size:0.82rem; color:var(--slate); cursor:pointer;
            margin-bottom:1rem;
        }
        .terms input { accent-color:var(--g2); margin-top:2px; flex-shrink:0; }
        .terms a { color:var(--g2); font-weight:600; text-decoration:none; }
        .terms a:hover { text-decoration:underline; }

        /* Btn row */
        .btn-row { display:flex; gap:0.6rem; }
        .btn-back {
            display:inline-flex; align-items:center; gap:0.4rem;
            padding:0.8rem 1.2rem; border-radius:var(--r);
            background:var(--bg); color:var(--slate);
            border:1.5px solid var(--line);
            font-family:'Outfit',sans-serif; font-size:0.88rem;
            font-weight:600; cursor:pointer; transition:all 0.2s;
            -webkit-tap-highlight-color:transparent;
        }
        .btn-back:hover { background:var(--line); color:var(--ink); }
        .btn-next, .btn-submit {
            flex:1; display:flex; align-items:center;
            justify-content:center; gap:0.5rem;
            padding:0.82rem; border-radius:var(--r);
            background:var(--g2); color:#fff; border:none;
            font-family:'Outfit',sans-serif; font-size:0.92rem;
            font-weight:700; cursor:pointer; transition:all 0.2s;
            -webkit-tap-highlight-color:transparent;
        }
        .btn-next:hover, .btn-submit:hover {
            background:#15803d; transform:translateY(-1px);
            box-shadow:0 6px 20px rgba(22,163,74,0.28);
        }
        .btn-next:active, .btn-submit:active { transform:scale(0.98); box-shadow:none; }
        .btn-submit:disabled { opacity:0.7; cursor:not-allowed; transform:none; box-shadow:none; }
        .spin {
            width:18px; height:18px;
            border:2.5px solid rgba(255,255,255,0.3);
            border-top-color:#fff; border-radius:50%;
            animation:rot 0.7s linear infinite; display:none;
        }
        @keyframes rot { to { transform:rotate(360deg); } }

        /* Login link */
        .login-link {
            text-align:center; margin-top:1rem;
            font-size:0.82rem; color:var(--slate);
        }
        .login-link a { color:var(--g2); font-weight:700; text-decoration:none; }
        .login-link a:hover { text-decoration:underline; }

        /* Step panels */
        .step-panel { display:none; }
        .step-panel.active { display:block; }

        /* ══ MOBILE ══ */
        @media(max-width:680px) {
            .card { grid-template-columns:1fr; max-width:460px; }
            .left {
                padding:1.5rem; flex-direction:row;
                align-items:center; gap:1rem; min-height:auto;
            }
            .left::before { width:160px; height:160px; bottom:-40px; right:-40px; }
            .left::after  { display:none; }
            .left-body { text-align:left; flex:1; }
            .left-body img { display:none; }
            .left-body h2  { font-size:1rem; margin-bottom:0.1rem; }
            .left-body p   { font-size:0.73rem; }
            .left-steps    { display:none; }
            .right         { padding:1.75rem 1.5rem; }
            .grid-2        { grid-template-columns:1fr; gap:0; }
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
            <img src="https://cdn-icons-png.flaticon.com/512/3062/3062634.png" alt="">
            <h2>Bergabung &amp;<br>Ikut Peduli</h2>
            <p>Buat akun dan mulai laporkan sampah ilegal di sekitar Kota Ambon.</p>
        </div>

        <div class="left-steps">
            <div class="left-step">
                <div class="step-num active" id="snum-1">1</div>
                <span class="step-label active" id="slbl-1">Informasi Akun</span>
            </div>
            <div class="left-step">
                <div class="step-num" id="snum-2">2</div>
                <span class="step-label" id="slbl-2">Data Profil</span>
            </div>
            <div class="left-step">
                <div class="step-num" id="snum-3">3</div>
                <span class="step-label" id="slbl-3">Konfirmasi</span>
            </div>
        </div>
    </div>

    {{-- ── KANAN ── --}}
    <div class="right">

        {{-- Progress bar tipis --}}
        <div class="progress-bar">
            <div class="progress-fill" id="progressFill" style="width:33%"></div>
        </div>

        {{-- Alert error Laravel --}}
        @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="regForm">
            @csrf

            {{-- ══ STEP 1: Akun ══ --}}
            <div class="step-panel active" id="panel-1">
                <div class="step-header">
                    <h2>Informasi Akun</h2>
                    <p>Buat email dan password untuk masuk ke SIPEDULI</p>
                </div>

                <div class="field">
                    <label>Email <span class="req">*</span></label>
                    <div class="shell">
                        <i class="fas fa-envelope ico"></i>
                        <input type="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                               id="f-email" required autocomplete="email">
                    </div>
                    @error('email')
                    <div class="field-err"><i class="fas fa-circle-xmark"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Password <span class="req">*</span></label>
                    <div class="shell">
                        <i class="fas fa-lock ico"></i>
                        <input type="password" name="password" id="f-pw"
                               placeholder="Minimal 8 karakter"
                               class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                               required>
                        <button type="button" class="eye" onclick="togglePw('f-pw',this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                    <div class="field-err"><i class="fas fa-circle-xmark"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Konfirmasi Password <span class="req">*</span></label>
                    <div class="shell">
                        <i class="fas fa-lock ico"></i>
                        <input type="password" name="password_confirmation" id="f-pwc"
                               placeholder="Ulangi password" required
                               oninput="checkMatch()">
                        <button type="button" class="eye" onclick="togglePw('f-pwc',this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="field-err" id="matchErr" style="display:none;">
                        <i class="fas fa-circle-xmark"></i> Password tidak cocok
                    </div>
                </div>

                <div class="btn-row" style="margin-top:1.25rem;">
                    <button type="button" class="btn-next" onclick="goNext(1)">
                        Selanjutnya <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            {{-- ══ STEP 2: Profil ══ --}}
            <div class="step-panel" id="panel-2">
                <div class="step-header">
                    <h2>Data Profil</h2>
                    <p>Lengkapi informasi diri Anda</p>
                </div>

                <div class="field">
                    <label>Nama Lengkap <span class="req">*</span></label>
                    <div class="shell">
                        <i class="fas fa-user ico"></i>
                        <input type="text" name="name"
                               value="{{ old('name') }}"
                               placeholder="Nama lengkap Anda"
                               class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                               id="f-name" required>
                    </div>
                    @error('name')
                    <div class="field-err"><i class="fas fa-circle-xmark"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label>No. HP</label>
                        <div class="shell">
                            <i class="fas fa-phone ico"></i>
                            <input type="text" name="no_hp"
                                   value="{{ old('no_hp') }}"
                                   placeholder="08xxxxxxxxxx"
                                   id="f-phone">
                        </div>
                    </div>
                    <div class="field">
                        <label>Alamat</label>
                        <div class="shell">
                            <i class="fas fa-map-marker-alt ico"></i>
                            <input type="text" name="alamat"
                                   value="{{ old('alamat') }}"
                                   placeholder="Alamat Anda"
                                   id="f-addr">
                        </div>
                    </div>
                </div>

                <div class="btn-row" style="margin-top:1.25rem;">
                    <button type="button" class="btn-back" onclick="goBack(2)">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <button type="button" class="btn-next" onclick="goNext(2)">
                        Selanjutnya <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            {{-- ══ STEP 3: Konfirmasi ══ --}}
            <div class="step-panel" id="panel-3">
                <div class="step-header">
                    <h2>Konfirmasi Data</h2>
                    <p>Periksa kembali sebelum mendaftar</p>
                </div>

                <div class="summary">
                    <div class="sum-row">
                        <span class="sum-key">Email</span>
                        <span class="sum-val" id="c-email">—</span>
                    </div>
                    <div class="sum-row">
                        <span class="sum-key">Nama</span>
                        <span class="sum-val" id="c-name">—</span>
                    </div>
                    <div class="sum-row">
                        <span class="sum-key">No. HP</span>
                        <span class="sum-val" id="c-phone">—</span>
                    </div>
                    <div class="sum-row">
                        <span class="sum-key">Alamat</span>
                        <span class="sum-val" id="c-addr">—</span>
                    </div>
                </div>

                <label class="terms">
                    <input type="checkbox" name="terms" id="termsChk">
                    <span>Saya menyetujui <a href="#">Syarat &amp; Ketentuan</a> SIPEDULI</span>
                </label>

                <div class="btn-row">
                    <button type="button" class="btn-back" onclick="goBack(3)">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <div class="spin" id="submitSpin"></div>
                        <span id="submitText"><i class="fas fa-check"></i> Daftar Sekarang</span>
                    </button>
                </div>
            </div>

        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </div>

    </div>
</div>
</div>

<script>
let currentStep = 1;

// ── Toggle password ──
function togglePw(id, btn) {
    const inp = document.getElementById(id);
    const ico = btn.querySelector('i');
    const show = inp.type === 'password';
    inp.type  = show ? 'text' : 'password';
    ico.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
}

// ── Check password match ──
function checkMatch() {
    const pw  = document.getElementById('f-pw').value;
    const pwc = document.getElementById('f-pwc').value;
    const err = document.getElementById('matchErr');
    const inp = document.getElementById('f-pwc');
    if (pwc && pw !== pwc) {
        err.style.display = 'flex';
        inp.style.borderColor = 'var(--red)';
    } else {
        err.style.display = 'none';
        inp.style.borderColor = (pwc && pw === pwc) ? 'var(--g2)' : '';
    }
}

// ── Update step UI ──
function setStep(step) {
    for (let i = 1; i <= 3; i++) {
        const num = document.getElementById('snum-' + i);
        const lbl = document.getElementById('slbl-' + i);
        if (!num) continue;
        if (i < step)  { num.className = 'step-num done'; num.innerHTML = '<i class="fas fa-check" style="font-size:0.65rem;"></i>'; }
        else if (i === step) { num.className = 'step-num active'; num.textContent = i; }
        else           { num.className = 'step-num'; num.textContent = i; }
        lbl.className = 'step-label' + (i === step ? ' active' : '');
    }
    // Progress bar
    const pct = { 1:33, 2:66, 3:100 };
    document.getElementById('progressFill').style.width = pct[step] + '%';
}

// ── Next ──
function goNext(from) {
    if (from === 1) {
        const email = document.getElementById('f-email').value.trim();
        const pw    = document.getElementById('f-pw').value;
        const pwc   = document.getElementById('f-pwc').value;

        if (!email) { alert('Email wajib diisi.'); return; }
        if (pw.length < 8) { alert('Password minimal 8 karakter.'); return; }
        if (pw !== pwc) { alert('Password tidak cocok.'); return; }
    }
    if (from === 2) {
        const name = document.getElementById('f-name').value.trim();
        if (!name) { alert('Nama lengkap wajib diisi.'); return; }

        // Fill summary
        document.getElementById('c-email').textContent = document.getElementById('f-email').value || '—';
        document.getElementById('c-name').textContent  = document.getElementById('f-name').value || '—';
        document.getElementById('c-phone').textContent = document.getElementById('f-phone').value || '—';
        document.getElementById('c-addr').textContent  = document.getElementById('f-addr').value || '—';
    }

    document.getElementById('panel-' + from).classList.remove('active');
    document.getElementById('panel-' + (from + 1)).classList.add('active');
    currentStep = from + 1;
    setStep(currentStep);
}

// ── Back ──
function goBack(from) {
    document.getElementById('panel-' + from).classList.remove('active');
    document.getElementById('panel-' + (from - 1)).classList.add('active');
    currentStep = from - 1;
    setStep(currentStep);
}

// ── Submit ──
document.getElementById('regForm').addEventListener('submit', function(e) {
    if (!document.getElementById('termsChk').checked) {
        e.preventDefault();
        alert('Anda harus menyetujui Syarat & Ketentuan.');
        return;
    }
    const btn  = document.getElementById('submitBtn');
    const spin = document.getElementById('submitSpin');
    const txt  = document.getElementById('submitText');
    btn.disabled = true;
    spin.style.display = 'inline-block';
    txt.style.display  = 'none';
});

// Jika ada error Laravel → kembali ke step 1
@if($errors->any())
    setStep(1);
    document.getElementById('panel-1').classList.add('active');
@endif
</script>
</body>
</html>