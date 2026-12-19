@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - Admin Cingibay')
@section('page_title', 'Pesanan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div class="min-w-0">
            <span class="eyebrow-pill mb-2">Antrean Pesanan</span>
            <h1 class="type-heading text-2xl sm:text-3xl text-[#790D17]">Manajemen Pesanan</h1>
            <p class="mt-1 text-sm text-[#790D17]/80">
                Catat pesanan walk-in, filter berdasarkan tanggal atau status, perbarui catatan, dan kelola progres pengerjaan.
            </p>
        </div>

        <a href="{{ route('admin.reports.index') }}" class="btn-outline !min-h-[42px] !px-4 !text-sm shrink-0">
            Lihat Laporan
        </a>
    </div>

    {{-- Form Pesanan Walk-in (Create) --}}
    @if ($menus->isNotEmpty())
        <section class="rounded-[16px] border-[1.5px] border-[#790D17] bg-[#FFF3CF] overflow-hidden mb-6">
            <div class="bg-[#FFD900] border-b border-[#790D17]/20 px-5 py-3.5 flex items-center justify-between gap-3">
                <h2 class="text-base font-semibold text-[#790D17]">Catat Pesanan Walk-in</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#C91520] text-[#FFFFFF] text-xs font-semibold">
                    Kasir Langsung
                </span>
            </div>

            <form method="POST" action="{{ route('admin.orders.store') }}" class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @csrf
                <div class="sm:col-span-2 lg:col-span-2 min-w-0">
                    <label for="walkin-menu" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Menu Tersedia</label>
                    <select id="walkin-menu" name="menu_id" required class="field-input !bg-[#FFFFFF]">
                        @foreach ($menus as $menu)
                            <option value="{{ $menu->id }}">{{ $menu->nama_menu }} ({{ $menu->formattedHarga() }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-0">
                    <label for="walkin-qty" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Jumlah</label>
                    <input id="walkin-qty" type="number" name="qty" min="1" max="50" value="1" required class="field-input !bg-[#FFFFFF] tabular-nums">
                </div>

                <div class="min-w-0">
                    <label for="walkin-status" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Status Awal</label>
                    <select id="walkin-status" name="status" class="field-input !bg-[#FFFFFF] uppercase">
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}">{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 lg:col-span-2 min-w-0">
                    <label for="walkin-catatan-item" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Catatan Item (Opsional)</label>
                    <input id="walkin-catatan-item" type="text" name="catatan_item" maxlength="255" placeholder="Contoh: Pedas level 3, kuah banyak" class="field-input !bg-[#FFFFFF]">
                </div>

                <div class="min-w-0">
                    <label for="walkin-catatan-umum" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Catatan Umum (Opsional)</label>
                    <input id="walkin-catatan-umum" type="text" name="catatan_umum" maxlength="500" placeholder="Bungkus / makan di tempat" class="field-input !bg-[#FFFFFF]">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="btn-primary w-full">+ Buat Pesanan</button>
                </div>
            </form>
        </section>
    @endif

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.orders.index') }}"
        class="surface-panel p-4 mb-6 grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_220px_auto] gap-3 items-center">
        <input type="date" name="tanggal" value="{{ $selectedTanggal }}" aria-label="Filter tanggal" class="field-input min-w-0 w-full tabular-nums">
        <select name="status" aria-label="Filter status" class="field-input w-full uppercase">
            <option value="">Semua Status</option>
            @foreach ($statuses as $st)
                <option value="{{ $st }}" @selected($selectedStatus === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="btn-ink !min-h-[44px]">Filter</button>
            <a href="{{ route('admin.orders.index') }}" class="btn-outline !min-h-[44px]">Reset</a>
        </div>
    </form>

    @if ($orders->isEmpty())
        <div class="surface-panel p-8 text-center">
            <p class="text-base font-medium text-[#790D17]">Tidak ada pesanan ditemukan.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($orders as $order)
                <article class="surface-panel p-5">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-3.5 border-b border-[#E8D7A7]">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="tabular-nums text-lg font-semibold text-[#790D17]">{{ $order->kode_pesanan }}</span>
                                <span class="inline-flex items-center px-3 py-0.5 rounded-full border text-xs font-semibold uppercase whitespace-nowrap {{ $order->status === 'selesai' ? 'bg-[#FFD900] text-[#790D17] border-[#790D17]/30' : ($order->status === 'diproses' ? 'bg-[#F36B24]/15 text-[#790D17] border-[#F36B24]' : ($order->status === 'dibatalkan' ? 'bg-[#790D17] text-[#FFF3CF] border-[#790D17]' : 'bg-[#FFF3CF] text-[#790D17] border-[#790D17]/25')) }}">
                                    {{ $order->status }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-[#790D17]/75 tabular-nums">
                                {{ $order->user?->nama ?? '-' }} ({{ $order->user?->no_wa ?? '-' }}) · {{ $order->created_at?->format('d M Y H:i') }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="status-{{ $order->id }}" class="sr-only">Status pesanan {{ $order->kode_pesanan }}</label>
                                <select id="status-{{ $order->id }}" name="status" class="field-input !w-auto !min-h-[40px] uppercase text-xs font-semibold">
                                    @foreach ($statuses as $st)
                                        <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-primary !min-h-[40px] !text-xs !px-4">Update</button>
                            </form>

                            <form method="POST" action="{{ route('admin.orders.destroy', $order) }}"
                                onsubmit="return confirm('Hapus pesanan {{ $order->kode_pesanan }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="min-h-[40px] px-3.5 rounded-full border-[1.5px] border-[#C91520]/40 bg-[#FFFFFF] text-[#C91520] hover:bg-[#C91520] hover:text-[#FFFFFF] hover:border-[#C91520] transition-colors text-xs font-semibold uppercase">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <ul class="mt-3 space-y-1.5 text-sm text-[#790D17]">
                        @foreach ($order->items as $item)
                            <li class="flex items-start justify-between gap-4">
                                <div>
                                    <span class="tabular-nums font-semibold">{{ $item->qty }}x</span> {{ $item->nama_menu_snapshot }}
                                    @if ($item->catatan_item)
                                        <span class="text-[#790D17]/75">({{ $item->catatan_item }})</span>
                                    @endif
                                </div>
                                <span class="tabular-nums whitespace-nowrap font-medium text-[#790D17]/85">
                                    Rp {{ number_format($item->subtotal(), 0, ',', '.') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    @if ($order->catatan_umum)
                        <p class="mt-3 text-xs bg-[#FFF3CF] text-[#790D17] p-2.5 rounded-[10px] border border-[#790D17]/20">
                            Catatan: {{ $order->catatan_umum }}
                        </p>
                    @endif

                    <div class="mt-3.5 pt-3 border-t border-[#E8D7A7] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <p class="tabular-nums whitespace-nowrap text-base font-semibold text-[#790D17]">
                            Total: {{ $order->formattedTotal() }}
                        </p>

                        <details class="w-full sm:w-auto">
                            <summary class="inline-flex items-center min-h-[38px] px-3.5 rounded-full border-[1.5px] border-[#790D17]/25 bg-[#FFF3CF] text-xs font-semibold uppercase text-[#790D17] hover:bg-[#FFD900]">
                                Ubah Catatan &amp; Status
                            </summary>
                            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-2.5 p-3.5 rounded-[12px] border border-[#790D17]/20 bg-[#FFF3CF] flex flex-col sm:flex-row gap-2.5 sm:items-center">
                                @csrf
                                @method('PUT')
                                <input type="text" name="catatan_umum" value="{{ $order->catatan_umum }}" maxlength="500" placeholder="Catatan umum pesanan" class="field-input !bg-[#FFFFFF] !min-h-[40px] text-xs flex-1">
                                <select name="status" class="field-input !bg-[#FFFFFF] !min-h-[40px] !w-auto uppercase text-xs font-semibold">
                                    @foreach ($statuses as $st)
                                        <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-ink !min-h-[40px] !text-xs !px-4 shrink-0">Simpan</button>
                            </form>
                        </details>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
@endsection
