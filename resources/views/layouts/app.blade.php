@php
    $cartCount = collect(session('cart', []))->sum('qty');
    $waNumber = config('warung.whatsapp_number');
    $waGeneralUrl = "https://wa.me/{$waNumber}?text=" . rawurlencode('Halo Warung Seblak Cingibay, saya ingin bertanya tentang menu.');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Warung Seblak Cingibay - Kebon Jeruk')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF3CF] text-[#790D17] antialiased min-h-screen flex flex-col">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[200] focus:bg-[#790D17] focus:text-[#FFD900] focus:px-4 focus:py-2 focus:rounded-full focus:border-2 focus:border-[#FFD900]">
        Lewati ke konten utama
    </a>

    {{-- Sticky Navigation --}}
    <header class="sticky top-0 z-[100] bg-[#FFF3CF]/95 backdrop-blur-sm border-b border-[#790D17]/15">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 h-20 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                <span class="type-heading text-xl sm:text-2xl text-[#C91520] leading-none">
                    Cingibay
                </span>
                <span class="hidden sm:inline-block text-xs font-medium uppercase tracking-wider border-l border-[#790D17]/25 pl-3 text-[#790D17]/80">
                    Warung Seblak
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6 text-sm font-medium text-[#790D17]/85">
                <a href="{{ route('home') }}#beranda" class="hover:text-[#C91520] transition-colors py-2">Beranda</a>
                <a href="{{ route('home') }}#tentang-kami" class="hover:text-[#C91520] transition-colors py-2">Tentang Kami</a>
                <a href="{{ route('katalog') }}" class="hover:text-[#C91520] transition-colors py-2 {{ request()->routeIs('katalog') ? 'text-[#C91520] underline underline-offset-4' : '' }}">Katalog</a>
                <a href="{{ route('home') }}#cara-pesan" class="hover:text-[#C91520] transition-colors py-2">Cara Pesan</a>
                <a href="{{ route('home') }}#lokasi" class="hover:text-[#C91520] transition-colors py-2">Lokasi</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-2.5">
                <a href="{{ route('keranjang') }}" class="btn-outline !min-h-[40px] !px-4 text-sm relative" aria-label="Keranjang Belanja">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M6 6h15l-1.5 9h-12z" stroke-linejoin="round"/>
                        <circle cx="9" cy="20" r="1.5"/>
                        <circle cx="18" cy="20" r="1.5"/>
                        <path d="M6 6L5 3H2" stroke-linecap="round"/>
                    </svg>
                    <span class="hidden sm:inline">Keranjang</span>
                    <span data-cart-badge class="tabular-nums inline-flex items-center justify-center min-w-[22px] h-[22px] px-1.5 rounded-full bg-[#C91520] text-white text-xs font-semibold" {{ $cartCount > 0 ? '' : 'hidden' }}>
                        {{ $cartCount }}
                    </span>
                </a>

                @auth
                    <div class="hidden md:flex items-center gap-2">
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn-ink !min-h-[40px] !px-4 text-sm">Dashboard Admin</a>
                        @else
                            <a href="{{ route('riwayat.index') }}" class="btn-outline !min-h-[40px] !px-4 text-sm">Riwayat</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-outline !min-h-[40px] !px-4 text-sm">Logout</button>
                        </form>
                    </div>
                @else
                    <div class="hidden md:flex items-center gap-2">
                        <a href="{{ route('login') }}" class="btn-outline !min-h-[40px] !px-4 text-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn-primary !min-h-[40px] !px-5 text-sm">Daftar</a>
                    </div>
                @endauth

                <button
                    id="mobile-menu-toggle"
                    type="button"
                    class="lg:hidden inline-flex items-center justify-center gap-1.5 min-w-[44px] min-h-[44px] px-3 rounded-full border-[1.5px] border-[#790D17]/30 text-[#790D17] hover:bg-[#FFD900] hover:border-[#790D17] transition-colors"
                    aria-expanded="false"
                    aria-controls="mobile-menu-drawer"
                    aria-label="Buka menu navigasi"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6" stroke-linecap="round"/>
                        <line x1="3" y1="12" x2="21" y2="12" stroke-linecap="round"/>
                        <line x1="3" y1="18" x2="21" y2="18" stroke-linecap="round"/>
                    </svg>
                    <span class="text-sm font-medium">Menu</span>
                </button>
            </div>
        </div>

        <div id="mobile-menu-drawer" hidden class="lg:hidden border-t border-[#790D17]/15 bg-[#FFF3CF] px-4 py-5">
            <nav aria-label="Navigasi seluler" class="flex flex-col gap-1 text-base font-medium">
                <a href="{{ route('home') }}#beranda" class="py-2.5 px-3 rounded-[10px] hover:bg-[#FFD900]/70 transition-colors">Beranda</a>
                <a href="{{ route('home') }}#tentang-kami" class="py-2.5 px-3 rounded-[10px] hover:bg-[#FFD900]/70 transition-colors">Tentang Kami</a>
                <a href="{{ route('katalog') }}" class="py-2.5 px-3 rounded-[10px] hover:bg-[#FFD900]/70 transition-colors">Katalog Lengkap</a>
                <a href="{{ route('home') }}#cara-pesan" class="py-2.5 px-3 rounded-[10px] hover:bg-[#FFD900]/70 transition-colors">Cara Pesan</a>
                <a href="{{ route('home') }}#lokasi" class="py-2.5 px-3 rounded-[10px] hover:bg-[#FFD900]/70 transition-colors">Lokasi</a>
            </nav>
            <div class="mt-4 pt-4 border-t border-[#790D17]/15 flex flex-wrap gap-3">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn-ink w-full">Dashboard Admin</a>
                    @else
                        <a href="{{ route('riwayat.index') }}" class="btn-outline w-full">Riwayat Pesanan ({{ auth()->user()->nama }})</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="btn-primary w-full">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-outline flex-1">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary flex-1">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <div id="toast-container" class="fixed bottom-24 right-4 z-[120] flex flex-col gap-2 max-w-xs w-full pointer-events-none" aria-live="polite">
        @if (session('success'))
            <div class="toast-banner pointer-events-auto rounded-[14px] border-[1.5px] border-[#790D17] bg-[#FFD900] text-[#790D17] px-4 py-3 text-sm font-medium shadow-md" role="status">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="toast-banner pointer-events-auto rounded-[14px] border-[1.5px] border-[#FFD900] bg-[#790D17] text-[#FFD900] px-4 py-3 text-sm font-medium shadow-md" role="alert">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    @yield('footer')

    {{-- Global Floating WhatsApp Button --}}
    <a
        href="{{ $waGeneralUrl }}"
        target="_blank"
        rel="noopener noreferrer"
        class="fixed bottom-5 right-5 z-[95] btn-ink !min-h-[44px] !px-4 border-[#FFD900] shadow-md"
        aria-label="Hubungi Warung Seblak Cingibay via WhatsApp"
    >
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M21 11.5a8.5 8.5 0 0 1-12.5 7.5L3 21l2-5.2A8.5 8.5 0 1 1 21 11.5z" stroke-linejoin="round"/>
        </svg>
        <span class="text-sm font-medium">Chat WA</span>
    </a>
</body>
</html>
