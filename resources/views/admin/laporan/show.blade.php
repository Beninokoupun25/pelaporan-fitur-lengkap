@extends('layouts.app')

@section('title', 'Detail Laporan - SIPEDULI')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="fas fa-file-alt me-2 text-success"></i>
            Detail Laporan
        </h4>
        <div>
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i>Cetak
            </button>
        </div>
    </div>

    <div class="row">
        <!-- Informasi Utama -->
        <div class="col-md-8 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Laporan
                    </h6>
                    <span class="badge bg-light text-dark">
                        ID: #{{ $laporan->id }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <h5>{{ $laporan->judul }}</h5>
                            <p class="text-muted">{{ $laporan->deskripsi }}</p>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Status Laporan:</label>
                            <div class="mt-1">
                                @if($laporan->status == 'pending')
                                    <span class="badge bg-warning p-2">Pending (Menunggu Verifikasi)</span>
                                @elseif($laporan->status == 'diverifikasi')
                                    <span class="badge bg-info p-2">Terverifikasi</span>
                                @elseif($laporan->status == 'diproses')
                                    <span class="badge bg-primary p-2">Diproses</span>
                                @elseif($laporan->status == 'selesai')
                                    <span class="badge bg-success p-2">Selesai</span>
                                @elseif($laporan->status == 'ditolak')
                                    <span class="badge bg-danger p-2">Ditolak</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Tanggal Laporan:</label>
                            <div class="mt-1">
                                <i class="fas fa-calendar me-1 text-success"></i>
                                {{ $laporan->created_at->translatedFormat('l, d F Y H:i') }}
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Lokasi:</label>
                            <div class="mt-1">
                                <i class="fas fa-map-marker-alt me-1 text-danger"></i>
                                {{ $laporan->lokasi }}
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Koordinat:</label>
                            <div class="mt-1">
                                <span class="badge bg-secondary">
                                    <i class="fas fa-globe-asia me-1"></i>
                                    {{ $laporan->latitude }}, {{ $laporan->longitude }}
                                </span>
                            </div>
                        </div>
                        
                        @if($laporan->catatan_penolakan)
                        <div class="col-md-12 mb-3">
                            <label class="fw-bold text-danger">Catatan Penolakan:</label>
                            <div class="alert alert-danger mt-1">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                {{ $laporan->catatan_penolakan }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Pelapor -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-user me-2"></i>Informasi Pelapor
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-secondary rounded-circle d-inline-flex p-3 mb-2">
                            <i class="fas fa-user-circle fa-3x text-white"></i>
                        </div>
                        <h5>{{ $laporan->user->name }}</h5>
                    </div>
                    
                    <table class="table table-sm">
                        <tr>
                            <td><i class="fas fa-envelope me-2 text-success"></i>Email</td>
                            <td>: {{ $laporan->user->email }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-phone me-2 text-success"></i>No. HP</td>
                            <td>: {{ $laporan->user->no_hp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-map-marker-alt me-2 text-success"></i>Alamat</td>
                            <td>: {{ $laporan->user->alamat ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Foto dan Peta -->
    <div class="row mb-4">
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-warning text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-camera me-2"></i>Foto Bukti
                    </h6>
                </div>
                <div class="card-body text-center">
                    @if($laporan->foto)
                        <img src="{{ asset('storage/'.$laporan->foto) }}" 
                             alt="Foto Bukti" class="img-fluid rounded" style="max-height: 400px;">
                        <div class="mt-3">
                            <a href="{{ asset('storage/'.$laporan->foto) }}" target="_blank" 
                               class="btn btn-sm btn-success">
                                <i class="fas fa-download me-1"></i>Download
                            </a>
                        </div>
                    @else
                        <div class="py-5">
                            <i class="fas fa-image fa-4x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada foto bukti</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-danger text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-map-marked-alt me-2"></i>Lokasi di Peta
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div id="map" style="height: 400px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline Penanganan -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-history me-2"></i>Timeline Penanganan
                    </h6>
                </div>
                <div class="card-body">
                    @if($penanganan->count() > 0)
                        <div class="timeline">
                            @foreach($penanganan as $index => $p)
                                <div class="timeline-item">
                                    <div class="timeline-badge {{ $p->status == 'selesai' ? 'bg-success' : 'bg-info' }}">
                                        <i class="fas fa-{{ $p->status == 'selesai' ? 'check' : 'spinner' }}"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>
                                            {{ $p->status == 'selesai' ? 'Laporan Selesai' : 'Penanganan Dimulai' }}
                                            <small class="text-muted float-end">
                                                {{ $p->created_at->diffForHumans() }}
                                            </small>
                                        </h6>
                                        <p class="mb-1">
                                            <strong>Petugas:</strong> {{ $p->petugas->name }}
                                        </p>
                                        @if($p->deskripsi_penanganan)
                                            <p class="mb-0">
                                                <strong>Keterangan:</strong> {{ $p->deskripsi_penanganan }}
                                            </p>
                                        @endif
                                        @if($p->foto_bukti)
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/'.$p->foto_bukti) }}" 
                                                     alt="Bukti Penanganan" 
                                                     style="width: 100px; height: 100px; object-fit: cover;"
                                                     class="rounded me-2">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada riwayat penanganan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Aksi Admin -->
    @if($laporan->status == 'pending' || $laporan->status == 'diverifikasi')
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-tools me-2"></i>Aksi Admin
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($laporan->status == 'pending')
                        <div class="col-md-6">
                            <div class="card border-success mb-3">
                                <div class="card-header bg-success text-white">Verifikasi Laporan</div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-success" onclick="verifikasiLaporan('diverifikasi')">
                                            <i class="fas fa-check me-2"></i>Terima Laporan
                                        </button>
                                        <button class="btn btn-danger" onclick="verifikasiLaporan('ditolak')">
                                            <i class="fas fa-times me-2"></i>Tolak Laporan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($laporan->status == 'diverifikasi')
                        <div class="col-md-6">
                            <div class="card border-info mb-3">
                                <div class="card-header bg-info text-white">Assign Petugas</div>
                                <div class="card-body">
                                    <form action="{{ route('admin.laporan.assign', $laporan->id) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <select name="petugas_id" class="form-select" required>
                                                <option value="">Pilih Petugas</option>
                                                @foreach(\App\Models\User::where('role', 'petugas')->get() as $petugas)
                                                    <option value="{{ $petugas->id }}">
                                                        {{ $petugas->name }} ({{ $petugas->email }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-info w-100">
                                            <i class="fas fa-user-check me-2"></i>Assign Petugas
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="col-md-6">
                            <div class="card border-danger mb-3">
                                <div class="card-header bg-danger text-white">Hapus Laporan</div>
                                <div class="card-body">
                                    <button class="btn btn-danger w-100" onclick="hapusLaporan({{ $laporan->id }})">
                                        <i class="fas fa-trash me-2"></i>Hapus Laporan
                                    </button>
                                    <small class="text-muted d-block mt-2">
                                        <i class="fas fa-info-circle"></i>
                                        Tindakan ini tidak dapat dibatalkan
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Laporan Serupa -->
    @if($laporanSerupa->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-clone me-2"></i>Laporan Serupa di Lokasi Sekitar
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Pelapor</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporanSerupa as $index => $ls)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $ls->judul }}</td>
                                    <td>{{ $ls->user->name }}</td>
                                    <td>{{ $ls->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        @if($ls->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($ls->status == 'diverifikasi')
                                            <span class="badge bg-info">Terverifikasi</span>
                                        @elseif($ls->status == 'diproses')
                                            <span class="badge bg-primary">Diproses</span>
                                        @elseif($ls->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.laporan.show', $ls->id) }}" 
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
    </div>
    @endif
</div>

<!-- Modal Verifikasi -->
<div class="modal fade" id="verifikasiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title text-white">Verifikasi Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.laporan.verifikasi', $laporan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="status" id="verifikasiStatus">
                    
                    <div id="alasanPenolakan" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea name="catatan_penolakan" class="form-control" rows="3" 
                                      placeholder="Masukkan alasan mengapa laporan ditolak" required></textarea>
                        </div>
                    </div>
                    
                    <div id="konfirmasiVerifikasi">
                        <p>Apakah Anda yakin ingin <span id="aksiText"></span> laporan ini?</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" id="submitVerifikasi">Ya, Verifikasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="hapusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus laporan ini?</p>
                <p class="text-danger"><small>Tindakan ini tidak dapat dibatalkan!</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('admin.laporan.destroy', $laporan->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .timeline {
        position: relative;
        padding: 20px 0;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        top: 0;
        left: 20px;
        height: 100%;
        width: 2px;
        background: #e9ecef;
    }
    
    .timeline-item {
        position: relative;
        padding-left: 50px;
        margin-bottom: 30px;
    }
    
    .timeline-badge {
        position: absolute;
        left: 0;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        z-index: 1;
    }
    
    .timeline-content {
        padding: 15px;
        background: #f8f9fa;
        border-radius: 5px;
        border-left: 3px solid #28a745;
    }
    
    .bg-success {
        background: linear-gradient(135deg, #28a745, #20c997) !important;
    }
    .bg-info {
        background: linear-gradient(135deg, #17a2b8, #0dcaf0) !important;
    }
    .bg-warning {
        background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
    }
    .bg-danger {
        background: linear-gradient(135deg, #dc3545, #c82333) !important;
    }
    .bg-primary {
        background: linear-gradient(135deg, #007bff, #0056b3) !important;
    }
    
    #map {
        z-index: 1;
    }
    
    @media print {
        .btn, .modal, footer, nav {
            display: none !important;
        }
        .card {
            border: 1px solid #000 !important;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    $(document).ready(function() {
        // Inisialisasi peta
        var lat = {{ $laporan->latitude ?? -3.6554 }};
        var lng = {{ $laporan->longitude ?? 128.1908 }};
        
        var map = L.map('map').setView([lat, lng], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        // Marker
        var marker = L.marker([lat, lng]).addTo(map);
        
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
            <b>${@json($laporan->judul)}</b><br>
            ${@json($laporan->deskripsi)}<br>
            <small>Lokasi: ${@json($laporan->lokasi)}</small><br>
            <span class="badge bg-${statusClass[@json($laporan->status)]}">${statusText[@json($laporan->status)]}</span>
        `).openPopup();
    });
    
    function verifikasiLaporan(status) {
        $('#verifikasiStatus').val(status);
        
        if (status == 'ditolak') {
            $('#alasanPenolakan').show();
            $('#aksiText').text('menolak');
            $('#submitVerifikasi').text('Ya, Tolak').removeClass('btn-success').addClass('btn-danger');
            $('#alasanPenolakan textarea').prop('required', true);
        } else {
            $('#alasanPenolakan').hide();
            $('#aksiText').text('memverifikasi');
            $('#submitVerifikasi').text('Ya, Verifikasi').removeClass('btn-danger').addClass('btn-success');
            $('#alasanPenolakan textarea').prop('required', false);
        }
        
        $('#verifikasiModal').modal('show');
    }
    
    function hapusLaporan(id) {
        $('#hapusModal').modal('show');
    }
</script>
@endpush