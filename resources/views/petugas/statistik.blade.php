@extends('layouts.app')

@section('title', 'Statistik Saya - SIPEDULI')

@section('content')
<div class="container-fluid px-4">

    {{-- ═══════════════════════════════════════════
         HEADER
    ═══════════════════════════════════════════ --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">
                <i class="fas fa-chart-line me-2 text-info"></i>
                Statistik Saya
            </h4>
            <small class="text-muted">Rekap kinerja penanganan laporan Anda</small>
        </div>
        <div class="d-flex gap-2 align-items-center">
            {{-- Filter Tahun --}}
            <form method="GET" action="{{ route('petugas.statistik') }}" class="d-flex gap-2 align-items-center">
                <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()" style="width:110px;">
                    @for($y = now()->year; $y >= now()->year - 4; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </form>
            <span class="text-muted d-none d-md-inline">
                <i class="fas fa-calendar me-1"></i>
                {{ Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </span>
            <button class="btn btn-sm btn-info text-white" onclick="window.print()">
                <i class="fas fa-print me-1"></i>Cetak
            </button>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 1 — KPI CARDS (5 CARD)
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-4">

        {{-- Total Ditangani --}}
        <div class="col-6 col-md-4 col-xl">
            <div class="stat-card stat-primary h-100">
                <div class="stat-icon"><i class="fas fa-list-alt"></i></div>
                <div class="stat-body">
                    <div class="stat-value" id="kpi-total">{{ $total_ditangani }}</div>
                    <div class="stat-label">Total Ditangani</div>
                    <div class="stat-sub">Sepanjang waktu</div>
                </div>
            </div>
        </div>

        {{-- Diproses --}}
        <div class="col-6 col-md-4 col-xl">
            <div class="stat-card stat-info h-100">
                <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                <div class="stat-body">
                    <div class="stat-value" id="kpi-diproses">{{ $penanganan_diproses }}</div>
                    <div class="stat-label">Sedang Diproses</div>
                    <div class="stat-sub">Penanganan aktif</div>
                </div>
            </div>
        </div>

        {{-- Selesai --}}
        <div class="col-6 col-md-4 col-xl">
            <div class="stat-card stat-success h-100">
                <div class="stat-icon"><i class="fas fa-check-double"></i></div>
                <div class="stat-body">
                    <div class="stat-value" id="kpi-selesai">{{ $penanganan_selesai }}</div>
                    <div class="stat-label">Selesai</div>
                    <div class="stat-sub">Berhasil ditutup</div>
                </div>
            </div>
        </div>

        {{-- Kinerja % --}}
        <div class="col-6 col-md-6 col-xl">
            <div class="stat-card stat-warning h-100">
                <div class="stat-icon"><i class="fas fa-trophy"></i></div>
                <div class="stat-body">
                    <div class="stat-value">{{ $persentase_berhasil }}%</div>
                    <div class="stat-label">Tingkat Keberhasilan</div>
                    <div class="progress mt-2" style="height:5px;background:rgba(255,255,255,0.3);">
                        <div class="progress-bar bg-white" style="width:{{ $persentase_berhasil }}%;"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rata-rata per Bulan --}}
        <div class="col-6 col-md-6 col-xl">
            <div class="stat-card stat-purple h-100">
                <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-body">
                    <div class="stat-value">{{ $rata_rata_per_bulan }}</div>
                    <div class="stat-label">Rata-rata/Bulan</div>
                    <div class="stat-sub">Tahun {{ $tahun }}</div>
                </div>
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════
         ROW 2 — GRAFIK UTAMA + DONUT
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-4">

        {{-- Grafik Penanganan per Bulan --}}
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-area me-2"></i>Penanganan per Bulan — {{ $tahun }}
                    </h6>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-light btn-chart-type active" data-type="bar">
                            <i class="fas fa-chart-bar"></i>
                        </button>
                        <button class="btn btn-light btn-chart-type" data-type="line">
                            <i class="fas fa-chart-line"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="chartBulanan" style="height:260px;width:100%;"></canvas>
                </div>
            </div>
        </div>

        {{-- Donut Status --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Distribusi Status</h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <div style="position:relative;width:170px;height:170px;">
                        <canvas id="chartDonut"></canvas>
                        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;pointer-events:none;">
                            <div style="font-size:1.6rem;font-weight:800;color:#1e293b;" id="donut-center-val">{{ $total_ditangani }}</div>
                            <div style="font-size:0.7rem;color:#64748b;font-weight:600;">TOTAL</div>
                        </div>
                    </div>
                    <div class="w-100 mt-3">
                        @foreach($statistik_status['labels'] as $i => $label)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="donut-legend-dot" style="background:{{ $statistik_status['warna'][$i] }};"></span>
                                <span class="small fw-500">{{ $label }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-700">{{ $statistik_status['values'][$i] }}</span>
                                <span class="badge rounded-pill" style="background:{{ $statistik_status['warna'][$i] }}20;color:{{ $statistik_status['warna'][$i] }};font-size:0.65rem;">
                                    @php
                                        $tot = array_sum($statistik_status['values']);
                                        echo $tot > 0 ? round($statistik_status['values'][$i] / $tot * 100) . '%' : '0%';
                                    @endphp
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 3 — TREN KUMULATIF + TABEL BULAN
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-4">

        {{-- Grafik Tren Kumulatif --}}
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i>Tren Kumulatif {{ $tahun }}</h6>
                </div>
                <div class="card-body">
                    <canvas id="chartKumulatif" style="height:220px;width:100%;"></canvas>
                </div>
            </div>
        </div>

        {{-- Tabel Ringkasan per Bulan --}}
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-table me-2"></i>Ringkasan per Bulan</h6>
                </div>
                <div class="card-body p-0" style="overflow-y:auto;max-height:290px;">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-3">Bulan</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-center pe-3">Bar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $maxVal = max($penanganan_per_bulan['values']) ?: 1; @endphp
                            @foreach($penanganan_per_bulan['labels'] as $i => $bln)
                            @php $val = $penanganan_per_bulan['values'][$i]; @endphp
                            <tr class="{{ $val > 0 ? '' : 'text-muted' }}">
                                <td class="ps-3 fw-500">{{ $bln }}</td>
                                <td class="text-center">
                                    @if($val > 0)
                                        <span class="badge bg-info text-white">{{ $val }}</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="pe-3">
                                    <div class="mini-bar-wrap">
                                        <div class="mini-bar" style="width:{{ round($val / $maxVal * 100) }}%;background:{{ $val > 0 ? '#17a2b8' : '#e2e8f0' }};"></div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 4 — RIWAYAT TABEL LENGKAP
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Penanganan Terakhir</h6>
                    <a href="{{ route('petugas.penanganan.index') }}" class="btn btn-sm btn-light">
                        <i class="fas fa-list me-1"></i>Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">#</th>
                                    <th>Judul Laporan</th>
                                    <th>Lokasi</th>
                                    <th class="text-center">Status</th>
                                    <th>Mulai</th>
                                    <th>Selesai</th>
                                    <th class="text-center pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayat_lengkap as $i => $item)
                                <tr>
                                    <td class="ps-3 text-muted">{{ $i + 1 }}</td>
                                    <td>
                                        <span class="fw-500">{{ Str::limit($item->laporan->judul ?? '-', 35) }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            {{ Str::limit($item->laporan->lokasi ?? '-', 25) }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        @if($item->status === 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-info">Diproses</span>
                                        @endif
                                    </td>
                                    <td><small>{{ $item->created_at->format('d/m/Y') }}</small></td>
                                    <td>
                                        <small>
                                            {{ $item->status === 'selesai' ? $item->updated_at->format('d/m/Y') : '—' }}
                                        </small>
                                    </td>
                                    <td class="text-center pe-3">
                                        <a href="{{ route('petugas.penanganan.show', $item->id) }}"
                                           class="btn btn-xs btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        Belum ada riwayat penanganan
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
/* ══════════════════════════════════
   STAT CARDS
══════════════════════════════════ */
.stat-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.1rem 1.25rem;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    color: #fff;
    transition: transform 0.2s, box-shadow 0.2s;
    overflow: hidden;
    position: relative;
}
.stat-card::after {
    content: '';
    position: absolute;
    top: -20px; right: -20px;
    width: 80px; height: 80px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
}
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 28px rgba(0,0,0,0.13); }

.stat-primary { background: linear-gradient(135deg, #007bff, #0056b3); }
.stat-info    { background: linear-gradient(135deg, #17a2b8, #0d8ca0); }
.stat-success { background: linear-gradient(135deg, #28a745, #1e7e34); }
.stat-warning { background: linear-gradient(135deg, #ffc107, #d39e00); }
.stat-purple  { background: linear-gradient(135deg, #6f42c1, #4e2d8f); }

.stat-icon {
    font-size: 2rem;
    opacity: 0.55;
    flex-shrink: 0;
    width: 44px;
    text-align: center;
}
.stat-value {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -1px;
}
.stat-label {
    font-size: 0.8rem;
    font-weight: 600;
    opacity: 0.9;
    margin-top: 2px;
}
.stat-sub {
    font-size: 0.7rem;
    opacity: 0.7;
    margin-top: 1px;
}

/* ══════════════════════════════════
   CARDS
══════════════════════════════════ */
.card {
    border: none;
    border-radius: 12px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 24px rgba(0,0,0,0.1) !important;
}
.card-header {
    border-radius: 12px 12px 0 0 !important;
    border-bottom: none;
    padding: 0.875rem 1.25rem;
}

/* ══════════════════════════════════
   DONUT LEGEND
══════════════════════════════════ */
.donut-legend-dot {
    display: inline-block;
    width: 10px; height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}

/* ══════════════════════════════════
   MINI BAR TABLE
══════════════════════════════════ */
.mini-bar-wrap {
    background: #f1f5f9;
    border-radius: 3px;
    height: 8px;
    overflow: hidden;
    width: 100%;
}
.mini-bar {
    height: 100%;
    border-radius: 3px;
    transition: width 0.6s ease;
}

/* ══════════════════════════════════
   MISC
══════════════════════════════════ */
.fw-500 { font-weight: 500; }
.fw-700 { font-weight: 700; }

.btn-xs {
    padding: 0.2rem 0.5rem;
    font-size: 0.75rem;
}

.table td, .table th {
    vertical-align: middle;
    padding: 0.65rem 0.75rem;
}

.btn-chart-type.active {
    background: #17a2b8;
    color: #fff;
    border-color: #17a2b8;
}

/* Progress bar di warning card */
.stat-warning .progress { background: rgba(255,255,255,0.3); }

/* Scrollbar custom */
::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-thumb { background: #17a2b8; border-radius: 5px; }
::-webkit-scrollbar-track { background: #f1f5f9; }

/* ══════════════════════════════════
   PRINT
══════════════════════════════════ */
@media print {
    .sip-nav, .btn, .card:hover { box-shadow: none !important; transform: none !important; }
    .btn { display: none !important; }
    body { font-size: 12px; }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
    /* ── Data dari controller ── */
    const labels   = {!! json_encode($penanganan_per_bulan['labels']) !!};
    const values   = {!! json_encode($penanganan_per_bulan['values']) !!};
    const donutLbl = {!! json_encode($statistik_status['labels']) !!};
    const donutVal = {!! json_encode($statistik_status['values']) !!};
    const donutClr = {!! json_encode($statistik_status['warna']) !!};

    /* ── Hitung kumulatif ── */
    const kumulatif = values.reduce((acc, v, i) => {
        acc.push((acc[i - 1] || 0) + v);
        return acc;
    }, []);

    /* ─── 1. Chart Bulanan (bar default) ─── */
    let currentType = 'bar';
    const ctxBulanan = document.getElementById('chartBulanan').getContext('2d');
    let chartBulanan = buatChartBulanan('bar');

    function buatChartBulanan(type) {
        if (window._chartBulanan) window._chartBulanan.destroy();
        window._chartBulanan = new Chart(ctxBulanan, {
            type: type,
            data: {
                labels: labels,
                datasets: [{
                    label: 'Penanganan',
                    data: values,
                    backgroundColor: type === 'bar'
                        ? values.map((v, i) => i === new Date().getMonth() ? '#17a2b8' : 'rgba(23,162,184,0.55)')
                        : 'rgba(23,162,184,0.15)',
                    borderColor: '#17a2b8',
                    borderWidth: type === 'line' ? 2 : 0,
                    borderRadius: type === 'bar' ? 6 : 0,
                    pointBackgroundColor: '#17a2b8',
                    pointRadius: 4,
                    tension: 0.35,
                    fill: type === 'line'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ` ${ctx.parsed.y} penanganan`
                        }
                    }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.04)' } },
                    x: { grid: { display: false } }
                }
            }
        });
        return window._chartBulanan;
    }

    /* Toggle chart type */
    document.querySelectorAll('.btn-chart-type').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.btn-chart-type').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            buatChartBulanan(this.dataset.type);
        });
    });

    /* ─── 2. Chart Donut ─── */
    new Chart(document.getElementById('chartDonut').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: donutLbl,
            datasets: [{
                data: donutVal,
                backgroundColor: donutClr,
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.label}: ${ctx.parsed} (${Math.round(ctx.parsed / donutVal.reduce((a,b)=>a+b,0)*100)||0}%)`
                    }
                }
            },
            cutout: '72%'
        }
    });

    /* ─── 3. Chart Kumulatif ─── */
    new Chart(document.getElementById('chartKumulatif').getContext('2d'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Kumulatif',
                data: kumulatif,
                backgroundColor: 'rgba(40,167,69,0.12)',
                borderColor: '#28a745',
                borderWidth: 2.5,
                pointBackgroundColor: '#28a745',
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ` Total s.d. ${ctx.label}: ${ctx.parsed.y}`
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.04)' } },
                x: { grid: { display: false } }
            }
        }
    });

})();
</script>
@endpush