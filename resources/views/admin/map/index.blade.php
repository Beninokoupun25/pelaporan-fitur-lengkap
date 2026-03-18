@extends('layouts.app')

@section('title', 'Peta Sebaran — SIPEDULI')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
    --primary:#10b981;--primary-dark:#059669;--secondary:#6366f1;
    --accent:#f59e0b;--danger:#ef4444;--info:#3b82f6;
    --dark:#1e293b;--surface:#fff;--surface-2:#f8fafc;
    --border:#e2e8f0;--muted:#64748b;
    --gradient-main:linear-gradient(135deg,#6366f1 0%,#10b981 100%);
    --shadow-sm:0 1px 3px rgba(0,0,0,0.08);
    --shadow-md:0 4px 16px rgba(0,0,0,0.10);
    --shadow-lg:0 8px 32px rgba(0,0,0,0.13);
    --radius:16px;--radius-sm:10px;
}
*{box-sizing:border-box;}
body{font-family:'Inter',sans-serif;background:var(--surface-2);}

/* ── WRAP ── */
.map-wrap{padding:clamp(1rem,3vw,1.75rem);max-width:1600px;}

/* ── PAGE HEADER ── */
.page-header{
    background:var(--gradient-main);border-radius:var(--radius);
    padding:clamp(1rem,3vw,1.6rem) clamp(1.25rem,4vw,2rem);
    margin-bottom:1.25rem;position:relative;overflow:hidden;
    display:flex;align-items:center;justify-content:space-between;
    flex-wrap:wrap;gap:0.875rem;
}
.page-header::before{
    content:'';position:absolute;inset:0;
    background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 140'%3E%3Cpath fill='%23ffffff' fill-opacity='0.06' d='M0,50 C150,90 300,10 450,50 C525,70 565,40 600,30 L600,140 L0,140Z'/%3E%3C/svg%3E") no-repeat bottom;background-size:cover;
}
.ph-left{position:relative;z-index:1;}
.ph-eyebrow{font-size:0.72rem;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,0.65);margin-bottom:0.25rem;}
.ph-title{font-size:clamp(1.15rem,3.5vw,1.55rem);font-weight:800;color:#fff;letter-spacing:-0.5px;margin:0;display:flex;align-items:center;gap:0.5rem;}
.ph-title i{opacity:0.85;font-size:1rem;}
.ph-right{position:relative;z-index:1;display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;}
.btn-ph{display:inline-flex;align-items:center;gap:0.35rem;padding:0.45rem 1rem;border-radius:50px;font-size:0.8rem;font-weight:600;border:none;cursor:pointer;transition:all 0.2s;text-decoration:none;white-space:nowrap;font-family:'Inter',sans-serif;}
.btn-ph-white{background:#fff;color:var(--primary-dark);}
.btn-ph-white:hover{background:rgba(255,255,255,0.9);transform:translateY(-1px);color:var(--primary-dark);}
.btn-ph-ghost{background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.3);color:#fff;}
.btn-ph-ghost:hover{background:rgba(255,255,255,0.28);color:#fff;}
.refresh-spin{animation:spin 0.9s linear infinite;}
@keyframes spin{to{transform:rotate(360deg);}}

/* ── STAT PILLS (header) ── */
.stat-pills{display:flex;gap:0.5rem;flex-wrap:wrap;}
.stat-pill{
    display:inline-flex;align-items:center;gap:0.4rem;
    background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.22);
    border-radius:50px;padding:0.3rem 0.75rem;
    font-size:0.75rem;font-weight:600;color:#fff;
}
.stat-pill-dot{width:8px;height:8px;border-radius:50%;}

/* ── MAIN LAYOUT ── */
.map-layout{
    display:grid;
    grid-template-columns:300px 1fr;
    gap:1rem;
    align-items:start;
}

/* ── SIDEBAR ── */
.map-sidebar{display:flex;flex-direction:column;gap:1rem;}

/* Panel card */
.panel-card{
    background:var(--surface);border-radius:var(--radius);
    border:1px solid var(--border);box-shadow:var(--shadow-sm);
    overflow:hidden;
}
.panel-head{
    padding:0.875rem 1.1rem;border-bottom:1px solid var(--border);
    display:flex;align-items:center;justify-content:space-between;
}
.panel-title{font-size:0.82rem;font-weight:700;color:var(--dark);display:flex;align-items:center;gap:0.45rem;margin:0;}
.panel-title i{color:var(--primary);font-size:0.8rem;}
.panel-body{padding:1rem 1.1rem;}

/* Filter chips */
.filter-chips{display:flex;flex-direction:column;gap:0.4rem;}
.filter-chip{
    display:flex;align-items:center;gap:0.6rem;
    padding:0.55rem 0.75rem;border-radius:10px;
    border:1.5px solid var(--border);background:var(--surface);
    cursor:pointer;transition:all 0.18s;
    font-size:0.8rem;font-weight:500;color:var(--muted);
}
.filter-chip:hover{border-color:var(--primary);background:rgba(16,185,129,0.04);color:var(--dark);}
.filter-chip.active{border-color:var(--primary);background:rgba(16,185,129,0.08);color:var(--primary-dark);}
.filter-chip .fc-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;}
.filter-chip .fc-count{margin-left:auto;font-size:0.7rem;font-weight:700;background:var(--surface-2);padding:0.1rem 0.45rem;border-radius:50px;}
.filter-chip.active .fc-count{background:rgba(16,185,129,0.12);color:var(--primary-dark);}

/* Search */
.search-wrap{position:relative;margin-bottom:0.75rem;}
.search-input{
    width:100%;padding:0.6rem 0.875rem 0.6rem 2.25rem;
    border:1.5px solid var(--border);border-radius:10px;
    font-family:'Inter',sans-serif;font-size:0.82rem;color:var(--dark);
    background:var(--surface-2);outline:none;transition:border 0.2s;
}
.search-input:focus{border-color:var(--primary);background:#fff;box-shadow:0 0 0 3px rgba(16,185,129,0.1);}
.search-icon{position:absolute;left:0.75rem;top:50%;transform:translateY(-50%);font-size:0.78rem;color:var(--muted);}

/* Laporan list */
.laporan-list{display:flex;flex-direction:column;gap:0.4rem;max-height:340px;overflow-y:auto;padding-right:2px;}
.laporan-list::-webkit-scrollbar{width:4px;}
.laporan-list::-webkit-scrollbar-track{background:#f1f5f9;border-radius:4px;}
.laporan-list::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:4px;}
.laporan-item{
    display:flex;gap:0.6rem;align-items:flex-start;
    padding:0.65rem 0.75rem;border-radius:10px;border:1.5px solid var(--border);
    background:var(--surface);cursor:pointer;transition:all 0.18s;
}
.laporan-item:hover{border-color:var(--primary);background:rgba(16,185,129,0.04);}
.laporan-item.selected{border-color:var(--primary);background:rgba(16,185,129,0.07);box-shadow:0 0 0 2px rgba(16,185,129,0.15);}
.li-icon{
    width:30px;height:30px;border-radius:8px;
    display:flex;align-items:center;justify-content:center;
    font-size:0.75rem;flex-shrink:0;margin-top:1px;
}
.li-body{flex:1;min-width:0;}
.li-title{font-size:0.79rem;font-weight:600;color:var(--dark);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-bottom:0.15rem;}
.li-lokasi{font-size:0.72rem;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.li-time{font-size:0.68rem;color:#94a3b8;margin-top:0.1rem;}
.li-status{flex-shrink:0;font-size:0.65rem;font-weight:700;padding:0.15rem 0.45rem;border-radius:50px;margin-top:2px;}

/* Status colors */
.s-pending    {background:rgba(245,158,11,0.12);color:#d97706;}
.s-diverifikasi{background:rgba(59,130,246,0.12);color:#2563eb;}
.s-diproses   {background:rgba(99,102,241,0.12);color:#4f46e5;}
.s-selesai    {background:rgba(16,185,129,0.12);color:#059669;}
.s-ditolak    {background:rgba(239,68,68,0.12);color:#dc2626;}

/* Stat rows */
.stat-rows{display:flex;flex-direction:column;gap:0.5rem;}
.stat-row{display:flex;align-items:center;justify-content:space-between;}
.stat-row-label{display:flex;align-items:center;gap:0.5rem;font-size:0.8rem;color:var(--muted);}
.stat-row-dot{width:8px;height:8px;border-radius:50%;}
.stat-row-val{font-size:0.8rem;font-weight:700;color:var(--dark);}
.stat-row-bar{flex:1;height:5px;background:#f1f5f9;border-radius:3px;overflow:hidden;margin:0 0.75rem;}
.stat-row-fill{height:100%;border-radius:3px;transition:width 0.8s ease;}

/* ── MAP CONTAINER ── */
.map-container{
    background:var(--surface);border-radius:var(--radius);
    border:1px solid var(--border);box-shadow:var(--shadow-sm);
    overflow:hidden;position:sticky;top:80px;
}
.map-toolbar{
    padding:0.75rem 1.1rem;border-bottom:1px solid var(--border);
    display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;
    background:var(--surface);
}
.map-toolbar-title{font-size:0.82rem;font-weight:700;color:var(--dark);display:flex;align-items:center;gap:0.4rem;}
.map-toolbar-title i{color:var(--primary);}
.map-view-btns{display:flex;gap:2px;background:var(--surface-2);border-radius:8px;padding:2px;margin-left:auto;}
.map-view-btn{padding:0.3rem 0.75rem;background:none;border:none;border-radius:6px;cursor:pointer;font-size:0.75rem;font-weight:600;color:var(--muted);transition:all 0.18s;font-family:'Inter',sans-serif;}
.map-view-btn.active{background:#fff;color:var(--primary);box-shadow:var(--shadow-sm);}
.map-count-badge{font-size:0.72rem;font-weight:600;padding:0.2rem 0.6rem;background:rgba(16,185,129,0.1);color:var(--primary);border-radius:50px;}

#map{height:clamp(400px,55vh,680px);width:100%;z-index:1;}

/* Loading overlay */
.map-loading{
    position:absolute;inset:0;background:rgba(255,255,255,0.85);
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    z-index:999;border-radius:0 0 var(--radius) var(--radius);
    backdrop-filter:blur(4px);
}
.map-loading-spinner{
    width:40px;height:40px;border:3px solid var(--border);
    border-top-color:var(--primary);border-radius:50%;
    animation:spin 0.8s linear infinite;margin-bottom:0.75rem;
}
.map-loading-text{font-size:0.82rem;font-weight:600;color:var(--muted);}

/* Custom Leaflet popup */
.leaflet-popup-content-wrapper{
    border-radius:12px !important;box-shadow:0 8px 30px rgba(0,0,0,0.15) !important;
    border:1px solid var(--border) !important;padding:0 !important;overflow:hidden;
}
.leaflet-popup-content{margin:0 !important;width:220px !important;}
.custom-popup{padding:1rem;}
.cp-status{display:inline-flex;align-items:center;gap:0.3rem;font-size:0.68rem;font-weight:700;padding:0.15rem 0.5rem;border-radius:50px;margin-bottom:0.5rem;}
.cp-title{font-size:0.88rem;font-weight:700;color:var(--dark);margin-bottom:0.3rem;line-height:1.3;}
.cp-lokasi{font-size:0.75rem;color:var(--muted);margin-bottom:0.2rem;display:flex;align-items:flex-start;gap:0.3rem;}
.cp-time{font-size:0.7rem;color:#94a3b8;margin-bottom:0.75rem;}
.cp-btn{display:block;text-align:center;padding:0.45rem;border-radius:8px;background:var(--gradient-main);color:#fff;font-size:0.78rem;font-weight:600;text-decoration:none;transition:opacity 0.2s;}
.cp-btn:hover{opacity:0.9;color:#fff;}
.leaflet-popup-tip-container{display:none;}

/* Mobile drawer toggle */
.sidebar-toggle{
    display:none;
    position:fixed;bottom:1.25rem;left:1.25rem;
    width:48px;height:48px;
    background:var(--gradient-main);
    border:none;border-radius:14px;
    color:#fff;font-size:1.1rem;
    box-shadow:0 4px 16px rgba(16,185,129,0.4);
    cursor:pointer;z-index:1000;
    align-items:center;justify-content:center;
    transition:all 0.2s;
}
.sidebar-toggle:hover{transform:scale(1.08);}

/* Mobile overlay sidebar */
.mobile-sidebar-overlay{
    display:none;position:fixed;inset:0;
    background:rgba(0,0,0,0.45);z-index:1050;
    backdrop-filter:blur(2px);
}
.mobile-sidebar-overlay.open{display:block;}
.mobile-sidebar-panel{
    position:absolute;left:0;top:0;bottom:0;
    width:min(320px,88vw);background:var(--surface);
    overflow-y:auto;padding:1rem;
    animation:slide-in 0.25s cubic-bezier(0.22,1,0.36,1);
    box-shadow:8px 0 32px rgba(0,0,0,0.15);
}
@keyframes slide-in{from{transform:translateX(-100%);}to{transform:translateX(0);}}

/* RESPONSIVE */
@media(max-width:1100px){
    .map-layout{grid-template-columns:260px 1fr;}
}
@media(max-width:900px){
    .map-layout{grid-template-columns:1fr;}
    .map-sidebar{display:none;}
    .map-container{position:static;}
    .sidebar-toggle{display:flex;}
    #map{height:clamp(380px,65vh,600px);}
}
@media(max-width:576px){
    .map-wrap{padding:0.875rem;}
    .page-header{flex-direction:column;align-items:flex-start;}
    .stat-pills{display:none;}
    #map{height:clamp(320px,60vh,500px);}
    .map-toolbar{flex-wrap:nowrap;overflow-x:auto;gap:0.5rem;}
}
</style>
@endpush

@section('content')
<div class="map-wrap">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div class="ph-left">
            <div class="ph-eyebrow">Admin Panel</div>
            <h1 class="ph-title">
                <i class="fas fa-map-marked-alt"></i>
                Peta Sebaran Sampah Ilegal
            </h1>
        </div>
        <div class="ph-right">
            {{-- Stat pills --}}
            <div class="stat-pills" id="headerPills">
                <div class="stat-pill">
                    <div class="stat-pill-dot" style="background:#fff;"></div>
                    <span id="totalPill">0</span> Total
                </div>
                <div class="stat-pill">
                    <div class="stat-pill-dot" style="background:#fcd34d;"></div>
                    <span id="pendingPill">0</span> Pending
                </div>
                <div class="stat-pill">
                    <div class="stat-pill-dot" style="background:#6ee7b7;"></div>
                    <span id="selesaiPill">0</span> Selesai
                </div>
            </div>
            <button class="btn-ph btn-ph-ghost" onclick="refreshMap()">
                <i class="fas fa-sync-alt" id="refreshIcon"></i>
                <span class="d-none d-sm-inline">Refresh</span>
            </button>
        </div>
    </div>

    {{-- MAIN LAYOUT --}}
    <div class="map-layout">

        {{-- ══ SIDEBAR ══ --}}
        <div class="map-sidebar" id="desktopSidebar">

            {{-- Filter Status --}}
            <div class="panel-card">
                <div class="panel-head">
                    <h6 class="panel-title"><i class="fas fa-filter"></i> Filter Status</h6>
                    <button onclick="resetFilter()" style="font-size:0.72rem;color:var(--primary);background:none;border:none;cursor:pointer;font-weight:600;padding:0;">Reset</button>
                </div>
                <div class="panel-body" style="padding-top:0.75rem;padding-bottom:0.75rem;">
                    <div class="filter-chips" id="filterChips">
                        <div class="filter-chip active" data-status="all" onclick="filterStatus('all',this)">
                            <div class="fc-dot" style="background:var(--secondary);"></div>
                            <span>Semua</span>
                            <span class="fc-count" id="cnt-all">0</span>
                        </div>
                        <div class="filter-chip" data-status="pending" onclick="filterStatus('pending',this)">
                            <div class="fc-dot" style="background:#f59e0b;"></div>
                            <span>Pending</span>
                            <span class="fc-count" id="cnt-pending">0</span>
                        </div>
                        <div class="filter-chip" data-status="diverifikasi" onclick="filterStatus('diverifikasi',this)">
                            <div class="fc-dot" style="background:#3b82f6;"></div>
                            <span>Terverifikasi</span>
                            <span class="fc-count" id="cnt-diverifikasi">0</span>
                        </div>
                        <div class="filter-chip" data-status="diproses" onclick="filterStatus('diproses',this)">
                            <div class="fc-dot" style="background:#6366f1;"></div>
                            <span>Diproses</span>
                            <span class="fc-count" id="cnt-diproses">0</span>
                        </div>
                        <div class="filter-chip" data-status="selesai" onclick="filterStatus('selesai',this)">
                            <div class="fc-dot" style="background:#10b981;"></div>
                            <span>Selesai</span>
                            <span class="fc-count" id="cnt-selesai">0</span>
                        </div>
                        <div class="filter-chip" data-status="ditolak" onclick="filterStatus('ditolak',this)">
                            <div class="fc-dot" style="background:#ef4444;"></div>
                            <span>Ditolak</span>
                            <span class="fc-count" id="cnt-ditolak">0</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Daftar Laporan --}}
            <div class="panel-card">
                <div class="panel-head">
                    <h6 class="panel-title"><i class="fas fa-list"></i> Daftar Laporan</h6>
                    <span class="map-count-badge" id="listCount">0</span>
                </div>
                <div class="panel-body">
                    <div class="search-wrap">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" id="searchInput"
                               placeholder="Cari laporan atau lokasi…"
                               oninput="searchLaporan(this.value)">
                    </div>
                    <div class="laporan-list" id="laporanList">
                        <div style="text-align:center;padding:1.5rem;color:var(--muted);font-size:0.82rem;">
                            <i class="fas fa-circle-notch fa-spin" style="display:block;font-size:1.5rem;margin-bottom:0.5rem;color:var(--border);"></i>
                            Memuat laporan…
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistik ringkas --}}
            <div class="panel-card">
                <div class="panel-head">
                    <h6 class="panel-title"><i class="fas fa-chart-bar"></i> Ringkasan</h6>
                </div>
                <div class="panel-body">
                    <div class="stat-rows" id="statRows">
                        <div style="text-align:center;color:var(--muted);font-size:0.78rem;padding:0.5rem;">Memuat…</div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ══ MAP ══ --}}
        <div class="map-container">
            <div class="map-toolbar">
                <div class="map-toolbar-title">
                    <i class="fas fa-map"></i>
                    Kota Ambon &amp; Sekitarnya
                </div>
                <span class="map-count-badge" id="markerCount">0 titik</span>
                <div class="map-view-btns">
                    <button class="map-view-btn active" onclick="setLayer('street',this)">
                        <i class="fas fa-road"></i> Jalan
                    </button>
                    <button class="map-view-btn" onclick="setLayer('satellite',this)">
                        <i class="fas fa-satellite"></i> Satelit
                    </button>
                </div>
            </div>
            <div style="position:relative;">
                <div id="map"></div>
                <div class="map-loading" id="mapLoading">
                    <div class="map-loading-spinner"></div>
                    <div class="map-loading-text">Memuat peta…</div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Mobile sidebar toggle --}}
<button class="sidebar-toggle" id="sidebarToggle" onclick="openMobileSidebar()">
    <i class="fas fa-layer-group"></i>
</button>

{{-- Mobile overlay sidebar --}}
<div class="mobile-sidebar-overlay" id="mobileSidebarOverlay" onclick="closeMobileSidebar()">
    <div class="mobile-sidebar-panel" onclick="event.stopPropagation()" id="mobileSidebarPanel">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
            <div style="font-size:0.9rem;font-weight:700;color:var(--dark);">
                <i class="fas fa-layer-group me-2" style="color:var(--primary);"></i>Filter &amp; Daftar
            </div>
            <button onclick="closeMobileSidebar()" style="background:none;border:none;cursor:pointer;font-size:1.1rem;color:var(--muted);padding:0.25rem;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        {{-- Mobile sidebar cloned content --}}
        <div id="mobileSidebarContent"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
/* ═══════════════════════════════════════
   GLOBALS
═══════════════════════════════════════ */
var map, layerStreet, layerSatellite, markerLayer;
var allLaporans  = [];
var allMarkers   = {};
var activeStatus = 'all';
var searchQuery  = '';

var statusConfig = {
    pending      : { color:'#f59e0b', label:'Pending',       cls:'s-pending' },
    diverifikasi : { color:'#3b82f6', label:'Terverifikasi', cls:'s-diverifikasi' },
    diproses     : { color:'#6366f1', label:'Diproses',      cls:'s-diproses' },
    selesai      : { color:'#10b981', label:'Selesai',       cls:'s-selesai' },
    ditolak      : { color:'#ef4444', label:'Ditolak',       cls:'s-ditolak' },
};

/* ═══════════════════════════════════════
   INIT MAP
═══════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', function() {
    var centerLat = {{ $centerLat }};
    var centerLng = {{ $centerLng }};

    map = L.map('map', { zoomControl: false }).setView([centerLat, centerLng], 13);

    /* Custom zoom position */
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    /* Layers */
    layerStreet = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://openstreetmap.org">OpenStreetMap</a>',
        maxZoom: 19
    });
    layerSatellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: '© Esri — World Imagery',
        maxZoom: 19
    });
    layerStreet.addTo(map);

    markerLayer = L.layerGroup().addTo(map);

    map.whenReady(function() {
        loadLaporans();
    });
});

/* ═══════════════════════════════════════
   LOAD LAPORAN
═══════════════════════════════════════ */
function loadLaporans() {
    showLoading(true);
    fetch('{{ route("admin.map.get-laporan") }}', {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        allLaporans = data;
        renderMarkers(data);
        renderList(data);
        renderStats(data);
        updateCounts(data);
        showLoading(false);
    })
    .catch(function(err) {
        console.error('Gagal memuat laporan:', err);
        showLoading(false);
        document.getElementById('laporanList').innerHTML =
            '<div style="text-align:center;padding:1.5rem;color:var(--muted);font-size:0.82rem;"><i class="fas fa-exclamation-circle" style="display:block;font-size:1.5rem;margin-bottom:0.5rem;color:#ef4444;"></i>Gagal memuat data</div>';
    });
}

/* ═══════════════════════════════════════
   MARKERS
═══════════════════════════════════════ */
function makeIcon(status) {
    var cfg  = statusConfig[status] || { color: '#64748b' };
    var svg  = encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 32">' +
        '<path fill="' + cfg.color + '" d="M12 0C5.4 0 0 5.4 0 12c0 9 12 20 12 20s12-11 12-20C24 5.4 18.6 0 12 0z"/>' +
        '<circle cx="12" cy="12" r="5" fill="white" opacity="0.9"/>' +
        '</svg>'
    );
    return L.icon({ iconUrl: 'data:image/svg+xml,' + svg, iconSize:[24,32], iconAnchor:[12,32], popupAnchor:[0,-34] });
}

function renderMarkers(laporans) {
    markerLayer.clearLayers();
    allMarkers = {};
    var count = 0;

    laporans.forEach(function(l) {
        if (!l.lat || !l.lng) return;
        var cfg  = statusConfig[l.status] || { color:'#64748b', label:'Unknown', cls:'' };
        var icon = makeIcon(l.status);
        var marker = L.marker([l.lat, l.lng], { icon: icon });

        marker.bindPopup(
            '<div class="custom-popup">' +
            '<span class="cp-status ' + cfg.cls + '">' +
                '<i class="fas fa-circle" style="font-size:5px;"></i> ' + cfg.label +
            '</span>' +
            '<div class="cp-title">' + escHtml(l.judul) + '</div>' +
            '<div class="cp-lokasi"><i class="fas fa-map-marker-alt" style="color:#ef4444;flex-shrink:0;font-size:0.7rem;margin-top:1px;"></i>' + escHtml(l.lokasi) + '</div>' +
            '<div class="cp-time"><i class="fas fa-clock" style="font-size:0.65rem;margin-right:3px;"></i>' + (l.created_at_human || '') + '</div>' +
            '<a href="{{ route("admin.laporan.show", ":id") }}'.replace(':id', l.id) + '" class="cp-btn">' +
                '<i class="fas fa-eye me-1"></i>Lihat Detail' +
            '</a>' +
            '</div>',
            { maxWidth: 230, closeButton: false }
        );

        marker.on('click', function() { selectLaporanItem(l.id); });
        marker.addTo(markerLayer);
        allMarkers[l.id] = marker;
        count++;
    });

    document.getElementById('markerCount').textContent = count + ' titik';
}

/* ═══════════════════════════════════════
   LIST SIDEBAR
═══════════════════════════════════════ */
function renderList(laporans) {
    var list = document.getElementById('laporanList');
    document.getElementById('listCount').textContent = laporans.length;

    if (laporans.length === 0) {
        list.innerHTML = '<div style="text-align:center;padding:1.5rem;color:var(--muted);font-size:0.82rem;"><i class="fas fa-map-marker-alt" style="display:block;font-size:1.5rem;margin-bottom:0.5rem;color:var(--border);"></i>Tidak ada laporan</div>';
        return;
    }

    list.innerHTML = laporans.map(function(l) {
        var cfg = statusConfig[l.status] || { color:'#64748b', label:'Unknown', cls:'' };
        return '<div class="laporan-item" id="li-' + l.id + '" onclick="flyToMarker(' + l.id + ',' + l.lat + ',' + l.lng + ')">' +
            '<div class="li-icon" style="background:' + hexToRgba(cfg.color,0.12) + ';color:' + cfg.color + ';">' +
                '<i class="fas fa-map-marker-alt"></i>' +
            '</div>' +
            '<div class="li-body">' +
                '<div class="li-title">' + escHtml(l.judul) + '</div>' +
                '<div class="li-lokasi"><i class="fas fa-map-marker-alt" style="font-size:0.65rem;color:#ef4444;margin-right:3px;"></i>' + escHtml(l.lokasi) + '</div>' +
                '<div class="li-time">' + (l.created_at_human || '') + '</div>' +
            '</div>' +
            '<span class="li-status ' + cfg.cls + '">' + cfg.label + '</span>' +
        '</div>';
    }).join('');
}

/* ═══════════════════════════════════════
   STATS SIDEBAR
═══════════════════════════════════════ */
function renderStats(laporans) {
    var total = laporans.length;
    var rows  = document.getElementById('statRows');
    if (total === 0) { rows.innerHTML = '<div style="text-align:center;color:var(--muted);font-size:0.78rem;padding:0.5rem;">Belum ada data</div>'; return; }

    var counts = { pending:0, diverifikasi:0, diproses:0, selesai:0, ditolak:0 };
    laporans.forEach(function(l) { if (counts[l.status] !== undefined) counts[l.status]++; });

    rows.innerHTML = Object.entries(counts).map(function(entry) {
        var st = entry[0], cnt = entry[1];
        var cfg = statusConfig[st];
        var pct = total > 0 ? Math.round((cnt / total) * 100) : 0;
        return '<div class="stat-row">' +
            '<div class="stat-row-label">' +
                '<div class="stat-row-dot" style="background:' + cfg.color + ';"></div>' + cfg.label +
            '</div>' +
            '<div class="stat-row-bar"><div class="stat-row-fill" style="width:' + pct + '%;background:' + cfg.color + ';"></div></div>' +
            '<div class="stat-row-val">' + cnt + '</div>' +
        '</div>';
    }).join('');
}

/* ═══════════════════════════════════════
   UPDATE COUNTS
═══════════════════════════════════════ */
function updateCounts(laporans) {
    var counts = { all:0, pending:0, diverifikasi:0, diproses:0, selesai:0, ditolak:0 };
    laporans.forEach(function(l) {
        counts.all++;
        if (counts[l.status] !== undefined) counts[l.status]++;
    });
    Object.keys(counts).forEach(function(k) {
        var el = document.getElementById('cnt-' + k);
        if (el) el.textContent = counts[k];
    });
    document.getElementById('totalPill').textContent   = counts.all;
    document.getElementById('pendingPill').textContent = counts.pending;
    document.getElementById('selesaiPill').textContent = counts.selesai;
}

/* ═══════════════════════════════════════
   FILTER & SEARCH
═══════════════════════════════════════ */
function filterStatus(status, el) {
    activeStatus = status;
    document.querySelectorAll('.filter-chip').forEach(function(c) { c.classList.remove('active'); });
    if (el) el.classList.add('active');
    applyFilters();
}

function searchLaporan(q) {
    searchQuery = q.toLowerCase();
    applyFilters();
}

function applyFilters() {
    var filtered = allLaporans.filter(function(l) {
        var statusOk  = activeStatus === 'all' || l.status === activeStatus;
        var searchOk  = !searchQuery ||
            l.judul.toLowerCase().includes(searchQuery) ||
            l.lokasi.toLowerCase().includes(searchQuery);
        return statusOk && searchOk;
    });
    renderMarkers(filtered);
    renderList(filtered);
}

function resetFilter() {
    activeStatus = 'all';
    searchQuery  = '';
    document.getElementById('searchInput').value = '';
    document.querySelectorAll('.filter-chip').forEach(function(c) { c.classList.remove('active'); });
    var allChip = document.querySelector('[data-status="all"]');
    if (allChip) allChip.classList.add('active');
    applyFilters();
}

/* ═══════════════════════════════════════
   FLY TO MARKER
═══════════════════════════════════════ */
function flyToMarker(id, lat, lng) {
    if (!lat || !lng) return;
    map.flyTo([lat, lng], 16, { duration: 0.8 });
    if (allMarkers[id]) {
        setTimeout(function() { allMarkers[id].openPopup(); }, 900);
    }
    selectLaporanItem(id);
    if (window.innerWidth <= 900) closeMobileSidebar();
}

function selectLaporanItem(id) {
    document.querySelectorAll('.laporan-item').forEach(function(el) { el.classList.remove('selected'); });
    var item = document.getElementById('li-' + id);
    if (item) {
        item.classList.add('selected');
        item.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

/* ═══════════════════════════════════════
   MAP LAYER SWITCH
═══════════════════════════════════════ */
function setLayer(type, btn) {
    document.querySelectorAll('.map-view-btn').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    if (type === 'street') {
        if (map.hasLayer(layerSatellite)) map.removeLayer(layerSatellite);
        if (!map.hasLayer(layerStreet)) layerStreet.addTo(map);
    } else {
        if (map.hasLayer(layerStreet)) map.removeLayer(layerStreet);
        if (!map.hasLayer(layerSatellite)) layerSatellite.addTo(map);
    }
}

/* ═══════════════════════════════════════
   REFRESH
═══════════════════════════════════════ */
function refreshMap() {
    document.getElementById('refreshIcon').classList.add('refresh-spin');
    loadLaporans();
    setTimeout(function() {
        document.getElementById('refreshIcon').classList.remove('refresh-spin');
    }, 1500);
}

/* ═══════════════════════════════════════
   MOBILE SIDEBAR
═══════════════════════════════════════ */
function openMobileSidebar() {
    var overlay = document.getElementById('mobileSidebarOverlay');
    var content = document.getElementById('mobileSidebarContent');
    content.innerHTML = document.getElementById('desktopSidebar').innerHTML;
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeMobileSidebar() {
    document.getElementById('mobileSidebarOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

/* ═══════════════════════════════════════
   LOADING
═══════════════════════════════════════ */
function showLoading(show) {
    document.getElementById('mapLoading').style.display = show ? 'flex' : 'none';
}

/* ═══════════════════════════════════════
   HELPERS
═══════════════════════════════════════ */
function escHtml(str) {
    return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function hexToRgba(hex, alpha) {
    var r = parseInt(hex.slice(1,3),16), g = parseInt(hex.slice(3,5),16), b = parseInt(hex.slice(5,7),16);
    return 'rgba('+r+','+g+','+b+','+alpha+')';
}
</script>
@endpush