@extends('layouts.main')

@section('title', 'Portal Petugas')

@section('content')
<script src="https://unpkg.com/html5-qrcode"></script>

<div class="container-page py-12">
    <div class="mx-auto grid max-w-4xl overflow-hidden rounded-xl border border-gray-200 bg-white md:grid-cols-2">

        {{-- Scanner --}}
        <div class="border-b border-gray-200 bg-gray-50 p-8 md:border-b-0 md:border-r">
            <div class="flex items-center gap-2 text-green-800">
                <x-ico name="scan" class="h-5 w-5" />
                <h2 class="font-semibold">Scan ID card</h2>
            </div>
            <p class="mt-2 text-sm text-gray-600">Arahkan QR code ke kamera untuk absen dan login otomatis.</p>

            <div id="reader" class="mt-6 w-full overflow-hidden rounded-lg border border-gray-300 bg-white"></div>
            <p id="scan-status" class="mt-4 text-sm font-medium text-gray-500">Menunggu scan...</p>
        </div>

        {{-- Info + fallback --}}
        <div class="flex flex-col justify-center p-8 sm:p-10">
            <h1 class="text-2xl font-bold tracking-tight">Portal petugas</h1>
            <p class="mt-3 text-sm leading-relaxed text-gray-600">
                Sistem ini memakai QR code untuk mempercepat absensi dan akses ke manajemen Sirkular DLH.
            </p>

            <form id="qr-form" action="/login-petugas/scan" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="qr_token" id="qr_token_input">
            </form>

            <div class="my-8 border-t border-gray-200"></div>

            <p class="text-sm text-gray-500">Kamera bermasalah?</p>
            <a href="/admin/login" class="btn btn-secondary mt-3 w-full sm:w-auto">Login manual dengan email dan password</a>
        </div>
    </div>
</div>

<script>
    function onScanSuccess(decodedText) {
        const status = document.getElementById('scan-status');
        status.innerText = 'Kode terdeteksi. Memproses login...';
        status.className = 'mt-4 text-sm font-medium text-green-700';

        html5QrcodeScanner.clear();

        document.getElementById('qr_token_input').value = decodedText;
        document.getElementById('qr-form').submit();
    }

    var html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { fps: 10, qrbox: { width: 250, height: 250 }, aspectRatio: 1.0 },
        false
    );
    html5QrcodeScanner.render(onScanSuccess);
</script>
@endsection
