@extends('layouts.app')

@section('title', 'Riwayat Pesanan - Warung Seblak Cingibay')

@section('content')
    <section class="bg-[#790D17] text-[#FFF3CF] border-b border-[#790D17] py-10 md:py-12 bg-maroon">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            <h1 class="type-display text-3xl sm:text-4xl text-[#FFD900]">
                Riwayat Pesanan Saya
            </h1>
            <p class="mt-2 text-base text-[#FFF3CF]/90">
                Daftar pesanan atas nama {{ auth()->user()->nama }}.
            </p>
        </div>
    </section>

    <section class="py-10 md:py-14">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            @if ($orders->isEmpty())
                <div class="surface-panel p-8 text-center">
                    <h2 class="text-xl font-semibold text-[#790D17]">Belum Ada Pesanan</h2>
                    <p class="mt-2 text-base text-[#790D17]/75">
                        Anda belum pernah melakukan checkout. Pilih menu seblak dan topping dari katalog.
                    </p>
                    <a href="{{ route('katalog') }}" class="btn-primary mt-5">Pesan Sekarang</a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($orders as $order)
                        <article class="surface-panel p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="tabular-nums text-lg font-semibold text-[#790D17]">{{ $order->kode_pesanan }}</span>
                                    <span class="inline-flex items-center px-3 py-0.5 rounded-full border border-[#790D17]/25 bg-[#FFD900] text-[#790D17] text-xs font-semibold uppercase">
                                        {{ $order->status }}
                                    </span>
                                </div>
                                <p class="mt-1 text-sm text-[#790D17]/75 tabular-nums">
                                    {{ $order->created_at?->format('d M Y, H:i') }} · {{ $order->items->sum('qty') }} item
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-4">
                                <p class="tabular-nums text-xl font-semibold text-[#790D17]">{{ $order->formattedTotal() }}</p>
                                <a href="{{ route('riwayat.show', $order->kode_pesanan) }}" class="btn-outline !text-sm">
                                    Detail &amp; Kirim WA
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

@section('footer')
    @include('partials.footer')
@endsection
