@extends('layouts.main')

@section('title', 'Checkout')

@section('content')
@php
    $isBahan = ($product->type ?? 'produk_jadi') == 'bahan_baku';
    $subtotal = $product->price * $qty;
    $metode = old('payment_method', request('payment_method', 'midtrans'));
@endphp

<x-page-header title="Pengiriman & pembayaran" />

<div class="container-page py-10">

    @if($errors->any())
        <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="font-semibold">Periksa kembali isian kamu:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form action="/checkout/{{ $product->id }}" method="POST" class="grid gap-8 lg:grid-cols-3">
        @csrf
        <input type="hidden" name="quantity" value="{{ $qty }}">

        <div class="space-y-8 lg:col-span-2">

            {{-- Pengiriman --}}
            <section class="card p-6 sm:p-8" data-reveal>
                <h2 class="font-semibold">Detail pengiriman</h2>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="recipient_name" class="label">Nama penerima</label>
                        <input id="recipient_name" type="text" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" required class="field">
                    </div>
                    <div>
                        <label for="phone" class="label">Nomor WhatsApp / HP</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required inputmode="tel" class="field">
                    </div>
                </div>

                <div class="mt-5">
                    <label for="address" class="label">Alamat lengkap</label>
                    <textarea id="address" name="address" rows="3" required placeholder="Jalan, RT/RW, patokan" class="field">{{ old('address', $user->address) }}</textarea>
                </div>
            </section>

            {{-- Pembayaran --}}
            <section class="card p-6 sm:p-8" data-reveal>
                <h2 class="font-semibold">Metode pembayaran</h2>

                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-300 p-4 transition has-[:checked]:border-green-600 has-[:checked]:bg-green-50 has-[:checked]:ring-1 has-[:checked]:ring-green-600">
                        <input type="radio" name="payment_method" value="midtrans" class="mt-1 accent-green-700" {{ $metode == 'midtrans' ? 'checked' : '' }}>
                        <span>
                            <span class="flex items-center gap-2 text-sm font-semibold"><x-ico name="card" class="h-4 w-4" /> Bayar online</span>
                            <span class="mt-1 block text-xs text-gray-600">QRIS, GoPay, transfer bank.</span>
                        </span>
                    </label>

                    <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-300 p-4 transition has-[:checked]:border-green-600 has-[:checked]:bg-green-50 has-[:checked]:ring-1 has-[:checked]:ring-green-600">
                        <input type="radio" name="payment_method" value="cod" class="mt-1 accent-green-700" {{ $metode == 'cod' ? 'checked' : '' }}>
                        <span>
                            <span class="flex items-center gap-2 text-sm font-semibold"><x-ico name="truck" class="h-4 w-4" /> Bayar di tempat</span>
                            <span class="mt-1 block text-xs text-gray-600">COD, bayar tunai saat barang tiba.</span>
                        </span>
                    </label>
                </div>
            </section>
        </div>

        {{-- Ringkasan --}}
        <aside class="lg:col-span-1">
            <div class="card sticky top-24 p-6" data-reveal="right">
                <h2 class="font-semibold">Ringkasan pesanan</h2>

                <div class="mt-5 flex items-center gap-4">
                    <div class="h-16 w-16 shrink-0 overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-gray-300"><x-ico name="package" /></div>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="line-clamp-2 text-sm font-semibold leading-snug">{{ $product->title }}</p>
                        <p class="mt-1 text-xs text-gray-500">
                            {{ $qty }} {{ $isBahan ? 'Kg' : 'Pcs' }} &times; Rp {{ number_format($product->price, 0, ',', '.') }}{{ $isBahan ? '/Kg' : '' }}
                        </p>
                    </div>
                </div>

                {{-- Donasi --}}
                <label class="mt-6 flex cursor-pointer items-start gap-3 rounded-lg border border-gray-300 p-4 transition has-[:checked]:border-green-600 has-[:checked]:bg-green-50">
                    <input type="checkbox" id="donasi" name="donasi" value="2000" class="mt-0.5 h-4 w-4 rounded accent-green-700" onchange="hitungTotal()">
                    <span class="flex-1">
                        <span class="block text-sm font-semibold">Donasi penghijauan</span>
                        <span class="mt-1 block text-xs leading-relaxed text-gray-600">
                            Tambahkan <span id="donasi-label">Rp 2.000</span> untuk penanaman pohon DLH Bondowoso.
                        </span>
                    </span>
                </label>

                <dl class="mt-6 space-y-3 border-t border-gray-200 pt-5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Subtotal produk</dt>
                        <dd class="font-medium">Rp {{ number_format($subtotal, 0, ',', '.') }}</dd>
                    </div>
                    <div id="baris-donasi" class="hidden justify-between text-green-700">
                        <dt>Donasi pohon</dt>
                        <dd id="donasi-nominal" class="font-medium"></dd>
                    </div>
                    <div class="flex items-baseline justify-between border-t border-gray-200 pt-4">
                        <dt class="font-semibold">Total tagihan</dt>
                        <dd id="total-tagihan" class="text-2xl font-extrabold tracking-tight text-green-700">Rp {{ number_format($subtotal, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <button type="submit" class="btn btn-primary mt-6 w-full">Buat pesanan</button>
            </div>
        </aside>
    </form>
</div>

<script>
    const baseTotal = {{ $subtotal }};
    // Nominal donasi mengikuti value checkbox, jadi tampilan dan data yang dikirim selalu sama.
    const nominalDonasi = parseInt(document.getElementById('donasi').value, 10) || 0;
    const rupiah = n => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n);
    document.getElementById('total-tagihan')._cur = baseTotal;

    document.getElementById('donasi-label').textContent = rupiah(nominalDonasi);
    document.getElementById('donasi-nominal').textContent = '+' + rupiah(nominalDonasi);

    function hitungTotal() {
        const aktif = document.getElementById('donasi').checked;
        const baris = document.getElementById('baris-donasi');
        baris.classList.toggle('hidden', !aktif);
        baris.classList.toggle('flex', aktif);
        tweenNumber(document.getElementById('total-tagihan'), baseTotal + (aktif ? nominalDonasi : 0), rupiah, 450);
    }
</script>
@endsection
