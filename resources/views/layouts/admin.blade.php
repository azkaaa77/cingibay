<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin - Warung Seblak Cingibay')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF3CF] text-[#790D17] antialiased min-h-screen overflow-x-clip">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Desktop Left Sidebar --}}
        <aside class="hidden lg:flex lg:w-64 lg:shrink-0 lg:flex-col lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto bg-[#790D17] text-[#FFF3CF] border-r border-[#790D17] bg-maroon">
            <div class="px-6 py-6 border-b border-[#FFF3CF]/15">
                <a href="{{ route('admin.dashboard') }}" class="block">
                    <span class="type-heading text-xl text-[#FFD900] leading-none block">Admin Cingibay</span>
                    <span class="mt-1.5 text-xs text-[#FFF3CF]/70 block">Panel Pengelola Warung</span>
                </a>
            </div>

            <nav aria-label="Navigasi admin" class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-h-[44px] px-3.5 rounded-[12px] text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#C91520] text-[#FFFFFF] ring-1 ring-[#FFD900]/60' : 'text-[#FFF3CF]/85 hover:bg-[#FFF3CF]/10 hover:text-[#FFD900]' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    <span>Ringkasan</span>
                </a>

                <a href="{{ route('admin.menus.index') }}" class="flex items-center gap-3 min-h-[44px] px-3.5 rounded-[12px] text-sm font-medium transition-colors {{ request()->routeIs('admin.menus.*') ? 'bg-[#C91520] text-[#FFFFFF] ring-1 ring-[#FFD900]/60' : 'text-[#FFF3CF]/85 hover:bg-[#FFF3CF]/10 hover:text-[#FFD900]' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h10" stroke-linecap="round"/>
                    </svg>
                    <span>Menu &amp; Stok</span>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 min-h-[44px] px-3.5 rounded-[12px] text-sm font-medium transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-[#C91520] text-[#FFFFFF] ring-1 ring-[#FFD900]/60' : 'text-[#FFF3CF]/85 hover:bg-[#FFF3CF]/10 hover:text-[#FFD900]' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M6 6h15l-1.5 9h-12z" stroke-linejoin="round"/>
                        <circle cx="9" cy="20" r="1.5"/>
                        <circle cx="18" cy="20" r="1.5"/>
                    </svg>
                    <span>Pesanan</span>
                </a>

                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 min-h-[44px] px-3.5 rounded-[12px] text-sm font-medium transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-[#C91520] text-[#FFFFFF] ring-1 ring-[#FFD900]/60' : 'text-[#FFF3CF]/85 hover:bg-[#FFF3CF]/10 hover:text-[#FFD900]' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 3v18h18" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7 14l4-4 4 3 5-6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Laporan</span>
                </a>

                <div class="pt-3 mt-3 border-t border-[#FFF3CF]/15">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 min-h-[44px] px-3.5 rounded-[12px] text-sm font-medium text-[#FFF3CF]/85 hover:bg-[#FFD900] hover:text-[#790D17] transition-colors">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" stroke-linecap="round"/>
                            <path d="M15 3h6v6M10 14L21 3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Lihat Web</span>
                    </a>
                </div>
            </nav>

            <div class="mt-auto p-4 border-t border-[#FFF3CF]/15">
                <form method="POST" action="{{ route('logout') }}" data-turbo="false">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 min-h-[44px] px-4 rounded-full border border-[#FFF3CF]/30 bg-[#FFF3CF]/10 text-[#FFF3CF] hover:bg-[#C91520] hover:border-[#C91520] hover:text-[#FFFFFF] transition-colors text-sm font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile Topbar (< lg) --}}
        <header class="lg:hidden sticky top-0 z-30 bg-[#790D17] text-[#FFF3CF] border-b border-[#C91520] px-4 h-16 flex items-center justify-between gap-3 bg-maroon">
            <div class="flex items-center gap-3 min-w-0">
                <button
                    id="admin-drawer-toggle"
                    type="button"
                    class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-[12px] border border-[#FFF3CF]/30 text-[#FFF3CF] hover:bg-[#FFD900] hover:text-[#790D17] transition-colors shrink-0"
                    aria-expanded="false"
                    aria-controls="admin-mobile-drawer"
                    aria-label="Buka menu admin"
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6" stroke-linecap="round"/>
                        <line x1="3" y1="12" x2="21" y2="12" stroke-linecap="round"/>
                        <line x1="3" y1="18" x2="21" y2="18" stroke-linecap="round"/>
                    </svg>
                </button>
                <span class="type-heading text-lg text-[#FFD900] truncate">
                    @yield('page_title', 'Admin Cingibay')
                </span>
            </div>

            <a href="{{ route('home') }}" class="inline-flex items-center min-h-[40px] px-3.5 rounded-full border border-[#FFF3CF]/30 text-xs font-medium text-[#FFF3CF] hover:bg-[#FFD900] hover:text-[#790D17] transition-colors shrink-0">
                Lihat Web
            </a>
        </header>

        {{-- Mobile Drawer (< lg) --}}
        <div id="admin-mobile-drawer" hidden class="lg:hidden fixed inset-0 z-[110]">
            <div id="admin-drawer-backdrop" class="absolute inset-0 bg-[#1A0709]/60"></div>
            <div class="relative z-10 w-72 max-w-[85vw] h-full bg-[#790D17] text-[#FFF3CF] flex flex-col border-r border-[#FFD900]/25 bg-maroon">
                <div class="px-5 py-4 border-b border-[#FFF3CF]/15 flex items-center justify-between">
                    <span class="type-heading text-lg text-[#FFD900]">Admin Cingibay</span>
                    <button
                        id="admin-drawer-close"
                        type="button"
                        class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-[12px] text-[#FFF3CF] hover:bg-[#FFF3CF]/10"
                        aria-label="Tutup menu admin"
                    >
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18" stroke-linecap="round"/>
                            <line x1="6" y1="6" x2="18" y2="18" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                <nav aria-label="Navigasi seluler admin" class="flex-1 px-4 py-4 space-y-1.5 overflow-y-auto">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-h-[44px] px-3.5 rounded-[12px] text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-[#C91520] text-[#FFFFFF]' : 'text-[#FFF3CF]/85 hover:bg-[#FFF3CF]/10' }}">
                        Ringkasan
                    </a>
                    <a href="{{ route('admin.menus.index') }}" class="flex items-center gap-3 min-h-[44px] px-3.5 rounded-[12px] text-sm font-medium {{ request()->routeIs('admin.menus.*') ? 'bg-[#C91520] text-[#FFFFFF]' : 'text-[#FFF3CF]/85 hover:bg-[#FFF3CF]/10' }}">
                        Menu &amp; Stok
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 min-h-[44px] px-3.5 rounded-[12px] text-sm font-medium {{ request()->routeIs('admin.orders.*') ? 'bg-[#C91520] text-[#FFFFFF]' : 'text-[#FFF3CF]/85 hover:bg-[#FFF3CF]/10' }}">
                        Pesanan
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 min-h-[44px] px-3.5 rounded-[12px] text-sm font-medium {{ request()->routeIs('admin.reports.*') ? 'bg-[#C91520] text-[#FFFFFF]' : 'text-[#FFF3CF]/85 hover:bg-[#FFF3CF]/10' }}">
                        Laporan
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center gap-3 min-h-[44px] px-3.5 rounded-[12px] text-sm font-medium text-[#FFF3CF]/85 hover:bg-[#FFD900] hover:text-[#790D17]">
                        Lihat Web
                    </a>
                </nav>

                <div class="p-4 border-t border-[#FFF3CF]/15">
                    <form method="POST" action="{{ route('logout') }}" data-turbo="false">
                        @csrf
                        <button type="submit" class="w-full min-h-[44px] rounded-full bg-[#C91520] text-[#FFFFFF] text-sm font-medium">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Main Content Area --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <main class="flex-1 min-w-0 max-w-[1360px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
                @if (session('success'))
                    <div class="mb-6 rounded-[14px] border-[1.5px] border-[#790D17] bg-[#FFD900] text-[#790D17] px-4 py-3 text-sm font-medium" role="status">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-6 rounded-[14px] border-[1.5px] border-[#FFD900] bg-[#790D17] text-[#FFD900] px-4 py-3 text-sm font-medium" role="alert">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
