@extends('layouts.main')

@section('title', 'Pengajuan Terkirim — Peminjaman Ruangan')

@section('content')
<div style="max-width: 560px; margin: 0 auto; padding: 48px 16px;">

    {{-- Success header --}}
    <div style="text-align: center; margin-bottom: 28px;">
        <i class="ti ti-circle-check" style="font-size: 56px; color: var(--color-success); display: block; margin-bottom: 14px;"></i>
        <h2 style="margin-bottom: 8px;">Pengajuan Berhasil Dikirim</h2>
        <p style="font-size: 13px; color: var(--color-text-muted);">
            Pengajuan peminjaman Anda telah diterima dan sedang menunggu persetujuan admin.
        </p>
    </div>

    {{-- Booking summary card --}}
    <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 14px;">

        {{-- Status banner --}}
        <div style="background-color: var(--color-warning-bg); border-bottom: 0.5px solid #fde68a; padding: 10px 16px; display: flex; align-items: center; justify-content: space-between;">
            <span style="font-size: 13px; font-weight: 500; color: var(--color-warning);">Status Pengajuan</span>
            <span class="badge badge-pending" style="display: inline-flex; align-items: center; gap: 5px;">
                <span style="width: 6px; height: 6px; border-radius: 9999px; background-color: #f59e0b; flex-shrink: 0;"></span>
                Menunggu Persetujuan
            </span>
        </div>

        <div style="padding: 16px; display: flex; flex-direction: column; gap: 14px;">

            {{-- Ruangan --}}
            <div>
                <p style="font-size: 11px; font-weight: 500; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">Ruangan</p>
                <p style="font-size: 14px; font-weight: 600; color: var(--color-text-primary); margin-bottom: 2px;">{{ $booking->room->name }}</p>
                <p style="font-size: 12px; color: var(--color-text-muted); font-family: monospace;">{{ $booking->room->code }} &bull; {{ $booking->room->location }}</p>
            </div>

            <div style="border-top: 0.5px solid var(--color-border);"></div>

            {{-- Tanggal & Waktu --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <p style="font-size: 11px; font-weight: 500; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">Tanggal</p>
                    <p style="font-size: 13px; font-weight: 500; color: var(--color-text-primary);">{{ $booking->booking_date->translatedFormat('l, d F Y') }}</p>
                </div>
                <div>
                    <p style="font-size: 11px; font-weight: 500; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">Waktu</p>
                    <p style="font-size: 13px; font-weight: 500; color: var(--color-text-primary);">
                        {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                        –
                        {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }} WIB
                    </p>
                </div>
            </div>

            {{-- Keperluan & Peserta --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <p style="font-size: 11px; font-weight: 500; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">Keperluan</p>
                    <p style="font-size: 13px; color: var(--color-text-secondary);">{{ $booking->purpose }}</p>
                </div>
                <div>
                    <p style="font-size: 11px; font-weight: 500; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">Peserta</p>
                    <p style="font-size: 13px; color: var(--color-text-secondary);">{{ $booking->attendees_count }} orang</p>
                </div>
            </div>

            @if($booking->notes)
                <div>
                    <p style="font-size: 11px; font-weight: 500; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">Catatan</p>
                    <p style="font-size: 13px; color: var(--color-text-secondary);">{{ $booking->notes }}</p>
                </div>
            @endif

            {{-- Fasilitas --}}
            @if($booking->room->facilities->isNotEmpty())
                <div style="border-top: 0.5px solid var(--color-border); padding-top: 12px;">
                    <p style="font-size: 11px; font-weight: 500; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 8px;">Fasilitas</p>
                    <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                        @foreach($booking->room->facilities as $facility)
                            <span class="chip">
                                @if($facility->icon)<i class="ti {{ $facility->icon }}" style="font-size: 12px; margin-right: 2px;"></i>@endif
                                {{ $facility->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Info note --}}
    <div style="display: flex; align-items: flex-start; gap: 10px; background-color: var(--color-info-bg); border: 0.5px solid #bfdbfe; border-radius: 10px; padding: 12px 14px; margin-bottom: 24px; font-size: 13px; color: var(--color-info);">
        <i class="ti ti-info-circle" style="font-size: 16px; flex-shrink: 0; margin-top: 1px;"></i>
        <span>Admin akan meninjau pengajuan Anda dan mengonfirmasi status peminjaman.</span>
    </div>

    {{-- Actions --}}
    <div style="text-align: center;">
        <a href="{{ route('user.bookings.index') }}" class="btn-primary">
            <i class="ti ti-list" style="font-size: 14px;"></i>
            Lihat Peminjaman Saya
        </a>
    </div>

</div>
@endsection
