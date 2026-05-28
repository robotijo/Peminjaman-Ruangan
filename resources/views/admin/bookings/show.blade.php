<x-admin-layout :title="'Detail Peminjaman #' . $booking->id">

    <div class="max-w-5xl mx-auto" x-data="{ rejectModal: false, approveModal: false }">

        {{-- Back + title --}}
        <div style="margin-bottom:20px;">
            <a href="{{ url()->previous() }}"
               style="display:inline-flex; align-items:center; gap:6px; font-size:13px;
                      color:var(--color-text-muted); text-decoration:none; margin-bottom:12px;">
                <i class="ti ti-arrow-left" style="font-size:14px;"></i>
                Kembali
            </a>
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                <h1 style="font-size:20px; font-weight:600; color:var(--color-text-primary);">
                    Detail Peminjaman
                    <span style="font-size:15px; font-weight:400; color:var(--color-text-muted);">
                        #{{ $booking->id }}
                    </span>
                </h1>
                <span class="badge badge-{{ $booking->status->value }}"
                      style="font-size:12px; padding:4px 12px;">
                    {{ $booking->status->label() }}
                </span>
            </div>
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

        {{-- 2-panel layout --}}
        <div style="display:grid; grid-template-columns:1fr 260px; gap:20px; align-items:start;">

            {{-- ===== LEFT: Info panel ===== --}}
            <div>

                {{-- Peminjam --}}
                <div class="card" style="margin-bottom:16px;">
                    <p style="font-size:10px; font-weight:600; color:var(--color-text-muted);
                               text-transform:uppercase; letter-spacing:0.06em; margin-bottom:12px;">
                        Peminjam
                    </p>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div style="width:40px; height:40px; background:var(--color-primary-light);
                                    border-radius:9999px; display:flex; align-items:center;
                                    justify-content:center; flex-shrink:0;">
                            <span style="font-size:14px; font-weight:600; color:var(--color-primary-text);">
                                {{ strtoupper(substr($booking->user->name, 0, 2)) }}
                            </span>
                        </div>
                        <div>
                            <p style="font-weight:600; color:var(--color-text-primary);">
                                {{ $booking->user->name }}
                            </p>
                            <p style="font-size:12px; color:var(--color-text-muted);">
                                {{ $booking->user->email }}
                            </p>
                            @if($booking->user->unit)
                                <p style="font-size:12px; color:var(--color-text-muted);">
                                    {{ $booking->user->unit }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Ruangan --}}
                <div class="card" style="margin-bottom:16px;">
                    <p style="font-size:10px; font-weight:600; color:var(--color-text-muted);
                               text-transform:uppercase; letter-spacing:0.06em; margin-bottom:12px;">
                        Ruangan
                    </p>
                    <dl style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <div>
                            <dt style="font-size:11px; color:var(--color-text-muted); margin-bottom:2px;">Nama</dt>
                            <dd style="font-size:13px; font-weight:500; color:var(--color-text-primary);">
                                {{ $booking->room->name }}
                            </dd>
                        </div>
                        <div>
                            <dt style="font-size:11px; color:var(--color-text-muted); margin-bottom:2px;">Kode</dt>
                            <dd style="font-size:13px; font-weight:500; color:var(--color-text-primary);">
                                {{ $booking->room->code }}
                            </dd>
                        </div>
                        <div>
                            <dt style="font-size:11px; color:var(--color-text-muted); margin-bottom:2px;">Lokasi</dt>
                            <dd style="font-size:13px; font-weight:500; color:var(--color-text-primary);">
                                {{ $booking->room->location ?? '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt style="font-size:11px; color:var(--color-text-muted); margin-bottom:2px;">Kapasitas</dt>
                            <dd style="font-size:13px; font-weight:500; color:var(--color-text-primary);">
                                {{ $booking->room->capacity }} orang
                            </dd>
                        </div>
                    </dl>
                    @if($booking->room->facilities->isNotEmpty())
                        <div style="margin-top:12px; padding-top:12px; border-top:0.5px solid var(--color-border);">
                            <p style="font-size:11px; color:var(--color-text-muted); margin-bottom:6px;">Fasilitas</p>
                            <div style="display:flex; flex-wrap:wrap; gap:6px;">
                                @foreach($booking->room->facilities as $facility)
                                    <span class="chip">{{ $facility->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Jadwal & Keperluan --}}
                <div class="card" style="margin-bottom:16px;">
                    <p style="font-size:10px; font-weight:600; color:var(--color-text-muted);
                               text-transform:uppercase; letter-spacing:0.06em; margin-bottom:12px;">
                        Jadwal &amp; Keperluan
                    </p>
                    <dl style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <div>
                            <dt style="font-size:11px; color:var(--color-text-muted); margin-bottom:2px;">Tanggal</dt>
                            <dd style="font-size:13px; font-weight:500; color:var(--color-text-primary);">
                                {{ $booking->booking_date->translatedFormat('l, d M Y') }}
                            </dd>
                        </div>
                        <div>
                            <dt style="font-size:11px; color:var(--color-text-muted); margin-bottom:2px;">Waktu</dt>
                            <dd style="font-size:13px; font-weight:500; color:var(--color-text-primary);">
                                {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}
                            </dd>
                        </div>
                        <div>
                            <dt style="font-size:11px; color:var(--color-text-muted); margin-bottom:2px;">Jumlah Peserta</dt>
                            <dd style="font-size:13px; font-weight:500; color:var(--color-text-primary);">
                                {{ $booking->attendees_count }} orang
                            </dd>
                        </div>
                        <div>
                            <dt style="font-size:11px; color:var(--color-text-muted); margin-bottom:2px;">Diajukan</dt>
                            <dd style="font-size:13px; font-weight:500; color:var(--color-text-primary);">
                                {{ $booking->created_at->format('d M Y, H:i') }}
                            </dd>
                        </div>
                        <div style="grid-column:span 2;">
                            <dt style="font-size:11px; color:var(--color-text-muted); margin-bottom:2px;">Keperluan</dt>
                            <dd style="font-size:13px; font-weight:500; color:var(--color-text-primary); line-height:1.6;">
                                {{ $booking->purpose }}
                            </dd>
                        </div>
                        @if($booking->notes)
                            <div style="grid-column:span 2;">
                                <dt style="font-size:11px; color:var(--color-text-muted); margin-bottom:2px;">Catatan</dt>
                                <dd style="font-size:13px; font-weight:500; color:var(--color-text-primary); line-height:1.6;">
                                    {{ $booking->notes }}
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>

                {{-- Alasan penolakan --}}
                @if($booking->status->value === 'rejected' && $booking->rejection_reason)
                    <div class="card" style="margin-bottom:16px; background:var(--color-danger-bg);
                                             border-color:#fca5a5;">
                        <p style="font-size:10px; font-weight:600; color:var(--color-danger);
                                   text-transform:uppercase; letter-spacing:0.06em; margin-bottom:8px;">
                            Alasan Penolakan
                        </p>
                        <p style="font-size:13px; color:var(--color-danger); line-height:1.6;">
                            {{ $booking->rejection_reason }}
                        </p>
                    </div>
                @endif

                {{-- Action buttons (Pending only) --}}
                @if($booking->status->value === 'pending')
                    <div style="display:flex; gap:12px;">
                        <button type="button"
                                @click="approveModal = true"
                                class="btn-success" style="flex:1; justify-content:center; padding:10px 16px;">
                            <i class="ti ti-check"></i>
                            Setujui Peminjaman
                        </button>
                        <button type="button"
                                @click="rejectModal = true"
                                class="btn-danger-solid" style="flex:1; justify-content:center; padding:10px 16px;">
                            <i class="ti ti-x"></i>
                            Tolak Peminjaman
                        </button>
                    </div>
                @endif

            </div>

            {{-- ===== RIGHT: Timeline panel ===== --}}
            <div class="card">
                <p style="font-size:10px; font-weight:600; color:var(--color-text-muted);
                           text-transform:uppercase; letter-spacing:0.06em; margin-bottom:16px;">
                    Riwayat Status
                </p>

                @php
                    $events = [];

                    // 1. Diajukan (always)
                    $events[] = [
                        'label' => 'Pengajuan Dibuat',
                        'desc'  => 'Oleh ' . $booking->user->name,
                        'time'  => $booking->created_at,
                        'state' => 'done',
                    ];

                    // 2. Ditolak / Disetujui / Menunggu / Dibatalkan
                    if ($booking->reviewer && $booking->reviewed_at) {
                        if (in_array($booking->status->value, ['approved', 'ongoing', 'completed'])) {
                            $events[] = [
                                'label' => 'Disetujui',
                                'desc'  => 'Oleh ' . $booking->reviewer->name,
                                'time'  => $booking->reviewed_at,
                                'state' => 'approved',
                            ];
                        } elseif ($booking->status->value === 'rejected') {
                            $events[] = [
                                'label' => 'Ditolak',
                                'desc'  => 'Oleh ' . $booking->reviewer->name,
                                'time'  => $booking->reviewed_at,
                                'state' => 'rejected',
                            ];
                        }
                    } elseif ($booking->status->value === 'cancelled') {
                        $events[] = [
                            'label' => 'Dibatalkan',
                            'desc'  => 'Peminjaman dibatalkan',
                            'time'  => null,
                            'state' => 'cancelled',
                        ];
                    } elseif ($booking->status->value === 'pending') {
                        $events[] = [
                            'label' => 'Menunggu Persetujuan',
                            'desc'  => 'Sedang ditinjau oleh admin',
                            'time'  => null,
                            'state' => 'pending',
                        ];
                    }

                    // 3. Sedang Berlangsung
                    if (in_array($booking->status->value, ['ongoing', 'completed'])) {
                        $events[] = [
                            'label' => 'Sedang Berlangsung',
                            'desc'  => $booking->booking_date->format('d M Y') . ', '
                                       . substr($booking->start_time, 0, 5) . '–'
                                       . substr($booking->end_time, 0, 5),
                            'time'  => null,
                            'state' => $booking->status->value === 'completed' ? 'done' : 'active',
                        ];
                    }

                    // 4. Selesai
                    if ($booking->status->value === 'completed') {
                        $events[] = [
                            'label' => 'Selesai',
                            'desc'  => 'Peminjaman telah selesai',
                            'time'  => null,
                            'state' => 'done',
                        ];
                    }
                @endphp

                {{-- Timeline items --}}
                @foreach($events as $index => $event)
                    @php
                        $isLast = $index === count($events) - 1;
                        $dotBg = match($event['state']) {
                            'done'      => '#16a34a',
                            'approved'  => '#16a34a',
                            'active'    => '#1a56db',
                            'rejected'  => '#dc2626',
                            'cancelled' => '#94a3b8',
                            'pending'   => 'transparent',
                            default     => '#94a3b8',
                        };
                        $dotBorder = $event['state'] === 'pending'
                            ? '2px dashed #94a3b8'
                            : 'none';
                        $labelColor = match($event['state']) {
                            'active'   => '#1a56db',
                            'rejected' => '#dc2626',
                            default    => 'var(--color-text-primary)',
                        };
                    @endphp
                    <div style="display:flex; gap:12px; {{ $isLast ? '' : 'margin-bottom:0;' }}">
                        {{-- Dot + line column --}}
                        <div style="display:flex; flex-direction:column; align-items:center; flex-shrink:0; width:18px;">
                            <div style="width:10px; height:10px; border-radius:9999px;
                                        background:{{ $dotBg }}; border:{{ $dotBorder }};
                                        margin-top:3px; flex-shrink:0;"></div>
                            @if(!$isLast)
                                <div style="width:1px; flex:1; background:var(--color-border);
                                            margin-top:4px; min-height:20px;"></div>
                            @endif
                        </div>
                        {{-- Content --}}
                        <div style="{{ $isLast ? 'padding-bottom:0;' : 'padding-bottom:18px;' }}">
                            <p style="font-size:13px; font-weight:500; color:{{ $labelColor }}; line-height:1.4;">
                                {{ $event['label'] }}
                            </p>
                            <p style="font-size:12px; color:var(--color-text-secondary); margin-top:1px; line-height:1.5;">
                                {{ $event['desc'] }}
                            </p>
                            @if($event['time'])
                                <p style="font-size:11px; color:var(--color-text-muted); margin-top:2px;">
                                    {{ $event['time']->format('d M Y, H:i') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

        </div>{{-- end grid --}}

        {{-- Approve Modal --}}
        @if($booking->status->value === 'pending')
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
                    <p style="font-size:13px; color:var(--color-text-muted); margin-bottom:4px; padding-left:42px;">
                        {{ $booking->room->name }}
                    </p>
                    <p style="font-size:12px; color:var(--color-text-muted); margin-bottom:20px; padding-left:42px;">
                        {{ $booking->booking_date->translatedFormat('d M Y') }},
                        {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}
                    </p>

                    <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}">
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
        @endif

        {{-- Reject Modal (for pending detail page) --}}
        @if($booking->status->value === 'pending')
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
                    <p style="font-size:13px; color:var(--color-text-muted); margin-bottom:20px;">
                        {{ $booking->room->name }} — {{ $booking->booking_date->format('d M Y') }}
                    </p>

                    <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}">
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
        @endif

    </div>

</x-admin-layout>
