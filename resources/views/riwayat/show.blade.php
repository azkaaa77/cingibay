@extends('layouts.app')

@section('title', "Detail Pesanan {$order->kode_pesanan} - Warung Seblak Cingibay")

@section('content')
    <section class="bg-[#790D17] text-[#FFF3CF] border-b border-[#790D17] py-10 md:py-12 bg-maroon">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="type-display text-3xl sm:text-4xl text-[#FFD900] tabular-nums">
                    Pesanan {{ $order->kode_pesanan }}
                </h1>
                <p class="mt-2 text-base text-[#FFF3CF]/90">
                    Status saat ini: <strong class="uppercase text-[#FFD900]">{{ $order->status }}</strong>
                </p>
            </div>
            <a href="{{ route('riwayat.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-full border-[1.5px] border-[#FFF3CF]/40 text-[#FFF3CF] hover:bg-[#FFD900] hover:text-[#790D17] hover:border-[#FFD900] transition-colors text-sm font-medium shrink-0">
                Semua Riwayat
            </a>
        </div>
    </section>

    <section class="py-10 md:py-14">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 surface-panel p-6">
                <h2 class="text-xl font-semibold text-[#790D17] pb-3 border-b border-[#E8D7A7]">Rincian Item</h2>
                <ul class="divide-y divide-[#E8D7A7]">
                    @foreach ($order->items as $item)
                        <li class="py-4 flex items-start justify-between gap-4">
                            <div>
                                <p class="text-base font-semibold text-[#790D17]">
                                    {{ $item->nama_menu_snapshot }}
                                    <span class="tabular-nums font-medium text-[#790D17]/80">({{ $item->qty }}x)</span>
                                </p>
                                @if ($item->catatan_item)
                                    <p class="mt-1 text-sm text-[#790D17]/75">Catatan: {{ $item->catatan_item }}</p>
                                @endif
                            </div>
                            <p class="tabular-nums text-base font-semibold text-[#790D17] shrink-0">
                                Rp {{ number_format($item->subtotal(), 0, ',', '.') }}
                            </p>
                        </li>
                    @endforeach
                </ul>

                @if ($order->catatan_umum)
                    <div class="mt-4 pt-4 border-t border-[#E8D7A7]">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#790D17]/75">Catatan Umum</p>
                        <p class="mt-1 text-base text-[#790D17]">{{ $order->catatan_umum }}</p>
                    </div>
                @endif

                <div class="mt-6 pt-4 border-t border-[#790D17]/25 flex items-center justify-between">
                    <span class="text-sm font-semibold uppercase tracking-wider text-[#790D17]/85">Total Tagihan</span>
                    <span class="tabular-nums text-2xl font-semibold text-[#790D17]">{{ $order->formattedTotal() }}</span>
                </div>
            </div>

            <div class="lg:col-span-5 rounded-[16px] border-[1.5px] border-[#790D17] bg-[#FFD900] p-6 space-y-4">
                <h2 class="type-heading text-2xl text-[#790D17]">Kirim ke WhatsApp</h2>
                <p class="text-sm text-[#790D17]/90 leading-relaxed">
                    Format pesan di bawah sudah terisi otomatis. Tekan tombol di bawah untuk membuka WhatsApp Warung Seblak Cingibay.
                </p>
                <pre class="bg-[#FFFFFF] rounded-[12px] border border-[#790D17]/25 p-4 text-xs sm:text-sm text-[#790D17] whitespace-pre-wrap font-sans leading-relaxed overflow-x-auto tabular-nums">{{ $waMessage }}</pre>
                <a
                    id="wa-autofill-link"
                    href="{{ $waUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-primary w-full"
                >
                    Buka WhatsApp Sekarang
                </a>
            </div>
        </div>
    </section>

    @if ($autoOpenWa)
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const waLink = document.getElementById('wa-autofill-link');
                if (waLink) {
                    window.open(waLink.href, '_blank', 'noopener,noreferrer');
                }
            });
        </script>
    @endif
@endsection

@section('footer')
    @include('partials.footer')
@endsection
