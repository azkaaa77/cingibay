@extends('layouts.app')

@section('title', 'Keranjang Belanja - Warung Seblak Cingibay')

@section('content')
    <section class="bg-[#790D17] text-[#FFF3CF] border-b border-[#790D17] py-10 md:py-12 bg-maroon">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            <h1 class="type-display text-3xl sm:text-4xl text-[#FFD900]">
                Keranjang Pesanan
            </h1>
            <p class="mt-2 text-base text-[#FFF3CF]/90">
                Periksa menu, jumlah, dan catatan level pedas sebelum checkout ke WhatsApp.
            </p>
        </div>
    </section>

    <section class="py-10 md:py-14">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            @if (empty($cartItems))
                <div class="surface-panel p-8 sm:p-12 text-center">
                    <h2 class="text-xl font-semibold text-[#790D17]">Keranjang Anda Masih Kosong</h2>
                    <p class="mt-2 text-base text-[#790D17]/75">
                        Pilih seblak favorit, racik topping custom, atau tambah minuman dari katalog.
                    </p>
                    <a href="{{ route('katalog') }}" class="btn-primary mt-6">
                        Buka Katalog Lengkap
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-8 space-y-4">
                        @foreach ($cartItems as $entry)
                            @php($menu = $entry['menu'])
                            <article class="surface-panel p-5 flex flex-col gap-4">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border border-[#790D17]/25 bg-[#FFF3CF] text-xs font-medium text-[#790D17]">
                                            {{ $menu->kategori }}
                                        </span>
                                        <h2 class="mt-1.5 text-lg font-semibold text-[#790D17]">{{ $menu->nama_menu }}</h2>
                                        <p class="tabular-nums text-sm text-[#790D17]/75">
                                            {{ $menu->formattedHarga() }} / satuan
                                        </p>
                                    </div>
                                    <p class="tabular-nums text-xl font-semibold text-[#790D17]">
                                        Rp {{ number_format($entry['subtotal'], 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pt-3.5 border-t border-[#E8D7A7]">
                                    <form method="POST" action="{{ route('keranjang.update', $menu->id) }}" class="flex-1 flex flex-col sm:flex-row gap-3">
                                        @csrf
                                        @method('PATCH')
                                        <div class="w-28">
                                            <label for="qty-{{ $menu->id }}" class="block text-xs font-medium uppercase tracking-wider text-[#790D17]/75 mb-1">Jumlah</label>
                                            <input
                                                id="qty-{{ $menu->id }}"
                                                type="number"
                                                name="qty"
                                                min="1"
                                                max="50"
                                                value="{{ $entry['qty'] }}"
                                                class="field-input tabular-nums"
                                            >
                                        </div>
                                        <div class="flex-1">
                                            <label for="note-{{ $menu->id }}" class="block text-xs font-medium uppercase tracking-wider text-[#790D17]/75 mb-1">Catatan Item</label>
                                            <input
                                                id="note-{{ $menu->id }}"
                                                type="text"
                                                name="catatan_item"
                                                maxlength="255"
                                                value="{{ $entry['catatan_item'] }}"
                                                placeholder="Contoh: Pedas level 3, kuah kental"
                                                class="field-input"
                                            >
                                        </div>
                                        <button type="submit" class="btn-outline sm:self-end !text-sm">
                                            Simpan
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('keranjang.remove', $menu->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-ink !text-sm w-full sm:w-auto">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <aside class="lg:col-span-4 rounded-[16px] border-[1.5px] border-[#790D17] bg-[#FFD900] p-6">
                        <h2 class="type-heading text-2xl text-[#790D17]">Ringkasan Pesanan</h2>
                        <div class="mt-4 pt-4 border-t border-[#790D17]/25 flex items-center justify-between">
                            <span class="text-sm font-medium uppercase tracking-wider text-[#790D17]/85">Total Tagihan</span>
                            <span class="tabular-nums text-2xl font-semibold text-[#790D17]">
                                Rp {{ number_format($totalHarga, 0, ',', '.') }}
                            </span>
                        </div>

                        @auth
                            <form method="POST" action="{{ route('checkout') }}" class="mt-6 space-y-4">
                                @csrf
                                <div>
                                    <label for="catatan_umum" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">
                                        Catatan Umum (Opsional)
                                    </label>
                                    <textarea
                                        id="catatan_umum"
                                        name="catatan_umum"
                                        rows="3"
                                        maxlength="500"
                                        placeholder="Contoh: Diambil jam 17.30 atau antar ke gerbang asrama"
                                        class="field-input !bg-[#FFFFFF]"
                                    >{{ old('catatan_umum') }}</textarea>
                                </div>
                                <button type="submit" class="btn-primary w-full">
                                    Checkout &amp; Pesan via WhatsApp
                                </button>
                            </form>
                        @else
                            <div class="mt-6 rounded-[14px] bg-[#FFF3CF] border border-[#790D17]/25 p-4 space-y-3">
                                <p class="text-sm leading-relaxed text-[#790D17]">
                                    Silakan login atau daftar akun pelanggan terlebih dahulu untuk checkout. Isi keranjang Anda tetap tersimpan.
                                </p>
                                <a href="{{ route('login') }}" class="btn-primary w-full">Login Pelanggan</a>
                                <a href="{{ route('register') }}" class="btn-outline w-full !bg-[#FFFFFF]">Daftar Akun Baru</a>
                            </div>
                        @endauth
                    </aside>
                </div>
            @endif
        </div>
    </section>
@endsection

@section('footer')
    @include('partials.footer')
@endsection
