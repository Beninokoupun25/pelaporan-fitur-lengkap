@extends('layouts.app')

@section('title', 'Laporan Masuk - SIPEDULI')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="fas fa-list me-2 text-info"></i>
            Laporan Masuk (Terverifikasi)
        </h4>
        <div>
            <a href="{{ route('petugas.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Laporan</h6>
                            <h3 class="mb-0">{{ $statistik['total'] }}</h3>
                        </div>
                        <i class="fas fa-file-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Hari Ini</h6>
                            <h3 class="mb-0">{{ $statistik['hari_ini'] }}</h3>
                        </div>
                        <i class="fas fa-calendar-day fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Minggu Ini</h6>
                            <h3 class="mb-0">{{ $statistik['minggu_ini'] }}</h3>
                        </div>
                        <i class="fas fa-calendar-week fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Bulan Ini</h6>
                            <h3 class="mb-0">{{ $statistik['bulan_ini'] }}</h3>
                        </div>
                        <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-header bg-info text-white">
            <h6 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filter Laporan
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('petugas.laporan.index') }}" method="GET" id="filterForm">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Pencarian</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Judul/Lokasi/Pelapor..." 
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" name="start_date" class="form-control" 
                               value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="end_date" class="form-control" 
                               value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Lokasi</label>
                        <select name="lokasi" class="form-select">
                            <option value="">Semua Lokasi</option>
                            @foreach($daftarLokasi as $lokasi)
                                <option value="{{ $lokasi }}" {{ request('lokasi') == $lokasi ? 'selected' : '' }}>
                                    {{ $lokasi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-info w-100 me-2">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('petugas.laporan.index') }}" class="btn btn-secondary w-100">
                            <i class="fas fa-undo me-1"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="card shadow mb-4">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">
                <i class="fas fa-table me-2"></i>Daftar Laporan Masuk
            </h6>
            <span class="badge bg-light text-dark">Total: {{ $laporans->total() }} laporan</span>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>
                                <a href="{{ route('petugas.laporan.index', array_merge(request()->query(), ['sort_by' => 'judul', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}" 
                                   class="text-decoration-none text-dark">
                                    Judul
                                    @if(request('sort_by') == 'judul')
                                        <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Pelapor</th>
                            <th>Kontak</th>
                            <th>
                                <a href="{{ route('petugas.laporan.index', array_merge(request()->query(), ['sort_by' => 'lokasi', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}" 
                                   class="text-decoration-none text-dark">
                                    Lokasi
                                    @if(request('sort_by') == 'lokasi')
                                        <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('petugas.laporan.index', array_merge(request()->query(), ['sort_by' => 'created_at', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}" 
                                   class="text-decoration-none text-dark">
                                    Tanggal
                                    @if(request('sort_by') == 'created_at')
                                        <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporans as $index => $laporan)
                        <tr>
                            <td>{{ $laporans->firstItem() + $index }}</td>
                            <td>
                                @if($laporan->foto)
                                    <img src="{{ asset('storage/'.$laporan->foto) }}" 
                                         alt="Foto" class="rounded" 
                                         style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;"
                                         onclick="showImage('{{ asset('storage/'.$laporan->foto) }}')">
                                @else
                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-image text-white"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $laporan->judul }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($laporan->deskripsi, 50) }}</small>
                            </td>
                            <td>{{ $laporan->user->name }}</td>
                            <td>
                                @if($laporan->user->no_hp)
                                    <a href="https://wa.me/{{ $laporan->user->no_hp }}" target="_blank" class="text-success">
                                        <i class="fab fa-whatsapp"></i> {{ $laporan->user->no_hp }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ Str::limit($laporan->lokasi, 20) }}</td>
                            <td>{{ $laporan->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('petugas.penanganan.create', $laporan->id) }}" 
                                       class="btn btn-sm btn-success" title="Proses">
                                        <i class="fas fa-play"></i>
                                    </a>
                                    <a href="{{ route('petugas.laporan.show', $laporan->id) }}" 
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-primary" 
                                            onclick="lihatDiPeta({{ $laporan->latitude }}, {{ $laporan->longitude }}, '{{ $laporan->judul }}')"
                                            title="Lihat di Peta">
                                        <i class="fas fa-map-marked-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <p class="text-muted">Tidak ada laporan masuk</p>
                                <a href="{{ route('petugas.dashboard') }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Menampilkan {{ $laporans->firstItem() ?? 0 }} - {{ $laporans->lastItem() ?? 0 }} 
                    dari {{ $laporans->total() }} laporan
                </div>
                <div>
                    {{ $laporans->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Foto -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Foto Bukti Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Foto Bukti" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<!-- Modal Peta -->
<div class="modal fade" id="mapModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="mapModalTitle">Lokasi Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div id="modalMap" style="height: 400px;"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .opacity-50 {
        opacity: 0.5;
    }
    .card {
        border: none;
        border-radius: 10px;
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1) !important;
    }
    .table td {
        vertical-align: middle;
    }
    .btn-group .btn {
        margin: 0 2px;
    }
    .bg-primary {
        background: linear-gradient(135deg, #007bff, #0056b3) !important;
    }
    .bg-success {
        background: linear-gradient(135deg, #28a745, #1e7e34) !important;
    }
    .bg-info {
        background: linear-gradient(135deg, #17a2b8, #0d8ca0) !important;
    }
    .bg-warning {
        background: linear-gradient(135deg, #ffc107, #d39e00) !important;
    }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let mapModal;

    function showImage(src) {
        $('#modalImage').attr('src', src);
        $('#imageModal').modal('show');
    }

    function lihatDiPeta(lat, lng, judul) {
        $('#mapModalTitle').text('Lokasi: ' + judul);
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
                .bindPopup(judul)
                .openPopup();
        }, 500);
    }

    $(document).ready(function() {
        // Auto hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>
@endpush