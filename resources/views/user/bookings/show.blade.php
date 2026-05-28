@extends('layouts.main')

@section('title', 'Detail Peminjaman — ' . $booking->room->name)

@section('content')
@php
    $statusConfig = [
        'pending'   => ['bg' => 'bg-yellow-100',  'text' => 'text-yellow-700',  'dot' => 'bg-yellow-400',  'border' => 'border-yellow-200'],
        'approved'  => ['bg' => 'bg-green-100',   'text' => 'text-green-700',   'dot' => 'bg-green-500',   'border' => 'border-green-200'],
        'ongoing'   => ['bg' => 'bg-blue-100',    'text' => 'text-blue-700',    'dot' => 'bg-blue-500',    'border' => 'border-blue-200'],
        'rejected'  => ['bg' => 'bg-red-100',     'text' => 'text-red-700',     'dot' => 'bg-red-500',     'border' => 'border-red-200'],
        'cancelled' => ['bg' => 'bg-gray-100',    'text' => 'text-gray-500',    'dot' => 'bg-gray-400',    'border' => 'border-gray-200'],
        'completed' => ['bg' => 'bg-slate-100',   'text' => 'text-slate-600',   'dot' => 'bg-slate-500',   'border' => 'border-slate-200'],
    ];
    $sc = $statusConfig[$booking->status->value] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'dot' => 'bg-gray-400', 'border' => 'border-gray-200'];

    $timeline = [
        ['status' => 'pending',   'label' => 'Pengajuan Diterima', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['status' => 'approved',  'label' => 'Disetujui',          'icon' => 'M5 13l4 4L19 7'],
        ['status' => 'ongoing',   'label' => 'Sedang Berlangsung', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['status' => 'completed', 'label' => 'Selesai',            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];

    $statusOrder = ['pending' => 0, 'approved' => 1, 'ongoing' => 2, 'completed' => 3];
    $currentOrder = $statusOrder[$booking->status->value] ?? -1;

    $isTerminal = in_array($booking->status->value, ['rejected', 'cancelled']);
@endphp

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center space-x-1.5 text-sm text-gray-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <a href="{{ route('user.bookings.index') }}" class="hover:text-blue-600 transition">Peminjaman Saya</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-gray-600 font-medium truncate">{{ $booking->room->name }}</span>
    </nav>

    <div class="space-y-5">

        {{-- Status Banner --}}
        <div class="flex items-center justify-between p-4 rounded-xl border {{ $sc['border'] }} {{ $sc['bg'] }}">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full {{ $sc['dot'] }}"></span>
                <span class="font-semibold {{ $sc['text'] }}">{{ $booking->status->label() }}</span>
            </div>
            <span class="text-xs text-gray-500">
                Diajukan {{ $booking->created_at->diffForHumans() }}
            </span>
        </div>

        {{-- Room Info --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <h1 class="text-xl font-bold text-gray-900">{{ $booking->room->name }}</h1>
                    <span class="text-xs text-gray-400 font-mono">{{ $booking->room->code }}</span>
                </div>
                <span class="text-sm text-gray-500 bg-gray-100 px-2.5 py-1 rounded-lg font-medium">
                    {{ $booking->room->roomType->name }}
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Tanggal</p>
                    <p class="text-sm font-semibold text-gray-900">
                        {{ $booking->booking_date->translatedFormat('d M Y') }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Waktu</p>
                    <p class="text-sm font-semibold text-gray-900">
                        {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Lokasi</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $booking->room->location }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Kapasitas</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $booking->room->capacity }} orang</p>
                </div>
            </div>
        </div>

        {{-- Booking Details --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Detail Peminjaman</h2>
            <dl class="space-y-3">
                <div class="flex gap-4">
                    <dt class="text-sm text-gray-500 w-36 shrink-0">Keperluan</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $booking->purpose }}</dd>
                </div>
                <div class="flex gap-4">
                    <dt class="text-sm text-gray-500 w-36 shrink-0">Jumlah Peserta</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $booking->attendees_count }} orang</dd>
                </div>
                @if($booking->notes)
                    <div class="flex gap-4">
                        <dt class="text-sm text-gray-500 w-36 shrink-0">Catatan</dt>
                        <dd class="text-sm text-gray-700">{{ $booking->notes }}</dd>
                    </div>
                @endif
                <div class="flex gap-4">
                    <dt class="text-sm text-gray-500 w-36 shrink-0">Tanggal Pengajuan</dt>
                    <dd class="text-sm text-gray-700">{{ $booking->created_at->translatedFormat('d M Y, H:i') }}</dd>
                </div>
                @if($booking->reviewer)
                    <div class="flex gap-4">
                        <dt class="text-sm text-gray-500 w-36 shrink-0">Diproses oleh</dt>
                        <dd class="text-sm text-gray-700">{{ $booking->reviewer->name }} &bull; {{ $booking->reviewed_at?->translatedFormat('d M Y, H:i') }}</dd>
                    </div>
                @endif
            </dl>

            {{-- Rejection reason --}}
            @if($booking->status === \App\Enums\BookingStatus::REJECTED && $booking->rejection_reason)
                <div class="mt-4 flex items-start space-x-2 bg-red-50 border border-red-100 rounded-lg px-4 py-3 text-sm text-red-700">
                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="font-semibold mb-0.5">Alasan Penolakan</p>
                        <p>{{ $booking->rejection_reason }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Room Facilities --}}
        @if($booking->room->facilities->isNotEmpty())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Fasilitas Ruangan</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($booking->room->facilities as $facility)
                        <div class="flex items-center space-x-2.5 p-3 bg-gray-50 rounded-lg border border-gray-100">
                            @if($facility->icon)
                                <i class="ti {{ $facility->icon }} text-blue-500 flex-shrink-0" style="font-size:20px;"></i>
                            @else
                                <div class="w-7 h-7 bg-blue-100 rounded-md flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            @endif
                            <span class="text-sm font-medium text-gray-700">{{ $facility->name }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Status Timeline --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-5">Timeline Status</h2>

            @if($isTerminal)
                {{-- Rejected / Cancelled --}}
                <div class="flex items-start space-x-4">
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $sc['bg'] }} {{ $sc['text'] }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                    </div>
                    <div class="pb-2">
                        <p class="text-sm font-semibold {{ $sc['text'] }}">{{ $booking->status->label() }}</p>
                        @if($booking->reviewed_at)
                            <p class="text-xs text-gray-400 mt-0.5">{{ $booking->reviewed_at->translatedFormat('d M Y, H:i') }}</p>
                        @endif
                    </div>
                </div>
            @else
                <div class="space-y-0">
                    @foreach($timeline as $i => $step)
                        @php
                            $stepOrder = $statusOrder[$step['status']] ?? 99;
                            $isDone    = $currentOrder >= $stepOrder;
                            $isActive  = $booking->status->value === $step['status'];
                            $isLast    = $i === count($timeline) - 1;
                        @endphp
                        <div class="flex items-start space-x-4 {{ !$isLast ? 'pb-5' : '' }}">
                            {{-- Connector line + circle --}}
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center z-10 shrink-0
                                            {{ $isDone ? ($isActive ? 'bg-blue-600 text-white ring-4 ring-blue-100' : 'bg-green-500 text-white') : 'bg-gray-100 text-gray-400' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/>
                                    </svg>
                                </div>
                                @if(!$isLast)
                                    <div class="w-0.5 h-8 {{ $currentOrder > $stepOrder ? 'bg-green-400' : 'bg-gray-200' }} mt-1"></div>
                                @endif
                            </div>
                            {{-- Label --}}
                            <div class="{{ !$isLast ? 'pb-0' : '' }} pt-1">
                                <p class="text-sm font-semibold {{ $isDone ? 'text-gray-900' : 'text-gray-400' }}">
                                    {{ $step['label'] }}
                                </p>
                                @if($isActive && $booking->reviewed_at && in_array($step['status'], ['approved']))
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $booking->reviewed_at->translatedFormat('d M Y, H:i') }}</p>
                                @elseif($step['status'] === 'pending' && $isDone)
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $booking->created_at->translatedFormat('d M Y, H:i') }}</p>
                                @elseif($step['status'] === 'completed' && $isDone)
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $booking->updated_at->translatedFormat('d M Y, H:i') }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-between gap-3 pb-4">
            <a href="{{ route('user.bookings.index') }}"
               class="inline-flex items-center space-x-1 text-sm font-medium text-gray-500 hover:text-gray-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali</span>
            </a>

            @if($booking->status === \App\Enums\BookingStatus::PENDING)
                <button type="button"
                        onclick="document.getElementById('cancelDialog').classList.remove('hidden')"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition">
                    Batalkan Peminjaman
                </button>
            @endif
        </div>

    </div>
</div>

{{-- Cancel Confirmation Dialog --}}
@if($booking->status === \App\Enums\BookingStatus::PENDING)
    <div id="cancelDialog" class="fixed inset-0 z-50 hidden" aria-modal="true">
        <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" onclick="document.getElementById('cancelDialog').classList.add('hidden')"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-xl max-w-sm w-full p-6">
                <div class="flex items-center justify-center w-12 h-12 bg-red-100 rounded-full mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 text-center mb-1">Batalkan Peminjaman?</h3>
                <p class="text-sm text-gray-500 text-center mb-1 font-medium">{{ $booking->room->name }}</p>
                <p class="text-sm text-gray-500 text-center mb-5">
                    {{ $booking->booking_date->translatedFormat('d M Y') }},
                    {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                </p>
                <p class="text-sm text-gray-500 text-center mb-5">Tindakan ini tidak dapat dibatalkan.</p>
                <form method="POST" action="{{ route('user.bookings.cancel', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <div class="flex gap-3">
                        <button type="button"
                                onclick="document.getElementById('cancelDialog').classList.add('hidden')"
                                class="flex-1 px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                            Kembali
                        </button>
                        <button type="submit"
                                class="flex-1 px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition">
                            Ya, Batalkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection
