{{--
    ──────────────────────────────────────────────────────────────
    resources/views/components/notifikasi-dropdown.blade.php

    Cara pakai di layouts/app.blade.php:
        @include('components.notifikasi-dropdown')
    ──────────────────────────────────────────────────────────────
--}}

@php
    $notifBelumDibaca = \App\Models\Notifikasi::forUser(auth()->id())
        ->belumDibaca()
        ->latest()
        ->take(6)
        ->get();
    $jumlahBelumDibaca = \App\Models\Notifikasi::forUser(auth()->id())
        ->belumDibaca()
        ->count();
@endphp

<li class="nav-item dropdown me-2">
    <a class="nav-link position-relative px-2"
       id="navNotifToggle"
       href="#"
       role="button"
       data-bs-toggle="dropdown"
       aria-expanded="false">
        <i class="fas fa-bell fs-5"></i>
        <span id="notifikasiBadge"
              class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
              style="font-size:0.6rem; {{ $jumlahBelumDibaca === 0 ? 'display:none;' : '' }}">
            {{ $jumlahBelumDibaca > 99 ? '99+' : $jumlahBelumDibaca }}
        </span>
    </a>

    <div class="dropdown-menu dropdown-menu-end shadow-lg p-0"
         style="width:360px; border-radius:14px; overflow:hidden; border:1px solid #e9ecef;">

        {{-- Header --}}
        <div style="background:linear-gradient(135deg,#0d6efd,#0dcaf0);padding:0.9rem 1.2rem;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div style="color:#fff;font-weight:700;font-size:0.95rem;">
                    <i class="fas fa-bell me-2"></i>Notifikasi
                    @if($jumlahBelumDibaca > 0)
                    <span class="badge rounded-pill ms-1"
                          style="background:rgba(255,255,255,0.25);font-size:0.7rem;">
                        {{ $jumlahBelumDibaca }} baru
                    </span>
                    @endif
                </div>
            </div>
            @if($jumlahBelumDibaca > 0)
            <button id="dropdownBacaSemua"
                    style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.35);color:#fff;border-radius:50px;padding:0.25rem 0.75rem;font-size:0.72rem;font-weight:600;cursor:pointer;">
                <i class="fas fa-check-double me-1"></i>Baca Semua
            </button>
            @endif
        </div>

        {{-- List --}}
        <div style="max-height:320px;overflow-y:auto;" id="dropdownNotifList">
            @forelse($notifBelumDibaca as $notif)
            <div class="dropdown-notif-item"
                 id="dnotif-{{ $notif->id }}"
                 style="padding:0.8rem 1rem;border-bottom:1px solid #f1f3f5;display:flex;gap:0.75rem;align-items:flex-start;background:#f0f7ff;cursor:pointer;transition:background 0.15s;"
                 onmouseenter="this.style.background='#e8f0fe'"
                 onmouseleave="this.style.background='#f0f7ff'"
                 onclick="klikNotif({{ $notif->id }}, this)">

                {{-- Icon --}}
                <div style="width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:0.85rem;flex-shrink:0;
                    {{ $notif->tipe === 'laporan'    ? 'background:rgba(13,110,253,0.12);color:#0d6efd;'  : '' }}
                    {{ $notif->tipe === 'verifikasi' ? 'background:rgba(13,202,240,0.12);color:#0aa2c0;' : '' }}
                    {{ $notif->tipe === 'penanganan' ? 'background:rgba(255,193,7,0.15);color:#997404;'  : '' }}
                    {{ $notif->tipe === 'selesai'    ? 'background:rgba(25,135,84,0.12);color:#198754;'  : '' }}
                    {{ $notif->tipe === 'ditolak'    ? 'background:rgba(220,53,69,0.12);color:#dc3545;'  : '' }}
                    {{ !in_array($notif->tipe,['laporan','verifikasi','penanganan','selesai','ditolak']) ? 'background:rgba(108,117,125,0.12);color:#6c757d;' : '' }}
                ">
                    <i class="{{ $notif->icon }}"></i>
                </div>

                {{-- Text --}}
                <div style="flex:1;min-width:0;">
                    <div style="font-size:0.82rem;font-weight:700;color:#212529;margin-bottom:0.2rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $notif->judul }}
                    </div>
                    <div style="font-size:0.75rem;color:#495057;line-height:1.4;margin-bottom:0.25rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                        {{ $notif->pesan }}
                    </div>
                    <div style="font-size:0.7rem;color:#6c757d;">
                        <i class="fas fa-clock me-1"></i>{{ $notif->waktu }}
                    </div>
                </div>

                {{-- Unread dot --}}
                <div style="width:8px;height:8px;background:#0d6efd;border-radius:50%;flex-shrink:0;margin-top:4px;"></div>
            </div>
            @empty
            <div style="text-align:center;padding:2.5rem 1rem;color:#6c757d;">
                <i class="fas fa-bell-slash" style="font-size:2rem;opacity:0.3;display:block;margin-bottom:0.75rem;"></i>
                <div style="font-size:0.85rem;font-weight:600;">Tidak ada notifikasi baru</div>
            </div>
            @endforelse
        </div>

        {{-- Footer --}}
        <div style="padding:0.7rem 1rem;border-top:1px solid #e9ecef;text-align:center;background:#fafafa;">
            <a href="{{ route('notifikasi.index') }}"
               style="font-size:0.8rem;font-weight:600;color:#0d6efd;text-decoration:none;">
                <i class="fas fa-list me-1"></i>Lihat Semua Notifikasi
            </a>
        </div>
    </div>
</li>

@push('scripts')
<script>
// Klik notif di dropdown → tandai dibaca
function klikNotif(id, el) {
    fetch(`/notifikasi/${id}/baca`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            el.style.background = '#fff';
            const dot = el.querySelector('div[style*="background:#0d6efd;border-radius:50%"]');
            if (dot) dot.remove();

            // Update badge navbar
            const badge = document.getElementById('notifikasiBadge');
            if (badge) {
                if (data.jumlah_belum_dibaca > 0) {
                    badge.textContent = data.jumlah_belum_dibaca;
                } else {
                    badge.style.display = 'none';
                }
            }
        }
    });
}

// Baca semua dari dropdown
const dropBacaSemua = document.getElementById('dropdownBacaSemua');
if (dropBacaSemua) {
    dropBacaSemua.addEventListener('click', function(e) {
        e.stopPropagation();
        fetch('/notifikasi/baca-semua', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.querySelectorAll('.dropdown-notif-item').forEach(function(item) {
                    item.style.background = '#fff';
                });
                const badge = document.getElementById('notifikasiBadge');
                if (badge) badge.style.display = 'none';
                dropBacaSemua.remove();
            }
        });
    });
}

// Polling otomatis setiap 30 detik
setInterval(function() {
    fetch('/notifikasi/polling', {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(data => {
        const badge = document.getElementById('notifikasiBadge');
        if (!badge) return;
        if (data.jumlah > 0) {
            badge.textContent = data.jumlah > 99 ? '99+' : data.jumlah;
            badge.style.display = '';
        } else {
            badge.style.display = 'none';
        }
    })
    .catch(() => {});
}, 30000);
</script>
@endpush