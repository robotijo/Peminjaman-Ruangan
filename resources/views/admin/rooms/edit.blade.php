<x-admin-layout title="Edit Ruangan">
<div style="max-width:640px;margin:0 auto;">

    {{-- Back + heading --}}
    <div style="margin-bottom:20px;">
        <a href="{{ route('admin.rooms.index') }}"
           style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--color-text-muted);text-decoration:none;"
           onmouseover="this.style.color='var(--color-text-primary)'"
           onmouseout="this.style.color='var(--color-text-muted)'">
            <i class="ti ti-arrow-left" style="font-size:13px;"></i> Kembali
        </a>
        <h2 style="margin:6px 0 0;">Edit Ruangan</h2>
        <p style="margin:2px 0 0;font-size:12px;color:var(--color-text-muted);">{{ $room->name }}</p>
    </div>

    @if ($errors->any())
        <div style="margin-bottom:16px;padding:12px 14px;border-radius:8px;font-size:13px;background:var(--color-danger-bg);color:var(--color-danger);border:0.5px solid #fca5a5;">
            <p style="font-weight:500;margin:0 0 6px;color:var(--color-danger);">Terdapat kesalahan pada form:</p>
            <ul style="margin:0;padding-left:18px;display:flex;flex-direction:column;gap:2px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('admin.rooms.update', $room) }}"
              style="display:flex;flex-direction:column;gap:16px;">
            @csrf
            @method('PUT')

            {{-- Jenis Ruangan --}}
            <div>
                <label for="room_type_id" class="form-label">
                    Jenis Ruangan <span style="color:var(--color-danger);">*</span>
                </label>
                <select id="room_type_id" name="room_type_id" class="form-select"
                        style="{{ $errors->has('room_type_id') ? 'border-color:#f87171;' : '' }}">
                    <option value="">— Pilih Jenis Ruangan —</option>
                    @foreach ($roomTypes as $type)
                        <option value="{{ $type->id }}"
                                {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('room_type_id')
                    <p style="margin-top:4px;font-size:11px;color:var(--color-danger);">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama + Kode (2 kolom) --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div>
                    <label for="name" class="form-label">
                        Nama Ruangan <span style="color:var(--color-danger);">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $room->name) }}"
                           placeholder="Contoh: Ruang Rapat A"
                           class="form-input"
                           style="{{ $errors->has('name') ? 'border-color:#f87171;' : '' }}">
                    @error('name')
                        <p style="margin-top:4px;font-size:11px;color:var(--color-danger);">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="code" class="form-label">
                        Kode Ruangan <span style="color:var(--color-danger);">*</span>
                    </label>
                    <input type="text" id="code" name="code"
                           value="{{ old('code', $room->code) }}"
                           placeholder="Contoh: RR-A01"
                           class="form-input"
                           style="font-family:ui-monospace,monospace;{{ $errors->has('code') ? 'border-color:#f87171;' : '' }}">
                    @error('code')
                        <p style="margin-top:4px;font-size:11px;color:var(--color-danger);">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Kapasitas --}}
            <div>
                <label for="capacity" class="form-label">
                    Kapasitas <span style="color:var(--color-danger);">*</span>
                </label>
                <div style="display:flex;align-items:stretch;">
                    <input type="number" id="capacity" name="capacity"
                           value="{{ old('capacity', $room->capacity) }}"
                           placeholder="0" min="1"
                           class="form-input"
                           style="border-radius:8px 0 0 8px;flex:1;{{ $errors->has('capacity') ? 'border-color:#f87171;' : '' }}">
                    <span style="display:inline-flex;align-items:center;padding:0 12px;
                                 background:var(--color-bg-secondary);
                                 border:0.5px solid var(--color-border);
                                 border-left:none;border-radius:0 8px 8px 0;
                                 font-size:12px;color:var(--color-text-muted);
                                 white-space:nowrap;">
                        orang
                    </span>
                </div>
                @error('capacity')
                    <p style="margin-top:4px;font-size:11px;color:var(--color-danger);">{{ $message }}</p>
                @enderror
            </div>

            {{-- Lokasi --}}
            <div>
                <label for="location" class="form-label">
                    Lokasi / Lantai <span style="color:var(--color-danger);">*</span>
                </label>
                <input type="text" id="location" name="location"
                       value="{{ old('location', $room->location) }}"
                       placeholder="Contoh: Gedung A, Lantai 2"
                       class="form-input"
                       style="{{ $errors->has('location') ? 'border-color:#f87171;' : '' }}">
                @error('location')
                    <p style="margin-top:4px;font-size:11px;color:var(--color-danger);">{{ $message }}</p>
                @enderror
            </div>

            {{-- ===== FASILITAS CHECKBOX ===== --}}
            <div>
                <p style="margin:0 0 10px;font-size:13px;font-weight:500;color:var(--color-text-primary);">
                    Pilih Fasilitas
                </p>

                @if ($facilities->isEmpty())
                    <p style="font-size:13px;color:var(--color-text-muted);">
                        Belum ada fasilitas aktif.
                        <a href="{{ route('admin.facilities.create') }}"
                           style="color:var(--color-primary);">Tambah fasilitas</a> terlebih dahulu.
                    </p>
                @else
                    <div class="card-sm"
                         style="border:0.5px solid var(--color-border);border-radius:12px;padding:16px;
                                display:flex;flex-direction:column;gap:16px;">
                        @foreach ($facilities as $category => $items)
                            <div>
                                {{-- Category label --}}
                                <p style="margin:0 0 8px;font-size:11px;font-weight:500;
                                           color:var(--color-text-muted);text-transform:uppercase;
                                           letter-spacing:0.06em;padding-bottom:6px;
                                           border-bottom:0.5px solid var(--color-border);">
                                    {{ $category ?: 'Lainnya' }}
                                </p>
                                {{-- Grid 3 kolom --}}
                                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px 12px;">
                                    @foreach ($items as $facility)
                                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                                            <input type="checkbox"
                                                   name="facility_ids[]"
                                                   value="{{ $facility->id }}"
                                                   {{ in_array($facility->id, old('facility_ids', $selectedFacilities)) ? 'checked' : '' }}
                                                   style="width:14px;height:14px;flex-shrink:0;
                                                          accent-color:var(--color-primary);cursor:pointer;">
                                            @if ($facility->icon)
                                                <i class="ti {{ $facility->icon }}"
                                                   style="font-size:14px;color:var(--color-text-muted);flex-shrink:0;"></i>
                                            @endif
                                            <span style="font-size:13px;color:var(--color-text-primary);
                                                         line-height:1.4;overflow:hidden;text-overflow:ellipsis;
                                                         white-space:nowrap;">
                                                {{ $facility->name }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @error('facility_ids')
                    <p style="margin-top:4px;font-size:11px;color:var(--color-danger);">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label for="description" class="form-label">
                    Deskripsi
                    <span style="font-weight:400;color:var(--color-text-muted);margin-left:4px;">(opsional)</span>
                </label>
                <textarea id="description" name="description" rows="3"
                          placeholder="Informasi tambahan tentang ruangan ini"
                          class="form-textarea"
                          style="{{ $errors->has('description') ? 'border-color:#f87171;' : '' }}">{{ old('description', $room->description) }}</textarea>
                @error('description')
                    <p style="margin-top:4px;font-size:11px;color:var(--color-danger);">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status Aktif --}}
            <div>
                <label class="form-label">Status Aktif</label>
                <label style="display:inline-flex;align-items:center;gap:10px;cursor:pointer;">
                    <div style="position:relative;width:40px;height:22px;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" id="toggle_active" name="is_active" value="1"
                               class="sr-only"
                               {{ old('is_active', $room->is_active ? '1' : '0') ? 'checked' : '' }}>
                        <div style="position:absolute;inset:0;border-radius:9999px;transition:background 150ms;"
                             id="toggle_track"></div>
                        <div style="position:absolute;top:3px;left:3px;width:16px;height:16px;
                                    background:#fff;border-radius:9999px;
                                    box-shadow:0 1px 2px rgba(0,0,0,.15);
                                    transition:transform 150ms;"
                             id="toggle_knob"></div>
                    </div>
                    <span style="font-size:13px;color:var(--color-text-secondary);" id="active_label">
                        {{ old('is_active', $room->is_active ? '1' : '0') ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </label>
            </div>

            {{-- Footer --}}
            <div style="display:flex;align-items:center;gap:10px;padding-top:16px;border-top:0.5px solid var(--color-border);">
                <button type="submit" class="btn-primary">
                    <i class="ti ti-device-floppy"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.rooms.index') }}" class="btn-secondary">
                    Batal
                </a>
            </div>

        </form>
    </div>

</div>

<script>
const toggle = document.getElementById('toggle_active');
const label  = document.getElementById('active_label');
const knob   = document.getElementById('toggle_knob');
const track  = document.getElementById('toggle_track');

function syncToggle(checked) {
    if (label) label.textContent = checked ? 'Aktif' : 'Nonaktif';
    if (knob)  knob.style.transform = checked ? 'translateX(18px)' : 'translateX(0)';
    if (track) track.style.background = checked ? '#22c55e' : '#d1d5db';
}

if (toggle) {
    syncToggle(toggle.checked);
    toggle.addEventListener('change', () => syncToggle(toggle.checked));
}
</script>
</x-admin-layout>
