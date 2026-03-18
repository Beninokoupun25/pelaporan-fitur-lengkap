<div class="bg-dark text-white vh-100" style="width: 250px; position: fixed; overflow-y: auto;">
    <div class="p-3 d-flex flex-column" style="min-height: 100vh;">
        <!-- Header -->
        <div>
            <h5 class="text-center mb-4">
                <i class="fas fa-leaf me-2 text-success"></i>SIPEDULI
            </h5>
            
            <div class="text-center mb-4">
                @if(Auth::user()->foto_profil)
                    <img src="{{ asset('storage/'.Auth::user()->foto_profil) }}" 
                         alt="Foto Profil" 
                         class="rounded-circle mb-2" 
                         style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #28a745;">
                @else
                    <div class="bg-success rounded-circle d-inline-flex p-3 mb-2">
                        <i class="fas fa-user fa-2x"></i>
                    </div>
                @endif
                <h6 class="mb-1">{{ Auth::user()->name }}</h6>
                <small class="text-success">
                    <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                    Masyarakat
                </small>
            </div>
            
            <!-- Menu Navigasi -->
            <div class="nav flex-column nav-pills mb-3">
                <a class="nav-link text-white {{ request()->routeIs('masyarakat.dashboard') ? 'active bg-success' : '' }}" 
                   href="{{ route('masyarakat.dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    <span>Dashboard</span>
                </a>
                
                <a class="nav-link text-white {{ request()->routeIs('masyarakat.laporan.index') ? 'active bg-success' : '' }}" 
                   href="{{ route('masyarakat.laporan.index') }}">
                    <i class="fas fa-file-alt me-2"></i>
                    <span>Laporan Saya</span>
                    @php
                        $laporanCount = \App\Models\Laporan::where('user_id', Auth::id())->count();
                    @endphp
                    @if($laporanCount > 0)
                        <span class="badge bg-success float-end">{{ $laporanCount }}</span>
                    @endif
                </a>
                
                <a class="nav-link text-white {{ request()->routeIs('masyarakat.laporan.create') ? 'active bg-success' : '' }}" 
                   href="{{ route('masyarakat.laporan.create') }}">
                    <i class="fas fa-plus-circle me-2"></i>
                    <span>Buat Laporan</span>
                </a>
                
                <a class="nav-link text-white {{ request()->routeIs('map.index') ? 'active bg-success' : '' }}" 
                   href="{{ route('map.index') }}">
                    <i class="fas fa-map-marked-alt me-2"></i>
                    <span>Peta</span>
                </a>
            </div>
            
            <hr class="bg-secondary">
            
            <!-- Menu Bawah -->
            <div class="nav flex-column nav-pills">
                <a class="nav-link text-white {{ request()->routeIs('masyarakat.profile.index') ? 'active bg-success' : '' }} {{ request()->routeIs('masyarakat.profile.edit') ? 'active bg-success' : '' }} {{ request()->routeIs('masyarakat.profile.change-password') ? 'active bg-success' : '' }}" 
                   href="{{ route('masyarakat.profile.index') }}">
                    <i class="fas fa-user me-2"></i>
                    <span>Profil</span>
                    @if(Auth::user()->email_verified_at)
                        <i class="fas fa-check-circle text-success ms-2" data-bs-toggle="tooltip" title="Email Terverifikasi"></i>
                    @else
                        <i class="fas fa-exclamation-circle text-warning ms-2" data-bs-toggle="tooltip" title="Email Belum Terverifikasi"></i>
                    @endif
                </a>
                
                <a class="nav-link text-white position-relative" 
                   href="{{ route('notifikasi.index') }}">
                    <i class="fas fa-bell me-2"></i>
                    <span>Notifikasi</span>
                    @php
                        $notifCount = \App\Models\Notifikasi::where('user_id', Auth::id())
                            ->where('is_read', false)
                            ->count();
                    @endphp
                    @if($notifCount > 0)
                        <span class="position-absolute top-50 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $notifCount }}
                            <span class="visually-hidden">notifikasi baru</span>
                        </span>
                    @endif
                </a>
            </div>
        </div>
        
        <!-- Logout Button (Push to bottom) -->
        <div class="mt-auto">
            <hr class="bg-secondary">
            
            <div class="text-center mb-2">
                <small class="text-muted">
                    <i class="fas fa-code-branch me-1"></i>Version 1.0.0
                </small>
            </div>
            
            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                @csrf
                <button type="button" class="btn btn-danger w-100 text-start d-flex align-items-center" 
                        style="border-radius: 5px; padding: 10px 15px; border: none;"
                        onclick="confirmLogout()">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    <div>
                        <strong>Logout</strong>
                        <br>
                        <small class="text-white-50">Keluar dari sistem</small>
                    </div>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    .nav-link {
        border-radius: 5px;
        margin-bottom: 5px;
        transition: all 0.3s;
        position: relative;
        padding: 10px 15px !important;
    }
    
    .nav-link:hover {
        background-color: rgba(255,255,255,0.1);
        transform: translateX(5px);
    }
    
    .nav-link.active {
        background: linear-gradient(135deg, #28a745, #20c997) !important;
        color: white !important;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
    }
    
    .nav-link.active i {
        color: white !important;
    }
    
    .bg-success {
        background: linear-gradient(135deg, #28a745, #20c997) !important;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.35em 0.65em;
    }
    
    /* Tombol Logout */
    .btn-danger {
        background: linear-gradient(135deg, #dc3545, #c82333);
        transition: all 0.3s;
    }
    
    .btn-danger:hover {
        background: linear-gradient(135deg, #c82333, #bd2130);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
    }
    
    .btn-danger small {
        font-size: 0.7rem;
        opacity: 0.8;
    }
    
    .text-white-50 {
        color: rgba(255, 255, 255, 0.5) !important;
    }
    
    .mt-auto {
        margin-top: auto;
    }
    
    /* Custom scrollbar untuk sidebar */
    ::-webkit-scrollbar {
        width: 6px;
    }
    
    ::-webkit-scrollbar-track {
        background: #2d2d2d;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #28a745;
        border-radius: 3px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #218838;
    }
    
    /* Animasi badge notifikasi */
    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
        100% {
            transform: scale(1);
        }
    }
    
    .badge.bg-danger {
        animation: pulse 2s infinite;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .bg-dark {
            width: 200px !important;
        }
        
        .nav-link span {
            font-size: 0.9rem;
        }
        
        .btn-danger small {
            display: none;
        }
    }
</style>

<script>
    function confirmLogout() {
        Swal.fire({
            title: 'Konfirmasi Logout',
            text: 'Apakah Anda yakin ingin keluar dari sistem?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Logout!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan loading
                Swal.fire({
                    title: 'Logout...',
                    text: 'Mohon tunggu',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Submit form logout
                document.getElementById('logoutForm').submit();
            }
        });
    }

    // Tooltips
    $(document).ready(function() {
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
</script>