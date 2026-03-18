@extends('layouts.app')

@section('title', 'Detail Laporan - SIPEDULI')
@section('page-title', 'Detail Laporan')

@section('content')
<!-- Header dengan Status dan Tombol Kembali -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <a href="{{ route('masyarakat.laporan.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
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
                            <span class="badge bg-{{ $statusClass }} p-3">
                                <i class="fas fa-circle me-2 fa-sm"></i>{{ $statusText }}
                            </span>
                        </div>
                        <h4 class="fw-bold mb-1">{{ $laporan->judul }}</h4>
                        <p class="text-muted mb-0">
                            <i class="fas fa-calendar me-2"></i>
                            {{ $laporan->created_at->translatedFormat('l, d F Y H:i') }} WIT
                        </p>
                    </div>
                    
                    @if($laporan->status == 'pending')
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-danger" onclick="batalkanLaporan({{ $laporan->id }})">
                                <i class="fas fa-times me-2"></i>Batalkan Laporan
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 g-lg-4">
    <!-- Informasi Laporan -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2 text-success"></i>
                    Informasi Laporan
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="fw-bold mb-2">Deskripsi</h6>
                    <p class="text-muted">{{ $laporan->deskripsi }}</p>
                </div>
                
                <div class="row g-4">
                    <!-- Lokasi -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="info-icon bg-light rounded-3 p-3 me-3">
                                <i class="fas fa-map-marker-alt text-danger fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Lokasi</h6>
                                <p class="mb-1">{{ $laporan->lokasi }}</p>
                                <small class="text-muted d-block">
                                    <i class="fas fa-globe-asia me-1"></i>
                                    {{ number_format($laporan->latitude, 6) }}, {{ number_format($laporan->longitude, 6) }}
                                </small>
                                <button class="btn btn-link p-0 mt-1" 
                                        onclick="lihatPeta({{ $laporan->latitude }}, {{ $laporan->longitude }}, '{{ $laporan->judul }}')">
                                    <i class="fas fa-external-link-alt me-1"></i>Lihat di Peta
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- ID Laporan -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="info-icon bg-light rounded-3 p-3 me-3">
                                <i class="fas fa-tag text-success fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">ID Laporan</h6>
                                <p class="mb-1">#LP-{{ str_pad($laporan->id, 5, '0', STR_PAD_LEFT) }}</p>
                                <button class="btn btn-link p-0" onclick="copyToClipboard('LP-{{ str_pad($laporan->id, 5, '0', STR_PAD_LEFT) }}')">
                                    <i class="fas fa-copy me-1"></i>Salin ID
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Informasi Pelapor (User Sendiri) -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2 text-success"></i>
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
                            <span>{{ $laporan->user->email }}</span>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-phone text-success fa-fw"></i>
                        <div>
                            <small class="text-muted d-block">No. HP</small>
                            <span>{{ $laporan->user->no_hp ?? '-' }}</span>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3">
                        <i class="fas fa-map-marker-alt text-success fa-fw"></i>
                        <div>
                            <small class="text-muted d-block">Alamat</small>
                            <span>{{ $laporan->user->alamat ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Timeline Status -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2 text-success"></i>
                    Timeline Laporan
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <!-- Status Dibuat -->
                    <div class="timeline-item">
                        <div class="timeline-badge bg-success">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Laporan Dibuat</h6>
                            <p class="text-muted mb-1">{{ $laporan->created_at->translatedFormat('l, d F Y H:i') }} WIT</p>
                            <small>Laporan berhasil dibuat dan menunggu verifikasi admin</small>
                        </div>
                    </div>
                    
                    <!-- Status Diverifikasi -->
                    @if($laporan->status != 'pending' && $laporan->status != 'ditolak')
                    <div class="timeline-item">
                        <div class="timeline-badge bg-info">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Laporan Diverifikasi</h6>
                            <p class="text-muted mb-1">{{ $laporan->updated_at->translatedFormat('l, d F Y H:i') ?? '-' }} WIT</p>
                            <small>Laporan telah diverifikasi oleh admin dan siap diproses</small>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Status Diproses -->
                    @if(in_array($laporan->status, ['diproses', 'selesai']))
                    <div class="timeline-item">
                        <div class="timeline-badge bg-primary">
                            <i class="fas fa-spinner"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Laporan Diproses</h6>
                            <p class="text-muted mb-1">{{ $laporan->updated_at->translatedFormat('l, d F Y H:i') ?? '-' }} WIT</p>
                            <small>Laporan sedang dalam proses penanganan oleh petugas</small>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Status Selesai -->
                    @if($laporan->status == 'selesai')
                    <div class="timeline-item">
                        <div class="timeline-badge bg-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Laporan Selesai</h6>
                            <p class="text-muted mb-1">{{ $laporan->updated_at->translatedFormat('l, d F Y H:i') ?? '-' }} WIT</p>
                            <small>Laporan telah selesai ditangani. Terima kasih atas partisipasinya!</small>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Status Ditolak -->
                    @if($laporan->status == 'ditolak')
                    <div class="timeline-item">
                        <div class="timeline-badge bg-danger">
                            <i class="fas fa-times"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Laporan Ditolak</h6>
                            <p class="text-muted mb-1">{{ $laporan->updated_at->translatedFormat('l, d F Y H:i') ?? '-' }} WIT</p>
                            @if($laporan->catatan_penolakan)
                                <div class="alert alert-danger mt-2">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    {{ $laporan->catatan_penolakan }}
                                </div>
                            @endif
                            <small>Laporan ditolak oleh admin. Silakan buat laporan baru dengan data yang lebih lengkap.</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Foto Bukti -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-camera me-2 text-success"></i>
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
                                 style="max-height: 350px; object-fit: cover; cursor: pointer;"
                                 onclick="showImage('{{ asset('storage/'.$laporan->foto) }}')">
                        </div>
                        
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <button class="btn btn-info" onclick="showImage('{{ asset('storage/'.$laporan->foto) }}')">
                                <i class="fas fa-search-plus me-2"></i>
                                Perbesar
                            </button>
                            <a href="{{ asset('storage/'.$laporan->foto) }}" download 
                               class="btn btn-success">
                                <i class="fas fa-download me-2"></i>
                                Download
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
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-map-marked-alt me-2 text-success"></i>
                    Lokasi di Peta
                </h5>
            </div>
            <div class="card-body p-0">
                <div id="detailMap" style="height: 350px; width: 100%;"></div>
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
    
    <!-- Informasi Penanganan (Jika Ada) -->
    @if(isset($laporan->penanganan) && $laporan->penanganan)
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-clipboard-list me-2 text-success"></i>
                    Informasi Penanganan
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-3">Petugas Penanganan</h6>
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-info rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <i class="fas fa-hard-hat text-white fa-2x"></i>
                            </div>
                            <div>
                                <p class="fw-bold mb-1">{{ $laporan->penanganan->petugas->name ?? 'Petugas' }}</p>
                                <small class="text-muted">Petugas Kebersihan</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-3">Detail Penanganan</h6>
                        <p class="text-muted mb-2">{{ $laporan->penanganan->deskripsi_penanganan }}</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            Ditangani pada: {{ $laporan->penanganan->tanggal_penanganan->format('d/m/Y H:i') }} WIT
                        </small>
                    </div>
                    
                    @if($laporan->penanganan->foto_bukti)
                    <div class="col-12">
                        <h6 class="fw-bold mb-3">Foto Bukti Penanganan</h6>
                        <img src="{{ asset('storage/'.$laporan->penanganan->foto_bukti) }}" 
                             alt="Foto Penanganan" 
                             class="img-fluid rounded" 
                             style="max-height: 200px; cursor: pointer;"
                             onclick="showImage('{{ asset('storage/'.$laporan->penanganan->foto_bukti) }}')">
                    </div>
                    @endif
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
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-camera me-2"></i>
                    Foto Bukti Laporan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" alt="Foto Bukti" class="img-fluid w-100">
            </div>
            <div class="modal-footer">
                <a href="#" id="downloadImage" class="btn btn-success" download>
                    <i class="fas fa-download me-2"></i>Download
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Peta -->
<div class="modal fade" id="mapModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="mapModalTitle">Lokasi Laporan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div id="modalMap" style="height: 400px;"></div>
            </div>
            <div class="modal-footer">
                <a href="#" id="googleMapsLink" target="_blank" class="btn btn-success">
                    <i class="fas fa-external-link-alt me-2"></i>Buka di Google Maps
                </a>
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
    }

    /* Card Styling */
    .card {
        border-radius: 15px;
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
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
        background: var(--gradient-primary);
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

    /* Timeline */
    .timeline {
        position: relative;
        padding: 20px 0;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        top: 0;
        left: 30px;
        height: 100%;
        width: 2px;
        background: linear-gradient(180deg, #28a745, #20c997);
    }
    
    .timeline-item {
        position: relative;
        padding-left: 70px;
        margin-bottom: 30px;
    }
    
    .timeline-badge {
        position: absolute;
        left: 0;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        z-index: 1;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .timeline-content {
        padding: 20px;
        background: #f8f9fa;
        border-radius: 15px;
        border-left: 4px solid #28a745;
        transition: all 0.3s ease;
    }
    
    .timeline-content:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .timeline-content h6 {
        margin-bottom: 5px;
        color: #28a745;
    }

    /* Badge Styling */
    .badge {
        padding: 0.5rem 1rem;
        font-weight: 500;
        border-radius: 25px;
        font-size: 0.9rem;
    }

    .badge i {
        font-size: 0.7rem;
    }

    /* Button Styling */
    .btn {
        border-radius: 10px;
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

    .btn-outline-success {
        border-color: #28a745;
        color: #28a745;
    }

    .btn-outline-success:hover {
        background: #28a745;
        color: white;
    }

    /* Map Container */
    #detailMap {
        border-radius: 0 0 10px 10px;
        z-index: 1;
    }

    /* Modal Styling */
    .modal-content {
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }

    .modal-header {
        border-bottom: none;
        background: var(--gradient-primary);
    }

    .modal-footer {
        border-top: 1px solid #dee2e6;
    }

    .btn-close-white {
        filter: brightness(0) invert(1);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .info-icon {
            width: 50px;
            height: 50px;
        }
        
        .info-icon i {
            font-size: 1.5rem;
        }
        
        .timeline::before {
            left: 25px;
        }
        
        .timeline-item {
            padding-left: 60px;
        }
        
        .timeline-badge {
            width: 40px;
            height: 40px;
        }
        
        .timeline-badge i {
            font-size: 1rem;
        }
        
        .avatar-wrapper {
            width: 80px;
            height: 80px;
        }
        
        .avatar-wrapper i {
            font-size: 3rem;
        }
    }

    /* Animation */
    @keyframes fadeIn {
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
        animation: fadeIn 0.5s ease forwards;
    }
    
    .card:nth-child(1) { animation-delay: 0.1s; }
    .card:nth-child(2) { animation-delay: 0.2s; }
    .card:nth-child(3) { animation-delay: 0.3s; }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Global variables
    var mapModal;
    var currentLat, currentLng, currentJudul;

    $(document).ready(function() {
        // Initialize detail map
        initDetailMap();
        
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
    });

    // Initialize detail map
    function initDetailMap() {
        var lat = {{ $laporan->latitude ?? -3.6554 }};
        var lng = {{ $laporan->longitude ?? 128.1908 }};
        
        var map = L.map('detailMap', {
            center: [lat, lng],
            zoom: 15,
            zoomControl: true,
            scrollWheelZoom: true
        });
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Custom marker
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
            <div class="text-center">
                <strong>{{ $laporan->judul }}</strong><br>
                <small>{{ $laporan->lokasi }}</small>
            </div>
        `).openPopup();
        
        // Circle area
        L.circle([lat, lng], {
            color: '#28a745',
            fillColor: '#28a745',
            fillOpacity: 0.1,
            radius: 100
        }).addTo(map);
        
        // Handle window resize
        $(window).on('resize', function() {
            setTimeout(function() {
                map.invalidateSize();
            }, 100);
        });
    }

    // Show image modal
    function showImage(src) {
        $('#modalImage').attr('src', src);
        $('#downloadImage').attr('href', src);
        $('#imageModal').modal('show');
    }

    // Show map modal
    function lihatPeta(lat, lng, judul) {
        currentLat = lat;
        currentLng = lng;
        currentJudul = judul;
        
        $('#mapModalTitle').text('Lokasi: ' + judul);
        $('#googleMapsLink').attr('href', `https://www.google.com/maps?q=${lat},${lng}`);
        $('#mapModal').modal('show');
        
        setTimeout(function() {
            if (mapModal) {
                mapModal.remove();
            }
            
            mapModal = L.map('modalMap').setView([lat, lng], 15);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(mapModal);
            
            L.marker([lat, lng]).addTo(mapModal)
                .bindPopup(`<strong>${judul}</strong>`)
                .openPopup();
        }, 500);
    }

    // Copy to clipboard
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'ID Laporan berhasil disalin',
                timer: 1500,
                showConfirmButton: false
            });
        }, function() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Gagal menyalin ID laporan'
            });
        });
    }

    // Batalkan laporan
    function batalkanLaporan(id) {
        Swal.fire({
            title: 'Batalkan Laporan?',
            text: 'Apakah Anda yakin ingin membatalkan laporan ini? Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Batalkan!',
            cancelButtonText: 'Tidak'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect ke route hapus laporan
                window.location.href = `/masyarakat/laporan/${id}/cancel`;
            }
        });
    }

    // Reset map modal when hidden
    $('#mapModal').on('hidden.bs.modal', function() {
        if (mapModal) {
            mapModal.remove();
        }
    });
</script>
@endpush