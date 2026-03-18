@extends('layouts.app')

@section('title', 'Edit Profil — SIPEDULI')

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

.edit-wrap { max-width: 780px; margin: 0 auto; padding: 1.5rem; }

/* Breadcrumb */
.breadcrumb-bar {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.82rem; color: var(--slate);
    margin-bottom: 1.25rem;
}
.breadcrumb-bar a { color: var(--teal); text-decoration: none; font-weight: 600; }
.breadcrumb-bar a:hover { text-decoration: underline; }

/* Page title */
.page-title {
    font-size: 1.4rem; font-weight: 800;
    color: var(--dark); margin-bottom: 1.5rem;
    display: flex; align-items: center; gap: 0.6rem;
}
.page-title i { color: var(--teal); }

/* Card */
.form-card {
    background: var(--card);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
    margin-bottom: 1.25rem;
    animation: fadeUp 0.35s ease both;
}
.form-card:nth-child(2) { animation-delay: 0.1s; }
.form-card:nth-child(3) { animation-delay: 0.2s; }
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}
.form-card-head {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 0.5rem;
}
.form-card-head h6 {
    font-size: 0.88rem; font-weight: 700;
    color: var(--dark); margin: 0;
    display: flex; align-items: center; gap: 0.5rem;
}
.form-card-head h6 i { color: var(--teal); }
.form-card-body { padding: 1.5rem; }

/* Avatar Upload */
.avatar-upload-wrap { display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; }
.avatar-preview {
    width: 90px; height: 90px;
    border-radius: 50%;
    border: 3px solid var(--teal-l);
    overflow: hidden;
    background: linear-gradient(135deg, var(--teal), #0891b2);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem; font-weight: 800; color: #fff;
    flex-shrink: 0; position: relative;
}
.avatar-preview img { width: 100%; height: 100%; object-fit: cover; }
.avatar-upload-actions { display: flex; flex-direction: column; gap: 0.5rem; }
.btn-upload {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.5rem 1.1rem; border-radius: 50px;
    font-size: 0.8rem; font-weight: 600; cursor: pointer;
    border: none; transition: all 0.2s;
}
.btn-upload-primary { background: var(--teal); color: #fff; }
.btn-upload-primary:hover { background: var(--teal-d); }
.btn-upload-danger {
    background: #fee2e2; color: #991b1b;
    border: 1px solid #fecaca;
}
.btn-upload-danger:hover { background: #fecaca; }
.upload-hint { font-size: 0.75rem; color: var(--slate); }

/* Form Fields */
.field-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
.form-group { margin-bottom: 0; }
.form-label {
    display: block;
    font-size: 0.78rem; font-weight: 700;
    color: var(--slate); text-transform: uppercase;
    letter-spacing: 0.4px; margin-bottom: 0.45rem;
}
.form-label .req { color: #ef4444; }
.form-control-custom {
    width: 100%;
    padding: 0.65rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 0.88rem;
    color: var(--dark);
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
.error-msg { font-size: 0.75rem; color: #ef4444; margin-top: 0.3rem; }

/* Actions */
.form-actions {
    display: flex; gap: 0.75rem; justify-content: flex-end;
    padding-top: 1rem; flex-wrap: wrap;
}
.btn-save {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.65rem 1.8rem;
    background: linear-gradient(135deg, var(--teal), #0891b2);
    color: #fff; border: none;
    border-radius: 50px; font-size: 0.88rem; font-weight: 700;
    cursor: pointer; transition: all 0.2s;
}
.btn-save:hover { opacity: 0.9; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(13,148,136,0.3); }
.btn-cancel {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.65rem 1.5rem;
    background: #f1f5f9; color: var(--slate);
    border: 1px solid var(--border);
    border-radius: 50px; font-size: 0.88rem; font-weight: 600;
    text-decoration: none; cursor: pointer; transition: all 0.2s;
}
.btn-cancel:hover { background: var(--border); color: var(--dark); }

@media(max-width: 576px) {
    .field-grid-2 { grid-template-columns: 1fr; }
    .edit-wrap { padding: 1rem; }
    .form-actions { justify-content: stretch; }
    .btn-save, .btn-cancel { flex: 1; justify-content: center; }
}
</style>
@endpush

@section('content')
<div class="edit-wrap">

    {{-- Breadcrumb --}}
    <div class="breadcrumb-bar">
        <a href="{{ route('masyarakat.profile.index') }}"><i class="fas fa-user me-1"></i>Profil</a>
        <i class="fas fa-chevron-right" style="font-size:0.65rem;"></i>
        <span>Edit Profil</span>
    </div>

    <div class="page-title">
        <i class="fas fa-pen"></i> Edit Profil
    </div>

    <form action="{{ route('masyarakat.profile.update') }}" method="POST" enctype="multipart/form-data" id="editForm">
        @csrf
        @method('PUT')

        {{-- ── Foto Profil ── --}}
        <div class="form-card">
            <div class="form-card-head">
                <h6><i class="fas fa-camera"></i> Foto Profil</h6>
            </div>
            <div class="form-card-body">
                <div class="avatar-upload-wrap">
                    <div class="avatar-preview" id="avatarPreview">
                        @if($user->foto_profil)
                            <img src="{{ asset('storage/' . $user->foto_profil) }}" id="avatarImg" alt="Foto">
                        @else
                            <span id="avatarInitials">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                        @endif
                    </div>
                    <div class="avatar-upload-actions">
                        <label for="fotoInput" class="btn-upload btn-upload-primary" style="cursor:pointer;">
                            <i class="fas fa-upload"></i> Ganti Foto
                        </label>
                        <input type="file" id="fotoInput" name="foto_profil" accept="image/*" style="display:none;">
                        @if($user->foto_profil)
                        <button type="button" class="btn-upload btn-upload-danger" id="removeFotoBtn">
                            <i class="fas fa-trash"></i> Hapus Foto
                        </button>
                        @endif
                        <span class="upload-hint">JPG, PNG maks. 2MB</span>
                    </div>
                </div>
                @error('foto_profil')
                <div class="error-msg mt-2"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- ── Data Pribadi ── --}}
        <div class="form-card">
            <div class="form-card-head">
                <h6><i class="fas fa-id-card"></i> Data Pribadi</h6>
            </div>
            <div class="form-card-body">
                <div class="field-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                        <input type="text" name="name" class="form-control-custom @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" placeholder="Nama lengkap" required>
                        @error('name')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email <span class="req">*</span></label>
                        <input type="email" name="email" class="form-control-custom @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" placeholder="email@example.com" required>
                        @error('email')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="no_hp" class="form-control-custom @error('no_hp') is-invalid @enderror"
                               value="{{ old('no_hp', $user->no_hp) }}" placeholder="08xxxxxxxxxx">
                        @error('no_hp')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control-custom @error('alamat') is-invalid @enderror"
                               value="{{ old('alamat', $user->alamat) }}" placeholder="Alamat lengkap">
                        @error('alamat')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Actions ── --}}
        <div class="form-actions">
            <a href="{{ route('masyarakat.profile.index') }}" class="btn-cancel">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
// Preview foto sebelum upload
document.getElementById('fotoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(ev) {
        const preview = document.getElementById('avatarPreview');
        preview.innerHTML = `<img src="${ev.target.result}" style="width:100%;height:100%;object-fit:cover;">`;
    };
    reader.readAsDataURL(file);
});

// Hapus foto (AJAX)
const removeFotoBtn = document.getElementById('removeFotoBtn');
if (removeFotoBtn) {
    removeFotoBtn.addEventListener('click', function() {
        if (!confirm('Hapus foto profil?')) return;
        fetch('{{ route("masyarakat.profile.remove-foto") }}', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const preview = document.getElementById('avatarPreview');
                preview.innerHTML = `<span style="font-size:1.8rem;font-weight:800;color:#fff;">{{ strtoupper(substr($user->name, 0, 2)) }}</span>`;
                removeFotoBtn.remove();
            }
        });
    });
}
</script>
@endpush