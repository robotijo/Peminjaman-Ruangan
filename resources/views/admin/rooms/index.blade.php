<x-admin-layout title="Master Data Ruangan">
<div class="max-w-7xl mx-auto">

    {{-- Page Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h2 style="margin:0;">Master Data Ruangan</h2>
            <p style="margin:2px 0 0;font-size:12px;color:var(--color-text-muted);">
                {{ $rooms->total() }} ruangan terdaftar
            </p>
        </div>
        <a href="{{ route('admin.rooms.create') }}" class="btn-primary">
            <i class="ti ti-plus"></i> Tambah Ruangan
        </a>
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

    {{-- Filter & Search --}}
    <form method="GET" action="{{ route('admin.rooms.index') }}">
        <div class="card-sm" style="margin-bottom:16px;">
            <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">

                {{-- Search --}}
                <div style="flex:1;min-width:180px;">
                    <label class="form-label">Cari</label>
                    <div style="position:relative;">
                        <i class="ti ti-search"
                           style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:14px;color:var(--color-text-muted);pointer-events:none;"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Nama, kode, atau lokasi..."
                               class="form-input" style="padding-left:32px;">
                    </div>
                </div>

                {{-- Jenis Ruangan --}}
                <div>
                    <label class="form-label">Jenis Ruangan</label>
                    <select name="room_type_id" class="form-select" style="min-width:150px;">
                        <option value="">Semua Jenis</option>
                        @foreach ($roomTypes as $type)
                            <option value="{{ $type->id }}"
                                    {{ request('room_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" style="min-width:120px;">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                {{-- Buttons --}}
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn-primary" style="padding:7px 14px;">
                        <i class="ti ti-search"></i> Cari
                    </button>
                    <a href="{{ route('admin.rooms.index') }}" class="btn-secondary" style="padding:7px 14px;">
                        Reset
                    </a>
                </div>

            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="card" style="padding:0;overflow:hidden;">
        <div style="overflow-x:auto;">
            <table class="table-base">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th style="text-align:center;">Kapasitas</th>
                        <th>Fasilitas</th>
                        <th>Status</th>
                        <th style="text-align:right;padding-right:16px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            {{-- Kode --}}
                            <td>
                                <span style="font-family:ui-monospace,monospace;font-size:12px;
                                             background:var(--color-bg-secondary);
                                             color:var(--color-text-secondary);
                                             padding:2px 6px;border-radius:5px;
                                             border:0.5px solid var(--color-border);
                                             white-space:nowrap;">
                                    {{ $room->code }}
                                </span>
                            </td>

                            <td style="font-weight:500;">{{ $room->name }}</td>

                            {{-- Jenis --}}
                            <td>
                                <span class="chip">{{ $room->roomType->name }}</span>
                            </td>

                            {{-- Kapasitas --}}
                            <td style="text-align:center;color:var(--color-text-secondary);">
                                {{ $room->capacity }}
                                <span style="font-size:11px;color:var(--color-text-muted);">org</span>
                            </td>

                            {{-- Fasilitas chips --}}
                            <td>
                                <div style="display:flex;flex-wrap:wrap;gap:4px;">
                                    @forelse ($room->facilities->take(3) as $facility)
                                        <span class="chip">
                                            @if ($facility->icon)
                                                <i class="ti {{ $facility->icon }}"
                                                   style="font-size:11px;margin-right:3px;color:var(--color-text-muted);"></i>
                                            @endif
                                            {{ $facility->name }}
                                        </span>
                                    @empty
                                        <span style="color:var(--color-text-muted);font-size:12px;">—</span>
                                    @endforelse
                                    @if ($room->facilities->count() > 3)
                                        <span class="chip chip-more">
                                            +{{ $room->facilities->count() - 3 }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- Status badge --}}
                            <td>
                                <span class="badge {{ $room->is_active ? 'badge-approved' : 'badge-cancelled' }}">
                                    {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <div style="display:flex;align-items:center;justify-content:flex-end;gap:6px;">

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.rooms.edit', $room) }}"
                                       class="btn-icon" title="Edit"
                                       style="width:30px;height:30px;">
                                        <i class="ti ti-edit" style="font-size:15px;"></i>
                                    </a>

                                    {{-- Lihat (public view) --}}
                                    <a href="{{ route('rooms.show', $room) }}" target="_blank"
                                       class="btn-icon" title="Lihat halaman ruangan"
                                       style="width:30px;height:30px;">
                                        <i class="ti ti-eye" style="font-size:15px;"></i>
                                    </a>

                                    {{-- Toggle aktif --}}
                                    <form method="POST"
                                          action="{{ route('admin.rooms.toggle', $room) }}"
                                          style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <label style="display:inline-flex;align-items:center;cursor:pointer;
                                                      position:relative;width:36px;height:20px;"
                                               title="{{ $room->is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}">
                                            <input type="checkbox"
                                                   style="position:absolute;opacity:0;width:0;height:0;"
                                                   {{ $room->is_active ? 'checked' : '' }}
                                                   onchange="this.closest('form').submit()">
                                            <span style="position:absolute;inset:0;
                                                         background:{{ $room->is_active ? '#22c55e' : '#cbd5e1' }};
                                                         border-radius:9999px;transition:background 150ms;"></span>
                                            <span style="position:absolute;top:2px;
                                                         {{ $room->is_active ? 'right:2px;' : 'left:2px;' }}
                                                         width:16px;height:16px;background:#fff;
                                                         border-radius:9999px;
                                                         box-shadow:0 1px 2px rgba(0,0,0,.15);"></span>
                                        </label>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                style="text-align:center;padding:48px 16px;color:var(--color-text-muted);font-size:13px;">
                                Tidak ada ruangan yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($rooms->hasPages())
            <div style="padding:12px 16px;border-top:0.5px solid var(--color-border);">
                {{ $rooms->links() }}
            </div>
        @endif
    </div>

    <p style="margin-top:10px;font-size:12px;color:var(--color-text-muted);">
        Menampilkan {{ $rooms->firstItem() ?? 0 }}–{{ $rooms->lastItem() ?? 0 }}
        dari {{ $rooms->total() }} ruangan
    </p>

</div>
</x-admin-layout>
