{{-- Ilustrasi hero: warga membuang botol ke tempat sampah. Animasi loop 6 detik. --}}
<svg {{ $attributes->merge(['class' => 'h-auto w-full']) }} viewBox="0 0 520 440" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi warga membuang sampah ke dalam tempat sampah">
    <style>
        .art-arm { transform-origin: 205px 190px; transform: rotate(100deg); animation: artArm 6s cubic-bezier(.45,0,.25,1) infinite; }
        .art-hand-item { animation: artHandItem 6s steps(1, end) infinite; }
        .art-fly { opacity: 0; animation: artFly 6s linear infinite; }
        .art-lid { transform-origin: 358px 262px; animation: artLid 6s ease-in-out infinite; }
        .art-bin { animation: artBin 6s ease-out infinite; }
        .art-pop { opacity: 0; transform-origin: 410px 206px; animation: artPop 6s ease-out infinite; }
        .art-cloud  { animation: artCloud 18s ease-in-out infinite alternate; }
        .art-cloud2 { animation: artCloud 24s ease-in-out infinite alternate-reverse; }

        @keyframes artArm { 0%,6% { transform: rotate(100deg); } 14% { transform: rotate(-40deg); } 24% { transform: rotate(14deg); } 40%,100% { transform: rotate(100deg); } }
        @keyframes artHandItem { 0% { opacity: 1; } 24% { opacity: 0; } 98% { opacity: 1; } }
        @keyframes artFly {
            0%,23% { opacity: 0; transform: translate(0px,0px) rotate(0deg); }
            24%    { opacity: 1; transform: translate(0px,0px) rotate(0deg); }
            32%    { transform: translate(46px,-34px) rotate(90deg); }
            40%    { transform: translate(88px,-16px) rotate(190deg); }
            47%    { transform: translate(112px,70px) rotate(290deg); }
            51%    { opacity: 1; transform: translate(123px,126px) rotate(340deg); }
            52%,100% { opacity: 0; transform: translate(123px,126px) rotate(340deg); }
        }
        @keyframes artLid { 0%,34% { transform: rotate(0deg); } 40%,56% { transform: rotate(-26deg); } 64%,100% { transform: rotate(0deg); } }
        @keyframes artBin { 0%,50% { transform: translateY(0); } 53% { transform: translateY(3px); } 57%,100% { transform: translateY(0); } }
        @keyframes artPop { 0%,50% { opacity: 0; transform: scale(.4); } 56% { opacity: 1; transform: scale(1.12); } 60% { transform: scale(1); } 78% { opacity: 1; } 88%,100% { opacity: 0; transform: scale(1); } }
        @keyframes artCloud { to { transform: translateX(28px); } }

        @media (prefers-reduced-motion: reduce) {
            .art-arm, .art-hand-item, .art-fly, .art-lid, .art-bin, .art-pop, .art-cloud, .art-cloud2 { animation: none; }
        }
    </style>

    <defs>
        <g id="artBottle">
            <rect x="-6" y="-12" width="12" height="26" rx="4" fill="#7dd3fc"/>
            <rect x="-6" y="-2" width="12" height="7" fill="#fff" opacity=".7"/>
            <rect x="-3.5" y="-18" width="7" height="7" rx="2" fill="#0f2a1c"/>
        </g>
    </defs>

    {{-- Latar --}}
    <rect width="520" height="440" fill="#ecfdf3"/>
    <circle cx="420" cy="92" r="50" fill="#d1fae5"/>
    <g class="art-cloud" fill="#fff" opacity=".9"><ellipse cx="110" cy="76" rx="44" ry="14"/><ellipse cx="140" cy="66" rx="30" ry="14"/></g>
    <g class="art-cloud2" fill="#fff" opacity=".8"><ellipse cx="300" cy="50" rx="36" ry="11"/><ellipse cx="322" cy="43" rx="22" ry="10"/></g>
    <path d="M0 352 Q120 306 250 340 T520 330 V440 H0Z" fill="#c6f0d5"/>

    {{-- Pohon --}}
    <rect x="62" y="262" width="14" height="140" rx="4" fill="#14532d"/>
    <circle cx="69" cy="246" r="44" fill="#22c55e"/>
    <circle cx="38" cy="278" r="30" fill="#16a34a"/>
    <circle cx="100" cy="280" r="32" fill="#16a34a"/>

    {{-- Tanah + bayangan --}}
    <rect y="396" width="520" height="44" fill="#9be4b4"/>
    <rect y="396" width="520" height="3" fill="#7dd3a0"/>
    <ellipse cx="176" cy="399" rx="78" ry="7" fill="#0f2a1c" opacity=".14"/>
    <ellipse cx="410" cy="400" rx="64" ry="6" fill="#0f2a1c" opacity=".14"/>

    {{-- Botol yang melayang (di belakang tong supaya terlihat masuk) --}}
    <g transform="translate(287 136)"><g class="art-fly"><use href="#artBottle"/></g></g>

    {{-- Tempat sampah --}}
    <g class="art-bin">
        <path d="M366 272 H454 L445 390 Q444 399 435 399 H385 Q376 399 375 390 Z" fill="#166534"/>
        <g transform="translate(386 306) scale(2)" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
        </g>
    </g>
    <g class="art-lid">
        <rect x="356" y="254" width="108" height="18" rx="6" fill="#14532d"/>
        <rect x="394" y="244" width="32" height="10" rx="4" fill="#14532d"/>
    </g>

    {{-- Orang: lengan belakang --}}
    <path d="M150 190 Q130 228 137 262" fill="none" stroke="#bbf7d0" stroke-width="24" stroke-linecap="round"/>
    <path d="M150 190 Q130 228 137 262" fill="none" stroke="#fff" stroke-width="20" stroke-linecap="round"/>
    <circle cx="138" cy="270" r="10.5" fill="#f1c27d"/>

    {{-- Kaki --}}
    <path d="M146 284 H178 L174 388 H146 Z" fill="#14532d"/>
    <path d="M178 284 H210 L216 388 H184 Z" fill="#0f2a1c"/>
    <rect x="138" y="383" width="42" height="15" rx="7.5" fill="#e5e7eb"/>
    <rect x="182" y="383" width="46" height="15" rx="7.5" fill="#f3f4f6"/>

    {{-- Badan --}}
    <path d="M142 188 Q142 174 156 174 H198 Q212 174 212 188 V290 H142 Z" fill="#fff" stroke="#bbf7d0" stroke-width="2"/>
    <rect x="143" y="280" width="68" height="10" fill="#15803d"/>

    {{-- Kepala --}}
    <rect x="168" y="158" width="18" height="20" rx="6" fill="#e3b26b"/>
    <circle cx="177" cy="138" r="28" fill="#f1c27d"/>
    <path d="M149 136 Q147 106 177 106 Q208 106 205 138 Q198 122 177 122 Q158 122 149 136Z" fill="#3b2a20"/>
    <circle cx="194" cy="141" r="2.6" fill="#3b2a20"/>
    <path d="M187 153 Q194 158 200 152" fill="none" stroke="#3b2a20" stroke-width="2.4" stroke-linecap="round"/>

    {{-- Lengan depan (melempar) --}}
    <g class="art-arm">
        <path d="M206 192 Q242 186 264 138" fill="none" stroke="#bbf7d0" stroke-width="24" stroke-linecap="round"/>
        <path d="M206 192 Q242 186 264 138" fill="none" stroke="#fff" stroke-width="20" stroke-linecap="round"/>
        <circle cx="266" cy="132" r="10.5" fill="#f1c27d"/>
        <g class="art-hand-item"><g transform="translate(272 118) rotate(25)"><use href="#artBottle"/></g></g>
    </g>

    {{-- Centang setelah sampah masuk --}}
    <g class="art-pop">
        <circle cx="410" cy="206" r="16" fill="#15803d"/>
        <path d="M402 206 l6 6 l12 -12" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
    </g>
</svg>
