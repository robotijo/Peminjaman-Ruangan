<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} — Peminjaman Ruangan</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 12px;
            color: var(--color-text-secondary);
            text-decoration: none;
            cursor: pointer;
            transition: background 150ms ease, color 150ms ease;
        }
        .sidebar-item:hover {
            background: var(--color-bg-secondary);
            color: var(--color-text-primary);
        }
        .sidebar-item.active {
            background: #eff6ff;
            color: #1a56db;
            font-weight: 500;
        }
        .sidebar-item.active:hover {
            background: #eff6ff;
            color: #1a56db;
        }
        .sidebar-item i {
            font-size: 15px;
            flex-shrink: 0;
        }
        .sidebar-label {
            font-size: 10px;
            font-weight: 500;
            color: var(--color-text-muted);
            padding: 10px 10px 4px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .sidebar-badge {
            margin-left: auto;
            font-size: 10px;
            background: #ef4444;
            color: #fff;
            border-radius: 9999px;
            min-width: 16px;
            text-align: center;
            padding: 1px 5px;
            line-height: 1.5;
        }
        .logout-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            font-size: 14px;
            color: var(--color-text-muted);
            border-radius: 6px;
            transition: color 150ms ease, background 150ms ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logout-btn:hover {
            color: var(--color-danger);
            background: var(--color-danger-bg);
        }
        .header-icon-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            color: var(--color-text-muted);
            text-decoration: none;
            background: none;
            border: none;
            cursor: pointer;
            transition: background 150ms ease, color 150ms ease;
        }
        .header-icon-btn:hover {
            background: var(--color-bg-secondary);
            color: var(--color-primary);
        }
        .header-icon-btn i {
            font-size: 17px;
        }
    </style>
</head>
<body class="font-sans antialiased" style="background:var(--color-bg); color:var(--color-text-primary);"
      x-data="{ sidebarOpen: false }">

{{-- Mobile overlay --}}
<div x-show="sidebarOpen"
     @click="sidebarOpen = false"
     x-transition:enter="transition ease-out duration-150"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-100"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-20 bg-black/50 md:hidden"
     style="display:none;"></div>

<div style="display:flex; min-height:100vh;">

    {{-- ===== SIDEBAR ===== --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
           class="fixed md:sticky inset-y-0 left-0 z-30 flex flex-col flex-shrink-0 transition-transform duration-200"
           style="width:220px; background:var(--color-surface); border-right:0.5px solid var(--color-border); top:0; height:100vh; overflow-y:auto;">

        {{-- Brand area --}}
        <div style="padding:16px 16px 14px; border-bottom:0.5px solid var(--color-border); flex-shrink:0;">
            <div style="display:flex; align-items:center; gap:9px;">
                <div style="width:28px; height:28px; background:var(--color-primary); border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <i class="ti ti-building" style="font-size:14px; color:#fff;"></i>
                </div>
                <div style="min-width:0;">
                    <div style="font-size:13px; font-weight:600; color:var(--color-text-primary); line-height:1.3;">Peminjaman Ruangan</div>
                    <div style="font-size:10px; color:var(--color-text-muted); line-height:1.3;">Panel Admin</div>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav style="flex:1; padding:8px;">
            @php $pendingCount = \App\Models\Booking::where('status', 'pending')->count(); @endphp

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="ti ti-layout-dashboard"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.bookings.pending') }}"
               class="sidebar-item {{ request()->routeIs('admin.bookings.pending') ? 'active' : '' }}">
                <i class="ti ti-clock-hour-3"></i>
                <span style="flex:1;">Peminjaman Pending</span>
                @if($pendingCount > 0)
                    <span class="sidebar-badge">{{ $pendingCount > 99 ? '99+' : $pendingCount }}</span>
                @endif
            </a>

            <div class="sidebar-label">Master Data</div>

            <a href="{{ route('admin.rooms.index') }}"
               class="sidebar-item {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}">
                <i class="ti ti-building-community"></i>
                <span>Ruangan</span>
            </a>

            <a href="{{ route('admin.room-types.index') }}"
               class="sidebar-item {{ request()->routeIs('admin.room-types.*') ? 'active' : '' }}">
                <i class="ti ti-category"></i>
                <span>Jenis Ruangan</span>
            </a>

            <a href="{{ route('admin.facilities.index') }}"
               class="sidebar-item {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
                <i class="ti ti-star"></i>
                <span>Fasilitas</span>
            </a>

            <div class="sidebar-label">Laporan</div>

            <a href="{{ route('admin.reports.index') }}"
               class="sidebar-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="ti ti-chart-bar"></i>
                <span>Laporan</span>
            </a>

            <a href="{{ route('admin.monitoring') }}"
               class="sidebar-item {{ request()->routeIs('admin.monitoring') ? 'active' : '' }}">
                <i class="ti ti-calendar-stats"></i>
                <span>Monitoring</span>
            </a>

            @if(auth()->user()->hasRole('Admin'))
                <div class="sidebar-label">Pengaturan</div>

                <a href="{{ route('admin.users.index') }}"
                   class="sidebar-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="ti ti-users"></i>
                    <span>Users</span>
                </a>

                <a href="{{ route('admin.settings.index') }}"
                   class="sidebar-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="ti ti-settings"></i>
                    <span>Settings</span>
                </a>
            @endif
        </nav>

        {{-- User area (bottom) --}}
        <div style="border-top:0.5px solid var(--color-border); padding:12px; flex-shrink:0;">
            <div style="display:flex; align-items:center; gap:8px;">
                <div style="width:30px; height:30px; background:var(--color-primary-light); border-radius:9999px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <span style="font-size:12px; font-weight:600; color:var(--color-primary-text);">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
                <div style="flex:1; min-width:0;">
                    <div style="font-size:12px; font-weight:500; color:var(--color-text-primary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                    <div style="font-size:10px; color:var(--color-text-muted);">{{ auth()->user()->getRoleNames()->first() ?? 'Staf' }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn" title="Keluar">
                        <i class="ti ti-logout"></i>
                    </button>
                </form>
            </div>
        </div>

    </aside>

    {{-- ===== MAIN AREA ===== --}}
    <div style="flex:1; min-width:0; display:flex; flex-direction:column; background:var(--color-bg);">

        {{-- Header --}}
        <header style="height:52px; background:var(--color-surface); border-bottom:0.5px solid var(--color-border); display:flex; align-items:center; justify-content:space-between; padding:0 24px; flex-shrink:0;">
            <div style="display:flex; align-items:center; gap:10px;">
                {{-- Hamburger (mobile only) --}}
                <button @click="sidebarOpen = !sidebarOpen"
                        class="header-icon-btn md:hidden">
                    <i class="ti ti-menu-2"></i>
                </button>
                <span style="font-size:14px; font-weight:500; color:var(--color-text-primary);">{{ $title ?? 'Dashboard' }}</span>
            </div>

            <div style="display:flex; align-items:center; gap:8px;">
                {{-- User name --}}
                <div style="display:flex; align-items:center; gap:7px; padding-left:10px; border-left:0.5px solid var(--color-border);">
                    <div style="width:27px; height:27px; background:var(--color-primary-light); border-radius:9999px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <span style="font-size:11px; font-weight:600; color:var(--color-primary-text);">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    </div>
                    <span style="font-size:12px; font-weight:500; color:var(--color-text-primary);">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main style="flex:1; padding:24px; overflow:auto; background:var(--color-bg);">
            {{ $slot }}
        </main>

    </div>
</div>

</body>
</html>
