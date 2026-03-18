@extends('layouts.app')

@section('title', 'Manajemen Laporan - SIPEDULI')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="fas fa-file-alt me-2 text-success"></i>
            Manajemen Laporan
        </h4>
        <div>
            <button class="btn btn-sm btn-success me-2" onclick="exportLaporan()">
                <i class="fas fa-download me-1"></i>Export
            </button>
            <button class="btn btn-sm btn-primary" onclick="location.reload()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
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
                            <small>{{ $statistik['hari_ini'] ?? 0 }} hari ini</small>
                        </div>
                        <i class="fas fa-file-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Pending</h6>
                            <h3 class="mb-0">{{ $statistik['pending'] }}</h3>
                            <small>Menunggu verifikasi</small>
                        </div>
                        <i class="fas fa-clock fa-3x opacity-50"></i>
                    </div>
                    <a href="{{ route('admin.laporan.index', ['status' => 'pending']) }}" 
                       class="text-white text-decoration-none small">
                        Lihat <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Terverifikasi</h6>
                            <h3 class="mb-0">{{ $statistik['diverifikasi'] }}</h3>
                            <small>Siap diproses</small>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-50"></i>
                    </div>
                    <a href="{{ route('admin.laporan.index', ['status' => 'diverifikasi']) }}" 
                       class="text-white text-decoration-none small">
                        Lihat <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Selesai</h6>
                            <h3 class="mb-0">{{ $statistik['selesai'] }}</h3>
                            <small>Telah ditangani</small>
                        </div>
                        <i class="fas fa-check-double fa-3x opacity-50"></i>
                    </div>
                    <a href="{{ route('admin.laporan.index', ['status' => 'selesai']) }}" 
                       class="text-white text-decoration-none small">
                        Lihat <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">
                <i class="fas fa-filter me-2"></i>Filter Laporan
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.laporan.index') }}" method="GET" id="filterForm">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="diverifikasi" {{ request('status') == 'diverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                            <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Pencarian</label>
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Cari judul/lokasi..." value="{{ request('search') }}">
                            <button class="btn btn-success" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-12">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-filter me-1"></i>Terapkan Filter
                        </button>
                        <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo me-1"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-success">
                <i class="fas fa-list me-2"></i>Daftar Laporan
            </h6>
            <span class="badge bg-success">Total: {{ $laporans->total() }} laporan</span>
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

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>No</th>
                            <th>Foto</th>
                            <th>
                                <a href="{{ route('admin.laporan.index', array_merge(request()->query(), ['sort_by' => 'judul', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}" 
                                   class="text-decoration-none text-dark">
                                    Judul 
                                    @if(request('sort_by') == 'judul')
                                        <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Pelapor</th>
                            <th>Lokasi</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporans as $index => $laporan)
                        <tr>
                            <td>
                                <input type="checkbox" class="select-item" value="{{ $laporan->id }}">
                            </td>
                            <td>{{ $laporans->firstItem() + $index }}</td>
                            <td>
                                @if($laporan->foto)
                                    <img src="{{ asset('storage/'.$laporan->foto) }}" 
                                         alt="Foto" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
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
                            <td>{{ Str::limit($laporan->lokasi, 20) }}</td>
                            <td>
                                {{ $laporan->created_at->format('d/m/Y') }}
                                <br>
                                <small class="text-muted">{{ $laporan->created_at->format('H:i') }}</small>
                            </td>
                            <td>
                                @if($laporan->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($laporan->status == 'diverifikasi')
                                    <span class="badge bg-info">Terverifikasi</span>
                                @elseif($laporan->status == 'diproses')
                                    <span class="badge bg-primary">Diproses</span>
                                @elseif($laporan->status == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($laporan->status == 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.laporan.show', $laporan->id) }}" 
                                       class="btn btn-sm btn-info" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($laporan->status == 'pending')
                                        <button type="button" class="btn btn-sm btn-success" 
                                                onclick="verifikasiLaporan({{ $laporan->id }}, 'diverifikasi')"
                                                title="Verifikasi">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" 
                                                onclick="verifikasiLaporan({{ $laporan->id }}, 'ditolak')"
                                                title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                    
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="hapusLaporan({{ $laporan->id }})"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada laporan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Menampilkan {{ $laporans->firstItem() ?? 0 }} - {{ $laporans->lastItem() ?? 0 }} 
                    dari {{ $laporans->total() }} laporan
                </div>
                <div>
                    {{ $laporans->appends(request()->query())->links() }}
                </div>
            </div>

            <!-- Bulk Actions -->
            @if($laporans->total() > 0)
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card bg-light">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <span class="me-3"><strong>Bulk Actions:</strong></span>
                                <select id="bulkStatus" class="form-select form-select-sm w-auto me-2">
                                    <option value="">Pilih Aksi</option>
                                    <option value="diverifikasi">Verifikasi Terpilih</option>
                                    <option value="ditolak">Tolak Terpilih</option>
                                    <option value="hapus">Hapus Terpilih</option>
                                </select>
                                <button class="btn btn-sm btn-success" onclick="bulkAction()">
                                    Terapkan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Verifikasi -->
<div class="modal fade" id="verifikasiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title text-white">Verifikasi Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="verifikasiForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="status" id="verifikasiStatus">
                    
                    <div id="alasanPenolakan" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea name="catatan_penolakan" class="form-control" rows="3" 
                                      placeholder="Masukkan alasan mengapa laporan ditolak"></textarea>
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
                <form id="hapusForm" method="POST">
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
    .table td {
        vertical-align: middle;
    }
    .badge {
        font-size: 0.85em;
        padding: 0.5em 0.8em;
    }
    .btn-group .btn {
        margin: 0 2px;
    }
    .opacity-50 {
        opacity: 0.5;
    }
    .card {
        border: none;
        border-radius: 10px;
    }
    .pagination {
        margin-bottom: 0;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Select All checkbox
        $('#selectAll').on('change', function() {
            $('.select-item').prop('checked', $(this).prop('checked'));
        });
        
        // Auto hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
    
    function verifikasiLaporan(id, status) {
        $('#verifikasiStatus').val(status);
        
        if (status == 'ditolak') {
            $('#alasanPenolakan').show();
            $('#aksiText').text('menolak');
            $('#submitVerifikasi').text('Ya, Tolak').removeClass('btn-success').addClass('btn-danger');
        } else {
            $('#alasanPenolakan').hide();
            $('#aksiText').text('memverifikasi');
            $('#submitVerifikasi').text('Ya, Verifikasi').removeClass('btn-danger').addClass('btn-success');
        }
        
        $('#verifikasiForm').attr('action', '/admin/laporan/' + id + '/verifikasi');
        $('#verifikasiModal').modal('show');
    }
    
    function hapusLaporan(id) {
        $('#hapusForm').attr('action', '/admin/laporan/' + id);
        $('#hapusModal').modal('show');
    }
    
    function bulkAction() {
        var selected = [];
        $('.select-item:checked').each(function() {
            selected.push($(this).val());
        });
        
        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Pilih minimal satu laporan!'
            });
            return;
        }
        
        var action = $('#bulkStatus').val();
        
        if (action === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Pilih aksi yang akan dilakukan!'
            });
            return;
        }
        
        if (action === 'hapus') {
            Swal.fire({
                icon: 'question',
                title: 'Konfirmasi Hapus',
                text: 'Hapus ' + selected.length + ' laporan terpilih?',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Kirim request bulk delete
                    $.ajax({
                        url: '{{ route("admin.laporan.bulk-delete") }}',
                        method: 'POST',
                        data: {
                            ids: selected,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            location.reload();
                        }
                    });
                }
            });
        } else {
            Swal.fire({
                icon: 'question',
                title: 'Konfirmasi',
                text: 'Verifikasi ' + selected.length + ' laporan terpilih?',
                input: action === 'ditolak' ? 'textarea' : null,
                inputPlaceholder: action === 'ditolak' ? 'Alasan penolakan...' : '',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                confirmButtonText: 'Ya, Verifikasi!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.laporan.bulk-verify") }}',
                        method: 'POST',
                        data: {
                            ids: selected,
                            status: action,
                            catatan_penolakan: result.value,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            location.reload();
                        }
                    });
                }
            });
        }
    }
    
    function exportLaporan() {
        Swal.fire({
            icon: 'info',
            title: 'Export Laporan',
            text: 'Fitur export sedang dalam pengembangan!'
        });
    }
</script>
@endpush