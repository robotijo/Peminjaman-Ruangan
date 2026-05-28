<x-admin-layout title="Master Data Fasilitas">
<div class="max-w-7xl mx-auto">

    {{-- Page Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h2 style="margin:0;">Master Data Fasilitas</h2>
            <p style="margin:2px 0 0;font-size:12px;color:var(--color-text-muted);">
                {{ $facilities->total() }} fasilitas terdaftar
            </p>
        </div>
        <a href="{{ route('admin.facilities.create') }}" class="btn-primary">
            <i class="ti ti-plus"></i> Tambah Fasilitas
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
    <form method="GET" action="{{ route('admin.facilities.index') }}">
        <div class="card-sm" style="margin-bottom:16px;">
            <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">

                {{-- Search --}}
                <div style="flex:1;min-width:160px;">
                    <label class="form-label">Cari</label>
                    <div style="position:relative;">
                        <i class="ti ti-search"
                           style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:14px;color:var(--color-text-muted);pointer-events:none;"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Nama fasilitas..."
                               class="form-input" style="padding-left:32px;">
                    </div>
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-select" style="min-width:140px;">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                                {{ $cat }}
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
                    <a href="{{ route('admin.facilities.index') }}" class="btn-secondary" style="padding:7px 14px;">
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
                        <th style="width:44px;">No</th>
                        <th>Nama Fasilitas</th>
                        <th style="width:90px;">Preview Ikon</th>
                        <th>Kategori</th>
                        <th>Digunakan di</th>
                        <th>Status</th>
                        <th style="text-align:right;padding-right:16px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($facilities as $facility)
                        <tr>
                            <td style="color:var(--color-text-muted);">
                                {{ ($facilities->currentPage() - 1) * $facilities->perPage() + $loop->iteration }}
                            </td>

                            <td style="font-weight:500;">{{ $facility->name }}</td>

                            <td>
                                @if ($facility->icon)
                                    <i class="ti {{ $facility->icon }}"
                                       style="font-size:18px;color:var(--color-text-secondary);"
                                       title="{{ $facility->icon }}"></i>
                                @else
                                    <span style="color:var(--color-text-muted);">—</span>
                                @endif
                            </td>

                            <td>
                                @if ($facility->category)
                                    <span class="chip">{{ $facility->category }}</span>
                                @else
                                    <span style="color:var(--color-text-muted);">—</span>
                                @endif
                            </td>

                            <td style="color:var(--color-text-muted);">
                                {{ $facility->rooms_count }} ruangan
                            </td>

                            {{-- Status toggle --}}
                            <td>
                                <form method="POST"
                                      action="{{ route('admin.facilities.toggle', $facility) }}"
                                      style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <label style="display:inline-flex;align-items:center;cursor:pointer;
                                                  position:relative;width:36px;height:20px;"
                                           title="{{ $facility->is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}">
                                        <input type="checkbox"
                                               style="position:absolute;opacity:0;width:0;height:0;"
                                               {{ $facility->is_active ? 'checked' : '' }}
                                               onchange="this.closest('form').submit()">
                                        <span style="position:absolute;inset:0;
                                                     background:{{ $facility->is_active ? '#22c55e' : '#cbd5e1' }};
                                                     border-radius:9999px;transition:background 150ms;"></span>
                                        <span style="position:absolute;top:2px;
                                                     {{ $facility->is_active ? 'right:2px;' : 'left:2px;' }}
                                                     width:16px;height:16px;background:#fff;
                                                     border-radius:9999px;
                                                     box-shadow:0 1px 2px rgba(0,0,0,.15);"></span>
                                    </label>
                                </form>
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <div style="display:flex;align-items:center;justify-content:flex-end;gap:6px;">
                                    <a href="{{ route('admin.facilities.edit', $facility) }}"
                                       class="btn-icon" title="Edit"
                                       style="width:30px;height:30px;">
                                        <i class="ti ti-edit" style="font-size:15px;"></i>
                                    </a>

                                    @if ($facility->rooms_count === 0)
                                        <form method="POST"
                                              action="{{ route('admin.facilities.destroy', $facility) }}"
                                              onsubmit="return confirm('Hapus fasilitas \'{{ addslashes($facility->name) }}\'? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon" title="Hapus"
                                                    style="width:30px;height:30px;color:var(--color-danger);">
                                                <i class="ti ti-trash" style="font-size:15px;"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="btn-icon"
                                              style="width:30px;height:30px;opacity:0.3;cursor:not-allowed;"
                                              title="Tidak dapat dihapus — masih digunakan di {{ $facility->rooms_count }} ruangan">
                                            <i class="ti ti-trash" style="font-size:15px;"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                style="text-align:center;padding:48px 16px;color:var(--color-text-muted);font-size:13px;">
                                Tidak ada data fasilitas ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($facilities->hasPages())
            <div style="padding:12px 16px;border-top:0.5px solid var(--color-border);">
                {{ $facilities->links() }}
            </div>
        @endif
    </div>

    <p style="margin-top:10px;font-size:12px;color:var(--color-text-muted);">
        Menampilkan {{ $facilities->firstItem() ?? 0 }}–{{ $facilities->lastItem() ?? 0 }}
        dari {{ $facilities->total() }} fasilitas
    </p>

</div>
</x-admin-layout>
