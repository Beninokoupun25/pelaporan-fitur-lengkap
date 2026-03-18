@extends('layouts.app')

@section('title', 'Edit User - SIPEDULI')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="fas fa-user-edit me-2 text-success"></i>
            Edit User
        </h4>
        <div>
            <a href="{{ route('admin.user.show', $user->id) }}" class="btn btn-info me-2">
                <i class="fas fa-eye me-1"></i>Detail
            </a>
            <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-warning text-white">
            <h6 class="mb-0">Form Edit User: {{ $user->name }}</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.user.update', $user->id) }}" method="POST" enctype="multipart/form-data" id="formEditUser">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-3 text-center mb-4">
                        @if($user->foto_profil)
                            <img src="{{ asset('storage/'.$user->foto_profil) }}" 
                                 alt="Foto Profil" class="img-fluid rounded-circle mb-3" 
                                 style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white mx-auto mb-3"
                                 style="width: 150px; height: 150px; font-size: 48px;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <p class="text-muted">Foto Profil Saat Ini</p>
                    </div>

                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" 
                                           {{ $user->email == 'admin@sampah.com' ? 'readonly' : '' }} required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                                    <select class="form-select @error('role') is-invalid @enderror" 
                                            id="role" name="role" {{ $user->email == 'admin@sampah.com' ? 'disabled' : '' }} required>
                                        <option value="">Pilih Role</option>
                                        <option value="masyarakat" {{ old('role', $user->role) == 'masyarakat' ? 'selected' : '' }}>Masyarakat</option>
                                        <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas</option>
                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    @if($user->email == 'admin@sampah.com')
                                        <input type="hidden" name="role" value="admin">
                                    @endif
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_hp" class="form-label">Nomor HP</label>
                                    <input type="text" class="form-control @error('no_hp') is-invalid @enderror" 
                                           id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">
                                    @error('no_hp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                              id="alamat" name="alamat" rows="3">{{ old('alamat', $user->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <h6 class="bg-light p-2 rounded">Pengaturan Password</h6>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" 
                                   id="password_confirmation" name="password_confirmation">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="bg-light p-2 rounded">Pengaturan Lainnya</h6>
                        
                        <div class="mb-3">
                            <label for="foto_profil" class="form-label">Ganti Foto Profil</label>
                            <input type="file" class="form-control @error('foto_profil') is-invalid @enderror" 
                                   id="foto_profil" name="foto_profil" accept="image/*">
                            <small class="text-muted">Format: JPG, JPEG, PNG. Maks: 2MB</small>
                            @error('foto_profil')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="email_verified" name="email_verified" 
                                       value="1" {{ $user->email_verified_at ? 'checked' : '' }}>
                                <label class="form-check-label" for="email_verified">
                                    Verifikasi Email
                                </label>
                            </div>
                            <small class="text-muted">
                                Status saat ini: 
                                @if($user->email_verified_at)
                                    <span class="text-success">Terverifikasi ({{ $user->email_verified_at->format('d/m/Y H:i') }})</span>
                                @else
                                    <span class="text-danger">Belum Verifikasi</span>
                                @endif
                            </small>
                        </div>

                        @if($user->email != 'admin@sampah.com')
                        <div class="mb-3">
                            <button type="button" class="btn btn-warning btn-sm" onclick="resetPassword({{ $user->id }}, '{{ $user->name }}')">
                                <i class="fas fa-key me-1"></i>Reset Password
                            </button>
                            <small class="text-muted d-block mt-1">
                                Reset password akan mengirim password baru ke user
                            </small>
                        </div>
                        @endif
                    </div>
                </div>

                <hr>

                <div class="text-end">
                    <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Preview Foto Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="previewImage" src="#" alt="Preview" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Toggle password visibility
        $('#togglePassword').on('click', function() {
            const password = $('#password');
            const type = password.attr('type') === 'password' ? 'text' : 'password';
            password.attr('type', type);
            $(this).find('i').toggleClass('fa-eye fa-eye-slash');
        });

        // Preview foto sebelum upload
        $('#foto_profil').on('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#previewImage').attr('src', e.target.result);
                    $('#previewModal').modal('show');
                }
                reader.readAsDataURL(file);
            }
        });

        // Validasi form sebelum submit
        $('#formEditUser').on('submit', function(e) {
            const password = $('#password').val();
            const confirm = $('#password_confirmation').val();
            
            if (password !== confirm) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Password dan konfirmasi password tidak cocok!'
                });
            }
        });
    });

    function resetPassword(id, name) {
        Swal.fire({
            icon: 'question',
            title: 'Reset Password',
            text: 'Reset password untuk user ' + name + '?',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            confirmButtonText: 'Ya, Reset!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/admin/user/' + id + '/reset-password',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                                timer: 5000
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message
                            });
                        }
                    }
                });
            }
        });
    }
</script>
@endpush