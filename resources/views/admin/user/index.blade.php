@extends('layouts.app')

@section('title', 'Manajemen User - SIPEDULI')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="fas fa-users me-2 text-success"></i>
            Manajemen User
        </h4>
        <div>
            <a href="{{ route('admin.user.create') }}" class="btn btn-success me-2">
                <i class="fas fa-plus-circle me-1"></i>Tambah User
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
                            <h6 class="card-title">Total User</h6>
                            <h3 class="mb-0">{{ $statistik['total'] }}</h3>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Masyarakat</h6>
                            <h3 class="mb-0">{{ $statistik['masyarakat'] }}</h3>
                        </div>
                        <i class="fas fa-user fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Petugas</h6>
                            <h3 class="mb-0">{{ $statistik['petugas'] }}</h3>
                        </div>
                        <i class="fas fa-hard-hat fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Admin</h6>
                            <h3 class="mb-0">{{ $statistik['admin'] }}</h3>
                        </div>
                        <i class="fas fa-crown fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">
                <i class="fas fa-filter me-2"></i>Filter User
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.user.index') }}" method="GET" id="filterForm">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select">
                            <option value="">Semua Role</option>
                            <option value="masyarakat" {{ request('role') == 'masyarakat' ? 'selected' : '' }}>Masyarakat</option>
                            <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status Verifikasi</label>
                        <select name="verified" class="form-select">
                            <option value="">Semua</option>
                            <option value="verified" {{ request('verified') == 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                            <option value="unverified" {{ request('verified') == 'unverified' ? 'selected' : '' }}>Belum Verifikasi</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pencarian</label>
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Cari nama/email/no. hp..." value="{{ request('search') }}">
                            <button class="btn btn-success" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-2 mb-3 d-flex align-items-end">
                        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary w-100">
                            <i class="fas fa-undo me-1"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel User -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-success">
                <i class="fas fa-list me-2"></i>Daftar User
            </h6>
            <span class="badge bg-success">Total: {{ $users->total() }} user</span>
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
                                <a href="{{ route('admin.user.index', array_merge(request()->query(), ['sort_by' => 'name', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}" 
                                   class="text-decoration-none text-dark">
                                    Nama 
                                    @if(request('sort_by') == 'name')
                                        <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                        <tr>
                            <td>
                                <input type="checkbox" class="select-item" value="{{ $user->id }}" 
                                       {{ $user->email == 'admin@sampah.com' ? 'disabled' : '' }}>
                            </td>
                            <td>{{ $users->firstItem() + $index }}</td>
                            <td>
                                @if($user->foto_profil)
                                    <img src="{{ asset('storage/'.$user->foto_profil) }}" 
                                         alt="Foto" class="rounded-circle" 
                                         style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white"
                                         style="width: 40px; height: 40px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $user->name }}</strong>
                                @if($user->email == 'admin@sampah.com')
                                    <span class="badge bg-warning ms-1">Utama</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->no_hp ?? '-' }}</td>
                            <td>
                                @if($user->role == 'admin')
                                    <span class="badge bg-warning">Admin</span>
                                @elseif($user->role == 'petugas')
                                    <span class="badge bg-info">Petugas</span>
                                @else
                                    <span class="badge bg-success">Masyarakat</span>
                                @endif
                            </td>
                            <td>
                                @if($user->email_verified_at)
                                    <span class="badge bg-success" title="Terverifikasi {{ $user->email_verified_at->format('d/m/Y') }}">
                                        <i class="fas fa-check-circle me-1"></i>Verified
                                    </span>
                                @else
                                    <span class="badge bg-danger">Unverified</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.user.show', $user->id) }}" 
                                       class="btn btn-sm btn-info" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('admin.user.edit', $user->id) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    @if($user->email != 'admin@sampah.com')
                                        <button type="button" class="btn btn-sm btn-danger" 
                                                onclick="hapusUser({{ $user->id }}, '{{ $user->name }}')"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada user</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} 
                    dari {{ $users->total() }} user
                </div>
                <div>
                    {{ $users->appends(request()->query())->links() }}
                </div>
            </div>

            <!-- Bulk Actions -->
            @if($users->total() > 0)
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card bg-light">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <span class="me-3"><strong>Bulk Actions:</strong></span>
                                <select id="bulkAction" class="form-select form-select-sm w-auto me-2">
                                    <option value="">Pilih Aksi</option>
                                    <option value="delete">Hapus Terpilih</option>
                                    <option value="verify">Verifikasi Email</option>
                                </select>
                                <button class="btn btn-sm btn-success" onclick="bulkAction()">
                                    Terapkan
                                </button>
                            </div>
                            <small class="text-muted mt-2 d-block">
                                <i class="fas fa-info-circle"></i>
                                User dengan status admin utama tidak dapat dihapus
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @endif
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
                <p>Apakah Anda yakin ingin menghapus user <strong id="namaUser"></strong>?</p>
                <p class="text-danger"><small>Tindakan ini tidak dapat dibatalkan!</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmHapus">Hapus</button>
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
                <p>Reset password untuk user <strong id="resetNamaUser"></strong>?</p>
                <p>Password baru akan dikirimkan ke user melalui notifikasi.</p>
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
            $('.select-item:not(:disabled)').prop('checked', $(this).prop('checked'));
        });
        
        // Auto hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });

    let userIdToDelete = null;
    let userIdToReset = null;

    function hapusUser(id, name) {
        userIdToDelete = id;
        $('#namaUser').text(name);
        $('#hapusModal').modal('show');
    }

    $('#confirmHapus').on('click', function() {
        if (!userIdToDelete) return;

        $.ajax({
            url: '/admin/user/' + userIdToDelete,
            method: 'DELETE',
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
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: xhr.responseJSON?.message || 'Terjadi kesalahan'
                });
            }
        });

        $('#hapusModal').modal('hide');
    });

    function resetPassword(id, name) {
        userIdToReset = id;
        $('#resetNamaUser').text(name);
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
                        timer: 5000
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

    function bulkAction() {
        var selected = [];
        $('.select-item:checked').each(function() {
            selected.push($(this).val());
        });
        
        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Pilih minimal satu user!'
            });
            return;
        }
        
        var action = $('#bulkAction').val();
        
        if (action === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Pilih aksi yang akan dilakukan!'
            });
            return;
        }
        
        if (action === 'delete') {
            Swal.fire({
                icon: 'question',
                title: 'Konfirmasi Hapus',
                text: 'Hapus ' + selected.length + ' user terpilih?',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.user.bulk-delete") }}',
                        method: 'POST',
                        data: {
                            ids: selected,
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
                            }
                        }
                    });
                }
            });
        } else if (action === 'verify') {
            Swal.fire({
                icon: 'question',
                title: 'Konfirmasi',
                text: 'Verifikasi email ' + selected.length + ' user terpilih?',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                confirmButtonText: 'Ya, Verifikasi!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Verifikasi berurutan
                    let verified = 0;
                    selected.forEach(id => {
                        $.ajax({
                            url: '/admin/user/' + id + '/verify-email',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function() {
                                verified++;
                                if (verified === selected.length) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: verified + ' user berhasil diverifikasi!',
                                        timer: 2000
                                    }).then(() => {
                                        location.reload();
                                    });
                                }
                            }
                        });
                    });
                }
            });
        }
    }
</script>
@endpush