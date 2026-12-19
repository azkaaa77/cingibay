@extends('layouts.app')

@section('title', 'Katalog Lengkap & Custom Topping - Warung Seblak Cingibay')

@section('content')
    <section class="bg-[#790D17] text-[#FFF3CF] border-b border-[#790D17] py-12 md:py-16 bg-maroon">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#FFD900]/15 text-[#FFD900] text-xs font-semibold mb-3">
                Daftar Menu &amp; Topping
            </span>
            <h1 class="type-display text-3xl sm:text-5xl text-[#FFD900]">
                Katalog Lengkap &amp; Custom Topping
            </h1>
            <p class="mt-3 text-base sm:text-lg text-[#FFF3CF]/90 max-w-2xl leading-relaxed">
                Cari menu seblak, racik topping satuan, atau pilih cilor, Indomie, dan aneka es. Tulis level pedas di kolom catatan item.
            </p>
        </div>
    </section>

    <section class="py-10 md:py-14">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            {{-- Real-time Search & Category Tabs --}}
            <div class="surface-panel p-4 sm:p-6 mb-8 space-y-5">
                <form method="GET" action="{{ route('katalog') }}" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1">
                        <label for="catalog-search" class="sr-only">Cari nama menu atau topping</label>
                        <input
                            id="catalog-search"
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari seblak, dumpling, ceker, cilor, es teh..."
                            class="field-input"
                        >
                    </div>
                    <input type="hidden" name="tab" id="catalog-tab-input" value="{{ $tab }}">
                    <button type="submit" class="btn-ink shrink-0">Cari Menu</button>
                </form>

                <div role="tablist" aria-label="Filter kategori menu" class="flex flex-wrap gap-2">
                    @php
                        $tabs = [
                            'semua' => 'Semua',
                            'seblak' => 'Seblak Best Seller',
                            'topping' => 'Topping Seblak (Custom)',
                            'lainnya' => 'Menu Lain & Minuman',
                        ];
                    @endphp
                    @foreach ($tabs as $key => $label)
                        <a
                            href="{{ route('katalog', ['tab' => $key, 'q' => $search]) }}"
                            role="tab"
                            aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
                            data-tab-filter="{{ $key }}"
                            class="inline-flex items-center min-h-[44px] px-4 py-2 rounded-full border-[1.5px] text-sm font-medium transition-colors {{ $tab === $key ? 'bg-[#C91520] text-[#FFFFFF] border-[#C91520]' : 'bg-[#FFF3CF] text-[#790D17] border-[#790D17]/25 hover:bg-[#FFD900] hover:border-[#790D17]' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Empty state (when search/filter yields 0) --}}
            <div id="catalog-empty-state" class="{{ $menus->isEmpty() ? '' : 'hidden' }} surface-panel p-8 text-center">
                <h2 class="text-xl font-semibold text-[#790D17]">Menu Tidak Ditemukan</h2>
                <p class="mt-2 text-base text-[#790D17]/75">
                    Tidak ada menu atau topping yang cocok dengan pencarian Anda.
                </p>
                <a href="{{ route('katalog') }}" class="btn-primary mt-5">Tampilkan Semua Menu</a>
            </div>

            {{-- Menu Grid --}}
            <div id="catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($menus as $menu)
                    @php
                        $group = match ($menu->kategori) {
                            'Seblak' => 'seblak',
                            'Topping' => 'topping',
                            default => 'lainnya',
                        };
                    @endphp
                    <div
                        class="catalog-item-wrapper h-full"
                        data-name="{{ mb_strtolower($menu->nama_menu . ' ' . ($menu->deskripsi ?? '')) }}"
                        data-group="{{ $group }}"
                    >
                        @include('partials.menu-card', ['menu' => $menu, 'showNoteInput' => true])
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('catalog-search');
            const items = Array.from(document.querySelectorAll('.catalog-item-wrapper'));
            const emptyState = document.getElementById('catalog-empty-state');
            const activeTab = @json($tab);

            if (!searchInput || items.length === 0) return;

            const filterItems = () => {
                const query = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                items.forEach((item) => {
                    const text = item.dataset.name || '';
                    const group = item.dataset.group || '';
                    const matchesTab = activeTab === 'semua' || group === activeTab;
                    const matchesQuery = query === '' || text.includes(query);

                    const show = matchesTab && matchesQuery;
                    item.hidden = !show;
                    if (show) visibleCount++;
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
            };

            searchInput.addEventListener('input', filterItems);
        });
    </script>
@endsection

@section('footer')
    @include('partials.footer')
@endsection
