<x-admin-layout title="Laporan">

<div class="max-w-7xl mx-auto">

    <div style="margin-bottom:20px;">
        <h1>Laporan</h1>
        <p>Rekap peminjaman dan statistik penggunaan ruangan</p>
    </div>

    {{-- Tab switcher --}}
    <div style="display:flex; border-bottom:0.5px solid var(--color-border); margin-bottom:20px; gap:4px;">
        <button type="button" onclick="switchTab('rekap')"
                id="tab-btn-rekap"
                style="padding:8px 20px; font-size:13px; font-weight:500; border-radius:8px 8px 0 0; border:0.5px solid transparent; border-bottom:none; cursor:pointer; transition:background 150ms ease, color 150ms ease;"
                class="{{ $activeTab === 'rekap' ? 'tab-active' : 'tab-inactive' }}">
            Rekap Peminjaman
        </button>
        <button type="button" onclick="switchTab('stats')"
                id="tab-btn-stats"
                style="padding:8px 20px; font-size:13px; font-weight:500; border-radius:8px 8px 0 0; border:0.5px solid transparent; border-bottom:none; cursor:pointer; transition:background 150ms ease, color 150ms ease;"
                class="{{ $activeTab === 'stats' ? 'tab-active' : 'tab-inactive' }}">
            Statistik Ruangan
        </button>
    </div>

    <style>
        .tab-active  { background:var(--color-surface); border-color:var(--color-border) !important; color:var(--color-primary); }
        .tab-inactive { background:var(--color-bg-secondary); color:var(--color-text-muted); }
        .tab-inactive:hover { color:var(--color-text-secondary); background:#edf0f4; }
    </style>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- TAB 1: REKAP PEMINJAMAN                                    --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div id="section-rekap" class="{{ $activeTab !== 'rekap' ? 'hidden' : '' }}">

        {{-- Filter panel --}}
        <form method="GET" action="{{ route('admin.reports.index') }}" class="card-sm" style="margin-bottom:16px;">
            <input type="hidden" name="tab" value="rekap">

            {{-- Main filters: 4-column grid --}}
            <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:10px; margin-bottom:10px;">
                <div>
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Ruangan</label>
                    <select name="room_id" class="form-select">
                        <option value="">Semua Ruangan</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ request('room_id') == $room->id ? 'selected' : '' }}>
                                {{ $room->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Menunggu</option>
                        <option value="approved"  {{ request('status') === 'approved'  ? 'selected' : '' }}>Disetujui</option>
                        <option value="ongoing"   {{ request('status') === 'ongoing'   ? 'selected' : '' }}>Berlangsung</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="rejected"  {{ request('status') === 'rejected'  ? 'selected' : '' }}>Ditolak</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
            </div>

            {{-- Secondary filters + actions --}}
            <div style="display:flex; flex-wrap:wrap; align-items:flex-end; gap:10px;">
                @if($units->isNotEmpty())
                <div>
                    <label class="form-label">Unit / Peminjam</label>
                    <select name="unit" class="form-select" style="width:180px;">
                        <option value="">Semua Unit</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit }}" {{ request('unit') === $unit ? 'selected' : '' }}>{{ $unit }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div style="flex:1; min-width:160px;">
                    <label class="form-label">Cari Nama Peminjam</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Nama peminjam..." class="form-input">
                </div>

                <div style="display:flex; gap:8px; align-items:center;">
                    <button type="submit" class="btn-primary">Tampilkan</button>
                    @if(request('date_from') || request('date_to') || request('room_id') || request('unit') || request('search') || (request('status') && request('status') !== 'all'))
                        <a href="{{ route('admin.reports.index') }}" class="btn-secondary">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Summary cards (3 columns) --}}
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:16px;">
            <div class="card">
                <p style="font-size:11px; font-weight:500; color:var(--color-text-muted); text-transform:uppercase; letter-spacing:0.04em;">Total Diajukan</p>
                <p style="font-size:28px; font-weight:700; color:var(--color-text-primary); margin-top:6px; line-height:1;">{{ $stats['total'] }}</p>
            </div>
            <div class="card" style="border-color:#bbf7d0; background:#f0fdf4;">
                <p style="font-size:11px; font-weight:500; color:var(--color-success); text-transform:uppercase; letter-spacing:0.04em;">Total Disetujui</p>
                <p style="font-size:28px; font-weight:700; color:var(--color-success); margin-top:6px; line-height:1;">{{ $stats['approved'] }}</p>
            </div>
            <div class="card" style="border-color:#fecaca; background:#fef2f2;">
                <p style="font-size:11px; font-weight:500; color:var(--color-danger); text-transform:uppercase; letter-spacing:0.04em;">Ditolak / Dibatalkan</p>
                <p style="font-size:28px; font-weight:700; color:var(--color-danger); margin-top:6px; line-height:1;">{{ $stats['rejected'] + $stats['cancelled'] }}</p>
            </div>
        </div>

        {{-- Result table --}}
        @if($bookings->isEmpty())
            <div class="card" style="padding:48px 20px; text-align:center;">
                <svg style="width:40px; height:40px; color:#d1d5db; margin:0 auto 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p style="font-size:13px; color:var(--color-text-muted);">Tidak ada data sesuai filter</p>
            </div>
        @else
            <div class="card" style="padding:0; overflow:hidden;">
                {{-- Export bar --}}
                <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 16px; border-bottom:0.5px solid var(--color-border);">
                    <span style="font-size:13px; color:var(--color-text-muted);">Menampilkan <strong style="color:var(--color-text-primary);">{{ $bookings->count() }}</strong> hasil</span>
                    <a href="{{ route('admin.reports.export') }}?{{ http_build_query(request()->only(['date_from','date_to','room_id','status','unit','search'])) }}"
                       class="btn-secondary" style="padding:5px 12px; font-size:12px;">
                        <i class="ti ti-file-spreadsheet" style="font-size:14px;"></i>
                        Export Excel
                    </a>
                </div>

                <div style="overflow-x:auto;">
                    <table class="table-base">
                        <thead>
                            <tr>
                                <th style="width:40px;">No</th>
                                <th>Peminjam</th>
                                <th>Ruangan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Keperluan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $i => $booking)
                                <tr>
                                    <td style="color:var(--color-text-muted);">{{ $i + 1 }}</td>
                                    <td>
                                        <p style="font-weight:500; color:var(--color-text-primary); margin:0;">{{ $booking->user->name }}</p>
                                        <p style="font-size:11px; color:var(--color-text-muted); margin:0;">{{ $booking->user->email }}</p>
                                        @if($booking->user->unit)
                                            <p style="font-size:10px; color:var(--color-text-muted); margin:0;">{{ $booking->user->unit }}</p>
                                        @endif
                                    </td>
                                    <td>
                                        <p style="font-weight:500; color:var(--color-text-primary); margin:0;">{{ $booking->room->name }}</p>
                                        <p style="font-size:11px; color:var(--color-text-muted); font-family:monospace; margin:0;">{{ $booking->room->code }}</p>
                                    </td>
                                    <td style="white-space:nowrap; color:var(--color-text-secondary);">
                                        {{ $booking->booking_date->format('d M Y') }}
                                    </td>
                                    <td style="white-space:nowrap; color:var(--color-text-muted);">
                                        {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}
                                    </td>
                                    <td style="max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; color:var(--color-text-secondary);">
                                        {{ $booking->purpose }}
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $booking->status->value }}">
                                            {{ $booking->status->label() }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>{{-- end section-rekap --}}


    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- TAB 2: STATISTIK PENGGUNAAN RUANGAN                        --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div id="section-stats" class="{{ $activeTab !== 'stats' ? 'hidden' : '' }}">

        {{-- Period filter --}}
        <form method="GET" action="{{ route('admin.reports.index') }}" class="card-sm" style="margin-bottom:16px;">
            <input type="hidden" name="tab" value="stats">
            <div style="display:flex; flex-wrap:wrap; align-items:flex-end; gap:10px;">
                <div>
                    <label class="form-label">Periode</label>
                    <select name="period" class="form-select" style="width:200px;">
                        <option value="all"     {{ $period === 'all'     ? 'selected' : '' }}>Semua Waktu</option>
                        <option value="3months" {{ $period === '3months' ? 'selected' : '' }}>±3 Bulan dari Sekarang</option>
                        <option value="month"   {{ $period === 'month'   ? 'selected' : '' }}>Bulan Ini</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Tampilkan</button>
            </div>
        </form>

        {{-- Stats table with utilisasi --}}
        @php
            $maxHours = $roomStats->max(fn($r) => (float) str_replace(',', '', $r['hours']));
        @endphp

        <div class="card" style="padding:0; overflow:hidden;">
            <div style="overflow-x:auto;">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Ruangan</th>
                            <th style="text-align:center;">Total Peminjaman</th>
                            <th style="text-align:center;">Total Disetujui</th>
                            <th style="text-align:center;">Total Jam</th>
                            <th style="text-align:left;">Utilisasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roomStats as $row)
                            @php $pct = $maxHours > 0 ? round(((float)str_replace(',', '', $row['hours']) / $maxHours) * 100) : 0; @endphp
                            <tr>
                                <td>
                                    <p style="font-weight:500; color:var(--color-text-primary); margin:0;">{{ $row['name'] }}</p>
                                    <p style="font-size:11px; color:var(--color-text-muted); font-family:monospace; margin:0;">{{ $row['code'] }}</p>
                                </td>
                                <td style="text-align:center; color:var(--color-text-secondary);">{{ $row['total'] }}</td>
                                <td style="text-align:center;">
                                    @if($row['approved'] > 0)
                                        <span class="badge badge-approved">{{ $row['approved'] }}</span>
                                    @else
                                        <span style="color:var(--color-text-muted);">0</span>
                                    @endif
                                </td>
                                <td style="text-align:center; font-weight:500; color:var(--color-text-secondary);">{{ $row['hours'] }} jam</td>
                                <td>
                                    <div style="display:flex; align-items:center; gap:8px;">
                                        <div style="width:80px; height:6px; background:var(--color-bg-secondary); border-radius:9999px; overflow:hidden; border:0.5px solid var(--color-border); flex-shrink:0;">
                                            <div style="width:{{ $pct }}%; height:100%; background:var(--color-primary); border-radius:9999px;"></div>
                                        </div>
                                        <span style="font-size:11px; color:var(--color-text-muted); white-space:nowrap;">{{ $pct }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; color:var(--color-text-muted); padding:40px 16px;">
                                    Tidak ada data ruangan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($roomStats->isNotEmpty())
                    <tfoot>
                        <tr style="background:var(--color-bg-secondary); font-weight:600;">
                            <td style="font-size:12px; color:var(--color-text-secondary);">Total Keseluruhan</td>
                            <td style="text-align:center; font-size:12px; color:var(--color-text-secondary);">{{ $roomStats->sum('total') }}</td>
                            <td style="text-align:center; font-size:12px; color:var(--color-success);">{{ $roomStats->sum('approved') }}</td>
                            <td style="text-align:center; font-size:12px; color:var(--color-text-secondary);">{{ number_format($roomStats->sum(fn($r) => (float) str_replace(',', '', $r['hours'])), 1) }} jam</td>
                            <td></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

        @php
            $periodLabel = match($period) {
                'month'   => 'Bulan ini (' . now()->translatedFormat('F Y') . ')',
                '3months' => '±3 bulan dari sekarang (' . now()->subMonths(3)->format('d M Y') . ' – ' . now()->addMonths(3)->format('d M Y') . ')',
                default   => 'Semua waktu',
            };
        @endphp
        <p style="margin-top:10px; font-size:11px; color:var(--color-text-muted);">Periode: {{ $periodLabel }}</p>

    </div>{{-- end section-stats --}}

</div>

<script>
function switchTab(tab) {
    ['rekap', 'stats'].forEach(function(t) {
        const section = document.getElementById('section-' + t);
        const btn     = document.getElementById('tab-btn-' + t);
        if (t === tab) {
            section.classList.remove('hidden');
            btn.classList.remove('tab-inactive');
            btn.classList.add('tab-active');
        } else {
            section.classList.add('hidden');
            btn.classList.remove('tab-active');
            btn.classList.add('tab-inactive');
        }
    });
}
</script>

</x-admin-layout>
