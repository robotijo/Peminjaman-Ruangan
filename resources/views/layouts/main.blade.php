<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Peminjaman Ruangan'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen flex flex-col">

    {{-- ===== NAVBAR ===== --}}
    <nav x-data="{ mobileOpen: false }"
         style="background: var(--color-surface); border-bottom: 0.5px solid var(--color-border); position: sticky; top: 0; z-index: 50;">
        <div style="max-width: 1280px; margin: 0 auto; padding: 0 24px; height: 56px; display: flex; align-items: center; justify-content: space-between; gap: 16px;">

            {{-- KIRI: Brand --}}
            <a href="{{ route('home') }}" style="display: flex; align-items: center; gap: 10px; text-decoration: none; flex-shrink: 0;">
                <div style="width: 32px; height: 32px; background: #1a56db; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="ti ti-building" style="font-size: 16px; color: #fff; line-height: 1;"></i>
                </div>
                <span style="font-size: 14px; font-weight: 600; color: var(--color-text-primary); white-space: nowrap;">Peminjaman Ruangan</span>
            </a>

            {{-- TENGAH: Nav links (auth only, hidden on mobile) --}}
            @auth
            <div class="hidden md:flex" style="align-items: center; gap: 2px;">
                @php
                    $navActive  = 'color: #1a56db; background: #eff6ff;';
                    $navDefault = 'color: var(--color-text-secondary); background: transparent;';
                @endphp
                <a href="{{ route('home') }}"
                   style="font-size: 13px; padding: 6px 12px; border-radius: 6px; text-decoration: none; transition: background 150ms, color 150ms; {{ request()->routeIs('home') ? $navActive : $navDefault }}"
                   @if(!request()->routeIs('home')) onmouseover="this.style.background='var(--color-bg-secondary)'" onmouseout="this.style.background='transparent'" @endif>
                    Cari Ruangan
                </a>
                <a href="{{ route('user.bookings.index') }}"
                   style="font-size: 13px; padding: 6px 12px; border-radius: 6px; text-decoration: none; transition: background 150ms, color 150ms; {{ request()->routeIs('user.bookings.*') ? $navActive : $navDefault }}"
                   @if(!request()->routeIs('user.bookings.*')) onmouseover="this.style.background='var(--color-bg-secondary)'" onmouseout="this.style.background='transparent'" @endif>
                    Peminjaman Saya
                </a>
            </div>
            @endauth

            {{-- KANAN: Actions --}}
            <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
                @auth
                    {{-- Panel Admin link (Admin/Staf only, desktop) --}}
                    @if(auth()->user()->hasAnyRole(['Admin', 'Staf']))
                        <a href="{{ route('admin.dashboard') }}"
                           class="hidden md:inline-flex"
                           style="align-items: center; gap: 6px; font-size: 13px; color: var(--color-text-secondary); padding: 6px 10px; border-radius: 6px; text-decoration: none; transition: background 150ms; white-space: nowrap;"
                           onmouseover="this.style.background='var(--color-bg-secondary)'" onmouseout="this.style.background='transparent'">
                            Panel Admin
                            <span style="font-size: 9px; font-weight: 600; background: #eff6ff; color: #1a56db; padding: 2px 6px; border-radius: 4px;">Admin</span>
                        </a>
                    @endif

                    {{-- User pill + dropdown --}}
                    <div style="position: relative;" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false"
                                style="display: flex; align-items: center; gap: 6px; padding: 4px 10px 4px 4px; border: 0.5px solid var(--color-border); border-radius: 9999px; background: var(--color-surface); cursor: pointer; outline: none;">
                            <div style="width: 26px; height: 26px; border-radius: 9999px; background: var(--color-primary-light); color: var(--color-primary-text); font-size: 11px; font-weight: 500; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <span style="font-size: 12px; font-weight: 500; color: var(--color-text-primary); max-width: 110px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ auth()->user()->unit ?? auth()->user()->name }}
                            </span>
                            <i class="ti ti-chevron-down" style="font-size: 12px; color: var(--color-text-muted);"></i>
                        </button>

                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             style="position: absolute; right: 0; top: calc(100% + 6px); width: 208px; background: var(--color-surface); border: 0.5px solid var(--color-border); border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); padding: 6px; z-index: 50;">

                            {{-- User info header --}}
                            <div style="padding: 6px 12px 10px;">
                                <p style="font-size: 13px; font-weight: 500; color: var(--color-text-primary); margin: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ auth()->user()->name }}</p>
                                <p style="font-size: 11px; color: var(--color-text-muted); margin: 2px 0 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ auth()->user()->email }}</p>
                            </div>
                            <div style="border-top: 0.5px solid var(--color-border); margin: 4px 0;"></div>

                            <a href="{{ route('profile.edit') }}"
                               style="display: flex; align-items: center; gap: 8px; padding: 7px 12px; font-size: 13px; color: var(--color-text-primary); border-radius: 8px; text-decoration: none; transition: background 150ms;"
                               onmouseover="this.style.background='var(--color-bg-secondary)'" onmouseout="this.style.background='transparent'">
                                <i class="ti ti-user" style="font-size: 14px; color: var(--color-text-muted);"></i>
                                Profil Saya
                            </a>

                            <div style="border-top: 0.5px solid var(--color-border); margin: 4px 0;"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        style="width: 100%; display: flex; align-items: center; gap: 8px; padding: 7px 12px; font-size: 13px; color: var(--color-danger); border-radius: 8px; background: transparent; border: none; cursor: pointer; text-align: left; transition: background 150ms;"
                                        onmouseover="this.style.background='var(--color-danger-bg)'" onmouseout="this.style.background='transparent'">
                                    <i class="ti ti-logout" style="font-size: 14px;"></i>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>

                @else
                    {{-- Guest: Masuk button --}}
                    <a href="{{ route('login') }}" class="btn-primary">Masuk</a>
                @endauth

                {{-- Mobile hamburger --}}
                <button @click="mobileOpen = !mobileOpen" class="btn-icon md:hidden" style="flex-shrink: 0;">
                    <i x-show="!mobileOpen" class="ti ti-menu-2" style="font-size: 18px;"></i>
                    <i x-show="mobileOpen" x-cloak class="ti ti-x" style="font-size: 18px;"></i>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div x-show="mobileOpen" x-cloak
             style="background: var(--color-surface); border-bottom: 0.5px solid var(--color-border); padding: 12px;">
            @auth
                <div style="padding: 4px 4px 10px; border-bottom: 0.5px solid var(--color-border); margin-bottom: 6px;">
                    <p style="font-size: 13px; font-weight: 600; color: var(--color-text-primary); margin: 0;">{{ auth()->user()->name }}</p>
                    <p style="font-size: 11px; color: var(--color-text-muted); margin: 2px 0 0;">{{ auth()->user()->unit ?? auth()->user()->email }}</p>
                </div>

                <a href="{{ route('home') }}"
                   style="display: block; padding: 8px 8px; font-size: 13px; border-radius: 6px; text-decoration: none; {{ request()->routeIs('home') ? 'color: #1a56db; background: #eff6ff;' : 'color: var(--color-text-secondary);' }}">
                    Cari Ruangan
                </a>
                <a href="{{ route('user.bookings.index') }}"
                   style="display: block; padding: 8px 8px; font-size: 13px; border-radius: 6px; text-decoration: none; {{ request()->routeIs('user.bookings.*') ? 'color: #1a56db; background: #eff6ff;' : 'color: var(--color-text-secondary);' }}">
                    Peminjaman Saya
                </a>

                @if(auth()->user()->hasAnyRole(['Admin', 'Staf']))
                    <a href="{{ route('admin.dashboard') }}"
                       style="display: flex; align-items: center; gap: 6px; padding: 8px 8px; font-size: 13px; color: var(--color-text-secondary); border-radius: 6px; text-decoration: none;">
                        Panel Admin
                        <span style="font-size: 9px; font-weight: 600; background: #eff6ff; color: #1a56db; padding: 2px 6px; border-radius: 4px;">Admin</span>
                    </a>
                @endif

                <a href="{{ route('profile.edit') }}"
                   style="display: block; padding: 8px 8px; font-size: 13px; color: var(--color-text-secondary); border-radius: 6px; text-decoration: none;">
                    Profil Saya
                </a>

                <div style="border-top: 0.5px solid var(--color-border); margin: 6px 0;"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            style="width: 100%; text-align: left; padding: 8px 8px; font-size: 13px; color: var(--color-danger); background: transparent; border: none; cursor: pointer; border-radius: 6px;">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-primary" style="width: 100%; justify-content: center;">Masuk</a>
            @endauth
        </div>
    </nav>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="flex-1">
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="fixed bottom-5 right-5 bg-green-600 text-white px-5 py-3 rounded-lg shadow-lg text-sm z-50 flex items-center space-x-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="fixed bottom-5 right-5 bg-red-600 text-white px-5 py-3 rounded-lg shadow-lg text-sm z-50 flex items-center space-x-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-white border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 text-center">
            <p class="text-sm text-gray-400">© {{ date('Y') }} Peminjaman Ruangan</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
