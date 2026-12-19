@extends('layouts.admin')

@section('title', 'Manajemen Menu & Stok - Admin Cingibay')
@section('page_title', 'Menu & Stok')

@section('content')
    @php
        $totalMenus = $menus->count();
        $availableCount = $menus->where('is_available', true)->count();
        $restockCount = $menus->where('is_available', false)->count();
        $bestSellerCount = $menus->where('is_best_seller', true)->count();
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div class="min-w-0">
            <span class="eyebrow-pill mb-2">Katalog &amp; Stok</span>
            <h1 class="type-heading text-2xl sm:text-3xl text-[#790D17]">Manajemen Menu &amp; Topping</h1>
            <p class="mt-1 text-sm text-[#790D17]/80">
                Tambah menu baru, atur harga, unggah foto, tandai Best Seller, dan ubah status stok harian.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('katalog') }}" class="btn-outline !min-h-[42px] !px-4 !text-sm">Lihat Katalog</a>
            <a href="#form-tambah-menu" class="btn-primary !min-h-[42px] !px-5 !text-sm">+ Tambah Menu</a>
        </div>
    </div>

    {{-- Bento Summary Metrics --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="surface-panel p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#790D17]/75">Total Menu</p>
            <p class="mt-2 tabular-nums text-3xl font-semibold text-[#790D17]">{{ $totalMenus }}</p>
        </div>
        <div class="surface-panel p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#F36B24]">Tersedia</p>
            <p class="mt-2 tabular-nums text-3xl font-semibold text-[#790D17]">{{ $availableCount }}</p>
        </div>
        <div class="rounded-[14px] border-[1.5px] border-[#790D17] bg-[#790D17] text-[#FFF3CF] p-5 bg-maroon">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#FFD900]">Restock / Hold</p>
            <p class="mt-2 tabular-nums text-3xl font-semibold">{{ $restockCount }}</p>
        </div>
        <div class="rounded-[14px] border-[1.5px] border-[#790D17] bg-[#FFD900] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#790D17]/85">Best Seller</p>
            <p class="mt-2 tabular-nums text-3xl font-semibold text-[#790D17]">{{ $bestSellerCount }}</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.menus.index') }}"
        class="surface-panel p-4 mb-6 grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_220px_auto] gap-3 items-center">
        <div class="relative min-w-0 w-full">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                aria-hidden="true" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#790D17]/60">
                <circle cx="11" cy="11" r="7"/>
                <path d="M21 21l-4.35-4.35" stroke-linecap="round"/>
            </svg>
            <label for="menu-filter-q" class="sr-only">Cari nama menu</label>
            <input
                id="menu-filter-q"
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama menu atau topping..."
                class="field-input min-w-0 w-full !pl-10 {{ $search !== '' ? '!pr-10' : '' }}"
            >
            @if ($search !== '')
                <a
                    href="{{ route('admin.menus.index', array_filter(['kategori' => $selectedKategori])) }}"
                    aria-label="Hapus kata kunci pencarian"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-7 h-7 rounded-full text-[#790D17] hover:bg-[#FFD900] transition-colors text-xs font-semibold"
                >
                    x
                </a>
            @endif
        </div>

        <select name="kategori" aria-label="Filter kategori" class="field-input w-full">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected($selectedKategori === $cat)>{{ $cat }}</option>
            @endforeach
        </select>

        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="btn-ink !min-h-[44px]">Filter</button>
            @if ($search !== '' || $selectedKategori !== '')
                <a href="{{ route('admin.menus.index') }}" class="btn-outline !min-h-[44px]">Reset</a>
            @endif
        </div>
    </form>

    {{-- Form Tambah Menu --}}
    <section id="form-tambah-menu" class="rounded-[16px] border-[1.5px] border-[#790D17] bg-[#FFF3CF] overflow-hidden mb-6">
        <div class="bg-[#FFD900] border-b border-[#790D17]/20 px-5 py-3.5 flex items-center justify-between gap-3">
            <h2 class="text-base font-semibold text-[#790D17]">Tambah Menu atau Topping Baru</h2>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#C91520] text-[#FFFFFF] text-xs font-semibold">
                Form Katalog
            </span>
        </div>

        <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data"
            class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @csrf
            <div class="min-w-0">
                <label for="new-nama" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Nama Menu / Topping</label>
                <input id="new-nama" type="text" name="nama_menu" required placeholder="Contoh: Seblak Bakso Urat"
                    class="field-input !bg-[#FFFFFF]">
            </div>
            <div class="min-w-0">
                <label for="new-kategori" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Kategori</label>
                <select id="new-kategori" name="kategori" required
                    class="field-input !bg-[#FFFFFF]">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-0">
                <label for="new-harga" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Harga (Rp)</label>
                <input id="new-harga" type="number" name="harga" min="500" step="500" required
                    placeholder="12000"
                    class="field-input !bg-[#FFFFFF] tabular-nums">
            </div>
            <div class="min-w-0">
                <label for="new-gambar" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Foto (Opsional)</label>
                <input id="new-gambar" type="file" name="gambar" accept="image/*"
                    class="field-input !bg-[#FFFFFF] text-xs py-2">
            </div>
            <div class="sm:col-span-2 lg:col-span-2 min-w-0">
                <label for="new-deskripsi" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Deskripsi Singkat</label>
                <input id="new-deskripsi" type="text" name="deskripsi" placeholder="Isian atau keterangan singkat"
                    class="field-input !bg-[#FFFFFF]">
            </div>
            <div class="flex items-center gap-5 pt-4">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-[#790D17]">
                    <input type="checkbox" name="is_best_seller" value="1" class="w-4 h-4 rounded border-[#790D17] accent-[#C91520]">
                    <span>Best Seller</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-[#790D17]">
                    <input type="checkbox" name="is_available" value="1" checked
                        class="w-4 h-4 rounded border-[#790D17] accent-[#C91520]">
                    <span>Tersedia</span>
                </label>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-primary w-full">Simpan Menu</button>
            </div>
        </form>
    </section>

    {{-- Daftar Menu: Empty State / Mobile Cards / Desktop Fixed Table --}}
    @if ($menus->isEmpty())
        <div class="surface-panel p-8 text-center">
            <p class="text-base font-medium text-[#790D17]">Belum ada menu atau tidak ada yang cocok dengan filter.</p>
        </div>
    @else
        {{-- Mobile Stack Cards (< md) --}}
        <div class="md:hidden space-y-3">
            @foreach ($menus as $menu)
                <article class="surface-panel p-4 flex flex-col gap-3">
                    <div class="flex items-start gap-3">
                        <img
                            src="{{ $menu->gambar_url ?: '/images/menu-seblak.svg' }}"
                            alt="{{ $menu->nama_menu }}"
                            width="64"
                            height="64"
                            class="w-16 h-16 rounded-[10px] object-cover border border-[#790D17]/20 bg-[#FFF3CF] shrink-0"
                        >
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-base font-semibold text-[#790D17] leading-snug">{{ $menu->nama_menu }}</h3>
                                <span class="tabular-nums whitespace-nowrap text-sm font-semibold text-[#790D17] shrink-0">
                                    {{ $menu->formattedHarga() }}
                                </span>
                            </div>
                            <p class="text-xs text-[#790D17]/75 mt-0.5">{{ $menu->kategori }}</p>
                            @if ($menu->deskripsi)
                                <p class="text-xs text-[#790D17]/80 mt-1 line-clamp-2">{{ $menu->deskripsi }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-[#E8D7A7]">
                        <form method="POST" action="{{ route('admin.menus.toggle-availability', $menu) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="min-h-[38px] px-3 rounded-full border-[1.5px] whitespace-nowrap text-xs font-semibold uppercase {{ $menu->is_available ? 'border-[#F36B24] bg-[#F36B24]/15 text-[#790D17]' : 'border-[#790D17] bg-[#790D17] text-[#FFF3CF]' }}">
                                {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.menus.toggle-best-seller', $menu) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="min-h-[38px] px-3 rounded-full border-[1.5px] whitespace-nowrap text-xs font-semibold uppercase {{ $menu->is_best_seller ? 'border-[#790D17] bg-[#FFD900] text-[#790D17]' : 'border-[#790D17]/25 bg-[#FFF3CF] text-[#790D17]' }}">
                                {{ $menu->is_best_seller ? 'Best Seller' : 'Reguler' }}
                            </button>
                        </form>

                        <div class="ml-auto flex items-center gap-2">
                            <button
                                type="button"
                                data-edit-menu-btn
                                data-update-url="{{ route('admin.menus.update', $menu) }}"
                                data-nama="{{ $menu->nama_menu }}"
                                data-kategori="{{ $menu->kategori }}"
                                data-harga="{{ $menu->harga }}"
                                data-deskripsi="{{ $menu->deskripsi ?? '' }}"
                                data-gambar-url="{{ $menu->gambar_url ?: '/images/menu-seblak.svg' }}"
                                data-best-seller="{{ $menu->is_best_seller ? '1' : '0' }}"
                                data-available="{{ $menu->is_available ? '1' : '0' }}"
                                class="min-h-[38px] px-3.5 rounded-full border-[1.5px] border-[#790D17]/30 bg-[#FFF3CF] text-[#790D17] hover:bg-[#FFD900] text-xs font-semibold uppercase"
                            >
                                Edit
                            </button>

                            <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}"
                                onsubmit="return confirm('Hapus menu {{ $menu->nama_menu }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="min-h-[38px] px-3.5 rounded-full border-[1.5px] border-[#C91520]/40 bg-[#FFFFFF] text-[#C91520] hover:bg-[#C91520] hover:text-[#FFFFFF] text-xs font-semibold uppercase">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Desktop Table (md:) --}}
        <div class="hidden md:block surface-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-fixed text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#790D17]/20 bg-[#790D17] text-[#FFD900] text-xs font-semibold uppercase tracking-wider">
                            <th class="p-3.5 w-[32%]">Menu</th>
                            <th class="p-3.5 w-[12%]">Kategori</th>
                            <th class="p-3.5 w-[14%]">Harga</th>
                            <th class="p-3.5 w-[14%]">Stok Harian</th>
                            <th class="p-3.5 w-[12%]">Best Seller</th>
                            <th class="p-3.5 w-[16%]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8D7A7] text-sm">
                        @foreach ($menus as $menu)
                            <tr class="hover:bg-[#FFF3CF]/40 transition-colors">
                                <td class="p-3.5">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img
                                            src="{{ $menu->gambar_url ?: '/images/menu-seblak.svg' }}"
                                            alt="{{ $menu->nama_menu }}"
                                            width="44"
                                            height="44"
                                            class="w-11 h-11 rounded-[8px] object-cover border border-[#790D17]/20 bg-[#FFF3CF] shrink-0"
                                        >
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-[#790D17] truncate">{{ $menu->nama_menu }}</p>
                                            @if ($menu->deskripsi)
                                                <p class="text-xs text-[#790D17]/75 truncate mt-0.5">{{ $menu->deskripsi }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="p-3.5 text-[#790D17]/85 whitespace-nowrap">{{ $menu->kategori }}</td>
                                <td class="p-3.5 tabular-nums whitespace-nowrap font-semibold text-[#790D17]">
                                    {{ $menu->formattedHarga() }}
                                </td>
                                <td class="p-3.5 whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.menus.toggle-availability', $menu) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="min-h-[38px] px-3 py-1 rounded-full border-[1.5px] whitespace-nowrap text-xs font-semibold uppercase transition-colors {{ $menu->is_available ? 'border-[#F36B24] bg-[#F36B24]/15 text-[#790D17] hover:bg-[#FFD900]' : 'border-[#790D17] bg-[#790D17] text-[#FFF3CF] hover:bg-[#C91520] hover:border-[#C91520]' }}">
                                            {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="p-3.5 whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.menus.toggle-best-seller', $menu) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="min-h-[38px] px-3 py-1 rounded-full border-[1.5px] whitespace-nowrap text-xs font-semibold uppercase transition-colors {{ $menu->is_best_seller ? 'border-[#790D17] bg-[#FFD900] text-[#790D17]' : 'border-[#790D17]/25 bg-[#FFF3CF] text-[#790D17] hover:bg-[#FFD900]' }}">
                                            {{ $menu->is_best_seller ? 'Ya' : 'Tidak' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="p-3.5 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <button
                                            type="button"
                                            data-edit-menu-btn
                                            data-update-url="{{ route('admin.menus.update', $menu) }}"
                                            data-nama="{{ $menu->nama_menu }}"
                                            data-kategori="{{ $menu->kategori }}"
                                            data-harga="{{ $menu->harga }}"
                                            data-deskripsi="{{ $menu->deskripsi ?? '' }}"
                                            data-gambar-url="{{ $menu->gambar_url ?: '/images/menu-seblak.svg' }}"
                                            data-best-seller="{{ $menu->is_best_seller ? '1' : '0' }}"
                                            data-available="{{ $menu->is_available ? '1' : '0' }}"
                                            class="min-h-[38px] px-3.5 rounded-full border-[1.5px] border-[#790D17]/30 bg-[#FFF3CF] text-[#790D17] hover:bg-[#FFD900] transition-colors text-xs font-semibold uppercase"
                                        >
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}"
                                            onsubmit="return confirm('Hapus menu {{ $menu->nama_menu }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="min-h-[38px] px-3.5 rounded-full border-[1.5px] border-[#C91520]/40 bg-[#FFFFFF] text-[#C91520] hover:bg-[#C91520] hover:text-[#FFFFFF] hover:border-[#C91520] transition-colors text-xs font-semibold uppercase">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Slide-over Drawer Edit Menu --}}
    <div id="edit-menu-drawer" hidden class="fixed inset-0 z-[130] flex justify-end" role="dialog" aria-modal="true" aria-labelledby="edit-drawer-title">
        <div id="edit-drawer-backdrop" class="drawer-backdrop fixed inset-0 bg-[#1A0709]/60"></div>

        <div class="drawer-panel relative z-10 w-full max-w-md bg-[#FFF3CF] text-[#790D17] h-full overflow-y-auto border-l-[1.5px] border-[#790D17] flex flex-col">
            <div class="sticky top-0 z-10 bg-[#790D17] text-[#FFF3CF] px-5 py-4 flex items-center justify-between border-b border-[#C91520]">
                <div>
                    <h2 id="edit-drawer-title" class="type-heading text-lg text-[#FFD900]">Edit Menu</h2>
                    <p id="edit-drawer-subtitle" class="text-xs text-[#FFF3CF]/75 mt-0.5 truncate"></p>
                </div>
                <button
                    id="edit-drawer-close"
                    type="button"
                    aria-label="Tutup panel edit"
                    class="inline-flex items-center justify-center min-w-[40px] min-h-[40px] rounded-full text-[#FFF3CF] hover:bg-[#FFF3CF]/15 transition-colors text-sm font-semibold"
                >
                    Tutup
                </button>
            </div>

            <form id="edit-menu-form" method="POST" action="" enctype="multipart/form-data" class="p-5 space-y-4 flex-1">
                @csrf
                @method('PUT')

                <div>
                    <p class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Foto Menu Saat Ini</p>
                    <div class="aspect-[4/3] rounded-[12px] overflow-hidden border-[1.5px] border-[#790D17]/25 bg-[#FFFFFF]">
                        <img id="edit-gambar-preview" src="/images/menu-seblak.svg" alt="Preview foto menu" class="w-full h-full object-cover block">
                    </div>
                    <label class="mt-2.5 inline-flex items-center gap-2 text-xs font-medium text-[#790D17]">
                        <input id="edit-remove-gambar" type="checkbox" name="remove_gambar" value="1" class="w-4 h-4 rounded border-[#790D17] accent-[#C91520]">
                        <span>Hapus foto saat ini (kembali ke gambar default kategori)</span>
                    </label>
                </div>

                <div>
                    <label for="edit-gambar-input" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Ganti Foto (Opsional)</label>
                    <input id="edit-gambar-input" type="file" name="gambar" accept="image/*" class="field-input !bg-[#FFFFFF] text-xs py-2">
                </div>

                <div>
                    <label for="edit-nama" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Nama Menu / Topping</label>
                    <input id="edit-nama" type="text" name="nama_menu" required class="field-input !bg-[#FFFFFF]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-kategori" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Kategori</label>
                        <select id="edit-kategori" name="kategori" required class="field-input !bg-[#FFFFFF]">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="edit-harga" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Harga (Rp)</label>
                        <input id="edit-harga" type="number" name="harga" min="500" step="500" required class="field-input !bg-[#FFFFFF] tabular-nums">
                    </div>
                </div>

                <div>
                    <label for="edit-deskripsi" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Deskripsi Singkat</label>
                    <textarea id="edit-deskripsi" name="deskripsi" rows="3" maxlength="500" class="field-input !bg-[#FFFFFF]"></textarea>
                </div>

                <div class="flex flex-wrap items-center gap-5 pt-1">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-[#790D17]">
                        <input id="edit-best-seller" type="checkbox" name="is_best_seller" value="1" class="w-4 h-4 rounded border-[#790D17] accent-[#C91520]">
                        <span>Best Seller</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-[#790D17]">
                        <input id="edit-available" type="checkbox" name="is_available" value="1" class="w-4 h-4 rounded border-[#790D17] accent-[#C91520]">
                        <span>Tersedia</span>
                    </label>
                </div>

                <div class="pt-4 border-t border-[#E8D7A7] flex items-center gap-3">
                    <button type="button" id="edit-drawer-cancel" class="btn-outline flex-1">Batal</button>
                    <button type="submit" class="btn-primary flex-1">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
