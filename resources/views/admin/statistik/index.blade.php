@extends('layouts.app')

@section('title', 'Statistik & Analisis — SIPEDULI')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
    --primary:#10b981;--primary-dark:#059669;--secondary:#6366f1;
    --accent:#f59e0b;--danger:#ef4444;--info:#3b82f6;--purple:#8b5cf6;
    --dark:#1e293b;--surface:#ffffff;--surface-2:#f8fafc;
    --border:#e2e8f0;--text:#1e293b;--muted:#64748b;
    --gradient-main:linear-gradient(135deg,#6366f1 0%,#10b981 100%);
    --shadow-sm:0 1px 3px rgba(0,0,0,0.08);
    --shadow-md:0 4px 16px rgba(0,0,0,0.08);
    --shadow-lg:0 8px 32px rgba(0,0,0,0.10);
    --radius:16px;
}
*{box-sizing:border-box;}
body{font-family:'Inter',sans-serif;background:var(--surface-2);color:var(--text);}

/* WRAP */
.stat-wrap{padding:clamp(1rem,3vw,1.75rem);max-width:1600px;}

/* PAGE HEADER */
.page-header{
    background:var(--gradient-main);border-radius:var(--radius);
    padding:clamp(1.25rem,4vw,2rem);margin-bottom:1.5rem;
    position:relative;overflow:hidden;
    display:flex;align-items:center;justify-content:space-between;
    flex-wrap:wrap;gap:1rem;
}
.page-header::before{
    content:'';position:absolute;inset:0;
    background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 160'%3E%3Cpath fill='%23ffffff' fill-opacity='0.06' d='M0,60 C150,100 300,20 450,60 C525,80 565,50 600,40 L600,160 L0,160Z'/%3E%3C/svg%3E") no-repeat bottom;background-size:cover;
}
.ph-left{position:relative;z-index:1;}
.ph-eyebrow{font-size:clamp(0.7rem,2vw,0.78rem);font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,0.65);margin-bottom:0.3rem;}
.ph-title{font-size:clamp(1.3rem,4vw,1.75rem);font-weight:800;color:#fff;letter-spacing:-0.5px;margin:0;line-height:1.2;display:flex;align-items:center;gap:0.6rem;}
.ph-title i{opacity:0.85;font-size:1.1rem;}
.ph-right{position:relative;z-index:1;display:flex;gap:0.6rem;flex-wrap:wrap;}
.btn-ph{display:inline-flex;align-items:center;gap:0.4rem;padding:0.5rem 1.1rem;border-radius:50px;font-size:0.82rem;font-weight:600;border:none;cursor:pointer;transition:all 0.2s;text-decoration:none;white-space:nowrap;}
.btn-ph-refresh{background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.3);color:#fff;}
.btn-ph-refresh:hover{background:rgba(255,255,255,0.28);color:#fff;}
.btn-ph-export{background:#fff;color:var(--primary-dark);position:relative;}
.btn-ph-export:hover{background:rgba(255,255,255,0.9);transform:translateY(-1px);color:var(--primary-dark);}
/* export dropdown */
.export-dropdown{
    position:absolute;top:calc(100% + 8px);right:0;
    background:#fff;border-radius:12px;
    box-shadow:0 8px 30px rgba(0,0,0,0.14);
    border:1px solid var(--border);min-width:160px;
    display:none;z-index:200;overflow:hidden;
}
.export-dropdown.open{display:block;animation:dd-in 0.18s ease;}
@keyframes dd-in{from{opacity:0;transform:translateY(-6px);}to{opacity:1;transform:translateY(0);}}
.exp-item{display:flex;align-items:center;gap:0.65rem;padding:0.7rem 1rem;font-size:0.84rem;font-weight:500;color:var(--dark);text-decoration:none;transition:background 0.15s;}
.exp-item:hover{background:var(--surface-2);}
.exp-item i.red{color:#ef4444;}.exp-item i.green{color:#10b981;}

/* STATS GRID */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;}
.stat-card{
    background:var(--surface);border-radius:var(--radius);
    padding:clamp(1rem,3vw,1.4rem);border:1px solid var(--border);
    box-shadow:var(--shadow-sm);transition:all 0.25s;
    position:relative;overflow:hidden;display:flex;flex-direction:column;gap:0.75rem;
}
.stat-card::before{content:'';position:absolute;top:0;left:0;width:100%;height:3px;border-radius:var(--radius) var(--radius) 0 0;}
.sc-1::before{background:var(--secondary);}
.sc-2::before{background:var(--primary);}
.sc-3::before{background:var(--info);}
.sc-4::before{background:var(--accent);}
.stat-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg);border-color:transparent;}
.stat-card-top{display:flex;align-items:flex-start;justify-content:space-between;}
.stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}
.sc-1 .stat-icon{background:rgba(99,102,241,0.1);color:var(--secondary);}
.sc-2 .stat-icon{background:rgba(16,185,129,0.1);color:var(--primary);}
.sc-3 .stat-icon{background:rgba(59,130,246,0.1);color:var(--info);}
.sc-4 .stat-icon{background:rgba(245,158,11,0.1);color:var(--accent);}
.stat-trend{font-size:0.68rem;font-weight:600;padding:0.18rem 0.5rem;border-radius:50px;display:flex;align-items:center;gap:0.2rem;}
.trend-up{background:rgba(16,185,129,0.1);color:var(--primary);}
.stat-label{font-size:0.7rem;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;color:var(--muted);margin-bottom:0.2rem;}
.stat-value{font-size:clamp(1.5rem,3.5vw,2rem);font-weight:800;color:var(--dark);line-height:1;letter-spacing:-1px;}
.stat-sub{font-size:0.72rem;color:var(--muted);margin-top:0.15rem;}

/* FILTER BAR */
.filter-bar{
    background:var(--surface);border-radius:var(--radius);
    border:1px solid var(--border);box-shadow:var(--shadow-sm);
    padding:clamp(0.875rem,2.5vw,1.1rem) clamp(1rem,3vw,1.5rem);
    margin-bottom:1.5rem;
    display:flex;align-items:center;gap:1rem;flex-wrap:wrap;
}
.filter-label{font-size:0.8rem;font-weight:700;color:var(--dark);white-space:nowrap;}
.filter-select{
    border:1.5px solid var(--border);border-radius:10px;
    padding:0.5rem 2rem 0.5rem 0.875rem;
    font-family:'Inter',sans-serif;font-size:0.85rem;
    color:var(--dark);background:var(--surface-2);
    outline:none;cursor:pointer;transition:border 0.2s;
    appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat:no-repeat;background-position:right 0.7rem center;
}
.filter-select:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(16,185,129,0.1);}
.btn-filter{display:inline-flex;align-items:center;gap:0.4rem;padding:0.5rem 1.1rem;border-radius:50px;background:var(--gradient-main);color:#fff;border:none;font-size:0.82rem;font-weight:600;cursor:pointer;transition:all 0.2s;}
.btn-filter:hover{opacity:0.9;transform:translateY(-1px);}
.filter-bar-right{margin-left:auto;display:flex;align-items:center;gap:0.5rem;}
.filter-info{font-size:0.78rem;color:var(--muted);display:flex;align-items:center;gap:0.4rem;}

/* SECTION GRIDS */
.grid-8-4{display:grid;grid-template-columns:2fr 1fr;gap:1rem;margin-bottom:1rem;}
.grid-6-6{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;}

/* DASH CARD */
.dash-card{background:var(--surface);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden;display:flex;flex-direction:column;}
.dash-card-head{padding:clamp(0.875rem,2.5vw,1.1rem) clamp(1rem,3vw,1.5rem);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.5rem;flex-shrink:0;}
.dash-card-title{font-size:clamp(0.82rem,2vw,0.9rem);font-weight:700;color:var(--dark);display:flex;align-items:center;gap:0.5rem;margin:0;}
.dash-card-title i{color:var(--primary);font-size:0.85rem;}
.dash-card-body{padding:clamp(0.875rem,2.5vw,1.25rem) clamp(1rem,3vw,1.5rem);flex:1;}

/* CHART TOGGLE */
.chart-toggle{display:flex;gap:2px;background:var(--surface-2);border-radius:8px;padding:2px;}
.chart-toggle-btn{width:30px;height:28px;background:none;border:none;border-radius:6px;cursor:pointer;color:var(--muted);font-size:0.75rem;transition:all 0.2s;display:flex;align-items:center;justify-content:center;}
.chart-toggle-btn.active{background:#fff;color:var(--primary);box-shadow:var(--shadow-sm);}

/* CHART CONTAINERS */
.chart-wrap{position:relative;height:clamp(200px,25vw,300px);width:100%;}
.chart-wrap-md{position:relative;height:clamp(180px,22vw,260px);width:100%;}
.chart-wrap-sm{position:relative;height:clamp(120px,15vw,160px);width:100%;}

/* STATUS LEGEND */
.status-legend{margin-top:1rem;display:flex;flex-direction:column;gap:0.5rem;}
.sli{display:flex;align-items:center;justify-content:space-between;font-size:clamp(0.75rem,1.8vw,0.82rem);}
.sli-l{display:flex;align-items:center;gap:0.5rem;}
.sli-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;}
.sli-name{color:var(--muted);}
.sli-right{display:flex;align-items:center;gap:0.5rem;}
.sli-val{font-weight:700;color:var(--dark);}
.sli-pct{font-size:0.68rem;color:var(--muted);}

/* WAKTU CARDS */
.waktu-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:0.75rem;margin-bottom:1rem;}
.waktu-card{border-radius:12px;padding:clamp(0.875rem,2.5vw,1.1rem);text-align:center;}
.waktu-card.wc-avg{background:linear-gradient(135deg,#10b981,#059669);color:#fff;}
.waktu-card.wc-fast{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;}
.waktu-card.wc-slow{background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;}
.wc-val{font-size:clamp(1.5rem,4vw,2rem);font-weight:800;line-height:1;}
.wc-unit{font-size:0.7rem;opacity:0.8;font-weight:500;}
.wc-label{font-size:clamp(0.68rem,1.5vw,0.75rem);opacity:0.85;margin-top:0.2rem;}

/* PERIOD MINI CARDS */
.period-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:0.875rem;margin-bottom:1rem;}
.period-card{background:var(--surface);border-radius:12px;border:1px solid var(--border);padding:clamp(0.875rem,2.5vw,1.1rem);text-align:center;box-shadow:var(--shadow-sm);transition:all 0.2s;}
.period-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-md);}
.period-val{font-size:clamp(1.3rem,3.5vw,1.75rem);font-weight:800;color:var(--dark);letter-spacing:-0.5px;line-height:1;}
.period-label{font-size:0.72rem;color:var(--muted);font-weight:500;margin-top:0.25rem;}
.period-icon{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:0.85rem;margin:0 auto 0.5rem;}

/* TABLE */
.dash-table{width:100%;border-collapse:collapse;}
.dash-table thead th{padding:0.65rem 0.875rem;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--muted);background:var(--surface-2);border-bottom:1px solid var(--border);white-space:nowrap;}
.dash-table tbody td{padding:0.7rem 0.875rem;font-size:clamp(0.78rem,1.8vw,0.84rem);color:var(--text);border-bottom:1px solid #f8fafc;vertical-align:middle;}
.dash-table tbody tr:last-child td{border-bottom:none;}
.dash-table tbody tr:hover td{background:var(--surface-2);}
.table-num{font-size:0.72rem;font-weight:700;color:var(--muted);}
.user-chip{display:flex;align-items:center;gap:0.5rem;}
.user-initials{width:28px;height:28px;border-radius:8px;background:var(--gradient-main);display:flex;align-items:center;justify-content:center;font-size:0.65rem;font-weight:800;color:#fff;flex-shrink:0;}
.count-pill{display:inline-flex;align-items:center;justify-content:center;min-width:24px;height:24px;padding:0 6px;border-radius:6px;font-size:0.72rem;font-weight:700;}
.cp-green{background:rgba(16,185,129,0.1);color:var(--primary);}
.cp-blue{background:rgba(59,130,246,0.1);color:var(--info);}
.cp-gray{background:rgba(100,116,139,0.1);color:var(--muted);}
.perf-bar{height:5px;background:#f1f5f9;border-radius:3px;overflow:hidden;margin-top:4px;}
.perf-bar-fill{height:100%;border-radius:3px;background:var(--gradient-main);transition:width 0.8s ease;}
.rank-badge{display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:50%;font-size:0.65rem;font-weight:800;}
.rank-1{background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;}
.rank-2{background:linear-gradient(135deg,#94a3b8,#64748b);color:#fff;}
.rank-3{background:linear-gradient(135deg,#cd7c4b,#a3591e);color:#fff;}
.rank-n{background:var(--surface-2);color:var(--muted);}
.empty-state{text-align:center;padding:2rem;color:var(--muted);font-size:0.875rem;}
.empty-state i{font-size:2rem;color:var(--border);display:block;margin-bottom:0.5rem;}
.refresh-spin{animation:spin 1s linear infinite;}
@keyframes spin{to{transform:rotate(360deg);}}
.link-muted{font-size:0.75rem;color:var(--primary);text-decoration:none;font-weight:600;display:inline-flex;align-items:center;gap:0.2rem;}
.link-muted:hover{text-decoration:underline;}
.section-gap{margin-bottom:1rem;}

/* RESPONSIVE */
@media(max-width:1200px){
    .stats-grid{grid-template-columns:repeat(2,1fr);}
    .grid-8-4{grid-template-columns:1fr 1fr;}
    .period-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:900px){
    .grid-8-4,.grid-6-6{grid-template-columns:1fr;}
}
@media(max-width:576px){
    .stats-grid{grid-template-columns:1fr 1fr;gap:0.75rem;}
    .stat-wrap{padding:0.875rem;}
    .waktu-grid{grid-template-columns:repeat(3,1fr);gap:0.5rem;}
    .period-grid{grid-template-columns:repeat(2,1fr);}
    .page-header{flex-direction:column;align-items:flex-start;}
    .filter-bar{flex-direction:column;align-items:flex-start;}
    .filter-bar-right{margin-left:0;}
}
@media(max-width:400px){
    .stats-grid{grid-template-columns:1fr;}
    .waktu-grid{grid-template-columns:1fr;}
    .period-grid{grid-template-columns:1fr 1fr;}
}

/* ANIMATIONS */
.stat-card{animation:fade-up 0.4s ease both;}
.stat-card:nth-child(1){animation-delay:0.05s;}
.stat-card:nth-child(2){animation-delay:0.10s;}
.stat-card:nth-child(3){animation-delay:0.15s;}
.stat-card:nth-child(4){animation-delay:0.20s;}
.dash-card{animation:fade-up 0.5s ease both;animation-delay:0.15s;}
.period-card{animation:fade-up 0.4s ease both;}
.period-card:nth-child(1){animation-delay:0.05s;}
.period-card:nth-child(2){animation-delay:0.10s;}
.period-card:nth-child(3){animation-delay:0.15s;}
.period-card:nth-child(4){animation-delay:0.20s;}
@keyframes fade-up{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
</style>
@endpush

@section('content')
<div class="stat-wrap">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div class="ph-left">
            <div class="ph-eyebrow">Admin Panel</div>
            <h1 class="ph-title">
                <i class="fas fa-chart-pie"></i>
                Statistik &amp; Analisis
            </h1>
        </div>
        <div class="ph-right">
            <button class="btn-ph btn-ph-refresh" onclick="refreshPage()">
                <i class="fas fa-sync-alt" id="refreshIcon"></i>
                <span class="d-none d-sm-inline">Refresh</span>
            </button>
        </div>
    </div>

    {{-- STATS CARDS --}}
    <div class="stats-grid">
        <div class="stat-card sc-1">
            <div class="stat-card-top">
                <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
                <span class="stat-trend trend-up"><i class="fas fa-arrow-up"></i> {{ $laporan_hari_ini }} hari ini</span>
            </div>
            <div>
                <div class="stat-label">Total Laporan</div>
                <div class="stat-value" data-count="{{ $total_laporan }}">0</div>
                <div class="stat-sub">Seluruh laporan masuk</div>
            </div>
        </div>
        <div class="stat-card sc-2">
            <div class="stat-card-top">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
            </div>
            <div>
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value" data-count="{{ $total_user }}">0</div>
                <div class="stat-sub">{{ $total_masyarakat }} masyarakat · {{ $total_petugas }} petugas</div>
            </div>
        </div>
        <div class="stat-card sc-3">
            <div class="stat-card-top">
                <div class="stat-icon"><i class="fas fa-spinner"></i></div>
            </div>
            <div>
                <div class="stat-label">Sedang Diproses</div>
                <div class="stat-value" data-count="{{ $laporan_diverifikasi + $laporan_diproses }}">0</div>
                <div class="stat-sub">{{ $laporan_diverifikasi }} terverifikasi · {{ $laporan_diproses }} diproses</div>
            </div>
        </div>
        <div class="stat-card sc-4">
            <div class="stat-card-top">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            </div>
            <div>
                <div class="stat-label">Selesai Ditangani</div>
                <div class="stat-value" data-count="{{ $laporan_selesai }}">0</div>
                <div class="stat-sub">Rata-rata {{ $waktu_penanganan['rata_rata'] }} hari/laporan</div>
            </div>
        </div>
    </div>

    {{-- FILTER BAR --}}
    <div class="filter-bar">
        <span class="filter-label"><i class="fas fa-filter me-1" style="color:var(--primary);"></i>Filter Tahun:</span>
        <select class="filter-select" id="filterTahun">
            @for($tahun = date('Y'); $tahun >= date('Y')-3; $tahun--)
                <option value="{{ $tahun }}" {{ $tahun == date('Y') ? 'selected' : '' }}>{{ $tahun }}</option>
            @endfor
        </select>
        <button class="btn-filter" onclick="filterByTahun()">
            <i class="fas fa-check"></i> Terapkan
        </button>
        <div class="filter-bar-right">
            <div class="filter-info">
                <i class="fas fa-circle" style="font-size:6px;color:var(--primary);"></i>
                Data diperbarui: <span id="lastUpdate">—</span>
            </div>
        </div>
    </div>

    {{-- CHARTS ROW 1: Line + Donut --}}
    <div class="grid-8-4 section-gap">

        <div class="dash-card">
            <div class="dash-card-head">
                <h6 class="dash-card-title"><i class="fas fa-chart-line"></i> Laporan per Bulan <span id="tahunLabel">{{ date('Y') }}</span></h6>
                <div class="chart-toggle" id="chartToggle">
                    <button class="chart-toggle-btn active" onclick="ubahTipeGrafik('line',this)" title="Line"><i class="fas fa-chart-line"></i></button>
                    <button class="chart-toggle-btn" onclick="ubahTipeGrafik('bar',this)" title="Bar"><i class="fas fa-chart-bar"></i></button>
                </div>
            </div>
            <div class="dash-card-body">
                <div class="chart-wrap"><canvas id="chartPerBulan"></canvas></div>
            </div>
        </div>

        <div class="dash-card">
            <div class="dash-card-head">
                <h6 class="dash-card-title"><i class="fas fa-chart-pie"></i> Status Laporan</h6>
            </div>
            <div class="dash-card-body">
                <div class="chart-wrap-md"><canvas id="chartStatus"></canvas></div>
                <div class="status-legend">
                    @foreach($laporan_per_status['labels'] as $index => $label)
                    <div class="sli">
                        <div class="sli-l">
                            <div class="sli-dot" style="background:{{ $laporan_per_status['warna'][$index] }};"></div>
                            <span class="sli-name">{{ $label }}</span>
                        </div>
                        <div class="sli-right">
                            <span class="sli-val">{{ $laporan_per_status['values'][$index] }}</span>
                            @if($total_laporan > 0)
                                <span class="sli-pct">({{ round(($laporan_per_status['values'][$index]/$total_laporan)*100,1) }}%)</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    {{-- CHARTS ROW 2: Lokasi + Waktu Penanganan --}}
    <div class="grid-6-6 section-gap">

        <div class="dash-card">
            <div class="dash-card-head">
                <h6 class="dash-card-title"><i class="fas fa-map-marker-alt"></i> Top 10 Lokasi Sampah Ilegal</h6>
                <a href="{{ route('admin.map.index') }}" class="link-muted">Lihat Peta <i class="fas fa-arrow-right" style="font-size:0.6rem;"></i></a>
            </div>
            <div class="dash-card-body">
                <div class="chart-wrap"><canvas id="chartLokasi"></canvas></div>
            </div>
        </div>

        <div class="dash-card">
            <div class="dash-card-head">
                <h6 class="dash-card-title"><i class="fas fa-clock"></i> Waktu Penanganan Laporan</h6>
            </div>
            <div class="dash-card-body">
                <div class="waktu-grid">
                    <div class="waktu-card wc-avg">
                        <div class="wc-val">{{ $waktu_penanganan['rata_rata'] }}</div>
                        <div class="wc-unit">hari</div>
                        <div class="wc-label">Rata-rata</div>
                    </div>
                    <div class="waktu-card wc-fast">
                        <div class="wc-val">{{ $waktu_penanganan['tercepat'] }}</div>
                        <div class="wc-unit">hari</div>
                        <div class="wc-label">Tercepat</div>
                    </div>
                    <div class="waktu-card wc-slow">
                        <div class="wc-val">{{ $waktu_penanganan['terlama'] }}</div>
                        <div class="wc-unit">hari</div>
                        <div class="wc-label">Terlama</div>
                    </div>
                </div>
                <div class="chart-wrap-sm"><canvas id="chartWaktu"></canvas></div>
            </div>
        </div>

    </div>

    {{-- TABLES ROW --}}
    <div class="grid-6-6 section-gap">

        {{-- Aktivitas Petugas --}}
        <div class="dash-card">
            <div class="dash-card-head">
                <h6 class="dash-card-title"><i class="fas fa-tasks"></i> Aktivitas Petugas</h6>
            </div>
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Petugas</th>
                            <th style="text-align:center;">Total</th>
                            <th style="text-align:center;">Proses</th>
                            <th style="text-align:center;">Selesai</th>
                            <th>Kinerja</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aktivitas_petugas as $i => $petugas)
                        <tr>
                            <td>
                                <span class="rank-badge {{ $i==0 ? 'rank-1' : ($i==1 ? 'rank-2' : ($i==2 ? 'rank-3' : 'rank-n')) }}">{{ $i+1 }}</span>
                            </td>
                            <td>
                                <div class="user-chip">
                                    <div class="user-initials">{{ strtoupper(substr($petugas->name,0,2)) }}</div>
                                    <span style="font-size:0.83rem;font-weight:500;">{{ Str::limit($petugas->name,18) }}</span>
                                </div>
                            </td>
                            <td style="text-align:center;"><span class="count-pill cp-gray">{{ $petugas->total_penanganan }}</span></td>
                            <td style="text-align:center;"><span class="count-pill cp-blue">{{ $petugas->diproses }}</span></td>
                            <td style="text-align:center;"><span class="count-pill cp-green">{{ $petugas->selesai }}</span></td>
                            <td style="min-width:80px;">
                                @php $pct = $petugas->total_penanganan > 0 ? round(($petugas->selesai/$petugas->total_penanganan)*100) : 0; @endphp
                                <div style="font-size:0.7rem;font-weight:700;color:var(--primary);margin-bottom:3px;">{{ $pct }}%</div>
                                <div class="perf-bar"><div class="perf-bar-fill" style="width:{{ $pct }}%;"></div></div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6"><div class="empty-state"><i class="fas fa-hard-hat"></i>Belum ada data petugas</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Top 10 Pelapor --}}
        <div class="dash-card">
            <div class="dash-card-head">
                <h6 class="dash-card-title"><i class="fas fa-star"></i> Top 10 Pelapor Aktif</h6>
            </div>
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Pelapor</th>
                            <th>Email</th>
                            <th style="text-align:center;">Laporan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($top_pelapor as $i => $pelapor)
                        <tr>
                            <td>
                                <span class="rank-badge {{ $i==0 ? 'rank-1' : ($i==1 ? 'rank-2' : ($i==2 ? 'rank-3' : 'rank-n')) }}">{{ $i+1 }}</span>
                            </td>
                            <td>
                                <div class="user-chip">
                                    <div class="user-initials">{{ strtoupper(substr($pelapor->name,0,2)) }}</div>
                                    <span style="font-size:0.83rem;font-weight:500;">{{ Str::limit($pelapor->name,18) }}</span>
                                </div>
                            </td>
                            <td style="font-size:0.78rem;color:var(--muted);">{{ Str::limit($pelapor->email,22) }}</td>
                            <td style="text-align:center;"><span class="count-pill cp-green">{{ $pelapor->laporans_count }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4"><div class="empty-state"><i class="fas fa-users"></i>Belum ada data pelapor</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- PERIOD INFO CARDS --}}
    <div class="period-grid section-gap">
        <div class="period-card">
            <div class="period-icon" style="background:rgba(99,102,241,0.1);color:var(--secondary);"><i class="fas fa-calendar-day"></i></div>
            <div class="period-val" data-count="{{ $laporan_hari_ini }}">0</div>
            <div class="period-label">Laporan Hari Ini</div>
        </div>
        <div class="period-card">
            <div class="period-icon" style="background:rgba(16,185,129,0.1);color:var(--primary);"><i class="fas fa-calendar-week"></i></div>
            <div class="period-val" data-count="{{ $laporan_minggu_ini }}">0</div>
            <div class="period-label">Laporan Minggu Ini</div>
        </div>
        <div class="period-card">
            <div class="period-icon" style="background:rgba(245,158,11,0.1);color:var(--accent);"><i class="fas fa-calendar-alt"></i></div>
            <div class="period-val" data-count="{{ $laporan_bulan_ini }}">0</div>
            <div class="period-label">Laporan Bulan Ini</div>
        </div>
        <div class="period-card">
            <div class="period-icon" style="background:rgba(59,130,246,0.1);color:var(--info);"><i class="fas fa-calendar"></i></div>
            <div class="period-val" data-count="{{ $laporan_tahun_ini }}">0</div>
            <div class="period-label">Laporan Tahun Ini</div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
/* ── DATA ── */
const DATA = {
    bulanLabels : @json($laporan_per_bulan['labels']),
    bulanValues : @json($laporan_per_bulan['values']),
    statusLabels: @json($laporan_per_status['labels']),
    statusValues: @json($laporan_per_status['values']),
    statusWarna : @json($laporan_per_status['warna']),
    lokasiLabels: @json($laporan_per_kecamatan->pluck('lokasi')),
    lokasiValues: @json($laporan_per_kecamatan->pluck('total')),
    waktu: {
        avg : {{ $waktu_penanganan['rata_rata'] }},
        fast: {{ $waktu_penanganan['tercepat'] }},
        slow: {{ $waktu_penanganan['terlama'] }},
    }
};

/* ── COUNT-UP ── */
document.querySelectorAll('[data-count]').forEach(function(el) {
    var obs = new IntersectionObserver(function(entries) {
        entries.forEach(function(e) {
            if (e.isIntersecting) {
                var target = parseInt(el.dataset.count), start = 0, inc = target / (1400 / 16);
                var t = setInterval(function() {
                    start += inc;
                    if (start >= target) { start = target; clearInterval(t); }
                    el.textContent = Math.floor(start).toLocaleString('id-ID');
                }, 16);
                obs.unobserve(el);
            }
        });
    }, { threshold: 0.5 });
    obs.observe(el);
});

/* ── LAST UPDATE TIMESTAMP ── */
(function() {
    var now = new Date();
    var pad = function(n) { return String(n).padStart(2,'0'); };
    document.getElementById('lastUpdate').textContent =
        pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());
})();

/* ── CHART DEFAULTS ── */
Chart.defaults.font.family = "'Inter', sans-serif";
Chart.defaults.font.size   = 12;

/* ── CHART PER BULAN ── */
var ctxBulan = document.getElementById('chartPerBulan').getContext('2d');
var gradBulan = ctxBulan.createLinearGradient(0, 0, 0, 300);
gradBulan.addColorStop(0, 'rgba(99,102,241,0.22)');
gradBulan.addColorStop(1, 'rgba(16,185,129,0.02)');

window.chartBulan = new Chart(ctxBulan, {
    type: 'line',
    data: {
        labels: DATA.bulanLabels,
        datasets: [{
            label: 'Laporan',
            data: DATA.bulanValues,
            backgroundColor: gradBulan,
            borderColor: '#6366f1',
            borderWidth: 2.5,
            fill: true,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#6366f1',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
            tension: 0.4
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { display: false },
            tooltip: { backgroundColor: '#1e293b', padding: 10, cornerRadius: 8, titleFont: { weight: '700' } }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { color: '#94a3b8' } },
            x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
        }
    }
});

/* ── CHART STATUS ── */
var ctxStatus = document.getElementById('chartStatus').getContext('2d');
window.chartStatus = new Chart(ctxStatus, {
    type: 'doughnut',
    data: {
        labels: DATA.statusLabels,
        datasets: [{ data: DATA.statusValues, backgroundColor: DATA.statusWarna, borderWidth: 0, hoverOffset: 6 }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e293b', padding: 10, cornerRadius: 8,
                callbacks: {
                    label: function(ctx) {
                        var total = ctx.dataset.data.reduce(function(a,b){return a+b;}, 0);
                        var pct = total > 0 ? ((ctx.raw / total) * 100).toFixed(1) : 0;
                        return ctx.label + ': ' + ctx.raw + ' (' + pct + '%)';
                    }
                }
            }
        },
        cutout: '65%'
    }
});

/* ── CHART LOKASI ── */
var ctxLokasi = document.getElementById('chartLokasi').getContext('2d');
window.chartLokasi = new Chart(ctxLokasi, {
    type: 'bar',
    data: {
        labels: DATA.lokasiLabels,
        datasets: [{
            label: 'Laporan',
            data: DATA.lokasiValues,
            backgroundColor: function(ctx) {
                var g = ctx.chart.ctx.createLinearGradient(0, 0, 300, 0);
                g.addColorStop(0, '#10b981'); g.addColorStop(1, '#6366f1');
                return g;
            },
            borderRadius: 6, borderSkipped: false
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        indexAxis: 'y',
        plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1e293b', padding: 10, cornerRadius: 8 } },
        scales: {
            x: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { color: '#94a3b8' } },
            y: { grid: { display: false }, ticks: { color: '#64748b', maxRotation: 0, font: { size: 11 } } }
        }
    }
});

/* ── CHART WAKTU ── */
var ctxWaktu = document.getElementById('chartWaktu').getContext('2d');
window.chartWaktu = new Chart(ctxWaktu, {
    type: 'bar',
    data: {
        labels: ['Rata-rata', 'Tercepat', 'Terlama'],
        datasets: [{
            data: [DATA.waktu.avg, DATA.waktu.fast, DATA.waktu.slow],
            backgroundColor: ['#10b981', '#3b82f6', '#f59e0b'],
            borderRadius: 6, borderSkipped: false
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1e293b', padding: 8, cornerRadius: 8, callbacks: { label: function(ctx){ return ctx.raw + ' hari'; } } } },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { color: '#94a3b8', font: { size: 10 } } },
            x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 10 } } }
        }
    }
});

/* ── SWITCH CHART TYPE ── */
function ubahTipeGrafik(type, btn) {
    document.querySelectorAll('#chartToggle .chart-toggle-btn').forEach(function(b){ b.classList.remove('active'); });
    btn.classList.add('active');
    var grad = ctxBulan.createLinearGradient(0, 0, 0, 300);
    if (type === 'line') {
        grad.addColorStop(0, 'rgba(99,102,241,0.22)');
        grad.addColorStop(1, 'rgba(16,185,129,0.02)');
    } else {
        grad.addColorStop(0, '#6366f1');
        grad.addColorStop(1, '#10b981');
    }
    window.chartBulan.destroy();
    window.chartBulan = new Chart(ctxBulan, {
        type: type,
        data: {
            labels: DATA.bulanLabels,
            datasets: [{
                label: 'Laporan', data: DATA.bulanValues,
                backgroundColor: grad,
                borderColor: '#6366f1',
                borderWidth: type === 'line' ? 2.5 : 0,
                fill: type === 'line',
                pointBackgroundColor: '#fff', pointBorderColor: '#6366f1',
                pointBorderWidth: 2, pointRadius: type === 'line' ? 5 : 0,
                tension: 0.4,
                borderRadius: type === 'bar' ? 6 : 0,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1e293b', padding: 10, cornerRadius: 8 } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { color: '#94a3b8' } },
                x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
            }
        }
    });
}

/* ── FILTER BY TAHUN ── */
function filterByTahun() {
    var tahun = document.getElementById('filterTahun').value;
    document.getElementById('tahunLabel').textContent = tahun;

    fetch('{{ route("admin.statistik.per-bulan") }}?tahun=' + tahun, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        var vals = data.map(function(item){ return item.total; });
        window.chartBulan.data.datasets[0].data = vals;
        window.chartBulan.update();
        // Update timestamp
        var now = new Date(), p = function(n){ return String(n).padStart(2,'0'); };
        document.getElementById('lastUpdate').textContent = p(now.getHours())+':'+p(now.getMinutes())+':'+p(now.getSeconds());
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon:'success', title:'Berhasil', text:'Data tahun '+tahun+' ditampilkan', timer:1500, showConfirmButton:false });
        }
    })
    .catch(function(){ console.warn('Gagal memuat data tahun '+tahun); });
}

/* ── EXPORT TOGGLE ── */
function toggleExport() {
    var menu = document.getElementById('exportMenu');
    menu.classList.toggle('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('#exportToggle') && !e.target.closest('#exportMenu')) {
        document.getElementById('exportMenu').classList.remove('open');
    }
});

/* ── REFRESH ── */
function refreshPage() {
    document.getElementById('refreshIcon').classList.add('refresh-spin');
    setTimeout(function(){ location.reload(); }, 400);
}

/* ── AUTO REALTIME 30s ── */
setInterval(function() {
    fetch('{{ route("admin.statistik.realtime") }}', {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(function(r){ return r.json(); })
    .then(function(data){ console.log('Realtime:', data); })
    .catch(function(){});
}, 30000);
</script>
@endpush