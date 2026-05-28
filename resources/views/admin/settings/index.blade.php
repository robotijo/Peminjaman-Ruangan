<x-admin-layout title="Settings">
<div style="max-width:720px;margin:0 auto;">

    {{-- Page Header --}}
    <div style="margin-bottom:20px;">
        <h2 style="margin:0;">Settings</h2>
        <p style="margin:2px 0 0;font-size:12px;color:var(--color-text-muted);">
            Konfigurasi jam operasional gedung yang berlaku untuk seluruh ruangan
        </p>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div style="margin-bottom:16px;padding:10px 14px;border-radius:8px;font-size:13px;background:#f0fdf4;color:#15803d;border:0.5px solid #bbf7d0;display:flex;align-items:center;gap:8px;">
            <i class="ti ti-circle-check" style="font-size:15px;flex-shrink:0;"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- ===== JAM OPERASIONAL ===== --}}
    <div class="card">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;padding-bottom:14px;border-bottom:0.5px solid var(--color-border);">
            <div style="width:36px;height:36px;border-radius:8px;background:var(--color-primary-light);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="ti ti-clock" style="font-size:17px;color:var(--color-primary-text);"></i>
            </div>
            <div>
                <p style="font-size:14px;font-weight:600;color:var(--color-text-primary);margin:0;">Jam Operasional Gedung</p>
                <p style="font-size:12px;color:var(--color-text-muted);margin:2px 0 0;">Batas waktu ini berlaku untuk seluruh ruangan. Peminjaman tidak bisa diajukan di luar jam ini.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" novalidate>
            @csrf
            @method('PUT')

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">

                {{-- Jam Buka --}}
                <div>
                    <label for="booking_start" class="form-label">
                        Jam Buka <span style="color:var(--color-danger);">*</span>
                    </label>
                    <div style="position:relative;display:flex;align-items:center;">
                        <i class="ti ti-door-enter" style="position:absolute;left:10px;font-size:14px;color:var(--color-text-muted);pointer-events:none;z-index:1;"></i>
                        <input type="time" id="booking_start" name="booking_start"
                               step="1800"
                               value="{{ old('booking_start', $bookingStart) }}"
                               class="form-input"
                               style="padding-left:32px;{{ $errors->has('booking_start') ? 'border-color:var(--color-danger);background:#fff5f5;' : '' }}">
                    </div>
                    @error('booking_start')
                        <p style="font-size:11px;color:var(--color-danger);margin-top:4px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jam Tutup --}}
                <div>
                    <label for="booking_end" class="form-label">
                        Jam Tutup <span style="color:var(--color-danger);">*</span>
                    </label>
                    <div style="position:relative;display:flex;align-items:center;">
                        <i class="ti ti-door-exit" style="position:absolute;left:10px;font-size:14px;color:var(--color-text-muted);pointer-events:none;z-index:1;"></i>
                        <input type="time" id="booking_end" name="booking_end"
                               step="1800"
                               value="{{ old('booking_end', $bookingEnd) }}"
                               class="form-input"
                               style="padding-left:32px;{{ $errors->has('booking_end') ? 'border-color:var(--color-danger);background:#fff5f5;' : '' }}">
                    </div>
                    @error('booking_end')
                        <p style="font-size:11px;color:var(--color-danger);margin-top:4px;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Info box --}}
            <div style="padding:10px 12px;background:var(--color-bg-secondary);border-radius:8px;border:0.5px solid var(--color-border);margin-bottom:18px;">
                <div style="display:flex;gap:8px;align-items:flex-start;">
                    <i class="ti ti-info-circle" style="font-size:13px;color:var(--color-text-muted);flex-shrink:0;margin-top:1px;"></i>
                    <div style="font-size:12px;color:var(--color-text-secondary);line-height:1.6;">
                        <strong>Jam operasional saat ini:</strong>
                        {{ $bookingStart }} &ndash; {{ $bookingEnd }}.
                        Pilihan waktu di form peminjaman dan filter pencarian akan mengikuti rentang ini dengan interval 30 menit.
                    </div>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;">
                <button type="submit" class="btn-primary">
                    <i class="ti ti-device-floppy" style="font-size:14px;"></i>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

</div>
</x-admin-layout>
