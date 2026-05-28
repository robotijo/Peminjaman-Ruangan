<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 — Halaman Tidak Ditemukan | Peminjaman Ruangan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 min-h-screen flex items-center justify-center p-4">

    <div class="text-center max-w-md mx-auto">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <p class="text-6xl font-bold text-gray-200 mb-2">404</p>
        <h1 class="text-xl font-semibold text-gray-800 mb-2">Halaman Tidak Ditemukan</h1>
        <p class="text-sm text-gray-500 mb-8">
            Halaman yang Anda cari tidak ada atau sudah dipindahkan.
        </p>

        <div class="flex items-center justify-center gap-3">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '/' }}"
               class="px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-100 transition">
                &larr; Kembali
            </a>
            <a href="{{ route('home') }}"
               class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                Ke Beranda
            </a>
        </div>

        <p class="mt-8 text-xs text-gray-400">Peminjaman Ruangan</p>
    </div>

</body>
</html>
