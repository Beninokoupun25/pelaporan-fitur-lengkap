@extends('layouts.app')

@section('title', 'Penanganan Saya - SIPEDULI')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="fas fa-tasks me-2 text-info"></i>
            Penanganan Saya
        </h4>
        <div>
            <a href="{{ route('petugas.laporan.index') }}" class="btn btn-info me-2">
                <i class="fas fa-list me-1"></i>Laporan Masuk
            </a>
            <a href="{{ route('petugas.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Penanganan</h6>
                            <h3 class="mb-0">{{ $penanganans->total() }}</h3>
                        </div>
                        <i class="fas fa-tasks fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Sedang Diproses</h6>
                            <h3 class="mb-0">{{ $penanganans->where('status', 'diproses')->count() }}</h3>
                        </div>
                        <i class="fas fa-spinner fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Selesai</h6>
                            <h3 class="mb-0">{{ $penanganans->where('status', 'selesai')->count() }}</h3>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('petugas.penanganan.index') }}" method="GET">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pencarian</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari judul laporan..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-info me-2">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('petugas.penanganan.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo me-1"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Penanganan -->
    <div class="card shadow">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">
                <i class="fas fa-list me-2"></i>Daftar Penanganan
            </h6>
            <span class="badge bg-light text-dark">Total: {{ $penanganans->total() }}</span>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Laporan</th>
                            <th>Lokasi</th>
                            <th>Tanggal Diterima</th>
                            <th>Status</th>
                            <th>Tanggal Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penanganans as $index => $penanganan)
                        <tr>
                            <td>{{ $penanganans->firstItem() + $index }}</td>
                            <td>
                                <strong>{{ $penanganan->laporan->judul }}</strong>
                                <br>
                                <small class="text-muted">Pelapor: {{ $penanganan->laporan->user->name }}</small>
                            </td>
                            <td>{{ Str::limit($penanganan->laporan->lokasi, 30) }}</td>
                            <td>{{ $penanganan->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($penanganan->status == 'diproses')
                                    <span class="badge bg-primary">Diproses</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                            <td>
                                @if($penanganan->status == 'selesai')
                                    {{ $penanganan->updated_at->format('d/m/Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('petugas.penanganan.show', $penanganan->id) }}" 
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($penanganan->status == 'diproses')
                                        <a href="{{ route('petugas.penanganan.edit', $penanganan->id) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-success" 
                                                onclick="selesaikan({{ $penanganan->id }})" title="Selesaikan">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada penanganan</p>
                                <a href="{{ route('petugas.laporan.index') }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-play me-1"></i>Mulai Tangani Laporan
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
                    Menampilkan {{ $penanganans->firstItem() ?? 0 }} - {{ $penanganans->lastItem() ?? 0 }} 
                    dari {{ $penanganans->total() }} penanganan
                </div>
                <div>
                    {{ $penanganans->appends(request()->query())->links() }}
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
            <form id="selesaiForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menyelesaikan penanganan ini?</p>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Penanganan <span class="text-danger">*</span></label>
                        <textarea name="deskripsi_penanganan" class="form-control" rows="3" minlength="10" required></textarea>
                        <small class="text-muted">Minimal 10 karakter.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Ya, Selesaikan</button>
                </div>
            </form>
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
    }
    .table td {
        vertical-align: middle;
    }
    .badge {
        font-size: 0.85em;
        padding: 0.5em 0.8em;
    }
    .bg-primary {
        background: linear-gradient(135deg, #007bff, #0056b3) !important;
    }
    .bg-info {
        background: linear-gradient(135deg, #17a2b8, #0d8ca0) !important;
    }
    .bg-success {
        background: linear-gradient(135deg, #28a745, #1e7e34) !important;
    }
</style>
@endpush

@push('scripts')
<script>
    function selesaikan(id) {
        $('#selesaiForm').attr('action', '/petugas/penanganan/' + id + '/selesai');
        $('#selesaiModal').modal('show');
    }

    $(document).ready(function() {
        // Auto hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>
@endpush
