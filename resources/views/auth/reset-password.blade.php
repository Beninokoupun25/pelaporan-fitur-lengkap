@extends('layouts.guest')

@section('title', 'Reset Password - SIPEDULI')

@section('content')
<div class="guest-card" data-aos="fade-up">
    <div class="guest-header">
        <i class="fas fa-lock"></i>
        <h4>Reset Password</h4>
        <p class="text-white mb-0 small">Buat password baru untuk akun Anda</p>
    </div>
    
    <div class="guest-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>Oops!</strong> Ada kesalahan dalam pengisian form.
            </div>
        @endif
        
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="Masukkan email Anda"
                           required>
                </div>
                @error('email')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password Baru</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           placeholder="Minimal 8 karakter"
                           required>
                </div>
                @error('password')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" 
                           class="form-control" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           placeholder="Ulangi password baru"
                           required>
                </div>
            </div>
            
            <button type="submit" class="btn-guest">
                <i class="fas fa-save me-2"></i>Reset Password
            </button>
        </form>
        
        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="text-success text-decoration-none">
                <i class="fas fa-arrow-left me-1"></i>Kembali ke Login
            </a>
        </div>
    </div>
    
    <div class="guest-footer">
        <p class="mb-0">
            Ingin melapor sebagai masyarakat?
            <a href="{{ route('masyarakat.laporan.create') }}" class="text-success">
                <i class="fas fa-camera me-1"></i>Buat Laporan
            </a>
        </p>
    </div>
</div>
@endsection
