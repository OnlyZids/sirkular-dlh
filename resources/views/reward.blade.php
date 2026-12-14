@extends('layouts.main')

@section('title', 'Reward')

@section('content')
<x-page-header title="Tukar saldo dengan reward" description="Gunakan saldo hasil menabung sampah untuk ditukar dengan sembako, token listrik, atau voucher belanja.">
    @auth
        <div class="rounded-lg border border-gray-200 bg-white px-4 py-3">
            <p class="text-xs text-gray-500">Saldo kamu</p>
            <p class="text-lg font-bold">Rp {{ number_format(auth()->user()->wallet_balance ?? 0, 0, ',', '.') }}</p>
        </div>
    @endauth
</x-page-header>

<div class="container-page py-12">
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($rewards as $reward)
            @php $kurang = auth()->check() && (auth()->user()->wallet_balance ?? 0) < $reward->price_in_rupiah; @endphp
            <div class="card lift flex flex-col p-5" data-reveal>
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-50 text-green-700"><x-ico name="gift" /></span>

                <h2 class="mt-4 font-semibold leading-snug">{{ $reward->name }}</h2>
                <p class="mt-1.5 flex-1 text-sm leading-relaxed text-gray-600">{{ $reward->description ?? 'Tukarkan saldomu dengan reward ini.' }}</p>

                <div class="mt-5 border-t border-gray-100 pt-4">
                    <p class="text-xs text-gray-500">Nilai tukar</p>
                    <p class="text-xl font-bold text-green-700">Rp {{ number_format($reward->price_in_rupiah, 0, ',', '.') }}</p>

                    <form action="/reward/tukar" method="POST" class="mt-4">
                        @csrf
                        <input type="hidden" name="reward_id" value="{{ $reward->id }}">
                        <button type="submit" @disabled($kurang)
                                onclick="return confirm('Tukar saldo senilai Rp {{ number_format($reward->price_in_rupiah, 0, ',', '.') }} dengan {{ addslashes($reward->name) }}?')"
                                class="btn btn-primary w-full">
                            {{ $kurang ? 'Saldo belum cukup' : 'Tukar sekarang' }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card col-span-full border-dashed px-6 py-16 text-center">
                <x-ico name="gift" class="mx-auto h-10 w-10 text-gray-300" />
                <h3 class="mt-4 font-semibold">Belum ada reward</h3>
                <p class="mt-1 text-sm text-gray-500">Admin bank sampah belum menambahkan daftar reward.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
