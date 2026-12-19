@extends('layouts.admin')

@section('title', 'Ringkasan Warung - Admin Cingibay')
@section('page_title', 'Ringkasan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div class="min-w-0">
            <span class="eyebrow-pill mb-2">Operasional Harian</span>
            <h1 class="type-heading text-2xl sm:text-3xl text-[#790D17]">
                Ringkasan Operasional Hari Ini
            </h1>
            <p class="mt-1 text-sm text-[#790D17]/80">
                Pantau pesanan masuk, pendapatan harian, dan stok bahan yang perlu di-restock.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.menus.index') }}" class="btn-outline !min-h-[42px] !px-4 !text-sm">Kelola Menu</a>
            <a href="{{ route('admin.orders.index') }}" class="btn-primary !min-h-[42px] !px-5 !text-sm">Lihat Pesanan</a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="surface-panel p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#790D17]/75">Pesanan Hari Ini</p>
            <p class="mt-2 tabular-nums text-3xl font-semibold text-[#790D17]">{{ $todayOrdersCount }}</p>
        </div>

        <div class="rounded-[14px] border-[1.5px] border-[#790D17] bg-[#FFD900] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#790D17]/85">Pendapatan Hari Ini</p>
            <p class="mt-2 tabular-nums text-2xl sm:text-3xl font-semibold text-[#790D17]">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
        </div>

        <div class="rounded-[14px] border-[1.5px] border-[#790D17] bg-[#790D17] text-[#FFF3CF] p-5 bg-maroon">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#FFD900]">Menunggu Diproses</p>
            <p class="mt-2 tabular-nums text-3xl font-semibold">{{ $pendingCount }}</p>
        </div>

        <div class="surface-panel p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#F36B24]">Perlu Restock</p>
            <p class="mt-2 tabular-nums text-3xl font-semibold text-[#790D17]">{{ $outOfStockMenus->count() }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section class="lg:col-span-6 surface-panel p-5 sm:p-6 min-w-0">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-[#E8D7A7]">
                <h2 class="text-base font-semibold text-[#790D17]">Stok Habis (Perlu Restock)</h2>
                <a href="{{ route('admin.menus.index') }}" class="text-xs font-semibold underline text-[#C91520] hover:text-[#790D17]">Kelola Menu</a>
            </div>

            @if ($outOfStockMenus->isEmpty())
                <p class="mt-4 text-sm text-[#790D17]/80">Semua menu dan topping saat ini berstatus Tersedia.</p>
            @else
                <ul class="divide-y divide-[#E8D7A7] mt-2">
                    @foreach ($outOfStockMenus as $menu)
                        <li class="py-3 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#790D17] truncate">{{ $menu->nama_menu }}</p>
                                <p class="text-xs font-medium text-[#F36B24]">{{ $menu->kategori }} · Perlu Restock</p>
                            </div>
                            <form method="POST" action="{{ route('admin.menus.toggle-availability', $menu) }}" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-outline !min-h-[40px] !text-xs !px-3.5">Aktifkan (Restock)</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="lg:col-span-6 surface-panel p-5 sm:p-6 min-w-0">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-[#E8D7A7]">
                <h2 class="text-base font-semibold text-[#790D17]">Menu &amp; Topping Terlaris</h2>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold underline text-[#C91520] hover:text-[#790D17]">Lihat Laporan</a>
            </div>

            @if ($topMenus->isEmpty())
                <p class="mt-4 text-sm text-[#790D17]/80">Belum ada data transaksi tercatat.</p>
            @else
                <ul class="divide-y divide-[#E8D7A7] mt-2">
                    @foreach ($topMenus as $row)
                        <li class="py-3 flex items-center justify-between gap-4">
                            <span class="text-sm font-medium text-[#790D17] truncate">{{ $row->nama_menu_snapshot }}</span>
                            <span class="tabular-nums text-xs font-semibold px-3 py-1 rounded-full border border-[#790D17]/25 bg-[#FFF3CF] text-[#790D17] shrink-0">
                                {{ $row->total_qty }} terjual
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <section class="mt-6 surface-panel overflow-hidden">
        <div class="flex items-center justify-between gap-4 px-5 sm:px-6 py-4 border-b border-[#E8D7A7]">
            <h2 class="text-base font-semibold text-[#790D17]">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold underline text-[#C91520] hover:text-[#790D17]">Semua Pesanan</a>
        </div>

        @if ($recentOrders->isEmpty())
            <p class="p-6 text-sm text-[#790D17]/80">Belum ada pesanan masuk.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#790D17]/15 bg-[#FFF3CF]/60 text-xs font-semibold uppercase tracking-wider text-[#790D17]/75">
                            <th class="py-3 px-5">Kode</th>
                            <th class="py-3 px-4">Pelanggan</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-5">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8D7A7] text-sm">
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td class="py-3 px-5 tabular-nums font-semibold">{{ $order->kode_pesanan }}</td>
                                <td class="py-3 px-4">{{ $order->user?->nama ?? '-' }}</td>
                                <td class="py-3 px-4 tabular-nums font-medium">{{ $order->formattedTotal() }}</td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase border {{ $order->status === 'selesai' ? 'bg-[#FFD900] text-[#790D17] border-[#790D17]/30' : ($order->status === 'diproses' ? 'bg-[#F36B24]/15 text-[#790D17] border-[#F36B24]' : 'bg-[#FFF3CF] text-[#790D17] border-[#790D17]/25') }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="py-3 px-5 tabular-nums text-[#790D17]/80">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
