{{-- Footer --}}
<footer class="bg-[#790D17] text-[#FFF3CF] border-t-4 border-[#C91520] py-16 md:py-20 bg-maroon">
    <div class="max-w-[1280px] mx-auto px-4 md:px-8 grid grid-cols-1 md:grid-cols-3 gap-10">
        <div>
            <p class="type-heading text-2xl text-[#FFD900] leading-none">Warung Seblak Cingibay</p>
            <p class="mt-4 text-sm text-[#FFF3CF]/85 max-w-sm leading-relaxed">
                UMKM kuliner di Kebon Jeruk sejak 2014. Menyajikan cilor, seblak racikan custom, Indomie, dan aneka es dengan harga ramah santri.
            </p>
        </div>

        <div>
            <h2 class="text-sm font-semibold uppercase tracking-wider text-[#FFD900] mb-3">Navigasi Cepat</h2>
            <ul class="space-y-2.5 text-sm">
                <li><a href="{{ route('home') }}#beranda" class="text-[#FFF3CF]/80 hover:text-[#FFD900] transition-colors">Beranda</a></li>
                <li><a href="{{ route('home') }}#tentang-kami" class="text-[#FFF3CF]/80 hover:text-[#FFD900] transition-colors">Tentang Kami</a></li>
                <li><a href="{{ route('katalog') }}" class="text-[#FFF3CF]/80 hover:text-[#FFD900] transition-colors">Katalog Lengkap</a></li>
                <li><a href="{{ route('home') }}#cara-pesan" class="text-[#FFF3CF]/80 hover:text-[#FFD900] transition-colors">Cara Pemesanan</a></li>
                <li><a href="{{ route('home') }}#lokasi" class="text-[#FFF3CF]/80 hover:text-[#FFD900] transition-colors">Lokasi Warung</a></li>
            </ul>
        </div>

        <div>
            <h2 class="text-sm font-semibold uppercase tracking-wider text-[#FFD900] mb-3">Kontak &amp; Pengelola</h2>
            <p class="text-sm text-[#FFF3CF]/90 tabular-nums">WhatsApp: {{ config('warung.whatsapp_display') }}</p>
            <p class="text-sm text-[#FFF3CF]/85 mt-1.5 leading-relaxed">{{ config('warung.address') }}</p>
            <div class="mt-5">
                <a href="{{ route('admin.login') }}" class="inline-flex items-center min-h-[40px] px-4 py-2 rounded-full border-[1.5px] border-[#FFF3CF]/40 text-[#FFF3CF] hover:bg-[#FFD900] hover:text-[#790D17] hover:border-[#FFD900] transition-colors text-sm font-medium">
                    Login Admin
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-[1280px] mx-auto px-4 md:px-8 mt-12 pt-6 border-t border-[#FFF3CF]/20 flex flex-col sm:flex-row justify-between gap-3 text-xs tracking-wide text-[#FFF3CF]/75">
        <p>Copyright &copy; 2026 Warung Seblak Cingibay</p>
        <p>Dikelola oleh {{ config('warung.owner') }} · Kebon Jeruk, Jakarta</p>
    </div>
</footer>
