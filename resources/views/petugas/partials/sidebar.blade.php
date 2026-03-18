<div class="bg-dark text-white vh-100" style="width: 250px; position: fixed; overflow-y: auto;">
    <div class="p-3 d-flex flex-column" style="min-height: 100vh;">
        <!-- Header -->
        <div>
            <h5 class="text-center mb-4">
                <i class="fas fa-leaf me-2"></i>SIPEDULI
            </h5>
            
            <div class="text-center mb-4">
                <div class="bg-info rounded-circle d-inline-flex p-3 mb-2">
                    <i class="fas fa-hard-hat fa-2x"></i>
                </div>
                <h6>{{ Auth::user()->name }}</h6>
                <small class="text-info">Petugas</small>
            </div>
            
            <div class="nav flex-column nav-pills">
                <a class="nav-link text-white {{ request()->routeIs('petugas.dashboard') ? 'active bg-info' : '' }}" 
                   href="{{ route('petugas.dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
                
                <a class="nav-link text-white {{ request()->routeIs('petugas.laporan.index') ? 'active bg-info' : '' }}" 
                   href="{{ route('petugas.laporan.index') }}">
                    <i class="fas fa-list me-2"></i>Laporan Masuk
                    @php
                        $laporanMenunggu = \App\Models\Laporan::where('status', 'diverifikasi')->count();
                    @endphp
                    @if($laporanMenunggu > 0)
                        <span class="badge bg-warning float-end">{{ $laporanMenunggu }}</span>
                    @endif
                </a>
                
                <a class="nav-link text-white {{ request()->routeIs('petugas.penanganan.index') ? 'active bg-info' : '' }}" 
                   href="{{ route('petugas.penanganan.index') }}">
                    <i class="fas fa-tasks me-2"></i>Penanganan Saya
                    @php
                        $penangananAktif = \App\Models\Penanganan::where('petugas_id', Auth::id())
                            ->where('status', 'diproses')
                            ->count();
                    @endphp
                    @if($penangananAktif > 0)
                        <span class="badge bg-primary float-end">{{ $penangananAktif }}</span>
                    @endif
                </a>
                
                <a class="nav-link text-white" href="{{ route('map.index') }}">
                    <i class="fas fa-map-marked-alt me-2"></i>Peta
                </a>
            </div>
        </div>
        
        <!-- LOGOUT SECTION -->
        <div class="mt-auto">
            <hr class="bg-secondary">
            
            <a class="nav-link text-white" href="#">
                <i class="fas fa-user me-2"></i>Profil
            </a>
            
            <a class="nav-link text-white position-relative" href="#">
                <i class="fas fa-bell me-2"></i>Notifikasi
                @php
                    $notifCount = \App\Models\Notifikasi::where('user_id', Auth::id())
                        ->where('is_read', false)
                        ->count();
                @endphp
                @if($notifCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $notifCount }}
                    </span>
                @endif
            </a>
            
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
        background: linear-gradient(135deg, #17a2b8, #0dcaf0) !important;
        color: white !important;
    }
    
    .bg-info {
        background: linear-gradient(135deg, #17a2b8, #0dcaf0) !important;
    }
    
    .bg-danger {
        background: linear-gradient(135deg, #dc3545, #c82333) !important;
    }
    
    .bg-danger:hover {
        background: linear-gradient(135deg, #c82333, #bd2130) !important;
        box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.35em 0.65em;
    }
    
    .mt-auto {
        margin-top: auto;
    }
</style>

<script>
    document.getElementById('logoutForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        if (confirm('Apakah Anda yakin ingin keluar dari sistem?')) {
            this.submit();
        }
    });
</script>