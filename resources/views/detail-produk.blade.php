@extends('layouts.main')

@section('title', $product->title)

@section('content')
@php
    $isBahan = ($product->type ?? 'produk_jadi') == 'bahan_baku';
    $stokLabel = $isBahan ? $product->stock . ' Kg' : (int) $product->stock . ' Pcs';
@endphp

<div class="container-page py-10">
    <a href="/marketplace" class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-green-700">
        <x-ico name="arrow-left" class="h-4 w-4" /> Kembali ke marketplace
    </a>

    <div class="mt-6 grid gap-10 lg:grid-cols-2">

        {{-- Gambar --}}
        <div class="aspect-square overflow-hidden rounded-xl border border-gray-200 bg-gray-100" data-reveal="left">
            @if($product->image_path)
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}" class="h-full w-full object-cover">
            @else
                <div class="flex h-full w-full items-center justify-center text-gray-300"><x-ico name="package" class="h-16 w-16" /></div>
            @endif
        </div>

        {{-- Info --}}
        <div class="flex flex-col" data-reveal="right">
            <span class="chip w-max {{ $isBahan ? 'bg-amber-50 text-amber-700 ring-amber-600/20' : 'bg-green-50 text-green-800 ring-green-600/20' }}">
                {{ $isBahan ? 'Bahan baku mentah' : 'Produk daur ulang' }}
            </span>

            <h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight">{{ $product->title }}</h1>

            <p class="mt-2 text-sm text-gray-600">
                {{ $isBahan ? 'Dijual oleh Bank Sampah' : 'Karya pengrajin' }}
                <span class="font-semibold text-ink">{{ $product->user->name }}</span>
            </p>

            <p class="mt-6 text-3xl font-extrabold text-green-700">
                Rp {{ number_format($product->price, 0, ',', '.') }}
                @if($isBahan)<span class="text-base font-medium text-gray-500">/ Kg</span>@endif
            </p>

            <div class="mt-6 border-t border-gray-200 pt-6">
                <h2 class="text-sm font-semibold">Deskripsi</h2>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-gray-600">{{ $product->description }}</p>
            </div>

            {{-- Form beli --}}
            <form action="/checkout/{{ $product->id }}" method="GET" class="card mt-8 space-y-5 p-5">
                <p class="text-sm text-gray-600">Stok tersedia: <span class="font-semibold text-ink">{{ $stokLabel }}</span></p>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="quantity" class="label">Jumlah beli {{ $isBahan ? '(Kg)' : '(Pcs)' }}</label>
                        <input id="quantity" type="number" name="quantity"
                               min="{{ $isBahan ? '0.1' : '1' }}"
                               max="{{ $product->stock }}"
                               step="{{ $isBahan ? '0.1' : '1' }}"
                               value="{{ $isBahan ? '1.0' : '1' }}"
                               class="field font-semibold">
                    </div>
                    <div>
                        <label for="payment_method" class="label">Metode bayar</label>
                        <select id="payment_method" name="payment_method" class="field">
                            <option value="midtrans">Online (Midtrans)</option>
                            <option value="cod">Bayar di tempat (COD)</option>
                        </select>
                    </div>
                </div>

                @if($product->stock > 0)
                    <button type="submit" class="btn btn-primary w-full">Lanjutkan ke pembayaran</button>
                @else
                    <button type="button" disabled class="btn btn-secondary w-full">Stok habis</button>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
