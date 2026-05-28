@extends('layouts.main')

@section('title', 'Profil Saya — Peminjaman Ruangan')

@section('content')
<div style="max-width: 640px; margin: 0 auto; padding: 32px 16px;">

    {{-- Header --}}
    <div style="margin-bottom: 24px;">
        <h2>Profil Saya</h2>
        <p style="font-size: 13px; color: var(--color-text-muted); margin-top: 2px;">Kelola informasi akun dan keamanan Anda</p>
    </div>

    {{-- Informasi Profil --}}
    @include('profile.partials.update-profile-information-form')

    {{-- Ubah Password --}}
    @include('profile.partials.update-password-form')

    {{-- Hapus Akun --}}
    @include('profile.partials.delete-user-form')

</div>
@endsection
