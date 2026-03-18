@extends('layouts.app')

@section('title', 'Laporan Saya - SIPEDULI')
@section('page-title', 'Riwayat Laporan Saya')

@section('content')
<!-- Header dengan Statistik Cepat - Mobile Friendly -->
<div class="row g-2 g-md-3 g-lg-4 mb-3 mb-md-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-gradient-primary text-white">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center text-center text-sm-start">
                    <div class="mb-2 mb-sm-0">
                        <h4 class="fw-bold mb-1 fs-5 fs-md-4">
                            <i class="fas fa-history me-2"></i>Riwayat Laporan
                        </h4>
                        <p class="mb-0 opacity-75 small">
                            Pantau status dan perkembangan laporan Anda
                        </p>
                    </div>
                    <a href="{{ route('masyarakat.laporan.create') }}" class="btn btn-light btn-sm btn-md-lg">
                        <i class="fas fa-plus-circle me-2"></i>
                        <span class="d-none d-sm-inline">Buat Laporan Baru</span>
                        <span class="d-sm-none">Buat Baru</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter dan Pencarian - Mobile Optimized -->
<div class="row mb-3 mb-md-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3 p-md-4">
                <form action="{{ route('masyarakat.laporan.index') }}" method="GET" id="filterForm">
                    <div class="row g-2 g-md-3">
                        <!-- Search - Full width on mobile -->
                        <div class="col-12 col-md-4">
                            <div class="input-group input-group-sm input-group-md">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-success"></i>
                                </span>
                                <input type="text" 
                                       class="form-control border-start-0 ps-0" 
                                       name="search" 
                                       placeholder="Cari judul atau lokasi..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="col-6 col-md-3">
                            <select name="status" class="form-select form-select-sm form-select-md">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="diverifikasi" {{ request('status') == 'diverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        
                        <!-- Sort Filter -->
                        <div class="col-6 col-md-3">
                            <select name="sort" class="form-select form-select-sm form-select-md">
                                <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                                <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                                <option value="status" {{ request('sort') == 'status' ? 'selected' : '' }}>Status</option>
                            </select>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="col-12 col-md-2">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success btn-sm flex-grow-1">
                                    <i class="fas fa-filter me-1 me-md-2"></i>
                                    <span class="d-none d-sm-inline">Filter</span>
                                </button>
                                <a href="{{ route('masyarakat.laporan.index') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-undo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Laporan -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-3 pt-md-4 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fs-6 fs-md-5">
                    <i class="fas fa-list me-2 text-success"></i>
                    <span class="d-none d-sm-inline">Daftar Laporan</span>
                    <span class="d-sm-none">Laporan</span>
                    <span class="badge bg-success ms-2">{{ $laporans->total() }}</span>
                </h5>
            </div>
            <div class="card-body p-0 p-md-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($laporans->count() > 0)
                    <!-- Mobile View (Card Layout) - Optimized for touch -->
                    <div class="d-block d-md-none">
                        @foreach($laporans as $laporan)
                            <div class="border-bottom p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="fw-bold mb-0 small flex-grow-1">{{ Str::limit($laporan->judul, 50) }}</h6>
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
                                    <span class="badge bg-{{ $statusClass }} ms-2">{{ $statusText }}</span>
                                </div>
                                
                                <p class="small text-muted mb-2">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                    {{ Str::limit($laporan->lokasi, 40) }}
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $laporan->created_at->format('d/m/Y') }}
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $laporan->created_at->format('H:i') }}
                                        </small>
                                    </div>
                                    <div class="d-flex gap-2">
                                        @if($laporan->foto)
                                            <button class="btn btn-sm btn-outline-success" 
                                                    onclick="showImage('{{ asset('storage/'.$laporan->foto) }}')">
                                                <i class="fas fa-camera"></i>
                                            </button>
                                        @endif
                                        <a href="{{ route('masyarakat.laporan.show', $laporan->id) }}" 
                                           class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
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
                                    <th>Foto</th>
                                    <th>Judul Laporan</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporans as $index => $laporan)
                                <tr>
                                    <td>{{ $laporans->firstItem() + $index }}</td>
                                    <td>
                                        @if($laporan->foto)
                                            <img src="{{ asset('storage/'.$laporan->foto) }}" 
                                                 alt="Foto" 
                                                 class="rounded" 
                                                 style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;"
                                                 onclick="showImage('{{ asset('storage/'.$laporan->foto) }}')">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 50px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $laporan->judul }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($laporan->deskripsi, 50) }}</small>
                                    </td>
                                    <td>
                                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                        <span class="text-truncate d-inline-block" style="max-width: 150px;">
                                            {{ $laporan->lokasi }}
                                        </span>
                                        <button class="btn btn-sm btn-link p-0 ms-1" 
                                                onclick="lihatPeta({{ $laporan->latitude }}, {{ $laporan->longitude }}, '{{ $laporan->judul }}')">
                                            <i class="fas fa-external-link-alt text-info"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar text-info me-1"></i>
                                        {{ $laporan->created_at->format('d/m/Y') }}
                                        <br>
                                        <small class="text-muted">{{ $laporan->created_at->format('H:i') }}</small>
                                    </td>
                                    <td>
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
                                        <span class="badge bg-{{ $statusClass }} p-2">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('masyarakat.laporan.show', $laporan->id) }}" 
                                               class="btn btn-sm btn-outline-info" 
                                               data-bs-toggle="tooltip" 
                                               title="Detail Laporan">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($laporan->status == 'pending')
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="batalkanLaporan({{ $laporan->id }})"
                                                        data-bs-toggle="tooltip" 
                                                        title="Batalkan Laporan">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif
                                            @if($laporan->foto)
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-success"
                                                        onclick="showImage('{{ asset('storage/'.$laporan->foto) }}')"
                                                        data-bs-toggle="tooltip" 
                                                        title="Lihat Foto">
                                                    <i class="fas fa-camera"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination - Mobile Optimized -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 mt-md-4 px-3 px-md-0 pb-3 pb-md-0">
                        <div class="text-muted small mb-2 mb-md-0">
                            Menampilkan {{ $laporans->firstItem() ?? 0 }} - {{ $laporans->lastItem() ?? 0 }} 
                            dari {{ $laporans->total() }} laporan
                        </div>
                        <div class="pagination-wrapper pagination-sm">
                            {{ $laporans->appends(request()->query())->links() }}
                        </div>
                    </div>
                @else
                    <!-- Empty State - Mobile Optimized -->
                    <div class="text-center py-4 py-md-5 px-3">
                        <div class="mb-3 mb-md-4">
                            <i class="fas fa-file-alt fa-3x fa-md-5 text-muted"></i>
                        </div>
                        <h5 class="text-muted mb-2 fs-6 fs-md-5">Belum Ada Laporan</h5>
                        <p class="text-muted small mb-3 mb-md-4">
                            Anda belum membuat laporan apapun. Yuk, laporkan sampah ilegal!
                        </p>
                        <a href="{{ route('masyarakat.laporan.create') }}" class="btn btn-success btn-sm btn-md-lg">
                            <i class="fas fa-plus-circle me-2"></i>
                            Buat Laporan Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Foto - Mobile Optimized -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen-md-down">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2 py-md-3">
                <h5 class="modal-title small fs-6">
                    <i class="fas fa-camera me-2"></i>
                    Foto Bukti Laporan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" alt="Foto Bukti" class="img-fluid w-100">
            </div>
            <div class="modal-footer py-2">
                <a href="#" id="downloadImage" class="btn btn-success btn-sm" download>
                    <i class="fas fa-download me-2"></i>Download
                </a>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Peta - Mobile Optimized -->
<div class="modal fade" id="mapModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen-md-down">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2 py-md-3">
                <h5 class="modal-title small fs-6" id="mapModalTitle">Lokasi Laporan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div id="modalMap" style="height: 300px; width: 100%;"></div>
            </div>
            <div class="modal-footer py-2">
                <a href="#" id="googleMapsLink" target="_blank" class="btn btn-success btn-sm">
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

    /* Gradient Backgrounds */
    .bg-gradient-primary {
        background: var(--gradient-primary);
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

    /* Table Styling */
    .table th {
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
    }

    .table td {
        vertical-align: middle;
        font-size: 0.9rem;
    }

    .table tbody tr:hover {
        background-color: rgba(40, 167, 69, 0.05);
    }

    /* Badge Styling */
    .badge {
        padding: 0.35rem 0.75rem;
        font-weight: 500;
        border-radius: 6px;
        font-size: 0.75rem;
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

    /* Form Styling */
    .form-control, .form-select {
        border-radius: 8px;
        padding: 0.5rem 0.75rem;
        border: 1px solid #dee2e6;
        font-size: 0.9rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    .input-group-text {
        border-radius: 8px 0 0 8px;
        font-size: 0.9rem;
    }

    /* Pagination Styling */
    .pagination {
        gap: 3px;
        flex-wrap: wrap;
    }

    .page-link {
        border-radius: 6px !important;
        color: #28a745;
        border: none;
        padding: 0.4rem 0.8rem;
        font-weight: 500;
        font-size: 0.85rem;
    }

    .page-item.active .page-link {
        background: var(--gradient-primary);
        color: white;
    }

    /* Modal Styling */
    .modal-content {
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }

    .modal-header {
        border-bottom: none;
    }

    .modal-footer {
        border-top: 1px solid #dee2e6;
    }

    .btn-close-white {
        filter: brightness(0) invert(1);
    }

    /* Mobile Card Styling */
    @media (max-width: 767px) {
        .border-bottom {
            transition: background-color 0.2s ease;
        }
        
        .border-bottom:active {
            background-color: rgba(40, 167, 69, 0.05);
        }
        
        .btn-group {
            display: flex;
            gap: 5px;
        }
        
        .btn-group .btn {
            flex: 1;
            padding: 0.4rem;
        }
    }

    /* Responsive Typography */
    .fs-md-4 { font-size: 1.25rem; }
    .fs-md-5 { font-size: 1rem; }
    .fa-md-5 { font-size: 3rem; }

    @media (min-width: 768px) {
        .fs-md-4 { font-size: 1.5rem; }
        .fs-md-5 { font-size: 1.25rem; }
        .fa-md-5 { font-size: 4rem; }
        
        .badge {
            font-size: 0.85rem;
            padding: 0.5rem 1rem;
        }
        
        .btn-sm {
            padding: 0.4rem 0.75rem;
        }
        
        .btn-md-lg {
            padding: 0.6rem 1.2rem;
            font-size: 1rem;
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
    @keyframes fadeIn {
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
        animation: fadeIn 0.4s ease forwards;
    }

    /* Touch-friendly */
    .btn, .page-link, .dropdown-item {
        min-height: 38px;
        min-width: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    @media (max-width: 768px) {
        .btn, .page-link, .dropdown-item {
            min-height: 44px;
            min-width: 44px;
        }
        
        .form-control, .form-select {
            min-height: 44px;
        }
    }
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
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Auto hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
        
        // Handle touch events for mobile
        if ('ontouchstart' in window) {
            $('body').addClass('touch-device');
        }
    });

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
        
        // Small delay for modal animation
        setTimeout(function() {
            if (mapModal) {
                mapModal.remove();
            }
            
            mapModal = L.map('modalMap', {
                center: [lat, lng],
                zoom: 15,
                zoomControl: true,
                scrollWheelZoom: false,
                tap: true // Better touch support
            });
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(mapModal);
            
            L.marker([lat, lng]).addTo(mapModal)
                .bindPopup(`<strong>${judul}</strong>`)
                .openPopup();
        }, 300);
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
            cancelButtonText: 'Tidak',
            buttonsStyling: true,
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `/masyarakat/laporan/${id}/cancel`;
            }
        });
    }

    // Reset map modal when hidden
    $('#mapModal').on('hidden.bs.modal', function() {
        if (mapModal) {
            mapModal.remove();
            mapModal = null;
        }
    });

    // Handle orientation change
    $(window).on('orientationchange', function() {
        if (mapModal) {
            setTimeout(function() {
                mapModal.invalidateSize();
            }, 200);
        }
    });
</script>
@endpush