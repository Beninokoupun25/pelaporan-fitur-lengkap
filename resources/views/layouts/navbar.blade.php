{{--
╔═══════════════════════════════════════════════════════════════╗
║  SIPEDULI — Navbar Partial (Semua Role)                       ║
║  Path: resources/views/layouts/partials/navbar.blade.php      ║
║  Panggil: @include('layouts.partials.navbar')                 ║
║  Role: admin | petugas | masyarakat                           ║
╚═══════════════════════════════════════════════════════════════╝
--}}

@php
    $user        = Auth::user();
    $isAdmin     = $user->isAdmin();
    $isPetugas   = $user->isPetugas();
    $isMasyarakat= !$isAdmin && !$isPetugas;

    /* ── Inisial avatar dari nama ── */
    $initials = collect(explode(' ', $user->name))
                    ->take(2)
                    ->map(fn($w) => strtoupper(substr($w,0,1)))
                    ->implode('');

    /* ── Hitung notifikasi belum dibaca ── */
    $notifCount = \App\Models\Notifikasi::where('user_id', Auth::id())
                    ->where('is_read', false)
                    ->count();

    /* ── Route profile dinamis ── */
    $profileRoute = $isAdmin
        ? route('admin.profile.index')
        : ($isPetugas
            ? route('petugas.profile.index')
            : route('masyarakat.profile.index'));

    /* ── Route dashboard dinamis ── */
    $dashRoute = $isAdmin
        ? route('admin.dashboard')
        : ($isPetugas
            ? route('petugas.dashboard')
            : route('masyarakat.dashboard'));

    /* ── Label & warna badge role ── */
    $roleName  = $isAdmin ? 'Admin' : ($isPetugas ? 'Petugas' : 'Masyarakat');
    $roleClass = $isAdmin ? 'badge-admin' : ($isPetugas ? 'badge-petugas' : 'badge-user');
@endphp

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  STYLES                                                 --}}
{{-- ═══════════════════════════════════════════════════════ --}}
<style>
/* ── Variables ── */
:root {
    --primary:       #10b981;
    --primary-dark:  #059669;
    --secondary:     #6366f1;
    --accent:        #f59e0b;
    --dark:          #1e293b;
    --gray:          #64748b;
    --gradient-nav:  linear-gradient(135deg, #6366f1 0%, #10b981 100%);
    --nav-h:         64px;
    --nav-shadow:    0 4px 24px rgba(0,0,0,0.14);
}

/* ── Navbar Shell ── */
.sip-nav {
    background: var(--gradient-nav);
    height: var(--nav-h);
    position: sticky;
    top: 0;
    z-index: 1040;
    box-shadow: var(--nav-shadow);
    font-family: 'Inter', sans-serif;
    border-bottom: 1px solid rgba(255,255,255,0.12);
}

.sip-nav-inner {
    max-width: 1400px;
    margin: 0 auto;
    height: 100%;
    padding: 0 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

/* ── Brand ── */
.sip-brand {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    flex-shrink: 0;
    margin-right: 1.25rem;
}
.sip-brand-icon {
    width: 34px; height: 34px;
    background: rgba(255,255,255,0.18);
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; color: var(--accent);
    transition: all 0.25s;
    flex-shrink: 0;
}
.sip-brand:hover .sip-brand-icon { background: rgba(255,255,255,0.28); transform: rotate(-8deg); }
.sip-brand-name {
    font-size: 1.2rem; font-weight: 800;
    color: #fff; letter-spacing: -0.5px; line-height: 1;
}
.sip-role-badge {
    font-size: 0.58rem; font-weight: 700; letter-spacing: 0.5px;
    text-transform: uppercase;
    padding: 0.18rem 0.5rem; border-radius: 50px;
}
.badge-admin    { background: rgba(239,68,68,0.25);   color: #fca5a5; border: 1px solid rgba(239,68,68,0.35); }
.badge-petugas  { background: rgba(245,158,11,0.25);  color: #fcd34d; border: 1px solid rgba(245,158,11,0.35); }
.badge-user     { background: rgba(255,255,255,0.15); color: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.25); }

/* ── Nav Links (Desktop) ── */
.sip-links {
    display: flex; align-items: center; gap: 0.1rem;
    flex: 1; list-style: none; margin: 0; padding: 0;
}
.sip-link {
    display: flex; align-items: center; gap: 0.45rem;
    color: rgba(255,255,255,0.82);
    text-decoration: none;
    font-size: 0.86rem; font-weight: 500;
    padding: 0.45rem 0.875rem;
    border-radius: 8px;
    transition: all 0.2s;
    white-space: nowrap;
    position: relative;
}
.sip-link i { font-size: 0.82rem; }
.sip-link:hover { color: #fff; background: rgba(255,255,255,0.12); }
.sip-link.active {
    color: #fff; font-weight: 600;
    background: rgba(255,255,255,0.18);
}
.sip-link.active::after {
    content: ''; position: absolute;
    bottom: -1px; left: 50%; transform: translateX(-50%);
    width: 18px; height: 2px;
    background: #fff; border-radius: 1px;
}

/* ── Right Side ── */
.sip-right {
    display: flex; align-items: center; gap: 0.5rem;
    margin-left: auto; flex-shrink: 0;
}

/* Peta shortcut */
.sip-map-btn {
    display: flex; align-items: center; gap: 0.4rem;
    color: rgba(255,255,255,0.85); text-decoration: none;
    font-size: 0.82rem; font-weight: 500;
    padding: 0.4rem 0.875rem; border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.22);
    transition: all 0.2s;
}
.sip-map-btn:hover {
    background: rgba(255,255,255,0.12); color: #fff;
    border-color: rgba(255,255,255,0.38);
}

/* Notification bell */
.sip-notif {
    position: relative; flex-shrink: 0;
    width: 38px; height: 38px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.22);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: rgba(255,255,255,0.85);
    text-decoration: none; font-size: 0.9rem;
    transition: all 0.2s; cursor: pointer;
}
.sip-notif:hover { background: rgba(255,255,255,0.2); color: #fff; border-color: rgba(255,255,255,0.38); }
.sip-notif-badge {
    position: absolute; top: -5px; right: -5px;
    min-width: 18px; height: 18px;
    background: #ef4444; border: 2px solid #6366f1;
    border-radius: 50px; padding: 0 3px;
    font-size: 0.6rem; font-weight: 700; color: #fff;
    display: flex; align-items: center; justify-content: center;
    animation: pulse-badge 2s ease-in-out infinite;
}
@keyframes pulse-badge {
    0%,100% { box-shadow: 0 0 0 0 rgba(239,68,68,0.5); }
    50%      { box-shadow: 0 0 0 4px rgba(239,68,68,0); }
}

/* Notification Dropdown */
.sip-notif-dropdown {
    position: absolute; top: calc(100% + 10px); right: 0;
    width: 340px;
    background: #fff; border-radius: 16px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    border: 1px solid rgba(0,0,0,0.06);
    display: none; z-index: 2000;
    overflow: hidden;
}
.sip-notif-dropdown.open { display: block; animation: dd-in 0.2s ease; }
@keyframes dd-in {
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
}
.notif-dd-head {
    padding: 1rem 1.25rem 0.75rem;
    border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; justify-content: space-between;
}
.notif-dd-head h6 {
    font-size: 0.875rem; font-weight: 700; color: var(--dark); margin: 0;
}
.notif-dd-mark {
    font-size: 0.75rem; color: var(--primary);
    text-decoration: none; font-weight: 600;
}
.notif-dd-mark:hover { text-decoration: underline; }
.notif-dd-list { max-height: 300px; overflow-y: auto; }
.notif-dd-item {
    display: flex; gap: 0.75rem;
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid #f8fafc;
    text-decoration: none;
    transition: background 0.15s;
}
.notif-dd-item:hover { background: #f8fafc; }
.notif-dd-item.unread { background: rgba(16,185,129,0.04); }
.notif-dd-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: var(--primary); flex-shrink: 0; margin-top: 5px;
}
.notif-dd-item.unread .notif-dd-dot { background: var(--primary); }
.notif-dd-item:not(.unread) .notif-dd-dot { background: #e2e8f0; }
.notif-dd-title { font-size: 0.82rem; font-weight: 600; color: var(--dark); margin-bottom: 0.15rem; }
.notif-dd-msg   { font-size: 0.77rem; color: var(--gray); line-height: 1.4; }
.notif-dd-time  { font-size: 0.7rem; color: #94a3b8; margin-top: 0.2rem; }
.notif-dd-empty { padding: 2rem 1.25rem; text-align: center; }
.notif-dd-empty i { font-size: 2rem; color: #e2e8f0; margin-bottom: 0.5rem; display: block; }
.notif-dd-empty p { font-size: 0.82rem; color: var(--gray); margin: 0; }
.notif-dd-foot {
    padding: 0.75rem 1.25rem;
    border-top: 1px solid #f1f5f9; text-align: center;
}
.notif-dd-foot a {
    font-size: 0.8rem; color: var(--primary);
    font-weight: 600; text-decoration: none;
}
.notif-dd-foot a:hover { text-decoration: underline; }

/* User trigger */
.sip-user-trigger {
    display: flex; align-items: center; gap: 0.6rem;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.22);
    border-radius: 10px;
    padding: 0.4rem 0.75rem 0.4rem 0.5rem;
    cursor: pointer; color: #fff;
    transition: all 0.2s; position: relative;
    user-select: none;
}
.sip-user-trigger:hover { background: rgba(255,255,255,0.2); border-color: rgba(255,255,255,0.38); }
.sip-avatar {
    width: 28px; height: 28px; border-radius: 8px;
    background: rgba(255,255,255,0.25);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.7rem; font-weight: 800; color: #fff;
    flex-shrink: 0; overflow: hidden; letter-spacing: 0;
}
.sip-avatar img { width: 100%; height: 100%; object-fit: cover; border-radius: 8px; }
.sip-uname {
    font-size: 0.82rem; font-weight: 600; color: #fff;
    max-width: 120px; overflow: hidden;
    text-overflow: ellipsis; white-space: nowrap;
    line-height: 1;
}
.sip-user-trigger .fa-chevron-down {
    font-size: 0.65rem; color: rgba(255,255,255,0.7);
    transition: transform 0.2s; flex-shrink: 0;
}
.sip-user-trigger.open .fa-chevron-down { transform: rotate(180deg); }

/* User Dropdown */
.sip-user-dropdown {
    position: absolute; top: calc(100% + 10px); right: 0;
    width: 240px;
    background: #fff; border-radius: 16px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.14);
    border: 1px solid rgba(0,0,0,0.06);
    display: none; z-index: 2000; overflow: hidden;
}
.sip-user-dropdown.open { display: block; animation: dd-in 0.2s ease; }
.user-dd-head {
    padding: 1.1rem 1.1rem 0.875rem;
    background: linear-gradient(135deg, rgba(99,102,241,0.06), rgba(16,185,129,0.06));
    border-bottom: 1px solid #f1f5f9;
}
.user-dd-name { font-size: 0.9rem; font-weight: 700; color: var(--dark); margin-bottom: 0.1rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.user-dd-email { font-size: 0.72rem; color: var(--gray); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.user-dd-role {
    display: inline-block; margin-top: 0.4rem;
    font-size: 0.62rem; font-weight: 700; letter-spacing: 0.5px;
    text-transform: uppercase; padding: 0.15rem 0.5rem; border-radius: 50px;
}
.user-dd-role.r-admin    { background: rgba(239,68,68,0.1);   color: #dc2626; }
.user-dd-role.r-petugas  { background: rgba(245,158,11,0.1);  color: #d97706; }
.user-dd-role.r-masyarakat{ background: rgba(16,185,129,0.1); color: var(--primary-dark); }
.user-dd-body { padding: 0.5rem; }
.user-dd-item {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.6rem 0.75rem; border-radius: 8px;
    text-decoration: none; color: var(--dark);
    font-size: 0.84rem; font-weight: 500;
    transition: all 0.15s; cursor: pointer;
    border: none; background: none; width: 100%; text-align: left;
}
.user-dd-item i { width: 18px; text-align: center; color: var(--gray); font-size: 0.85rem; }
.user-dd-item:hover { background: #f8fafc; color: var(--primary); }
.user-dd-item:hover i { color: var(--primary); }
.user-dd-divider { height: 1px; background: #f1f5f9; margin: 0.25rem 0.5rem; }
.user-dd-item.logout { color: #dc2626; }
.user-dd-item.logout i { color: #dc2626; }
.user-dd-item.logout:hover { background: rgba(239,68,68,0.06); color: #dc2626; }

/* ── Hamburger (Mobile) ── */
.sip-hamburger {
    display: none; flex-direction: column; gap: 5px;
    cursor: pointer; padding: 4px; margin-left: 0.5rem;
}
.sip-hamburger span {
    display: block; width: 22px; height: 2px;
    background: #fff; border-radius: 2px; transition: all 0.3s;
}
.sip-hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px,5px); }
.sip-hamburger.open span:nth-child(2) { opacity: 0; }
.sip-hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px,-5px); }

/* ── Mobile Drawer ── */
.sip-mobile-drawer {
    display: none; position: fixed;
    inset: 0; top: var(--nav-h);
    background: rgba(10,10,20,0.5);
    backdrop-filter: blur(4px);
    z-index: 1039;
}
.sip-mobile-drawer.open { display: block; animation: fade-bg 0.2s ease; }
@keyframes fade-bg { from { opacity: 0; } to { opacity: 1; } }
.sip-mobile-panel {
    position: absolute; top: 0; left: 0;
    width: min(320px, 85vw); height: 100%;
    background: var(--dark);
    box-shadow: 8px 0 32px rgba(0,0,0,0.3);
    overflow-y: auto;
    animation: slide-in-left 0.25s cubic-bezier(0.22,1,0.36,1);
}
@keyframes slide-in-left {
    from { transform: translateX(-100%); }
    to   { transform: translateX(0); }
}
.mobile-panel-head {
    background: var(--gradient-nav);
    padding: 1.25rem 1.25rem 1rem;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.mobile-user-row { display: flex; align-items: center; gap: 0.875rem; }
.mobile-avatar {
    width: 42px; height: 42px; border-radius: 12px;
    background: rgba(255,255,255,0.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem; font-weight: 800; color: #fff;
    border: 2px solid rgba(255,255,255,0.3);
    flex-shrink: 0; overflow: hidden;
}
.mobile-avatar img { width: 100%; height: 100%; object-fit: cover; border-radius: 10px; }
.mobile-uname { font-size: 0.9rem; font-weight: 700; color: #fff; }
.mobile-uemail { font-size: 0.72rem; color: rgba(255,255,255,0.65); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 160px; }
.mobile-ubadge {
    display: inline-block; margin-top: 0.2rem;
    font-size: 0.6rem; font-weight: 700; letter-spacing: 0.5px;
    text-transform: uppercase; padding: 0.12rem 0.45rem; border-radius: 50px;
}
.mobile-panel-body { padding: 0.75rem 0.75rem; }
.mobile-section-label {
    font-size: 0.65rem; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: #475569;
    padding: 0.5rem 0.75rem; margin-bottom: 0.1rem;
}
.mobile-nav-item {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.75rem 0.875rem; border-radius: 10px;
    color: rgba(255,255,255,0.75); text-decoration: none;
    font-size: 0.875rem; font-weight: 500;
    transition: all 0.15s; margin-bottom: 2px;
}
.mobile-nav-item i { width: 18px; text-align: center; font-size: 0.85rem; }
.mobile-nav-item:hover { background: rgba(255,255,255,0.07); color: #fff; }
.mobile-nav-item.active { background: rgba(16,185,129,0.15); color: #10b981; }
.mobile-nav-item.active i { color: #10b981; }
.mobile-divider { height: 1px; background: rgba(255,255,255,0.07); margin: 0.5rem 0.75rem; }
.mobile-logout-btn {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.75rem 0.875rem; border-radius: 10px;
    color: #fca5a5; font-size: 0.875rem; font-weight: 500;
    transition: all 0.15s; cursor: pointer; margin-bottom: 2px;
    border: none; background: none; width: 100%;
}
.mobile-logout-btn:hover { background: rgba(239,68,68,0.1); color: #ef4444; }
.mobile-logout-btn i { width: 18px; text-align: center; font-size: 0.85rem; }

/* ── Responsive ── */
@media (max-width: 991px) {
    .sip-links, .sip-map-btn { display: none !important; }
    .sip-uname { display: none; }
    .sip-hamburger { display: flex; }
    .sip-notif { display: flex; }
}
@media (min-width: 992px) {
    .sip-hamburger, .sip-mobile-drawer { display: none !important; }
}
</style>

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  NAVBAR HTML                                            --}}
{{-- ═══════════════════════════════════════════════════════ --}}
<nav class="sip-nav" role="navigation" aria-label="Main navigation">
    <div class="sip-nav-inner">

        {{-- ── BRAND ── --}}
        <a href="{{ $dashRoute }}" class="sip-brand">
            <div class="sip-brand-icon"><i class="fas fa-leaf"></i></div>
            <span class="sip-brand-name">SIPEDULI</span>
            <span class="sip-role-badge {{ $roleClass }}">{{ $roleName }}</span>
        </a>

        {{-- ── NAV LINKS (DESKTOP) ── --}}
        <ul class="sip-links">

            {{-- ─── ADMIN MENU ─── --}}
            @if($isAdmin)
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="sip-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.laporan.index') }}"
                   class="sip-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i> Laporan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.user.index') }}"
                   class="sip-link {{ request()->routeIs('admin.user*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Pengguna
                </a>
            </li>
            <li>
                <a href="{{ route('admin.statistik.index') }}"
                   class="sip-link {{ request()->routeIs('admin.statistik*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i> Statistik
                </a>
            </li>
            <li>
                <a href="{{ route('admin.map.index') }}"
                   class="sip-link {{ request()->routeIs('admin.map*') ? 'active' : '' }}">
                    <i class="fas fa-map-marked-alt"></i> Peta Admin
                </a>
            </li>
            {{-- ─── PETUGAS MENU ─── --}}
            @elseif($isPetugas)
            <li>
                <a href="{{ route('petugas.dashboard') }}"
                   class="sip-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('petugas.laporan.index') }}"
                   class="sip-link {{ request()->routeIs('petugas.laporan*') ? 'active' : '' }}">
                    <i class="fas fa-inbox"></i> Laporan Masuk
                </a>
            </li>
            <li>
                <a href="{{ route('petugas.penanganan.index') }}"
                   class="sip-link {{ request()->routeIs('petugas.penanganan*') ? 'active' : '' }}">
                    <i class="fas fa-tasks"></i> Penanganan
                </a>
            </li>
            <li>
                 <a href="{{ route('petugas.statistik') }}"
                   class="sip-link {{ request()->routeIs('petugas.statistik') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Statistik
                </a>
            </li>

            {{-- ─── MASYARAKAT MENU ─── --}}
            @else
            <li>
                <a href="{{ route('masyarakat.dashboard') }}"
                   class="sip-link {{ request()->routeIs('masyarakat.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('masyarakat.laporan.index') }}"
                   class="sip-link {{ request()->routeIs('masyarakat.laporan.index') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i> Laporan Saya
                </a>
            </li>
            <li>
                <a href="{{ route('masyarakat.laporan.create') }}"
                   class="sip-link {{ request()->routeIs('masyarakat.laporan.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i> Buat Laporan
                </a>
            </li>
            @endif

        </ul>

        {{-- ── RIGHT SIDE ── --}}
        <div class="sip-right">

            {{-- Peta Publik --}}
            <a href="{{ route('map.index') }}" class="sip-map-btn">
                <i class="fas fa-map-marked-alt"></i> Peta
            </a>

            {{-- Notifikasi --}}
            <div style="position:relative;">
                <div class="sip-notif" id="notifBtn" role="button" aria-label="Notifikasi">
                    <i class="fas fa-bell"></i>
                    @if($notifCount > 0)
                        <span class="sip-notif-badge">{{ $notifCount > 99 ? '99+' : $notifCount }}</span>
                    @endif
                </div>

                {{-- Notif Dropdown --}}
                <div class="sip-notif-dropdown" id="notifDropdown">
                    <div class="notif-dd-head">
                        <h6><i class="fas fa-bell me-2" style="color:var(--primary);"></i>Notifikasi</h6>
                        @if($notifCount > 0)
                            <a href="#" class="notif-dd-mark" id="markAllRead">Tandai semua dibaca</a>
                        @endif
                    </div>
                    <div class="notif-dd-list" id="notifList">
                        {{-- Isi diisi via AJAX --}}
                        <div class="notif-dd-empty">
                            <i class="fas fa-bell-slash"></i>
                            <p>Memuat notifikasi…</p>
                        </div>
                    </div>
                    <div class="notif-dd-foot">
                        <a href="{{ route('notifikasi.index') }}">Lihat semua notifikasi <i class="fas fa-arrow-right" style="font-size:0.7rem;"></i></a>
                    </div>
                </div>
            </div>

            {{-- User Menu --}}
            <div style="position:relative;">
                <div class="sip-user-trigger" id="userTrigger" role="button">
                    <div class="sip-avatar" id="navAvatar">
                        @if($user->foto)
                            <img src="{{ asset('storage/'.$user->foto) }}" alt="{{ $user->name }}">
                        @else
                            {{ $initials }}
                        @endif
                    </div>
                    <span class="sip-uname">{{ Str::limit($user->name, 18) }}</span>
                    <i class="fas fa-chevron-down"></i>
                </div>

                {{-- User Dropdown --}}
                <div class="sip-user-dropdown" id="userDropdown">
                    <div class="user-dd-head">
                        <div class="user-dd-name">{{ $user->name }}</div>
                        <div class="user-dd-email">{{ $user->email }}</div>
                        <span class="user-dd-role r-{{ strtolower($roleName) === 'masyarakat' ? 'masyarakat' : strtolower($roleName) }}">{{ $roleName }}</span>
                    </div>
                    <div class="user-dd-body">
                        <a href="{{ $profileRoute }}" class="user-dd-item">
                            <i class="fas fa-user-circle"></i> Profil Saya
                        </a>
                        <a href="{{ route('notifikasi.index') }}" class="user-dd-item">
                            <i class="fas fa-bell"></i> Notifikasi
                            @if($notifCount > 0)
                                <span style="margin-left:auto;background:#ef4444;color:#fff;font-size:0.65rem;font-weight:700;padding:0.12rem 0.45rem;border-radius:50px;">{{ $notifCount }}</span>
                            @endif
                        </a>

                        <div class="user-dd-divider"></div>

                        <form method="POST" action="{{ route('logout') }}" id="logoutFormDesktop">
                            @csrf
                            <button type="button" class="user-dd-item logout" id="logoutBtnDesktop">
                                <i class="fas fa-sign-out-alt"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Hamburger (Mobile) --}}
            <div class="sip-hamburger" id="sipHamburger" role="button" aria-label="Menu">
                <span></span><span></span><span></span>
            </div>
        </div>

    </div>
</nav>

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  MOBILE DRAWER                                          --}}
{{-- ═══════════════════════════════════════════════════════ --}}
<div class="sip-mobile-drawer" id="mobileDrawer">
    <div class="sip-mobile-panel">

        {{-- Head --}}
        <div class="mobile-panel-head">
            <div class="mobile-user-row">
                <div class="mobile-avatar">
                    @if($user->foto)
                        <img src="{{ asset('storage/'.$user->foto) }}" alt="{{ $user->name }}">
                    @else
                        {{ $initials }}
                    @endif
                </div>
                <div>
                    <div class="mobile-uname">{{ $user->name }}</div>
                    <div class="mobile-uemail">{{ $user->email }}</div>
                    <span class="mobile-ubadge {{ $roleClass }}">{{ $roleName }}</span>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div class="mobile-panel-body">

            {{-- ─── ADMIN ─── --}}
            @if($isAdmin)
            <div class="mobile-section-label">Menu Admin</div>
            <a href="{{ route('admin.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="{{ route('admin.laporan.index') }}" class="mobile-nav-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> Semua Laporan
            </a>
            <a href="{{ route('admin.user.index') }}" class="mobile-nav-item {{ request()->routeIs('admin.user*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Manajemen Pengguna
            </a>
            <a href="{{ route('admin.statistik.index') }}" class="mobile-nav-item {{ request()->routeIs('admin.statistik*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Statistik
            </a>
            <a href="{{ route('admin.map.index') }}" class="mobile-nav-item {{ request()->routeIs('admin.map*') ? 'active' : '' }}">
                <i class="fas fa-map-marked-alt"></i> Peta Admin
            </a>

            {{-- ─── PETUGAS ─── --}}
            @elseif($isPetugas)
            <div class="mobile-section-label">Menu Petugas</div>
            <a href="{{ route('petugas.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="{{ route('petugas.laporan.index') }}" class="mobile-nav-item {{ request()->routeIs('petugas.laporan*') ? 'active' : '' }}">
                <i class="fas fa-inbox"></i> Laporan Masuk
            </a>
            <a href="{{ route('petugas.penanganan.index') }}" class="mobile-nav-item {{ request()->routeIs('petugas.penanganan*') ? 'active' : '' }}">
                <i class="fas fa-tasks"></i> Penanganan Saya
            </a>
            <a href="{{ route('petugas.statistik') }}" class="mobile-nav-item {{ request()->routeIs('petugas.statistik') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> Statistik Saya
            </a>

            {{-- ─── MASYARAKAT ─── --}}
            @else
            <div class="mobile-section-label">Menu Utama</div>
            <a href="{{ route('masyarakat.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('masyarakat.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="{{ route('masyarakat.laporan.index') }}" class="mobile-nav-item {{ request()->routeIs('masyarakat.laporan.index') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> Laporan Saya
            </a>
            <a href="{{ route('masyarakat.laporan.create') }}" class="mobile-nav-item {{ request()->routeIs('masyarakat.laporan.create') ? 'active' : '' }}">
                <i class="fas fa-plus-circle"></i> Buat Laporan
            </a>
            @endif

            {{-- ─── SHARED ─── --}}
            <div class="mobile-divider"></div>
            <div class="mobile-section-label">Lainnya</div>
            <a href="{{ route('map.index') }}" class="mobile-nav-item">
                <i class="fas fa-map-marked-alt"></i> Peta Interaktif
            </a>
            <a href="{{ route('notifikasi.index') }}" class="mobile-nav-item">
                <i class="fas fa-bell"></i> Notifikasi
                @if($notifCount > 0)
                    <span style="margin-left:auto;background:#ef4444;color:#fff;font-size:0.62rem;font-weight:700;padding:0.12rem 0.45rem;border-radius:50px;">{{ $notifCount }}</span>
                @endif
            </a>
            <a href="{{ $profileRoute }}" class="mobile-nav-item">
                <i class="fas fa-user-circle"></i> Profil Saya
            </a>

            <div class="mobile-divider"></div>
            <form method="POST" action="{{ route('logout') }}" id="logoutFormMobile">
                @csrf
                <button type="button" class="mobile-logout-btn" id="logoutBtnMobile">
                    <i class="fas fa-sign-out-alt"></i> Keluar dari Akun
                </button>
            </form>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  SCRIPTS                                                --}}
{{-- ═══════════════════════════════════════════════════════ --}}
<script>
(function () {
    /* ── Toggle helpers ── */
    function openEl(el)  { el.classList.add('open'); }
    function closeEl(el) { el.classList.remove('open'); }
    function toggleEl(el){ el.classList.toggle('open'); }

    const notifBtn      = document.getElementById('notifBtn');
    const notifDropdown = document.getElementById('notifDropdown');
    const userTrigger   = document.getElementById('userTrigger');
    const userDropdown  = document.getElementById('userDropdown');
    const hamburger     = document.getElementById('sipHamburger');
    const drawer        = document.getElementById('mobileDrawer');

    /* ── Close all dropdowns ── */
    function closeAll() {
        closeEl(notifDropdown);
        closeEl(userDropdown);
        closeEl(userTrigger);
    }

    /* ── Notif toggle ── */
    notifBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        const isOpen = notifDropdown.classList.contains('open');
        closeAll();
        if (!isOpen) {
            openEl(notifDropdown);
            loadNotifikasi();
        }
    });

    /* ── User toggle ── */
    userTrigger.addEventListener('click', function(e) {
        e.stopPropagation();
        const isOpen = userDropdown.classList.contains('open');
        closeAll();
        if (!isOpen) {
            openEl(userDropdown);
            openEl(userTrigger);
        }
    });

    /* ── Hamburger ── */
    hamburger.addEventListener('click', function() {
        toggleEl(hamburger);
        toggleEl(drawer);
        document.body.style.overflow = drawer.classList.contains('open') ? 'hidden' : '';
    });

    /* ── Close drawer on backdrop click ── */
    drawer.addEventListener('click', function(e) {
        if (e.target === drawer) {
            closeEl(hamburger);
            closeEl(drawer);
            document.body.style.overflow = '';
        }
    });

    /* ── Close mobile nav items ── */
    document.querySelectorAll('.mobile-nav-item').forEach(function(item) {
        item.addEventListener('click', function() {
            closeEl(hamburger);
            closeEl(drawer);
            document.body.style.overflow = '';
        });
    });

    /* ── Close dropdowns on outside click ── */
    document.addEventListener('click', function(e) {
        if (!notifBtn.contains(e.target) && !notifDropdown.contains(e.target)) closeEl(notifDropdown);
        if (!userTrigger.contains(e.target) && !userDropdown.contains(e.target)) {
            closeEl(userDropdown); closeEl(userTrigger);
        }
    });

    /* ── Close on Escape ── */
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAll();
            closeEl(hamburger); closeEl(drawer);
            document.body.style.overflow = '';
        }
    });

    /* ══════════════════════════════════
       LOAD NOTIFIKASI via AJAX
       Menggunakan route: notifikasi.polling
    ══════════════════════════════════ */
    let notifLoaded = false;

    function loadNotifikasi() {
        if (notifLoaded) return;
        fetch('{{ route("notifikasi.polling") }}', {  {{-- ✅ GANTI: notifikasi.recent → notifikasi.polling --}}
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            notifLoaded = true;
            const list = document.getElementById('notifList');
            if (!data.terbaru || data.terbaru.length === 0) {  {{-- ✅ GANTI: data.data → data.terbaru --}}
                list.innerHTML = `
                    <div class="notif-dd-empty">
                        <i class="fas fa-bell-slash"></i>
                        <p>Tidak ada notifikasi</p>
                    </div>`;
                return;
            }
            list.innerHTML = data.terbaru.map(function(n) {  {{-- ✅ GANTI: data.data → data.terbaru --}}
                return `<a href="{{ route('notifikasi.index') }}" class="notif-dd-item ${n.is_read ? '' : 'unread'}"
                           onclick="markRead(${n.id}, event)">
                    <div class="notif-dd-dot"></div>
                    <div>
                        <div class="notif-dd-title">${escHtml(n.judul)}</div>
                        <div class="notif-dd-msg">${escHtml(n.pesan)}</div>
                        <div class="notif-dd-time">${n.waktu || ''}</div>  {{-- ✅ GANTI: created_at_human → waktu --}}
                    </div>
                </a>`;
            }).join('');
        })
        .catch(function() {
            document.getElementById('notifList').innerHTML = `
                <div class="notif-dd-empty">
                    <i class="fas fa-exclamation-circle"></i>
                    <p>Gagal memuat notifikasi</p>
                </div>`;
        });
    }

    /* ── Mark single as read ── */
    window.markRead = function(id, e) {
        fetch('/notifikasi/' + id + '/baca', {  {{-- ✅ GANTI: /read → /baca --}}
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).catch(function(){});
    };

    /* ── Mark all as read ── */
    const markAllBtn = document.getElementById('markAllRead');
    if (markAllBtn) {
        markAllBtn.addEventListener('click', function(e) {
            e.preventDefault();
            fetch('{{ route("notifikasi.baca-semua") }}', {  {{-- ✅ GANTI: notifikasi.read-all → notifikasi.baca-semua --}}
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function() {
                document.querySelectorAll('.sip-notif-badge').forEach(function(b){ b.remove(); });
                document.querySelectorAll('.notif-dd-item.unread').forEach(function(i){ i.classList.remove('unread'); });
                markAllBtn.remove();
            });
        });
    }

    /* ── Auto-refresh notif badge every 60s ── */
    setInterval(function() {
        fetch('{{ route("notifikasi.polling") }}', {  {{-- ✅ GANTI: notifikasi.count → notifikasi.polling --}}
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(function(data) {
            const count = data.jumlah || 0;  {{-- ✅ GANTI: data.count → data.jumlah --}}
            const badges = document.querySelectorAll('.sip-notif-badge');
            if (count > 0) {
                const label = count > 99 ? '99+' : count;
                if (badges.length) {
                    badges.forEach(function(b){ b.textContent = label; });
                } else {
                    notifBtn.insertAdjacentHTML('beforeend',
                        `<span class="sip-notif-badge">${label}</span>`);
                }
                notifLoaded = false; /* reset agar refresh dropdown */
            } else {
                badges.forEach(function(b){ b.remove(); });
            }
        });
    }, 60000);

    /* ══════════════════════════════════
       LOGOUT KONFIRMASI (SweetAlert2)
    ══════════════════════════════════ */
    function confirmLogout(formId) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Konfirmasi Logout',
                text: 'Apakah Anda yakin ingin keluar dari SIPEDULI?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-sign-out-alt"></i> Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(function(result) {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Keluar…', allowOutsideClick: false, didOpen: function(){ Swal.showLoading(); }});
                    document.getElementById(formId).submit();
                }
            });
        } else {
            if (confirm('Apakah Anda yakin ingin keluar?')) {
                document.getElementById(formId).submit();
            }
        }
    }

    document.getElementById('logoutBtnDesktop').addEventListener('click', function() {
        confirmLogout('logoutFormDesktop');
    });
    document.getElementById('logoutBtnMobile').addEventListener('click', function() {
        confirmLogout('logoutFormMobile');
    });

    /* ── Escape HTML helper ── */
    function escHtml(str) {
        return String(str)
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

})();
</script>