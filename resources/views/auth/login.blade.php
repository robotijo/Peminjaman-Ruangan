<x-guest-layout>
    <div class="text-center mb-8">
        <h1 class="text-2xl font-semibold text-gray-800 tracking-tight">Peminjaman Ruangan</h1>
        <p class="mt-1 text-sm text-gray-500">Masuk untuk melanjutkan</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-900 placeholder-gray-400
                           focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-transparent
                           transition duration-150 @error('email') border-red-400 @enderror"
                    placeholder="nama@email.com"
                />
                @error('email')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-900
                           focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-transparent
                           transition duration-150 @error('password') border-red-400 @enderror"
                    placeholder="••••••••"
                />
                @error('password')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full py-2.5 px-4 bg-gray-800 hover:bg-gray-700 text-white text-sm font-medium
                       rounded-lg transition duration-150 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
            >
                Masuk
            </button>
        </form>
    </div>
</x-guest-layout>
