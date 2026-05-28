@extends('layouts.main')

@section('title', $room->name . ' — Peminjaman Ruangan')

@push('styles')
<style>
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 16px;
        align-items: start;
    }
    .facility-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }
    @media (max-width: 900px) {
        .detail-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 500px) {
        .facility-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')

<div style="max-width: 1100px; margin: 0 auto; padding: 24px;">

    {{-- Breadcrumb --}}
    <nav style="display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--color-text-muted); margin-bottom: 20px;">
        <a href="{{ route('home') }}" style="color: var(--color-text-muted); text-decoration: none; transition: color 150ms;"
           onmouseover="this.style.color='var(--color-primary)'" onmouseout="this.style.color='var(--color-text-muted)'">
            Beranda
        </a>
        <i class="ti ti-chevron-right" style="font-size: 12px;"></i>
        <span style="color: var(--color-text-secondary);">{{ $room->name }}</span>
    </nav>

    {{-- Page header --}}
    <div style="margin-bottom: 20px;">
        <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
            <div>
                <h1 style="font-size: 22px; font-weight: 600; color: var(--color-text-primary); margin: 0 0 4px;">{{ $room->name }}</h1>
                <p style="font-size: 13px; color: var(--color-text-muted); margin: 0;">
                    {{ $room->roomType->name }} &middot; {{ $room->location }}
                    @if($room->code)
                        &middot; <span style="font-family: monospace; background: var(--color-bg-secondary); padding: 1px 6px; border-radius: 4px; font-size: 11px;">{{ $room->code }}</span>
                    @endif
                </p>
            </div>
            @if($room->is_active)
                <span class="badge badge-approved">Aktif</span>
            @else
                <span class="badge badge-rejected">Nonaktif</span>
            @endif
        </div>
    </div>

    {{-- 2-column layout --}}
    <div class="detail-grid">

        {{-- ===== KOLOM KIRI: Info ruangan ===== --}}
        <div style="display: flex; flex-direction: column; gap: 12px;">

            {{-- Info panel: kapasitas + meta --}}
            <div class="card" style="padding: 0; overflow: hidden;">
                <div style="padding: 16px; border-bottom: 0.5px solid var(--color-border);">
                    <p style="font-size: 11px; font-weight: 500; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 12px;">Informasi Ruangan</p>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">

                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 34px; height: 34px; border-radius: 8px; background: var(--color-primary-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="ti ti-users" style="font-size: 16px; color: var(--color-primary);"></i>
                            </div>
                            <div>
                                <p style="font-size: 10px; color: var(--color-text-muted); margin: 0; text-transform: uppercase; letter-spacing: 0.04em;">Kapasitas</p>
                                <p style="font-size: 13px; font-weight: 600; color: var(--color-text-primary); margin: 1px 0 0;">{{ $room->capacity }} orang</p>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 34px; height: 34px; border-radius: 8px; background: #f3e8ff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="ti ti-building" style="font-size: 16px; color: #7c3aed;"></i>
                            </div>
                            <div>
                                <p style="font-size: 10px; color: var(--color-text-muted); margin: 0; text-transform: uppercase; letter-spacing: 0.04em;">Jenis</p>
                                <p style="font-size: 13px; font-weight: 600; color: var(--color-text-primary); margin: 1px 0 0;">{{ $room->roomType->name }}</p>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 34px; height: 34px; border-radius: 8px; background: #fff7ed; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="ti ti-map-pin" style="font-size: 16px; color: #ea580c;"></i>
                            </div>
                            <div>
                                <p style="font-size: 10px; color: var(--color-text-muted); margin: 0; text-transform: uppercase; letter-spacing: 0.04em;">Lokasi</p>
                                <p style="font-size: 13px; font-weight: 600; color: var(--color-text-primary); margin: 1px 0 0;">{{ $room->location }}</p>
                            </div>
                        </div>

                    </div>
                </div>

                @if($room->description)
                <div style="padding: 14px 16px;">
                    <p style="font-size: 13px; color: var(--color-text-secondary); line-height: 1.7; margin: 0;">{{ $room->description }}</p>
                </div>
                @endif
            </div>

            {{-- Fasilitas panel --}}
            <div class="card" style="padding: 0; overflow: hidden;">
                <div style="padding: 14px 16px; border-bottom: 0.5px solid var(--color-border);">
                    <p style="font-size: 11px; font-weight: 500; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Fasilitas</p>
                </div>
                <div style="padding: 14px 16px;">
                    @if($room->facilities->isEmpty())
                        <p style="font-size: 13px; color: var(--color-text-muted); margin: 0;">Belum ada data fasilitas untuk ruangan ini.</p>
                    @else
                        @php
                            $grouped = $room->facilities->groupBy('category');
                            $hasCategories = $grouped->keys()->filter()->isNotEmpty();
                        @endphp

                        @if($hasCategories)
                            @foreach($grouped as $category => $facilities)
                                @if($category)
                                    <p style="font-size: 10px; font-weight: 600; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin: 0 0 8px; {{ !$loop->first ? 'margin-top: 14px;' : '' }}">
                                        {{ $category }}
                                    </p>
                                @endif
                                <div class="facility-grid" style="{{ !$loop->first && !$category ? 'margin-top: 8px;' : '' }}">
                                    @foreach($facilities as $facility)
                                        <div style="display: flex; align-items: center; gap: 8px; padding: 10px 12px; background: var(--color-bg-secondary); border-radius: 8px; border: 0.5px solid var(--color-border);">
                                            @if($facility->icon)
                                                <i class="ti {{ $facility->icon }}" style="font-size: 16px; color: var(--color-primary); flex-shrink: 0;"></i>
                                            @else
                                                <div style="width: 20px; height: 20px; border-radius: 4px; background: var(--color-primary-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                    <i class="ti ti-check" style="font-size: 11px; color: var(--color-primary);"></i>
                                                </div>
                                            @endif
                                            <span style="font-size: 12px; font-weight: 500; color: var(--color-text-secondary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $facility->name }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        @else
                            <div class="facility-grid">
                                @foreach($room->facilities as $facility)
                                    <div style="display: flex; align-items: center; gap: 8px; padding: 10px 12px; background: var(--color-bg-secondary); border-radius: 8px; border: 0.5px solid var(--color-border);">
                                        @if($facility->icon)
                                            <i class="ti {{ $facility->icon }}" style="font-size: 16px; color: var(--color-primary); flex-shrink: 0;"></i>
                                        @else
                                            <div style="width: 20px; height: 20px; border-radius: 4px; background: var(--color-primary-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                <i class="ti ti-check" style="font-size: 11px; color: var(--color-primary);"></i>
                                            </div>
                                        @endif
                                        <span style="font-size: 12px; font-weight: 500; color: var(--color-text-secondary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $facility->name }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            {{-- Jadwal Peminjaman panel --}}
            <div class="card" style="padding: 0; overflow: hidden;">
                <div style="padding: 14px 16px; border-bottom: 0.5px solid var(--color-border);">
                    <p style="font-size: 11px; font-weight: 500; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Jadwal Peminjaman</p>
                </div>
                <div style="padding: 14px 16px;">
                    @if($upcomingBookings->isEmpty())
                        <div style="display: flex; align-items: center; gap: 10px; padding: 12px 0; color: var(--color-text-muted);">
                            <i class="ti ti-calendar-off" style="font-size: 18px; flex-shrink: 0;"></i>
                            <span style="font-size: 13px;">Belum ada peminjaman terjadwal</span>
                        </div>
                    @else
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            @php $lastDate = null; @endphp
                            @foreach($upcomingBookings as $booking)
                                @php $date = $booking->booking_date->translatedFormat('l, d F Y'); @endphp
                                @if($date !== $lastDate)
                                    <p style="font-size: 10px; font-weight: 600; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin: {{ $loop->first ? '0' : '10px' }} 0 6px;">
                                        {{ $date }}
                                    </p>
                                    @php $lastDate = $date; @endphp
                                @endif
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; background: var(--color-bg-secondary); border-radius: 8px; border: 0.5px solid var(--color-border);">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div style="width: 6px; height: 6px; border-radius: 9999px; background: {{ $booking->status->value === 'ongoing' ? 'var(--color-ongoing)' : 'var(--color-success)' }}; flex-shrink: 0;"></div>
                                        <span style="font-size: 13px; font-weight: 500; color: var(--color-text-primary);">
                                            {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}
                                        </span>
                                    </div>
                                    <span class="badge {{ $booking->status->value === 'ongoing' ? 'badge-ongoing' : 'badge-approved' }}">
                                        {{ $booking->status->label() }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- ===== KOLOM KANAN: Ajukan Peminjaman ===== --}}
        <div id="ajukan" style="position: sticky; top: 76px;">
            <div class="card" style="padding: 0; overflow: hidden;">
                <div style="padding: 16px; border-bottom: 0.5px solid var(--color-border);">
                    <p style="font-size: 14px; font-weight: 600; color: var(--color-text-primary); margin: 0 0 2px;">Ajukan Peminjaman</p>
                    <p style="font-size: 12px; color: var(--color-text-muted); margin: 0;">Isi formulir pengajuan untuk meminjam ruangan ini.</p>
                </div>

                <div style="padding: 16px; display: flex; flex-direction: column; gap: 12px;">

                    {{-- Room quick info --}}
                    <div style="background: var(--color-bg-secondary); border-radius: 8px; border: 0.5px solid var(--color-border); padding: 12px;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                            <i class="ti ti-door" style="font-size: 14px; color: var(--color-text-muted);"></i>
                            <span style="font-size: 13px; font-weight: 500; color: var(--color-text-primary);">{{ $room->name }}</span>
                        </div>
                        <div style="display: flex; gap: 12px;">
                            <div style="display: flex; align-items: center; gap: 4px; font-size: 11px; color: var(--color-text-secondary);">
                                <i class="ti ti-users" style="font-size: 12px;"></i>
                                <span>{{ $room->capacity }} orang</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 4px; font-size: 11px; color: var(--color-text-secondary);">
                                <i class="ti ti-map-pin" style="font-size: 12px;"></i>
                                <span>{{ $room->location }}</span>
                            </div>
                        </div>
                    </div>

                    @auth
                        {{-- User info --}}
                        <div style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--color-text-secondary);">
                            <div style="width: 26px; height: 26px; border-radius: 9999px; background: var(--color-primary-light); color: var(--color-primary-text); font-size: 10px; font-weight: 500; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <span>{{ auth()->user()->name }}</span>
                        </div>

                        {{-- CTA --}}
                        @if($room->is_active)
                            @php
                                $bookingParams = array_filter([
                                    'room_id'    => $room->id,
                                    'date'       => request('date'),
                                    'start_time' => request('start_time'),
                                    'end_time'   => request('end_time'),
                                    'kapasitas'  => request('kapasitas'),
                                ]);
                            @endphp
                            <a href="{{ route('bookings.create', $bookingParams) }}"
                               class="btn-primary"
                               style="width: 100%; justify-content: center; text-align: center; box-sizing: border-box;">
                                <i class="ti ti-calendar-plus"></i>
                                Ajukan Peminjaman Sekarang
                            </a>
                        @else
                            <div style="width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 7px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; background: var(--color-bg-secondary); color: var(--color-text-muted); cursor: not-allowed; border: 0.5px solid var(--color-border); box-sizing: border-box;">
                                <i class="ti ti-ban" style="font-size: 14px;"></i>
                                Ruangan Tidak Tersedia
                            </div>
                        @endif
                    @else
                        <p style="font-size: 13px; color: var(--color-text-secondary); margin: 0; text-align: center;">
                            Silakan masuk terlebih dahulu untuk mengajukan peminjaman.
                        </p>
                        <a href="{{ route('login') }}"
                           class="btn-primary"
                           style="width: 100%; justify-content: center; text-align: center; box-sizing: border-box;">
                            <i class="ti ti-login"></i>
                            Masuk untuk Memesan
                        </a>
                    @endauth

                    {{-- Kembali --}}
                    <a href="{{ url()->previous() === url()->current() ? route('home') : url()->previous() }}"
                       class="btn-secondary"
                       style="width: 100%; justify-content: center; text-align: center; box-sizing: border-box;">
                        <i class="ti ti-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
