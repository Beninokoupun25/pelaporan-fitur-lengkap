@extends('layouts.app')

@section('title', 'Ubah Password — SIPEDULI')

@push('styles')
<style>
:root {
    --teal:   #0d9488;
    --teal-d: #0f766e;
    --teal-l: #ccfbf1;
    --dark:   #0f172a;
    --slate:  #64748b;
    --border: #e2e8f0;
    --bg:     #f1f5f9;
    --card:   #ffffff;
    --radius: 16px;
    --shadow: 0 4px 20px rgba(0,0,0,0.07);
}
body { background: var(--bg); }
.pw-wrap { max-width: 520px; margin: 0 auto; padding: 1.5rem; }

/* Breadcrumb */
.breadcrumb-bar {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.82rem; color: var(--slate); margin-bottom: 1.25rem;
}
.breadcrumb-bar a { color: var(--teal); text-decoration: none; font-weight: 600; }

/* Title */
.page-title {
    font-size: 1.4rem; font-weight: 800; color: var(--dark);
    margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.6rem;
}
.page-title i { color: var(--teal); }

/* Card */
.pw-card {
    background: var(--card);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
    animation: fadeUp 0.35s ease both;
}
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}
.pw-card-head {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(135deg, rgba(13,148,136,0.05), rgba(8,145,178,0.05));
}
.pw-card-head h6 {
    margin: 0; font-size: 0.88rem; font-weight: 700; color: var(--dark);
    display: flex; align-items: center; gap: 0.5rem;
}
.pw-card-head h6 i { color: var(--teal); }
.pw-card-body { padding: 1.75rem; }

/* Form group */
.form-group { margin-bottom: 1.25rem; }
.form-label {
    display: block; font-size: 0.78rem; font-weight: 700;
    color: var(--slate); text-transform: uppercase;
    letter-spacing: 0.4px; margin-bottom: 0.45rem;
}
.form-label .req { color: #ef4444; }

/* Input wrapper (untuk toggle password) */
.input-wrap { position: relative; }
.form-control-custom {
    width: 100%;
    padding: 0.7rem 2.8rem 0.7rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 0.88rem; color: var(--dark);
    background: #fafafa;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
}
.form-control-custom:focus {
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(13,148,136,0.12);
    background: #fff;
}
.form-control-custom.is-invalid { border-color: #ef4444; }
.toggle-pw {
    position: absolute; right: 12px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none;
    color: var(--slate); cursor: pointer;
    font-size: 0.85rem; padding: 0;
    transition: color 0.15s;
}
.toggle-pw:hover { color: var(--teal); }
.error-msg { font-size: 0.75rem; color: #ef4444; margin-top: 0.3rem; }

/* Strength meter */
.strength-wrap { margin-top: 0.5rem; }
.strength-track {
    height: 5px; background: #f1f5f9;
    border-radius: 3px; overflow: hidden;
}
.strength-fill { height: 5px; border-radius: 3px; transition: width 0.3s, background 0.3s; width: 0; }
.strength-label { font-size: 0.72rem; color: var(--slate); margin-top: 0.3rem; }

/* Rules checklist */
.pw-rules { margin-top: 0.75rem; display: flex; flex-direction: column; gap: 0.3rem; }
.pw-rule {
    font-size: 0.77rem; color: var(--slate);
    display: flex; align-items: center; gap: 0.4rem;
    transition: color 0.2s;
}
.pw-rule i { font-size: 0.7rem; transition: color 0.2s; }
.pw-rule.ok { color: var(--teal); }
.pw-rule.ok i { color: var(--teal); }

/* Divider */
.divider { border: none; border-top: 1px solid var(--border); margin: 1.5rem 0; }

/* Alert */
.alert-info {
    background: #f0f9ff; border: 1px solid #bae6fd;
    border-radius: 10px; padding: 0.85rem 1rem;
    font-size: 0.82rem; color: #0c4a6e;
    display: flex; align-items: flex-start; gap: 0.5rem;
    margin-bottom: 1.5rem;
}

/* Actions */
.form-actions { display: flex; gap: 0.75rem; justify-content: flex-end; padding-top: 0.5rem; flex-wrap: wrap; }
.btn-save {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.65rem 1.8rem;
    background: linear-gradient(135deg, var(--teal), #0891b2);
    color: #fff; border: none; border-radius: 50px;
    font-size: 0.88rem; font-weight: 700; cursor: pointer;
    transition: all 0.2s;
}
.btn-save:hover { opacity: 0.9; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(13,148,136,0.3); }
.btn-save:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }
.btn-cancel {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.65rem 1.5rem;
    background: #f1f5f9; color: var(--slate);
    border: 1px solid var(--border); border-radius: 50px;
    font-size: 0.88rem; font-weight: 600; text-decoration: none;
    cursor: pointer; transition: all 0.2s;
}
.btn-cancel:hover { background: var(--border); color: var(--dark); }

@media(max-width: 576px) {
    .pw-wrap { padding: 1rem; }
    .form-actions { justify-content: stretch; }
    .btn-save, .btn-cancel { flex: 1; justify-content: center; }
}
</style>
@endpush

@section('content')
<div class="pw-wrap">

    {{-- Breadcrumb --}}
    <div class="breadcrumb-bar">
        <a href="{{ route('petugas.profile.index') }}"><i class="fas fa-user me-1"></i>Profil</a>
        <i class="fas fa-chevron-right" style="font-size:0.65rem;"></i>
        <span>Ubah Password</span>
    </div>

    <div class="page-title">
        <i class="fas fa-lock"></i> Ubah Password
    </div>

    {{-- Info --}}
    <div class="alert-info">
        <i class="fas fa-info-circle" style="flex-shrink:0; margin-top:1px;"></i>
        <span>Gunakan password yang kuat minimal 8 karakter, kombinasi huruf besar, huruf kecil, dan angka.</span>
    </div>

    <div class="pw-card">
        <div class="pw-card-head">
            <h6><i class="fas fa-shield-alt"></i> Keamanan Akun</h6>
        </div>
        <div class="pw-card-body">

            @if($errors->any())
            <div style="background:#fee2e2;border:1px solid #fecaca;border-radius:10px;padding:0.85rem 1rem;margin-bottom:1.25rem;font-size:0.82rem;color:#991b1b;">
                <i class="fas fa-exclamation-circle me-1"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('petugas.profile.change-password.update') }}" method="POST" id="pwForm">
                @csrf
                @method('PUT')

                {{-- Password Lama --}}
                <div class="form-group">
                    <label class="form-label">Password Saat Ini <span class="req">*</span></label>
                    <div class="input-wrap">
                        <input type="password" name="current_password" id="currentPw"
                               class="form-control-custom @error('current_password') is-invalid @enderror"
                               placeholder="Masukkan password saat ini" required>
                        <button type="button" class="toggle-pw" onclick="toggleVisibility('currentPw', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('current_password')
                    <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

                <hr class="divider">

                {{-- Password Baru --}}
                <div class="form-group">
                    <label class="form-label">Password Baru <span class="req">*</span></label>
                    <div class="input-wrap">
                        <input type="password" name="new_password" id="newPw"
                               class="form-control-custom @error('new_password') is-invalid @enderror"
                               placeholder="Minimal 8 karakter" required
                               oninput="checkStrength(this.value)">
                        <button type="button" class="toggle-pw" onclick="toggleVisibility('newPw', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('new_password')
                    <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                    @enderror

                    {{-- Strength meter --}}
                    <div class="strength-wrap">
                        <div class="strength-track">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                        <div class="strength-label" id="strengthLabel">Masukkan password baru</div>
                    </div>

                    {{-- Rules --}}
                    <div class="pw-rules">
                        <div class="pw-rule" id="rule-len"><i class="fas fa-circle"></i> Minimal 8 karakter</div>
                        <div class="pw-rule" id="rule-upper"><i class="fas fa-circle"></i> Mengandung huruf besar (A-Z)</div>
                        <div class="pw-rule" id="rule-lower"><i class="fas fa-circle"></i> Mengandung huruf kecil (a-z)</div>
                        <div class="pw-rule" id="rule-num"><i class="fas fa-circle"></i> Mengandung angka (0-9)</div>
                    </div>
                </div>

                {{-- Konfirmasi --}}
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password Baru <span class="req">*</span></label>
                    <div class="input-wrap">
                        <input type="password" name="new_password_confirmation" id="confirmPw"
                               class="form-control-custom"
                               placeholder="Ulangi password baru" required
                               oninput="checkMatch()">
                        <button type="button" class="toggle-pw" onclick="toggleVisibility('confirmPw', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="error-msg" id="matchMsg" style="display:none;">
                        <i class="fas fa-exclamation-circle me-1"></i>Password tidak cocok
                    </div>
                </div>

                {{-- Actions --}}
                <div class="form-actions">
                    <a href="{{ route('petugas.profile.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn-save" id="submitBtn" disabled>
                        <i class="fas fa-lock"></i> Ubah Password
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
// ── Toggle visibility ──
function toggleVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

// ── Strength checker ──
function checkStrength(val) {
    const fill  = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');

    const hasLen   = val.length >= 8;
    const hasUpper = /[A-Z]/.test(val);
    const hasLower = /[a-z]/.test(val);
    const hasNum   = /[0-9]/.test(val);

    // Update rules
    setRule('rule-len',   hasLen);
    setRule('rule-upper', hasUpper);
    setRule('rule-lower', hasLower);
    setRule('rule-num',   hasNum);

    const score = [hasLen, hasUpper, hasLower, hasNum].filter(Boolean).length;

    const map = {
        0: { w: '0%',   c: '#ef4444', t: 'Masukkan password baru' },
        1: { w: '25%',  c: '#ef4444', t: 'Sangat Lemah' },
        2: { w: '50%',  c: '#f59e0b', t: 'Lemah' },
        3: { w: '75%',  c: '#0891b2', t: 'Cukup Kuat' },
        4: { w: '100%', c: '#22c55e', t: 'Kuat ✓' },
    };

    fill.style.width      = map[score].w;
    fill.style.background = map[score].c;
    label.textContent     = map[score].t;
    label.style.color     = score >= 3 ? map[score].c : '#64748b';

    checkSubmit();
}

function setRule(id, ok) {
    const el = document.getElementById(id);
    if (ok) {
        el.classList.add('ok');
        el.querySelector('i').className = 'fas fa-check-circle';
    } else {
        el.classList.remove('ok');
        el.querySelector('i').className = 'fas fa-circle';
    }
}

// ── Match checker ──
function checkMatch() {
    const np = document.getElementById('newPw').value;
    const cp = document.getElementById('confirmPw').value;
    const msg = document.getElementById('matchMsg');
    const cf  = document.getElementById('confirmPw');

    if (cp && np !== cp) {
        msg.style.display = 'block';
        cf.style.borderColor = '#ef4444';
    } else {
        msg.style.display = 'none';
        cf.style.borderColor = np === cp && cp ? '#22c55e' : '';
    }
    checkSubmit();
}

// ── Enable submit ──
function checkSubmit() {
    const np = document.getElementById('newPw').value;
    const cp = document.getElementById('confirmPw').value;
    const cu = document.getElementById('currentPw').value;
    const btn = document.getElementById('submitBtn');

    const valid = cu.length > 0
        && np.length >= 8
        && /[A-Z]/.test(np)
        && /[a-z]/.test(np)
        && /[0-9]/.test(np)
        && np === cp;

    btn.disabled = !valid;
}

document.getElementById('currentPw').addEventListener('input', checkSubmit);
</script>
@endpush