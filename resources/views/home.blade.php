@extends('layouts.app')

@section('title', 'Warung Seblak Cingibay - Pedasnya Bikin Nagih, Kebon Jeruk')

@section('content')
    {{-- Section 2: Hero Section --}}
    <section id="beranda"
        class="relative overflow-hidden bg-[#1A0709] text-[#FFF3CF] border-b border-[#790D17] py-16 md:py-24 bg-maroon">
        <img src="{{ asset('images/hero.jpg') }}" alt="" aria-hidden="true" fetchpriority="high"
            class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none select-none">
        <div aria-hidden="true"
            class="absolute inset-0 bg-gradient-to-r from-[#1A0709]/88 via-[#790D17]/60 to-[#1A0709]/25 pointer-events-none">
        </div>

        <div
            class="relative z-10 max-w-[1280px] mx-auto px-4 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full bg-[#FFD900] text-[#790D17] text-xs font-semibold tabular-nums mb-4">
                    Kebon Jeruk sejak 2014
                </span>
                <h1 class="type-display text-4xl sm:text-5xl lg:text-[52px] text-[#FFF3CF]">
                    Pedasnya Bikin Nagih, Pesan Makin Praktis di Seblak Cingibay
                </h1>
                <p class="mt-5 type-lead text-lg text-[#FFF3CF]/90 max-w-[540px]">
                    Melayani santri dan warga Kebon Jeruk sejak 2014. Racik topping seblak sesuai selera, checkout langsung
                    tercatat, dan kirim ke WhatsApp tanpa ketik manual.
                </p>
                <div class="mt-8 flex flex-wrap gap-3.5">
                    <a href="#katalog-preview" class="btn-primary">
                        Lihat Menu
                    </a>
                    <a href="{{ route('katalog') }}"
                        class="inline-flex items-center justify-center min-h-[48px] px-7 rounded-full border-[1.5px] border-[#FFF3CF]/70 bg-[#1A0709]/55 text-[#FFF3CF] hover:bg-[#FFD900] hover:text-[#790D17] hover:border-[#FFD900] transition-colors font-medium text-base">
                        Pesan Sekarang
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <figure data-hero-tilt class="hero-frame overflow-hidden p-2">
                    <div class="relative aspect-[4/3] rounded-[12px] overflow-hidden border border-[#790D17]">
                        <img src="{{ asset('images/seblakspesial.png') }}"
                            alt="Semangkuk Seblak Spesial Warung Seblak Cingibay" width="640" height="480"
                            fetchpriority="high" class="hero-frame-img w-full h-full object-cover block">
                        <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#790D17]/90 border border-[#FFD900]/45 text-[#FFD900] text-xs font-semibold">
                                Kuah Kencur
                            </span>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#FFF3CF]/95 border border-[#790D17]/30 text-[#790D17] text-xs font-semibold tabular-nums">
                                Sejak 2014
                            </span>
                        </div>
                        <span
                            class="absolute bottom-3 right-3 inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#F36B24] text-[#FFFFFF] text-xs font-semibold border border-[#790D17]/30">
                            Racikan Harian
                        </span>
                    </div>
                </figure>
            </div>
        </div>
    </section>

    {{-- Section 3: About Us (Tentang Kami) --}}
    <section id="tentang-kami" class="bg-[#790D17] text-[#FFF3CF] border-b border-[#790D17] py-16 md:py-20 bg-maroon">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full bg-[#FFD900]/15 text-[#FFD900] text-sm font-medium mb-4">
                    Cerita Warung
                </span>
                <h2 class="type-heading text-3xl sm:text-4xl text-[#FFD900]">
                    Tentang Kami
                </h2>
                <p class="mt-3 text-sm font-medium text-[#FFF3CF]/80">
                    Berdiri sejak 2014 di Kebon Jeruk, Jakarta Barat
                </p>
            </div>
            <div class="lg:col-span-7 space-y-4 text-base sm:text-lg leading-relaxed text-[#FFF3CF]/90 max-w-[704px]">
                <p>
                    Warung Seblak Cingibay dirintis oleh Pallih Waldan sejak 2014, dimulai dari jajanan cilor sederhana lalu
                    berkembang sejak 2016 menghadirkan seblak kuah kencur, Indomie, serta aneka minuman segar.
                </p>
                <p>
                    Berlokasi tepat di depan asrama santri Kebon Jeruk, kami menjaga bahan tetap segar setiap hari, rasa
                    konsisten di setiap porsi, dan harga tetap ramah di kantong santri maupun warga sekitar.
                </p>
            </div>
        </div>
    </section>

    {{-- Section 4: Katalog Seblak Best Seller --}}
    <section id="katalog-preview" class="bg-[#FFF3CF] border-b border-[#790D17]/15 py-16 md:py-20">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div>
                    <span class="eyebrow-pill mb-3">Menu Andalan</span>
                    <h2 class="type-heading text-3xl sm:text-4xl text-[#790D17]">
                        Seblak Best Seller
                    </h2>
                    <p class="mt-2 type-lead text-base sm:text-lg text-[#790D17]/80">
                        Menu seblak paling sering dipesan santri dan warga Kebon Jeruk.
                    </p>
                </div>
                <a href="{{ route('katalog') }}" class="btn-ink shrink-0">
                    Lihat Selengkapnya
                </a>
            </div>

            @if ($bestSellers->isEmpty())
                <div class="surface-panel p-8 text-center">
                    <p class="text-lg font-medium text-[#790D17]">Menu Seblak Best Seller belum tersedia saat ini.</p>
                    <a href="{{ route('katalog') }}" class="btn-primary mt-4">Buka Katalog Lengkap</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($bestSellers as $menu)
                        @include('partials.menu-card', ['menu' => $menu, 'showNoteInput' => false])
                    @endforeach
                </div>
            @endif

            <div class="mt-12 text-center">
                <a href="{{ route('katalog') }}" class="btn-primary">
                    Lihat Selengkapnya &amp; Racik Topping
                </a>
            </div>
        </div>
    </section>

    {{-- Section 5: Keunggulan Kami (Unboxed Feature Grid per Design.md) --}}
    <section id="keunggulan" class="bg-[#FFFFFF] text-[#790D17] border-b border-[#790D17]/15 py-16 md:py-20">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            <div class="max-w-[560px] mb-12">
                <span class="eyebrow-pill mb-3">Kenapa Cingibay</span>
                <h2 class="type-heading text-3xl sm:text-4xl text-[#790D17]">
                    Kenapa Pilih Warung Seblak Cingibay?
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2.5 text-[#C91520]">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path d="M12 22c4.97 0 9-4.03 9-9-4.97 0-9-4.03-9-9-4.97 0-9 4.03-9 9s4.03 9 9 9z" />
                        </svg>
                        <h3 class="text-base font-semibold text-[#790D17]">Bahan Segar Harian</h3>
                    </div>
                    <p class="text-sm text-[#790D17]/80 leading-relaxed">Stok kerupuk, sayur, ceker, dan topping dicek
                        setiap hari sebelum warung buka.</p>
                </div>

                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2.5 text-[#C91520]">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <rect x="2" y="6" width="20" height="12" rx="2" />
                            <circle cx="12" cy="12" r="2.5" />
                        </svg>
                        <h3 class="text-base font-semibold text-[#790D17]">Harga Ramah Kantong</h3>
                    </div>
                    <p class="text-sm text-[#790D17]/80 leading-relaxed">Harga jujur untuk santri dan pelajar, mulai dari Rp
                        2.000 per topping.</p>
                </div>

                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2.5 text-[#C91520]">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path d="M21 11.5a8.5 8.5 0 0 1-12.5 7.5L3 21l2-5.2A8.5 8.5 0 1 1 21 11.5z" />
                        </svg>
                        <h3 class="text-base font-semibold text-[#790D17]">Pesan Tanpa Antre</h3>
                    </div>
                    <p class="text-sm text-[#790D17]/80 leading-relaxed">Pilih menu di website, pesanan tercatat rapi dan
                        langsung terisi di WhatsApp.</p>
                </div>

                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2.5 text-[#C91520]">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h10" stroke-linecap="round" />
                        </svg>
                        <h3 class="text-base font-semibold text-[#790D17]">Bisa Custom Topping</h3>
                    </div>
                    <p class="text-sm text-[#790D17]/80 leading-relaxed">Bebas gabung kerupuk, dumpling, ceker, tulang, dan
                        atur level pedas sendiri.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 6: Cara Pemesanan --}}
    <section id="cara-pesan" class="bg-[#FFF3CF] border-b border-[#790D17]/15 py-16 md:py-20">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            <div class="max-w-[560px] mb-12">
                <span class="eyebrow-pill mb-3">Alur Pesan</span>
                <h2 class="type-heading text-3xl sm:text-4xl text-[#790D17]">
                    Cara Pemesanan
                </h2>
                <p class="mt-2 type-lead text-base sm:text-lg text-[#790D17]/80">
                    Empat langkah singkat tanpa perlu mengetik daftar pesanan di chat WhatsApp.
                </p>
            </div>

            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <li class="surface-panel p-6">
                    <span
                        class="tabular-nums inline-flex items-center justify-center px-3 py-1 rounded-full bg-[#790D17] text-[#FFD900] text-xs font-semibold">01</span>
                    <h3 class="mt-4 text-lg font-semibold text-[#790D17]">Login atau Daftar</h3>
                    <p class="mt-2 text-sm text-[#790D17]/80 leading-relaxed">Masuk atau buat akun pelanggan pakai nama dan
                        nomor WhatsApp aktif.</p>
                </li>
                <li class="surface-panel p-6">
                    <span
                        class="tabular-nums inline-flex items-center justify-center px-3 py-1 rounded-full bg-[#790D17] text-[#FFD900] text-xs font-semibold">02</span>
                    <h3 class="mt-4 text-lg font-semibold text-[#790D17]">Pilih Menu &amp; Topping</h3>
                    <p class="mt-2 text-sm text-[#790D17]/80 leading-relaxed">Buka halaman katalog, racik topping custom,
                        dan tulis level pedas di catatan.</p>
                </li>
                <li class="surface-panel p-6">
                    <span
                        class="tabular-nums inline-flex items-center justify-center px-3 py-1 rounded-full bg-[#F36B24]/20 border border-[#F36B24] text-[#790D17] text-xs font-semibold">03</span>
                    <h3 class="mt-4 text-lg font-semibold text-[#790D17]">Checkout</h3>
                    <p class="mt-2 text-sm text-[#790D17]/80 leading-relaxed">Periksa rincian keranjang lalu tekan checkout
                        agar pesanan tersimpan dengan kode unik.</p>
                </li>
                <li class="surface-panel p-6">
                    <span
                        class="tabular-nums inline-flex items-center justify-center px-3 py-1 rounded-full bg-[#C91520] text-[#FFFFFF] text-xs font-semibold">04</span>
                    <h3 class="mt-4 text-lg font-semibold text-[#790D17]">Kirim via WhatsApp</h3>
                    <p class="mt-2 text-sm text-[#790D17]/80 leading-relaxed">Tautan WhatsApp otomatis terisi lengkap
                        daftar menu, topping, catatan, dan total harga.</p>
                </li>
            </ol>
        </div>
    </section>

    {{-- Section 7: Info Stok & Menu Harian --}}
    <section id="promo" class="bg-[#C91520] text-[#FFFFFF] border-b border-[#790D17] py-14 md:py-16 bg-chili">
        <div
            class="max-w-[1280px] mx-auto px-4 md:px-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="max-w-3xl">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full bg-[#FFD900] text-[#790D17] text-xs font-semibold mb-3">
                    Info Stok Harian
                </span>
                <h2 class="type-heading text-3xl sm:text-4xl text-[#FFFFFF]">
                    Cek Ketersediaan Topping Sebelum Pesan
                </h2>
                <p class="mt-3 text-base sm:text-lg text-[#FFF3CF] leading-relaxed">
                    Status ketersediaan topping seperti Ceker, Tulang, Dumpling Keju, dan Jamur Enoki diperbarui langsung
                    oleh warung setiap hari agar tidak kehabisan.
                </p>
            </div>
            <a href="{{ route('katalog', ['tab' => 'topping']) }}"
                class="inline-flex items-center justify-center min-h-[48px] px-7 rounded-full bg-[#FFD900] text-[#790D17] hover:bg-[#FFF3CF] transition-colors font-semibold text-base shrink-0">
                Cek Stok Topping
            </a>
        </div>
    </section>

    {{-- Section 8: Lokasi & Jam Operasional --}}
    <section id="lokasi" class="bg-[#FFD900] text-[#790D17] py-16 md:py-20">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full bg-[#790D17] text-[#FFD900] text-xs font-semibold mb-4">
                    Kunjungi Warung
                </span>
                <h2 class="type-heading text-3xl sm:text-4xl text-[#790D17]">
                    Lokasi &amp; Jam Buka
                </h2>
                <dl class="mt-6 space-y-4 text-base sm:text-lg">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-[#790D17]/75">Alamat Warung</dt>
                        <dd class="mt-1 font-medium">{{ config('warung.address') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-[#790D17]/75">Jam Operasional</dt>
                        <dd class="mt-1 font-medium tabular-nums">{{ config('warung.hours') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-[#790D17]/75">WhatsApp Warung</dt>
                        <dd class="mt-1 font-medium tabular-nums">{{ config('warung.whatsapp_display') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-5 surface-panel bg-[#FFF3CF] p-6 sm:p-8 flex flex-col gap-3.5">
                <h3 class="text-xl font-semibold text-[#790D17]">Datang Langsung atau Chat</h3>
                <p class="text-sm text-[#790D17]/85 leading-relaxed">
                    Posisi warung tepat di seberang gerbang asrama santri Kebon Jeruk.
                </p>
                <a href="{{ config('warung.maps_url') }}" target="_blank" rel="noopener noreferrer"
                    class="btn-ink w-full">
                    Buka Google Maps
                </a>
                <a href="https://wa.me/{{ config('warung.whatsapp_number') }}" target="_blank" rel="noopener noreferrer"
                    class="btn-primary w-full">
                    Hubungi WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    @include('partials.footer')
@endsection
