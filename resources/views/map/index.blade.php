@extends('layouts.guest')

@section('title', 'Peta Sebaran - SIPEDULI')

@section('content')

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  PREMIUM FULL-SCREEN MAP LAYOUT                         --}}
{{-- ═══════════════════════════════════════════════════════ --}}
<div class="map-shell">

    {{-- ── NAV & KPIs (Floating Header) ── --}}
    <div class="map-floating-header">
        <div class="nav-brand-card">
            <div class="brand-logo">
                <i class="fas fa-leaf text-emerald-400"></i>
            </div>
            <div class="brand-text">
                <h1>SIPEDULI</h1>
                <p>Peta Sebaran Laporan</p>
            </div>
            <button class="nav-refresh-btn" onclick="refreshMap()" title="Muat Ulang Data">
                <i class="fas fa-sync-alt" id="refreshIcon"></i>
            </button>
        </div>

        <div class="kpi-scroll-container">
            <div class="kpi-chip k-total">
                <div class="kpi-icon"><i class="fas fa-layer-group"></i></div>
                <div class="kpi-info">
                    <span class="kpi-num" id="kpi-total">{{ $statistik['total'] }}</span>
                    <span class="kpi-label">Total</span>
                </div>
            </div>
            <div class="kpi-chip k-pending">
                <div class="kpi-icon"><i class="fas fa-clock"></i></div>
                <div class="kpi-info">
                    <span class="kpi-num" id="kpi-pending">{{ $statistik['pending'] }}</span>
                    <span class="kpi-label">Pending</span>
                </div>
            </div>
            <div class="kpi-chip k-proses">
                <div class="kpi-icon"><i class="fas fa-spinner"></i></div>
                <div class="kpi-info">
                    <span class="kpi-num" id="kpi-proses">{{ $statistik['diverifikasi'] + $statistik['diproses'] }}</span>
                    <span class="kpi-label">Diproses</span>
                </div>
            </div>
            <div class="kpi-chip k-selesai">
                <div class="kpi-icon"><i class="fas fa-check-circle"></i></div>
                <div class="kpi-info">
                    <span class="kpi-num" id="kpi-selesai">{{ $statistik['selesai'] ?? 0 }}</span>
                    <span class="kpi-label">Selesai</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── LEAFLET MAP CONTAINER ── --}}
    <div id="map"></div>

    {{-- ── FLOATING TOOLBAR RIGHT ── --}}
    <div class="map-floating-tools">
        {{-- Counter Badge --}}
        <div class="tool-badge">
            <div class="pulse-dot"></div>
            <i class="fas fa-map-marker-alt text-rose-500" style="color:#f43f5e"></i>
            <span id="markerCount" class="font-bold">{{ $statistik['dengan_lokasi'] }}</span><span class="t-titik">titik</span>
        </div>
        
        {{-- Layer Toggle --}}
        <div class="layer-switcher">
            <button class="layer-btn active" id="layerStreet" onclick="switchLayer('street')" title="Peta Jalan">
                <i class="fas fa-map"></i>
            </button>
            <button class="layer-btn" id="layerSatellite" onclick="switchLayer('satellite')" title="Satelit">
                <i class="fas fa-satellite"></i>
            </button>
        </div>
    </div>

    {{-- ── BOTTOM SHEET FILTER (Premium UI) ── --}}
    <div class="map-bottom-sheet" id="filterPanel">
        {{-- Drag Handle --}}
        <div class="sheet-handle-area" id="filterToggle">
            <div class="sheet-handle"></div>
        </div>
        
        <div class="sheet-header" id="filterHeaderToggle">
            <div class="sheet-title-group">
                <div class="sheet-icon"><i class="fas fa-sliders-h"></i></div>
                <div class="sheet-title-text">
                    <h3>Filter & Pencarian</h3>
                    <p>Gunakan filter untuk menyaring data peta</p>
                </div>
            </div>
            <button class="sheet-collapse-btn"><i class="fas fa-chevron-up" id="filterChevron"></i></button>
        </div>

        <div class="sheet-body" id="filterBody">
            <div class="filter-controls-grid">
                <div class="fc-group">
                    <label>Status Laporan</label>
                    <div class="fc-input-wrap">
                        <i class="fas fa-filter icon-left text-slate-400"></i>
                        <select id="filterStatus" class="fc-select" onchange="loadMarkers()">
                            <option value="all">Semua Status</option>
                            <option value="pending">🟡 Pending</option>
                            <option value="diverifikasi">🔵 Terverifikasi</option>
                            <option value="diproses">🟣 Diproses</option>
                            <option value="selesai">🟢 Selesai</option>
                        </select>
                        <i class="fas fa-chevron-down icon-right text-slate-400"></i>
                    </div>
                </div>
                
                <div class="fc-group fc-search">
                    <label>Pencarian Lokasi/Judul</label>
                    <div class="fc-search-wrap">
                        <i class="fas fa-search icon-left text-slate-400"></i>
                        <input type="text" id="searchInput" class="fc-input" placeholder="Ketik kata kunci…" onkeydown="if(event.key==='Enter') loadMarkers()">
                        <button class="fc-btn-search" onclick="loadMarkers()">
                            <i class="fas fa-search lg-hide"></i> <span>Cari</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="sheet-footer">
                <div class="legend-row">
                    <div class="legend-item"><span class="l-dot" style="background:#f59e0b;box-shadow: 0 0 10px rgba(245,158,11,0.6)"></span> Pending</div>
                    <div class="legend-item"><span class="l-dot" style="background:#3b82f6;box-shadow: 0 0 10px rgba(59,130,246,0.6)"></span> Terverifikasi</div>
                    <div class="legend-item"><span class="l-dot" style="background:#8b5cf6;box-shadow: 0 0 10px rgba(139,92,246,0.6)"></span> Diproses</div>
                    <div class="legend-item"><span class="l-dot" style="background:#10b981;box-shadow: 0 0 10px rgba(16,185,129,0.6)"></span> Selesai</div>
                </div>
                <button class="fc-btn-reset" onclick="resetFilters()">
                    <i class="fas fa-undo-alt me-1"></i> Reset
                </button>
            </div>
        </div>
    </div>

</div>

{{-- ── PREMIUM DETAIL MODAL ── --}}
<div class="modal fade glass-modal" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content premium-modal-content">
            <div class="p-modal-header">
                <div class="p-header-info">
                    <h5 class="p-modal-title" id="modalTitle">Detail Laporan</h5>
                    <span class="p-modal-badge" id="modalBadge"></span>
                </div>
                <button type="button" class="btn-close-glass close-modal-btn" aria-label="Close" data-bs-dismiss="modal" data-dismiss="modal" onclick="closeDetailModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body p-0" id="detailModalBody">
                <div class="detail-loading">
                    <div class="p-spinner"></div>
                    <p>Memuat data detil…</p>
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
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ═══════════════════════════════════════
   GLOBAL & RESET
═══════════════════════════════════════ */
:root {
    --bg-dark: #0f172a;
    --glass-bg: rgba(15, 23, 42, 0.75);
    --glass-border: rgba(255, 255, 255, 0.08);
    --glass-blur: blur(24px);
    --emerald-pri: #10b981;
    --emerald-sec: #059669;
    --text-pri: #f8fafc;
    --text-sec: #94a3b8;
}

*, *::before, *::after { box-sizing: border-box; }

body {
    margin: 0; padding: 0;
    background: var(--bg-dark);
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    overflow: hidden; /* Hide scrollbars on map body */
}

/* ═══════════════════════════════════════
   MAP CONTAINER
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
    background: #1e293b;
}

/* ═══════════════════════════════════════
   HEADER & NAVBAR (FLOATING)
═══════════════════════════════════════ */
.map-floating-header {
    position: absolute;
    top: 1.5rem; left: 1.5rem; right: 1.5rem;
    z-index: 1000;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1.5rem;
    pointer-events: none; /* Let clicks pass through empty space */
}

/* Brand Card */
.nav-brand-card {
    pointer-events: auto;
    display: flex;
    align-items: center;
    gap: 1rem;
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border: 1px solid var(--glass-border);
    padding: 0.75rem 1.25rem;
    border-radius: 20px;
    box-shadow: 0 10px 40px -10px rgba(0,0,0,0.5);
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.nav-brand-card:hover { transform: translateY(-2px); border-color: rgba(16,185,129,0.3); }

.brand-logo {
    width: 42px; height: 42px;
    background: rgba(16,185,129,0.15);
    border: 1px solid rgba(16,185,129,0.3);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.25rem;
    box-shadow: inset 0 0 20px rgba(16,185,129,0.1);
}
.brand-text h1 { margin: 0; font-size: 1.15rem; font-weight: 800; color: var(--text-pri); letter-spacing: 0.5px; line-height: 1.2; }
.brand-text p { margin: 0; font-size: 0.7rem; color: var(--text-sec); font-weight: 500; letter-spacing: 0.5px; text-transform: uppercase; }

.nav-refresh-btn {
    margin-left: 0.5rem;
    width: 38px; height: 38px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.08);
    background: rgba(255,255,255,0.05);
    color: var(--text-pri);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: all 0.25s ease;
}
.nav-refresh-btn:hover { background: rgba(16,185,129,0.8); border-color: #10b981; box-shadow: 0 0 15px rgba(16,185,129,0.4); }
.nav-refresh-btn.spinning i { animation: spin 1s cubic-bezier(0.4, 0, 0.2, 1) infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

/* KPI Scroll Row */
.kpi-scroll-container {
    pointer-events: auto;
    display: flex;
    gap: 0.75rem;
    overflow-x: auto;
    padding-bottom: 0.5rem;
    flex-wrap: nowrap;
    -ms-overflow-style: none; scrollbar-width: none;
}
.kpi-scroll-container::-webkit-scrollbar { display: none; }

.kpi-chip {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.6rem 1rem;
    border-radius: 16px;
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border: 1px solid var(--glass-border);
    box-shadow: 0 8px 32px -8px rgba(0,0,0,0.4);
    flex-shrink: 0;
    transition: all 0.3s ease;
}
.kpi-chip:hover { transform: translateY(-3px); background: rgba(30, 41, 59, 0.85); border-color: rgba(255,255,255,0.15); }

.kpi-icon {
    width: 32px; height: 32px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.9rem; color: #fff;
}
.k-total .kpi-icon { background: linear-gradient(135deg, #6366f1, #4f46e5); box-shadow: 0 4px 12px rgba(99,102,241,0.4); }
.k-pending .kpi-icon { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 4px 12px rgba(245,158,11,0.4); }
.k-proses .kpi-icon { background: linear-gradient(135deg, #3b82f6, #2563eb); box-shadow: 0 4px 12px rgba(59,130,246,0.4); }
.k-selesai .kpi-icon { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 12px rgba(16,185,129,0.4); }

.kpi-info { display: flex; flex-direction: column; }
.kpi-num { font-size: 1.05rem; font-weight: 800; color: var(--text-pri); line-height: 1.1; }
.kpi-label { font-size: 0.65rem; color: var(--text-sec); text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px; }


/* ═══════════════════════════════════════
   FLOATING TOOLS (RIGHT)
═══════════════════════════════════════ */
.map-floating-tools {
    position: absolute;
    bottom: 7rem; right: 1.5rem;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 1rem;
    transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.tool-badge {
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    border: 1px solid var(--glass-border);
    border-radius: 50px;
    padding: 0.5rem 1rem;
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.85rem; color: var(--text-pri);
    box-shadow: 0 8px 24px rgba(0,0,0,0.4);
}
.pulse-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: #f43f5e;
    box-shadow: 0 0 10px #f43f5e;
    animation: pulse 2s infinite;
}
@keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(244,63,94,0.7); } 70% { box-shadow: 0 0 0 6px rgba(244,63,94,0); } 100% { box-shadow: 0 0 0 0 rgba(244,63,94,0); } }

.layer-switcher {
    display: flex; flex-direction: column; gap: 0.5rem;
}
.layer-btn {
    width: 46px; height: 46px;
    border-radius: 16px;
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    border: 1px solid var(--glass-border);
    color: var(--text-sec); font-size: 1.1rem;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    box-shadow: 0 8px 24px rgba(0,0,0,0.3);
    transition: all 0.3s ease;
}
.layer-btn:hover { background: rgba(30,41,59,0.8); border-color: var(--text-sec); color: var(--text-pri); transform: scale(1.05); }
.layer-btn.active {
    background: linear-gradient(135deg, var(--emerald-pri), var(--emerald-sec));
    border-color: rgba(255,255,255,0.3); color: #fff;
    box-shadow: 0 8px 24px rgba(16,185,129,0.4);
}

/* ═══════════════════════════════════════
   BOTTOM SHEET FILTER (PREMIUM)
═══════════════════════════════════════ */
.map-bottom-sheet {
    position: absolute;
    bottom: 1.5rem; left: 1.5rem;
    z-index: 1001;
    width: 440px;
    background: rgba(15,23,42,0.85);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border: 1px solid var(--glass-border);
    border-radius: 24px;
    box-shadow: 0 20px 60px -10px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1);
    transition: all 0.5s cubic-bezier(0.34, 1.15, 0.64, 1);
    overflow: hidden;
}

/* Sheet Top Grabber (Only visible on mobile effectively, but aesthetic on desktop) */
.sheet-handle-area { display: none; width: 100%; padding: 12px 0 0; justify-content: center; cursor: pointer; }
.sheet-handle { width: 40px; height: 5px; border-radius: 50px; background: rgba(255,255,255,0.2); }

.sheet-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1.25rem 1.5rem;
    cursor: pointer; user-select: none;
    border-bottom: 1px solid rgba(255,255,255,0.04);
}
.sheet-title-group { display: flex; align-items: center; gap: 1rem; }
.sheet-icon {
    width: 36px; height: 36px; border-radius: 12px;
    background: rgba(16,185,129,0.15); color: var(--emerald-pri);
    display: flex; align-items: center; justify-content: center; font-size: 1rem;
}
.sheet-title-text h3 { margin: 0; font-size: 1rem; font-weight: 700; color: var(--text-pri); }
.sheet-title-text p { margin: 0; font-size: 0.7rem; color: var(--text-sec); }
.sheet-collapse-btn {
    background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
    width: 32px; height: 32px; border-radius: 50%; color: var(--text-sec);
    display: flex; align-items: center; justify-content: center; transition: all 0.3s;
}
.sheet-header:hover .sheet-collapse-btn { background: rgba(255,255,255,0.1); color: var(--text-pri); }

.map-bottom-sheet.collapsed .sheet-collapse-btn { transform: rotate(180deg); }
.map-bottom-sheet.collapsed .sheet-body { display: none; }

.sheet-body { padding: 1.25rem 1.5rem 1.5rem; }

.filter-controls-grid { display: flex; flex-direction: column; gap: 1.25rem; margin-bottom: 1.25rem; }
.fc-group label { display: block; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-sec); margin-bottom: 0.5rem; }
.fc-input-wrap, .fc-search-wrap { position: relative; display: flex; align-items: center; }

.icon-left { position: absolute; left: 1rem; pointer-events: none; }
.icon-right { position: absolute; right: 1rem; pointer-events: none; font-size: 0.8rem; }

.fc-select, .fc-input {
    width: 100%;
    background: rgba(0,0,0,0.2) !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    border-radius: 14px;
    padding: 0.8rem 1rem 0.8rem 2.75rem;
    color: var(--text-pri) !important;
    font-size: 0.9rem; font-family: 'Outfit', sans-serif; font-weight: 500;
    transition: all 0.3s; appearance: none;
}
.fc-input { padding-right: 90px; }
.fc-select:focus, .fc-input:focus { border-color: var(--emerald-pri) !important; box-shadow: 0 0 0 3px rgba(16,185,129,0.15) !important; outline: none; }
.fc-select option { background: #1e293b; color: #fff; }

.fc-btn-search {
    position: absolute; right: 0.4rem;
    background: linear-gradient(135deg, var(--emerald-pri), var(--emerald-sec));
    border: none; color: #fff; border-radius: 10px;
    padding: 0.5rem 1.25rem; font-size: 0.85rem; font-weight: 600;
    cursor: pointer; transition: all 0.2s;
    box-shadow: 0 4px 12px rgba(16,185,129,0.3);
}
.fc-btn-search:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(16,185,129,0.4); }

.sheet-footer { display: flex; align-items: center; justify-content: space-between; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 1.25rem; }
.legend-row { display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center; }
.legend-item { display: flex; align-items: center; gap: 0.4rem; font-size: 0.75rem; color: var(--text-sec); font-weight: 500; }
.l-dot { width: 8px; height: 8px; border-radius: 50%; }

.fc-btn-reset {
    background: rgba(244,63,94,0.1); border: 1px solid rgba(244,63,94,0.2);
    color: #f43f5e; border-radius: 10px; padding: 0.5rem 1rem;
    font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.2s;
    flex-shrink: 0;
}
.fc-btn-reset:hover { background: #f43f5e; color: #fff; box-shadow: 0 4px 12px rgba(244,63,94,0.3); }

/* ═══════════════════════════════════════
   PREMIUM POPUP & CLUSTERS
═══════════════════════════════════════ */
.leaflet-popup-content-wrapper {
    background: rgba(15,23,42,0.95) !important;
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border) !important;
    border-radius: 20px !important;
    box-shadow: 0 24px 60px rgba(0,0,0,0.6) !important;
    padding: 0 !important; overflow: hidden;
}
.leaflet-popup-tip-container { display: none; }
.leaflet-popup-content { margin: 0 !important; width: 280px !important; }
.leaflet-popup-close-button {
    color: rgba(255,255,255,0.8) !important;
    background: rgba(0,0,0,0.3) !important;
    border-radius: 50% !important;
    width: 28px !important; height: 28px !important;
    line-height: 28px !important; text-align: center !important;
    top: 10px !important; right: 10px !important; padding: 0 !important;
    font-size: 1rem !important; transition: all 0.2s !important;
}
.leaflet-popup-close-button:hover { background: #f43f5e !important; color: #fff !important; }

.sip-popup { font-family: 'Outfit', sans-serif; color: #f8fafc; }
.sip-popup-img { width: 100%; height: 140px; object-fit: cover; display: block; border-bottom: 1px solid rgba(255,255,255,0.05); }
.sip-popup-img-placeholder { width: 100%; height: 110px; background: linear-gradient(135deg, rgba(16,185,129,0.1), rgba(99,102,241,0.1)); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: rgba(255,255,255,0.15); border-bottom: 1px solid rgba(255,255,255,0.05); }

.sip-popup-body { padding: 1.25rem; }
.sip-popup-title { font-size: 1.05rem; font-weight: 700; margin-bottom: 10px; line-height: 1.3; }
.sip-popup-r { display: flex; align-items: flex-start; gap: 8px; font-size: 0.8rem; color: var(--text-sec); margin-bottom: 8px; }
.sip-popup-r i { margin-top: 3px; font-size: 0.85rem; color: var(--emerald-pri); width: 14px; text-align: center; }

.sip-popup-footer { display: flex; align-items: center; justify-content: space-between; margin-top: 16px; padding-top: 12px; border-top: 1px dashed rgba(255,255,255,0.1); }
.sp-badge { font-size: 0.7rem; font-weight: 700; padding: 4px 10px; border-radius: 50px; text-transform: uppercase; letter-spacing: 0.5px; }
.sp-btn { background: #fff; color: #0f172a; border: none; border-radius: 10px; padding: 5px 12px; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 12px rgba(255,255,255,0.15); }
.sp-btn:hover { background: var(--emerald-pri); color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.4); }

/* Clusters Override */
.marker-cluster-small, .marker-cluster-medium, .marker-cluster-large { background: none; }
.marker-cluster div { color: #fff; font-weight: 800; font-family: 'Outfit'; font-size: 0.85rem; }

/* Leaflet Overrides */
.leaflet-control-zoom { border: none !important; box-shadow: 0 10px 30px rgba(0,0,0,0.5) !important; margin-right: 1.5rem !important; margin-bottom: 1.5rem !important; }
.leaflet-control-zoom a { background: rgba(15,23,42,0.85) !important; backdrop-filter: blur(12px) !important; color: var(--text-pri) !important; border: 1px solid var(--glass-border) !important; width: 44px !important; height: 44px !important; line-height: 42px !important; font-size: 1.2rem !important; transition: all 0.2s !important; }
.leaflet-control-zoom a:first-child { border-top-left-radius: 16px !important; border-top-right-radius: 16px !important; border-bottom: none !important; }
.leaflet-control-zoom a:last-child { border-bottom-left-radius: 16px !important; border-bottom-right-radius: 16px !important; }
.leaflet-control-zoom a:hover { background: var(--emerald-pri) !important; border-color: var(--emerald-pri) !important; color: #fff !important; }
.leaflet-control-attribution { background: transparent !important; color: rgba(255,255,255,0.3) !important; text-shadow: 0 1px 2px rgba(0,0,0,0.8); }
.leaflet-control-attribution a { color: rgba(255,255,255,0.6) !important; }

/* ═══════════════════════════════════════
   PREMIUM MODAL DETAIL
═══════════════════════════════════════ */
.glass-modal .modal-dialog { position: relative; pointer-events: none; }
.premium-modal-content {
    pointer-events: auto; background: rgba(15,23,42,0.95); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
    border: 1px solid var(--glass-border); border-radius: 28px; box-shadow: 0 30px 80px rgba(0,0,0,0.7); overflow: hidden;
}
.p-modal-header { display: flex; align-items: flex-start; justify-content: space-between; padding: 1.5rem; background: linear-gradient(135deg, rgba(255,255,255,0.02), rgba(0,0,0,0.1)); border-bottom: 1px solid rgba(255,255,255,0.05); }
.p-header-info { display: flex; flex-direction: column; gap: 6px; }
.p-modal-title { font-size: 1.25rem; font-weight: 800; color: #fff; margin: 0; font-family: 'Outfit'; }
.btn-close-glass { width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: var(--text-sec); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; }
.btn-close-glass:hover { background: #f43f5e; color: #fff; border-color: #f43f5e; box-shadow: 0 0 15px rgba(244,63,94,0.4); transform: rotate(90deg); }

.detail-loading { padding: 4rem 2rem; text-align: center; }
.p-spinner { width: 44px; height: 44px; border: 4px solid rgba(16,185,129,0.1); border-top-color: var(--emerald-pri); border-radius: 50%; animation: spin 0.8s linear infinite; margin: 0 auto 1.5rem; }

.p-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1px; background: rgba(255,255,255,0.05); }
.p-cell { background: rgba(15,23,42,0.6); padding: 1.25rem; }
.p-cell.full { grid-column: 1 / -1; }
.p-lbl { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-sec); margin-bottom: 6px; }
.p-val { font-size: 0.95rem; font-weight: 500; color: var(--text-pri); line-height: 1.5; }
.p-img { width: 100%; max-height: 350px; object-fit: cover; border-bottom: 1px solid rgba(255,255,255,0.05); cursor: zoom-in; transition: opacity 0.3s; }
.p-img:hover { opacity: 0.85; }

/* ═══════════════════════════════════════
   ULTRA RESPONSIVE (MOBILE)
═══════════════════════════════════════ */
@media (max-width: 800px) {
    /* Header adapts */
    .map-floating-header { flex-direction: column; top: 1rem; left: 1rem; right: 1rem; gap: 1rem; }
    .nav-brand-card { width: 100%; justify-content: space-between; border-radius: 24px; padding: 0.8rem 1rem; }
    .nav-brand-card .brand-text { flex: 1; }
    
    .kpi-scroll-container { width: 100%; padding-bottom: 0px; }
    .kpi-chip { border-radius: 18px; padding: 0.5rem 0.8rem; }
    
    /* Bottom Sheet transforms into true bottom sheet */
    .map-bottom-sheet { 
        bottom: 0; left: 0; right: 0; width: 100%; 
        border-radius: 30px 30px 0 0; border-bottom: none; border-left: none; border-right: none;
        border-top: 1px solid rgba(255,255,255,0.15);
        box-shadow: 0 -10px 40px rgba(0,0,0,0.6);
    }
    .sheet-handle-area { display: flex; } /* Show grabber */
    .sheet-collapse-btn { display: none; } /* Hide chevron on mobile, grabber indicates swipe/tap */
    
    .map-bottom-sheet.collapsed { transform: translateY(calc(100% - 75px)); }
    .map-bottom-sheet.collapsed .sheet-body { display: inherit; opacity: 0; pointer-events: none; transition: opacity 0.2s; }
    .map-bottom-sheet:not(.collapsed) .sheet-body { opacity: 1; transition: opacity 0.5s 0.2s; }
    
    /* Move floating tools */
    .map-floating-tools { bottom: 95px; right: 1rem; transition: transform 0.5s cubic-bezier(0.34, 1.15, 0.64, 1); }
    .map-bottom-sheet:not(.collapsed) ~ .map-floating-tools { transform: translateY(-380px); }
    
    .leaflet-control-zoom { display: none !important; } /* Hide default zoom on mobile */
    .fc-btn-search span { display: none; }
    .lg-hide { display: block !important; margin: 0; }
    .fc-btn-search { padding: 0.6rem 1rem; }
}
@media (min-width: 801px) {
    .lg-hide { display: none; }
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
        layerStreet = L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '© OpenStreetMap, © CartoDB',
            maxZoom: 19
        });
        layerSatellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: '© Esri',
            maxZoom: 19
        });

        // Initialize Map
        map = L.map('map', {
            center: [CENTER_LAT, CENTER_LNG],
            zoom: 13,
            zoomControl: false,
            layers: [layerStreet]
        });

        // Add sleek zoom control on desktop
        if(window.innerWidth > 800) {
            L.control.zoom({ position: 'bottomright' }).addTo(map);
        }

        // Auto collapse filter on mobile
        if (window.innerWidth <= 800) {
            document.getElementById('filterPanel').classList.add('collapsed');
        }

        // Setup Cluster
        clusterGroup = L.markerClusterGroup({
            showCoverageOnHover: false,
            maxClusterRadius: 50,
            spiderfyOnMaxZoom: true,
            iconCreateFunction: function (cluster) {
                const count = cluster.getChildCount();
                const size = count < 10 ? 40 : count < 50 ? 50 : 60;
                let c1, c2, s;
                if(count < 10) { c1='#10b981'; c2='#059669'; s='rgba(16,185,129,0.5)'; }
                else if(count < 50) { c1='#3b82f6'; c2='#2563eb'; s='rgba(59,130,246,0.5)'; }
                else { c1='#f43f5e'; c2='#e11d48'; s='rgba(244,63,94,0.5)'; }
                
                return L.divIcon({
                    html: `<div style="
                        width:${size}px;height:${size}px;
                        background:linear-gradient(135deg, ${c1}, ${c2});
                        border:3px solid rgba(255,255,255,0.9);
                        border-radius:50%;
                        display:flex;align-items:center;justify-content:center;
                        color:#fff;font-weight:800;font-size:0.9rem;
                        box-shadow:0 8px 24px ${s};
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
            
            // On mobile, if we successfully searched, collapse the sheet automatically
            if(window.innerWidth <= 800 && search !== '') {
                document.getElementById('filterPanel').classList.add('collapsed');
            }
            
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
                width:40px;height:40px;
                background:${cfg.color};
                border:3px solid rgba(255,255,255,0.95);
                border-radius:50% 50% 50% 0;
                transform:rotate(-45deg);
                box-shadow:0 10px 20px ${cfg.shadow};
                display:flex;align-items:center;justify-content:center;
            "><i class="fas ${cfg.icon}" style="transform:rotate(45deg);color:#fff;font-size:0.85rem;"></i></div>`,
            className: '',
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -45]
        });

        const marker = L.marker([laporan.lat, laporan.lng], { icon });
        marker.bindPopup(buildPopup(laporan), { maxWidth: 300, minWidth: 260, offset: L.point(0, -5) });
        return marker;
    }

    /* ── Build Popup ── */
    function buildPopup(l) {
        const cfg = statusConfig(l.status);
        const deskripsi = l.deskripsi.length > 80 ? l.deskripsi.slice(0, 80) + '…' : l.deskripsi;

        const imgHtml = l.foto
            ? `<img src="${l.foto}" class="sip-popup-img" onclick="showFullImg('${l.foto}')">`
            : `<div class="sip-popup-img-placeholder"><i class="fas fa-image"></i></div>`;

        return `<div class="sip-popup">
            ${imgHtml}
            <div class="sip-popup-body">
                <div class="sip-popup-title">${escHtml(l.judul)}</div>
                <div class="sip-popup-r"><i class="fas fa-align-left"></i><span>${escHtml(deskripsi)}</span></div>
                <div class="sip-popup-r"><i class="fas fa-map-marker-alt text-rose-500"></i><span>${escHtml(l.lokasi)}</span></div>
                <div class="sip-popup-r"><i class="fas fa-calendar-alt"></i><span>${escHtml(l.tanggal)}</span></div>
                
                <div class="sip-popup-footer">
                    <span class="sp-badge" style="background:${cfg.color}15;color:${cfg.color};border:1px solid ${cfg.color}40;">
                        ${escHtml(l.status_text)}
                    </span>
                    <button class="sp-btn" onclick="showDetail(${l.id})">
                        <i class="fas fa-arrow-right"></i> Detail
                    </button>
                </div>
            </div>
        </div>`;
    }

    /* ── Status Config ── */
    function statusConfig(status) {
        const map = {
            pending:      { color: '#f59e0b', shadow: 'rgba(245,158,11,0.5)',  icon: 'fa-clock' },
            diverifikasi: { color: '#3b82f6', shadow: 'rgba(59,130,246,0.5)',  icon: 'fa-check' },
            diproses:     { color: '#8b5cf6', shadow: 'rgba(139,92,246,0.5)',  icon: 'fa-spinner' },
            selesai:      { color: '#10b981', shadow: 'rgba(16,185,129,0.5)',  icon: 'fa-check-double' },
        };
        return map[status] || { color: '#64748b', shadow: 'rgba(100,116,139,0.5)', icon: 'fa-question' };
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
    function startRefresh() { document.getElementById('refreshIcon').parentElement.classList.add('spinning'); }
    function stopRefresh() { document.getElementById('refreshIcon').parentElement.classList.remove('spinning'); }

    /* ── Reset Filters ── */
    window.resetFilters = function () {
        document.getElementById('filterStatus').value = 'all';
        document.getElementById('searchInput').value = '';
        loadMarkers();
    };

    /* ── Filter Panel Toggle ── */
    function initFilterToggle() {
        const toggleSheet = () => document.getElementById('filterPanel').classList.toggle('collapsed');
        document.getElementById('filterToggle').addEventListener('click', toggleSheet);
        document.getElementById('filterHeaderToggle').addEventListener('click', toggleSheet);
    }

    /* ── Show Full Image ── */
    window.showFullImg = function (src) {
        Swal.fire({
            imageUrl: src,
            imageAlt: 'Foto Bukti',
            background: '#0f172a',
            color: '#f8fafc',
            width: Math.min(window.innerWidth * 0.9, 800),
            padding: '1em',
            showConfirmButton: false,
            showCloseButton: true,
            customClass: { popup: 'rounded-3xl border border-slate-700' }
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
            color: '#f8fafc',
            customClass: { popup: 'border border-slate-700' }
        });
    }

    /* ── Show Detail Modal (Singleton) ── */
    let detailModalInstance = null;

    window.closeDetailModal = function() {
        if (detailModalInstance) {
            detailModalInstance.hide();
        }
    };

    window.showDetail = function (id) {
        const modalEl = document.getElementById('detailModal');
        
        if (!detailModalInstance) {
            // Coba ambil instance yang sudah ada atau buat baru
            detailModalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            const closeBtn = modalEl.querySelector('.close-modal-btn');
            if (closeBtn) closeBtn.addEventListener('click', window.closeDetailModal);
        }

        document.getElementById('detailModalBody').innerHTML = `
            <div class="detail-loading">
                <div class="p-spinner"></div>
                <p class="text-slate-400">Memuat data secara detil…</p>
            </div>`;
        document.getElementById('modalTitle').textContent = 'Detail Laporan';
        document.getElementById('modalBadge').textContent = '';
        detailModalInstance.show();

        fetch(`/map/laporan/${id}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(d => {
            const cfg = statusConfig(d.status);
            const badge = document.getElementById('modalBadge');
            badge.textContent = d.status_text;
            badge.style.cssText = `background:${cfg.color}15;color:${cfg.color};border:1px solid ${cfg.color}30; padding: 4px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;`;
            document.getElementById('modalTitle').textContent = d.judul;

            const fotoHtml = d.foto
                ? `<img src="${d.foto}" class="p-img" onclick="showFullImg('${d.foto}')">`
                : `<div style="padding:4rem;text-align:center;color:#475569;background:rgba(255,255,255,0.02);border-bottom:1px solid rgba(255,255,255,0.05)"><i class="fas fa-image" style="font-size:3rem;margin-bottom:1rem;display:block;"></i>Tidak ada foto</div>`;

            document.getElementById('detailModalBody').innerHTML = `
                ${fotoHtml}
                <div class="p-grid">
                    <div class="p-cell full">
                        <div class="p-lbl">Deskripsi Laporan</div>
                        <div class="p-val">${escHtml(d.deskripsi)}</div>
                    </div>
                    <div class="p-cell">
                        <div class="p-lbl">Lokasi Kejadian</div>
                        <div class="p-val"><i class="fas fa-map-marker-alt text-rose-500 me-2"></i>${escHtml(d.lokasi)}</div>
                    </div>
                    <div class="p-cell">
                        <div class="p-lbl">Tanggal Lapor</div>
                        <div class="p-val"><i class="fas fa-calendar-alt text-emerald-500 me-2"></i>${escHtml(d.tanggal)}</div>
                    </div>
                    <div class="p-cell">
                        <div class="p-lbl">Pelapor</div>
                        <div class="p-val"><i class="fas fa-user text-indigo-400 me-2"></i>${escHtml(d.pelapor)}</div>
                    </div>
                    <div class="p-cell">
                        <div class="p-lbl">Sistem Koordinat</div>
                        <div class="p-val" style="font-family: monospace; font-size: 0.85rem; color:#94a3b8"><i class="fas fa-crosshairs me-2 text-slate-500"></i>${d.lat}, ${d.lng}</div>
                    </div>
                </div>`;
        })
        .catch(() => {
            document.getElementById('detailModalBody').innerHTML = `
                <div class="detail-loading">
                    <i class="fas fa-exclamation-triangle text-rose-500" style="font-size:3rem;margin-bottom:1rem;display:block;"></i>
                    <p class="text-slate-400">Gagal menarik data dari server</p>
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