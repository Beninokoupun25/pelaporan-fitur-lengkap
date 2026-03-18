@extends('layouts.app')

@section('title', 'Mulai Penanganan - SIPEDULI')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="fas fa-play-circle me-2 text-success"></i>
            Mulai Penanganan Laporan
        </h4>
        <a href="{{ route('petugas.laporan.show', $laporan->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="row">
        <!-- Form Penanganan -->
        <div class="col-md-7 mb-4">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-clipboard-list me-2"></i>Form Penanganan
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('petugas.penanganan.store', $laporan->id) }}" 
                          method="POST" 
                          enctype="multipart/form-data"
                          id="formPenanganan">
                        @csrf

                        <!-- Informasi Laporan (Readonly) -->
                        <div class="alert alert-info mb-4">
                            <h6 class="alert-heading">
                                <i class="fas fa-info-circle me-2"></i>Informasi Laporan:
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small><strong>Judul:</strong> {{ $laporan->judul }}</small><br>
                                    <small><strong>Lokasi:</strong> {{ $laporan->lokasi }}</small>
                                </div>
                                <div class="col-md-6">
                                    <small><strong>Pelapor:</strong> {{ $laporan->user->name }}</small><br>
                                    <small><strong>Tanggal:</strong> {{ $laporan->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                        </div>

                        <!-- Deskripsi Penanganan -->
                        <div class="mb-4">
                            <label for="deskripsi_penanganan" class="form-label fw-bold">
                                Deskripsi Penanganan <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('deskripsi_penanganan') is-invalid @enderror" 
                                      id="deskripsi_penanganan" 
                                      name="deskripsi_penanganan" 
                                      rows="5" 
                                      placeholder="Jelaskan langkah-langkah penanganan yang akan dilakukan..."
                                      required>{{ old('deskripsi_penanganan') }}</textarea>
                            @error('deskripsi_penanganan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Minimal 10 karakter, jelaskan secara detail rencana penanganan Anda.
                            </div>
                        </div>

                        <!-- Foto Bukti -->
                        <div class="mb-4">
                            <label for="foto_bukti" class="form-label fw-bold">
                                Foto Bukti Penanganan
                            </label>
                            <input type="file" class="form-control @error('foto_bukti') is-invalid @enderror" 
                                   id="foto_bukti" 
                                   name="foto_bukti" 
                                   accept="image/*"
                                   onchange="previewImage(this)">
                            @error('foto_bukti')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Format: JPG, JPEG, PNG. Maksimal 2MB. (Opsional)
                            </div>
                            
                            <!-- Preview Foto -->
                            <div id="previewContainer" class="mt-3 text-center" style="display: none;">
                                <img id="imagePreview" src="#" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="hapusPreview()">
                                    <i class="fas fa-times me-1"></i>Hapus
                                </button>
                            </div>
                        </div>

                        <!-- Checklist (Opsional) -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Checklist Penanganan:</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="cek1" name="cek1">
                                        <label class="form-check-label" for="cek1">
                                            Dokumentasi lokasi
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="cek2" name="cek2">
                                        <label class="form-check-label" for="cek2">
                                            Pembersihan area
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="cek3" name="cek3">
                                        <label class="form-check-label" for="cek3">
                                            Koordinasi dengan pihak terkait
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="cek4" name="cek4">
                                        <label class="form-check-label" for="cek4">
                                            Pelaporan ke admin
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Estimasi Waktu -->
                        <div class="mb-4">
                            <label for="estimasi" class="form-label fw-bold">Estimasi Waktu Penyelesaian</label>
                            <select class="form-select" id="estimasi" name="estimasi">
                                <option value="">Pilih estimasi</option>
                                <option value="1">1 hari</option>
                                <option value="2">2 hari</option>
                                <option value="3">3 hari</option>
                                <option value="7">1 minggu</option>
                                <option value="14">2 minggu</option>
                            </select>
                        </div>

                        <hr>

                        <!-- Tombol Submit -->
                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-undo me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-success" id="btnSubmit">
                                <i class="fas fa-play me-1"></i>Mulai Penanganan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Informasi Laporan & Tips -->
        <div class="col-md-5 mb-4">
            <!-- Detail Laporan Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>Detail Laporan
                    </h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td width="120"><strong>Judul</strong></td>
                            <td>: {{ $laporan->judul }}</td>
                        </tr>
                        <tr>
                            <td><strong>Deskripsi</strong></td>
                            <td>: {{ Str::limit($laporan->deskripsi, 100) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Lokasi</strong></td>
                            <td>: {{ $laporan->lokasi }}</td>
                        </tr>
                        <tr>
                            <td><strong>Koordinat</strong></td>
                            <td>: 
                                <small>{{ number_format($laporan->latitude, 6) }}, {{ number_format($laporan->longitude, 6) }}</small>
                                <button class="btn btn-sm btn-link p-0 ms-2" onclick="lihatPeta()">
                                    <i class="fas fa-map-marked-alt text-info"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Pelapor</strong></td>
                            <td>: {{ $laporan->user->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Kontak</strong></td>
                            <td>: 
                                @if($laporan->user->no_hp)
                                    <a href="https://wa.me/{{ $laporan->user->no_hp }}" target="_blank">
                                        {{ $laporan->user->no_hp }}
                                        <i class="fab fa-whatsapp text-success ms-1"></i>
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal</strong></td>
                            <td>: {{ $laporan->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>

                    @if($laporan->foto)
                    <hr>
                    <h6 class="fw-bold">Foto Bukti Laporan:</h6>
                    <img src="{{ asset('storage/'.$laporan->foto) }}" 
                         alt="Foto Laporan" 
                         class="img-fluid rounded" 
                         style="max-height: 200px; cursor: pointer;"
                         onclick="showImage('{{ asset('storage/'.$laporan->foto) }}')">
                    @endif
                </div>
            </div>

            <!-- Tips Card -->
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-lightbulb me-2"></i>Tips Penanganan
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Dokumentasikan setiap tahap penanganan
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Koordinasikan dengan pihak terkait jika diperlukan
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Pastikan area benar-benar bersih sebelum menyelesaikan
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Ambil foto sebelum dan sesudah penanganan
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Beri tahu pelapor jika ada kendala di lapangan
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Kontak Pelapor -->
            @if($laporan->user->no_hp)
            <div class="card shadow mt-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">
                        <i class="fab fa-whatsapp me-2"></i>Kontak Pelapor
                    </h6>
                </div>
                <div class="card-body text-center">
                    <p class="mb-2">Hubungi pelapor untuk koordinasi:</p>
                    <a href="https://wa.me/{{ $laporan->user->no_hp }}?text=Halo%20{{ urlencode($laporan->user->name) }}%2C%20saya%20{{ urlencode(Auth::user()->name) }}%20petugas%20dari%20SIPEDULI.%20Saya%20akan%20segera%20memproses%20laporan%20Anda%20dengan%20judul%20{{ urlencode($laporan->judul) }}." 
                       class="btn btn-success btn-lg w-100" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>
                        WhatsApp Pelapor
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Preview Foto -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Foto Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Foto" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<!-- Modal Peta -->
<div class="modal fade" id="mapModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Lokasi Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div id="modalMap" style="height: 400px;"></div>
            </div>
            <div class="modal-footer">
                <a href="https://www.google.com/maps?q={{ $laporan->latitude }},{{ $laporan->longitude }}" 
                   target="_blank" class="btn btn-success">
                    <i class="fas fa-external-link-alt me-1"></i>Buka di Google Maps
                </a>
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
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #dee2e6;
        padding: 0.75rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }
    .table td {
        border: none;
        padding: 0.5rem 0;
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
    .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
    }
    .btn-success:hover {
        background: linear-gradient(135deg, #218838, #1e7e34);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
    }
    #imagePreview {
        border: 2px dashed #28a745;
        padding: 5px;
    }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map;

    function previewImage(input) {
        const previewContainer = document.getElementById('previewContainer');
        const imagePreview = document.getElementById('imagePreview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                previewContainer.style.display = 'block';
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    function hapusPreview() {
        document.getElementById('foto_bukti').value = '';
        document.getElementById('previewContainer').style.display = 'none';
        document.getElementById('imagePreview').src = '#';
    }

    function showImage(src) {
        document.getElementById('modalImage').src = src;
        $('#imageModal').modal('show');
    }

    function lihatPeta() {
        const lat = {{ $laporan->latitude }};
        const lng = {{ $laporan->longitude }};
        
        $('#mapModal').modal('show');
        
        setTimeout(function() {
            if (map) {
                map.remove();
            }
            
            map = L.map('modalMap').setView([lat, lng], 15);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            
            L.marker([lat, lng]).addTo(map)
                .bindPopup('{{ $laporan->judul }}')
                .openPopup();
        }, 500);
    }

    $(document).ready(function() {
        // Validasi form sebelum submit
        $('#formPenanganan').on('submit', function(e) {
            const deskripsi = $('#deskripsi_penanganan').val();
            
            if (deskripsi.length < 10) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Deskripsi penanganan minimal 10 karakter!'
                });
                return false;
            }
            
            // Konfirmasi sebelum submit
            e.preventDefault();
            Swal.fire({
                icon: 'question',
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin memulai penanganan ini?',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Mulai!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#btnSubmit').prop('disabled', true);
                    $('#btnSubmit').html('<i class="fas fa-spinner fa-spin me-1"></i>Memproses...');
                    e.target.submit();
                }
            });
        });

        // Hitung karakter
        $('#deskripsi_penanganan').on('keyup', function() {
            const length = $(this).val().length;
            if (length < 10) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
    });
</script>
@endpush