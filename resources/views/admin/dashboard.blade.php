<x-admin-layout title="Dashboard">
@php
    $hour = now()->hour;
    $salutation = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));

@endphp

<style>
/* ── Reset / Base ── */
.db-wrap { max-width: 1320px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; }

/* ── Hero Card ── */
.hero-card {
    background: linear-gradient(118deg, #1a3a6b 0%, #1a56db 52%, #2d6ef7 100%);
    border-radius: 16px;
    padding: 14px 22px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}
.hero-card::before {
    content: '';
    position: absolute;
    top: -50px; right: -30px;
    width: 220px; height: 220px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
    pointer-events: none;
}
.hero-card::after {
    content: '';
    position: absolute;
    bottom: -70px; right: 140px;
    width: 260px; height: 260px;
    border-radius: 50%;
    background: rgba(255,255,255,0.04);
    pointer-events: none;
}
.hero-eyebrow {
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.55);
    margin-bottom: 3px;
}
.hero-name {
    font-size: 18px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 3px;
    line-height: 1.2;
    letter-spacing: -0.3px;
}
.hero-sub {
    font-size: 12px;
    color: rgba(255,255,255,0.70);
    margin: 0;
    max-width: 420px;
    line-height: 1.4;
}
.hero-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.20);
    border-radius: 9999px;
    padding: 4px 12px;
    font-size: 11px;
    font-weight: 500;
    color: rgba(255,255,255,0.85);
    margin-top: 10px;
}
.hero-date-block {
    background: rgba(255,255,255,0.10);
    border: 1px solid rgba(255,255,255,0.18);
    border-radius: 12px;
    padding: 10px 18px;
    text-align: center;
    flex-shrink: 0;
    min-width: 80px;
}
.hero-date-day { font-size: 28px; font-weight: 700; color: #fff; line-height: 1; letter-spacing: -1px; }
.hero-date-dow { font-size: 10px; font-weight: 500; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em; margin-top: 2px; }
.hero-date-mth { font-size: 10px; color: rgba(255,255,255,0.65); margin-top: 3px; }
.hero-quick-actions { display: flex; gap: 7px; margin-top: 8px; flex-wrap: wrap; }
.hero-action-btn {
    display: inline-flex; align-items: center; gap: 5px;
    background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22);
    border-radius: 7px; padding: 5px 11px; font-size: 11px; font-weight: 500;
    color: rgba(255,255,255,0.90); text-decoration: none; cursor: pointer;
    transition: background 150ms; font-family: inherit;
}
.hero-action-btn:hover { background: rgba(255,255,255,0.22); }
.hero-action-btn i { font-size: 13px; }

/* ── Stat Row ── */
.stat-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
}
@media (max-width: 1024px) { .stat-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 560px)  { .stat-row { grid-template-columns: 1fr; } }

.stat-tile {
    background: #fff;
    border: 1px solid #e8eef6;
    border-radius: 14px;
    padding: 18px 20px 16px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.04), 0 4px 10px rgba(0,0,0,0.03);
    display: flex;
    flex-direction: column;
    gap: 12px;
    position: relative;
    overflow: hidden;
    transition: box-shadow 180ms, transform 180ms;
}
.stat-tile:hover { box-shadow: 0 4px 18px rgba(0,0,0,0.08); transform: translateY(-1px); }
.stat-tile-bar {
    position: absolute; top: 0; left: 0; right: 0; height: 3px; border-radius: 14px 14px 0 0;
}
.stat-tile-head { display: flex; align-items: flex-start; justify-content: space-between; }
.stat-icon {
    width: 36px; height: 36px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.stat-icon i { font-size: 16px; }
.stat-label { font-size: 11px; color: #64748b; margin-bottom: 3px; font-weight: 500; letter-spacing: 0.01em; }
.stat-num { font-size: 28px; font-weight: 700; line-height: 1; letter-spacing: -0.5px; }
.stat-foot { font-size: 11px; color: #94a3b8; margin-top: 2px; }


</style>

<div class="db-wrap">

    {{-- ════════════════════════════════════════════════════════
         ROW 1 — HERO (full width)
    ════════════════════════════════════════════════════════ --}}
    <div class="hero-card">
        <div style="position:relative; z-index:1;">
            <div class="hero-eyebrow">{{ $salutation }}</div>
            <h1 class="hero-name">{{ auth()->user()->name }}</h1>
            <p class="hero-sub">
                @if($stats['pending'] > 0)
                    Ada <strong style="color:#fff;">{{ $stats['pending'] }}</strong> peminjaman menunggu persetujuan Anda hari ini.
                @else
                    Semua peminjaman sudah ditindaklanjuti. Sistem berjalan dengan baik.
                @endif
            </p>
            <div class="hero-quick-actions">
                <a href="{{ route('admin.bookings.pending') }}" class="hero-action-btn">
                    <i class="ti ti-clock-hour-3"></i> Pending
                    @if($stats['pending'] > 0)
                        <span style="background:rgba(255,255,255,0.25); border-radius:9999px; padding:0 6px; font-size:10px;">{{ $stats['pending'] }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.rooms.index') }}" class="hero-action-btn">
                    <i class="ti ti-building-community"></i> Ruangan
                </a>
                <a href="{{ route('admin.monitoring') }}" class="hero-action-btn">
                    <i class="ti ti-calendar-stats"></i> Monitoring
                </a>
            </div>
        </div>
        <div class="hero-date-block hidden md:block">
            <div class="hero-date-day">{{ now()->format('d') }}</div>
            <div class="hero-date-dow">{{ now()->translatedFormat('l') }}</div>
            <div class="hero-date-mth">{{ now()->translatedFormat('F Y') }}</div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════
         ROW 2 — STAT TILES
    ════════════════════════════════════════════════════════ --}}
    <div class="stat-row">

        {{-- Total Bookings --}}
        <div class="stat-tile">
            <div class="stat-tile-bar" style="background:linear-gradient(90deg,#3b82f6,#6366f1);"></div>
            <div class="stat-tile-head">
                <div>
                    <div class="stat-label">Total Peminjaman</div>
                    <div class="stat-num" style="color:#1a56db;">{{ $stats['total_bookings'] }}</div>
                </div>
                <div class="stat-icon" style="background:#eff6ff;"><i class="ti ti-file-text" style="color:#1a56db;"></i></div>
            </div>
            <div class="stat-foot">Semua waktu</div>
        </div>

        {{-- Active Rooms --}}
        <div class="stat-tile">
            <div class="stat-tile-bar" style="background:linear-gradient(90deg,#22c55e,#16a34a);"></div>
            <div class="stat-tile-head">
                <div>
                    <div class="stat-label">Ruangan Aktif</div>
                    <div class="stat-num" style="color:#16a34a;">{{ $stats['active_rooms'] }}</div>
                </div>
                <div class="stat-icon" style="background:#f0fdf4;"><i class="ti ti-building" style="color:#16a34a;"></i></div>
            </div>
            <div class="stat-foot">Tersedia dipinjam</div>
        </div>

        {{-- Today --}}
        <div class="stat-tile">
            <div class="stat-tile-bar" style="background:linear-gradient(90deg,#0ea5e9,#0284c7);"></div>
            <div class="stat-tile-head">
                <div>
                    <div class="stat-label">Peminjaman Hari Ini</div>
                    <div class="stat-num" style="color:#0284c7;">{{ $stats['today_bookings'] }}</div>
                </div>
                <div class="stat-icon" style="background:#f0f9ff;"><i class="ti ti-calendar-event" style="color:#0284c7;"></i></div>
            </div>
            <div class="stat-foot">Disetujui & berlangsung</div>
        </div>

        {{-- Pending --}}
        <div class="stat-tile">
            <div class="stat-tile-bar" style="background:linear-gradient(90deg,#f59e0b,#d97706);"></div>
            <div class="stat-tile-head">
                <div>
                    <div class="stat-label">Menunggu Persetujuan</div>
                    <div class="stat-num" style="color:{{ $stats['pending'] > 0 ? '#d97706' : '#94a3b8' }};">{{ $stats['pending'] }}</div>
                </div>
                <div class="stat-icon" style="background:#fffbeb;"><i class="ti ti-clock" style="color:#d97706;"></i></div>
            </div>
            <div class="stat-foot">{{ $stats['pending'] > 0 ? 'Perlu ditindaklanjuti' : 'Semua beres' }}</div>
        </div>

    </div>


</div>

</x-admin-layout>
