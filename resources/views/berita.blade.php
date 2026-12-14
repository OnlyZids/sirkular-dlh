@extends('layouts.main')

@section('title', 'Berita')

@section('content')
<x-page-header title="Edukasi & berita DLH" description="Informasi terbaru, panduan daur ulang, dan kegiatan lingkungan dari Dinas Lingkungan Hidup Kabupaten Bondowoso." />

<div class="container-page py-12">
    <div class="grid gap-x-6 gap-y-10 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($articles as $article)
            <a href="/berita/{{ $article->slug }}" class="group flex flex-col" data-reveal>
                <div class="aspect-[16/10] overflow-hidden rounded-xl border border-gray-200 bg-gray-100">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" loading="lazy"
                             class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                    @else
                        <div class="flex h-full w-full items-center justify-center text-gray-300"><x-ico name="news" class="h-10 w-10" /></div>
                    @endif
                </div>

                <div class="mt-4 flex flex-1 flex-col">
                    <p class="text-xs text-gray-500">{{ $article->created_at->format('d M Y') }} &middot; {{ $article->user->name }}</p>
                    <h2 class="mt-2 text-lg font-semibold leading-snug text-ink group-hover:text-green-700">{{ $article->title }}</h2>
                    <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-gray-600">
                        {{ Str::limit(strip_tags($article->content), 130) }}
                    </p>
                    <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-green-700">
                        Baca selengkapnya <x-ico name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-0.5" />
                    </span>
                </div>
            </a>
        @empty
            <div class="card col-span-full border-dashed px-6 py-16 text-center">
                <x-ico name="inbox" class="mx-auto h-10 w-10 text-gray-300" />
                <h3 class="mt-4 font-semibold">Belum ada berita</h3>
                <p class="mt-1 text-sm text-gray-500">Admin DLH belum menerbitkan artikel atau pengumuman.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
