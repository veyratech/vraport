<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title>Masuk - VEYRA RAPORT</title>
    <link rel="icon" type="image/png" href="{{ asset('refrensi/logo-veyra-raport.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg: #f7faf8;
            --bg-accent: #eef8f3;
            --surface: #ffffff;
            --surface-muted: #f6faf8;
            --text: #16302a;
            --muted: #6b7f79;
            --line: #dbe8e2;
            --line-strong: #b9d8ca;
            --brand: #1f9d6a;
            --brand-dark: #167a53;
            --brand-soft: #e8f7f1;
            --input-bg: #fbfefd;
            --shadow: 0 20px 60px -20px rgba(15, 61, 51, 0.18);
            --hero-from: #0f5f4a;
            --hero-mid: #1a8a63;
            --hero-to: #7fdcb7;
        }
        html.dark {
            --bg: #081a1c;
            --bg-accent: #0d2527;
            --surface: #102628;
            --surface-muted: #132d2f;
            --text: #e8f3ef;
            --muted: #9ab5ad;
            --line: #234244;
            --line-strong: #35615d;
            --brand: #41c98f;
            --brand-dark: #2fb179;
            --brand-soft: #163a38;
            --input-bg: #0f2325;
            --shadow: 0 24px 70px -24px rgba(0, 0, 0, 0.55);
            --hero-from: #072a28;
            --hero-mid: #0f4a43;
            --hero-to: #1f7a63;
        }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: var(--bg); color: var(--text); }
        .theme-surface { background: var(--surface); box-shadow: var(--shadow); }
        .theme-muted { color: var(--muted); }
        .theme-line { border-color: var(--line); }
        .input-shell {
            background: var(--input-bg);
            border: 1px solid var(--line);
            transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
        }
        .input-shell:focus-within {
            border-color: var(--brand);
            box-shadow: 0 0 0 4px rgba(31, 157, 106, 0.10);
        }
        html.dark .input-shell:focus-within {
            box-shadow: 0 0 0 4px rgba(65, 201, 143, 0.10);
        }
        .btn-primary {
            background: var(--brand);
            color: #fff;
            transition: transform .15s ease, background-color .2s ease, box-shadow .2s ease;
            box-shadow: 0 10px 24px -10px rgba(31, 157, 106, 0.55);
        }
        .btn-primary:hover { background: var(--brand-dark); }
        .btn-primary:active { transform: translateY(1px); }
        .btn-sso {
            border: 1px solid var(--line-strong);
            color: var(--text);
            background: transparent;
            transition: background-color .2s ease, border-color .2s ease, transform .15s ease;
        }
        .btn-sso:hover { background: var(--brand-soft); border-color: var(--brand); }
        .btn-sso:active { transform: translateY(1px); }
        .wave-panel {
            background: linear-gradient(160deg, var(--hero-from) 0%, var(--hero-mid) 45%, #2ea879 100%);
        }
        .fade-up { animation: fadeUp .7s ease-out both; }
        .fade-up-delay { animation: fadeUp .7s ease-out .12s both; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (prefers-reduced-motion: reduce) {
            .fade-up, .fade-up-delay { animation: none !important; }
            .btn-primary, .btn-sso, .input-shell { transition: none !important; }
            .v-splash-bg, .v-splash-wave, .v-splash-glow, .v-splash-logo-wrap, .v-splash-brand, .v-splash-tagline, .v-splash-loader, .v-splash-loader::after, .v-splash-powered { animation: none !important; opacity: 1 !important; transform: none !important; }
            .v-splash { transition: none !important; }
        }
    </style>
</head>
<body class="min-h-screen antialiased">
        {{-- VEYRA RAPORT Splash Screen (from prepared reference) --}}
    <style id="vraport-splash-style">
    #vraport-splash{--deep:#063F38;--teal:#075E50;--emerald:#079B82;--glow:#16C6A3;--mist:#EFFFFB;--out:cubic-bezier(.22,1,.36,1);--io:cubic-bezier(.65,0,.35,1);--in:cubic-bezier(.55,0,1,.45);--font:'Sora','Plus Jakarta Sans',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;position:fixed;inset:0;height:100dvh;overflow:hidden;z-index:100;background:radial-gradient(120% 90% at 50% 42%,var(--teal) 0%,var(--deep) 62%,#042B26 100%);animation:vsFade .6s var(--out) both;color:var(--mist);font-family:var(--font)}
    #vraport-splash.out{animation:vsGone .6s var(--in) forwards;pointer-events:none}
    @keyframes vsFade{from{opacity:0}to{opacity:1}}
    @keyframes vsGone{to{opacity:0;visibility:hidden}}
    #vraport-splash .layer{position:absolute;inset:0;pointer-events:none}
    #vraport-splash .ruled{opacity:0;background:repeating-linear-gradient(to bottom,transparent 0 35px,rgba(239,255,251,.07) 35px 36px);-webkit-mask-image:radial-gradient(70% 55% at 50% 48%,#000 20%,transparent 100%);mask-image:radial-gradient(70% 55% at 50% 48%,#000 20%,transparent 100%);animation:vsFade 1.4s var(--out) .4s forwards,vsRuledMove 30s linear infinite}
    @keyframes vsRuledMove{to{transform:translate3d(0,36px,0)}}
    #vraport-splash .vig{background:radial-gradient(100% 80% at 50% 50%,transparent 45%,rgba(2,24,21,.65) 100%)}
    #vraport-splash .wave{position:absolute;width:140vmax;height:60vmax;left:50%;top:50%;border-radius:50%;filter:blur(70px);opacity:0;will-change:transform,opacity}
    #vraport-splash .w1{background:radial-gradient(closest-side,var(--emerald),transparent);margin:-10vmax 0 0 -90vmax;animation:vsW1 1.4s var(--out) .3s forwards,vsD1 14s var(--io) 1.7s infinite alternate}
    #vraport-splash .w2{background:radial-gradient(closest-side,var(--glow),transparent);margin:6vmax 0 0 -50vmax;animation:vsW2 1.6s var(--out) .5s forwards,vsD2 18s var(--io) 2s infinite alternate}
    @keyframes vsW1{from{opacity:0;transform:translate3d(-40vw,0,0) rotate(-12deg)}to{opacity:.36;transform:rotate(-12deg)}}
    @keyframes vsW2{from{opacity:0;transform:translate3d(40vw,0,0) rotate(10deg)}to{opacity:.2;transform:rotate(10deg)}}
    @keyframes vsD1{from{transform:translate3d(-4vw,-2vh,0) rotate(-12deg)}to{transform:translate3d(5vw,3vh,0) rotate(-8deg)}}
    @keyframes vsD2{from{transform:translate3d(5vw,2vh,0) rotate(10deg)}to{transform:translate3d(-5vw,-3vh,0) rotate(14deg)}}
    #vraport-splash .dust i{position:absolute;bottom:-10px;width:var(--s);height:var(--s);border-radius:50%;background:var(--mist);opacity:0;animation:vsRise var(--d) linear var(--t) infinite;will-change:transform,opacity}
    @keyframes vsRise{0%{opacity:0}15%,85%{opacity:var(--o)}100%{opacity:0;transform:translate3d(var(--x),-105dvh,0)}}
    #vraport-splash .stage{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:env(safe-area-inset-top) 24px env(safe-area-inset-bottom)}
    #vraport-splash .core{display:flex;flex-direction:column;align-items:center;transition:transform .6s var(--in)}
    #vraport-splash.out .core{transform:translate3d(0,-14px,0) scale(1.04)}
    #vraport-splash .mark{position:relative;width:clamp(190px,58vw,280px);aspect-ratio:640/469}
    #vraport-splash .orb{position:absolute;left:-58%;top:-30%;width:216%;height:160%;border-radius:50%;opacity:0;background:radial-gradient(closest-side,rgba(22,198,163,.42),rgba(22,198,163,.14) 55%,transparent);animation:vsOrb 1.4s var(--io) 1.2s forwards,vsBreathe 5s var(--io) 3.8s infinite alternate;will-change:transform,opacity}
    @keyframes vsOrb{to{opacity:1}}
    @keyframes vsBreathe{from{opacity:1;transform:scale(1)}to{opacity:.88;transform:scale(1.04)}}
    #vraport-splash .outline{position:absolute;inset:0;width:100%;height:100%;overflow:visible;filter:drop-shadow(0 0 8px rgba(22,198,163,.75)) drop-shadow(0 0 22px rgba(22,198,163,.25))}
    #vraport-splash .outline path{fill:rgba(22,198,163,0);stroke:#7fead0;stroke-width:3.2;stroke-linejoin:round;stroke-linecap:round;stroke-dasharray:var(--L,2000);stroke-dashoffset:var(--L,2000);animation:vsDraw 1.1s var(--io) calc(.6s + var(--k,0)*70ms) forwards,vsFillIn 1s var(--out) 2.2s forwards}
    @keyframes vsDraw{to{stroke-dashoffset:0}}
    @keyframes vsFillIn{to{fill:rgba(22,198,163,.16)}}
    #vraport-splash .logo{position:absolute;inset:0;opacity:0;will-change:opacity;animation:vsLogo 1.2s var(--io) 2.15s forwards}
    @keyframes vsLogo{to{opacity:1}}
    #vraport-splash .logo img{width:100%;height:100%;object-fit:contain;display:block}
    #vraport-splash .sweep{position:absolute;inset:0;overflow:hidden;pointer-events:none}
    #vraport-splash .sweep::after{content:"";position:absolute;top:-20%;bottom:-20%;left:0;width:30%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.6),transparent);transform:translate3d(-160%,0,0) skewX(-14deg);opacity:0;animation:vsSw 1.1s var(--io) 3.5s forwards}
    @keyframes vsSw{0%{opacity:0;transform:translate3d(-160%,0,0) skewX(-14deg)}20%{opacity:1}100%{opacity:0;transform:translate3d(450%,0,0) skewX(-14deg)}}
    #vraport-splash .brand{margin-top:clamp(52px,9dvh,68px);font-weight:700;font-size:clamp(22px,6.4vw,30px);letter-spacing:.2em;display:flex;white-space:nowrap}
    #vraport-splash .brand .m{display:inline-block;overflow:hidden;padding:.12em 0 .18em;margin:-.12em 0 -.18em}
    #vraport-splash .brand .m span{display:inline-block;transform:translate3d(0,115%,0);animation:vsUp .9s var(--out) calc(3.1s + var(--i)*45ms) forwards}
    @keyframes vsUp{to{transform:none}}
    #vraport-splash .rule{width:clamp(80px,26vw,120px);height:2px;margin-top:14px;border-radius:2px;background:linear-gradient(90deg,transparent,var(--glow),transparent);transform:scaleX(0);animation:vsRl 1s var(--out) 3.6s forwards}
    @keyframes vsRl{to{transform:scaleX(1)}}
    #vraport-splash .tag{margin-top:14px;font-weight:300;font-size:clamp(12px,3.5vw,14.5px);line-height:1.7;text-align:center;max-width:30ch;color:rgba(239,255,251,.85)}
    #vraport-splash .tag span{display:inline-block;opacity:0;transform:translate3d(0,8px,0);margin:0 .13em;animation:vsWd .8s var(--out) calc(3.6s + var(--i)*70ms) forwards}
    @keyframes vsWd{to{opacity:1;transform:none}}
    #vraport-splash .foot{position:absolute;left:0;right:0;bottom:calc(env(safe-area-inset-bottom) + 28px);display:flex;flex-direction:column;align-items:center;gap:16px}
    #vraport-splash .bars{display:flex;align-items:flex-end;gap:4px;height:16px;opacity:0;animation:vsFade .6s var(--out) 4.3s forwards}
    #vraport-splash .bars i{width:4px;height:100%;border-radius:2px;background:var(--glow);transform-origin:50% 100%;animation:vsBar 1.1s var(--io) infinite alternate;animation-delay:calc(var(--n)*140ms)}
    @keyframes vsBar{from{transform:scaleY(.25)}to{transform:scaleY(1)}}
    #vraport-splash .pow{font-size:11px;letter-spacing:.22em;color:rgba(239,255,251,.7);opacity:0;animation:vsFade 1s var(--out) 4.4s forwards} #vraport-splash .pow b{font-weight:600;color:var(--mist)}
    @media (prefers-reduced-motion:reduce){
      #vraport-splash .wave,#vraport-splash .dust,#vraport-splash .ruled,#vraport-splash .sweep,#vraport-splash .outline{display:none}
      #vraport-splash .orb{animation:vsFade .8s ease .2s forwards;transform:none;opacity:0}
      #vraport-splash .logo{animation:vsFade .8s ease .3s forwards;transform:none}
      #vraport-splash .brand .m span,#vraport-splash .tag span{transform:none;opacity:0;animation:vsFade .8s ease .5s forwards}
      #vraport-splash .rule{transform:none;animation:vsFade .8s ease .5s forwards;opacity:0}
      #vraport-splash .bars i{animation:none} #vraport-splash.out .core{transform:none}
    }
    </style>
    <div id="vraport-splash" role="status" aria-label="VEYRA RAPORT sedang dimuat" aria-busy="true">
      <div class="layer"><div class="wave w1"></div><div class="wave w2"></div></div>
      <div class="layer ruled"></div><div class="layer vig"></div><div class="layer dust" id="vs-dust"></div>
      <div class="stage"><div class="core">
        <div class="mark">
          <div class="orb"></div>
          <svg class="outline" viewBox="0 0 640 469" aria-hidden="true"><path d="M582 266 570 266 569 265 538 266 504 271 467 282 433 298 405 316 376 339 283 432 253 458 270 463 292 467 325 468 346 464 363 457 382 444 400 426 449 365 493 321 534 291 560 276Z"/><path d="M550 35 408 34 407 33 374 33 287 248 287 251 303 281 324 328 340 359 365 334 393 312 425 292 451 279 492 264 512 259 541 254 583 252 584 251 619 106 607 99 593 95 571 94 557 96 555 94 555 86 551 59Z"/><path d="M311 230 318 224 426 224 429 225 433 229 434 238 427 245 317 245 312 241 310 237Z"/><path d="M334 182 336 177 339 174 344 172 449 172 454 174 457 177 459 184 457 189 454 192 449 194 344 194 339 192 336 189Z"/><path d="M568 156 574 163 574 170 572 174 533 224 529 226 520 225 512 214 497 184 498 176 503 171 513 172 516 175 526 195 550 163 559 155Z"/><path d="M357 131 365 123 473 123 480 128 481 137 474 144 364 144 359 140 357 136Z"/><path d="M383 80 389 75 499 75 505 80 506 89 502 94 498 96 390 96 384 92 382 88Z"/><path d="M0 46 19 69 40 100 65 142 92 192 166 338 202 400 220 426 242 451 248 450 264 438 335 366 294 288 245 204 210 152 177 110 141 73 112 51 87 38 75 34 59 31 40 31 29 33 12 39Z"/><path d="M361 12 352 24 345 38 332 74 317 127 294 221 340 87 358 43 364 32 369 26 375 24 404 23 405 22 464 22 465 23 552 25 558 28 558 36 562 61 562 87 575 83 589 84 610 91 629 101 625 122 603 202 593 246 605 214 627 146 634 119 639 92 639 78 631 64 619 48 603 32 580 16 565 9 546 6 495 1 477 1 476 0 429 0 389 4Z"/></svg>

          <div class="logo"><img src="{{ asset('refrensi/logo-veyra-raport.png') }}" alt="Logo VEYRA RAPORT" width="640" height="469" decoding="async" fetchpriority="high"></div>
          <div class="sweep"></div>
        </div>
        <div class="brand" id="vs-brand" aria-label="VEYRA RAPORT"></div>
        <div class="rule"></div>
        <p class="tag" id="vs-tag" aria-label="Digitalisasi Raport, Untuk Pendidikan Lebih Baik."></p>
      </div></div>
      <div class="foot"><div class="bars" aria-hidden="true"><i style="--n:0"></i><i style="--n:1"></i><i style="--n:2"></i><i style="--n:3"></i></div>
      <div class="pow">Powered by <b>VEYRA EDUCATE</b></div></div>
    </div>

    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8" style="background: radial-gradient(ellipse at top left, var(--bg-accent), var(--bg) 55%);">
        <div class="w-full max-w-6xl theme-surface rounded-[28px] overflow-hidden border theme-line grid lg:grid-cols-2 min-h-[680px]">

            {{-- LEFT PANEL: BRANDING --}}
            <section class="wave-panel relative text-white p-8 sm:p-10 lg:p-12 flex flex-col justify-between overflow-hidden">
                {{-- abstract waves --}}
                <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 800 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="waveA" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#7ee6bf;stop-opacity:0.28" />
                                <stop offset="100%" style="stop-color:#0b4d3c;stop-opacity:0.0" />
                            </linearGradient>
                            <linearGradient id="waveB" x1="100%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" style="stop-color:#b8f5da;stop-opacity:0.22" />
                                <stop offset="100%" style="stop-color:#063d31;stop-opacity:0.0" />
                            </linearGradient>
                        </defs>
                        <path d="M-40 120 C 140 80, 260 180, 420 140 C 590 98, 680 10, 860 60 L 860 -40 L -40 -40 Z" fill="url(#waveA)"/>
                        <path d="M-40 340 C 120 280, 220 420, 400 360 C 560 305, 660 220, 860 280 L 860 120 C 700 80, 560 180, 420 230 C 250 290, 120 180, -40 240 Z" fill="url(#waveB)"/>
                        <path d="M-40 620 C 160 560, 240 700, 430 640 C 620 580, 700 500, 860 560 L 860 360 C 700 320, 590 470, 420 520 C 250 570, 140 430, -40 500 Z" fill="rgba(255,255,255,0.05)"/>
                        <path d="M-40 940 L -40 700 C 140 640, 260 800, 450 740 C 640 680, 700 760, 860 720 L 860 940 Z" fill="rgba(6, 44, 36, 0.22)"/>
                        <circle cx="640" cy="170" r="140" fill="rgba(159, 227, 198, 0.10)"/>
                        <circle cx="640" cy="170" r="90" fill="rgba(159, 227, 198, 0.07)"/>
                        <circle cx="120" cy="720" r="180" fill="rgba(255,255,255,0.04)"/>
                        <path d="M520 760 C 590 700, 700 700, 760 760 C 700 820, 590 820, 520 760 Z" fill="rgba(223,255,241,0.08)"/>
                    </svg>
                    <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-white/5 blur-2xl"></div>
                    <div class="absolute bottom-0 left-0 w-80 h-80 rounded-full bg-emerald-300/10 blur-3xl"></div>
                </div>

                <div class="relative z-10">
                    {{-- Brand logo --}}
                    <div class="flex items-center gap-3 mb-14 lg:mb-20 fade-up">
                        <div class="w-12 h-12 rounded-2xl bg-white/12 border border-white/20 backdrop-blur-sm flex items-center justify-center shadow-sm overflow-hidden p-1">
                            <img src="{{ asset('refrensi/logo-veyra-raport.png') }}" alt="Logo VEYRA RAPORT" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <p class="text-sm font-extrabold tracking-[0.22em] text-white/95">VEYRA</p>
                            <p class="text-[11px] tracking-[0.28em] text-emerald-100/80 font-semibold -mt-0.5">RAPORT</p>
                        </div>
                    </div>

                    <div class="max-w-xl fade-up-delay">
                        <p class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold tracking-wide text-emerald-50 mb-6 backdrop-blur-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-200"></span>
                            Platform Rapor Digital Modern
                        </p>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight tracking-tight text-white">
                            Selamat Datang di
                            <span class="block mt-1">VEYRA <span class="text-emerald-200">RAPORT</span></span>
                        </h1>
                        <p class="mt-5 text-sm sm:text-base text-emerald-50/85 leading-relaxed max-w-lg">
                            Solusi digital untuk pengelolaan raport yang lebih mudah, cepat, dan akurat.
                        </p>

                        <div class="mt-10 space-y-4">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-bolt text-emerald-100 text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-white text-sm">Proses Cepat & Efisien</p>
                                    <p class="text-xs text-emerald-50/75 mt-0.5 leading-relaxed">Kelola nilai dan cetak raport dengan alur kerja yang ringkas.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-shield-halved text-emerald-100 text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-white text-sm">Aman & Terpercaya</p>
                                    <p class="text-xs text-emerald-50/75 mt-0.5 leading-relaxed">Akses berbasis peran dengan pengamanan data akademik sekolah.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-graduation-cap text-emerald-100 text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-white text-sm">Mendukung Pendidikan</p>
                                    <p class="text-xs text-emerald-50/75 mt-0.5 leading-relaxed">Membantu sekolah menghadirkan pelaporan belajar yang lebih rapi.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 mt-12 flex items-center justify-between gap-4 text-xs text-emerald-50/75">
                    <p>Powered by <span class="font-semibold text-white">VEYRA EDUCATE</span></p>
                    <p class="hidden sm:block text-emerald-50/60">Academic Report System</p>
                </div>
            </section>
            {{-- RIGHT PANEL: LOGIN --}}
            <section class="relative flex items-center justify-center p-6 sm:p-10 lg:p-12" style="background: color-mix(in srgb, var(--surface) 92%, var(--bg-accent));">
                <div class="absolute top-5 right-5 sm:top-7 sm:right-7">
                    <button type="button" id="themeToggle" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border theme-line text-xs font-semibold theme-muted hover:text-[var(--text)] transition" style="background: var(--surface);" aria-label="Ganti tema" aria-pressed="false">
                        <i class="fa-solid fa-moon text-[13px]" id="themeToggleIcon" aria-hidden="true"></i>
                        <span id="themeToggleText">Dark</span>
                    </button>
                </div>

                <div class="w-full max-w-md fade-up-delay">
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center overflow-hidden border theme-line" style="background: var(--surface-muted);">
                                <img src="{{ asset('refrensi/logo-veyra-raport.png') }}" alt="Logo VEYRA RAPORT" class="w-full h-full object-contain p-1">
                            </div>
                            <div>
                                <p class="text-sm font-extrabold tracking-[0.18em]" style="color: var(--text);">VEYRA <span style="color: var(--brand);">RAPORT</span></p>
                                <p class="text-[10px] tracking-[0.16em] uppercase theme-muted font-semibold">Academic Report System</p>
                            </div>
                        </div>

                        <p class="text-[11px] font-bold tracking-[0.2em] uppercase mb-2" style="color: var(--brand);">Akses Akun</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight" style="color: var(--text);">Masuk ke akun Anda</h2>
                        <p class="mt-2 text-sm theme-muted leading-relaxed">Gunakan akun guru atau siswa yang terdaftar di sekolah Anda.</p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="mb-5 rounded-2xl px-4 py-3 text-sm flex items-start gap-3 border" style="background: color-mix(in srgb, #ef4444 8%, var(--surface)); border-color: color-mix(in srgb, #ef4444 25%, var(--line)); color: #b91c1c;">
                            <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0" aria-hidden="true"></i>
                            <div>
                                <p class="font-semibold" style="color: #991b1b;">Gagal masuk</p>
                                <p class="mt-0.5 text-[13px]">{{ $errors->first() }}</p>
                            </div>
                        </div>
                    @endif

                    @if (session('status'))
                        <div role="status" class="mb-5 rounded-2xl px-4 py-3 text-sm flex items-start gap-3 border" style="background: color-mix(in srgb, #10b981 10%, var(--surface)); border-color: color-mix(in srgb, #10b981 25%, var(--line)); color: #065f46;">
                            <i class="fa-solid fa-circle-check mt-0.5 shrink-0" aria-hidden="true"></i>
                            <p class="text-[13px]">{{ session('status') }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5" novalidate>
                        @csrf

                        <div class="space-y-1.5">
                            <label for="username" class="block text-sm font-semibold" style="color: var(--text);">Username</label>
                            <div class="input-shell rounded-2xl flex items-center px-4">
                                <span class="w-9 text-center theme-muted shrink-0">
                                    <i class="fa-regular fa-user text-sm" aria-hidden="true"></i>
                                </span>
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    value="{{ old('username', old('email')) }}"
                                    autocomplete="username"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    required
                                    placeholder="Masukkan username atau email"
                                    class="w-full bg-transparent py-3.5 pr-2 text-sm outline-none placeholder:text-slate-400 dark:placeholder:text-slate-500"
                                    style="color: var(--text);"
                                    aria-invalid="{{ $errors->has('username') || $errors->has('email') ? 'true' : 'false' }}"
                                >
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="password" class="block text-sm font-semibold" style="color: var(--text);">Password</label>
                            <div class="input-shell rounded-2xl flex items-center px-4">
                                <span class="w-9 text-center theme-muted shrink-0">
                                    <i class="fa-solid fa-lock text-sm" aria-hidden="true"></i>
                                </span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    autocomplete="current-password"
                                    required
                                    placeholder="Masukkan password"
                                    class="w-full bg-transparent py-3.5 pr-2 text-sm outline-none placeholder:text-slate-400 dark:placeholder:text-slate-500"
                                    style="color: var(--text);"
                                    aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                >
                                <button type="button" id="togglePassword" class="p-2 -mr-1 theme-muted hover:text-[var(--text)] transition" aria-label="Tampilkan password" aria-pressed="false">
                                    <i class="fa-regular fa-eye text-sm" id="togglePasswordIcon" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4 pt-1">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500/30" style="accent-color: var(--brand);">
                                <span class="text-sm theme-muted">Ingat Saya</span>
                            </label>
                            <button type="button" id="forgotToggle" class="text-sm font-medium hover:underline underline-offset-4" style="color: var(--brand);" aria-controls="forgotHelp" aria-expanded="false">
                                Lupa Password?
                            </button>
                        </div>

                        <div id="forgotHelp" class="hidden rounded-2xl px-4 py-3 text-[13px] leading-relaxed border theme-line" style="background: var(--surface-muted); color: var(--muted);">
                            <div class="flex gap-2.5">
                                <i class="fa-solid fa-circle-info mt-0.5" style="color: var(--brand);" aria-hidden="true"></i>
                                <p>Untuk reset password akun Guru/Siswa, silakan hubungi Admin Sekolah. Admin Sekolah masuk melalui SSO Veyra Educate.</p>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary w-full rounded-2xl px-5 py-3.5 text-sm font-bold tracking-wide">
                            Masuk
                        </button>

                        <div class="relative py-1">
                            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                <div class="w-full border-t theme-line"></div>
                            </div>
                            <div class="relative flex justify-center">
                                <span class="px-4 text-xs font-medium theme-muted" style="background: color-mix(in srgb, var(--surface) 92%, var(--bg-accent));">atau</span>
                            </div>
                        </div>

                        @if(!empty($ssoLoginUrl))
                            <a href="{{ $ssoLoginUrl }}" class="btn-sso w-full rounded-2xl px-5 py-3.5 text-sm font-semibold inline-flex items-center justify-center gap-3">
                                <span class="w-5 h-5 rounded-md flex items-center justify-center text-[10px] font-extrabold text-white" style="background: linear-gradient(135deg, #1f9d6a, #0f6a52);" aria-hidden="true">V</span>
                                <span>Login dengan SSO Veyra Educate</span>
                            </a>
                        @else
                            <button type="button" class="btn-sso w-full rounded-2xl px-5 py-3.5 text-sm font-semibold inline-flex items-center justify-center gap-3 opacity-80 cursor-not-allowed" title="URL SSO Veyra Educate belum dikonfigurasi (VEYRA_SSO_LOGIN_URL)." aria-disabled="true">
                                <span class="w-5 h-5 rounded-md flex items-center justify-center text-[10px] font-extrabold text-white" style="background: linear-gradient(135deg, #1f9d6a, #0f6a52);" aria-hidden="true">V</span>
                                <span>Login dengan SSO Veyra Educate</span>
                            </button>
                            <p class="text-[11px] text-center theme-muted -mt-2">SSO Admin Sekolah akan aktif setelah URL portal dikonfigurasi.</p>
                        @endif

                        <div class="pt-2 flex items-start gap-2.5 text-[11px] theme-muted leading-relaxed">
                            <i class="fa-solid fa-shield-halved mt-0.5" style="color: var(--brand);" aria-hidden="true"></i>
                            <p>Data Anda dilindungi dengan enkripsi dan akses berbasis peran. Gunakan perangkat terpercaya saat masuk.</p>
                        </div>
                    </form>

                    <p class="mt-8 text-[11px] theme-muted text-center">
                        &copy; {{ date('Y') }} VEYRA RAPORT <span class="mx-1">&bull;</span> Powered by VEYRA EDUCATE
                    </p>
                </div>
            </section>
        </div>
    </div>
    <script>
        (function () {
            // Splash screen (prepared reference)
            (function(){
                var splash = document.getElementById('vraport-splash');
                if(!splash) return;
                var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                var introDone=false, appReady=false, exited=false;
                var brand = document.getElementById('vs-brand');
                var tag = document.getElementById('vs-tag');
                if (brand) {
                    'VEYRA RAPORT'.split('').forEach(function(c,i){var m=document.createElement('span'),sp=document.createElement('span');m.className='m';m.setAttribute('aria-hidden','true');sp.style.setProperty('--i',i);sp.textContent=c===' '?'\u00A0':c;m.appendChild(sp);brand.appendChild(m);});
                }
                if (tag) {
                    'Digitalisasi Raport, Untuk Pendidikan Lebih Baik.'.split(' ').forEach(function(w,i){var sp=document.createElement('span');sp.style.setProperty('--i',i);sp.textContent=w;sp.setAttribute('aria-hidden','true');tag.appendChild(sp);});
                }
                var paths = [].slice.call(splash.querySelectorAll('.outline path')).map(function(p){var b=p.getBBox();return {p:p,a:b.width*b.height};}).sort(function(x,y){return y.a-x.a;});
                paths.forEach(function(o,k){try{o.p.style.setProperty('--L',Math.ceil(o.p.getTotalLength())+2);o.p.style.setProperty('--k',k);}catch(e){}});
                var n = window.innerWidth < 600 ? 10 : 16;
                var dust = document.getElementById('vs-dust');
                if (dust) {
                    for (var i=0;i<n;i++){var p=document.createElement('i');p.style.cssText='left:'+Math.random()*100+'%;--s:'+(1.5+Math.random()*2.5)+'px;--o:'+(.2+Math.random()*.4)+';--d:'+(9+Math.random()*9)+'s;--t:'+(.6+Math.random()*6)+'s;--x:'+((Math.random()-.5)*60)+'px';dust.appendChild(p);}
                }
                function tryExit(){
                    if(exited||!introDone||!appReady) return;
                    exited=true;
                    splash.classList.add('out');
                    splash.setAttribute('aria-busy','false');
                    setTimeout(function(){ if(splash && splash.parentNode) splash.parentNode.removeChild(splash); }, reduced?50:650);
                }
                var last = tag ? tag.lastChild : null;
                if (last && last.addEventListener) {
                    last.addEventListener('animationend', function(){ introDone=true; tryExit(); });
                } else {
                    setTimeout(function(){ introDone=true; tryExit(); }, 4500);
                }
                if (reduced) setTimeout(function(){ introDone=true; tryExit(); }, 1200);
                window.veyraSplashReady = function(){ appReady=true; tryExit(); };
                // Real app initialization trigger.
                if (document.readyState === 'complete') { window.veyraSplashReady(); }
                else { window.addEventListener('load', window.veyraSplashReady, { once: true }); }
                // Safety fallback only if load event never fires.
                setTimeout(window.veyraSplashReady, 5000);
            })();

            const root = document.documentElement;
            const toggle = document.getElementById('themeToggle');
            const icon = document.getElementById('themeToggleIcon');
            const text = document.getElementById('themeToggleText');
            const storageKey = 'veyra-raport-theme';

            function applyTheme(theme) {
                const isDark = theme === 'dark';
                root.classList.toggle('dark', isDark);
                root.classList.toggle('light', !isDark);
                toggle?.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                if (icon) {
                    icon.className = isDark ? 'fa-solid fa-sun text-[13px]' : 'fa-solid fa-moon text-[13px]';
                }
                if (text) text.textContent = isDark ? 'Light' : 'Dark';
            }

            const saved = localStorage.getItem(storageKey);
            const preferred = saved || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            applyTheme(preferred);

            toggle?.addEventListener('click', function () {
                const next = root.classList.contains('dark') ? 'light' : 'dark';
                localStorage.setItem(storageKey, next);
                applyTheme(next);
            });

            // Password toggle
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('togglePassword');
            const passwordIcon = document.getElementById('togglePasswordIcon');
            passwordToggle?.addEventListener('click', function () {
                const show = passwordInput.type === 'password';
                passwordInput.type = show ? 'text' : 'password';
                passwordToggle.setAttribute('aria-pressed', show ? 'true' : 'false');
                passwordToggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                if (passwordIcon) passwordIcon.className = show ? 'fa-regular fa-eye-slash text-sm' : 'fa-regular fa-eye text-sm';
            });

            // Forgot password help
            const forgotToggle = document.getElementById('forgotToggle');
            const forgotHelp = document.getElementById('forgotHelp');
            forgotToggle?.addEventListener('click', function () {
                const willShow = forgotHelp.classList.contains('hidden');
                forgotHelp.classList.toggle('hidden');
                forgotToggle.setAttribute('aria-expanded', willShow ? 'true' : 'false');
            });
        })();
    </script>
</body>
</html>
