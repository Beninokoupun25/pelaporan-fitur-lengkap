@extends('layouts.app')

@section('title', 'Detail Laporan - SIPEDULI')
@section('page-title', 'Detail Laporan Masuk')

@section('content')
<!-- Header Actions - Mobile Friendly -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div class="d-flex flex-wrap gap-2">
        <span class="badge bg-info fs-6 p-3">
            <i class="fas fa-check-circle me-2"></i>Laporan Terverifikasi
        </span>
        <span class="badge bg-primary fs-6 p-3 d-md-none">
            <i class="fas fa-hashtag me-2"></i>#LP-{{ str_pad($laporan->id, 5, '0', STR_PAD_LEFT) }}
        </span>
    </div>
    <div class="d-flex flex-wrap gap-2 w-100 w-md-auto">
        <a href="{{ route('petugas.penanganan.create', $laporan->id) }}" 
           class="btn btn-success flex-fill flex-md-grow-0">
            <i class="fas fa-play me-2"></i>
            <span class="d-none d-sm-inline">Proses Laporan</span>
            <span class="d-sm-none">Proses</span>
        </a>
        <a href="{{ route('petugas.laporan.index') }}" 
           class="btn btn-secondary flex-fill flex-md-grow-0">
            <i class="fas fa-arrow-left me-2"></i>
            <span class="d-none d-sm-inline">Kembali</span>
            <span class="d-sm-none">Back</span>
        </a>
    </div>
</div>

<!-- Info Cards - Grid Responsif -->
<div class="row g-3 g-lg-4">
    <!-- Informasi Laporan -->
    <div class="col-12 col-lg-8">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-gradient-primary text-white py-3">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Informasi Laporan
                </h5>
            </div>
            <div class="card-body">
                <h4 class="fw-bold mb-3">{{ $laporan->judul }}</h4>
                <p class="text-muted mb-4">{{ $laporan->deskripsi }}</p>
                
                <div class="row g-4">
                    <!-- Lokasi -->
                    <div class="col-12 col-sm-6">
                        <div class="d-flex gap-3">
                            <div class="info-icon bg-light rounded-3 p-3">
                                <i class="fas fa-map-marker-alt text-danger fa-2x"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">Lokasi</h6>
                                <p class="mb-1 text-break">{{ $laporan->lokasi }}</p>
                                <small class="text-muted d-block text-break">
                                    <i class="fas fa-globe-asia me-1"></i>
                                    {{ number_format($laporan->latitude, 6) }}, {{ number_format($laporan->longitude, 6) }}
                                </small>
                                <button class="btn btn-link p-0 mt-1" 
                                        onclick="lihatPeta({{ $laporan->latitude }}, {{ $laporan->longitude }})">
                                    <i class="fas fa-external-link-alt me-1"></i>Lihat di Peta
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tanggal Laporan -->
                    <div class="col-12 col-sm-6">
                        <div class="d-flex gap-3">
                            <div class="info-icon bg-light rounded-3 p-3">
                                <i class="fas fa-calendar text-info fa-2x"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">Tanggal Laporan</h6>
                                <p class="mb-1">{{ $laporan->created_at->translatedFormat('l, d F Y') }}</p>
                                <small class="text-muted">{{ $laporan->created_at->format('H:i') }} WIT</small>
                            </div>
                        </div>
                    </div>

                    <!-- ID Laporan (Desktop) -->
                    <div class="col-12 col-sm-6 d-none d-md-block">
                        <div class="d-flex gap-3">
                            <div class="info-icon bg-light rounded-3 p-3">
                                <i class="fas fa-tag text-success fa-2x"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">ID Laporan</h6>
                                <p class="mb-1">#LP-{{ str_pad($laporan->id, 5, '0', STR_PAD_LEFT) }}</p>
                                <small class="text-muted">Gunakan ID untuk pelacakan</small>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-12 col-sm-6">
                        <div class="d-flex gap-3">
                            <div class="info-icon bg-light rounded-3 p-3">
                                <i class="fas fa-flag text-warning fa-2x"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">Status</h6>
                                <span class="badge bg-info fs-6 mb-1">Terverifikasi</span>
                                <small class="d-block text-muted">Siap untuk diproses</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Pelapor -->
    <div class="col-12 col-lg-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-gradient-success text-white py-3">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>
                    Informasi Pelapor
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="avatar-wrapper bg-success rounded-circle mx-auto mb-3">
                        <i class="fas fa-user-circle fa-4x text-white"></i>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $laporan->user->name }}</h5>
                    <span class="badge bg-success">Masyarakat</span>
                </div>

                <div class="vstack gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-envelope text-success fa-fw"></i>
                        <div class="text-truncate">
                            <small class="text-muted d-block">Email</small>
                            <span class="text-break">{{ $laporan->user->email }}</span>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-phone text-success fa-fw"></i>
                        <div>
                            <small class="text-muted d-block">No. HP</small>
                            @if($laporan->user->no_hp)
                                <span>{{ $laporan->user->no_hp }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3">
                        <i class="fas fa-map-marker-alt text-success fa-fw"></i>
                        <div>
                            <small class="text-muted d-block">Alamat</small>
                            <span class="text-break">{{ $laporan->user->alamat ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                @if($laporan->user->no_hp)
                    <a href="https://wa.me/{{ $laporan->user->no_hp }}?text=Halo%20{{ urlencode($laporan->user->name) }}%2C%20saya%20{{ urlencode(Auth::user()->name) }}%20petugas%20dari%20SIPEDULI.%20Saya%20akan%20segera%20memproses%20laporan%20Anda%20dengan%20judul%20{{ urlencode($laporan->judul) }}." 
                       class="btn btn-success w-100 mt-4 py-3" target="_blank">
                        <i class="fab fa-whatsapp me-2 fa-lg"></i>
                        <span class="d-none d-sm-inline">Hubungi via WhatsApp</span>
                        <span class="d-sm-none">WhatsApp</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Foto Bukti -->
    <div class="col-12 col-md-6">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-gradient-warning text-white py-3">
                <h5 class="mb-0">
                    <i class="fas fa-camera me-2"></i>
                    Foto Bukti
                </h5>
            </div>
            <div class="card-body">
                @if($laporan->foto)
                    <div class="text-center">
                        <div class="image-wrapper rounded-3 overflow-hidden mb-3">
                            <img src="{{ asset('storage/'.$laporan->foto) }}" 
                                 alt="Foto Bukti" 
                                 class="img-fluid w-100" 
                                 style="max-height: 400px; object-fit: cover; cursor: pointer;"
                                 onclick="showImage('{{ asset('storage/'.$laporan->foto) }}')">
                        </div>
                        
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <button class="btn btn-info" onclick="showImage('{{ asset('storage/'.$laporan->foto) }}')">
                                <i class="fas fa-search-plus me-2"></i>
                                <span class="d-none d-sm-inline">Perbesar</span>
                            </button>
                            <a href="{{ asset('storage/'.$laporan->foto) }}" download 
                               class="btn btn-success">
                                <i class="fas fa-download me-2"></i>
                                <span class="d-none d-sm-inline">Download</span>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-image fa-5x text-muted mb-4"></i>
                        <p class="text-muted fs-5">Tidak ada foto bukti</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Peta Lokasi -->
    <div class="col-12 col-md-6">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-gradient-danger text-white py-3">
                <h5 class="mb-0">
                    <i class="fas fa-map-marked-alt me-2"></i>
                    Lokasi di Peta
                </h5>
            </div>
            <div class="card-body p-0">
                <div id="detailMap" class="map-container" style="height: 400px;"></div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="https://www.google.com/maps?q={{ $laporan->latitude }},{{ $laporan->longitude }}" 
                   target="_blank" class="btn btn-outline-success w-100">
                    <i class="fas fa-external-link-alt me-2"></i>
                    Buka di Google Maps
                </a>
            </div>
        </div>
    </div>

    <!-- Laporan Serupa -->
    @if(isset($laporanSerupa) && $laporanSerupa->count() > 0)
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-gradient-info text-white py-3">
                <h5 class="mb-0">
                    <i class="fas fa-clone me-2"></i>
                    Laporan Serupa di Lokasi Sekitar
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Judul Laporan</th>
                                <th class="d-none d-md-table-cell">Pelapor</th>
                                <th class="d-none d-sm-table-cell">Tanggal</th>
                                <th>Status</th>
                                <th class="pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($laporanSerupa as $index => $ls)
                            <tr>
                                <td class="ps-4">{{ $index + 1 }}</td>
                                <td>{{ Str::limit($ls->judul, 40) }}</td>
                                <td class="d-none d-md-table-cell">{{ $ls->user->name }}</td>
                                <td class="d-none d-sm-table-cell">{{ $ls->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge bg-info">Terverifikasi</span>
                                </td>
                                <td class="pe-4">
                                    <a href="{{ route('petugas.laporan.show', $ls->id) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Modal Preview Foto -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-camera me-2"></i>
                    Foto Bukti Laporan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" alt="Foto Bukti" class="img-fluid w-100">
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Modern Variables */
    :root {
        --gradient-primary: linear-gradient(135deg, #28a745, #20c997);
        --gradient-success: linear-gradient(135deg, #28a745, #1e7e34);
        --gradient-info: linear-gradient(135deg, #17a2b8, #0d8ca0);
        --gradient-warning: linear-gradient(135deg, #ffc107, #fd7e14);
        --gradient-danger: linear-gradient(135deg, #dc3545, #c82333);
    }

    /* Card Headers dengan Gradient */
    .bg-gradient-primary {
        background: var(--gradient-primary);
    }
    .bg-gradient-success {
        background: var(--gradient-success);
    }
    .bg-gradient-info {
        background: var(--gradient-info);
    }
    .bg-gradient-warning {
        background: var(--gradient-warning);
    }
    .bg-gradient-danger {
        background: var(--gradient-danger);
    }

    /* Card Styling */
    .card {
        border-radius: 15px;
        transition: all 0.3s ease;
        overflow: hidden;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
    }
    
    .card-header {
        border-bottom: none;
        position: relative;
        overflow: hidden;
    }
    
    .card-header::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2));
        transform: skewX(-20deg) translateX(100px);
        transition: transform 0.5s ease;
    }
    
    .card:hover .card-header::after {
        transform: skewX(-20deg) translateX(-100px);
    }

    /* Info Icon */
    .info-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef) !important;
        border-radius: 15px !important;
        transition: all 0.3s ease;
    }
    
    .info-icon i {
        transition: transform 0.3s ease;
    }
    
    .d-flex:hover .info-icon i {
        transform: scale(1.2);
    }

    /* Avatar Wrapper */
    .avatar-wrapper {
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--gradient-success);
        border: 4px solid rgba(255,255,255,0.5);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        transition: all 0.3s ease;
    }
    
    .avatar-wrapper:hover {
        transform: scale(1.05);
        border-color: white;
    }

    /* Image Wrapper */
    .image-wrapper {
        border-radius: 15px;
        overflow: hidden;
        cursor: pointer;
        position: relative;
    }
    
    .image-wrapper::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 1;
    }
    
    .image-wrapper:hover::before {
        opacity: 1;
    }
    
    .image-wrapper::after {
        content: '\f00e';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0);
        color: white;
        font-size: 2rem;
        z-index: 2;
        transition: transform 0.3s ease;
    }
    
    .image-wrapper:hover::after {
        transform: translate(-50%, -50%) scale(1);
    }

    /* Map Container */
    .map-container {
        min-height: 350px;
        width: 100%;
        border-radius: 0;
        z-index: 1;
    }

    /* Badge Styling */
    .badge {
        padding: 0.5rem 1rem;
        font-weight: 500;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    /* Responsive Breakpoints */
    @media (max-width: 576px) {
        .info-icon {
            width: 50px;
            height: 50px;
        }
        
        .info-icon i {
            font-size: 1.5rem;
        }
        
        .avatar-wrapper {
            width: 80px;
            height: 80px;
        }
        
        .avatar-wrapper i {
            font-size: 3rem;
        }
        
        .map-container {
            height: 300px !important;
        }
        
        .btn {
            padding: 0.75rem;
        }
    }

    @media (min-width: 577px) and (max-width: 768px) {
        .map-container {
            height: 350px !important;
        }
    }

    /* Custom Scrollbar */
    .table-responsive::-webkit-scrollbar {
        height: 6px;
    }
    
    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #28a745, #20c997);
        border-radius: 10px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #218838, #1e7e34);
    }

    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .card {
        animation: fadeInUp 0.5s ease forwards;
    }
    
    .card:nth-child(1) { animation-delay: 0.1s; }
    .card:nth-child(2) { animation-delay: 0.2s; }
    .card:nth-child(3) { animation-delay: 0.3s; }
    .card:nth-child(4) { animation-delay: 0.4s; }
    .card:nth-child(5) { animation-delay: 0.5s; }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    $(document).ready(function() {
        // Inisialisasi peta dengan handling resize
        initMap();
        
        // Handle window resize untuk responsif map
        $(window).on('resize', function() {
            setTimeout(function() {
                if (map) {
                    map.invalidateSize();
                }
            }, 100);
        });
    });

    // Variabel global untuk map
    var map;

    function initMap() {
        var lat = {{ $laporan->latitude ?? -3.6554 }};
        var lng = {{ $laporan->longitude ?? 128.1908 }};
        
        map = L.map('detailMap', {
            center: [lat, lng],
            zoom: 15,
            zoomControl: true,
            scrollWheelZoom: true,
            fadeAnimation: true,
            markerZoomAnimation: true
        });
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Marker dengan custom icon
        var marker = L.marker([lat, lng], {
            icon: L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            })
        }).addTo(map);
        
        marker.bindPopup(`
            <div class="text-center p-2">
                <strong class="d-block mb-1">{{ $laporan->judul }}</strong>
                <small class="d-block text-muted">{{ $laporan->lokasi }}</small>
                <span class="badge bg-info mt-2">Terverifikasi</span>
            </div>
        `).openPopup();
        
        // Circle area
        L.circle([lat, lng], {
            color: '#28a745',
            fillColor: '#28a745',
            fillOpacity: 0.1,
            radius: 100,
            weight: 2
        }).addTo(map);
        
        // Scale control
        L.control.scale({ imperial: false, metric: true }).addTo(map);
    }

    function showImage(src) {
        $('#modalImage').attr('src', src);
        $('#imageModal').modal('show');
    }

    function lihatPeta(lat, lng) {
        window.open(`https://www.google.com/maps?q=${lat},${lng}`, '_blank');
    }

    // Tooltip initialization
    $(document).ready(function() {
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Auto hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });

    // Handle modal hidden event
    $('#imageModal').on('hidden.bs.modal', function() {
        $('#modalImage').attr('src', '');
    });
</script>
@endpush