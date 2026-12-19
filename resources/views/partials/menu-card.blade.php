@props(['menu', 'showNoteInput' => false])

<article class="group menu-card surface-panel flex flex-col justify-between overflow-hidden h-full">
    <div>
        <div class="relative aspect-[16/10] w-full overflow-hidden rounded-t-[inherit] bg-[#FFF3CF]">
            <img
                src="{{ $menu->gambar_url ?: '/images/menu-seblak.svg' }}"
                alt="{{ $menu->nama_menu }}"
                width="400"
                height="250"
                loading="lazy"
                class="menu-card-img w-full h-full object-cover object-center block transition-transform duration-300 ease-out group-hover:scale-[1.03]"
            >
        </div>
        <div class="flex flex-wrap items-center gap-1.5 px-4 py-2.5 border-y border-[#790D17]/15 bg-[#FFF3CF]/70">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border border-[#790D17]/25 bg-[#FFFFFF] text-[#790D17] text-xs font-medium">
                {{ $menu->kategori }}
            </span>
            @if ($menu->is_best_seller)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border border-[#790D17]/30 bg-[#FFD900] text-[#790D17] text-xs font-semibold">
                    Best Seller
                </span>
            @endif
            <span class="ml-auto inline-flex items-center px-2.5 py-0.5 rounded-full border text-xs font-medium {{ $menu->is_available ? 'border-[#F36B24] bg-[#F36B24]/15 text-[#790D17]' : 'border-[#790D17] bg-[#790D17] text-[#FFF3CF]' }}">
                {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
            </span>
        </div>

        <div class="p-5">
            <h3 class="text-lg font-semibold leading-snug text-[#790D17]">
                {{ $menu->nama_menu }}
            </h3>
            @if ($menu->deskripsi)
                <p class="mt-1.5 text-sm text-[#790D17]/75 leading-relaxed">
                    {{ $menu->deskripsi }}
                </p>
            @endif
        </div>
    </div>

    <div class="p-5 pt-0 mt-auto">
        <div class="flex items-center justify-between gap-3 pt-3.5 border-t border-[#E8D7A7]">
            <p class="tabular-nums text-xl font-semibold text-[#790D17]">
                {{ $menu->formattedHarga() }}
            </p>
            @if (!$showNoteInput)
                <form method="POST" action="{{ route('keranjang.add') }}" data-add-to-cart-form>
                    @csrf
                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                    <input type="hidden" name="qty" value="1">
                    <button
                        type="submit"
                        class="btn-primary !min-h-[44px] !px-4 !text-sm"
                        {{ $menu->is_available ? '' : 'disabled' }}
                    >
                        {{ $menu->is_available ? '+ Tambah' : 'Habis' }}
                    </button>
                </form>
            @endif
        </div>

        @if ($showNoteInput)
            <form method="POST" action="{{ route('keranjang.add') }}" data-add-to-cart-form class="mt-3.5 flex flex-col gap-2.5">
                @csrf
                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                <input type="hidden" name="qty" value="1">
                <label for="catatan-{{ $menu->id }}" class="sr-only">Catatan untuk {{ $menu->nama_menu }}</label>
                <input
                    id="catatan-{{ $menu->id }}"
                    type="text"
                    name="catatan_item"
                    maxlength="255"
                    placeholder="Catatan: misal Pedas level 3"
                    class="field-input text-sm"
                    {{ $menu->is_available ? '' : 'disabled' }}
                >
                <button
                    type="submit"
                    class="btn-primary w-full !min-h-[44px] !text-sm"
                    {{ $menu->is_available ? '' : 'disabled' }}
                >
                    {{ $menu->is_available ? '+ Tambah ke Keranjang' : 'Stok Habis' }}
                </button>
            </form>
        @endif
    </div>
</article>
