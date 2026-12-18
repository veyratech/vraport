<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#0f5f4a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="VEYRA RAPORT">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('refrensi/logo-veyra-raport.png') }}">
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
        {{-- VEYRA RAPORT Splash Screen (prepared: veyra-splash-sinema) --}}
    <style id="vraport-splash-style">
    #splash{--deep:#063F38;--teal:#075E50;--emerald:#079B82;--glow:#16C6A3;--mist:#EFFFFB;--out:cubic-bezier(.22,1,.36,1);--io:cubic-bezier(.65,0,.35,1);--in:cubic-bezier(.55,0,1,.45);--font:'Sora','Plus Jakarta Sans',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;position:fixed;inset:0;height:100dvh;overflow:hidden;z-index:100;background:radial-gradient(120% 90% at 50% 44%,#0A4A40 0%,var(--deep) 45%,#021915 100%);animation:vsFade .8s var(--out) both;color:var(--mist);font-family:var(--font)}
    #splash.out{animation:vsGone .6s var(--in) forwards;pointer-events:none}
    @keyframes vsFade{from{opacity:0}to{opacity:1}}@keyframes vsGone{to{opacity:0;visibility:hidden}}
    #splash .layer{position:absolute;inset:0;pointer-events:none}
    #splash .cam{position:absolute;inset:0;animation:vsPush 6s var(--out) both;will-change:transform}
    @keyframes vsPush{from{transform:scale(1.07)}to{transform:scale(1)}}
    #splash .rays{position:absolute;left:50%;top:44%;width:150vmax;height:150vmax;margin:-75vmax 0 0 -75vmax;opacity:0;background:repeating-conic-gradient(from 0deg,rgba(22,198,163,.2) 0 3deg,transparent 3deg 13deg);-webkit-mask-image:radial-gradient(closest-side,#000 0,transparent 62%);mask-image:radial-gradient(closest-side,#000 0,transparent 62%);animation:vsRin 2s var(--out) 1.1s forwards,vsRot 70s linear infinite;will-change:transform,opacity}
    @keyframes vsRin{to{opacity:.75}}@keyframes vsRot{to{transform:rotate(360deg)}}
    #splash .vig{background:radial-gradient(100% 80% at 50% 50%,transparent 40%,rgba(1,14,12,.8) 100%)}
    #splash .dust i{position:absolute;bottom:-10px;width:var(--s);height:var(--s);border-radius:50%;background:var(--glow);box-shadow:0 0 6px var(--glow);opacity:0;animation:vsRise var(--d) linear var(--t) infinite;will-change:transform,opacity}
    @keyframes vsRise{0%{opacity:0}15%,80%{opacity:var(--o)}100%{opacity:0;transform:translate3d(var(--x),-105dvh,0)}}
    #splash .bar{position:absolute;left:0;right:0;height:50dvh;background:#010E0C;z-index:4;--dir:-1;animation:vsOpen 1.4s var(--io) .2s forwards}
    #splash .bar.t{top:0}#splash .bar.b{bottom:0;--dir:1}
    @keyframes vsOpen{to{transform:translate3d(0,calc(var(--dir)*84%),0)}}@keyframes vsClose{from{transform:translate3d(0,calc(var(--dir)*84%),0)}to{transform:none}}
    #splash.out .bar{animation:vsClose .6s var(--in) forwards}
    #splash .vf i{position:absolute;width:22px;height:22px;border:1px solid rgba(239,255,251,.4);opacity:0;animation:vsFade 1s var(--out) 1.6s forwards}
    #splash .vf .a{left:22px;top:calc(8dvh + 14px);border-right:0;border-bottom:0}#splash .vf .b{right:22px;top:calc(8dvh + 14px);border-left:0;border-bottom:0}
    #splash .vf .c{left:22px;bottom:calc(8dvh + 14px);border-right:0;border-top:0}#splash .vf .d{right:22px;bottom:calc(8dvh + 14px);border-left:0;border-top:0}
    #splash .stage{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:env(safe-area-inset-top) 24px env(safe-area-inset-bottom)}
    #splash .core{display:flex;flex-direction:column;align-items:center;margin-top:-4dvh;transition:transform .6s var(--in)}
    #splash.out .core{transform:translate3d(0,-12px,0) scale(1.05)}
    #splash .title{display:flex;flex-direction:column;align-items:center;filter:drop-shadow(0 0 18px rgba(22,198,163,.45))}
    #splash .t{white-space:nowrap;opacity:0;filter:blur(14px);color:transparent;-webkit-background-clip:text;background-clip:text;background-image:linear-gradient(100deg,var(--mist) 0 38%,#fff 46%,#7FF3DC 50%,#fff 54%,var(--mist) 62% 100%);background-size:260% 100%;background-position:100% 0}
    #splash .t1{font-weight:700;font-size:clamp(46px,15vw,74px);line-height:1.05;animation:vsR1 1.5s var(--out) 1.3s forwards,vsShine 1.6s var(--io) 2.7s forwards}
    #splash .t2{font-weight:300;font-size:clamp(18px,6vw,28px);line-height:1.2;animation:vsR2 1.5s var(--out) 1.7s forwards,vsShine 1.6s var(--io) 2.9s forwards}
    @keyframes vsR1{from{letter-spacing:.55em;padding-left:.55em;transform:scale(1.18)}to{opacity:1;filter:blur(0);letter-spacing:.16em;padding-left:.16em;transform:none}}
    @keyframes vsR2{from{letter-spacing:1.1em;padding-left:1.1em;transform:scale(1.12)}to{opacity:1;filter:blur(0);letter-spacing:.62em;padding-left:.62em;transform:none}}
    @keyframes vsShine{to{background-position:0 0}}
    #splash .gap{position:relative;height:2px;width:0;margin:clamp(12px,2.4dvh,18px) 0}
    #splash .gap i{position:absolute;left:0;top:0;height:2px;width:100vw;margin-left:-50vw;opacity:0;transform:scaleX(0);background:linear-gradient(90deg,transparent,var(--mist) 30%,var(--mist) 70%,transparent);box-shadow:0 0 14px var(--glow),0 0 40px var(--glow);animation:vsBeam 1.5s var(--io) .9s forwards;will-change:transform,opacity}
    #splash .gap b{position:absolute;left:0;top:-20px;width:80vw;height:42px;margin-left:-40vw;opacity:0;transform:scaleX(.2);background:radial-gradient(closest-side,rgba(22,198,163,.75),transparent);animation:vsFlare 1.5s var(--out) .9s forwards;will-change:transform,opacity}
    @keyframes vsBeam{0%{opacity:0;transform:scaleX(0)}30%{opacity:1;transform:scaleX(1)}100%{opacity:.9;transform:scaleX(.26)}}
    @keyframes vsFlare{0%{opacity:0;transform:scaleX(.2)}30%{opacity:1;transform:scaleX(1)}100%{opacity:.35;transform:scaleX(.5)}}
    #splash .tag{margin-top:clamp(22px,4dvh,32px);font-weight:300;font-size:clamp(12px,3.5vw,14.5px);line-height:1.7;text-align:center;max-width:30ch;color:rgba(239,255,251,.88)}
    #splash .tag span{display:inline-block;opacity:0;transform:translate3d(0,8px,0);filter:blur(4px);margin:0 .13em;animation:vsWd .9s var(--out) calc(2.9s + var(--i)*70ms) forwards}
    @keyframes vsWd{to{opacity:1;transform:none;filter:blur(0)}}
    #splash .foot{position:absolute;left:0;right:0;bottom:calc(env(safe-area-inset-bottom) + 8dvh + 26px);display:flex;flex-direction:column;align-items:center;gap:16px;z-index:3}
    #splash .track{position:relative;width:110px;height:1px;background:rgba(239,255,251,.18);opacity:0;animation:vsFade .6s var(--out) 3.4s forwards}
    #splash .track::after{content:"";position:absolute;left:0;top:-2px;width:5px;height:5px;border-radius:50%;background:var(--mist);box-shadow:0 0 10px var(--glow),0 0 20px var(--glow);animation:vsDot 1.6s var(--io) infinite alternate;will-change:transform}
    @keyframes vsDot{from{transform:translate3d(0,0,0)}to{transform:translate3d(105px,0,0)}}
    #splash .pow{font-size:11px;letter-spacing:.22em;color:rgba(239,255,251,.7);opacity:0;animation:vsFade 1s var(--out) 3.5s forwards}#splash .pow b{font-weight:600;color:var(--mist)}
    @media (prefers-reduced-motion:reduce){
      #splash .cam{animation:none}#splash .rays,#splash .dust,#splash .gap,#splash .vf{display:none}#splash .bar{animation:none;transform:translate3d(0,calc(var(--dir)*84%),0)}
      #splash .t{animation:vsFade .8s ease 1s forwards!important;opacity:0;filter:none;color:var(--mist);background:none}
      #splash .tag span{transform:none;filter:none;animation:vsFade .8s ease 1.4s forwards}#splash .track::after{animation:none}#splash.out .core{transform:none}
    }
    </style>
    <div id="splash" role="status" aria-label="VEYRA RAPORT sedang dimuat" aria-busy="true">
      <div class="cam">
        <div class="rays"></div>
        <div class="layer dust" id="vs-dust"></div>
        <div class="stage"><div class="core">
          <div class="title" aria-label="VEYRA RAPORT">
            <div class="t t1" aria-hidden="true">VEYRA</div>
            <div class="gap" aria-hidden="true"><b></b><i></i></div>
            <div class="t t2" aria-hidden="true">RAPORT</div>
          </div>
          <p class="tag" id="vs-tag" aria-label="Digitalisasi Raport, Untuk Pendidikan Lebih Baik."></p>
        </div></div>
      </div>
      <div class="layer vig"></div>
      <div class="layer vf"><i class="a"></i><i class="b"></i><i class="c"></i><i class="d"></i></div>
      <div class="bar t"></div><div class="bar b"></div>
      <div class="foot"><div class="track" aria-hidden="true"></div><div class="pow">Powered by <b>VEYRA EDUCATE</b></div></div>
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
            // Splash screen (prepared: veyra-splash-sinema)
            (function(){
                var splash = document.getElementById('splash');
                if(!splash) return;
                var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                var introDone=false, appReady=false, exited=false;
                var tag = document.getElementById('vs-tag');
                if (tag) {
                    'Digitalisasi Raport, Untuk Pendidikan Lebih Baik.'.split(' ').forEach(function(w,i){
                        var sp=document.createElement('span');
                        sp.style.setProperty('--i',i);
                        sp.textContent=w;
                        sp.setAttribute('aria-hidden','true');
                        tag.appendChild(sp);
                    });
                }
                var n = window.innerWidth < 600 ? 12 : 20;
                var dust = document.getElementById('vs-dust');
                if (dust) {
                    for (var i=0;i<n;i++){var p=document.createElement('i');p.style.cssText='left:'+Math.random()*100+'%;--s:'+(1.5+Math.random()*2.5)+'px;--o:'+(.25+Math.random()*.5)+';--d:'+(8+Math.random()*9)+'s;--t:'+(1+Math.random()*6)+'s;--x:'+((Math.random()-.5)*70)+'px';dust.appendChild(p);}
                }
                function tryExit(){
                    if(exited||!introDone||!appReady) return;
                    exited=true;
                    splash.classList.add('out');
                    splash.setAttribute('aria-busy','false');
                    setTimeout(function(){ if(splash && splash.parentNode) splash.parentNode.removeChild(splash); }, reduced?50:650);
                }
                var last = tag ? tag.lastChild : null;
                if (last && last.addEventListener) last.addEventListener('animationend', function(){ introDone=true; tryExit(); });
                else setTimeout(function(){ introDone=true; tryExit(); }, 4200);
                if (reduced) setTimeout(function(){ introDone=true; tryExit(); }, 1800);
                window.veyraSplashReady = function(){ appReady=true; tryExit(); };
                if (document.readyState === 'complete') { window.veyraSplashReady(); }
                else { window.addEventListener('load', window.veyraSplashReady, { once: true }); }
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
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            });
        }
    </script>
</body>
</html>
