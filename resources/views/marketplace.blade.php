@extends('layouts.main')

@section('title', 'Marketplace')

@section('content')
<x-page-header title="Cycle Market" description="Beli bahan baku dari bank sampah atau produk kerajinan daur ulang buatan pengrajin lokal.">
    <p class="text-sm text-gray-600">
        <span class="font-semibold text-ink">{{ $products->count() }}</span> produk dari
        <span class="font-semibold text-ink">{{ $products->pluck('user_id')->unique()->count() }}</span> penjual
    </p>
</x-page-header>

<div class="container-page py-8">

    {{-- Filter --}}
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="inline-flex w-full overflow-x-auto rounded-lg border border-gray-200 bg-gray-50 p-1 lg:w-auto" role="tablist">
            <button type="button" class="tab-btn rounded-md px-4 py-2 text-sm font-medium whitespace-nowrap bg-white text-ink shadow-sm" onclick="setTab('all', this)">Semua</button>
            <button type="button" class="tab-btn rounded-md px-4 py-2 text-sm font-medium whitespace-nowrap text-gray-600 hover:text-ink" onclick="setTab('bahan_baku', this)">Bahan baku</button>
            <button type="button" class="tab-btn rounded-md px-4 py-2 text-sm font-medium whitespace-nowrap text-gray-600 hover:text-ink" onclick="setTab('produk_jadi', this)">Kerajinan</button>
        </div>

        <div class="flex flex-1 flex-col gap-3 sm:flex-row lg:max-w-xl">
            <div class="relative flex-1">
                <x-ico name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                <input type="text" id="searchInput" class="field !pl-9" placeholder="Cari nama barang atau penjual" oninput="filterProducts()" aria-label="Cari produk">
            </div>
            <select id="sortSelect" class="field sm:w-48" onchange="filterProducts()" aria-label="Urutkan">
                <option value="default">Urutan awal</option>
                <option value="price-asc">Harga termurah</option>
                <option value="price-desc">Harga termahal</option>
                <option value="stock-desc">Stok terbanyak</option>
            </select>
        </div>
    </div>

    <p class="mt-5 text-sm text-gray-500">Menampilkan <span id="countDisplay" class="font-semibold text-ink">{{ $products->count() }}</span> produk</p>

    {{-- Grid --}}
    <div id="productGrid" class="mt-4 grid gap-x-5 gap-y-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($products as $product)
            @php
                $type = $product->type ?? 'produk_jadi';
                $isBahan = $type == 'bahan_baku';
                $stokLabel = $isBahan ? $product->stock . ' Kg' : (int) $product->stock . ' Pcs';
                $habis = $product->stock <= 0;
            @endphp

            <{{ $habis ? 'div' : 'a' }}
                @unless($habis) href="/produk/{{ $product->id }}" @endunless
                data-reveal
                class="product-card group flex flex-col {{ $habis ? 'opacity-60' : '' }}"
                data-index="{{ $loop->index }}"
                data-title="{{ strtolower($product->title) }}"
                data-seller="{{ strtolower($product->user->name) }}"
                data-price="{{ $product->price }}"
                data-stock="{{ $product->stock }}"
                data-type="{{ $type }}">

                <div class="relative aspect-[4/3] overflow-hidden rounded-xl border border-gray-200 bg-gray-100">
                    @if($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}" loading="lazy"
                             class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                    @else
                        <div class="flex h-full w-full items-center justify-center text-gray-300"><x-ico name="package" class="h-10 w-10" /></div>
                    @endif

                    <span class="absolute left-3 top-3 rounded-md bg-white/95 px-2 py-1 text-xs font-medium {{ $isBahan ? 'text-amber-700' : 'text-green-800' }}">
                        {{ $isBahan ? 'Bahan baku' : 'Produk jadi' }}
                    </span>

                    @if($habis)
                        <span class="absolute bottom-3 left-3 rounded-md bg-gray-900/80 px-2 py-1 text-xs font-medium text-white">Stok habis</span>
                    @elseif($product->stock <= 3)
                        <span class="absolute bottom-3 left-3 rounded-md bg-amber-500 px-2 py-1 text-xs font-medium text-white">Sisa {{ $stokLabel }}</span>
                    @endif
                </div>

                <div class="mt-3">
                    <p class="truncate text-xs text-gray-500">{{ $isBahan ? 'Bank Sampah' : 'Pengrajin' }} &middot; {{ $product->user->name }}</p>
                    <h3 class="mt-1 line-clamp-2 text-[15px] font-semibold leading-snug group-hover:text-green-700">{{ $product->title }}</h3>
                    <p class="mt-2 font-bold text-green-700">
                        Rp {{ number_format($product->price, 0, ',', '.') }}@if($isBahan)<span class="text-sm font-medium text-gray-500"> / Kg</span>@endif
                    </p>
                    <p class="mt-0.5 text-xs text-gray-500">Stok {{ $stokLabel }}</p>
                </div>
            </{{ $habis ? 'div' : 'a' }}>
        @empty
            <div class="card col-span-full border-dashed px-6 py-16 text-center">
                <x-ico name="bag" class="mx-auto h-10 w-10 text-gray-300" />
                <h3 class="mt-4 font-semibold">Belum ada produk</h3>
                <p class="mt-1 text-sm text-gray-500">Belum ada barang daur ulang atau bahan baku yang dijual.</p>
            </div>
        @endforelse
    </div>

    <div id="noResult" class="card mt-4 hidden border-dashed px-6 py-16 text-center">
        <x-ico name="search" class="mx-auto h-10 w-10 text-gray-300" />
        <h3 class="mt-4 font-semibold">Produk tidak ditemukan</h3>
        <p class="mt-1 text-sm text-gray-500">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
    </div>
</div>

<script>
    let currentTab = 'all';

    function setTab(tab, btn) {
        currentTab = tab;
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('bg-white', 'text-ink', 'shadow-sm');
            b.classList.add('text-gray-600');
        });
        btn.classList.remove('text-gray-600');
        btn.classList.add('bg-white', 'text-ink', 'shadow-sm');
        filterProducts();
    }

    function filterProducts() {
        const query = document.getElementById('searchInput').value.toLowerCase().trim();
        const sort  = document.getElementById('sortSelect').value;
        const grid  = document.getElementById('productGrid');
        const cards = Array.from(grid.querySelectorAll('.product-card'));
        let visible = 0;

        cards.forEach(card => {
            const matchTab = currentTab === 'all' || (card.dataset.type || 'produk_jadi') === currentTab;
            const matchSearch = !query || (card.dataset.title || '').includes(query) || (card.dataset.seller || '').includes(query);
            const show = matchTab && matchSearch;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        cards.sort((a, b) => {
            if (sort === 'price-asc')  return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            if (sort === 'price-desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            if (sort === 'stock-desc') return parseFloat(b.dataset.stock) - parseFloat(a.dataset.stock);
            return parseInt(a.dataset.index) - parseInt(b.dataset.index);
        }).forEach(card => grid.appendChild(card));

        document.getElementById('countDisplay').textContent = visible;
        document.getElementById('noResult').classList.toggle('hidden', visible !== 0 || cards.length === 0);
    }
</script>
@endsection
