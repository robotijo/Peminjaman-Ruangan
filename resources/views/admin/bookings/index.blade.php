<x-admin-layout title="Manajemen Booking">

    <div class="max-w-7xl mx-auto">

        {{-- Page header --}}
        <div class="flex items-center justify-between mb-5">
            <div>
                <h1 style="font-size:20px; font-weight:600; color:var(--color-text-primary);">
                    Semua Peminjaman
                </h1>
                <p style="font-size:13px; color:var(--color-text-muted); margin-top:2px;">
                    Riwayat dan status seluruh pengajuan peminjaman
                </p>
            </div>
            @php $pendingCount = \App\Models\Booking::where('status', 'pending')->count(); @endphp
            @if($pendingCount > 0)
                <a href="{{ route('admin.bookings.pending') }}"
                   class="btn-secondary"
                   style="background:var(--color-warning-bg); border-color:#fde68a; color:var(--color-warning);">
                    <span style="min-width:18px; height:18px; background:#f59e0b; color:#fff; font-size:10px;
                                 font-weight:600; border-radius:9999px; display:inline-flex;
                                 align-items:center; justify-content:center; padding:0 5px;">
                        {{ $pendingCount > 99 ? '99+' : $pendingCount }}
                    </span>
                    Tinjau Pending
                </a>
            @endif
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg text-sm"
                 style="background:var(--color-success-bg); color:var(--color-success); border:0.5px solid #bbf7d0;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 px-4 py-3 rounded-lg text-sm"
                 style="background:var(--color-danger-bg); color:var(--color-danger); border:0.5px solid #fca5a5;">
                {{ session('error') }}
            </div>
        @endif

        {{-- Filter bar --}}
        <form method="GET" action="{{ route('admin.bookings.index') }}"
              class="flex flex-wrap items-center mb-5" style="gap:8px;">

            {{-- Search --}}
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama / email peminjam…"
                   class="form-input" style="flex:1; min-width:200px;">

            {{-- Status --}}
            <select name="status" class="form-select" style="width:auto; min-width:148px;">
                <option value="all"      {{ request('status', 'all') === 'all'      ? 'selected' : '' }}>Semua Status</option>
                <option value="pending"  {{ request('status') === 'pending'         ? 'selected' : '' }}>Menunggu</option>
                <option value="approved" {{ request('status') === 'approved'        ? 'selected' : '' }}>Disetujui</option>
                <option value="ongoing"  {{ request('status') === 'ongoing'         ? 'selected' : '' }}>Berlangsung</option>
                <option value="rejected" {{ request('status') === 'rejected'        ? 'selected' : '' }}>Ditolak</option>
                <option value="cancelled"{{ request('status') === 'cancelled'       ? 'selected' : '' }}>Dibatalkan</option>
                <option value="completed"{{ request('status') === 'completed'       ? 'selected' : '' }}>Selesai</option>
            </select>

            {{-- Ruangan --}}
            <select name="room_id" class="form-select" style="width:auto; min-width:160px;">
                <option value="">Semua Ruangan</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ request('room_id') == $room->id ? 'selected' : '' }}>
                        {{ $room->name }}
                    </option>
                @endforeach
            </select>

            {{-- Tanggal --}}
            <input type="date" name="date" value="{{ request('date') }}"
                   class="form-input" style="width:auto;">

            <button type="submit" class="btn-primary">Filter</button>

            @if(request('search') || request('room_id') || request('date') || (request('status') && request('status') !== 'all'))
                <a href="{{ route('admin.bookings.index') }}" class="btn-secondary">Reset</a>
            @endif
        </form>

        {{-- Empty state --}}
        @if($bookings->isEmpty())
            <div class="card" style="padding:48px 24px; text-align:center;">
                <i class="ti ti-calendar-off" style="font-size:32px; color:var(--color-text-muted);"></i>
                <p style="font-size:13px; color:var(--color-text-muted); margin-top:10px;">
                    Tidak ada data peminjaman yang sesuai filter
                </p>
            </div>
        @else
            <div class="card" style="padding:0; overflow:hidden;">
                <div class="overflow-x-auto">
                    <table class="table-base">
                        <thead>
                            <tr>
                                <th style="width:36px;">No</th>
                                <th>Peminjam</th>
                                <th>Ruangan</th>
                                <th>Tanggal &amp; Jam</th>
                                <th>Keperluan</th>
                                <th>Status</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $i => $booking)
                                @php $isOngoing = $booking->status->value === 'ongoing'; @endphp
                                <tr style="{{ $isOngoing ? 'background-color:#eff6ff;' : '' }}">
                                    <td style="color:var(--color-text-muted);">{{ $i + 1 }}</td>
                                    <td>
                                        <p style="font-weight:500; color:var(--color-text-primary); white-space:nowrap;">
                                            {{ $booking->user->name }}
                                        </p>
                                        <p style="font-size:11px; color:var(--color-text-muted);">
                                            {{ $booking->user->unit ?? $booking->user->email }}
                                        </p>
                                    </td>
                                    <td>
                                        <p style="font-weight:500; color:var(--color-text-primary); white-space:nowrap;">
                                            {{ $booking->room->name }}
                                        </p>
                                        <p style="font-size:11px; color:var(--color-text-muted);">
                                            {{ $booking->room->code }}
                                        </p>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <p style="font-weight:500; color:var(--color-text-primary);">
                                            {{ $booking->booking_date->format('d M Y') }}
                                        </p>
                                        <p style="font-size:11px; color:var(--color-text-muted);">
                                            {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}
                                        </p>
                                    </td>
                                    <td style="max-width:180px;">
                                        @php $p = $booking->purpose; @endphp
                                        <span title="{{ $p }}"
                                              style="display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                            {{ mb_strlen($p) > 40 ? mb_substr($p, 0, 40) . '…' : $p }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $booking->status->value }}">
                                            {{ $booking->status->label() }}
                                        </span>
                                    </td>
                                    <td style="text-align:right;">
                                        <a href="{{ route('admin.bookings.show', $booking) }}"
                                           class="btn-icon" title="Lihat Detail"
                                           style="width:30px; height:30px; border-radius:6px; margin-left:auto;">
                                            <i class="ti ti-eye" style="font-size:15px;"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <p style="font-size:12px; color:var(--color-text-muted); margin-top:10px;">
                Menampilkan {{ $bookings->count() }} data
            </p>
        @endif

    </div>

</x-admin-layout>
