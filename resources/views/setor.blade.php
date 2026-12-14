@extends('layouts.main')

@section('title', 'Setor Sampah')

@section('content')
<x-page-header title="Buat tiket setoran" description="Pilih lokasi bank sampah terdekat. Bawa sampahmu, petugas yang akan menimbangnya." />

<div class="container-page py-12">
    <div class="mx-auto grid max-w-4xl gap-10 lg:grid-cols-5">

        {{-- Cara kerja --}}
        <div class="lg:col-span-2">
            <h2 class="text-sm font-semibold">Cara kerjanya</h2>
            <ol class="mt-5 space-y-5">
                <li class="flex gap-4" data-reveal>
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-green-100 text-sm font-bold text-green-800">1</span>
                    <p class="text-sm leading-relaxed text-gray-600">Buat tiket dan pilih bank sampah tujuan.</p>
                </li>
                <li class="flex gap-4" data-reveal>
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-green-100 text-sm font-bold text-green-800">2</span>
                    <p class="text-sm leading-relaxed text-gray-600">Tunjukkan kode tiket ke petugas saat tiba di lokasi.</p>
                </li>
                <li class="flex gap-4" data-reveal>
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-green-100 text-sm font-bold text-green-800">3</span>
                    <p class="text-sm leading-relaxed text-gray-600">Petugas menimbang sampahmu dan saldo bertambah otomatis.</p>
                </li>
            </ol>
        </div>

        {{-- Form --}}
        <div class="lg:col-span-3">
            <form action="/setor/submit" method="POST" class="card space-y-6 p-6 sm:p-8" data-reveal="right">
                @csrf

                <div>
                    <label for="waste_bank_id" class="label">Bank sampah tujuan</label>
                    <select id="waste_bank_id" name="waste_bank_id" required class="field">
                        <option value="">Pilih lokasi penyetoran</option>
                        @foreach ($banks as $bank)
                            <option value="{{ $bank->id }}" @selected(old('waste_bank_id') == $bank->id)>{{ $bank->name }} ({{ $bank->address }})</option>
                        @endforeach
                    </select>
                    @error('waste_bank_id') <p class="field-error">{{ $message }}</p> @enderror
                    <p class="mt-2 text-xs text-gray-500">Belum tahu lokasinya? <a href="/peta" class="font-medium text-green-700 hover:underline">Lihat di peta</a>.</p>
                </div>

                <button type="submit" class="btn btn-primary w-full">Buat tiket sekarang</button>
            </form>
        </div>
    </div>
</div>
@endsection
