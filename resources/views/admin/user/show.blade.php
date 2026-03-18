@extends('layouts.app')

@section('title', 'Detail User - SIPEDULI')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="fas fa-user-circle me-2 text-success"></i>
            Detail User
        </h4>
        <div>
            <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Profil User - Kolom Kiri -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-id-card me-2"></i>Profil User
                    </h6>
                </div>
                <div class="card-body text-center">
                    <!-- Foto Profil -->
                    @if($user->foto_profil)
                        <img src="{{ asset('storage/'.$user->foto_profil) }}" 
                             alt="Foto Profil" 
                             class="img-fluid rounded-circle mb-3" 
                             style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #28a745;">
                    @else
                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center text-white mx-auto mb-3"
                             style="width: 150px; height: 150px; font-size: 64px; border: 3px solid #fff;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif

                    <!-- Nama dan Role -->
                    <h5>{{ $user->name }}</h5>
                    <p class="mb-2">
                        @if($user->role == 'admin')
                            <span class="badge bg-warning" style="font-size: 0.9rem;">
                                <i class="fas fa-crown me-1"></i>Administrator
                            </span>
                        @elseif($user->role == 'petugas')
                            <span class="badge bg-info" style="font-size: 0.9rem;">
                                <i class="fas fa-hard-hat me-1"></i>Petugas
                            </span>
                        @else
                            <span class="badge bg-success" style="font-size: 0.9rem;">
                                <i class="fas fa-user me-1"></i>Masyarakat
                            </span>
                        @endif

                        @if($user->email == 'admin@sampah.com')
                            <span class="badge bg-warning ms-1" style="font-size: 0.9rem;">
                                <i class="fas fa-star me-1"></i>Admin Utama
                            </span>
                        @endif
                    </p>

                    <hr>

                    <!-- Informasi Detail -->
                    <table class="table table-sm text-start">
                        <tr>
                            <td width="40%">
                                <i class="fas fa-envelope me-2 text-success"></i>Email
                            </td>
                            <td>
                                : <strong>{{ $user->email }}</strong>
                                @if($user->email_verified_at)
                                    <i class="fas fa-check-circle text-success ms-1" 
                                       title="Terverifikasi {{ $user->email_verified_at->format('d/m/Y H:i') }}"></i>
                                @else
                                    <i class="fas fa-times-circle text-danger ms-1" title="Belum Verifikasi"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-phone me-2 text-success"></i>No. HP</td>
                            <td>: <strong>{{ $user->no_hp ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-map-marker-alt me-2 text-success"></i>Alamat</td>
                            <td>: <strong>{{ $user->alamat ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-calendar me-2 text-success"></i>Tanggal Daftar</td>
                            <td>: <strong>{{ $user->created_at->format('d/m/Y H:i') }}</strong></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-clock me-2 text-success"></i>Terakhir Update</td>
                            <td>: <strong>{{ $user->updated_at->format('d/m/Y H:i') }}</strong></td>
                        </tr>
                    </table>

                    <!-- Status Email -->
                    <div class="alert {{ $user->email_verified_at ? 'alert-success' : 'alert-warning' }} mb-3">
                        <i class="fas {{ $user->email_verified_at ? 'fa-check-circle' : 'fa-exclamation-triangle' }} me-2"></i>
                        Status Email: 
                        @if($user->email_verified_at)
                            <strong>Terverifikasi</strong>
                            <br><small>{{ $user->email_verified_at->format('d/m/Y H:i') }}</small>
                        @else
                            <strong>Belum Verifikasi</strong>
                            @if($user->email != 'admin@sampah.com')
                                <br>
                                <button class="btn btn-sm btn-success mt-2" onclick="verifyEmail({{ $user->id }})">
                                    <i class="fas fa-check me-1"></i>Verifikasi Sekarang
                                </button>
                            @endif
                        @endif
                    </div>

                    <!-- Tombol Aksi Khusus (kecuali admin utama) -->
                    @if($user->email != 'admin@sampah.com')
                        <div class="d-grid gap-2">
                            <button class="btn btn-warning" onclick="resetPassword({{ $user->id }}, '{{ $user->name }}')">
                                <i class="fas fa-key me-2"></i>Reset Password
                            </button>
                            
                            @if($user->role != 'admin')
                                <button class="btn btn-danger" onclick="hapusUser({{ $user->id }}, '{{ $user->name }}')">
                                    <i class="fas fa-trash me-2"></i>Hapus User
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistik User - Kolom Kanan -->
        <div class="col-md-8 mb-4">
            <!-- Statistik Cards -->
            <div class="row mb-4">
                @if($user->role == 'masyarakat')
                    <div class="col-md-3 mb-3">
                        <div class="card bg-primary text-white h-100">
                            <div class="card-body text-center">
                                <h3>{{ $statistik['total_laporan'] }}</h3>
                                <small>Total Laporan</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-warning text-white h-100">
                            <div class="card-body text-center">
                                <h3>{{ $statistik['laporan_pending'] }}</h3>
                                <small>Pending</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-info text-white h-100">
                            <div class="card-body text-center">
                                <h3>{{ $statistik['laporan_diverifikasi'] + $statistik['laporan_diproses'] }}</h3>
                                <small>Diproses</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body text-center">
                                <h3>{{ $statistik['laporan_selesai'] }}</h3>
                                <small>Selesai</small>
                            </div>
                        </div>
                    </div>
                @elseif($user->role == 'petugas')
                    <div class="col-md-4 mb-3">
                        <div class="card bg-primary text-white h-100">
                            <div class="card-body text-center">
                                <h3>{{ $statistik['total_penanganan'] }}</h3>
                                <small>Total Penanganan</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-info text-white h-100">
                            <div class="card-body text-center">
                                <h3>{{ $statistik['penanganan_diproses'] }}</h3>
                                <small>Sedang Diproses</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body text-center">
                                <h3>{{ $statistik['penanganan_selesai'] }}</h3>
                                <small>Selesai</small>
                            </div>
                        </div>
                    </div>
                @elseif($user->role == 'admin')
                    <div class="col-12">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-crown fa-3x mb-2"></i>
                                <h5>Administrator</h5>
                                <p>User dengan hak akses penuh ke sistem</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Grafik Aktivitas -->
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Grafik Aktivitas
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="activityChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <!-- Laporan Terbaru (untuk masyarakat) -->
            @if($user->role == 'masyarakat' && isset($laporan_terbaru) && $laporan_terbaru->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>Laporan Terbaru
                    </h6>
                    <a href="#" class="text-white">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporan_terbaru as $index => $laporan)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ Str::limit($laporan->judul, 30) }}</td>
                                    <td>{{ Str::limit($laporan->lokasi, 20) }}</td>
                                    <td>{{ $laporan->created_at->format('d/m/Y') }}</td>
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
                                        <a href="#" class="btn btn-sm btn-info" title="Lihat Detail">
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
            @endif

            <!-- Penanganan Terbaru (untuk petugas) -->
            @if($user->role == 'petugas' && isset($penanganan_terbaru) && $penanganan_terbaru->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-tasks me-2"></i>Penanganan Terbaru
                    </h6>
                    <a href="#" class="text-white">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Laporan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($penanganan_terbaru as $index => $penanganan)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ Str::limit($penanganan->laporan->judul ?? 'Laporan tidak ditemukan', 40) }}</td>
                                    <td>{{ $penanganan->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        @if($penanganan->status == 'diproses')
                                            <span class="badge bg-primary">Diproses</span>
                                        @elseif($penanganan->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info" title="Lihat Detail">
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
            @endif

            <!-- Notifikasi Terbaru -->
            <div class="card shadow">
                <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-bell me-2"></i>Notifikasi Terbaru
                    </h6>
                    <span class="badge bg-light text-dark">{{ $user->notifikasis->count() }} notifikasi</span>
                </div>
                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                    @if($user->notifikasis->count() > 0)
                        <div class="list-group">
                            @foreach($user->notifikasis as $notif)
                                <div class="list-group-item list-group-item-action {{ !$notif->is_read ? 'list-group-item-success' : '' }}">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">
                                            @if(!$notif->is_read)
                                                <span class="badge bg-success me-2">Baru</span>
                                            @endif
                                            {{ $notif->judul }}
                                        </h6>
                                        <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1">{{ $notif->pesan }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>{{ $notif->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada notifikasi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="hapusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus user <strong id="namaUserHapus"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Peringatan!</strong> Tindakan ini tidak dapat dibatalkan.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="formHapus" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Reset Password -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title text-white">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Reset password untuk user <strong id="namaUserReset"></strong>?</p>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Password baru akan dikirimkan ke user melalui notifikasi.
                </div>
                <p class="mb-0">Password baru akan digenerate secara random.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning" id="confirmReset">Reset Password</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .card-header {
        border-radius: 10px 10px 0 0 !important;
        font-weight: 600;
    }
    
    .bg-success {
        background: linear-gradient(135deg, #28a745, #20c997) !important;
    }
    
    .bg-warning {
        background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
    }
    
    .bg-info {
        background: linear-gradient(135deg, #17a2b8, #0dcaf0) !important;
    }
    
    .bg-primary {
        background: linear-gradient(135deg, #007bff, #0056b3) !important;
    }
    
    .table td {
        border: none;
        padding: 0.5rem;
    }
    
    .list-group-item {
        border-left: none;
        border-right: none;
        border-radius: 0 !important;
    }
    
    .list-group-item:first-child {
        border-top: none;
    }
    
    .list-group-item:last-child {
        border-bottom: none;
    }
    
    .list-group-item-success {
        background-color: rgba(40, 167, 69, 0.1);
        border-left: 3px solid #28a745;
    }
    
    .badge {
        padding: 0.5em 0.8em;
        font-weight: 500;
    }
    
    #activityChart {
        min-height: 250px;
    }
    
    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #28a745;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #218838;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        // Inisialisasi chart
        initChart();
    });

    function initChart() {
        var ctx = document.getElementById('activityChart').getContext('2d');
        
        @if($user->role == 'masyarakat')
            var chartData = {
                labels: ['Pending', 'Diverifikasi', 'Diproses', 'Selesai', 'Ditolak'],
                data: [
                    {{ $statistik['laporan_pending'] }},
                    {{ $statistik['laporan_diverifikasi'] }},
                    {{ $statistik['laporan_diproses'] }},
                    {{ $statistik['laporan_selesai'] }},
                    {{ $statistik['laporan_ditolak'] ?? 0 }}
                ]
            };
        @elseif($user->role == 'petugas')
            var chartData = {
                labels: ['Sedang Diproses', 'Selesai'],
                data: [
                    {{ $statistik['penanganan_diproses'] }},
                    {{ $statistik['penanganan_selesai'] }}
                ]
            };
        @else
            var chartData = {
                labels: ['Tidak Ada Data'],
                data: [1]
            };
        @endif

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Jumlah',
                    data: chartData.data,
                    backgroundColor: [
                        '#ffc107',
                        '#17a2b8',
                        '#007bff',
                        '#28a745',
                        '#dc3545'
                    ],
                    borderWidth: 0,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        stepSize: 1,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Variabel global
    let userIdToDelete = null;
    let userIdToReset = null;

    // Fungsi Hapus User
    function hapusUser(id, name) {
        userIdToDelete = id;
        $('#namaUserHapus').text(name);
        $('#formHapus').attr('action', '/admin/user/' + id);
        $('#hapusModal').modal('show');
    }

    // Fungsi Reset Password
    function resetPassword(id, name) {
        userIdToReset = id;
        $('#namaUserReset').text(name);
        $('#resetPasswordModal').modal('show');
    }

    $('#confirmReset').on('click', function() {
        if (!userIdToReset) return;

        $.ajax({
            url: '/admin/user/' + userIdToReset + '/reset-password',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        timer: 5000,
                        showConfirmButton: true
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.message
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: xhr.responseJSON?.message || 'Terjadi kesalahan'
                });
            }
        });

        $('#resetPasswordModal').modal('hide');
    });

    // Fungsi Verifikasi Email
    function verifyEmail(id) {
        Swal.fire({
            icon: 'question',
            title: 'Verifikasi Email',
            text: 'Verifikasi email user ini?',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            confirmButtonText: 'Ya, Verifikasi!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/admin/user/' + id + '/verify-email',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                                timer: 2000
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message
                            });
                        }
                    }
                });
            }
        });
    }

    // Tooltip initialization
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endpush