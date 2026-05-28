@extends('layouts.main')

@section('title', 'Ajukan Peminjaman — ' . $room->name)

@push('styles')
<style>
    /* Custom time dropdown — shared with home.blade */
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
<div style="max-width: 640px; margin: 0 auto; padding: 32px 16px;">

    {{-- Breadcrumb --}}
    <nav style="display: flex; align-items: center; gap: 4px; font-size: 12px; color: var(--color-text-muted); margin-bottom: 20px;">
        <a href="{{ route('home') }}"
           style="color: var(--color-text-muted); text-decoration: none; transition: color 150ms;"
           onmouseover="this.style.color='var(--color-primary)'" onmouseout="this.style.color='var(--color-text-muted)'">Beranda</a>
        <i class="ti ti-chevron-right" style="font-size: 12px;"></i>
        <a href="{{ route('rooms.show', $room) }}"
           style="color: var(--color-text-muted); text-decoration: none; transition: color 150ms;"
           onmouseover="this.style.color='var(--color-primary)'" onmouseout="this.style.color='var(--color-text-muted)'">{{ $room->name }}</a>
        <i class="ti ti-chevron-right" style="font-size: 12px;"></i>
        <span style="color: var(--color-text-secondary); font-weight: 500;">Ajukan Peminjaman</span>
    </nav>

    <h2 style="margin-bottom: 20px;">Formulir Pengajuan Peminjaman</h2>

    <form action="{{ route('bookings.store') }}" method="POST" novalidate>
        @csrf

        {{-- ===== INFO RUANGAN ===== --}}
        <div class="card" style="border-bottom-left-radius: 0; border-bottom-right-radius: 0; border-bottom: none; padding-bottom: 16px;">
            <input type="hidden" name="room_id" value="{{ $room->id }}">

            <p style="font-size: 15px; font-weight: 600; color: var(--color-text-primary); margin-bottom: 2px;">{{ $room->name }}</p>
            <p style="font-size: 11px; color: var(--color-text-muted); font-family: monospace; margin-bottom: 12px;">{{ $room->code }}</p>

            <div style="display: flex; flex-wrap: wrap; gap: 14px; font-size: 13px; color: var(--color-text-secondary);">
                <span style="display: inline-flex; align-items: center; gap: 5px;">
                    <i class="ti ti-users" style="font-size: 14px; color: var(--color-text-muted);"></i>
                    {{ $room->capacity }} orang
                </span>
                <span style="display: inline-flex; align-items: center; gap: 5px;">
                    <i class="ti ti-map-pin" style="font-size: 14px; color: var(--color-text-muted);"></i>
                    {{ $room->location }}
                </span>
                <span style="display: inline-flex; align-items: center; gap: 5px;">
                    <i class="ti ti-building" style="font-size: 14px; color: var(--color-text-muted);"></i>
                    {{ $room->roomType->name }}
                </span>
            </div>

            @if($room->facilities->isNotEmpty())
                <div style="margin-top: 12px; padding-top: 12px; border-top: 0.5px solid var(--color-border); display: flex; flex-wrap: wrap; gap: 5px;">
                    @foreach($room->facilities as $facility)
                        <span class="chip">
                            @if($facility->icon)<i class="ti {{ $facility->icon }}" style="font-size: 12px; margin-right: 2px;"></i>@endif
                            {{ $facility->name }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ===== DETAIL PEMINJAMAN ===== --}}
        <div class="card" style="border-top-left-radius: 0; border-top-right-radius: 0; border-top: 0.5px solid var(--color-border);">
            <div style="display: flex; flex-direction: column; gap: 16px;">

                {{-- Tanggal --}}
                <div>
                    <label for="booking_date" class="form-label">
                        Tanggal Peminjaman <span style="color: var(--color-danger);">*</span>
                    </label>
                    <input type="date" id="booking_date" name="booking_date"
                           value="{{ old('booking_date', $date) }}"
                           min="{{ today()->format('Y-m-d') }}"
                           class="form-input"
                           @if($errors->has('booking_date')) style="border-color: var(--color-danger); background-color: #fff5f5;" @endif>
                    @error('booking_date')
                        <p style="font-size: 11px; color: var(--color-danger); margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jam Mulai & Selesai --}}
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label class="form-label">
                            Jam Mulai <span style="color: var(--color-danger);">*</span>
                        </label>
                        <div class="ts-wrap">
                            <i class="ti ti-clock" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:14px;color:var(--color-text-muted);pointer-events:none;z-index:2;"></i>
                            <button type="button" class="form-select ts-trigger"
                                    style="padding-left:32px;@if($errors->has('start_time'))border-color:var(--color-danger);background:#fff5f5;@endif">
                                <span class="ts-label">{{ old('start_time', $startTime ?? '') ?: '-- Pilih jam --' }}</span>
                            </button>
                            <i class="ti ti-chevron-down ts-chevron" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:12px;color:var(--color-text-muted);pointer-events:none;"></i>
                            <input type="hidden" name="start_time" value="{{ old('start_time', $startTime ?? '') }}">
                            <ul class="ts-dropdown">
                                <li class="ts-opt ts-opt-placeholder {{ !old('start_time', $startTime ?? '') ? 'ts-active' : '' }}" data-v="">-- Pilih jam --</li>
                                @foreach($timeSlots as $slot)
                                    <li class="ts-opt {{ old('start_time', $startTime ?? '') === $slot ? 'ts-active' : '' }}" data-v="{{ $slot }}">{{ $slot }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @error('start_time')
                            <p style="font-size:11px;color:var(--color-danger);margin-top:4px;">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="form-label">
                            Jam Selesai <span style="color: var(--color-danger);">*</span>
                        </label>
                        <div class="ts-wrap">
                            <i class="ti ti-clock-hour-4" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:14px;color:var(--color-text-muted);pointer-events:none;z-index:2;"></i>
                            <button type="button" class="form-select ts-trigger"
                                    style="padding-left:32px;@if($errors->has('end_time'))border-color:var(--color-danger);background:#fff5f5;@endif">
                                <span class="ts-label">{{ old('end_time', $endTime ?? '') ?: '-- Pilih jam --' }}</span>
                            </button>
                            <i class="ti ti-chevron-down ts-chevron" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:12px;color:var(--color-text-muted);pointer-events:none;"></i>
                            <input type="hidden" name="end_time" value="{{ old('end_time', $endTime ?? '') }}">
                            <ul class="ts-dropdown">
                                <li class="ts-opt ts-opt-placeholder {{ !old('end_time', $endTime ?? '') ? 'ts-active' : '' }}" data-v="">-- Pilih jam --</li>
                                @foreach($timeSlots as $slot)
                                    <li class="ts-opt {{ old('end_time', $endTime ?? '') === $slot ? 'ts-active' : '' }}" data-v="{{ $slot }}">{{ $slot }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @error('end_time')
                            <p style="font-size:11px;color:var(--color-danger);margin-top:4px;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div style="display: flex; align-items: flex-start; gap: 5px; margin-top: -4px; padding: 7px 10px; background: var(--color-bg-secondary); border-radius: 6px; border: 0.5px solid var(--color-border);">
                    <i class="ti ti-info-circle" style="font-size: 12px; color: var(--color-text-muted); flex-shrink: 0; margin-top: 1px;"></i>
                    <p style="font-size: 11px; color: var(--color-text-muted); margin: 0;">Durasi minimal 30 menit. Jam operasional {{ $bookingStart }} – {{ $bookingEnd }}.</p>
                </div>

                {{-- Keperluan --}}
                <div>
                    <label for="purpose" class="form-label">
                        Keperluan / Tujuan <span style="color: var(--color-danger);">*</span>
                    </label>
                    <textarea id="purpose" name="purpose" rows="3" maxlength="255"
                              placeholder="Contoh: Rapat koordinasi tim, Seminar nasional, Workshop pelatihan..."
                              class="form-textarea"
                              @if($errors->has('purpose')) style="border-color: var(--color-danger); background-color: #fff5f5;" @endif>{{ old('purpose') }}</textarea>
                    @error('purpose')
                        <p style="font-size: 11px; color: var(--color-danger); margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Perkiraan Peserta --}}
                <div>
                    <label for="attendees_count" class="form-label">
                        Perkiraan Jumlah Peserta <span style="color: var(--color-danger);">*</span>
                    </label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <input type="number" id="attendees_count" name="attendees_count"
                               value="{{ old('attendees_count', $kapasitas) }}"
                               min="1" max="{{ $room->capacity }}"
                               placeholder="0"
                               class="form-input"
                               style="padding-right: 48px; {{ $errors->has('attendees_count') ? 'border-color: var(--color-danger); background-color: #fff5f5;' : '' }}">
                        <span style="position: absolute; right: 12px; font-size: 12px; color: var(--color-text-muted); pointer-events: none; user-select: none;">orang</span>
                    </div>
                    <p style="font-size: 11px; color: var(--color-text-muted); margin-top: 4px;">Kapasitas ruangan: {{ $room->capacity }} orang</p>
                    @error('attendees_count')
                        <p style="font-size: 11px; color: var(--color-danger); margin-top: 2px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Catatan --}}
                <div>
                    <label for="notes" class="form-label">
                        Catatan Tambahan
                        <span style="font-weight: 400; color: var(--color-text-muted);">(opsional)</span>
                    </label>
                    <textarea id="notes" name="notes" rows="3" maxlength="1000"
                              placeholder="Informasi tambahan yang perlu diketahui admin..."
                              class="form-textarea"
                              @if($errors->has('notes')) style="border-color: var(--color-danger); background-color: #fff5f5;" @endif>{{ old('notes') }}</textarea>
                    @error('notes')
                        <p style="font-size: 11px; color: var(--color-danger); margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 16px;">
            <a href="{{ route('rooms.show', $room) }}"
               style="display: inline-flex; align-items: center; gap: 5px; font-size: 13px; color: var(--color-text-secondary); text-decoration: none; transition: color 150ms;"
               onmouseover="this.style.color='var(--color-text-primary)'" onmouseout="this.style.color='var(--color-text-secondary)'">
                <i class="ti ti-arrow-left" style="font-size: 14px;"></i>
                Kembali
            </a>
            <button type="submit" class="btn-primary">
                <i class="ti ti-send" style="font-size: 14px;"></i>
                Kirim Pengajuan
            </button>
        </div>
    </form>

</div>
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
                // Hapus state error setelah pilihan dibuat
                trigger.style.borderColor = '';
                trigger.style.background  = '';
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
