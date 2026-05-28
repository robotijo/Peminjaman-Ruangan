<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 — Kesalahan Server | Peminjaman Ruangan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 min-h-screen flex items-center justify-center p-4">

    <div class="text-center max-w-md mx-auto">
        <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>

        <p class="text-6xl font-bold text-gray-200 mb-2">500</p>
        <h1 class="text-xl font-semibold text-gray-800 mb-2">Terjadi Kesalahan Server</h1>
        <p class="text-sm text-gray-500 mb-8">
            Maaf, terjadi kesalahan pada server. Silakan coba beberapa saat lagi atau hubungi administrator.
        </p>

        <div class="flex items-center justify-center gap-3">
            <a href="javascript:location.reload()"
               class="px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-100 transition">
                Coba Lagi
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
