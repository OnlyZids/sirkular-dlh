@extends('layouts.main')

@section('title', 'Beranda')

@section('content')

{{-- ==================== HERO ==================== --}}
@php
    // Foto hero. Mau ganti? Simpan foto barumu sebagai public/images/hero-bg.(webp|jpg|jpeg|png)
    // dan foto itu otomatis dipakai menggantikan hero-bumi.jpg.
    $heroBg = collect(['hero-bg.webp', 'hero-bg.jpg', 'hero-bg.jpeg', 'hero-bg.png', 'hero-bumi.jpg'])
        ->map(fn ($file) => 'images/' . $file)
        ->first(fn ($path) => file_exists(public_path($path)));
@endphp

<section class="relative isolate overflow-hidden bg-forest text-white lg:-mt-24 lg:pt-24">

    {{-- Foto di kanan, memudar ke hijau gelap di kiri (teks tetap terbaca) --}}
    @if($heroBg)
        <div class="absolute inset-y-0 right-0 -z-10 w-full lg:w-[64%]">
            <img src="{{ asset($heroBg) }}" alt="Tangan-tangan bersama menjaga bumi" class="h-full w-full object-cover object-center">
            <div class="absolute inset-0 bg-forest/70 lg:bg-forest/20"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-forest via-forest/75 to-transparent lg:via-forest/40"></div>
            <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-forest/80 to-transparent"></div>
        </div>
    @else
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_72%_45%,rgba(34,197,94,.28),transparent_62%)]"></div>
        <div class="pointer-events-none absolute -bottom-2 -right-16 -z-10 w-[95%] opacity-50 sm:-right-10 sm:w-[75%] lg:right-0 lg:w-[56%] lg:max-w-[820px] lg:opacity-100">
            <x-hero-sprout class="h-auto w-full" />
        </div>
    @endif

    {{-- Rel media sosial di kiri (layar sangat lebar) --}}
    <div class="absolute left-6 top-1/2 z-10 hidden -translate-y-1/2 flex-col items-center gap-3 2xl:flex">
        @foreach ([['IG', 'https://www.instagram.com/dlh_bondowoso/'], ['FB', 'https://facebook.com/dlhbondowoso'], ['YT', 'https://www.youtube.com/@DLH_Bondowoso']] as [$kode, $url])
            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $kode }}"
               class="flex h-8 w-8 items-center justify-center rounded-full border border-white/20 text-[10px] font-bold text-white/70 transition hover:border-green-400 hover:bg-green-500 hover:text-white">{{ $kode }}</a>
        @endforeach
        <span class="my-1 h-14 w-px bg-white/25"></span>
        <span class="text-[10px] font-semibold uppercase tracking-[.3em] text-white/60 [writing-mode:vertical-rl]">Ikuti Kami</span>
    </div>

    <div class="container-page relative z-10 flex min-h-[600px] items-center py-20 lg:min-h-[max(600px,calc(100svh-10.8rem))] lg:py-16">
        <div class="max-w-2xl">
            <p data-reveal data-delay="0" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.2em] text-green-400">
                <x-ico name="leaf" class="h-4 w-4" /> Lingkungan Bersih Bondowoso
            </p>

            <h1 data-split class="mt-5 text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl xl:text-6xl">Jaga Bondowoso, Ubah Sampah Jadi Saldo.</h1>

            <p data-reveal data-delay="650" class="mt-6 max-w-lg text-base leading-relaxed text-green-50/85 sm:text-lg">
                Setor sampah anorganik ke bank sampah terdekat, ubah menjadi saldo, lalu belanja produk daur ulang atau tukar dengan kebutuhan pokok.
            </p>

            <div data-reveal data-delay="800" class="mt-9 flex flex-wrap gap-3">
                <a href="/setor" class="group inline-flex items-center gap-2 rounded-md bg-green-500 px-6 py-3.5 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-green-400 hover:shadow-lg hover:shadow-green-500/30">
                    Mulai Setor Sampah
                    <x-ico name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                </a>
                <a href="/marketplace" class="inline-flex items-center gap-2 rounded-md border border-white/40 px-6 py-3.5 text-sm font-bold text-white transition hover:border-white hover:bg-white/10">
                    Belanja Daur Ulang
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ==================== STRIP HIJAU BERJALAN ==================== --}}
<div class="marquee overflow-hidden bg-green-600 py-5 text-white" aria-hidden="true">
    <div class="marquee-track flex items-center gap-12 text-lg font-bold">
        @for ($i = 0; $i < 2; $i++)
            @foreach (['Daur Ulang', 'Bank Sampah', 'Ekonomi Sirkular', 'Reward Warga', 'Bumi Lestari', 'Cycle Market'] as $kata)
                <span class="flex items-center gap-12 whitespace-nowrap">
                    {{ $kata }}
                    <x-ico name="leaf" class="h-5 w-5 text-green-200" />
                </span>
            @endforeach
        @endfor
    </div>
</div>

{{-- ==================== TENTANG ==================== --}}
<section class="relative overflow-hidden bg-white py-20 lg:py-28">
    <x-ico name="leaf" class="pointer-events-none absolute right-10 top-10 hidden h-24 w-24 -rotate-12 text-green-500/30 lg:block" />

    <div class="container-page grid items-center gap-14 lg:grid-cols-2">
        {{-- Ilustrasi orang membuang sampah, dengan bingkai seperti referensi --}}
        <div class="relative mx-auto w-full max-w-md lg:mx-0" data-reveal="left">
            <span class="absolute -left-3 top-0 h-full w-3 rounded-l bg-green-600"></span>
            <span class="absolute -bottom-4 -left-3 h-24 w-1/2 rounded-bl-2xl bg-green-600"></span>
            <div class="absolute -left-10 top-16 hidden h-40 w-8 bg-[radial-gradient(#16a34a_1.5px,transparent_1.5px)] [background-size:10px_10px] sm:block"></div>

            <div class="relative overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xl shadow-green-900/10">
                <x-hero-art class="h-auto w-full" />
            </div>

            <div class="absolute -bottom-6 left-6 flex items-center gap-3 rounded-lg bg-forest px-5 py-4 text-white shadow-xl">
                <span class="flex h-9 w-9 items-center justify-center rounded-full border border-green-400 text-green-400"><x-ico name="check" class="h-5 w-5" /></span>
                <span class="leading-tight">
                    <span class="block text-[10px] font-semibold uppercase tracking-widest text-green-300">Dikelola Resmi</span>
                    <span class="block text-sm font-bold">DLH Bondowoso</span>
                </span>
            </div>
        </div>

        <div data-reveal="right">
            <p class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.2em] text-green-600">
                <x-ico name="leaf" class="h-4 w-4" /> Tentang Sirkular
            </p>
            <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-ink sm:text-4xl">Ekonomi Sirkular untuk Bondowoso yang Lestari</h2>
            <p class="mt-4 max-w-xl leading-relaxed text-gray-600">
                Sirkular DLH menghubungkan warga, bank sampah, dan pengrajin lokal dalam satu ekosistem. Sampah yang dipilah punya nilai, dan nilainya kembali ke warga.
            </p>

            <div class="mt-8 space-y-6">
                <div class="flex gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-green-600/30 bg-green-50 text-green-600"><x-ico name="wallet" class="h-6 w-6" /></span>
                    <div>
                        <h3 class="font-bold text-ink">Manfaat Ekonomi</h3>
                        <p class="mt-1 text-sm leading-relaxed text-gray-600">Setiap kilogram sampah terpilah dihargai dan masuk langsung ke dompet digitalmu.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-green-600/30 bg-green-50 text-green-600"><x-ico name="leaf" class="h-6 w-6" /></span>
                    <div>
                        <h3 class="font-bold text-ink">Lingkungan Lebih Aman</h3>
                        <p class="mt-1 text-sm leading-relaxed text-gray-600">Sampah anorganik kembali ke rantai daur ulang, bukan menumpuk di tempat pembuangan.</p>
                    </div>
                </div>
            </div>

            <div class="mt-9 flex items-center gap-6">
                <a href="#cara-kerja" class="group inline-flex items-center gap-2 rounded-md bg-green-600 px-6 py-3.5 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-green-700 hover:shadow-lg">
                    Lihat Cara Kerja <x-ico name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                </a>
                <svg class="hidden h-10 w-24 text-green-600 sm:block" viewBox="0 0 96 40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 28c10-18 22-18 24-6s-8 14-8 6 14-22 30-12 18 10 40 0"/></svg>
            </div>
        </div>
    </div>
</section>

{{-- ==================== LAYANAN (slider) ==================== --}}
<section class="border-t border-gray-100 bg-white py-20 lg:py-28">
    <div class="container-page">
        <div class="flex items-end justify-between gap-6" data-reveal>
            <div>
                <p class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.2em] text-green-600">
                    <x-ico name="leaf" class="h-4 w-4" /> Layanan Kami
                </p>
                <h2 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight text-ink sm:text-4xl">Semua yang Kamu Butuhkan<br class="hidden sm:block"> untuk Mengelola Sampah</h2>
            </div>
            <div class="hidden gap-2 sm:flex">
                <button type="button" data-rail="-1" class="flex h-10 w-10 items-center justify-center rounded-md border border-gray-200 bg-white text-ink transition hover:border-green-600 hover:bg-green-600 hover:text-white" aria-label="Sebelumnya"><x-ico name="arrow-left" class="h-4 w-4" /></button>
                <button type="button" data-rail="1" class="flex h-10 w-10 items-center justify-center rounded-md border border-gray-200 bg-white text-ink transition hover:border-green-600 hover:bg-green-600 hover:text-white" aria-label="Berikutnya"><x-ico name="arrow-right" class="h-4 w-4" /></button>
            </div>
        </div>

        <div id="svc-rail" class="-mx-4 mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @foreach ([
                ['/setor', 'leaf', 'Setor Sampah', 'Buat tiket, bawa sampah terpilah ke bank sampah, dan saldo masuk setelah ditimbang.', 'layanan-setor.jpg', 'object-cover object-center'],
                ['/kalkulator', 'calculator', 'Kalkulator Saldo', 'Hitung estimasi nilai sampahmu per jenis dan berat sebelum berangkat.', 'layanan-kalkulator.jpg', 'object-contain p-2'],
                ['/peta', 'pin', 'Peta Bank Sampah', 'Temukan bank sampah terdekat lengkap dengan jam buka dan rute perjalanan.', 'layanan-peta.jpg', 'object-cover object-center'],
                ['/marketplace', 'bag', 'Cycle Market', 'Belanja kerajinan daur ulang dan bahan baku langsung dari pengrajin dan bank sampah.', 'layanan-marketplace.jpg', 'object-cover object-top'],
                ['/reward', 'gift', 'Tukar Reward', 'Tukar saldo dengan sembako, token listrik, atau saldo e-money.', 'layanan-reward.jpg', 'object-cover object-top'],
                ['/berita', 'news', 'Edukasi & Berita', 'Panduan memilah sampah dan kabar kegiatan lingkungan dari DLH.', 'layanan-berita.jpg', 'object-contain p-2'],
            ] as [$href, $icon, $judul, $isi, $gambar, $fit])
                @php $adaGambar = file_exists(public_path('images/' . $gambar)); @endphp
                <a href="{{ $href }}" class="lift group flex w-[280px] shrink-0 snap-start flex-col rounded-xl border border-gray-200 bg-white p-6 sm:w-[310px]" data-reveal>
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-green-600 text-white ring-4 ring-green-50 transition duration-300 group-hover:scale-110 group-hover:rotate-6">
                        <x-ico :name="$icon" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-5 text-lg font-bold text-ink">{{ $judul }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $isi }}</p>

                    <div class="relative mt-6 h-44 overflow-hidden rounded-lg bg-white ring-1 ring-gray-200">
                        @if($adaGambar)
                            <img src="{{ asset('images/' . $gambar) }}" alt="{{ $judul }}" loading="lazy"
                                 class="h-full w-full {{ $fit }} transition duration-500 group-hover:scale-105">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-green-50 text-green-600/40"><x-ico :name="$icon" class="h-20 w-20" /></div>
                        @endif
                        <span class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-xs font-bold text-green-800 shadow">
                            Buka <x-ico name="arrow-right" class="h-3.5 w-3.5 transition group-hover:translate-x-1" />
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== CARA KERJA ==================== --}}
<section id="cara-kerja" class="relative overflow-hidden border-t border-gray-100 bg-white py-20 lg:py-28">
    <div class="container-page grid items-center gap-16 lg:grid-cols-2">
        <div>
            <div data-reveal>
                <p class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.2em] text-green-600">
                    <x-ico name="leaf" class="h-4 w-4" /> Cara Kerja
                </p>
                <h2 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight text-ink sm:text-4xl">Empat Langkah Menuju<br class="hidden sm:block"> Bumi yang Lebih Hijau</h2>
                <div class="mt-6 flex flex-wrap gap-3">
                    <span class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold shadow-sm"><x-ico name="check" class="h-4 w-4 text-green-600" /> Aman &amp; Transparan</span>
                    <span class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold shadow-sm"><x-ico name="check" class="h-4 w-4 text-green-600" /> Saldo Langsung Masuk</span>
                </div>
            </div>

            <ol class="relative mt-10 space-y-7">
                <div class="absolute bottom-5 left-5 top-5 w-px bg-gray-200" aria-hidden="true">
                    <div data-reveal="vline" class="h-full w-px bg-green-600"></div>
                </div>
                @foreach ([
                    ['Daftar akun', 'Isi nama, email, dan nomor WhatsApp. Cukup satu menit.'],
                    ['Pilah dan hitung', 'Pisahkan plastik, kertas, kaca, dan logam, lalu pakai kalkulator untuk estimasi.'],
                    ['Setor ke bank sampah', 'Tunjukkan kode tiket. Setelah ditimbang, saldo langsung masuk ke dompetmu.'],
                    ['Gunakan saldo', 'Belanja di marketplace atau tukar dengan reward kebutuhan pokok.'],
                ] as $i => [$judul, $isi])
                    <li class="group relative flex gap-5" data-reveal>
                        <span class="relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-green-300 bg-white text-sm font-bold text-green-800 transition duration-300 group-hover:scale-110 group-hover:border-green-600 group-hover:bg-green-600 group-hover:text-white">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="font-bold text-ink">{{ $judul }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-gray-600">{{ $isi }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>

        {{-- Bingkai bulat + lencana berputar --}}
        <div class="relative mx-auto w-full max-w-md" data-reveal="scale">
            <div class="absolute inset-3 rounded-full border-2 border-dashed border-ink/50"></div>
            @php $fotoCara = file_exists(public_path('images/cara-kerja.jpg')); @endphp
            <div class="group relative aspect-square overflow-hidden rounded-full bg-forest ring-8 ring-green-50">
                @if($fotoCara)
                    <img src="{{ asset('images/cara-kerja.jpg') }}" alt="Anak-anak dan warga memungut sampah bersama di taman" loading="lazy"
                         class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                @else
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_55%,rgba(34,197,94,.35),transparent_65%)]"></div>
                    <x-hero-sprout :slice="true" class="absolute inset-0 h-full w-full" />
                @endif
            </div>

            <div class="absolute -left-2 top-2 h-28 w-28 sm:h-32 sm:w-32">
                <div class="absolute inset-0 flex items-center justify-center rounded-full bg-green-600 shadow-lg">
                    <x-ico name="leaf" class="h-7 w-7 text-white" />
                </div>
                <svg viewBox="0 0 120 120" class="absolute inset-0 h-full w-full animate-[spin_16s_linear_infinite] text-white" aria-hidden="true">
                    <defs><path id="badgeCircle" d="M60 60 m-44 0 a44 44 0 1 1 88 0 a44 44 0 1 1 -88 0"/></defs>
                    <text fill="currentColor" font-size="11.5" font-weight="800" letter-spacing="3" font-family="Figtree, sans-serif">
                        <textPath href="#badgeCircle">JAGA BUMI • JAGA BONDOWOSO •</textPath>
                    </text>
                </svg>
            </div>
        </div>
    </div>
</section>

{{-- ==================== CTA ==================== --}}
<section class="bg-green-600 py-16 text-white">
    <div class="container-page flex flex-col items-start justify-between gap-8 md:flex-row md:items-center" data-reveal>
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Siap mengubah sampah jadi saldo?</h2>
            <p class="mt-2 text-green-50/90">Bergabung dengan warga Bondowoso yang sudah memilah sampahnya.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            @guest
                <a href="/register" class="group inline-flex items-center gap-2 rounded-md bg-white px-6 py-3.5 text-sm font-bold text-green-800 transition hover:-translate-y-0.5 hover:shadow-lg">Daftar Gratis <x-ico name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" /></a>
            @else
                <a href="/setor" class="group inline-flex items-center gap-2 rounded-md bg-white px-6 py-3.5 text-sm font-bold text-green-800 transition hover:-translate-y-0.5 hover:shadow-lg">Buat Tiket Setoran <x-ico name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" /></a>
            @endguest
            <a href="/peta" class="inline-flex items-center gap-2 rounded-md border border-white/60 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">Cari Bank Sampah</a>
        </div>
    </div>
</section>

<script>
    // Tombol panah slider layanan
    (function () {
        const rail = document.getElementById('svc-rail');
        if (!rail) return;
        document.querySelectorAll('[data-rail]').forEach(btn => {
            btn.addEventListener('click', () => rail.scrollBy({ left: Number(btn.dataset.rail) * 330, behavior: 'smooth' }));
        });
    })();
</script>

@endsection
