@extends('layouts.main')

@section('title', 'Peminjaman Ruangan — Temukan Ruangan yang Anda Butuhkan')

@push('styles')
<style>
    .hero-h1       { font-size: 26px; }
    .search-grid-1 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }
    .search-grid-2 { display: grid; grid-template-columns: 1fr 1fr 2fr; gap: 10px; margin-top: 10px; }
    .stats-grid    { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-top: 16px; }
    .results-grid  { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }

    @media (max-width: 640px) {
        .hero-h1       { font-size: 20px; }
        .search-grid-1 { grid-template-columns: 1fr; }
        .search-grid-2 { grid-template-columns: 1fr; }
        .stats-grid    { grid-template-columns: 1fr; }
        .results-grid  { grid-template-columns: 1fr; }
    }

    /* Custom time dropdown */
    .ts-wrap { position: relative; }
    .ts-trigger {
        width: 100%; text-align: left; cursor: pointer;
        padding-right: 28px !important; white-space: nowrap;
        overflow: hidden; text-overflow: ellipsis;
        display: flex; align-items: center;
    }
    .ts-label { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ts-chevron { transition: transform .15s ease; }
    .ts-wrap.open .ts-chevron { transform: translateY(-50%) rotate(180deg) !important; }
    .ts-dropdown {
        display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0;
        z-index: 200; list-style: none; margin: 0; padding: 4px 0;
        background: var(--color-bg-primary, #fff);
        border: 0.5px solid var(--color-border); border-radius: 8px;
        box-shadow: 0 8px 24px rgba(0,0,0,.12);
        max-height: 208px; overflow-y: auto;
    }
    .ts-wrap.open .ts-dropdown { display: block; }
    .ts-opt {
        padding: 7px 14px; font-size: 13px; cursor: pointer;
        color: var(--color-text-primary); transition: background .1s;
    }
    .ts-opt:hover { background: var(--color-bg-secondary, #f9fafb); }
    .ts-opt.ts-active {
        background: var(--color-primary-light, #eff6ff);
        color: var(--color-primary-text, #1a56db);
        font-weight: 500;
    }
    .ts-opt-placeholder { color: var(--color-text-muted); }
</style>
@endpush

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section style="background: var(--color-surface); padding: 40px 24px 32px; border-bottom: 0.5px solid var(--color-border);">
    <div style="max-width: 800px; margin: 0 auto;">

        {{-- Eyebrow (login only) --}}
        @auth
        <p style="font-size: 12px; color: #1a56db; font-weight: 500; margin: 0 0 8px;">
            Selamat datang kembali, {{ auth()->user()->unit ?? auth()->user()->name }}
        </p>
        @endauth

        {{-- Judul --}}
        <h1 class="hero-h1" style="font-weight: 700; line-height: 1.25; color: var(--color-text-primary); margin: 0;">
            Temukan ruangan yang tepat untuk Anda
        </h1>
        <p style="font-size: 14px; color: var(--color-text-secondary); margin: 8px 0 24px;">
            Pesan ruangan rapat, kelas, atau aula dengan mudah dan transparan
        </p>

        {{-- Search Card --}}
        <div class="card" style="padding: 18px;">
            <form method="GET" action="{{ route('home') }}">

                {{-- Row 1: Tanggal | Jam Mulai | Jam Selesai --}}
                <div class="search-grid-1">

                    <div>
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <div style="position: relative;">
                            <i class="ti ti-calendar" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 14px; color: var(--color-text-muted); pointer-events: none;"></i>
                            <input id="tanggal" type="date" name="tanggal"
                                   value="{{ request('tanggal') }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="form-input" style="padding-left: 32px;">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Jam Mulai</label>
                        <div class="ts-wrap">
                            <i class="ti ti-clock" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 14px; color: var(--color-text-muted); pointer-events: none; z-index: 2;"></i>
                            <button type="button" class="form-select ts-trigger" style="padding-left: 32px;">
                                <span class="ts-label">{{ request('jam_mulai') ?: '-- Pilih jam --' }}</span>
                            </button>
                            <i class="ti ti-chevron-down ts-chevron" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); font-size: 12px; color: var(--color-text-muted); pointer-events: none;"></i>
                            <input type="hidden" name="jam_mulai" value="{{ request('jam_mulai') }}">
                            <ul class="ts-dropdown">
                                <li class="ts-opt ts-opt-placeholder {{ !request('jam_mulai') ? 'ts-active' : '' }}" data-v="">-- Pilih jam --</li>
                                @foreach($timeSlots as $slot)
                                    <li class="ts-opt {{ request('jam_mulai') === $slot ? 'ts-active' : '' }}" data-v="{{ $slot }}">{{ $slot }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Jam Selesai</label>
                        <div class="ts-wrap">
                            <i class="ti ti-clock-hour-4" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 14px; color: var(--color-text-muted); pointer-events: none; z-index: 2;"></i>
                            <button type="button" class="form-select ts-trigger" style="padding-left: 32px;">
                                <span class="ts-label">{{ request('jam_selesai') ?: '-- Pilih jam --' }}</span>
                            </button>
                            <i class="ti ti-chevron-down ts-chevron" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); font-size: 12px; color: var(--color-text-muted); pointer-events: none;"></i>
                            <input type="hidden" name="jam_selesai" value="{{ request('jam_selesai') }}">
                            <ul class="ts-dropdown">
                                <li class="ts-opt ts-opt-placeholder {{ !request('jam_selesai') ? 'ts-active' : '' }}" data-v="">-- Pilih jam --</li>
                                @foreach($timeSlots as $slot)
                                    <li class="ts-opt {{ request('jam_selesai') === $slot ? 'ts-active' : '' }}" data-v="{{ $slot }}">{{ $slot }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Row 2: Jenis Ruangan | Kapasitas Min | Kata Kunci (span 2) --}}
                <div class="search-grid-2">

                    <div>
                        <label for="jenis_ruangan" class="form-label">Jenis Ruangan</label>
                        <select id="jenis_ruangan" name="jenis_ruangan" class="form-select">
                            <option value="">Semua Jenis</option>
                            @foreach($roomTypes as $type)
                                <option value="{{ $type->id }}" {{ request('jenis_ruangan') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="kapasitas" class="form-label">Kapasitas Min</label>
                        <input id="kapasitas" type="number" name="kapasitas"
                               value="{{ request('kapasitas') }}"
                               min="1" placeholder="Contoh: 20"
                               class="form-input">
                    </div>

                    <div>
                        <label for="keyword" class="form-label">Kata Kunci</label>
                        <div style="position: relative;">
                            <i class="ti ti-search" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 14px; color: var(--color-text-muted); pointer-events: none;"></i>
                            <input id="keyword" type="text" name="keyword"
                                   value="{{ request('keyword') }}"
                                   placeholder="Nama atau lokasi ruangan"
                                   class="form-input" style="padding-left: 32px;">
                        </div>
                    </div>
                </div>

                {{-- Footer card: checkbox + submit --}}
                <div style="margin-top: 14px; padding-top: 14px; border-top: 0.5px solid var(--color-border); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; user-select: none;">
                        <input type="checkbox" name="tersedia" value="1"
                               {{ request('tersedia') ? 'checked' : '' }}
                               style="width: 14px; height: 14px; accent-color: #1a56db; cursor: pointer; flex-shrink: 0;">
                        <span style="font-size: 12px; color: var(--color-text-secondary);">Tampilkan yang tersedia saja</span>
                    </label>

                    <button type="submit" class="btn-primary">
                        <i class="ti ti-search"></i>
                        Cari Ketersediaan
                    </button>
                </div>
            </form>
        </div>

        {{-- Stats Row (login only) --}}
        @auth
        <div class="stats-grid">

            <div class="card-sm" style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 36px; height: 36px; border-radius: 9999px; background: #dcfce7; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="ti ti-check" style="font-size: 16px; color: #16a34a;"></i>
                </div>
                <div>
                    <p style="font-size: 20px; font-weight: 700; color: #16a34a; margin: 0; line-height: 1.2;">{{ $availableToday }}</p>
                    <p style="font-size: 11px; color: var(--color-text-secondary); margin: 2px 0 0;">Ruangan Tersedia</p>
                </div>
            </div>

            <div class="card-sm" style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 36px; height: 36px; border-radius: 9999px; background: #fee2e2; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="ti ti-calendar-event" style="font-size: 16px; color: #ef4444;"></i>
                </div>
                <div>
                    <p style="font-size: 20px; font-weight: 700; color: #ef4444; margin: 0; line-height: 1.2;">{{ $bookedToday }}</p>
                    <p style="font-size: 11px; color: var(--color-text-secondary); margin: 2px 0 0;">Ruangan Terpesan</p>
                </div>
            </div>

            <div class="card-sm" style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 36px; height: 36px; border-radius: 9999px; background: var(--color-primary-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="ti ti-clipboard-list" style="font-size: 16px; color: #1a56db;"></i>
                </div>
                <div>
                    <p style="font-size: 20px; font-weight: 700; color: #1a56db; margin: 0; line-height: 1.2;">{{ $myActiveBookings }}</p>
                    <p style="font-size: 11px; color: var(--color-text-secondary); margin: 2px 0 0;">Peminjaman Aktif Saya</p>
                </div>
            </div>

        </div>
        @endauth

    </div>
</section>

{{-- ===== HASIL PENCARIAN ===== --}}
<section style="padding: 24px; max-width: 1248px; margin: 0 auto;">

    @if(!$searched)
        {{-- Belum search --}}
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 60px 24px; text-align: center;">
            <i class="ti ti-search" style="font-size: 40px; color: var(--color-text-muted); margin-bottom: 12px; display: block;"></i>
            <p style="font-size: 14px; font-weight: 500; color: var(--color-text-primary); margin: 0 0 4px;">Cari ruangan yang Anda butuhkan</p>
            <p style="font-size: 13px; color: var(--color-text-muted); margin: 0;">Gunakan form di atas untuk melihat ketersediaan ruangan</p>
        </div>

    @elseif($rooms->isEmpty())
        {{-- Tidak ada hasil --}}
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 60px 24px; text-align: center;">
            <i class="ti ti-building-off" style="font-size: 40px; color: var(--color-text-muted); margin-bottom: 12px; display: block;"></i>
            <p style="font-size: 14px; font-weight: 500; color: var(--color-text-primary); margin: 0 0 4px;">Tidak ada ruangan yang sesuai</p>
            <p style="font-size: 13px; color: var(--color-text-muted); margin: 0;">Coba ubah filter pencarian atau hapus beberapa kriteria</p>
        </div>

    @else
        {{-- Header hasil --}}
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; flex-wrap: wrap; gap: 8px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 14px; font-weight: 500; color: var(--color-text-primary);">Hasil Pencarian</span>
                <span style="font-size: 11px; font-weight: 500; background: var(--color-primary-light); color: var(--color-primary-text); padding: 2px 8px; border-radius: 9999px; white-space: nowrap;">
                    {{ $rooms->count() }} ruangan ditemukan
                </span>
            </div>
            @if(request('tanggal'))
                <span style="font-size: 11px; color: var(--color-text-muted);">
                    {{ \Carbon\Carbon::parse(request('tanggal'))->translatedFormat('d F Y') }}
                    @if(request('jam_mulai') && request('jam_selesai'))
                        &bull; {{ request('jam_mulai') }} – {{ request('jam_selesai') }}
                    @endif
                </span>
            @endif
        </div>

        {{-- Grid ruangan --}}
        <div class="results-grid">
            @foreach($rooms as $room)
                @include('home.partials.room-card', ['room' => $room])
            @endforeach
        </div>

    @endif

</section>

@endsection

@push('scripts')
<script>
(function () {
    function closeAll(except) {
        document.querySelectorAll('.ts-wrap.open').forEach(function (w) {
            if (w !== except) w.classList.remove('open');
        });
    }

    document.querySelectorAll('.ts-wrap').forEach(function (wrap) {
        var trigger = wrap.querySelector('.ts-trigger');
        var hidden  = wrap.querySelector('input[type=hidden]');
        var label   = wrap.querySelector('.ts-label');

        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            var wasOpen = wrap.classList.contains('open');
            closeAll();
            if (!wasOpen) {
                wrap.classList.add('open');
                // Scroll active item into view
                var active = wrap.querySelector('.ts-opt.ts-active');
                if (active) active.scrollIntoView({ block: 'nearest' });
            }
        });

        wrap.querySelectorAll('.ts-opt').forEach(function (opt) {
            opt.addEventListener('click', function () {
                var val = this.dataset.v;
                hidden.value = val;
                label.textContent = val || '-- Pilih jam --';
                wrap.querySelectorAll('.ts-opt').forEach(function (o) { o.classList.remove('ts-active'); });
                this.classList.add('ts-active');
                wrap.classList.remove('open');
            });
        });
    });

    document.addEventListener('click', function () { closeAll(); });
    document.querySelectorAll('.ts-dropdown').forEach(function (d) {
        d.addEventListener('click', function (e) { e.stopPropagation(); });
    });
})();
</script>
@endpush
