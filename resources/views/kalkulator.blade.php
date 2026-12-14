@extends('layouts.main')

@section('title', 'Kalkulator Sampah')

@section('content')
<x-page-header title="Hitung estimasi saldo" description="Makin banyak jenis sampah yang kamu kumpulkan, makin besar saldonya. Tambahkan satu per satu di bawah ini." />

<div class="container-page py-10">

    <div class="grid gap-6 lg:grid-cols-5">

        {{-- ===== INPUT ===== --}}
        <div class="card self-start p-6 lg:col-span-2" data-reveal="left">
            <h2 class="font-semibold">Tambah sampah</h2>

            <div class="mt-5 space-y-5">
                <div>
                    <label for="kategori" class="label">Jenis sampah</label>
                    <select id="kategori" class="field" onchange="onCategoryChange()">
                        <option value="" data-name="" data-price="0">Pilih jenis sampah</option>
                        @foreach ($categories as $kategori)
                            <option value="{{ $kategori->id }}"
                                    data-name="{{ $kategori->name }}"
                                    data-price="{{ $kategori->price_per_kg }}">
                                {{ $kategori->name }} (Rp {{ number_format($kategori->price_per_kg, 0, ',', '.') }}/kg)
                            </option>
                        @endforeach
                    </select>
                    <p id="pricePreview" class="mt-2 hidden text-sm text-gray-600">
                        Harga: <span id="previewHarga" class="font-semibold text-green-700">Rp 0/kg</span>
                    </p>
                </div>

                <div>
                    <label for="berat" class="label">Perkiraan berat</label>
                    <div class="flex">
                        <input type="number" id="berat" min="0.1" step="0.1" placeholder="0.0" oninput="updateSubtotalPreview()"
                               class="field rounded-r-none font-semibold">
                        <span class="inline-flex items-center rounded-r-lg border border-l-0 border-gray-300 bg-gray-50 px-3.5 text-sm font-medium text-gray-600">kg</span>
                    </div>
                    <div class="mt-2.5 flex flex-wrap items-center gap-2">
                        <span class="text-xs text-gray-500">Cepat:</span>
                        @foreach ([0.5, 1, 2, 5, 10] as $w)
                            <button type="button" onclick="setBeratCepat({{ $w }})"
                                    class="rounded-full border border-gray-300 px-3 py-1 text-xs font-medium text-gray-700 hover:border-green-600 hover:text-green-700">{{ $w }} kg</button>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-between rounded-lg bg-gray-50 px-4 py-3">
                    <span class="text-sm text-gray-600">Estimasi subtotal</span>
                    <span id="previewSubtotal" class="text-lg font-bold text-green-700">Rp 0</span>
                </div>

                <p id="form-error" class="field-error hidden !mt-0"></p>

                <button type="button" id="btn-add" class="btn btn-primary w-full" onclick="tambahKeKeranjang()">
                    <x-ico name="plus" class="h-4 w-4" /> Tambah ke hitungan
                </button>
            </div>
        </div>

        {{-- ===== HASIL ===== --}}
        <div class="lg:col-span-3" data-reveal="right">
            <div class="card overflow-hidden">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h2 class="font-semibold">Rincian estimasi</h2>
                </div>

                <div class="max-h-[320px] min-h-[200px] overflow-y-auto">
                    <table class="w-full text-sm">
                        <thead class="sticky top-0 bg-gray-50 text-left text-xs text-gray-500">
                            <tr>
                                <th class="px-6 py-2.5 font-medium">Jenis sampah</th>
                                <th class="px-3 py-2.5 text-right font-medium">Berat</th>
                                <th class="px-3 py-2.5 text-right font-medium">Subtotal</th>
                                <th class="w-12 px-3 py-2.5"><span class="sr-only">Hapus</span></th>
                            </tr>
                        </thead>
                        <tbody id="list-keranjang" class="divide-y divide-gray-100"></tbody>
                    </table>
                    <div id="cart-empty" class="px-6 py-14 text-center">
                        <x-ico name="calculator" class="mx-auto h-9 w-9 text-gray-300" />
                        <p class="mt-3 text-sm font-medium text-gray-700">Belum ada sampah yang dihitung</p>
                        <p class="mt-1 text-xs text-gray-500">Tambahkan jenis sampah dari panel di samping.</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 bg-forest px-6 py-5 text-white">
                    <div>
                        <p class="text-xs text-green-200/80">Total perkiraan harga</p>
                        <p id="grand-total" class="mt-1 text-3xl font-extrabold tracking-tight transition-transform">Rp 0</p>
                        <p id="total-meta" class="mt-1 text-xs text-green-200/60">0 jenis sampah &middot; 0 kg total</p>
                    </div>
                    <a href="/peta" class="btn border border-white/30 text-white hover:bg-white/10">
                        <x-ico name="pin" class="h-4 w-4" /> Cari bank sampah
                    </a>
                </div>
            </div>
            <p class="mt-3 text-xs text-gray-500">*Estimasi berdasarkan harga rata-rata. Harga aktual ditentukan saat penimbangan di bank sampah.</p>
        </div>
    </div>

    {{-- ===== PANDUAN HARGA ===== --}}
    <section class="mt-16">
        <h2 class="text-xl font-bold tracking-tight">Jenis dan harga sampah</h2>
        <p class="mt-1.5 text-sm text-gray-600">Pilih salah satu untuk melihat detail dan langsung menghitungnya.</p>

        <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($categories as $kategori)
                <button type="button"
                        class="guide-card group text-left" data-reveal
                        data-id="{{ $kategori->id }}"
                        data-name="{{ $kategori->name }}"
                        data-price="{{ $kategori->price_per_kg }}"
                        data-image="{{ $kategori->image_path ? asset('storage/' . $kategori->image_path) : '' }}"
                        data-desc="{{ $kategori->description ?? 'Belum ada deskripsi untuk jenis sampah ini.' }}">
                    <div class="aspect-[4/3] overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                        @if($kategori->image_path)
                            <img src="{{ asset('storage/' . $kategori->image_path) }}" alt="{{ $kategori->name }}" loading="lazy"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-gray-300"><x-ico name="leaf" class="h-8 w-8" /></div>
                        @endif
                    </div>
                    <p class="mt-2.5 text-sm font-semibold group-hover:text-green-700">{{ $kategori->name }}</p>
                    <p class="text-sm text-green-700">Rp {{ number_format($kategori->price_per_kg, 0, ',', '.') }}<span class="text-gray-500">/kg</span></p>
                </button>
            @endforeach
        </div>
    </section>
</div>

{{-- ===== MODAL DETAIL ===== --}}
<div id="modal-detail" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="modal-nama">
    <div class="w-full max-w-sm overflow-hidden rounded-xl bg-white shadow-xl">
        <div class="relative aspect-[16/10] bg-gray-100">
            <img id="modal-img" src="" alt="" class="hidden h-full w-full object-cover">
            <div id="modal-emoji" class="hidden h-full w-full items-center justify-center text-gray-300"><x-ico name="leaf" class="h-12 w-12" /></div>
            <button type="button" onclick="tutupDetail()" class="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-full bg-white/95 text-gray-700 shadow hover:bg-white" aria-label="Tutup">
                <x-ico name="x" class="h-4 w-4" />
            </button>
        </div>
        <div class="p-6">
            <h3 id="modal-nama" class="text-lg font-bold">Nama sampah</h3>
            <p class="mt-1 font-bold text-green-700"><span id="modal-harga">Rp 0</span> <span class="text-sm font-medium text-gray-500">/ kg</span></p>
            <p id="modal-deskripsi" class="mt-4 max-h-28 overflow-y-auto text-sm leading-relaxed text-gray-600"></p>
            <button type="button" onclick="pilihDariModal()" class="btn btn-primary mt-6 w-full">Pilih untuk dihitung</button>
        </div>
    </div>
</div>

<script>
    let keranjang = [];
    const $ = id => document.getElementById(id);
    const formatRupiah = n => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n);
    const escapeHtml = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    function selectedOption() {
        const select = $('kategori');
        return select.options[select.selectedIndex];
    }

    function onCategoryChange() {
        const opt = selectedOption();
        const harga = parseFloat(opt.getAttribute('data-price')) || 0;
        $('previewHarga').textContent = 'Rp ' + harga.toLocaleString('id-ID') + '/kg';
        $('pricePreview').classList.toggle('hidden', !opt.value);
        updateSubtotalPreview();
    }

    function updateSubtotalPreview() {
        const harga = parseFloat(selectedOption()?.getAttribute('data-price')) || 0;
        const berat = parseFloat($('berat').value) || 0;
        $('previewSubtotal').textContent = formatRupiah(harga * berat);
    }

    function setBeratCepat(val) {
        $('berat').value = val;
        updateSubtotalPreview();
    }

    function selectFromGuide(id) {
        const select = $('kategori');
        select.value = id;
        onCategoryChange();
        select.scrollIntoView({ behavior: 'smooth', block: 'center' });
        select.focus();
    }

    function showFormError(msg) {
        const el = $('form-error');
        el.textContent = msg;
        el.classList.remove('hidden');
    }

    function tambahKeKeranjang() {
        const opt = selectedOption();
        const id = opt.value;
        const nama = opt.getAttribute('data-name');
        const harga = parseFloat(opt.getAttribute('data-price'));
        const berat = parseFloat($('berat').value);

        if (!id) return showFormError('Pilih jenis sampah terlebih dahulu.');
        if (isNaN(berat) || berat <= 0) return showFormError('Isi berat sampah (minimal 0,1 kg).');
        $('form-error').classList.add('hidden');

        keranjang.push({ uid: Date.now(), nama, berat, harga, subtotal: harga * berat });

        $('kategori').value = '';
        $('berat').value = '';
        $('pricePreview').classList.add('hidden');
        $('previewSubtotal').textContent = 'Rp 0';
        renderKeranjang();

        const btn = $('btn-add');
        const asli = btn.innerHTML;
        btn.textContent = 'Ditambahkan';
        setTimeout(() => { btn.innerHTML = asli; }, 900);
    }

    function hapusItem(uid) {
        keranjang = keranjang.filter(i => i.uid !== uid);
        renderKeranjang();
    }

    function renderKeranjang() {
        const tbody = $('list-keranjang');
        $('cart-empty').classList.toggle('hidden', keranjang.length > 0);

        let grandTotal = 0, totalBerat = 0;
        tbody.innerHTML = keranjang.map(item => {
            grandTotal += item.subtotal;
            totalBerat += item.berat;
            return `
                <tr>
                    <td class="px-6 py-3">
                        <p class="font-medium">${escapeHtml(item.nama)}</p>
                        <p class="text-xs text-gray-500">Rp ${item.harga.toLocaleString('id-ID')}/kg</p>
                    </td>
                    <td class="px-3 py-3 text-right text-gray-600">${item.berat.toLocaleString('id-ID')} kg</td>
                    <td class="px-3 py-3 text-right font-semibold text-green-700">${formatRupiah(item.subtotal)}</td>
                    <td class="px-3 py-3 text-right">
                        <button type="button" onclick="hapusItem(${item.uid})" class="rounded-md p-1.5 text-gray-400 hover:bg-red-50 hover:text-red-600" aria-label="Hapus ${escapeHtml(item.nama)}">&#10005;</button>
                    </td>
                </tr>`;
        }).join('');

        tweenNumber($('grand-total'), grandTotal, formatRupiah, 600);
        $('total-meta').innerHTML = `${keranjang.length} jenis sampah &middot; ${totalBerat.toFixed(1)} kg total`;
    }

    // ===== Modal detail =====
    let selectedModalId = '';

    function bukaDetail(id, nama, harga, gambar, deskripsi) {
        selectedModalId = id;
        $('modal-nama').textContent = nama;
        $('modal-harga').textContent = 'Rp ' + harga.toLocaleString('id-ID');
        $('modal-deskripsi').textContent = deskripsi;

        const img = $('modal-img'), fallback = $('modal-emoji');
        if (gambar) {
            img.src = gambar; img.alt = nama;
            img.classList.remove('hidden'); fallback.classList.add('hidden'); fallback.classList.remove('flex');
        } else {
            img.classList.add('hidden'); fallback.classList.remove('hidden'); fallback.classList.add('flex');
        }

        const modal = $('modal-detail');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupDetail() {
        const modal = $('modal-detail');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function pilihDariModal() {
        tutupDetail();
        selectFromGuide(selectedModalId);
        setTimeout(() => $('berat').focus(), 400);
    }

    document.querySelectorAll('.guide-card').forEach(card => {
        card.addEventListener('click', () => bukaDetail(
            card.dataset.id, card.dataset.name, parseFloat(card.dataset.price), card.dataset.image, card.dataset.desc
        ));
    });
    $('modal-detail').addEventListener('click', e => { if (e.target.id === 'modal-detail') tutupDetail(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') tutupDetail(); });
</script>
@endsection
