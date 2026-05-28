{{-- $room: Room model, requires is_available (bool) set by controller --}}
<div class="card"
     style="padding: 0; overflow: hidden; transition: border-color 150ms ease;"
     onmouseover="this.style.borderColor='var(--color-border-focus)'"
     onmouseout="this.style.borderColor='var(--color-border)'">

    {{-- 1. Header area --}}
    <div style="padding: 14px 16px 0;">
        <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 10px;">
            <div style="min-width: 0;">
                <p style="font-size: 14px; font-weight: 500; color: var(--color-text-primary); margin: 0; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    {{ $room->name }}
                </p>
                <p style="font-size: 11px; color: var(--color-text-muted); margin: 2px 0 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    {{ $room->roomType->name }} &middot; {{ $room->location }}
                </p>
            </div>
            @if($room->is_available)
                <span class="badge badge-approved" style="flex-shrink: 0;">Tersedia</span>
            @else
                <span class="badge badge-rejected" style="flex-shrink: 0;">Terpesan</span>
            @endif
        </div>
    </div>

    {{-- 2. Meta row --}}
    <div style="padding: 8px 16px; display: flex; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 4px; font-size: 11px; color: var(--color-text-secondary);">
            <i class="ti ti-users" style="font-size: 13px; flex-shrink: 0;"></i>
            <span>{{ $room->capacity }} orang</span>
        </div>
        <div style="display: flex; align-items: center; gap: 4px; font-size: 11px; color: var(--color-text-secondary); overflow: hidden;">
            <i class="ti ti-map-pin" style="font-size: 13px; flex-shrink: 0;"></i>
            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $room->location }}</span>
        </div>
    </div>

    {{-- 3. Fasilitas area --}}
    <div style="padding: 4px 16px 12px; display: flex; flex-wrap: wrap; gap: 4px; min-height: 34px; align-items: flex-start;">
        @if($room->facilities->isNotEmpty())
            @foreach($room->facilities->take(4) as $facility)
                <span class="chip">
                    @if($facility->icon)
                        <i class="ti {{ $facility->icon }}" style="font-size: 10px; margin-right: 3px;"></i>
                    @endif{{ $facility->name }}
                </span>
            @endforeach
            @if($room->facilities->count() > 4)
                <span class="chip chip-more">+{{ $room->facilities->count() - 4 }} lainnya</span>
            @endif
        @else
            <span style="font-size: 11px; color: var(--color-text-muted);">-</span>
        @endif
    </div>

    {{-- 4. Footer --}}
    <div style="padding: 12px 16px; border-top: 0.5px solid var(--color-border); display: flex; gap: 8px;">
        <a href="{{ route('rooms.show', $room) }}"
           class="btn-secondary"
           style="flex: 1; justify-content: center; text-align: center;">
            Lihat Detail
        </a>
        @if($room->is_available)
            @php
                $searchParams = array_filter([
                    'date'       => request('tanggal'),
                    'start_time' => request('jam_mulai'),
                    'end_time'   => request('jam_selesai'),
                    'kapasitas'  => request('kapasitas'),
                ]);
                $searchQuery = $searchParams ? '?' . http_build_query($searchParams) : '';
            @endphp
            <a href="{{ route('rooms.show', $room) }}{{ $searchQuery }}#ajukan"
               class="btn-primary"
               style="flex: 1; justify-content: center; text-align: center;">
                Ajukan Peminjaman
            </a>
        @else
            <span style="flex: 1; display: inline-flex; align-items: center; justify-content: center; padding: 7px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; background: var(--color-bg-secondary); color: var(--color-text-muted); opacity: 0.5; cursor: not-allowed; white-space: nowrap; border: 0.5px solid var(--color-border);">
                Tidak Tersedia
            </span>
        @endif
    </div>

</div>
