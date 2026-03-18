<div class="bg-dark text-white vh-100" style="width: 250px; position: fixed; overflow-y: auto;">
    <div class="p-3 d-flex flex-column" style="min-height: 100vh;">
        <!-- Header -->
        <div>
            <h5 class="text-center mb-4">
                <i class="fas fa-leaf me-2"></i>SIPEDULI
            </h5>
            
            <div class="text-center mb-4">
                <div class="bg-warning rounded-circle d-inline-flex p-3 mb-2">
                    <i class="fas fa-crown fa-2x"></i>
                </div>
                <h6>{{ Auth::user()->name }}</h6>
                <small class="text-warning">Administrator</small>
            </div>
            
            <div class="nav flex-column nav-pills">
                <a class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active bg-warning' : '' }}" 
                   href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
                
                <a class="nav-link text-white {{ request()->routeIs('admin.laporan.index') ? 'active bg-warning' : '' }}" 
                   href="{{ route('admin.laporan.index') }}">
                    <i class="fas fa-file-alt me-2"></i>Semua Laporan
                </a>
                
                <a class="nav-link text-white {{ request()->routeIs('admin.user.index') ? 'active bg-warning' : '' }}" 
                   href="{{ route('admin.user.index') }}">
                    <i class="fas fa-users me-2"></i>Manajemen User
                </a>
                
                <a class="nav-link text-white {{ request()->routeIs('admin.statistik.index') ? 'active bg-warning' : '' }}" 
                   href="{{ route('admin.statistik.index') }}">
                    <i class="fas fa-chart-bar me-2"></i>Statistik
                </a>
                
                <a class="nav-link text-white {{ request()->routeIs('admin.map.index') ? 'active bg-warning' : '' }}" 
                   href="{{ route('admin.map.index') }}">
                    <i class="fas fa-map-marked-alt me-2"></i>Peta
                </a>
                
                <hr class="bg-secondary">
                
                <a class="nav-link text-white" href="#">
                    <i class="fas fa-user me-2"></i>Profil
                </a>
                
                <a class="nav-link text-white" href="#">
                    <i class="fas fa-bell me-2"></i>Notifikasi
                </a>
            </div>
        </div>
        
        <!-- LOGOUT SECTION - DIPINDAH KE BAWAH -->
        <div class="mt-auto">
            <hr class="bg-secondary">
            
            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                @csrf
                <button type="submit" class="nav-link text-white bg-danger w-100 text-start border-0" 
                        style="border-radius: 5px; padding: 10px 15px;">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    <strong>Logout</strong>
                    <br>
                    <small class="text-white-50">Keluar dari sistem</small>
                </button>
            </form>
            
            <div class="text-center mt-3">
                <small class="text-muted">
                    <i class="fas fa-code-branch me-1"></i>Version 1.0.0
                </small>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-link {
        border-radius: 5px;
        margin-bottom: 5px;
        transition: all 0.3s;
    }
    
    .nav-link:hover {
        background-color: rgba(255,255,255,0.1);
        transform: translateX(5px);
    }
    
    .nav-link.active {
        background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
        color: #212529 !important;
    }
    
    .bg-warning {
        background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
    }
    
    .bg-danger {
        background: linear-gradient(135deg, #dc3545, #c82333) !important;
    }
    
    .bg-danger:hover {
        background: linear-gradient(135deg, #c82333, #bd2130) !important;
        box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
    }
    
    .text-white-50 {
        color: rgba(255, 255, 255, 0.5) !important;
    }
    
    .mt-auto {
        margin-top: auto;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 6px;
    }
    
    ::-webkit-scrollbar-track {
        background: #2d2d2d;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #ffc107;
        border-radius: 3px;
    }
</style>

<script>
    // Konfirmasi logout dengan alert biasa (tanpa SweetAlert)
    document.getElementById('logoutForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (confirm('Apakah Anda yakin ingin keluar dari sistem?')) {
            this.submit();
        }
    });
</script>