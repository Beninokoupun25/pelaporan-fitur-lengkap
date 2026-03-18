@extends('layouts.app')

@section('title', 'Dashboard Petugas - SIPEDULI')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="fas fa-hard-hat me-2 text-info"></i>
            Dashboard Petugas
        </h4>
        <div>
            <span class="text-muted me-3">
                <i class="fas fa-calendar me-1"></i>
                {{ Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </span>
            <button class="btn btn-sm btn-info" onclick="refreshData()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
        </div>
    </div>

    <!-- Statistik Cards - 4 Card dalam 1 Baris -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Menunggu</h6>
                            <h2 class="mb-0">{{ $laporan_menunggu }}</h2>
                            <small>Laporan terverifikasi</small>
                        </div>
                        <i class="fas fa-clock fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Diproses</h6>
                            <h2 class="mb-0">{{ $penanganan_diproses }}</h2>
                            <small>Penanganan aktif</small>
                        </div>
                        <i class="fas fa-spinner fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Selesai</h6>
                            <h2 class="mb-0">{{ $penanganan_selesai }}</h2>
                            <small>Total: {{ $total_ditangani }}</small>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Kinerja</h6>
                            <h2 class="mb-0">{{ $persentase_berhasil }}%</h2>
                            <small>Keberhasilan</small>
                        </div>
                        <i class="fas fa-chart-line fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Grafik dan Status (2 Kolom) -->
    <div class="row mb-4">
        <!-- Grafik Penanganan per Bulan -->
        <div class="col-md-8 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Grafik Penanganan {{ date('Y') }}
                    </h6>
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-light active" onclick="ubahTipeGrafik('line')">
                            <i class="fas fa-chart-line"></i>
                        </button>
                        <button type="button" class="btn btn-light" onclick="ubahTipeGrafik('bar')">
                            <i class="fas fa-chart-bar"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="chartPenanganan" style="height: 250px; width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <!-- Status Penanganan - TIDAK MEMANJANG KE BAWAH -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Status Penanganan
                    </h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    <!-- Small Donut Chart -->
                    <div style="height: 150px; margin-bottom: 15px;">
                        <canvas id="chartStatus"></canvas>
                    </div>
                    
                    <!-- Status dalam bentuk badge horizontal -->
                    <div class="row text-center">
                        @foreach($statistik_status['labels'] as $index => $label)
                        <div class="col-6">
                            <div class="p-2">
                                <div class="d-inline-block rounded-circle mb-1" 
                                     style="width: 10px; height: 10px; background-color: {{ $statistik_status['warna'][$index] }};"></div>
                                <div class="small text-muted">{{ $label }}</div>
                                <div class="h5 mb-0">{{ $statistik_status['values'][$index] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Total -->
                    @php $total = array_sum($statistik_status['values']); @endphp
                    @if($total > 0)
                    <hr class="my-2">
                    <div class="text-center">
                        <small class="text-muted">Total: {{ $total }} penanganan</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Penanganan Aktif dan Riwayat (2 Kolom) -->
    <div class="row mb-4">
        <!-- Penanganan Aktif -->
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-tasks me-2"></i>Penanganan Aktif
                    </h6>
                    <span class="badge bg-light text-dark">{{ $penanganan_diproses }} aktif</span>
                </div>
                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                    @if($penanganan_aktif->count() > 0)
                        @foreach($penanganan_aktif as $penanganan)
                        <div class="border-bottom mb-2 pb-2">
                            <div class="d-flex justify-content-between">
                                <strong>{{ Str::limit($penanganan->laporan->judul, 30) }}</strong>
                                <span class="badge bg-primary">Diproses</span>
                            </div>
                            <div class="small text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i> {{ Str::limit($penanganan->laporan->lokasi, 20) }}
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>{{ $penanganan->created_at->diffForHumans() }}
                                </small>
                                <a href="{{ route('petugas.penanganan.show', $penanganan->id) }}" 
                                   class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                            <p class="text-muted mb-0">Tidak ada penanganan aktif</p>
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-white text-center p-2">
                    <a href="{{ route('petugas.penanganan.index') }}" class="small text-info">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Riwayat Penanganan -->
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-history me-2"></i>Riwayat Terbaru
                    </h6>
                    <span class="badge bg-light text-dark">{{ $penanganan_selesai }} selesai</span>
                </div>
                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                    @if($riwayat_penanganan->count() > 0)
                        @foreach($riwayat_penanganan as $riwayat)
                        <div class="border-bottom mb-2 pb-2">
                            <div class="d-flex justify-content-between">
                                <strong>{{ Str::limit($riwayat->laporan->judul, 30) }}</strong>
                                <span class="badge bg-success">Selesai</span>
                            </div>
                            <div class="small text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i> {{ Str::limit($riwayat->laporan->lokasi, 20) }}
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>{{ $riwayat->updated_at->format('d/m/Y') }}
                                </small>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-clock fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada riwayat</p>
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-white text-center p-2">
                    <a href="{{ route('petugas.penanganan.index') }}" class="small text-success">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 4: Laporan Masuk (Tabel) -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>Laporan Menunggu Penanganan
                    </h6>
                    <a href="{{ route('petugas.laporan.index') }}" class="btn btn-sm btn-light">
                        <i class="fas fa-list me-1"></i>Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Lokasi</th>
                                    <th>Pelapor</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($laporan_terbaru as $index => $laporan)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ Str::limit($laporan->judul, 30) }}</td>
                                    <td>{{ Str::limit($laporan->lokasi, 20) }}</td>
                                    <td>{{ $laporan->user->name }}</td>
                                    <td>{{ $laporan->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('petugas.penanganan.create', $laporan->id) }}" 
                                           class="btn btn-sm btn-success">
                                            <i class="fas fa-play me-1"></i>Proses
                                        </a>
                                        <a href="{{ route('petugas.laporan.show', $laporan->id) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-3">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Tidak ada laporan menunggu
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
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
    .bg-primary {
        background: linear-gradient(135deg, #007bff, #0056b3) !important;
    }
    .bg-info {
        background: linear-gradient(135deg, #17a2b8, #0d8ca0) !important;
    }
    .bg-success {
        background: linear-gradient(135deg, #28a745, #1e7e34) !important;
    }
    .bg-warning {
        background: linear-gradient(135deg, #ffc107, #d39e00) !important;
    }
    .table td, .table th {
        vertical-align: middle;
        padding: 0.75rem;
    }
    .btn-group .btn.active {
        background-color: #17a2b8;
        color: white;
        border-color: #17a2b8;
    }
    /* Custom scrollbar */
    .card-body::-webkit-scrollbar {
        width: 5px;
    }
    .card-body::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .card-body::-webkit-scrollbar-thumb {
        background: #17a2b8;
        border-radius: 5px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var chartPenanganan, chartStatus;

    $(document).ready(function() {
        initCharts();
        
        // Auto refresh setiap 30 detik
        setInterval(function() {
            refreshRealtimeData();
        }, 30000);
    });

    function initCharts() {
        // Chart Penanganan per Bulan
        var ctxPenanganan = document.getElementById('chartPenanganan').getContext('2d');
        chartPenanganan = new Chart(ctxPenanganan, {
            type: 'line',
            data: {
                labels: {!! json_encode($penanganan_per_bulan['labels']) !!},
                datasets: [{
                    label: 'Jumlah Penanganan',
                    data: {!! json_encode($penanganan_per_bulan['values']) !!},
                    backgroundColor: 'rgba(23, 162, 184, 0.2)',
                    borderColor: '#17a2b8',
                    borderWidth: 2,
                    pointBackgroundColor: '#17a2b8',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        stepSize: 1,
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });

        // Chart Status - Donut kecil
        var ctxStatus = document.getElementById('chartStatus').getContext('2d');
        chartStatus = new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($statistik_status['labels']) !!},
                datasets: [{
                    data: {!! json_encode($statistik_status['values']) !!},
                    backgroundColor: {!! json_encode($statistik_status['warna']) !!},
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: true }
                },
                cutout: '70%'
            }
        });
    }

    function ubahTipeGrafik(tipe) {
        chartPenanganan.destroy();
        var ctx = document.getElementById('chartPenanganan').getContext('2d');
        chartPenanganan = new Chart(ctx, {
            type: tipe,
            data: {
                labels: {!! json_encode($penanganan_per_bulan['labels']) !!},
                datasets: [{
                    label: 'Jumlah Penanganan',
                    data: {!! json_encode($penanganan_per_bulan['values']) !!},
                    backgroundColor: tipe === 'bar' ? '#17a2b8' : 'rgba(23, 162, 184, 0.2)',
                    borderColor: '#17a2b8',
                    borderWidth: 2,
                    pointBackgroundColor: '#17a2b8',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 3,
                    tension: 0.3,
                    fill: tipe === 'line'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, stepSize: 1 } }
            }
        });
        
        $('.btn-group .btn').removeClass('active');
        $(event.target).addClass('active');
    }

    function refreshData() {
        location.reload();
    }

    function refreshRealtimeData() {
        $.ajax({
            url: '{{ route("petugas.dashboard.realtime") }}',
            method: 'GET',
            success: function(response) {
                if (response.notifikasi_baru > 0) {
                    $('#notifikasiBadge').text(response.notifikasi_baru).show();
                } else {
                    $('#notifikasiBadge').hide();
                }
            },
            error: function(xhr) {
                console.log('Error:', xhr);
            }
        });
    }
</script>
@endpush