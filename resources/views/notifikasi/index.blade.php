@extends('layouts.app')

@section('title', 'Notifikasi — SIPEDULI')

@push('styles')
<style>
/* ── Variables ── */
:root {
    --notif-radius: 14px;
    --notif-shadow: 0 2px 12px rgba(0,0,0,0.07);
    --notif-border: #e9ecef;
    --notif-unread: #f0f7ff;
    --notif-hover:  #f8f9fa;
    --notif-primary: #0d6efd;
    --notif-success: #198754;
    --notif-warning: #ffc107;
    --notif-danger:  #dc3545;
    --notif-info:    #0dcaf0;
    --notif-muted:   #6c757d;
}

/* ── Page Header ── */
.notif-header {
    background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
    border-radius: var(--notif-radius);
    padding: 1.5rem 2rem;
    margin-bottom: 1.5rem;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
}
.notif-header-title {
    font-size: 1.4rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.6rem;
}
.notif-header-sub {
    font-size: 0.85rem;
    opacity: 0.8;
    margin-top: 0.2rem;
}
.notif-header-actions {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}
.btn-notif-action {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.45rem 1rem;
    border-radius: 50px;
    font-size: 0.82rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
}
.btn-baca-semua {
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.35);
    color: #fff;
}
.btn-baca-semua:hover { background: rgba(255,255,255,0.3); color: #fff; }
.btn-hapus-dibaca {
    background: rgba(220,53,69,0.25);
    border: 1px solid rgba(220,53,69,0.4);
    color: #fff;
}
.btn-hapus-dibaca:hover { background: rgba(220,53,69,0.4); color: #fff; }

/* ── Filter Tabs ── */
.notif-tabs {
    display: flex;
    gap: 0.4rem;
    margin-bottom: 1.25rem;
    border-bottom: 2px solid var(--notif-border);
    padding-bottom: 0;
}
.notif-tab {
    padding: 0.55rem 1.2rem;
    border-radius: 8px 8px 0 0;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    border: none;
    background: transparent;
    color: var(--notif-muted);
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
    transition: all 0.2s;
}
.notif-tab.active {
    color: var(--notif-primary);
    border-bottom-color: var(--notif-primary);
    background: rgba(13,110,253,0.06);
}
.notif-tab:hover:not(.active) {
    color: var(--notif-primary);
    background: rgba(13,110,253,0.04);
}

/* ── Notif Item ── */
.notif-list { display: flex; flex-direction: column; gap: 0.6rem; }

.notif-item {
    background: #fff;
    border: 1px solid var(--notif-border);
    border-radius: var(--notif-radius);
    padding: 1rem 1.25rem;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    transition: all 0.2s;
    position: relative;
    overflow: hidden;
    animation: slideIn 0.3s ease both;
}
.notif-item.unread {
    background: var(--notif-unread);
    border-left: 4px solid var(--notif-primary);
}
.notif-item.unread.tipe-verifikasi  { border-left-color: var(--notif-info); }
.notif-item.unread.tipe-penanganan  { border-left-color: var(--notif-warning); }
.notif-item.unread.tipe-selesai     { border-left-color: var(--notif-success); }
.notif-item.unread.tipe-ditolak     { border-left-color: var(--notif-danger); }
.notif-item:hover {
    box-shadow: var(--notif-shadow);
    transform: translateY(-1px);
}

/* Icon bubble */
.notif-icon-bubble {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}
.bubble-primary   { background: rgba(13,110,253,0.12);  color: var(--notif-primary); }
.bubble-info      { background: rgba(13,202,240,0.12);  color: #0aa2c0; }
.bubble-warning   { background: rgba(255,193,7,0.15);   color: #997404; }
.bubble-success   { background: rgba(25,135,84,0.12);   color: var(--notif-success); }
.bubble-danger    { background: rgba(220,53,69,0.12);   color: var(--notif-danger); }
.bubble-secondary { background: rgba(108,117,125,0.12); color: var(--notif-muted); }

/* Content */
.notif-content { flex: 1; min-width: 0; }
.notif-judul {
    font-size: 0.9rem;
    font-weight: 700;
    color: #212529;
    margin-bottom: 0.25rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}
.notif-judul .dot-unread {
    width: 7px;
    height: 7px;
    background: var(--notif-primary);
    border-radius: 50%;
    flex-shrink: 0;
}
.notif-pesan {
    font-size: 0.82rem;
    color: #495057;
    line-height: 1.5;
    margin-bottom: 0.4rem;
}
.notif-meta {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}
.notif-waktu {
    font-size: 0.75rem;
    color: var(--notif-muted);
    display: flex;
    align-items: center;
    gap: 0.25rem;
}
.notif-badge-tipe {
    font-size: 0.68rem;
    font-weight: 700;
    padding: 0.15rem 0.55rem;
    border-radius: 50px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

/* Actions */
.notif-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 0.4rem;
    flex-shrink: 0;
}
.btn-notif-read {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    border: none;
    background: rgba(13,110,253,0.1);
    color: var(--notif-primary);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    transition: all 0.15s;
}
.btn-notif-read:hover { background: var(--notif-primary); color: #fff; }
.btn-notif-delete {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    border: none;
    background: rgba(220,53,69,0.1);
    color: var(--notif-danger);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    transition: all 0.15s;
}
.btn-notif-delete:hover { background: var(--notif-danger); color: #fff; }

/* Empty state */
.notif-empty {
    text-align: center;
    padding: 3.5rem 1rem;
    color: var(--notif-muted);
}
.notif-empty i {
    font-size: 3.5rem;
    opacity: 0.25;
    display: block;
    margin-bottom: 1rem;
}
.notif-empty h5 { font-weight: 700; margin-bottom: 0.4rem; color: #495057; }

/* Animasi */
@keyframes slideIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Toast */
.notif-toast {
    position: fixed;
    bottom: 1.5rem;
    right: 1.5rem;
    z-index: 9999;
    min-width: 260px;
    background: #212529;
    color: #fff;
    border-radius: 12px;
    padding: 0.9rem 1.25rem;
    font-size: 0.85rem;
    font-weight: 500;
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
    display: flex;
    align-items: center;
    gap: 0.6rem;
    animation: slideInToast 0.3s ease;
}
@keyframes slideInToast {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

@media (max-width: 576px) {
    .notif-header { flex-direction: column; align-items: flex-start; }
    .notif-item   { flex-wrap: wrap; }
    .notif-actions { flex-direction: row; }
}
</style>
@endpush

@section('content')
<div class="container-fluid px-3 px-md-4">

    {{-- ── PAGE HEADER ── --}}
    <div class="notif-header">
        <div>
            <h4 class="notif-header-title">
                <i class="fas fa-bell"></i>
                Notifikasi
                @if($jumlahBelumDibaca > 0)
                    <span class="badge rounded-pill" style="background:rgba(255,255,255,0.25);font-size:0.75rem;">
                        {{ $jumlahBelumDibaca }} baru
                    </span>
                @endif
            </h4>
            <div class="notif-header-sub">
                Kelola semua notifikasi akun Anda
            </div>
        </div>
        <div class="notif-header-actions">
            @if($jumlahBelumDibaca > 0)
            <button class="btn-notif-action btn-baca-semua" id="btnBacaSemua">
                <i class="fas fa-check-double"></i> Tandai Semua Dibaca
            </button>
            @endif
            <button class="btn-notif-action btn-hapus-dibaca" id="btnHapusDibaca">
                <i class="fas fa-trash-alt"></i> Hapus Sudah Dibaca
            </button>
        </div>
    </div>

    {{-- ── FILTER TABS ── --}}
    <div class="notif-tabs">
        <button class="notif-tab active" data-filter="semua">
            <i class="fas fa-list me-1"></i>Semua
            <span class="badge bg-secondary rounded-pill ms-1" style="font-size:0.65rem;">{{ $notifikasis->total() }}</span>
        </button>
        <button class="notif-tab" data-filter="belum">
            <i class="fas fa-circle me-1" style="font-size:0.5rem;vertical-align:middle;"></i>Belum Dibaca
            @if($jumlahBelumDibaca > 0)
            <span class="badge bg-danger rounded-pill ms-1" style="font-size:0.65rem;">{{ $jumlahBelumDibaca }}</span>
            @endif
        </button>
        <button class="notif-tab" data-filter="sudah">
            <i class="fas fa-check me-1"></i>Sudah Dibaca
        </button>
    </div>

    {{-- ── NOTIF LIST ── --}}
    <div class="notif-list" id="notifList">
        @forelse($notifikasis as $notif)
        <div class="notif-item {{ !$notif->is_read ? 'unread' : '' }} tipe-{{ $notif->tipe }}"
             id="notif-{{ $notif->id }}"
             data-status="{{ $notif->is_read ? 'sudah' : 'belum' }}">

            {{-- Icon --}}
            <div class="notif-icon-bubble bubble-{{ $notif->warna }}">
                <i class="{{ $notif->icon }}"></i>
            </div>

            {{-- Content --}}
            <div class="notif-content">
                <div class="notif-judul">
                    @if(!$notif->is_read)
                        <span class="dot-unread"></span>
                    @endif
                    {{ $notif->judul }}
                </div>
                <div class="notif-pesan">{{ $notif->pesan }}</div>
                <div class="notif-meta">
                    <span class="notif-waktu">
                        <i class="fas fa-clock"></i>
                        {{ $notif->waktu }}
                    </span>
                    @if($notif->tipe)
                    <span class="notif-badge-tipe
                        {{ $notif->tipe === 'laporan'    ? 'bg-primary text-white'  : '' }}
                        {{ $notif->tipe === 'verifikasi' ? 'bg-info text-dark'      : '' }}
                        {{ $notif->tipe === 'penanganan' ? 'bg-warning text-dark'   : '' }}
                        {{ $notif->tipe === 'selesai'    ? 'bg-success text-white'  : '' }}
                        {{ $notif->tipe === 'ditolak'    ? 'bg-danger text-white'   : '' }}
                    ">
                        {{ ucfirst($notif->tipe) }}
                    </span>
                    @endif
                </div>
            </div>

            {{-- Actions --}}
            <div class="notif-actions">
                @if(!$notif->is_read)
                <button class="btn-notif-read"
                        title="Tandai Dibaca"
                        onclick="tandaiDibaca({{ $notif->id }}, this)">
                    <i class="fas fa-check"></i>
                </button>
                @endif
                <button class="btn-notif-delete"
                        title="Hapus"
                        onclick="hapusNotif({{ $notif->id }}, this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        @empty
        <div class="notif-empty" id="emptyState">
            <i class="fas fa-bell-slash"></i>
            <h5>Tidak Ada Notifikasi</h5>
            <p class="small">Anda belum memiliki notifikasi apapun saat ini.</p>
        </div>
        @endforelse
    </div>

    {{-- ── PAGINATION ── --}}
    @if($notifikasis->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $notifikasis->links() }}
    </div>
    @endif

</div>

{{-- Toast --}}
<div id="toastNotif" class="notif-toast d-none">
    <i class="fas fa-check-circle text-success"></i>
    <span id="toastMsg">Berhasil</span>
</div>
@endsection

@push('scripts')
<script>
const CSRF = '{{ csrf_token() }}';

// ── Filter Tabs ──────────────────────────────────────────────────
document.querySelectorAll('.notif-tab').forEach(function(tab) {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.notif-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');

        const filter = this.dataset.filter;
        document.querySelectorAll('.notif-item').forEach(function(item) {
            if (filter === 'semua') {
                item.style.display = '';
            } else if (filter === 'belum') {
                item.style.display = item.dataset.status === 'belum' ? '' : 'none';
            } else {
                item.style.display = item.dataset.status === 'sudah' ? '' : 'none';
            }
        });

        cekKosong();
    });
});

// ── Tandai Satu Dibaca ───────────────────────────────────────────
function tandaiDibaca(id, btn) {
    fetch(`/notifikasi/${id}/baca`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': CSRF,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const item = document.getElementById(`notif-${id}`);
            item.classList.remove('unread');
            item.dataset.status = 'sudah';
            btn.remove();

            // Hapus dot unread
            const dot = item.querySelector('.dot-unread');
            if (dot) dot.remove();

            // Update badge header
            updateBadgeHeader(data.jumlah_belum_dibaca);
            tampilToast('Notifikasi ditandai sudah dibaca.');
        }
    });
}

// ── Hapus Satu ────────────────────────────────────────────────────
function hapusNotif(id, btn) {
    if (!confirm('Hapus notifikasi ini?')) return;

    fetch(`/notifikasi/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': CSRF,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const item = document.getElementById(`notif-${id}`);
            item.style.animation = 'none';
            item.style.transition = 'all 0.25s';
            item.style.opacity = '0';
            item.style.transform = 'translateX(20px)';
            setTimeout(() => { item.remove(); cekKosong(); }, 250);
            tampilToast('Notifikasi dihapus.');
        }
    });
}

// ── Tandai Semua Dibaca ───────────────────────────────────────────
const btnBacaSemua = document.getElementById('btnBacaSemua');
if (btnBacaSemua) {
    btnBacaSemua.addEventListener('click', function() {
        fetch('/notifikasi/baca-semua', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.querySelectorAll('.notif-item.unread').forEach(function(item) {
                    item.classList.remove('unread');
                    item.dataset.status = 'sudah';
                    const dot = item.querySelector('.dot-unread');
                    if (dot) dot.remove();
                    const btnRead = item.querySelector('.btn-notif-read');
                    if (btnRead) btnRead.remove();
                });
                updateBadgeHeader(0);
                btnBacaSemua.remove();
                tampilToast('Semua notifikasi ditandai sudah dibaca.');
            }
        });
    });
}

// ── Hapus Sudah Dibaca ────────────────────────────────────────────
document.getElementById('btnHapusDibaca').addEventListener('click', function() {
    const jumlahDibaca = document.querySelectorAll('.notif-item[data-status="sudah"]').length;
    if (jumlahDibaca === 0) {
        tampilToast('Tidak ada notifikasi yang sudah dibaca.', true);
        return;
    }
    if (!confirm(`Hapus ${jumlahDibaca} notifikasi yang sudah dibaca?`)) return;

    fetch('/notifikasi/hapus-dibaca', {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': CSRF,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.querySelectorAll('.notif-item[data-status="sudah"]').forEach(item => item.remove());
            cekKosong();
            tampilToast('Notifikasi sudah dibaca dihapus.');
        }
    });
});

// ── Helpers ───────────────────────────────────────────────────────
function cekKosong() {
    const items = document.querySelectorAll('.notif-item:not([style*="display: none"])');
    const empty = document.getElementById('emptyState');
    if (items.length === 0) {
        if (!empty) {
            const div = document.createElement('div');
            div.id = 'emptyState';
            div.className = 'notif-empty';
            div.innerHTML = `
                <i class="fas fa-bell-slash"></i>
                <h5>Tidak Ada Notifikasi</h5>
                <p class="small">Tidak ada notifikasi untuk ditampilkan.</p>
            `;
            document.getElementById('notifList').appendChild(div);
        }
    } else if (empty) {
        empty.remove();
    }
}

function updateBadgeHeader(jumlah) {
    // Update badge di navbar jika ada
    const badge = document.getElementById('notifikasiBadge');
    if (badge) {
        if (jumlah > 0) {
            badge.textContent = jumlah;
            badge.style.display = '';
        } else {
            badge.style.display = 'none';
        }
    }
}

function tampilToast(pesan, error = false) {
    const toast = document.getElementById('toastNotif');
    const msg   = document.getElementById('toastMsg');
    msg.textContent = pesan;
    toast.querySelector('i').className = error
        ? 'fas fa-exclamation-circle text-danger'
        : 'fas fa-check-circle text-success';
    toast.classList.remove('d-none');
    setTimeout(() => toast.classList.add('d-none'), 3000);
}
</script>
@endpush