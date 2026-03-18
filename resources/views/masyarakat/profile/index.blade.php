@extends('layouts.app')

@section('title', 'Profil Saya — SIPEDULI')

@push('styles')
<style>
:root {
    --green:  #16a34a;
    --green-d:#15803d;
    --green-l:#dcfce7;
    --amber:  #f59e0b;
    --blue:   #3b82f6;
    --teal:   #0d9488;
    --red:    #ef4444;
    --slate:  #64748b;
    --dark:   #0f172a;
    --card:   #ffffff;
    --bg:     #f1f5f9;
    --border: #e2e8f0;
    --radius: 16px;
    --shadow: 0 4px 20px rgba(0,0,0,0.07);
}
body { background: var(--bg); }
.profile-wrap { max-width: 1100px; margin: 0 auto; padding: 1.5rem; }

/* ── Hero ── */
.hero-card {
    background: linear-gradient(135deg, #15803d 0%, #16a34a 50%, #0d9488 100%);
    border-radius: var(--radius);
    padding: 2rem 2.5rem;
    color: #fff;
    position: relative; overflow: hidden;
    margin-bottom: 1.5rem;
    display: flex; align-items: center; gap: 2rem; flex-wrap: wrap;
}
.hero-card::before {
    content:''; position:absolute; top:-60px; right:-60px;
    width:220px; height:220px;
    background:rgba(255,255,255,0.07); border-radius:50%;
}
.hero-card::after {
    content:''; position:absolute; bottom:-40px; left:30%;
    width:150px; height:150px;
    background:rgba(255,255,255,0.05); border-radius:50%;
}
.avatar-wrap { position:relative; flex-shrink:0; z-index:1; }
.avatar-ring {
    width:100px; height:100px; border-radius:50%;
    background:rgba(255,255,255,0.2);
    display:flex; align-items:center; justify-content:center;
    border:3px solid rgba(255,255,255,0.4); overflow:hidden;
}
.avatar-ring img { width:100%; height:100%; object-fit:cover; }
.avatar-initials { font-size:2.2rem; font-weight:800; color:#fff; }
.avatar-badge {
    position:absolute; bottom:4px; right:4px;
    width:22px; height:22px;
    background:#22c55e; border:2px solid #fff; border-radius:50%;
}
.hero-info { flex:1; z-index:1; }
.hero-info h2 { font-size:1.6rem; font-weight:800; margin:0 0 0.25rem; letter-spacing:-0.5px; }
.role-chip {
    display:inline-flex; align-items:center; gap:0.4rem;
    background:rgba(255,255,255,0.2);
    border:1px solid rgba(255,255,255,0.3);
    border-radius:50px; padding:0.25rem 0.9rem;
    font-size:0.8rem; font-weight:600; margin-bottom:0.75rem;
}
.meta-row { display:flex; gap:1.25rem; flex-wrap:wrap; font-size:0.82rem; color:rgba(255,255,255,0.8); }
.meta-row span { display:flex; align-items:center; gap:0.35rem; }
.hero-actions { display:flex; gap:0.6rem; flex-wrap:wrap; z-index:1; }
.btn-hero {
    display:inline-flex; align-items:center; gap:0.4rem;
    padding:0.55rem 1.2rem; border-radius:50px;
    font-size:0.82rem; font-weight:700; border:none;
    cursor:pointer; transition:all 0.2s; text-decoration:none; white-space:nowrap;
}
.btn-hero-primary { background:#fff; color:var(--green-d); }
.btn-hero-primary:hover { background:#f0fdf4; transform:translateY(-1px); color:var(--green-d); }
.btn-hero-outline {
    background:rgba(255,255,255,0.15);
    border:1px solid rgba(255,255,255,0.35); color:#fff;
}
.btn-hero-outline:hover { background:rgba(255,255,255,0.25); color:#fff; }

/* ── Stats ── */
.stats-row {
    display:grid; grid-template-columns:repeat(4,1fr);
    gap:1rem; margin-bottom:1.5rem;
}
.stat-card {
    background:var(--card); border-radius:var(--radius);
    padding:1.2rem 1.4rem; border:1px solid var(--border);
    box-shadow:var(--shadow); display:flex; align-items:center; gap:1rem;
    transition:transform 0.2s, box-shadow 0.2s; position:relative; overflow:hidden;
}
.stat-card::before {
    content:''; position:absolute; top:0; left:0;
    width:100%; height:3px;
    border-radius:var(--radius) var(--radius) 0 0;
}
.stat-card.sc-total::before  { background:var(--green); }
.stat-card.sc-proses::before { background:var(--blue); }
.stat-card.sc-selesai::before{ background:var(--teal); }
.stat-card.sc-ditolak::before{ background:var(--red); }
.stat-card:hover { transform:translateY(-3px); box-shadow:0 8px 25px rgba(0,0,0,0.1); }
.stat-icon {
    width:46px; height:46px; border-radius:12px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.1rem; flex-shrink:0;
}
.sc-total  .stat-icon { background:rgba(22,163,74,0.1);  color:var(--green); }
.sc-proses .stat-icon { background:rgba(59,130,246,0.1); color:var(--blue); }
.sc-selesai.stat-card .stat-icon { background:rgba(13,148,136,0.1); color:var(--teal); }
.sc-ditolak.stat-card .stat-icon { background:rgba(239,68,68,0.1);  color:var(--red); }
.stat-val { font-size:1.6rem; font-weight:800; color:var(--dark); line-height:1; }
.stat-lbl { font-size:0.75rem; color:var(--slate); margin-top:2px; }

/* ── Grid ── */
.content-grid { display:grid; grid-template-columns:1fr 1.6fr; gap:1.25rem; }
.left-col { display:flex; flex-direction:column; gap:1.25rem; }

/* ── Panel ── */
.panel {
    background:var(--card); border-radius:var(--radius);
    border:1px solid var(--border); box-shadow:var(--shadow); overflow:hidden;
}
.panel-head {
    padding:1rem 1.4rem; border-bottom:1px solid var(--border);
    display:flex; align-items:center; justify-content:space-between;
}
.panel-title {
    font-size:0.88rem; font-weight:700; color:var(--dark);
    display:flex; align-items:center; gap:0.5rem; margin:0;
}
.panel-title i { color:var(--green); }
.panel-body { padding:1.4rem; }
.panel-link { font-size:0.75rem; color:var(--green); text-decoration:none; font-weight:600; }
.panel-link:hover { text-decoration:underline; }

/* ── Info List ── */
.info-list { display:flex; flex-direction:column; gap:0.9rem; }
.info-row { display:flex; align-items:flex-start; gap:0.75rem; }
.info-icon {
    width:34px; height:34px; border-radius:9px;
    background:var(--green-l);
    display:flex; align-items:center; justify-content:center;
    color:var(--green-d); font-size:0.82rem; flex-shrink:0;
}
.info-label { font-size:0.72rem; color:var(--slate); font-weight:600; text-transform:uppercase; letter-spacing:0.3px; }
.info-value { font-size:0.88rem; color:var(--dark); font-weight:500; margin-top:1px; }

/* ── Performa ── */
.perf-row  { display:flex; align-items:center; justify-content:space-between; margin-bottom:0.3rem; }
.perf-label{ font-size:0.78rem; color:var(--slate); }
.perf-pct  { font-size:0.78rem; font-weight:700; color:var(--green); }
.perf-track{ height:7px; background:#f1f5f9; border-radius:4px; overflow:hidden; margin-bottom:1rem; }
.perf-fill { height:7px; border-radius:4px; transition:width 1s ease; }

/* ── Laporan List ── */
.laporan-list { display:flex; flex-direction:column; }
.laporan-item {
    padding:0.85rem 0; border-bottom:1px solid #f8fafc;
    display:flex; align-items:flex-start; gap:0.75rem;
}
.laporan-item:last-child { border-bottom:none; }
.laporan-dot { width:10px; height:10px; border-radius:50%; margin-top:4px; flex-shrink:0; }
.laporan-title { font-size:0.84rem; font-weight:600; color:var(--dark); }
.laporan-meta  { font-size:0.74rem; color:var(--slate); margin-top:2px; }

/* Status pill */
.spill {
    display:inline-flex; align-items:center; gap:0.25rem;
    font-size:0.68rem; font-weight:700; letter-spacing:0.2px;
    padding:0.18rem 0.6rem; border-radius:50px;
}
.sp-pending     { background:#fef9c3; color:#854d0e; }
.sp-diverifikasi{ background:#cffafe; color:#0e7490; }
.sp-diproses    { background:#dbeafe; color:#1d4ed8; }
.sp-selesai     { background:#dcfce7; color:#166534; }
.sp-ditolak     { background:#fee2e2; color:#991b1b; }

/* Btn icon */
.btn-icon {
    width:30px; height:30px; border-radius:8px; border:none;
    display:flex; align-items:center; justify-content:center;
    font-size:0.8rem; text-decoration:none; flex-shrink:0; cursor:pointer;
    transition:all 0.15s;
}
.btn-icon-green { background:rgba(22,163,74,0.1); color:var(--green); }
.btn-icon-green:hover { background:var(--green); color:#fff; }

/* Empty */
.empty-box { text-align:center; padding:2rem; color:var(--slate); }
.empty-box i { font-size:2.5rem; opacity:0.2; display:block; margin-bottom:0.5rem; }

/* Alert */
.alert-success {
    background:#f0fdf4; border:1px solid #bbf7d0;
    border-radius:10px; padding:0.85rem 1.1rem;
    color:#166534; font-size:0.85rem;
    margin-bottom:1.25rem; display:flex; align-items:center; gap:0.5rem;
}

/* Responsive */
@media(max-width:900px) { .content-grid { grid-template-columns:1fr; } }
@media(max-width:576px) {
    .stats-row { grid-template-columns:repeat(2,1fr); }
    .hero-card { padding:1.4rem; gap:1.25rem; }
    .hero-info h2 { font-size:1.3rem; }
    .profile-wrap { padding:1rem; }
}

/* Animation */
.panel, .stat-card { animation:fadeUp 0.4s ease both; }
.stat-card:nth-child(1) { animation-delay:0.05s; }
.stat-card:nth-child(2) { animation-delay:0.10s; }
.stat-card:nth-child(3) { animation-delay:0.15s; }
.stat-card:nth-child(4) { animation-delay:0.20s; }
@keyframes fadeUp {
    from { opacity:0; transform:translateY(14px); }
    to   { opacity:1; transform:translateY(0); }
}
</style>
@endpush

@section('content')
<div class="profile-wrap">

    @if(session('success'))
    <div class="alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    {{-- ── HERO ── --}}
    <div class="hero-card">
        <div class="avatar-wrap">
            <div class="avatar-ring">
                @if($user->foto_profil)
                    <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto">
                @else
                    <div class="avatar-initials">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                @endif
            </div>
            <div class="avatar-badge"></div>
        </div>

        <div class="hero-info">
            <h2>{{ $user->name }}</h2>
            <div class="role-chip"><i class="fas fa-user"></i> Masyarakat</div>
            <div class="meta-row">
                <span><i class="fas fa-envelope"></i> {{ $user->email }}</span>
                @if($user->no_hp)
                <span><i class="fas fa-phone"></i> {{ $user->no_hp }}</span>
                @endif
                <span><i class="fas fa-calendar-alt"></i> Bergabung {{ $user->created_at->translatedFormat('M Y') }}</span>
            </div>
        </div>

        <div class="hero-actions">
            <a href="{{ route('masyarakat.profile.edit') }}" class="btn-hero btn-hero-primary">
                <i class="fas fa-pen"></i> Edit Profil
            </a>
            <a href="{{ route('masyarakat.profile.change-password') }}" class="btn-hero btn-hero-outline">
                <i class="fas fa-lock"></i> Ubah Password
            </a>
        </div>
    </div>

    {{-- ── STATS ── --}}
    <div class="stats-row">
        <div class="stat-card sc-total">
            <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
            <div>
                <div class="stat-val">{{ $statistik['total'] }}</div>
                <div class="stat-lbl">Total Laporan</div>
            </div>
        </div>
        <div class="stat-card sc-proses">
            <div class="stat-icon"><i class="fas fa-spinner"></i></div>
            <div>
                <div class="stat-val">{{ $statistik['diproses'] }}</div>
                <div class="stat-lbl">Sedang Diproses</div>
            </div>
        </div>
        <div class="stat-card sc-selesai">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="stat-val">{{ $statistik['selesai'] }}</div>
                <div class="stat-lbl">Selesai</div>
            </div>
        </div>
        <div class="stat-card sc-ditolak">
            <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            <div>
                <div class="stat-val">{{ $statistik['ditolak'] }}</div>
                <div class="stat-lbl">Ditolak</div>
            </div>
        </div>
    </div>

    {{-- ── CONTENT GRID ── --}}
    <div class="content-grid">

        {{-- Kiri --}}
        <div class="left-col">

            {{-- Info Pribadi --}}
            <div class="panel">
                <div class="panel-head">
                    <h6 class="panel-title"><i class="fas fa-id-card"></i> Informasi Pribadi</h6>
                    <a href="{{ route('masyarakat.profile.edit') }}" class="panel-link">
                        <i class="fas fa-pen me-1"></i>Edit
                    </a>
                </div>
                <div class="panel-body">
                    <div class="info-list">
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-user"></i></div>
                            <div>
                                <div class="info-label">Nama Lengkap</div>
                                <div class="info-value">{{ $user->name }}</div>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <div class="info-label">Email</div>
                                <div class="info-value">{{ $user->email }}</div>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-phone"></i></div>
                            <div>
                                <div class="info-label">No. HP</div>
                                <div class="info-value">{{ $user->no_hp ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <div class="info-label">Alamat</div>
                                <div class="info-value">{{ $user->alamat ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-calendar"></i></div>
                            <div>
                                <div class="info-label">Bergabung</div>
                                <div class="info-value">{{ $user->created_at->translatedFormat('d F Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Performa --}}
            <div class="panel">
                <div class="panel-head">
                    <h6 class="panel-title"><i class="fas fa-chart-bar"></i> Statistik Laporan</h6>
                </div>
                <div class="panel-body">
                    @php
                        $total   = $statistik['total'];
                        $pct_ok  = $total > 0 ? round(($statistik['selesai']  / $total) * 100) : 0;
                        $pct_pr  = $total > 0 ? round(($statistik['diproses'] / $total) * 100) : 0;
                        $pct_dtl = $total > 0 ? round(($statistik['ditolak']  / $total) * 100) : 0;
                    @endphp

                    <div class="perf-row">
                        <span class="perf-label"><i class="fas fa-check-circle text-success me-1"></i>Selesai</span>
                        <span class="perf-pct">{{ $pct_ok }}%</span>
                    </div>
                    <div class="perf-track">
                        <div class="perf-fill" id="bar-selesai" style="width:0%;background:linear-gradient(90deg,#22c55e,#16a34a);"></div>
                    </div>

                    <div class="perf-row">
                        <span class="perf-label"><i class="fas fa-spinner text-primary me-1"></i>Diproses</span>
                        <span class="perf-pct" style="color:var(--blue);">{{ $pct_pr }}%</span>
                    </div>
                    <div class="perf-track">
                        <div class="perf-fill" id="bar-proses" style="width:0%;background:linear-gradient(90deg,#3b82f6,#2563eb);"></div>
                    </div>

                    <div class="perf-row">
                        <span class="perf-label"><i class="fas fa-times-circle text-danger me-1"></i>Ditolak</span>
                        <span class="perf-pct" style="color:var(--red);">{{ $pct_dtl }}%</span>
                    </div>
                    <div class="perf-track" style="margin-bottom:0;">
                        <div class="perf-fill" id="bar-ditolak" style="width:0%;background:linear-gradient(90deg,#ef4444,#dc2626);"></div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Kanan: Laporan Terbaru --}}
        <div class="panel" style="height:fit-content;">
            <div class="panel-head">
                <h6 class="panel-title"><i class="fas fa-history"></i> Laporan Terbaru</h6>
                <a href="{{ route('masyarakat.laporan.index') }}" class="panel-link">
                    Lihat Semua <i class="fas fa-arrow-right ms-1" style="font-size:0.6rem;"></i>
                </a>
            </div>
            <div class="panel-body" style="padding-top:0.5rem;">
                @if($laporan_terbaru->count() > 0)
                <div class="laporan-list">
                    @foreach($laporan_terbaru as $laporan)
                    @php
                        $dotColor = match($laporan->status) {
                            'selesai'      => '#22c55e',
                            'diproses'     => '#3b82f6',
                            'diverifikasi' => '#0d9488',
                            'ditolak'      => '#ef4444',
                            default        => '#94a3b8',
                        };
                        $pillClass = match($laporan->status) {
                            'pending'      => 'sp-pending',
                            'diverifikasi' => 'sp-diverifikasi',
                            'diproses'     => 'sp-diproses',
                            'selesai'      => 'sp-selesai',
                            'ditolak'      => 'sp-ditolak',
                            default        => '',
                        };
                        $statusText = match($laporan->status) {
                            'pending'      => 'Pending',
                            'diverifikasi' => 'Terverifikasi',
                            'diproses'     => 'Diproses',
                            'selesai'      => 'Selesai',
                            'ditolak'      => 'Ditolak',
                            default        => $laporan->status,
                        };
                    @endphp
                    <div class="laporan-item">
                        <div class="laporan-dot" style="background:{{ $dotColor }};"></div>
                        <div style="flex:1; min-width:0;">
                            <div class="laporan-title">{{ Str::limit($laporan->judul, 45) }}</div>
                            <div class="laporan-meta">
                                <i class="fas fa-map-marker-alt me-1" style="color:#ef4444;"></i>
                                {{ Str::limit($laporan->lokasi, 35) }}
                            </div>
                            <div class="laporan-meta" style="margin-top:3px;">
                                <span class="spill {{ $pillClass }}">{{ $statusText }}</span>
                                <span style="margin-left:6px;">
                                    <i class="fas fa-clock me-1"></i>{{ $laporan->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('masyarakat.laporan.show', $laporan->id) }}"
                           class="btn-icon btn-icon-green">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-box">
                    <i class="fas fa-file-alt"></i>
                    <p style="font-size:0.85rem; font-weight:600; margin-bottom:0.25rem;">Belum Ada Laporan</p>
                    <p style="font-size:0.78rem; margin-bottom:1rem;">Anda belum membuat laporan apapun.</p>
                    <a href="{{ route('masyarakat.laporan.create') }}"
                       style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.5rem 1.2rem; background:var(--green); color:#fff; border-radius:50px; font-size:0.82rem; font-weight:700; text-decoration:none;">
                        <i class="fas fa-plus-circle"></i> Buat Laporan
                    </a>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        document.getElementById('bar-selesai').style.width = '{{ $pct_ok }}%';
        document.getElementById('bar-proses').style.width  = '{{ $pct_pr }}%';
        document.getElementById('bar-ditolak').style.width = '{{ $pct_dtl }}%';
    }, 300);
});
</script>
@endpush