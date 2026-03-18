@extends('layouts.guest')

@section('title', 'Peta Sebaran - SIPEDULI')

@section('content')

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  FULL-SCREEN MAP LAYOUT                                 --}}
{{-- ═══════════════════════════════════════════════════════ --}}

<div class="map-shell">

    {{-- ── FLOATING TOP BAR ── --}}
    <div class="map-topbar">
        <div class="map-topbar-inner">
            <div class="map-topbar-brand">
                <i class="fas fa-leaf"></i>
                <span>SIPEDULI</span>
                <span class="map-topbar-sub">Peta Sebaran</span>
            </div>

            {{-- KPI Pills --}}
            <div class="map-kpi-row" id="kpiRow">
                <div class="map-kpi-pill kpi-total">
                    <i class="fas fa-layer-group"></i>
                    <span id="kpi-total">{{ $statistik['total'] }}</span>
                    <small>Total</small>
                </div>
                <div class="map-kpi-pill kpi-pending">
                    <i class="fas fa-clock"></i>
                    <span id="kpi-pending">{{ $statistik['pending'] }}</span>
                    <small>Pending</small>
                </div>
                <div class="map-kpi-pill kpi-proses">
                    <i class="fas fa-spinner"></i>
                    <span id="kpi-proses">{{ $statistik['diverifikasi'] + $statistik['diproses'] }}</span>
                    <small>Diproses</small>
                </div>
                <div class="map-kpi-pill kpi-selesai">
                    <i class="fas fa-check-circle"></i>
                    <span id="kpi-selesai">{{ $statistik['selesai'] ?? 0 }}</span>
                    <small>Selesai</small>
                </div>
            </div>

            <button class="map-refresh-btn" onclick="refreshMap()" title="Refresh">
                <i class="fas fa-sync-alt" id="refreshIcon"></i>
            </button>
        </div>
    </div>

    {{-- ── THE MAP ── --}}
    <div id="map"></div>

    {{-- ── FLOATING FILTER PANEL ── --}}
    <div class="map-filter-panel" id="filterPanel">
        <div class="map-filter-header" id="filterToggle">
            <i class="fas fa-sliders-h"></i>
            <span>Filter & Pencarian</span>
            <i class="fas fa-chevron-up ms-auto" id="filterChevron"></i>
        </div>
        <div class="map-filter-body" id="filterBody">
            <div class="map-filter-row">
                <div class="map-filter-group">
                    <label>Status</label>
                    <select id="filterStatus" class="map-select" onchange="loadMarkers()">
                        <option value="all">Semua Status</option>
                        <option value="pending">Pending</option>
                        <option value="diverifikasi">Terverifikasi</option>
                        <option value="diproses">Diproses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <div class="map-filter-group flex-grow-1">
                    <label>Cari Lokasi</label>
                    <div class="map-search-wrap">
                        <i class="fas fa-search map-search-icon"></i>
                        <input type="text" id="searchInput" class="map-input" placeholder="Ketik nama lokasi…"
                               onkeydown="if(event.key==='Enter') loadMarkers()">
                        <button class="map-search-btn" onclick="loadMarkers()">Cari</button>
                    </div>
                </div>
            </div>
            <div class="map-legend-row">
                <span class="legend-dot" style="background:#f59e0b;"></span><span>Pending</span>
                <span class="legend-dot" style="background:#3b82f6;"></span><span>Terverifikasi</span>
                <span class="legend-dot" style="background:#8b5cf6;"></span><span>Diproses</span>
                <span class="legend-dot" style="background:#10b981;"></span><span>Selesai</span>
                <button class="map-reset-btn ms-auto" onclick="resetFilters()">
                    <i class="fas fa-undo me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>

    {{-- ── FLOATING COUNTER BADGE ── --}}
    <div class="map-counter-badge" id="markerBadge">
        <i class="fas fa-map-marker-alt"></i>
        <span id="markerCount">{{ $statistik['dengan_lokasi'] }}</span> titik
    </div>

    {{-- ── LAYER TOGGLE BUTTONS ── --}}
    <div class="map-layer-btns">
        <button class="map-layer-btn active" id="layerStreet" onclick="switchLayer('street')" title="Street Map">
            <i class="fas fa-map"></i>
        </button>
        <button class="map-layer-btn" id="layerSatellite" onclick="switchLayer('satellite')" title="Satellite">
            <i class="fas fa-satellite"></i>
        </button>
    </div>

</div>

{{-- ── DETAIL MODAL ── --}}
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content detail-modal-content">
            <div class="detail-modal-header">
                <div>
                    <h5 class="detail-modal-title" id="modalTitle">Detail Laporan</h5>
                    <span class="detail-modal-badge" id="modalBadge"></span>
                </div>
                <button type="button" class="detail-modal-close" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body p-0" id="detailModalBody">
                <div class="detail-loading">
                    <div class="detail-spinner"></div>
                    <p>Memuat data…</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
<style>
/* ═══════════════════════════════════════
   BASE
═══════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; }

body {
    margin: 0; padding: 0;
    background: #0f172a;
    font-family: 'Inter', -apple-system, sans-serif;
    overflow: hidden;
}

/* ═══════════════════════════════════════
   MAP SHELL
═══════════════════════════════════════ */
.map-shell {
    position: relative;
    width: 100vw;
    height: 100vh;
    overflow: hidden;
}

#map {
    width: 100%;
    height: 100%;
    z-index: 1;
}

/* ═══════════════════════════════════════
   TOP BAR
═══════════════════════════════════════ */
.map-topbar {
    position: absolute;
    top: 0; left: 0; right: 0;
    z-index: 1000;
    pointer-events: none;
    padding: 12px 16px 0;
}
.map-topbar-inner {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(15,23,42,0.85);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 16px;
    padding: 10px 16px;
    pointer-events: all;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
}

.map-topbar-brand {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
    color: #10b981;
    font-weight: 800;
    font-size: 1rem;
    letter-spacing: -0.5px;
}
.map-topbar-brand i {
    font-size: 1.1rem;
    color: #f59e0b;
}
.map-topbar-sub {
    font-size: 0.7rem;
    color: rgba(255,255,255,0.45);
    font-weight: 500;
    margin-left: -4px;
}

/* KPI Pills */
.map-kpi-row {
    display: flex;
    gap: 8px;
    flex: 1;
    justify-content: center;
    flex-wrap: wrap;
}
.map-kpi-pill {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 50px;
    border: 1px solid rgba(255,255,255,0.12);
    font-size: 0.78rem;
    font-weight: 700;
    color: #fff;
    cursor: default;
}
.map-kpi-pill i { font-size: 0.72rem; opacity: 0.8; }
.map-kpi-pill small { font-size: 0.65rem; font-weight: 500; opacity: 0.7; }

.kpi-total   { background: rgba(99,102,241,0.25); border-color: rgba(99,102,241,0.35); }
.kpi-pending { background: rgba(245,158,11,0.25); border-color: rgba(245,158,11,0.35); }
.kpi-proses  { background: rgba(59,130,246,0.25); border-color: rgba(59,130,246,0.35); }
.kpi-selesai { background: rgba(16,185,129,0.25); border-color: rgba(16,185,129,0.35); }

.map-refresh-btn {
    flex-shrink: 0;
    width: 36px; height: 36px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 10px;
    color: #fff;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem;
    transition: all 0.2s;
}
.map-refresh-btn:hover { background: rgba(16,185,129,0.3); border-color: #10b981; }
.map-refresh-btn.spinning i { animation: spin 1s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

/* ═══════════════════════════════════════
   FILTER PANEL
═══════════════════════════════════════ */
.map-filter-panel {
    position: absolute;
    bottom: 16px; left: 16px;
    z-index: 1000;
    width: min(460px, calc(100vw - 32px));
    background: rgba(15,23,42,0.9);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    overflow: hidden;
    transition: all 0.3s ease;
}
.map-filter-header {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 16px;
    color: rgba(255,255,255,0.9);
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    user-select: none;
    border-bottom: 1px solid rgba(255,255,255,0.06);
}
.map-filter-header i:first-child { color: #10b981; }
.map-filter-header #filterChevron { transition: transform 0.3s; margin-left: auto; font-size: 0.75rem; opacity: 0.6; }
.map-filter-panel.collapsed #filterChevron { transform: rotate(180deg); }
.map-filter-panel.collapsed .map-filter-body { display: none; }

.map-filter-body { padding: 12px 16px 14px; }
.map-filter-row {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
    align-items: flex-end;
}
.map-filter-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.map-filter-group label {
    font-size: 0.68rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: rgba(255,255,255,0.45);
}
.map-select, .map-input {
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 8px;
    color: #fff;
    font-size: 0.82rem;
    padding: 7px 10px;
    outline: none;
    transition: border-color 0.2s;
    min-height: unset;
}
.map-select:focus, .map-input:focus { border-color: #10b981; }
.map-select option { background: #1e293b; color: #fff; }
.map-input::placeholder { color: rgba(255,255,255,0.3); }

.map-search-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.map-search-icon {
    position: absolute;
    left: 10px;
    color: rgba(255,255,255,0.35);
    font-size: 0.78rem;
    pointer-events: none;
}
.map-search-wrap .map-input { padding-left: 30px; padding-right: 68px; width: 100%; }
.map-search-btn {
    position: absolute;
    right: 4px;
    background: #10b981;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 4px 12px;
    font-size: 0.75rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.map-search-btn:hover { background: #059669; }

/* Legend */
.map-legend-row {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    font-size: 0.72rem;
    color: rgba(255,255,255,0.55);
}
.legend-dot {
    display: inline-block;
    width: 8px; height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}
.map-reset-btn {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 6px;
    color: rgba(255,255,255,0.6);
    font-size: 0.72rem;
    padding: 3px 10px;
    cursor: pointer;
    transition: all 0.2s;
}
.map-reset-btn:hover { background: rgba(239,68,68,0.2); color: #fca5a5; border-color: rgba(239,68,68,0.3); }

/* ═══════════════════════════════════════
   COUNTER BADGE
═══════════════════════════════════════ */
.map-counter-badge {
    position: absolute;
    bottom: 16px; right: 60px;
    z-index: 1000;
    display: flex;
    align-items: center;
    gap: 6px;
    background: rgba(15,23,42,0.88);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 50px;
    padding: 6px 14px;
    font-size: 0.78rem;
    font-weight: 600;
    color: #fff;
    box-shadow: 0 4px 16px rgba(0,0,0,0.3);
}
.map-counter-badge i { color: #ef4444; font-size: 0.8rem; }

/* ═══════════════════════════════════════
   LAYER BUTTONS
═══════════════════════════════════════ */
.map-layer-btns {
    position: absolute;
    bottom: 80px; right: 12px;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.map-layer-btn {
    width: 40px; height: 40px;
    background: rgba(15,23,42,0.88);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    color: rgba(255,255,255,0.6);
    font-size: 0.9rem;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}
.map-layer-btn:hover { border-color: #10b981; color: #10b981; }
.map-layer-btn.active { background: #10b981; border-color: #10b981; color: #fff; }

/* ═══════════════════════════════════════
   POPUP CUSTOM
═══════════════════════════════════════ */
.leaflet-popup-content-wrapper {
    background: #1e293b !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    border-radius: 14px !important;
    box-shadow: 0 12px 40px rgba(0,0,0,0.4) !important;
    padding: 0 !important;
    overflow: hidden;
}
.leaflet-popup-tip-container { display: none; }
.leaflet-popup-content { margin: 0 !important; min-width: 240px !important; max-width: 280px !important; }
.leaflet-popup-close-button {
    color: rgba(255,255,255,0.5) !important;
    font-size: 1.1rem !important;
    padding: 6px 8px !important;
    top: 8px !important; right: 8px !important;
    z-index: 10;
}
.leaflet-popup-close-button:hover { color: #fff !important; }

.sip-popup {
    color: #f1f5f9;
    font-family: 'Inter', sans-serif;
}
.sip-popup-img {
    width: 100%;
    height: 130px;
    object-fit: cover;
    display: block;
}
.sip-popup-img-placeholder {
    width: 100%;
    height: 90px;
    background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(99,102,241,0.15));
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem;
    color: rgba(255,255,255,0.15);
}
.sip-popup-body { padding: 12px 14px 14px; }
.sip-popup-title {
    font-size: 0.88rem;
    font-weight: 700;
    color: #f1f5f9;
    margin-bottom: 8px;
    line-height: 1.3;
}
.sip-popup-row {
    display: flex; align-items: flex-start; gap: 7px;
    font-size: 0.75rem; color: rgba(255,255,255,0.55);
    margin-bottom: 5px;
}
.sip-popup-row i { width: 12px; flex-shrink: 0; margin-top: 2px; }
.sip-popup-status-row {
    display: flex; align-items: center; justify-content: space-between;
    margin-top: 10px;
}
.sip-popup-badge {
    font-size: 0.68rem;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 50px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.sip-popup-btn {
    font-size: 0.72rem;
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 4px 12px;
    cursor: pointer;
    font-weight: 600;
    transition: opacity 0.2s;
}
.sip-popup-btn:hover { opacity: 0.85; }

/* ═══════════════════════════════════════
   DETAIL MODAL
═══════════════════════════════════════ */
.detail-modal-content {
    background: #1e293b;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    overflow: hidden;
    color: #f1f5f9;
}
.detail-modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1.25rem 1.5rem 1rem;
    background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(99,102,241,0.1));
    border-bottom: 1px solid rgba(255,255,255,0.08);
}
.detail-modal-title {
    font-size: 1rem;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0 0 6px;
}
.detail-modal-badge {
    font-size: 0.68rem;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 50px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.detail-modal-close {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 8px;
    color: rgba(255,255,255,0.6);
    width: 32px; height: 32px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.2s;
}
.detail-modal-close:hover { background: rgba(239,68,68,0.2); color: #fca5a5; }
.detail-loading {
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    padding: 3rem;
    color: rgba(255,255,255,0.4);
    font-size: 0.85rem;
}
.detail-spinner {
    width: 36px; height: 36px;
    border: 3px solid rgba(16,185,129,0.2);
    border-top-color: #10b981;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin-bottom: 1rem;
}
.detail-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: rgba(255,255,255,0.05);
}
.detail-info-cell {
    background: #1e293b;
    padding: 14px 16px;
}
.detail-info-cell.full { grid-column: 1 / -1; }
.detail-info-label {
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: rgba(255,255,255,0.35);
    margin-bottom: 4px;
}
.detail-info-value {
    font-size: 0.85rem;
    font-weight: 500;
    color: #f1f5f9;
}
.detail-foto {
    width: 100%;
    max-height: 280px;
    object-fit: cover;
    cursor: pointer;
    transition: opacity 0.2s;
    display: block;
}
.detail-foto:hover { opacity: 0.85; }
.detail-no-foto {
    background: rgba(255,255,255,0.03);
    padding: 2rem;
    text-align: center;
    color: rgba(255,255,255,0.2);
    font-size: 0.8rem;
}
.detail-no-foto i { font-size: 2.5rem; margin-bottom: 0.5rem; display: block; }

/* ═══════════════════════════════════════
   CLUSTER OVERRIDE
═══════════════════════════════════════ */
.marker-cluster-small, .marker-cluster-medium, .marker-cluster-large {
    background-clip: padding-box;
}
.marker-cluster-small div  { background: rgba(16,185,129,0.85); }
.marker-cluster-medium div { background: rgba(59,130,246,0.85); }
.marker-cluster-large div  { background: rgba(239,68,68,0.85); }
.marker-cluster div { color: #fff; font-weight: 700; font-size: 0.78rem; }

/* ═══════════════════════════════════════
   LEAFLET OVERRIDES
═══════════════════════════════════════ */
.leaflet-control-zoom {
    border: none !important;
    box-shadow: 0 4px 16px rgba(0,0,0,0.3) !important;
}
.leaflet-control-zoom a {
    background: rgba(15,23,42,0.9) !important;
    color: #fff !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    backdrop-filter: blur(8px);
    width: 36px !important; height: 36px !important;
    line-height: 34px !important;
    font-size: 1.1rem !important;
    transition: all 0.2s;
}
.leaflet-control-zoom a:hover { background: #10b981 !important; border-color: #10b981 !important; }
.leaflet-control-attribution { background: rgba(15,23,42,0.7) !important; color: rgba(255,255,255,0.4) !important; border-radius: 6px !important; }
.leaflet-control-attribution a { color: #10b981 !important; }

/* ═══════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════ */
@media (max-width: 640px) {
    .map-topbar { padding: 8px 10px 0; }
    .map-topbar-inner { padding: 8px 12px; gap: 8px; }
    .map-topbar-brand span:not(.map-topbar-sub) { display: none; }
    .map-topbar-sub { display: none; }
    .map-kpi-row { gap: 5px; }
    .map-kpi-pill { padding: 4px 8px; font-size: 0.72rem; }
    .map-kpi-pill small { display: none; }

    .map-filter-panel { bottom: 10px; left: 10px; right: 10px; width: auto; }
    .map-filter-row { flex-direction: column; }

    .map-counter-badge { bottom: 10px; right: 10px; font-size: 0.72rem; padding: 5px 10px; }
    .map-layer-btns { bottom: 60px; right: 8px; }
}
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script>
(function () {
    /* ── Config ── */
    const CENTER_LAT = {{ $centerLat }};
    const CENTER_LNG = {{ $centerLng }};

    /* ── Map & Layers ── */
    let map, clusterGroup;
    let layerStreet, layerSatellite, activeLayer = 'street';

    /* ── Init ── */
    function init() {
        layerStreet = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19
        });
        layerSatellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: '© Esri',
            maxZoom: 19
        });

        map = L.map('map', {
            center: [CENTER_LAT, CENTER_LNG],
            zoom: 13,
            zoomControl: false,
            layers: [layerStreet]
        });

        L.control.zoom({ position: 'bottomright' }).addTo(map);

        clusterGroup = L.markerClusterGroup({
            showCoverageOnHover: false,
            maxClusterRadius: 60,
            spiderfyOnMaxZoom: true,
            iconCreateFunction: function (cluster) {
                const count = cluster.getChildCount();
                const size = count < 10 ? 36 : count < 50 ? 44 : 52;
                const color = count < 10 ? '#10b981' : count < 50 ? '#3b82f6' : '#ef4444';
                return L.divIcon({
                    html: `<div style="
                        width:${size}px;height:${size}px;
                        background:${color};
                        border:3px solid rgba(255,255,255,0.9);
                        border-radius:50%;
                        display:flex;align-items:center;justify-content:center;
                        color:#fff;font-weight:800;font-size:0.78rem;
                        box-shadow:0 4px 14px rgba(0,0,0,0.35);
                    ">${count}</div>`,
                    className: '',
                    iconSize: [size, size],
                    iconAnchor: [size/2, size/2]
                });
            }
        });
        map.addLayer(clusterGroup);

        loadMarkers();
        initFilterToggle();
    }

    /* ── Load markers ── */
    window.loadMarkers = function () {
        const status = document.getElementById('filterStatus').value;
        const search = document.getElementById('searchInput').value;

        startRefresh();
        clusterGroup.clearLayers();

        fetch(`{{ route('map.get-laporan') }}?status=${encodeURIComponent(status)}&search=${encodeURIComponent(search)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            data.forEach(laporan => {
                const marker = createMarker(laporan);
                clusterGroup.addLayer(marker);
            });
            document.getElementById('markerCount').textContent = data.length;
            stopRefresh();
        })
        .catch(() => {
            stopRefresh();
            showToast('Gagal memuat data peta', 'error');
        });
    };

    /* ── Create Marker ── */
    function createMarker(laporan) {
        const cfg = statusConfig(laporan.status);
        const icon = L.divIcon({
            html: `<div style="
                width:36px;height:36px;
                background:${cfg.color};
                border:3px solid rgba(255,255,255,0.95);
                border-radius:50% 50% 50% 0;
                transform:rotate(-45deg);
                box-shadow:0 4px 12px ${cfg.shadow};
                display:flex;align-items:center;justify-content:center;
            "><i class="fas ${cfg.icon}" style="transform:rotate(45deg);color:#fff;font-size:0.7rem;"></i></div>`,
            className: '',
            iconSize: [36, 36],
            iconAnchor: [18, 36],
            popupAnchor: [0, -40]
        });

        const marker = L.marker([laporan.lat, laporan.lng], { icon });
        marker.bindPopup(buildPopup(laporan), { maxWidth: 300, minWidth: 240 });
        return marker;
    }

    /* ── Build Popup ── */
    function buildPopup(l) {
        const cfg = statusConfig(l.status);
        const deskripsi = l.deskripsi.length > 90 ? l.deskripsi.slice(0, 90) + '…' : l.deskripsi;

        const imgHtml = l.foto
            ? `<img src="${l.foto}" class="sip-popup-img" onclick="showFullImg('${l.foto}')">`
            : `<div class="sip-popup-img-placeholder"><i class="fas fa-image"></i></div>`;

        return `<div class="sip-popup">
            ${imgHtml}
            <div class="sip-popup-body">
                <div class="sip-popup-title">${escHtml(l.judul)}</div>
                <div class="sip-popup-row"><i class="fas fa-align-left"></i><span>${escHtml(deskripsi)}</span></div>
                <div class="sip-popup-row"><i class="fas fa-map-marker-alt" style="color:#ef4444;"></i><span>${escHtml(l.lokasi)}</span></div>
                <div class="sip-popup-row"><i class="fas fa-user"></i><span>${escHtml(l.pelapor)}</span></div>
                <div class="sip-popup-row"><i class="fas fa-calendar-alt"></i><span>${escHtml(l.tanggal)}</span></div>
                <div class="sip-popup-status-row">
                    <span class="sip-popup-badge" style="background:${cfg.color}22;color:${cfg.color};border:1px solid ${cfg.color}44;">
                        ${escHtml(l.status_text)}
                    </span>
                    <button class="sip-popup-btn" onclick="showDetail(${l.id})">
                        <i class="fas fa-info-circle me-1"></i>Detail
                    </button>
                </div>
            </div>
        </div>`;
    }

    /* ── Status Config ── */
    function statusConfig(status) {
        const map = {
            pending:      { color: '#f59e0b', shadow: 'rgba(245,158,11,0.4)',  icon: 'fa-clock' },
            diverifikasi: { color: '#3b82f6', shadow: 'rgba(59,130,246,0.4)',  icon: 'fa-check' },
            diproses:     { color: '#8b5cf6', shadow: 'rgba(139,92,246,0.4)',  icon: 'fa-spinner' },
            selesai:      { color: '#10b981', shadow: 'rgba(16,185,129,0.4)',  icon: 'fa-check-double' },
        };
        return map[status] || { color: '#64748b', shadow: 'rgba(100,116,139,0.4)', icon: 'fa-question' };
    }

    /* ── Layer Switch ── */
    window.switchLayer = function (type) {
        if (type === activeLayer) return;
        if (type === 'satellite') {
            map.removeLayer(layerStreet);
            map.addLayer(layerSatellite);
        } else {
            map.removeLayer(layerSatellite);
            map.addLayer(layerStreet);
        }
        activeLayer = type;
        document.getElementById('layerStreet').classList.toggle('active', type === 'street');
        document.getElementById('layerSatellite').classList.toggle('active', type === 'satellite');
    };

    /* ── Refresh ── */
    window.refreshMap = function () { loadMarkers(); };
    function startRefresh() { document.querySelector('.map-refresh-btn').classList.add('spinning'); }
    function stopRefresh() { document.querySelector('.map-refresh-btn').classList.remove('spinning'); }

    /* ── Reset Filters ── */
    window.resetFilters = function () {
        document.getElementById('filterStatus').value = 'all';
        document.getElementById('searchInput').value = '';
        loadMarkers();
    };

    /* ── Filter Panel Toggle ── */
    function initFilterToggle() {
        document.getElementById('filterToggle').addEventListener('click', function () {
            document.getElementById('filterPanel').classList.toggle('collapsed');
        });
    }

    /* ── Show Full Image ── */
    window.showFullImg = function (src) {
        Swal.fire({
            imageUrl: src,
            imageAlt: 'Foto Bukti',
            background: '#1e293b',
            color: '#f1f5f9',
            width: Math.min(window.innerWidth * 0.9, 700),
            showConfirmButton: false,
            showCloseButton: true,
        });
    };

    /* ── Toast ── */
    function showToast(msg, type) {
        Swal.fire({
            toast: true, position: 'top-end',
            icon: type || 'info',
            title: msg,
            showConfirmButton: false,
            timer: 3000,
            background: '#1e293b',
            color: '#f1f5f9',
        });
    }

    /* ── Show Detail Modal ── */
    window.showDetail = function (id) {
        const modal = new bootstrap.Modal(document.getElementById('detailModal'));
        document.getElementById('detailModalBody').innerHTML = `
            <div class="detail-loading">
                <div class="detail-spinner"></div>
                <p>Memuat data…</p>
            </div>`;
        document.getElementById('modalTitle').textContent = 'Detail Laporan';
        document.getElementById('modalBadge').textContent = '';
        modal.show();

        fetch(`/map/laporan/${id}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(d => {
            const cfg = statusConfig(d.status);
            const badge = document.getElementById('modalBadge');
            badge.textContent = d.status_text;
            badge.style.cssText = `background:${cfg.color}22;color:${cfg.color};border:1px solid ${cfg.color}44;`;
            document.getElementById('modalTitle').textContent = d.judul;

            const fotoHtml = d.foto
                ? `<img src="${d.foto}" class="detail-foto" onclick="showFullImg('${d.foto}')">`
                : `<div class="detail-no-foto"><i class="fas fa-image"></i>Tidak ada foto</div>`;

            document.getElementById('detailModalBody').innerHTML = `
                ${fotoHtml}
                <div class="detail-info-grid">
                    <div class="detail-info-cell full">
                        <div class="detail-info-label">Deskripsi</div>
                        <div class="detail-info-value">${escHtml(d.deskripsi)}</div>
                    </div>
                    <div class="detail-info-cell">
                        <div class="detail-info-label">Lokasi</div>
                        <div class="detail-info-value"><i class="fas fa-map-marker-alt text-danger me-1"></i>${escHtml(d.lokasi)}</div>
                    </div>
                    <div class="detail-info-cell">
                        <div class="detail-info-label">Tanggal Lapor</div>
                        <div class="detail-info-value"><i class="fas fa-calendar me-1 text-muted"></i>${escHtml(d.tanggal)}</div>
                    </div>
                    <div class="detail-info-cell">
                        <div class="detail-info-label">Pelapor</div>
                        <div class="detail-info-value"><i class="fas fa-user me-1 text-muted"></i>${escHtml(d.pelapor)}</div>
                    </div>
                    <div class="detail-info-cell">
                        <div class="detail-info-label">Koordinat</div>
                        <div class="detail-info-value" style="font-size:0.78rem;font-family:monospace;">${d.lat}, ${d.lng}</div>
                    </div>
                </div>`;
        })
        .catch(() => {
            document.getElementById('detailModalBody').innerHTML = `
                <div class="detail-loading">
                    <i class="fas fa-exclamation-circle" style="font-size:2rem;color:#ef4444;margin-bottom:1rem;"></i>
                    <p>Gagal memuat detail laporan</p>
                </div>`;
        });
    };

    /* ── Escape HTML ── */
    function escHtml(s) {
        return String(s || '')
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    /* ── Boot ── */
    document.addEventListener('DOMContentLoaded', init);

    /* ── Resize ── */
    window.addEventListener('resize', () => {
        if (map) map.invalidateSize();
    });

})();
</script>
@endpush