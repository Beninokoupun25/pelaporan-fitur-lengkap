@extends('layouts.app')

@section('title', 'Dashboard Admin — SIPEDULI')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
    --primary:#10b981;--primary-dark:#059669;--secondary:#6366f1;
    --accent:#f59e0b;--danger:#ef4444;--info:#3b82f6;
    --dark:#1e293b;--surface:#ffffff;--surface-2:#f8fafc;
    --border:#e2e8f0;--text:#1e293b;--muted:#64748b;
    --gradient-main:linear-gradient(135deg,#6366f1 0%,#10b981 100%);
    --shadow-sm:0 1px 3px rgba(0,0,0,0.08);
    --shadow-md:0 4px 16px rgba(0,0,0,0.08);
    --shadow-lg:0 8px 32px rgba(0,0,0,0.1);
    --radius:16px;--radius-sm:10px;
}
body{font-family:'Inter',sans-serif;background:var(--surface-2);color:var(--text);}
.dash-wrap{padding:clamp(1rem,3vw,1.75rem);max-width:1600px;}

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
    background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 200'%3E%3Cpath fill='%23ffffff' fill-opacity='0.06' d='M0,80 C150,120 300,40 450,80 C525,100 565,70 600,60 L600,200 L0,200Z'/%3E%3C/svg%3E") no-repeat bottom;
    background-size:cover;
}
.ph-left{position:relative;z-index:1;}
.ph-greeting{font-size:clamp(0.75rem,2vw,0.85rem);color:rgba(255,255,255,0.75);font-weight:500;margin-bottom:0.25rem;}
.ph-title{font-size:clamp(1.3rem,4vw,1.75rem);font-weight:800;color:#fff;letter-spacing:-0.5px;margin:0;line-height:1.2;}
.ph-date{font-size:clamp(0.75rem,2vw,0.82rem);color:rgba(255,255,255,0.7);margin-top:0.35rem;display:flex;align-items:center;gap:0.4rem;}
.ph-right{position:relative;z-index:1;display:flex;gap:0.6rem;flex-wrap:wrap;}
.btn-ph{display:inline-flex;align-items:center;gap:0.4rem;padding:0.5rem 1.1rem;border-radius:50px;font-size:0.82rem;font-weight:600;border:none;cursor:pointer;transition:all 0.2s;text-decoration:none;white-space:nowrap;}
.btn-ph-refresh{background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.3);color:#fff;}
.btn-ph-refresh:hover{background:rgba(255,255,255,0.28);color:#fff;}
.btn-ph-laporan{background:#fff;color:var(--primary-dark);}
.btn-ph-laporan:hover{background:rgba(255,255,255,0.9);transform:translateY(-1px);color:var(--primary-dark);}

/* STATS GRID */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;}
.stat-card{
    background:var(--surface);border-radius:var(--radius);
    padding:clamp(1rem,3vw,1.5rem);border:1px solid var(--border);
    box-shadow:var(--shadow-sm);transition:all 0.25s;
    position:relative;overflow:hidden;
    display:flex;flex-direction:column;gap:0.875rem;
}
.stat-card::before{content:'';position:absolute;top:0;left:0;width:100%;height:3px;border-radius:var(--radius) var(--radius) 0 0;}
.sc-total::before{background:var(--secondary);}
.sc-pending::before{background:var(--accent);}
.sc-proses::before{background:var(--info);}
.sc-selesai::before{background:var(--primary);}
.sc-masyarakat::before{background:var(--muted);}
.sc-ditolak::before{background:var(--danger);}
.sc-petugas::before{background:#8b5cf6;}
.sc-notif::before{background:var(--accent);}
.stat-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg);border-color:transparent;}
.stat-card-top{display:flex;align-items:flex-start;justify-content:space-between;}
.stat-icon{width:clamp(40px,5vw,48px);height:clamp(40px,5vw,48px);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:clamp(1rem,2.5vw,1.2rem);flex-shrink:0;}
.sc-total .stat-icon{background:rgba(99,102,241,0.1);color:var(--secondary);}
.sc-pending .stat-icon{background:rgba(245,158,11,0.1);color:var(--accent);}
.sc-proses .stat-icon{background:rgba(59,130,246,0.1);color:var(--info);}
.sc-selesai .stat-icon{background:rgba(16,185,129,0.1);color:var(--primary);}
.sc-masyarakat .stat-icon{background:rgba(100,116,139,0.1);color:var(--muted);}
.sc-ditolak .stat-icon{background:rgba(239,68,68,0.1);color:var(--danger);}
.sc-petugas .stat-icon{background:rgba(139,92,246,0.1);color:#8b5cf6;}
.sc-notif .stat-icon{background:rgba(245,158,11,0.1);color:var(--accent);}
.stat-trend{font-size:0.7rem;font-weight:600;padding:0.2rem 0.5rem;border-radius:50px;display:flex;align-items:center;gap:0.2rem;}
.trend-up{background:rgba(16,185,129,0.1);color:var(--primary);}
.trend-down{background:rgba(239,68,68,0.1);color:var(--danger);}
.trend-flat{background:rgba(100,116,139,0.1);color:var(--muted);}
.stat-label{font-size:clamp(0.68rem,1.5vw,0.75rem);font-weight:600;letter-spacing:0.5px;text-transform:uppercase;color:var(--muted);margin-bottom:0.25rem;}
.stat-value{font-size:clamp(1.5rem,4vw,2rem);font-weight:800;color:var(--dark);line-height:1;letter-spacing:-1px;}
.stat-sub{font-size:clamp(0.68rem,1.5vw,0.75rem);color:var(--muted);margin-top:0.25rem;display:flex;align-items:center;gap:0.3rem;}
.stat-sub a{color:inherit;text-decoration:none;}
.stat-sub a:hover{color:var(--primary);text-decoration:underline;}

/* SECTION GRIDS */
.section-grid-main{display:grid;grid-template-columns:2fr 1fr;gap:1rem;margin-bottom:1rem;}
.section-grid-half{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;}

/* DASH CARD */
.dash-card{background:var(--surface);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden;height:100%;display:flex;flex-direction:column;}
.dash-card-head{padding:clamp(0.875rem,2.5vw,1.1rem) clamp(1rem,3vw,1.5rem);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.5rem;flex-shrink:0;}
.dash-card-title{font-size:clamp(0.82rem,2vw,0.9rem);font-weight:700;color:var(--dark);display:flex;align-items:center;gap:0.5rem;margin:0;}
.dash-card-title i{color:var(--primary);font-size:0.85rem;}
.dash-card-body{padding:clamp(0.875rem,2.5vw,1.25rem) clamp(1rem,3vw,1.5rem);flex:1;min-height:0;}

/* CHART TOGGLE */
.chart-toggle{display:flex;gap:2px;background:var(--surface-2);border-radius:8px;padding:2px;}
.chart-toggle-btn{width:30px;height:28px;background:none;border:none;border-radius:6px;cursor:pointer;color:var(--muted);font-size:0.75rem;transition:all 0.2s;display:flex;align-items:center;justify-content:center;}
.chart-toggle-btn.active{background:#fff;color:var(--primary);box-shadow:var(--shadow-sm);}

/* CHART CONTAINERS */
.chart-wrap{position:relative;height:clamp(200px,28vw,300px);width:100%;}
.chart-wrap-pie{position:relative;height:clamp(180px,22vw,230px);width:100%;}
.chart-wrap-bar{position:relative;height:clamp(180px,22vw,240px);width:100%;}

/* LEGEND */
.status-legend{margin-top:1rem;display:flex;flex-direction:column;gap:0.5rem;}
.status-legend-item{display:flex;align-items:center;justify-content:space-between;font-size:clamp(0.75rem,1.8vw,0.82rem);}
.sli-left{display:flex;align-items:center;gap:0.5rem;}
.sli-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;}
.sli-label{color:var(--muted);}
.sli-val{font-weight:700;color:var(--dark);}

/* TABLE */
.dash-table{width:100%;border-collapse:collapse;}
.dash-table thead th{padding:0.7rem 0.875rem;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--muted);background:var(--surface-2);border-bottom:1px solid var(--border);white-space:nowrap;}
.dash-table tbody td{padding:0.75rem 0.875rem;font-size:clamp(0.78rem,1.8vw,0.85rem);color:var(--text);border-bottom:1px solid #f8fafc;vertical-align:middle;}
.dash-table tbody tr:last-child td{border-bottom:none;}
.dash-table tbody tr:hover td{background:var(--surface-2);}

/* STATUS PILLS */
.status-pill{display:inline-flex;align-items:center;gap:0.3rem;font-size:0.7rem;font-weight:700;letter-spacing:0.2px;padding:0.25rem 0.65rem;border-radius:50px;white-space:nowrap;}
.sp-pending{background:rgba(245,158,11,0.12);color:#d97706;}
.sp-diverifikasi{background:rgba(59,130,246,0.12);color:#2563eb;}
.sp-diproses{background:rgba(99,102,241,0.12);color:#4f46e5;}
.sp-selesai{background:rgba(16,185,129,0.12);color:#059669;}
.sp-ditolak{background:rgba(239,68,68,0.12);color:#dc2626;}

/* MISC */
.btn-action{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;font-size:0.78rem;text-decoration:none;transition:all 0.15s;border:none;cursor:pointer;}
.btn-action-view{background:rgba(59,130,246,0.1);color:var(--info);}
.btn-action-view:hover{background:var(--info);color:#fff;}
.perf-bar{flex:1;height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;}
.perf-bar-fill{height:100%;border-radius:3px;background:var(--gradient-main);transition:width 0.8s ease;}
.user-chip{display:flex;align-items:center;gap:0.5rem;}
.user-initials{width:28px;height:28px;border-radius:8px;background:var(--gradient-main);display:flex;align-items:center;justify-content:center;font-size:0.65rem;font-weight:800;color:#fff;flex-shrink:0;}
.empty-state{text-align:center;padding:2rem;color:var(--muted);font-size:0.875rem;}
.empty-state i{font-size:2rem;color:var(--border);display:block;margin-bottom:0.5rem;}
.refresh-spin{animation:spin 1s linear infinite;}
@keyframes spin{to{transform:rotate(360deg);}}
.link-muted{font-size:0.75rem;color:var(--primary);text-decoration:none;font-weight:600;display:inline-flex;align-items:center;gap:0.2rem;white-space:nowrap;}
.link-muted:hover{text-decoration:underline;}

/* RESPONSIVE */
@media(max-width:1200px){
    .stats-grid{grid-template-columns:repeat(2,1fr);}
    .section-grid-main{grid-template-columns:1fr 1fr;}
}
@media(max-width:900px){
    .section-grid-main,.section-grid-half{grid-template-columns:1fr;}
}
@media(max-width:576px){
    .stats-grid{grid-template-columns:1fr 1fr;gap:0.75rem;}
    .dash-wrap{padding:0.875rem;}
    .page-header{flex-direction:column;align-items:flex-start;}
}
@media(max-width:400px){.stats-grid{grid-template-columns:1fr;}}

/* ANIMATIONS */
.stat-card{animation:fade-up 0.4s ease both;}
.stat-card:nth-child(1){animation-delay:0.05s;}
.stat-card:nth-child(2){animation-delay:0.10s;}
.stat-card:nth-child(3){animation-delay:0.15s;}
.stat-card:nth-child(4){animation-delay:0.20s;}
.stat-card:nth-child(5){animation-delay:0.25s;}
.stat-card:nth-child(6){animation-delay:0.30s;}
.stat-card:nth-child(7){animation-delay:0.35s;}
.stat-card:nth-child(8){animation-delay:0.40s;}
.dash-card{animation:fade-up 0.5s ease both;animation-delay:0.2s;}
@keyframes fade-up{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
</style>
@endpush

@section('content')
<div class="dash-wrap">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div class="ph-left">
            <div class="ph-greeting">Selamat datang kembali,</div>
            <h1 class="ph-title">
                <i class="fas fa-leaf me-2" style="color:rgba(255,255,255,0.8);font-size:1.2rem;"></i>
                {{ Auth::user()->name }}
            </h1>
            <div class="ph-date">
                <i class="fas fa-calendar-alt"></i>
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                <span style="opacity:0.5;">·</span>
                <span id="liveClock"></span>
            </div>
        </div>
        <div class="ph-right">
            <button class="btn-ph btn-ph-refresh" onclick="refreshPage()">
                <i class="fas fa-sync-alt" id="refreshIcon"></i>
                <span class="d-none d-sm-inline">Refresh</span>
            </button>
            <a href="{{ route('admin.laporan.index') }}" class="btn-ph btn-ph-laporan">
                <i class="fas fa-list"></i>
                <span class="d-none d-sm-inline">Semua Laporan</span>
            </a>
        </div>
    </div>

    {{-- STATS GRID --}}
    <div class="stats-grid">

        <div class="stat-card sc-total">
            <div class="stat-card-top">
                <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
                <span class="stat-trend trend-up"><i class="fas fa-arrow-up"></i> {{ $laporan_hari_ini ?? 0 }} hari ini</span>
            </div>
            <div>
                <div class="stat-label">Total Laporan</div>
                <div class="stat-value" data-count="{{ $total_laporan }}">0</div>
                <div class="stat-sub"><i class="fas fa-circle" style="font-size:6px;color:var(--secondary);"></i> Semua status</div>
            </div>
        </div>

        <div class="stat-card sc-pending">
            <div class="stat-card-top">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                @if($laporan_pending > 0)<span class="stat-trend trend-down"><i class="fas fa-exclamation"></i> Perlu aksi</span>@endif
            </div>
            <div>
                <div class="stat-label">Menunggu Verifikasi</div>
                <div class="stat-value" data-count="{{ $laporan_pending }}">0</div>
                <div class="stat-sub"><a href="{{ route('admin.laporan.index', ['status'=>'pending']) }}" class="link-muted">Verifikasi sekarang <i class="fas fa-arrow-right" style="font-size:0.6rem;"></i></a></div>
            </div>
        </div>

        <div class="stat-card sc-proses">
            <div class="stat-card-top">
                <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                <span class="stat-trend trend-flat"><i class="fas fa-circle" style="font-size:6px;"></i> Aktif</span>
            </div>
            <div>
                <div class="stat-label">Dalam Proses</div>
                <div class="stat-value" data-count="{{ $laporan_diverifikasi + $laporan_diproses }}">0</div>
                <div class="stat-sub">{{ $laporan_diverifikasi }} terverifikasi · {{ $laporan_diproses }} diproses</div>
            </div>
        </div>

        <div class="stat-card sc-selesai">
            <div class="stat-card-top">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <span class="stat-trend trend-up"><i class="fas fa-arrow-up"></i> Baik</span>
            </div>
            <div>
                <div class="stat-label">Selesai Ditangani</div>
                <div class="stat-value" data-count="{{ $laporan_selesai }}">0</div>
                <div class="stat-sub">Rata-rata {{ $rata_penanganan }} hari/laporan</div>
            </div>
        </div>

        <div class="stat-card sc-masyarakat">
            <div class="stat-card-top"><div class="stat-icon"><i class="fas fa-users"></i></div></div>
            <div>
                <div class="stat-label">Total Masyarakat</div>
                <div class="stat-value" data-count="{{ $total_masyarakat }}">0</div>
                <div class="stat-sub">dari {{ $total_user }} total pengguna</div>
            </div>
        </div>

        <div class="stat-card sc-ditolak">
            <div class="stat-card-top"><div class="stat-icon"><i class="fas fa-times-circle"></i></div></div>
            <div>
                <div class="stat-label">Laporan Ditolak</div>
                <div class="stat-value" data-count="{{ $laporan_ditolak }}">0</div>
                <div class="stat-sub"><a href="{{ route('admin.laporan.index', ['status'=>'ditolak']) }}" class="link-muted">Lihat detail <i class="fas fa-arrow-right" style="font-size:0.6rem;"></i></a></div>
            </div>
        </div>

        <div class="stat-card sc-petugas">
            <div class="stat-card-top"><div class="stat-icon"><i class="fas fa-hard-hat"></i></div></div>
            <div>
                <div class="stat-label">Total Petugas</div>
                <div class="stat-value" data-count="{{ $total_petugas }}">0</div>
                <div class="stat-sub"><a href="{{ route('admin.user.index', ['role'=>'petugas']) }}" class="link-muted">Kelola petugas <i class="fas fa-arrow-right" style="font-size:0.6rem;"></i></a></div>
            </div>
        </div>

        <div class="stat-card sc-notif">
            <div class="stat-card-top">
                <div class="stat-icon"><i class="fas fa-bell"></i></div>
                @if($notifikasi_belum_dibaca > 0)<span class="stat-trend trend-down"><i class="fas fa-circle" style="font-size:6px;"></i> Baru</span>@endif
            </div>
            <div>
                <div class="stat-label">Notifikasi</div>
                <div class="stat-value" data-count="{{ $notifikasi_belum_dibaca }}">0</div>
                <div class="stat-sub">belum dibaca</div>
            </div>
        </div>

    </div>

    {{-- CHARTS ROW --}}
    <div class="section-grid-main">

        <div class="dash-card">
            <div class="dash-card-head">
                <h6 class="dash-card-title"><i class="fas fa-chart-line"></i> Laporan per Bulan {{ date('Y') }}</h6>
                <div class="chart-toggle" id="chartToggle">
                    <button class="chart-toggle-btn active" onclick="switchChart('line',this)" title="Line"><i class="fas fa-chart-line"></i></button>
                    <button class="chart-toggle-btn" onclick="switchChart('bar',this)" title="Bar"><i class="fas fa-chart-bar"></i></button>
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
                <div class="chart-wrap-pie"><canvas id="chartStatus"></canvas></div>
                <div class="status-legend">
                    @foreach($statistik_status['labels'] as $index => $label)
                    <div class="status-legend-item">
                        <div class="sli-left">
                            <div class="sli-dot" style="background:{{ $statistik_status['warna'][$index] }};"></div>
                            <span class="sli-label">{{ $label }}</span>
                        </div>
                        <span class="sli-val">{{ $statistik_status['data'][$index] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    {{-- SECOND ROW --}}
    <div class="section-grid-half">

        <div class="dash-card">
            <div class="dash-card-head">
                <h6 class="dash-card-title"><i class="fas fa-map-marker-alt"></i> Top 5 Lokasi Sampah Ilegal</h6>
                <a href="{{ route('admin.map.index') }}" class="link-muted">Lihat Peta <i class="fas fa-arrow-right" style="font-size:0.6rem;"></i></a>
            </div>
            <div class="dash-card-body">
                <div class="chart-wrap-bar"><canvas id="chartLokasi"></canvas></div>
            </div>
        </div>

        <div class="dash-card">
            <div class="dash-card-head">
                <h6 class="dash-card-title"><i class="fas fa-tasks"></i> Kinerja Petugas</h6>
                <a href="{{ route('admin.user.index', ['role'=>'petugas']) }}" class="link-muted">Kelola <i class="fas fa-arrow-right" style="font-size:0.6rem;"></i></a>
            </div>
            <div class="dash-card-body" style="padding-top:0.5rem;">
                @forelse($aktivitas_petugas as $petugas)
                <div style="padding:0.7rem 0;border-bottom:1px solid #f8fafc;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.4rem;">
                        <div class="user-chip">
                            <div class="user-initials">{{ strtoupper(substr($petugas->nama_petugas,0,2)) }}</div>
                            <div>
                                <div style="font-size:0.82rem;font-weight:600;color:var(--dark);">{{ Str::limit($petugas->nama_petugas,20) }}</div>
                                <div style="font-size:0.7rem;color:var(--muted);">{{ $petugas->total_tangani }} ditangani · <span style="color:var(--primary);">{{ $petugas->selesai }} selesai</span></div>
                            </div>
                        </div>
                        <span style="font-size:0.7rem;font-weight:700;color:var(--primary);">
                            @if($petugas->total_tangani > 0){{ round(($petugas->selesai/$petugas->total_tangani)*100) }}%@else 0%@endif
                        </span>
                    </div>
                    <div class="perf-bar">
                        <div class="perf-bar-fill" style="width:{{ $petugas->total_tangani > 0 ? round(($petugas->selesai/$petugas->total_tangani)*100) : 0 }}%;"></div>
                    </div>
                </div>
                @empty
                <div class="empty-state"><i class="fas fa-hard-hat"></i>Belum ada data kinerja</div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- RECENT TABLE --}}
    <div class="dash-card" style="margin-bottom:1rem;">
        <div class="dash-card-head">
            <h6 class="dash-card-title"><i class="fas fa-history"></i> 10 Laporan Terbaru</h6>
            <a href="{{ route('admin.laporan.index') }}" class="link-muted">Lihat semua <i class="fas fa-arrow-right" style="font-size:0.6rem;"></i></a>
        </div>
        <div style="overflow-x:auto;">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>#</th><th>Judul Laporan</th><th>Pelapor</th>
                        <th>Lokasi</th><th>Waktu</th><th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan_terbaru as $index => $laporan)
                    <tr>
                        <td style="color:var(--muted);font-weight:600;">{{ $index+1 }}</td>
                        <td><div style="font-weight:600;font-size:0.84rem;">{{ Str::limit($laporan->judul,32) }}</div></td>
                        <td>
                            <div class="user-chip">
                                <div class="user-initials" style="width:24px;height:24px;font-size:0.6rem;">{{ strtoupper(substr($laporan->user->name,0,2)) }}</div>
                                <span style="font-size:0.82rem;">{{ Str::limit($laporan->user->name,16) }}</span>
                            </div>
                        </td>
                        <td><span style="font-size:0.8rem;color:var(--muted);"><i class="fas fa-map-marker-alt" style="color:var(--danger);font-size:0.7rem;"></i> {{ Str::limit($laporan->lokasi,22) }}</span></td>
                        <td style="color:var(--muted);font-size:0.78rem;white-space:nowrap;">{{ $laporan->created_at->diffForHumans() }}</td>
                        <td>
                            @if($laporan->status=='pending')<span class="status-pill sp-pending"><i class="fas fa-clock" style="font-size:0.6rem;"></i> Pending</span>
                            @elseif($laporan->status=='diverifikasi')<span class="status-pill sp-diverifikasi"><i class="fas fa-check" style="font-size:0.6rem;"></i> Terverifikasi</span>
                            @elseif($laporan->status=='diproses')<span class="status-pill sp-diproses"><i class="fas fa-spinner" style="font-size:0.6rem;"></i> Diproses</span>
                            @elseif($laporan->status=='selesai')<span class="status-pill sp-selesai"><i class="fas fa-check-double" style="font-size:0.6rem;"></i> Selesai</span>
                            @elseif($laporan->status=='ditolak')<span class="status-pill sp-ditolak"><i class="fas fa-times" style="font-size:0.6rem;"></i> Ditolak</span>
                            @endif
                        </td>
                        <td style="text-align:center;">
                            <a href="{{ route('admin.laporan.show', $laporan->id) }}" class="btn-action btn-action-view" title="Lihat Detail"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="fas fa-file-alt"></i>Belum ada laporan</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const DATA = {
    bulanLabels : @json($laporan_per_bulan['bulan']),
    bulanJumlah : @json($laporan_per_bulan['jumlah']),
    statusLabels: @json($statistik_status['labels']),
    statusData  : @json($statistik_status['data']),
    statusWarna : @json($statistik_status['warna']),
    lokasiLabels: @json($top_lokasi->pluck('lokasi')),
    lokasiData  : @json($top_lokasi->pluck('total')),
};

/* COUNT-UP */
document.querySelectorAll('[data-count]').forEach(function(el){
    var obs=new IntersectionObserver(function(entries){
        entries.forEach(function(e){
            if(e.isIntersecting){
                var target=parseInt(el.dataset.count),start=0,dur=1400,inc=target/(dur/16);
                var t=setInterval(function(){
                    start+=inc;if(start>=target){start=target;clearInterval(t);}
                    el.textContent=Math.floor(start).toLocaleString('id-ID');
                },16);
                obs.unobserve(el);
            }
        });
    },{threshold:0.5});
    obs.observe(el);
});

/* CLOCK */
function updateClock(){
    var n=new Date();
    var h=String(n.getHours()).padStart(2,'0'),m=String(n.getMinutes()).padStart(2,'0'),s=String(n.getSeconds()).padStart(2,'0');
    var el=document.getElementById('liveClock');if(el)el.textContent=h+':'+m+':'+s+' WIT';
}
updateClock();setInterval(updateClock,1000);

/* CHARTS */
Chart.defaults.font.family="'Inter',sans-serif";
Chart.defaults.font.size=12;

var ctxBulan=document.getElementById('chartPerBulan').getContext('2d');
var gradB=ctxBulan.createLinearGradient(0,0,0,300);
gradB.addColorStop(0,'rgba(99,102,241,0.2)');gradB.addColorStop(1,'rgba(16,185,129,0.02)');

window.chartBulan=new Chart(ctxBulan,{
    type:'line',
    data:{labels:DATA.bulanLabels,datasets:[{label:'Laporan',data:DATA.bulanJumlah,backgroundColor:gradB,borderColor:'#6366f1',borderWidth:2.5,fill:true,pointBackgroundColor:'#fff',pointBorderColor:'#6366f1',pointBorderWidth:2,pointRadius:5,pointHoverRadius:7,tension:0.4}]},
    options:{responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},plugins:{legend:{display:false},tooltip:{backgroundColor:'#1e293b',padding:10,cornerRadius:8}},scales:{y:{beginAtZero:true,grid:{color:'rgba(0,0,0,0.04)'},ticks:{color:'#94a3b8'}},x:{grid:{display:false},ticks:{color:'#94a3b8'}}}}
});

var ctxStatus=document.getElementById('chartStatus').getContext('2d');
window.chartStatus=new Chart(ctxStatus,{
    type:'doughnut',
    data:{labels:DATA.statusLabels,datasets:[{data:DATA.statusData,backgroundColor:DATA.statusWarna,borderWidth:0,hoverOffset:6}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{backgroundColor:'#1e293b',padding:10,cornerRadius:8,callbacks:{label:function(ctx){var total=ctx.dataset.data.reduce(function(a,b){return a+b;},0);var pct=total>0?((ctx.raw/total)*100).toFixed(1):0;return ctx.label+': '+ctx.raw+' ('+pct+'%)';}}},cutout:'68%'}}
});

var ctxLokasi=document.getElementById('chartLokasi').getContext('2d');
window.chartLokasi=new Chart(ctxLokasi,{
    type:'bar',
    data:{labels:DATA.lokasiLabels,datasets:[{label:'Laporan',data:DATA.lokasiData,backgroundColor:function(ctx){var g=ctx.chart.ctx.createLinearGradient(0,0,300,0);g.addColorStop(0,'#10b981');g.addColorStop(1,'#6366f1');return g;},borderRadius:6,borderSkipped:false}]},
    options:{responsive:true,maintainAspectRatio:false,indexAxis:'y',plugins:{legend:{display:false},tooltip:{backgroundColor:'#1e293b',padding:10,cornerRadius:8}},scales:{x:{beginAtZero:true,grid:{color:'rgba(0,0,0,0.04)'},ticks:{color:'#94a3b8'}},y:{grid:{display:false},ticks:{color:'#64748b',maxRotation:0}}}}
});

/* SWITCH CHART */
function switchChart(type,btn){
    document.querySelectorAll('#chartToggle .chart-toggle-btn').forEach(function(b){b.classList.remove('active');});
    btn.classList.add('active');
    var grad=ctxBulan.createLinearGradient(0,0,0,300);
    if(type==='line'){grad.addColorStop(0,'rgba(99,102,241,0.2)');grad.addColorStop(1,'rgba(16,185,129,0.02)');}
    else{grad.addColorStop(0,'#6366f1');grad.addColorStop(1,'#10b981');}
    window.chartBulan.destroy();
    window.chartBulan=new Chart(ctxBulan,{
        type:type,
        data:{labels:DATA.bulanLabels,datasets:[{label:'Laporan',data:DATA.bulanJumlah,backgroundColor:grad,borderColor:'#6366f1',borderWidth:type==='line'?2.5:0,fill:type==='line',pointBackgroundColor:'#fff',pointBorderColor:'#6366f1',pointBorderWidth:2,pointRadius:type==='line'?5:0,tension:0.4,borderRadius:type==='bar'?6:0}]},
        options:{responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},plugins:{legend:{display:false},tooltip:{backgroundColor:'#1e293b',padding:10,cornerRadius:8}},scales:{y:{beginAtZero:true,grid:{color:'rgba(0,0,0,0.04)'},ticks:{color:'#94a3b8'}},x:{grid:{display:false},ticks:{color:'#94a3b8'}}}}
    });
}

/* REFRESH */
function refreshPage(){
    document.getElementById('refreshIcon').classList.add('refresh-spin');
    setTimeout(function(){location.reload();},400);
}

/* AUTO REALTIME 30s */
setInterval(function(){
    fetch('{{ route("admin.dashboard.realtime") }}',{headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}})
    .then(function(r){return r.json();})
    .then(function(data){
        if(data.notifikasi_baru>0){
            document.querySelectorAll('.sip-notif-badge').forEach(function(b){b.textContent=data.notifikasi_baru;});
        }
    }).catch(function(){});
},30000);
</script>
@endpush