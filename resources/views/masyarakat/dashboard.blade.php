@extends('layouts.app')

@section('title', 'Dashboard Masyarakat - SIPEDULI')
@section('page-title', 'Dashboard Masyarakat')

@section('content')
<!-- Header with Welcome Message - Mobile Friendly -->
<div class="row mb-3 mb-md-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-gradient-primary text-white">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center text-center text-sm-start">
                    <div class="mb-3 mb-sm-0">
                        <h2 class="fw-bold mb-1 mb-md-2 fs-2 fs-md-1">
                            <i class="fas fa-leaf me-2"></i>Halo, {{ Auth::user()->name }}!
                        </h2>
                        <p class="mb-0 opacity-75 small">
                            Selamat datang di SIPEDULI. Mari bersama menjaga kebersihan Kota Ambon.
                        </p>
                    </div>
                    <div class="text-center">
                        <div class="stats-icon-circle bg-white text-success mx-auto" style="width: 50px; height: 50px;">
                            <i class="fas fa-map-marked-alt fa-2x"></i>
                        </div>
                        <small class="text-white d-block mt-1 small">Total Laporanmu</small>
                        <h3 class="text-white mb-0 fs-4 fs-md-3">{{ $total_laporan }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Cards - Mobile Responsive Grid -->
<div class="row g-2 g-md-3 g-lg-4 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-2 p-md-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-warning-subtle rounded-3 p-2 p-md-3 me-2 me-md-3">
                        <i class="fas fa-clock text-warning fa-2x fa-md-1"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block d-md-inline">Menunggu</span>
                        <h3 class="fw-bold mb-0 fs-5 fs-md-4">{{ $laporan_pending }}</h3>
                        <small class="text-muted d-none d-md-block">Pending</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-2 p-md-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-info-subtle rounded-3 p-2 p-md-3 me-2 me-md-3">
                        <i class="fas fa-spinner text-info fa-2x fa-md-1"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block d-md-inline">Diproses</span>
                        <h3 class="fw-bold mb-0 fs-5 fs-md-4">{{ $laporan_diproses }}</h3>
                        <small class="text-muted d-none d-md-block">Dalam Penanganan</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-2 p-md-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-success-subtle rounded-3 p-2 p-md-3 me-2 me-md-3">
                        <i class="fas fa-check-circle text-success fa-2x fa-md-1"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block d-md-inline">Selesai</span>
                        <h3 class="fw-bold mb-0 fs-5 fs-md-4">{{ $laporan_selesai }}</h3>
                        <small class="text-muted d-none d-md-block">Ditangani</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-2 p-md-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-primary-subtle rounded-3 p-2 p-md-3 me-2 me-md-3">
                        <i class="fas fa-file-alt text-primary fa-2x fa-md-1"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block d-md-inline">Total</span>
                        <h3 class="fw-bold mb-0 fs-5 fs-md-4">{{ $total_laporan }}</h3>
                        <small class="text-muted d-none d-md-block">Semua Laporan</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Map - Stack on Mobile -->
<div class="row g-3 g-lg-4 mb-4">
    <!-- Quick Actions -->
    <div class="col-12 col-lg-4 order-2 order-lg-1">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-3 pt-md-4">
                <h5 class="mb-0 fs-6 fs-md-5">
                    <i class="fas fa-bolt me-2 text-warning"></i>
                    Aksi Cepat
                </h5>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="d-grid gap-2 gap-md-3">
                    <a href="{{ route('masyarakat.laporan.create') }}" 
                       class="btn btn-success btn-sm btn-md-lg py-2 py-md-3">
                        <i class="fas fa-plus-circle me-2"></i>
                        <span class="small d-inline d-md-inline">Buat Laporan Baru</span>
                    </a>
                    
                    <a href="{{ route('masyarakat.laporan.index') }}" 
                       class="btn btn-outline-primary btn-sm btn-md-lg py-2 py-md-3">
                        <i class="fas fa-list me-2"></i>
                        <span class="small d-inline d-md-inline">Lihat Semua Laporanku</span>
                    </a>
                    
                    <a href="{{ route('map.index') }}" 
                       class="btn btn-outline-info btn-sm btn-md-lg py-2 py-md-3">
                        <i class="fas fa-map-marked-alt me-2"></i>
                        <span class="small d-inline d-md-inline">Lihat Peta Sebaran</span>
                    </a>
                </div>

                <hr class="my-3 my-md-4">

                <div class="bg-light rounded-3 p-3">
                    <h6 class="mb-3 small fw-bold">
                        <i class="fas fa-info-circle me-2 text-info"></i>
                        Informasi
                    </h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2 small">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Verifikasi 1x24 jam
                        </li>
                        <li class="mb-2 small">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Sertakan foto
                        </li>
                        <li class="mb-2 small">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Pantau status real-time
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Preview -->
    <div class="col-12 col-lg-8 order-1 order-lg-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-3 pt-md-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fs-6 fs-md-5">
                    <i class="fas fa-map-marked-alt me-2 text-danger"></i>
                    <span class="d-none d-sm-inline">Peta Sebaran Sampah Ilegal</span>
                    <span class="d-sm-none">Peta Sebaran</span>
                </h5>
                <a href="{{ route('map.index') }}" class="btn btn-sm btn-outline-success">
                    <span class="d-none d-sm-inline">Lihat Lengkap</span>
                    <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div id="dashboardMap" style="height: 250px; width: 100%; border-radius: 0 0 10px 10px;"></div>
            </div>
            <div class="card-footer bg-transparent border-0 text-end p-2">
                <small class="text-muted small">
                    <i class="fas fa-info-circle me-1"></i>
                    <span class="d-none d-sm-inline">Klik marker untuk melihat detail laporan</span>
                    <span class="d-sm-none">Klik marker untuk detail</span>
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Recent Reports - Mobile Optimized -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-3 pt-md-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fs-6 fs-md-5">
                    <i class="fas fa-history me-2 text-success"></i>
                    <span class="d-none d-sm-inline">Laporan Terbaru</span>
                    <span class="d-sm-none">Terbaru</span>
                </h5>
                <a href="{{ route('masyarakat.laporan.index') }}" class="btn btn-sm btn-outline-success">
                    <span class="d-none d-sm-inline">Lihat Semua</span>
                    <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0 p-md-3">
                @if($laporan_terbaru->count() > 0)
                    <!-- Mobile View (Card Layout) -->
                    <div class="d-block d-md-none">
                        @foreach($laporan_terbaru as $laporan)
                            <div class="border-bottom p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="fw-bold mb-0 small">{{ Str::limit($laporan->judul, 40) }}</h6>
                                    @php
                                        $statusClass = [
                                            'pending' => 'warning',
                                            'diverifikasi' => 'info',
                                            'diproses' => 'primary',
                                            'selesai' => 'success',
                                            'ditolak' => 'danger'
                                        ][$laporan->status];
                                        
                                        $statusText = [
                                            'pending' => 'Pending',
                                            'diverifikasi' => 'Terverifikasi',
                                            'diproses' => 'Diproses',
                                            'selesai' => 'Selesai',
                                            'ditolak' => 'Ditolak'
                                        ][$laporan->status];
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">{{ $statusText }}</span>
                                </div>
                                
                                <p class="small text-muted mb-2">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                    {{ Str::limit($laporan->lokasi, 30) }}
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $laporan->created_at->format('d/m/Y H:i') }}
                                    </small>
                                    <a href="{{ route('masyarakat.laporan.show', $laporan->id) }}" 
                                       class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Desktop View (Table Layout) -->
                    <div class="table-responsive d-none d-md-block">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Judul Laporan</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporan_terbaru as $index => $laporan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ Str::limit($laporan->judul, 30) }}</strong>
                                        @if($laporan->foto)
                                            <i class="fas fa-camera text-success ms-2" 
                                               data-bs-toggle="tooltip" 
                                               title="Memiliki foto"></i>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-truncate d-inline-block" style="max-width: 150px;">
                                            <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                            {{ Str::limit($laporan->lokasi, 30) }}
                                        </span>
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar text-info me-1"></i>
                                        {{ $laporan->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $statusClass }} p-2">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('masyarakat.laporan.show', $laporan->id) }}" 
                                           class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                            <span class="d-none d-lg-inline ms-1">Detail</span>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-file-alt fa-3x fa-md-4 text-muted mb-3"></i>
                        <h5 class="text-muted small fs-6">Belum Ada Laporan</h5>
                        <p class="text-muted small mb-3">Anda belum membuat laporan apapun.</p>
                        <a href="{{ route('masyarakat.laporan.create') }}" 
                           class="btn btn-success btn-sm">
                            <i class="fas fa-plus-circle me-2"></i>
                            Buat Laporan Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Tips Section - Mobile Optimized -->
<div class="row mt-3 mt-md-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-gradient-tips">
            <div class="card-body p-3 p-md-4">
                <div class="row align-items-center">
                    <div class="col-12 col-md-8">
                        <h5 class="text-white mb-2 fs-6 fs-md-5">
                            <i class="fas fa-lightbulb me-2"></i>
                            <span class="d-none d-sm-inline">Tips Melaporkan Sampah Ilegal</span>
                            <span class="d-sm-none">Tips Pelaporan</span>
                        </h5>
                        <ul class="list-unstyled text-white-50 mb-0">
                            <li class="mb-1 mb-md-2 small">
                                <i class="fas fa-check-circle text-white me-2"></i>
                                <span class="d-none d-sm-inline">Ambil foto yang jelas</span>
                                <span class="d-sm-none">Foto jelas</span>
                            </li>
                            <li class="mb-1 mb-md-2 small">
                                <i class="fas fa-check-circle text-white me-2"></i>
                                <span class="d-none d-sm-inline">Deskripsi detail</span>
                                <span class="d-sm-none">Deskripsi detail</span>
                            </li>
                            <li class="mb-1 mb-md-2 small">
                                <i class="fas fa-check-circle text-white me-2"></i>
                                <span class="d-none d-sm-inline">Titik lokasi tepat</span>
                                <span class="d-sm-none">Lokasi tepat</span>
                            </li>
                            <li class="small">
                                <i class="fas fa-check-circle text-white me-2"></i>
                                <span class="d-none d-sm-inline">Pantau status laporan</span>
                                <span class="d-sm-none">Pantau status</span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-4 text-center d-none d-md-block">
                        <i class="fas fa-lightbulb fa-4x fa-md-5 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Custom Variables */
    :root {
        --gradient-primary: linear-gradient(135deg, #28a745, #20c997);
        --gradient-tips: linear-gradient(135deg, #17a2b8, #0d6efd);
    }

    /* Gradient Backgrounds */
    .bg-gradient-primary {
        background: var(--gradient-primary);
    }
    
    .bg-gradient-tips {
        background: var(--gradient-tips);
    }

    /* Stats Icon Circle */
    .stats-icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        box-shadow: 0 5px 15px rgba(255,255,255,0.3);
    }

    /* Stats Icon untuk Cards */
    .stats-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .stats-icon i {
        transition: transform 0.3s ease;
        font-size: 1.5rem;
    }

    .card:hover .stats-icon i {
        transform: scale(1.2);
    }

    /* Background Subtle Colors */
    .bg-warning-subtle {
        background: rgba(255, 193, 7, 0.1);
    }
    
    .bg-info-subtle {
        background: rgba(23, 162, 184, 0.1);
    }
    
    .bg-success-subtle {
        background: rgba(40, 167, 69, 0.1);
    }
    
    .bg-primary-subtle {
        background: rgba(13, 110, 253, 0.1);
    }

    /* Card Styling */
    .card {
        border-radius: 12px;
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
    }

    /* Badge Styling */
    .badge {
        padding: 0.35rem 0.75rem;
        font-weight: 500;
        border-radius: 6px;
        font-size: 0.75rem;
    }

    /* Map Container */
    #dashboardMap {
        z-index: 1;
    }

    /* Button Styling */
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .btn-success {
        background: var(--gradient-primary);
        border: none;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #218838, #1e7e34);
    }

    /* Font Size Responsive */
    .fs-md-1 { font-size: 2.5rem; }
    .fs-md-2 { font-size: 2rem; }
    .fs-md-3 { font-size: 1.75rem; }
    .fs-md-4 { font-size: 1.5rem; }
    .fs-md-5 { font-size: 1.25rem; }

    @media (min-width: 768px) {
        .stats-icon {
            width: 60px;
            height: 60px;
        }
        
        .stats-icon i {
            font-size: 2rem;
        }
        
        .stats-icon-circle {
            width: 60px;
            height: 60px;
        }
        
        .stats-icon-circle i {
            font-size: 2rem;
        }
        
        .badge {
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
        }
        
        #dashboardMap {
            height: 350px !important;
        }
    }

    /* Mobile Specific */
    @media (max-width: 576px) {
        .stats-icon {
            width: 40px;
            height: 40px;
        }
        
        .stats-icon i {
            font-size: 1.25rem;
        }
        
        h3.fw-bold {
            font-size: 1.1rem;
        }
        
        .card-body {
            padding: 0.75rem;
        }
        
        #dashboardMap {
            height: 200px !important;
        }
        
        .btn-sm-md-lg {
            font-size: 0.85rem;
            padding: 0.5rem;
        }
    }

    @media (min-width: 577px) and (max-width: 768px) {
        #dashboardMap {
            height: 250px !important;
        }
    }

    /* Custom Scrollbar */
    .table-responsive::-webkit-scrollbar {
        height: 4px;
    }
    
    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #28a745, #20c997);
        border-radius: 10px;
    }

    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .card {
        animation: fadeInUp 0.4s ease forwards;
    }
    
    .card:nth-child(1) { animation-delay: 0.05s; }
    .card:nth-child(2) { animation-delay: 0.1s; }
    .card:nth-child(3) { animation-delay: 0.15s; }
    .card:nth-child(4) { animation-delay: 0.2s; }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    $(document).ready(function() {
        // Initialize map dengan delay untuk mobile
        setTimeout(function() {
            initDashboardMap();
        }, 100);
        
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Handle orientation change
        $(window).on('orientationchange', function() {
            setTimeout(function() {
                if (map) map.invalidateSize();
            }, 200);
        });
    });

    var map;

    function initDashboardMap() {
        // Koordinat pusat Ambon
        var centerLat = -3.6554;
        var centerLng = 128.1908;
        
        map = L.map('dashboardMap', {
            center: [centerLat, centerLng],
            zoom: 12,
            zoomControl: true,
            scrollWheelZoom: false,
            dragging: true,
            tap: true // Better touch support
        });
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Load markers
        loadMarkers();
        
        // Handle window resize
        $(window).on('resize', function() {
            clearTimeout(window.mapResizeTimer);
            window.mapResizeTimer = setTimeout(function() {
                if (map) map.invalidateSize();
            }, 100);
        });
    }

    function loadMarkers() {
        $.ajax({
            url: '{{ route("map.get-laporan") }}',
            method: 'GET',
            timeout: 5000, // Timeout untuk mobile
            success: function(laporans) {
                var recentLaporans = laporans.slice(0, 8); // Kurangi jumlah marker untuk mobile
                
                recentLaporans.forEach(function(laporan) {
                    if (laporan.lat && laporan.lng) {
                        var icon = getMarkerIcon(laporan.status);
                        
                        var marker = L.marker([laporan.lat, laporan.lng], {
                            icon: icon
                        }).addTo(map);
                        
                        var statusClass = {
                            'pending': 'warning',
                            'diverifikasi': 'info',
                            'diproses': 'primary',
                            'selesai': 'success',
                            'ditolak': 'danger'
                        };
                        
                        var statusText = {
                            'pending': 'Pending',
                            'diverifikasi': 'Terverifikasi',
                            'diproses': 'Diproses',
                            'selesai': 'Selesai',
                            'ditolak': 'Ditolak'
                        };
                        
                        marker.bindPopup(`
                            <div class="text-center p-1 p-md-2" style="min-width: 150px;">
                                <strong class="d-block mb-1 small">${laporan.judul}</strong>
                                <small class="d-block text-muted small">${laporan.lokasi}</small>
                                <span class="badge bg-${statusClass[laporan.status]} mt-1" style="font-size: 0.7rem;">
                                    ${statusText[laporan.status]}
                                </span>
                            </div>
                        `);
                    }
                });
            },
            error: function(xhr) {
                console.log('Map loading error:', xhr);
                // Fallback message
                $('#dashboardMap').after(
                    '<div class="alert alert-warning m-2 small">' +
                    'Peta tidak dapat dimuat. Periksa koneksi internet Anda.' +
                    '</div>'
                );
            }
        });
    }

    function getMarkerIcon(status) {
        var iconUrl;
        
        switch(status) {
            case 'pending':
                iconUrl = 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-yellow.png';
                break;
            case 'diverifikasi':
                iconUrl = 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png';
                break;
            case 'diproses':
                iconUrl = 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-violet.png';
                break;
            case 'selesai':
                iconUrl = 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png';
                break;
            default:
                iconUrl = 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-grey.png';
        }
        
        return L.icon({
            iconUrl: iconUrl,
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });
    }
</script>
@endpush