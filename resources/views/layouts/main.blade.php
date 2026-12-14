<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>document.documentElement.classList.add('js')</script>
    <title>@yield('title', 'Sirkular DLH') · Sirkular DLH Bondowoso</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: { ink: '#10231a', forest: '#0f2a1c' }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Komponen UI bersama: dipakai semua halaman supaya tampilannya konsisten --}}
    <style type="text/tailwindcss">
        @layer components {
            .container-page { @apply mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8; }

            .label { @apply mb-1.5 block text-sm font-medium text-gray-700; }
            .field {
                @apply block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-ink
                       placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20;
            }
            .field-error { @apply mt-1.5 text-xs text-red-600; }

            .btn {
                @apply inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition
                       focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600
                       disabled:cursor-not-allowed disabled:opacity-50;
            }
            .btn-primary { @apply bg-green-700 text-white hover:-translate-y-px hover:bg-green-800 hover:shadow-md active:translate-y-0; }
            .btn-secondary { @apply border border-gray-300 bg-white text-gray-800 hover:border-gray-400 hover:bg-gray-50 active:scale-[.98]; }
            .btn-danger { @apply border border-red-200 bg-white text-red-700 hover:bg-red-50; }
            .btn-sm { @apply px-3 py-1.5 text-xs; }

            .card { @apply rounded-xl border border-gray-200 bg-white; }
            .lift { @apply transition duration-300 hover:-translate-y-1 hover:border-green-300 hover:shadow-[0_14px_32px_-14px_rgba(21,128,61,.35)]; }
            .chip { @apply inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset; }
        }
    </style>

    <style>
        /* ===== Motion ===== */
        html.js [data-reveal] { opacity: 0; transform: translate3d(0,18px,0); transition: opacity .7s cubic-bezier(.2,.7,.2,1), transform .7s cubic-bezier(.2,.7,.2,1); transition-delay: var(--d, 0ms); will-change: opacity, transform; }
        html.js [data-reveal="left"]  { transform: translate3d(-28px,0,0); }
        html.js [data-reveal="right"] { transform: translate3d(28px,0,0); }
        html.js [data-reveal="scale"] { transform: scale(.96); }
        html.js [data-reveal="fade"]  { transform: none; }
        html.js [data-reveal="line"]  { opacity: 1; transform: scaleX(0); transform-origin: left; transition: transform 1.4s cubic-bezier(.65,0,.35,1) .2s; }
        html.js [data-reveal="vline"] { opacity: 1; transform: scaleY(0); transform-origin: top; transition: transform 1.4s cubic-bezier(.65,0,.35,1) .2s; }
        html.js [data-reveal].is-in   { opacity: 1; transform: none; }

        html.js [data-split] { visibility: hidden; }
        html.js [data-split].split-ready { visibility: visible; }
        .w-mask { display: inline-block; overflow: hidden; padding-bottom: .14em; margin-bottom: -.14em; vertical-align: top; }
        .w-in { display: inline-block; transform: translateY(115%); animation: wordUp .85s cubic-bezier(.2,.7,.2,1) forwards; animation-delay: calc(var(--i) * 70ms + 120ms); }
        @keyframes wordUp { to { transform: translateY(0); } }

        @keyframes ring { 0% { transform: scale(.35); opacity: .55; } 100% { transform: scale(1.5); opacity: 0; } }
        .ring { animation: ring 7s ease-out infinite; }

        @keyframes marquee { to { transform: translateX(-50%); } }
        .marquee-track { width: max-content; animation: marquee 34s linear infinite; }
        .marquee:hover .marquee-track { animation-play-state: paused; }

        #scroll-progress { transform: scaleX(0); transform-origin: left; }
        header.is-scrolled { box-shadow: 0 1px 14px rgba(16,35,26,.07); }

        /* Pill navbar: label menyusut saat di-scroll, melebar lagi saat hover/fokus */
        .pill .nav-label {
            display: inline-block; overflow: hidden; white-space: nowrap; vertical-align: middle;
            max-width: 10rem; margin-left: .5rem; opacity: 1;
            transition: max-width .4s cubic-bezier(.2,.7,.2,1), margin .4s cubic-bezier(.2,.7,.2,1), opacity .25s ease .08s;
        }
        .pill.is-compact:not(:hover):not(:focus-within) .nav-label {
            max-width: 0; margin-left: 0; opacity: 0; transition-delay: 0s;
        }
        .pill { transition: box-shadow .3s ease, background-color .3s ease; }
        .pill.is-compact:not(:hover):not(:focus-within) { background-color: rgba(255,255,255,.92); }

        @media (prefers-reduced-motion: reduce) {
            html.js [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
            .w-in { animation: none !important; transform: none !important; }
            .ring, .marquee-track { animation: none !important; }
            html { scroll-behavior: auto !important; }
        }
    </style>
</head>

@php
    $navItems = [
        ['/',            'Beranda',     'home',       request()->is('/')],
        ['/kalkulator',  'Kalkulator',  'calculator', request()->is('kalkulator*')],
        ['/marketplace', 'Marketplace', 'bag',        request()->is('marketplace*', 'produk*', 'checkout*')],
        ['/peta',        'Peta',        'pin',        request()->is('peta*')],
        ['/berita',      'Berita',      'news',       request()->is('berita*')],
        ['/reward',      'Reward',      'gift',       request()->is('reward*')],
    ];

    // Bottom tab bar mobile: maksimal 5 item
    $tabItems = [
        ['/',            'Beranda',     'home',       request()->is('/')],
        ['/kalkulator',  'Kalkulator',  'calculator', request()->is('kalkulator*')],
        ['/marketplace', 'Marketplace', 'bag',        request()->is('marketplace*', 'produk*', 'checkout*')],
        ['/peta',        'Peta',        'pin',        request()->is('peta*')],
        auth()->check()
            ? ['/profil', 'Profil', 'user',  request()->is('profil*', 'setor*', 'reward*')]
            : ['/login',  'Masuk',  'login', request()->is('login', 'register')],
    ];
@endphp

<body class="flex min-h-screen flex-col bg-white font-sans text-ink antialiased">
    <div id="scroll-progress" class="pointer-events-none fixed inset-x-0 top-0 z-[70] h-0.5 bg-green-600"></div>

    {{-- ===================== NAVBAR DESKTOP: floating pill ===================== --}}
    <div class="pointer-events-none fixed inset-x-0 top-4 z-50 hidden justify-center px-4 lg:flex">
        <header id="site-header" class="pill pointer-events-auto flex w-max max-w-full items-center gap-1 rounded-full border border-gray-200/80 bg-white/85 p-1.5 shadow-lg shadow-black/5 backdrop-blur-md">

            <a href="/" class="flex items-center rounded-full py-0.5 pl-0.5 pr-2" aria-label="Sirkular DLH">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-green-700 text-white"><x-ico name="leaf" class="h-5 w-5" /></span>
                <span class="hidden xl:block"><span class="nav-label text-[15px] font-bold tracking-tight">Sirkular DLH</span></span>
            </a>

            <span class="mx-1 h-6 w-px bg-gray-200" aria-hidden="true"></span>

            <nav class="flex items-center gap-0.5" aria-label="Navigasi utama">
                @foreach($navItems as [$href, $label, $icon, $active])
                    <a href="{{ $href }}" title="{{ $label }}" aria-label="{{ $label }}"
                       @if($active) aria-current="page" @endif
                       class="flex items-center rounded-full px-3 py-2 text-sm font-medium transition-colors {{ $active ? 'bg-green-50 text-green-800' : 'text-gray-600 hover:bg-gray-100 hover:text-ink' }}">
                        <x-ico :name="$icon" class="h-[18px] w-[18px] shrink-0" />
                        <span class="nav-label">{{ $label }}</span>
                    </a>
                @endforeach
            </nav>

            <span class="mx-1 h-6 w-px bg-gray-200" aria-hidden="true"></span>

            @auth
                <a href="/profil" title="Profil" class="flex items-center rounded-full py-1 pl-1 pr-2 transition-colors hover:bg-gray-100">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100 text-xs font-bold text-green-800">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="hidden xl:block">
                        <span class="nav-label text-left leading-tight">
                            <span class="block max-w-[110px] truncate text-sm font-semibold">{{ auth()->user()->name }}</span>
                            <span class="block text-xs text-gray-500">Rp {{ number_format(auth()->user()->wallet_balance ?? 0, 0, ',', '.') }}</span>
                        </span>
                    </span>
                </a>
                <a href="/setor" title="Setor sampah" class="flex items-center rounded-full bg-green-700 px-3.5 py-2 text-sm font-semibold text-white transition-colors hover:bg-green-800">
                    <x-ico name="plus" class="h-[18px] w-[18px] shrink-0" />
                    <span class="nav-label">Setor</span>
                </a>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" title="Keluar" aria-label="Keluar" class="flex items-center rounded-full px-3 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-ink">
                        <x-ico name="logout" class="h-[18px] w-[18px] shrink-0" />
                        <span class="nav-label">Keluar</span>
                    </button>
                </form>
            @else
                <a href="/login" title="Masuk" class="flex items-center rounded-full px-3 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-ink">
                    <x-ico name="login" class="h-[18px] w-[18px] shrink-0" />
                    <span class="nav-label">Masuk</span>
                </a>
                <a href="/register" title="Daftar" class="flex items-center rounded-full bg-green-700 px-3.5 py-2 text-sm font-semibold text-white transition-colors hover:bg-green-800">
                    <x-ico name="user" class="h-[18px] w-[18px] shrink-0" />
                    <span class="nav-label">Daftar</span>
                </a>
            @endauth
        </header>
    </div>

    {{-- ===================== TOP BAR MOBILE ===================== --}}
    <div class="border-b border-gray-100 bg-white lg:hidden">
        <div class="flex h-14 items-center justify-between px-4">
            <a href="/" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-green-700 text-white"><x-ico name="leaf" class="h-[18px] w-[18px]" /></span>
                <span class="text-[15px] font-bold tracking-tight">Sirkular DLH</span>
            </a>
            <div class="flex items-center gap-1.5">
                <a href="/berita" class="rounded-full p-2 text-gray-600 hover:bg-gray-100" aria-label="Berita"><x-ico name="news" class="h-5 w-5" /></a>
                @auth
                    <a href="/setor" class="btn btn-primary btn-sm">Setor</a>
                @else
                    <a href="/register" class="btn btn-primary btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- ===================== BOTTOM TAB BAR MOBILE ===================== --}}
    <nav class="fixed inset-x-0 bottom-0 z-50 border-t border-gray-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur lg:hidden" aria-label="Navigasi bawah">
        <ul class="grid grid-cols-5">
            @foreach($tabItems as [$href, $label, $icon, $active])
                <li>
                    <a href="{{ $href }}" @if($active) aria-current="page" @endif
                       class="group flex flex-col items-center gap-0.5 pb-2 pt-2 text-[11px] font-medium transition-colors {{ $active ? 'text-green-800' : 'text-gray-500' }}">
                        <span class="flex h-7 w-14 items-center justify-center rounded-full transition-all duration-300 {{ $active ? 'bg-green-100' : 'group-active:bg-gray-100' }}">
                            <x-ico :name="$icon" class="h-5 w-5" />
                        </span>
                        <span class="max-w-full truncate px-1">{{ $label }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- ===================== MAIN ===================== --}}
    <main class="flex-grow pb-20 lg:pb-0 lg:pt-24">
        @if(session('success') || session('error'))
            <div class="pointer-events-none fixed inset-x-4 top-4 z-[80] flex flex-col gap-2 lg:inset-x-auto lg:right-6 lg:top-24 lg:w-96">
                @if(session('success'))
                    <div role="alert" class="pointer-events-auto flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900 shadow-lg">
                        <x-ico name="check" class="mt-0.5 h-4 w-4 shrink-0 text-green-700" />
                        <span class="flex-1 font-medium">{{ session('success') }}</span>
                        <button type="button" onclick="this.closest('[role=alert]').remove()" class="text-green-700 hover:text-green-900" aria-label="Tutup"><x-ico name="x" class="h-4 w-4" /></button>
                    </div>
                @endif
                @if(session('error'))
                    <div role="alert" class="pointer-events-auto flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 shadow-lg">
                        <x-ico name="alert" class="mt-0.5 h-4 w-4 shrink-0 text-red-700" />
                        <span class="flex-1 font-medium">{{ session('error') }}</span>
                        <button type="button" onclick="this.closest('[role=alert]').remove()" class="text-red-700 hover:text-red-900" aria-label="Tutup"><x-ico name="x" class="h-4 w-4" /></button>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="mt-20 bg-forest text-green-50">
        <div class="container-page pb-24 pt-14 lg:pb-14">
            <div class="grid gap-10 md:grid-cols-12">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-600 text-white"><x-ico name="leaf" class="h-5 w-5" /></span>
                        <span class="text-base font-bold">Sirkular DLH</span>
                    </div>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-green-100/70">
                        Platform pengelolaan sampah digital dari Dinas Lingkungan Hidup Kabupaten Bondowoso untuk mendorong ekonomi sirkular.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <h4 class="text-sm font-semibold text-white">Menu</h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-green-100/70">
                        <li><a class="hover:text-white" href="/kalkulator">Kalkulator</a></li>
                        <li><a class="hover:text-white" href="/marketplace">Marketplace</a></li>
                        <li><a class="hover:text-white" href="/peta">Peta bank sampah</a></li>
                        <li><a class="hover:text-white" href="/berita">Berita</a></li>
                        <li><a class="hover:text-white" href="/setor">Setor sampah</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h4 class="text-sm font-semibold text-white">Hubungi kami</h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-green-100/70">
                        <li>Jl. Mas Argo No.1, Bondowoso, Jawa Timur</li>
                        <li>(0332) 421 570</li>
                        <li>dlh&#64;bondowosokab.go.id</li>
                    </ul>
                </div>

                <div class="md:col-span-2">
                    <h4 class="text-sm font-semibold text-white">Media sosial</h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-green-100/70">
                        <li><a class="hover:text-white" href="https://www.instagram.com/dlh_bondowoso/" target="_blank" rel="noopener">Instagram</a></li>
                        <li><a class="hover:text-white" href="https://facebook.com/dlhbondowoso" target="_blank" rel="noopener">Facebook</a></li>
                        <li><a class="hover:text-white" href="https://www.youtube.com/@DLH_Bondowoso" target="_blank" rel="noopener">YouTube</a></li>
                        <li><a class="hover:text-white" href="https://www.tiktok.com/@dlh_bondowoso" target="_blank" rel="noopener">TikTok</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 border-t border-white/10 pt-6 text-xs text-green-100/50">
                &copy; {{ date('Y') }} Dinas Lingkungan Hidup Kabupaten Bondowoso.
            </div>
        </div>
    </footer>

    {{-- ===================== CHATBOT ===================== --}}
    <div id="chatbot-container" class="fixed bottom-24 right-4 z-50 flex flex-col items-end lg:bottom-5 lg:right-5">
        <div id="chat-window" class="mb-3 hidden w-[calc(100vw-2.5rem)] max-w-sm flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                <div>
                    <h3 class="text-sm font-semibold">SirkularBot</h3>
                    <p class="text-xs text-gray-500">Asisten DLH Bondowoso</p>
                </div>
                <button type="button" onclick="toggleChat()" class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100" aria-label="Tutup chat">
                    <x-ico name="x" class="h-4 w-4" />
                </button>
            </div>

            <div id="chat-messages" class="flex h-80 flex-col gap-3 overflow-y-auto bg-gray-50 p-4 text-sm">
                <div class="flex items-start">
                    <div class="max-w-[85%] rounded-xl rounded-tl-sm border border-gray-200 bg-white px-3 py-2 text-gray-700">
                        Halo! Ada yang bisa dibantu soal bank sampah atau kerajinan daur ulang?
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 border-t border-gray-200 bg-white p-3">
                <input type="text" id="chat-input" placeholder="Ketik pesan..." class="field" onkeypress="handleEnter(event)" autocomplete="off">
                <button type="button" onclick="sendMessage()" id="send-btn" class="btn btn-primary shrink-0 !px-3" aria-label="Kirim pesan">
                    <x-ico name="send" class="h-4 w-4" />
                </button>
            </div>
        </div>

        <button type="button" onclick="toggleChat()" id="chat-toggle-btn" class="flex h-12 w-12 items-center justify-center rounded-full bg-green-700 text-white shadow-lg transition hover:bg-green-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600" aria-label="Buka chat">
            <x-ico name="chat" class="h-6 w-6" />
        </button>
    </div>

    <script>
        // ----- Chatbot -----
        const chatWindow = document.getElementById('chat-window');
        const chatMessages = document.getElementById('chat-messages');
        const chatInput = document.getElementById('chat-input');
        const sendBtn = document.getElementById('send-btn');
        const sendIcon = sendBtn.innerHTML;

        function toggleChat() {
            chatWindow.classList.toggle('hidden');
            chatWindow.classList.toggle('flex');
            if (!chatWindow.classList.contains('hidden')) chatInput.focus();
        }

        function handleEnter(e) {
            if (e.key === 'Enter') sendMessage();
        }

        async function sendMessage() {
            const message = chatInput.value.trim();
            if (!message) return;

            appendMessage(message, 'user');
            chatInput.value = '';
            chatInput.disabled = true;
            sendBtn.disabled = true;
            sendBtn.textContent = '...';

            try {
                const response = await fetch('/chatbot/ask', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ message: message })
                });
                const data = await response.json();
                appendMessage(data.reply, 'bot');
            } catch (error) {
                appendMessage('Maaf, koneksi sedang bermasalah. Coba lagi sebentar.', 'bot');
            } finally {
                chatInput.disabled = false;
                sendBtn.disabled = false;
                sendBtn.innerHTML = sendIcon;
                chatInput.focus();
            }
        }

        function appendMessage(text, sender) {
            const row = document.createElement('div');
            row.className = 'flex items-start ' + (sender === 'user' ? 'justify-end' : '');

            const bubble = document.createElement('div');
            bubble.className = sender === 'user'
                ? 'max-w-[85%] rounded-xl rounded-tr-sm bg-green-700 px-3 py-2 text-white'
                : 'max-w-[85%] rounded-xl rounded-tl-sm border border-gray-200 bg-white px-3 py-2 text-gray-700';
            bubble.innerText = text;

            row.appendChild(bubble);
            chatMessages.appendChild(row);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }


        // ----- Flash message hilang otomatis -----
        document.querySelectorAll('[role="alert"]').forEach(el => {
            setTimeout(() => {
                el.style.transition = 'opacity .4s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 400);
            }, 6000);
        });
    </script>

    <script>
        // ===== Motion: reveal, split headline, count-up, progress, tilt =====
        (function () {
            try {
                const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;

                // Judul dipecah per kata
                document.querySelectorAll('[data-split]').forEach(el => {
                    const text = el.textContent.trim();
                    el.setAttribute('aria-label', text);
                    el.textContent = '';
                    text.split(/\s+/).forEach((w, i) => {
                        const mask = document.createElement('span');
                        mask.className = 'w-mask';
                        mask.setAttribute('aria-hidden', 'true');
                        const inner = document.createElement('span');
                        inner.className = 'w-in';
                        inner.style.setProperty('--i', i);
                        inner.textContent = w;
                        mask.appendChild(inner);
                        el.appendChild(mask);
                        el.appendChild(document.createTextNode(' '));
                    });
                    el.classList.add('split-ready');
                });

                // Muncul saat di-scroll (bertahap per batch)
                const items = [...document.querySelectorAll('[data-reveal]')];
                if (reduced || !('IntersectionObserver' in window)) {
                    items.forEach(el => el.removeAttribute('data-reveal'));
                } else {
                    const io = new IntersectionObserver(entries => {
                        const visible = entries.filter(e => e.isIntersecting).sort((a, b) =>
                            a.boundingClientRect.top - b.boundingClientRect.top || a.boundingClientRect.left - b.boundingClientRect.left);
                        visible.forEach((entry, i) => {
                            const el = entry.target;
                            io.unobserve(el);
                            const d = el.dataset.delay !== undefined ? +el.dataset.delay : Math.min(i, 8) * 70;
                            el.style.setProperty('--d', d + 'ms');
                            requestAnimationFrame(() => el.classList.add('is-in'));
                            // Setelah selesai, lepas atribut agar hover/transition bawaan elemen normal lagi
                            setTimeout(() => { el.removeAttribute('data-reveal'); el.style.removeProperty('--d'); el.classList.remove('is-in'); }, d + 1800);
                        });
                    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
                    items.forEach(el => io.observe(el));
                }

                // Angka bergeser mulus (dipakai juga oleh kalkulator & checkout)
                window.tweenNumber = function (el, to, format, dur) {
                    dur = dur || 700;
                    const from = el._cur ?? 0;
                    if (reduced || from === to) { el._cur = to; el.textContent = format(to); return; }
                    const start = performance.now();
                    cancelAnimationFrame(el._raf);
                    (function step(now) {
                        const p = Math.min((now - start) / dur, 1);
                        const v = from + (to - from) * (1 - Math.pow(1 - p, 3));
                        el._cur = v;
                        el.textContent = format(v);
                        if (p < 1) el._raf = requestAnimationFrame(step); else { el._cur = to; el.textContent = format(to); }
                    })(start);
                };

                // Count-up untuk [data-count]
                const fmt = (n, el) => (el.dataset.prefix || '') + n.toLocaleString('id-ID', {
                    minimumFractionDigits: +el.dataset.decimals || 0, maximumFractionDigits: +el.dataset.decimals || 0
                }) + (el.dataset.suffix || '');
                const counters = document.querySelectorAll('[data-count]');
                if ('IntersectionObserver' in window && !reduced) {
                    const cio = new IntersectionObserver(entries => entries.forEach(e => {
                        if (!e.isIntersecting) return;
                        cio.unobserve(e.target);
                        tweenNumber(e.target, parseFloat(e.target.dataset.count) || 0, n => fmt(n, e.target), 1100);
                    }), { threshold: 0.4 });
                    counters.forEach(el => { el._cur = 0; el.textContent = fmt(0, el); cio.observe(el); });
                }

                // Progress bar scroll + bayangan navbar
                const bar = document.getElementById('scroll-progress');
                const header = document.getElementById('site-header');
                let ticking = false;
                function onScroll() {
                    const h = document.documentElement;
                    const max = h.scrollHeight - h.clientHeight;
                    bar.style.transform = 'scaleX(' + (max > 0 ? h.scrollTop / max : 0) + ')';
                    if (header) header.classList.toggle('is-compact', h.scrollTop > 60);
                    ticking = false;
                }
                addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
                onScroll();

                // Tilt mengikuti kursor
                if (!reduced && matchMedia('(pointer: fine)').matches) {
                    document.querySelectorAll('[data-tilt]').forEach(el => {
                        el.addEventListener('mousemove', e => {
                            const r = el.getBoundingClientRect();
                            const x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
                            el.style.transition = 'transform .12s ease-out';
                            el.style.transform = `perspective(900px) rotateY(${x * 6}deg) rotateX(${-y * 6}deg)`;
                        });
                        el.addEventListener('mouseleave', () => { el.style.transition = 'transform .6s cubic-bezier(.2,.7,.2,1)'; el.style.transform = ''; });
                    });
                }
            } catch (err) {
                // Jika ada error, tampilkan semua konten apa adanya
                document.querySelectorAll('[data-reveal]').forEach(el => el.removeAttribute('data-reveal'));
                document.querySelectorAll('[data-split]').forEach(el => el.classList.add('split-ready'));
            }
        })();
    </script>
</body>
</html>
