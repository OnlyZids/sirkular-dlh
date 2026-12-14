@extends('layouts.main')

@section('title', 'Pembayaran')

@section('content')
{{-- Script Midtrans --}}
<script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>

<div class="flex min-h-[60vh] items-center justify-center px-4 py-14">
    <div class="card w-full max-w-md p-8 text-center">

        {{-- Loading (hilang setelah pop-up ditutup) --}}
        <div id="loading-state">
            <div class="mx-auto h-10 w-10 animate-spin rounded-full border-2 border-gray-200 border-t-green-700"></div>
            <h1 class="mt-5 text-lg font-bold">Membuka pembayaran...</h1>
            <p class="mt-2 text-sm text-gray-600">Jangan tutup halaman ini. Jendela pembayaran Midtrans akan segera muncul.</p>
        </div>

        {{-- Manual (muncul jika pop-up ditutup) --}}
        <div id="manual-state" class="hidden">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-50 text-green-700"><x-ico name="card" class="h-6 w-6" /></span>
            <h1 class="mt-5 text-lg font-bold">Selesaikan pembayaran</h1>
            <p class="mt-4 text-sm text-gray-500">Total tagihan</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight text-ink">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>

            <button type="button" onclick="bukaMidtrans()" class="btn btn-primary mt-6 w-full">Buka jendela pembayaran</button>
            <a href="/profil" class="mt-3 block text-sm text-gray-500 hover:text-green-700">Batalkan dan kembali ke profil</a>
        </div>

    </div>
</div>

<script>
    function bukaMidtrans() {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){
                window.location.href = '/payment-success/{{ $order->id }}';
            },
            onPending: function(result){
                alert("Menunggu pembayaran Anda!");
            },
            onError: function(result){
                alert("Pembayaran gagal atau kedaluwarsa!");
            },
            onClose: function(){
                document.getElementById('loading-state').classList.add('hidden');
                document.getElementById('manual-state').classList.remove('hidden');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(bukaMidtrans, 800);
    });
</script>
@endsection
