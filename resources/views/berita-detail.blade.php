@extends('layouts.main')

@section('title', $article->title)

@section('content')

<style>
    .article-body h2 { font-size: 1.5rem; font-weight: 700; color: #10231a; margin: 2rem 0 .75rem; line-height: 1.3; }
    .article-body h3 { font-size: 1.2rem; font-weight: 600; color: #10231a; margin: 1.5rem 0 .5rem; }
    .article-body p  { margin-bottom: 1.1rem; line-height: 1.8; color: #374151; font-size: 1.0625rem; }
    .article-body ul { list-style: disc; padding-left: 1.5rem; margin-bottom: 1.1rem; color: #374151; }
    .article-body ol { list-style: decimal; padding-left: 1.5rem; margin-bottom: 1.1rem; color: #374151; }
    .article-body li { margin-bottom: .4rem; line-height: 1.7; }
    .article-body a  { color: #15803d; text-decoration: underline; text-underline-offset: 2px; }
    .article-body strong { color: #10231a; font-weight: 700; }
    .article-body img { border-radius: .75rem; margin: 1.5rem 0; max-width: 100%; height: auto; }
    .article-body blockquote { border-left: 3px solid #86efac; padding-left: 1rem; color: #4b5563; margin: 1.5rem 0; }
</style>

<div class="container-page py-10">
    <div class="mx-auto max-w-3xl">

        <a href="/berita" class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-green-700">
            <x-ico name="arrow-left" class="h-4 w-4" /> Semua berita
        </a>

        <article class="mt-8" data-reveal>
            <header>
                <p class="text-sm text-gray-500">{{ $article->created_at->translatedFormat('d F Y') }}</p>
                <h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">{{ $article->title }}</h1>

                <div class="mt-6 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 text-sm font-bold text-green-800">
                        {{ strtoupper(substr($article->user->name, 0, 1)) }}
                    </span>
                    <div class="leading-tight">
                        <p class="text-sm font-semibold">{{ $article->user->name }}</p>
                        <p class="text-xs text-gray-500">{{ $article->user->role == 'admin_dlh' ? 'Admin Dinas Lingkungan Hidup' : 'Penulis Sirkular' }}</p>
                    </div>
                </div>
            </header>

            @if($article->image)
                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                     class="mt-8 aspect-[16/9] w-full rounded-xl border border-gray-200 object-cover">
            @endif

            <div class="article-body mt-8">
                {!! $article->content !!}
            </div>
        </article>

        <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-gray-200 pt-6">
            <p class="text-sm font-medium text-gray-600">Bagikan artikel ini</p>
            <div class="flex gap-2">
                <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . url('/berita/' . $article->slug)) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">WhatsApp</a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/berita/' . $article->slug)) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">Facebook</a>
            </div>
        </div>
    </div>
</div>

@endsection
