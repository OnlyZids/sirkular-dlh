@php
    $user = auth()->user();
    $jam = now()->hour;
    $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

    $peran = [
        'admin' => 'Super Admin',
        'admin_dlh' => 'Admin Dinas Lingkungan Hidup',
        'admin_bank_sampah' => 'Admin Bank Sampah',
        'pengrajin' => 'Pengrajin',
        'warga' => 'Warga',
    ][$user->role] ?? $user->role;

    $pintasan = [
        ['Setoran Warga', \App\Filament\Resources\TransactionResource::class, 'heroicon-m-arrow-up-right'],
        ['Pesanan Warga', \App\Filament\Resources\OrderResource::class, 'heroicon-m-shopping-cart'],
        ['Berita & Artikel', \App\Filament\Resources\ArticleResource::class, 'heroicon-m-newspaper'],
    ];
@endphp

<x-filament-widgets::widget>
    <x-filament::section>
        <div class="welcome-banner flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-gray-950 dark:text-white">
                    {{ $sapaan }}, {{ $user->name }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Masuk sebagai {{ $peran }}. Berikut ringkasan Sirkular DLH hari ini.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                @foreach($pintasan as [$label, $resource, $icon])
                    @if($resource::canViewAny())
                        <x-filament::button tag="a" :href="$resource::getUrl('index')" color="gray" outlined size="sm" :icon="$icon">
                            {{ $label }}
                        </x-filament::button>
                    @endif
                @endforeach
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
