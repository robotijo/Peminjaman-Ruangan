@extends('layouts.main')

@section('title', 'Peminjaman Saya — Peminjaman Ruangan')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div style="margin-bottom: 20px;">
        <h2>Peminjaman Saya</h2>
        <p style="font-size: 13px; color: var(--color-text-muted); margin-top: 2px;">
            {{ $counts->sum() }} peminjaman tercatat
        </p>
    </div>

    {{-- Filter Tabs --}}
    @php
        $tabs = [
            'all'       => ['label' => 'Semua',       'count' => $counts->sum()],
            'pending'   => ['label' => 'Menunggu',    'count' => $counts->get('pending', 0)],
            'approved'  => ['label' => 'Disetujui',   'count' => $counts->get('approved', 0)],
            'ongoing'   => ['label' => 'Berlangsung', 'count' => $counts->get('ongoing', 0)],
            'rejected'  => ['label' => 'Ditolak',     'count' => $counts->get('rejected', 0)],
            'completed' => ['label' => 'Selesai',     'count' => $counts->get('completed', 0)],
            'cancelled' => ['label' => 'Dibatalkan',  'count' => $counts->get('cancelled', 0)],
        ];
    @endphp

    <div style="display: flex; flex-wrap: wrap; gap: 6px; padding: 0 0 16px;">
        @foreach($tabs as $key => $tab)
            @php $active = $activeTab === $key; @endphp
            <a href="{{ route('user.bookings.index', ['status' => $key === 'all' ? null : $key]) }}"
               style="display: inline-flex; align-items: center; gap: 5px; font-size: 12px; padding: 5px 12px; border-radius: 9999px; border: 0.5px solid {{ $active ? 'var(--color-primary)' : 'var(--color-border)' }}; background-color: {{ $active ? 'var(--color-primary-light)' : 'var(--color-surface)' }}; color: {{ $active ? 'var(--color-primary-text)' : 'var(--color-text-muted)' }}; font-weight: {{ $active ? '500' : '400' }}; text-decoration: none; white-space: nowrap; transition: all 150ms ease;">
                {{ $tab['label'] }}
                @if($tab['count'] > 0)
                    <span style="font-size: 10px; font-weight: 600; min-width: 16px; height: 16px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; padding: 0 4px; background-color: {{ $active ? 'var(--color-primary)' : 'var(--color-bg-secondary)' }}; color: {{ $active ? '#fff' : 'var(--color-text-muted)' }};">
                        {{ $tab['count'] }}
                    </span>
                @endif
            </a>
        @endforeach
    </div>

    {{-- Booking List --}}
    @if($bookings->isEmpty())
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 56px 20px; text-align: center; background: var(--color-surface); border: 0.5px solid var(--color-border); border-radius: 12px;">
            <i class="ti ti-calendar-off" style="font-size: 40px; color: var(--color-text-muted); margin-bottom: 10px;"></i>
            <p style="font-size: 14px; font-weight: 500; color: var(--color-text-secondary); margin-bottom: 4px;">Belum ada peminjaman</p>
            <p style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 20px;">
                @if($activeTab === 'all')
                    Anda belum pernah mengajukan peminjaman ruangan.
                @else
                    Tidak ada peminjaman dengan status ini.
                @endif
            </p>
            <a href="{{ route('home') }}" class="btn-primary">Cari Ruangan</a>
        </div>
    @else
        <div style="display: flex; flex-direction: column; gap: 10px;">
            @foreach($bookings as $booking)
                @php
                    $statusMap = [
                        'pending'   => ['badge' => 'badge-pending',   'label' => 'Menunggu'],
                        'approved'  => ['badge' => 'badge-approved',  'label' => 'Disetujui'],
                        'ongoing'   => ['badge' => 'badge-ongoing',   'label' => 'Berlangsung'],
                        'rejected'  => ['badge' => 'badge-rejected',  'label' => 'Ditolak'],
                        'cancelled' => ['badge' => 'badge-cancelled', 'label' => 'Dibatalkan'],
                        'completed' => ['badge' => 'badge-completed', 'label' => 'Selesai'],
                    ];
                    $sm = $statusMap[$booking->status->value] ?? ['badge' => 'badge-cancelled', 'label' => $booking->status->label()];
                @endphp

                <div class="card-sm" style="transition: box-shadow 150ms ease;"
                     onmouseover="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.07)'"
                     onmouseout="this.style.boxShadow='none'">

                    {{-- Row atas: nama ruangan + status badge --}}
                    <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 8px;">
                        <span style="font-weight: 500; font-size: 14px; color: var(--color-text-primary); line-height: 1.4;">{{ $booking->room->name }}</span>
                        <span class="badge {{ $sm['badge'] }}" style="flex-shrink: 0; margin-top: 1px;">{{ $sm['label'] }}</span>
                    </div>

                    {{-- Row tengah: tanggal & jam --}}
                    <div style="display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--color-text-secondary); margin-bottom: 7px;">
                        <i class="ti ti-calendar" style="font-size: 13px; color: var(--color-text-muted); flex-shrink: 0;"></i>
                        <span>{{ $booking->booking_date->translatedFormat('d M Y') }}</span>
                        <i class="ti ti-clock" style="font-size: 13px; color: var(--color-text-muted); flex-shrink: 0; margin-left: 4px;"></i>
                        <span>{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</span>
                    </div>

                    {{-- Fasilitas chips --}}
                    @if($booking->room->facilities->isNotEmpty())
                        <div style="display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 7px;">
                            @foreach($booking->room->facilities->take(3) as $facility)
                                <span class="chip">
                                    @if($facility->icon)<i class="ti {{ $facility->icon }}" style="font-size: 12px; margin-right: 2px;"></i>@endif
                                    {{ $facility->name }}
                                </span>
                            @endforeach
                            @if($booking->room->facilities->count() > 3)
                                <span class="chip chip-more">+{{ $booking->room->facilities->count() - 3 }}</span>
                            @endif
                        </div>
                    @endif

                    {{-- Keperluan --}}
                    <p style="font-size: 12px; color: var(--color-text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 8px;">{{ $booking->purpose }}</p>

                    {{-- Alasan ditolak --}}
                    @if($booking->status === \App\Enums\BookingStatus::REJECTED && $booking->rejection_reason)
                        <div style="background-color: var(--color-danger-bg); border-radius: 8px; padding: 8px 10px; font-size: 11px; color: var(--color-danger); margin-bottom: 10px; line-height: 1.5;">
                            <strong>Alasan ditolak:</strong> {{ $booking->rejection_reason }}
                        </div>
                    @endif

                    {{-- Row bawah: aksi --}}
                    <div style="display: flex; align-items: center; justify-content: flex-end; gap: 6px; padding-top: 8px; border-top: 0.5px solid var(--color-border);">
                        @if($booking->status === \App\Enums\BookingStatus::PENDING)
                            <button type="button"
                                    onclick="openCancelDialog({{ $booking->id }}, '{{ $booking->room->name }}', '{{ $booking->booking_date->translatedFormat('d M Y') }}')"
                                    class="btn-danger"
                                    style="font-size: 12px; padding: 4px 10px;">
                                Batalkan
                            </button>
                        @endif
                        <a href="{{ route('user.bookings.show', $booking) }}"
                           class="btn-secondary"
                           style="font-size: 12px; padding: 4px 10px;">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Cancel Dialog --}}
<div id="cancelDialog" class="fixed inset-0 z-50 hidden" aria-modal="true">
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" onclick="closeCancelDialog()"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div style="background: var(--color-surface); border-radius: 16px; box-shadow: 0 8px 24px rgba(0,0,0,0.12); max-width: 360px; width: 100%; padding: 24px;">
            <div style="display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: var(--color-danger-bg); border-radius: 9999px; margin: 0 auto 16px;">
                <i class="ti ti-alert-triangle" style="font-size: 22px; color: var(--color-danger);"></i>
            </div>
            <h3 style="font-size: 15px; font-weight: 600; color: var(--color-text-primary); text-align: center; margin-bottom: 4px;">Batalkan Peminjaman?</h3>
            <p style="font-size: 13px; color: var(--color-text-secondary); text-align: center; margin-bottom: 2px;" id="dialogRoomName"></p>
            <p style="font-size: 13px; color: var(--color-text-muted); text-align: center; margin-bottom: 4px;" id="dialogDate"></p>
            <p style="font-size: 12px; color: var(--color-text-muted); text-align: center; margin-bottom: 20px;">Tindakan ini tidak dapat dibatalkan.</p>
            <form id="cancelForm" method="POST">
                @csrf
                @method('PATCH')
                <div style="display: flex; gap: 8px;">
                    <button type="button" onclick="closeCancelDialog()" class="btn-secondary" style="flex: 1; justify-content: center;">Kembali</button>
                    <button type="submit" class="btn-danger" style="flex: 1; justify-content: center;">Ya, Batalkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openCancelDialog(bookingId, roomName, date) {
    document.getElementById('dialogRoomName').textContent = roomName;
    document.getElementById('dialogDate').textContent = date;
    document.getElementById('cancelForm').action = '/user/my-bookings/' + bookingId + '/cancel';
    document.getElementById('cancelDialog').classList.remove('hidden');
}
function closeCancelDialog() {
    document.getElementById('cancelDialog').classList.add('hidden');
}
</script>
@endpush
@endsection
