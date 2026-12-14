{{-- Ilustrasi hero: tunas tumbuh dari tanah dengan cahaya hijau. Animasi lembut, aman untuk "kurangi gerakan". --}}
@props(['slice' => false])
<svg {{ $attributes->merge(['class' => 'h-auto w-full']) }} viewBox="0 0 700 640" xmlns="http://www.w3.org/2000/svg"
     preserveAspectRatio="{{ $slice ? 'xMidYMax slice' : 'xMidYMax meet' }}" role="img" aria-label="Ilustrasi tunas tanaman tumbuh dari tanah">
    <style>
        .sp-r  { transform-origin: 368px 292px; animation: spSwayA 7s ease-in-out infinite; }
        .sp-l  { transform-origin: 362px 332px; animation: spSwayB 8s ease-in-out infinite; }
        .sp-t  { transform-origin: 420px 172px; animation: spSwayA 6s ease-in-out infinite; }
        .sp-glow { animation: spPulse 6s ease-in-out infinite; transform-origin: 380px 300px; }
        .sp-p  { animation: spRise 9s ease-in infinite; opacity: 0; }
        @keyframes spSwayA { 0%,100% { transform: rotate(-2.2deg); } 50% { transform: rotate(2.2deg); } }
        @keyframes spSwayB { 0%,100% { transform: rotate(2deg); } 50% { transform: rotate(-2deg); } }
        @keyframes spPulse { 0%,100% { opacity: .75; transform: scale(1); } 50% { opacity: 1; transform: scale(1.06); } }
        @keyframes spRise { 0% { transform: translateY(0); opacity: 0; } 15% { opacity: .9; } 100% { transform: translateY(-190px); opacity: 0; } }
        @media (prefers-reduced-motion: reduce) { .sp-r, .sp-l, .sp-t, .sp-glow, .sp-p { animation: none; } .sp-p { opacity: .5; } }
    </style>

    <defs>
        <radialGradient id="spGlow" cx="50%" cy="50%" r="50%">
            <stop offset="0" stop-color="#4ade80" stop-opacity=".55"/>
            <stop offset=".55" stop-color="#16a34a" stop-opacity=".18"/>
            <stop offset="1" stop-color="#16a34a" stop-opacity="0"/>
        </radialGradient>
        <linearGradient id="spLeafA" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#d9f99d"/>
            <stop offset=".45" stop-color="#4ade80"/>
            <stop offset="1" stop-color="#15803d"/>
        </linearGradient>
        <linearGradient id="spLeafB" x1="1" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#bef264"/>
            <stop offset=".5" stop-color="#22c55e"/>
            <stop offset="1" stop-color="#166534"/>
        </linearGradient>
        <linearGradient id="spLeafYoung" x1="0" y1="1" x2="1" y2="0">
            <stop offset="0" stop-color="#4ade80"/>
            <stop offset="1" stop-color="#ecfccb"/>
        </linearGradient>
        <linearGradient id="spStem" x1="0" y1="1" x2="0" y2="0">
            <stop offset="0" stop-color="#166534"/>
            <stop offset="1" stop-color="#86efac"/>
        </linearGradient>
        <linearGradient id="spSoil" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#4a2f1b"/>
            <stop offset="1" stop-color="#1a0f08"/>
        </linearGradient>
        <filter id="spBlur" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="14"/></filter>
        <filter id="spBlurS" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="5"/></filter>
    </defs>

    {{-- Cahaya & bokeh --}}
    <circle class="sp-glow" cx="380" cy="300" r="290" fill="url(#spGlow)"/>
    <g filter="url(#spBlur)" fill="#4ade80">
        <circle cx="110" cy="150" r="46" opacity=".22"/>
        <circle cx="610" cy="110" r="58" opacity=".18"/>
        <circle cx="560" cy="360" r="34" opacity=".2"/>
        <circle cx="170" cy="420" r="40" opacity=".16"/>
    </g>
    <g filter="url(#spBlurS)" fill="#bbf7d0">
        <circle cx="250" cy="90" r="10" opacity=".5"/>
        <circle cx="520" cy="240" r="8" opacity=".45"/>
        <circle cx="90" cy="300" r="7" opacity=".4"/>
    </g>

    {{-- Partikel naik --}}
    <g fill="#bbf7d0">
        <circle class="sp-p" cx="300" cy="470" r="3" style="animation-delay:0s"/>
        <circle class="sp-p" cx="420" cy="480" r="2.5" style="animation-delay:1.6s"/>
        <circle class="sp-p" cx="480" cy="465" r="3.5" style="animation-delay:3.1s"/>
        <circle class="sp-p" cx="250" cy="485" r="2" style="animation-delay:4.4s"/>
        <circle class="sp-p" cx="360" cy="470" r="3" style="animation-delay:5.8s"/>
        <circle class="sp-p" cx="520" cy="490" r="2" style="animation-delay:7.2s"/>
    </g>

    {{-- Batang --}}
    <path d="M350 505 C346 430 352 360 362 300 C372 240 392 200 420 170" fill="none" stroke="url(#spStem)" stroke-width="9" stroke-linecap="round"/>

    {{-- Daun kiri --}}
    <g class="sp-l">
        <path d="M362 332 C310 290 210 270 110 300 C140 380 250 400 362 332 Z" fill="url(#spLeafB)"/>
        <path d="M362 332 C290 322 190 318 118 302" fill="none" stroke="#ecfccb" stroke-opacity=".45" stroke-width="2.5" stroke-linecap="round"/>
        <path d="M150 312 C215 296 280 306 330 326" fill="none" stroke="#fff" stroke-opacity=".16" stroke-width="6" stroke-linecap="round"/>
    </g>

    {{-- Daun kanan --}}
    <g class="sp-r">
        <path d="M368 292 C420 230 520 190 610 205 C585 285 480 330 368 292 Z" fill="url(#spLeafA)"/>
        <path d="M368 292 C450 262 540 232 600 208" fill="none" stroke="#fff" stroke-opacity=".4" stroke-width="2.5" stroke-linecap="round"/>
        <path d="M410 262 C470 236 530 222 575 220" fill="none" stroke="#fff" stroke-opacity=".18" stroke-width="7" stroke-linecap="round"/>
    </g>

    {{-- Daun muda di pucuk --}}
    <g class="sp-t">
        <path d="M420 172 C400 130 360 100 320 102 C322 150 360 185 420 172 Z" fill="url(#spLeafYoung)"/>
        <path d="M420 172 C386 150 352 124 328 108" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="2" stroke-linecap="round"/>
        <path d="M424 168 C440 120 480 92 520 92 C524 140 484 178 424 168 Z" fill="url(#spLeafYoung)"/>
        <path d="M424 168 C456 142 488 112 514 96" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="2" stroke-linecap="round"/>
    </g>

    {{-- Tanah --}}
    <path d="M30 640 C30 560 160 500 300 492 C360 489 420 489 480 494 C610 504 676 560 676 640 Z" fill="url(#spSoil)"/>
    <path d="M110 548 C220 506 330 498 440 500 C520 503 590 520 646 552" fill="none" stroke="#f5c28a" stroke-opacity=".16" stroke-width="3" stroke-linecap="round"/>
    <g fill="#f5c28a" opacity=".22">
        <circle cx="190" cy="548" r="2.5"/><circle cx="262" cy="522" r="2"/><circle cx="318" cy="540" r="3"/><circle cx="402" cy="528" r="2.2"/>
        <circle cx="468" cy="540" r="2.6"/><circle cx="540" cy="556" r="2"/><circle cx="236" cy="580" r="3"/><circle cx="352" cy="572" r="2.4"/>
        <circle cx="440" cy="590" r="3"/><circle cx="520" cy="600" r="2.2"/><circle cx="150" cy="598" r="2.6"/><circle cx="600" cy="604" r="2"/>
    </g>
    <g fill="#000" opacity=".28">
        <circle cx="210" cy="530" r="4"/><circle cx="290" cy="558" r="5"/><circle cx="380" cy="545" r="3.5"/><circle cx="500" cy="524" r="4.5"/>
        <circle cx="270" cy="604" r="5"/><circle cx="410" cy="608" r="4"/><circle cx="560" cy="580" r="4.5"/>
    </g>
    {{-- Rumput kecil di pangkal --}}
    <g fill="none" stroke="#22c55e" stroke-width="3" stroke-linecap="round">
        <path d="M322 498 C320 484 316 476 310 470"/><path d="M332 496 C334 482 340 474 346 470"/>
        <path d="M382 497 C384 486 390 480 396 476"/><path d="M394 498 C400 490 408 488 414 488"/>
    </g>
</svg>
