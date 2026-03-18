@extends('layouts.app')

@section('title', 'Detail Penanganan - SIPEDULI')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="fas fa-clipboard-list me-2 text-info"></i>
            Detail Penanganan
        </h4>
        <div>
            @if($penanganan->status == 'diproses')
                <button class="btn btn-success me-2" onclick="selesaikan({{ $penanganan->id }})">
                    <i class="fas fa-check me-1"></i>Selesaikan
                </button>
            @endif
            <a href="{{ route('petugas.penanganan.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Informasi Penanganan -->
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Penanganan
                    </h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td width="150"><strong>ID Penanganan</strong></td>
                            <td>: #PN-{{ str_pad($penanganan->id, 5, '0', STR_PAD_LEFT) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>: 
                                @if($penanganan->status == 'diproses')
                                    <span class="badge bg-primary">Sedang Diproses</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Diterima</strong></td>
                            <td>: {{ $penanganan->created_at->translatedFormat('l, d F Y H:i') }}</td>
                        </tr>
                        @if($penanganan->status == 'selesai')
                        <tr>
                            <td><strong>Tanggal Selesai</strong></td>
                            <td>: {{ $penanganan->updated_at->translatedFormat('l, d F Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Durasi</strong></td>
                            <td>: {{ $penanganan->created_at->diffForHumans($penanganan->updated_at, ['parts' => 2, 'short' => false]) }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td><strong>Deskripsi</strong></td>
                            <td>: {{ $penanganan->deskripsi_penanganan ?? '-' }}</td>
                        </tr>
                    </table>

                    @if($penanganan->foto_bukti)
                    <hr>
                    <h6>Foto Bukti Penanganan:</h6>
                    <img src="{{ asset('storage/'.$penanganan->foto_bukti) }}" 
                         alt="Foto Bukti" class="img-fluid rounded" 
                         style="max-height: 200px; cursor: pointer;"
                         onclick="showImage('{{ asset('storage/'.$penanganan->foto_bukti) }}')">
                    @endif
                </div>
            </div>
        </div>

        <!-- Informasi Laporan -->
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-warning text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>Informasi Laporan
                    </h6>
                </div>
                <div class="card-body">
                    <h5>{{ $penanganan->laporan->judul }}</h5>
                    <p>{{ Str::limit($penanganan->laporan->deskripsi, 200) }}</p>
                    
                    <hr>
                    
                    <table class="table table-sm">
                        <tr>
                            <td><i class="fas fa-map-marker-alt text-danger me-2"></i>Lokasi</td>
                            <td>: {{ $penanganan->laporan->lokasi }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-globe-asia text-info me-2"></i>Koordinat</td>
                            <td>: {{ number_format($penanganan->laporan->latitude, 6) }}, {{ number_format($penanganan->laporan->longitude, 6) }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-user text-success me-2"></i>Pelapor</td>
                            <td>: {{ $penanganan->laporan->user->name }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-phone text-success me-2"></i>Kontak</td>
                            <td>: 
                                @if($penanganan->laporan->user->no_hp)
                                    <a href="https://wa.me/{{ $penanganan->laporan->user->no_hp }}" target="_blank">
                                        {{ $penanganan->laporan->user->no_hp }}
                                        <i class="fab fa-whatsapp text-success ms-1"></i>
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-calendar text-warning me-2"></i>Tanggal Laporan</td>
                            <td>: {{ $penanganan->laporan->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>

                    <div class="mt-3">
                        <a href="{{ route('petugas.laporan.show', $penanganan->laporan->id) }}" 
                           class="btn btn-sm btn-info">
                            <i class="fas fa-eye me-1"></i>Lihat Detail Laporan
                        </a>
                        <button class="btn btn-sm btn-primary" onclick="lihatDiPeta({{ $penanganan->laporan->latitude }}, {{ $penanganan->laporan->longitude }})">
                            <i class="fas fa-map-marked-alt me-1"></i>Lihat Peta
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-history me-2"></i>Riwayat Penanganan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-badge bg-info">
                                <i class="fas fa-clipboard"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Penanganan Dimulai</h6>
                                <p>Petugas: {{ $penanganan->petugas->name }}</p>
                                <small class="text-muted">{{ $penanganan->created_at->translatedFormat('l, d F Y H:i') }}</small>
                            </div>
                        </div>

                        @if($penanganan->status == 'selesai')
                        <div class="timeline-item">
                            <div class="timeline-badge bg-success">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Penanganan Selesai</h6>
                                @if($penanganan->deskripsi_penanganan)
                                    <p>{{ $penanganan->deskripsi_penanganan }}</p>
                                @endif
                                <small class="text-muted">{{ $penanganan->updated_at->translatedFormat('l, d F Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Selesai -->
<div class="modal fade" id="selesaiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Selesaikan Penanganan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('petugas.penanganan.selesai', $penanganan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Penanganan <span class="text-danger">*</span></label>
                        <textarea name="deskripsi_penanganan" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Bukti</label>
                        <input type="file" name="foto_bukti" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Maks: 2MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Selesaikan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Preview Foto -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Foto Bukti</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Foto" class="img-fluid">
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
        border-left: 3px solid #17a2b8;
    }
</style>
@endpush

@push('scripts')
<script>
    function selesaikan(id) {
        $('#selesaiModal').modal('show');
    }

    function showImage(src) {
        $('#modalImage').attr('src', src);
        $('#imageModal').modal('show');
    }

    function lihatDiPeta(lat, lng) {
        window.open(`https://www.google.com/maps?q=${lat},${lng}`, '_blank');
    }
</script>
@endpush