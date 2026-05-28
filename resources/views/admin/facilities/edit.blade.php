<x-admin-layout title="Edit Fasilitas">
<div style="max-width:480px;margin:0 auto;">

    {{-- Back + heading --}}
    <div style="margin-bottom:20px;">
        <a href="{{ route('admin.facilities.index') }}"
           style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--color-text-muted);text-decoration:none;"
           onmouseover="this.style.color='var(--color-text-primary)'"
           onmouseout="this.style.color='var(--color-text-muted)'">
            <i class="ti ti-arrow-left" style="font-size:13px;"></i> Kembali
        </a>
        <h2 style="margin:6px 0 0;">Edit Fasilitas</h2>
        <p style="margin:2px 0 0;font-size:12px;color:var(--color-text-muted);">{{ $facility->name }}</p>
    </div>

    {{-- Flash messages --}}
    @if (session('success'))
        <div style="margin-bottom:14px;padding:10px 14px;border-radius:8px;font-size:13px;background:var(--color-success-bg);color:var(--color-success);border:0.5px solid #bbf7d0;">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div style="margin-bottom:14px;padding:10px 14px;border-radius:8px;font-size:13px;background:var(--color-danger-bg);color:var(--color-danger);border:0.5px solid #fca5a5;">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}">
            @csrf
            @method('PUT')

            {{-- Nama Fasilitas --}}
            <div style="margin-bottom:16px;">
                <label for="name" class="form-label">
                    Nama Fasilitas <span style="color:var(--color-danger);">*</span>
                </label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $facility->name) }}"
                       placeholder="Contoh: AC, Proyektor, WiFi"
                       class="form-input"
                       style="{{ $errors->has('name') ? 'border-color:#f87171;' : '' }}">
                @error('name')
                    <p style="margin-top:4px;font-size:11px;color:var(--color-danger);">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kategori --}}
            <div style="margin-bottom:16px;">
                <label for="category" class="form-label">Kategori</label>
                <select id="category" name="category" class="form-select"
                        style="{{ $errors->has('category') ? 'border-color:#f87171;' : '' }}">
                    <option value="">— Pilih Kategori —</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}"
                                {{ old('category', $facility->category) === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <p style="margin-top:4px;font-size:11px;color:var(--color-danger);">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama Ikon + Live Preview --}}
            <div style="margin-bottom:16px;">
                <label for="icon" class="form-label">
                    Nama Ikon Tabler
                    <span style="font-weight:400;color:var(--color-text-muted);margin-left:4px;">(opsional)</span>
                </label>
                <div style="display:flex;align-items:center;gap:10px;">
                    <input type="text" id="icon" name="icon"
                           value="{{ old('icon', $facility->icon) }}"
                           placeholder="Contoh: ti-snowflake, ti-wifi"
                           class="form-input"
                           style="flex:1;{{ $errors->has('icon') ? 'border-color:#f87171;' : '' }}"
                           oninput="updateIconPreview(this.value)">
                    @php $currentIcon = old('icon', $facility->icon); @endphp
                    <span id="icon-preview"
                          style="display:inline-flex;align-items:center;justify-content:center;
                                 width:36px;height:36px;flex-shrink:0;
                                 border:0.5px solid var(--color-border);
                                 border-radius:8px;
                                 background:var(--color-bg-secondary);
                                 color:var(--color-text-secondary);
                                 font-size:18px;">
                        @if ($currentIcon)
                            <i class="ti {{ $currentIcon }}"></i>
                        @else
                            <span style="font-size:11px;color:var(--color-text-muted);">?</span>
                        @endif
                    </span>
                </div>
                <p style="margin-top:4px;font-size:11px;color:var(--color-text-muted);">
                    Lihat daftar ikon di
                    <a href="https://tabler.io/icons" target="_blank"
                       style="color:var(--color-primary);text-decoration:none;"
                       onmouseover="this.style.textDecoration='underline'"
                       onmouseout="this.style.textDecoration='none'">tabler.io/icons</a>
                </p>
                @error('icon')
                    <p style="margin-top:4px;font-size:11px;color:var(--color-danger);">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status Aktif --}}
            <div style="margin-bottom:24px;">
                <label class="form-label">Status Aktif</label>
                <label style="display:inline-flex;align-items:center;gap:10px;cursor:pointer;">
                    <div style="position:relative;width:40px;height:22px;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" id="toggle_active" name="is_active" value="1"
                               class="sr-only peer"
                               {{ old('is_active', $facility->is_active) ? 'checked' : '' }}>
                        <div style="position:absolute;inset:0;border-radius:9999px;transition:background 150ms;"
                             id="toggle_track"></div>
                        <div style="position:absolute;top:3px;left:3px;width:16px;height:16px;
                                    background:#fff;border-radius:9999px;
                                    box-shadow:0 1px 2px rgba(0,0,0,.15);
                                    transition:transform 150ms;"
                             id="toggle_knob"></div>
                    </div>
                    <span style="font-size:13px;color:var(--color-text-secondary);" id="active_label">
                        {{ old('is_active', $facility->is_active) ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </label>
            </div>

            {{-- Footer --}}
            <div style="display:flex;align-items:center;gap:10px;padding-top:16px;border-top:0.5px solid var(--color-border);">
                <button type="submit" class="btn-primary">
                    <i class="ti ti-device-floppy"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>

<script>
function updateIconPreview(value) {
    const preview = document.getElementById('icon-preview');
    const trimmed = value.trim();
    if (trimmed) {
        preview.innerHTML = `<i class="ti ${trimmed}" style="font-size:18px;"></i>`;
    } else {
        preview.innerHTML = '<span style="font-size:11px;color:var(--color-text-muted);">?</span>';
    }
}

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
