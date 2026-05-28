<x-admin-layout title="Peminjaman Menunggu Persetujuan">

    <div class="max-w-7xl mx-auto"
         x-data="{ rejectModal: false, rejectUrl: '', rejectInfo: '', approveModal: false, approveUrl: '', approveInfo: '' }">

        {{-- Page header --}}
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <h1 style="font-size:20px; font-weight:600; color:var(--color-text-primary);">
                    Peminjaman Pending
                </h1>
                <span class="badge badge-pending" style="font-size:11px; padding:3px 10px;">
                    {{ $bookings->count() }} menunggu
                </span>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="btn-secondary" style="font-size:12px;">
                <i class="ti ti-list"></i>
                Semua Peminjaman
            </a>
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
        <form method="GET" action="{{ route('admin.bookings.pending') }}"
              class="flex flex-wrap items-center mb-5" style="gap:8px;">
            <select name="room_id" class="form-select" style="width:auto; min-width:168px;">
                <option value="">Pilih Ruangan</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ request('room_id') == $room->id ? 'selected' : '' }}>
                        {{ $room->name }}
                    </option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}"
                   class="form-input" style="width:auto;">
            <button type="submit" class="btn-primary">Filter</button>
            @if(request('date') || request('room_id'))
                <a href="{{ route('admin.bookings.pending') }}" class="btn-secondary">Reset</a>
            @endif
        </form>

        {{-- Empty state --}}
        @if($bookings->isEmpty())
            <div class="card" style="padding:48px 24px; text-align:center;">
                <div style="width:44px; height:44px; background:var(--color-success-bg); border-radius:9999px;
                            display:flex; align-items:center; justify-content:center; margin:0 auto 12px;">
                    <i class="ti ti-check" style="font-size:20px; color:var(--color-success);"></i>
                </div>
                <p style="font-weight:500; color:var(--color-text-primary);">Tidak ada peminjaman yang menunggu</p>
                <p style="font-size:13px; color:var(--color-text-muted); margin-top:4px;">Semua pengajuan sudah ditinjau</p>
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
                                <th>Peserta</th>
                                <th>Diajukan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $i => $booking)
                                <tr>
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
                                    <td style="max-width:200px;">
                                        @php $purpose = $booking->purpose; @endphp
                                        <span title="{{ $purpose }}"
                                              style="display:block; overflow:hidden; text-overflow:ellipsis;
                                                     white-space:nowrap; cursor:default;">
                                            {{ mb_strlen($purpose) > 40 ? mb_substr($purpose, 0, 40) . '…' : $purpose }}
                                        </span>
                                    </td>
                                    <td style="white-space:nowrap;">{{ $booking->attendees_count }} org</td>
                                    <td style="white-space:nowrap; font-size:11px; color:var(--color-text-muted);">
                                        {{ $booking->created_at->format('d M Y') }}<br>
                                        {{ $booking->created_at->format('H:i') }}
                                    </td>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:6px; flex-wrap:nowrap;">
                                            {{-- Setujui --}}
                                            <button type="button"
                                                    class="btn-success"
                                                    style="padding:5px 12px; font-size:12px;"
                                                    @click="approveModal = true;
                                                            approveUrl = {{ Js::from(route('admin.bookings.approve', $booking)) }};
                                                            approveInfo = {{ Js::from($booking->room->name . ' — ' . $booking->booking_date->format('d M Y') . ', ' . substr($booking->start_time, 0, 5) . '–' . substr($booking->end_time, 0, 5)) }}">
                                                Setujui
                                            </button>

                                            {{-- Tolak --}}
                                            <button type="button"
                                                    class="btn-danger"
                                                    style="padding:5px 12px; font-size:12px;"
                                                    @click="rejectModal = true;
                                                            rejectUrl = {{ Js::from(route('admin.bookings.reject', $booking)) }};
                                                            rejectInfo = {{ Js::from($booking->room->name . ' — ' . $booking->booking_date->format('d M Y')) }}">
                                                Tolak
                                            </button>

                                            {{-- Detail --}}
                                            <a href="{{ route('admin.bookings.show', $booking) }}"
                                               class="btn-icon" title="Lihat Detail"
                                               style="width:30px; height:30px; border-radius:6px;">
                                                <i class="ti ti-eye" style="font-size:15px;"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Modal Setujui --}}
        <div x-show="approveModal"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             style="display:none; background:rgba(0,0,0,0.4);">

            <div @click.outside="approveModal = false"
                 style="background:var(--color-surface); border-radius:16px; padding:24px;
                        width:100%; max-width:360px; box-shadow:0 20px 60px rgba(0,0,0,0.15);">

                <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                    <div style="width:32px; height:32px; border-radius:9999px; background:var(--color-success-bg);
                                display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <i class="ti ti-check" style="font-size:15px; color:var(--color-success);"></i>
                    </div>
                    <h3 style="font-size:15px; font-weight:600; color:var(--color-text-primary);">
                        Setujui Peminjaman
                    </h3>
                </div>
                <p x-text="approveInfo"
                   style="font-size:13px; color:var(--color-text-muted); margin-bottom:20px; padding-left:42px;"></p>

                <form method="POST" :action="approveUrl">
                    @csrf
                    @method('PATCH')
                    <div style="display:flex; gap:10px;">
                        <button type="button" @click="approveModal = false"
                                class="btn-secondary" style="flex:1; justify-content:center;">
                            Batal
                        </button>
                        <button type="submit"
                                class="btn-success" style="flex:1; justify-content:center;">
                            <i class="ti ti-check"></i>
                            Setujui
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Tolak --}}
        <div x-show="rejectModal"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             style="display:none; background:rgba(0,0,0,0.4);">

            <div @click.outside="rejectModal = false"
                 style="background:var(--color-surface); border-radius:16px; padding:24px;
                        width:100%; max-width:400px; box-shadow:0 20px 60px rgba(0,0,0,0.15);">

                <h3 style="font-size:16px; font-weight:600; color:var(--color-danger); margin-bottom:4px;">
                    Tolak Peminjaman
                </h3>
                <p x-text="rejectInfo"
                   style="font-size:13px; color:var(--color-text-muted); margin-bottom:20px;"></p>

                <form method="POST" :action="rejectUrl">
                    @csrf
                    @method('PATCH')
                    <div style="margin-bottom:16px;">
                        <label class="form-label">
                            Alasan Penolakan <span style="color:var(--color-danger);">*</span>
                        </label>
                        <textarea name="rejection_reason" rows="4" required class="form-textarea"
                                  placeholder="Contoh: Ruangan sedang dalam perbaikan..."></textarea>
                        @error('rejection_reason')
                            <p style="font-size:11px; color:var(--color-danger); margin-top:4px;">{{ $message }}</p>
                        @enderror
                    </div>
                    <div style="display:flex; gap:10px;">
                        <button type="button" @click="rejectModal = false"
                                class="btn-secondary" style="flex:1; justify-content:center;">
                            Batal
                        </button>
                        <button type="submit"
                                class="btn-danger-solid" style="flex:1; justify-content:center;">
                            Konfirmasi Tolak
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</x-admin-layout>
