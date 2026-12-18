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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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

        /* Splash screen */
        .v-splash {
            position: fixed; inset: 0; z-index: 100;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(160deg, #063f38 0%, #075e50 42%, #0a7a67 100%);
            color: #effffb;
            padding: max(24px, env(safe-area-inset-top)) max(24px, env(safe-area-inset-right)) max(24px, env(safe-area-inset-bottom)) max(24px, env(safe-area-inset-left));
            transition: opacity .6s ease, visibility .6s ease;
            overflow: hidden;
        }
        .v-splash.is-hiding { opacity: 0; visibility: hidden; pointer-events: none; }
        .v-splash-bg {
            position: absolute; inset: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 60% 50% at 30% 25%, rgba(22,198,163,.18), transparent 60%),
                radial-gradient(ellipse 45% 40% at 75% 70%, rgba(127,220,183,.12), transparent 60%),
                linear-gradient(180deg, rgba(255,255,255,.03), transparent 35%);
            animation: vSplashBg .6s ease-out both;
        }
        .v-splash-wave {
            position: absolute; width: 140vmax; height: 140vmax; border-radius: 45%;
            filter: blur(2px); opacity: 0;
        }
        .v-splash-wave-a {
            top: -35%; left: -20%;
            background: radial-gradient(circle at 35% 35%, rgba(22,198,163,.28), rgba(7,94,80,0) 68%);
            animation: vWaveDrift 8s ease-in-out 0.5s infinite alternate, vFadeIn 1s ease-out .5s both;
        }
        .v-splash-wave-b {
            bottom: -45%; right: -25%;
            background: radial-gradient(circle at 65% 65%, rgba(127,255,212,.16), rgba(6,63,56,0) 70%);
            animation: vWaveDriftB 9s ease-in-out 0.7s infinite alternate, vFadeIn 1s ease-out .7s both;
        }
        .v-splash-glow {
            position: absolute; width: min(420px, 70vw); height: min(420px, 70vw);
            border-radius: 50%;
            background: radial-gradient(circle, rgba(127,255,212,.20) 0%, rgba(22,198,163,.08) 35%, transparent 72%);
            filter: blur(10px);
            animation: vGlow 2.8s ease-in-out 1s both;
        }
        .v-splash-content {
            position: relative; z-index: 2;
            display: flex; flex-direction: column; align-items: center; text-align: center;
            width: min(420px, 100%);
        }
        .v-splash-logo-wrap {
            position: relative;
            width: clamp(132px, 34vw, 188px); height: clamp(132px, 34vw, 188px);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 44px;
            animation: vLogoIn 1s cubic-bezier(.16,.84,.44,1) 1s both;
        }
        .v-splash-logo-wrap::before {
            content: ''; position: absolute; inset: -18%;
            border-radius: 40px;
            background: linear-gradient(145deg, rgba(255,255,255,.14), rgba(255,255,255,0));
            border: 1px solid rgba(255,255,255,.10);
            box-shadow: 0 20px 60px rgba(0,0,0,.18), inset 0 1px 0 rgba(255,255,255,.18);
            backdrop-filter: blur(2px);
        }
        .v-splash-logo {
            position: relative; width: 78%; height: 78%; object-fit: contain;
            filter: drop-shadow(0 10px 28px rgba(0,0,0,.22));
        }
        .v-splash-brand {
            font-size: clamp(28px, 6.5vw, 40px); font-weight: 800; letter-spacing: .02em;
            line-height: 1.1; margin: 0;
            color: #effffb;
            animation: vTextIn .8s ease-out 2s both;
        }
        .v-splash-brand span { color: #7fe6c6; }
        .v-splash-tagline {
            margin-top: 16px;
            font-size: clamp(13px, 3.2vw, 15px); line-height: 1.8;
            color: rgba(239,255,251,.78); font-weight: 500;
            max-width: 320px;
            animation: vTextIn .8s ease-out 2.25s both;
        }
        .v-splash-loader {
            margin-top: 40px;
            width: 120px; height: 3px; border-radius: 999px;
            background: rgba(255,255,255,.12); overflow: hidden;
            position: relative;
            animation: vFadeIn .5s ease-out 2.8s both;
        }
        .v-splash-loader::after {
            content: ''; position: absolute; inset: 0;
            width: 45%; border-radius: 999px;
            background: linear-gradient(90deg, transparent, #7fe6c6, transparent);
            animation: vLoader 1.2s ease-in-out 2.8s infinite;
        }
        .v-splash-powered {
            position: absolute; bottom: max(22px, env(safe-area-inset-bottom)); left: 0; right: 0;
            text-align: center;
            font-size: 11px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase;
            color: rgba(239,255,251,.48);
            animation: vFadeIn .8s ease-out 2.4s both;
        }
        @keyframes vSplashBg { from { opacity: 0; } to { opacity: 1; } }
        @keyframes vFadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes vTextIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes vLogoIn {
            from { opacity: 0; transform: scale(.84) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes vWaveDrift { from { transform: translate(0,0) rotate(0deg); } to { transform: translate(4%, 3%) rotate(8deg); } }
        @keyframes vWaveDriftB { from { transform: translate(0,0) rotate(0deg); } to { transform: translate(-4%, -2%) rotate(-6deg); } }
        @keyframes vGlow { 0% { opacity: 0; transform: scale(.9); } 30% { opacity: 1; transform: scale(1); } 100% { opacity: 1; transform: scale(1.04); } }
        @keyframes vLoader { from { transform: translateX(-140%); } to { transform: translateX(320%); } }

        @media (prefers-reduced-motion: reduce) {
            .fade-up, .fade-up-delay { animation: none !important; }
            .btn-primary, .btn-sso, .input-shell { transition: none !important; }
            .v-splash-bg, .v-splash-wave, .v-splash-glow, .v-splash-logo-wrap, .v-splash-brand, .v-splash-tagline, .v-splash-loader, .v-splash-loader::after, .v-splash-powered { animation: none !important; opacity: 1 !important; transform: none !important; }
            .v-splash { transition: none !important; }
        }
    </style>
</head>
<body class="min-h-screen antialiased">
    {{-- VEYRA RAPORT Splash Screen --}}
    <div id="vraport-splash" class="v-splash" aria-label="Memuat VEYRA RAPORT" role="status" aria-busy="true">
        <div class="v-splash-bg" aria-hidden="true">
            <div class="v-splash-wave v-splash-wave-a"></div>
            <div class="v-splash-wave v-splash-wave-b"></div>
        </div>
        <div class="v-splash-glow" aria-hidden="true"></div>
        <div class="v-splash-content">
            <div class="v-splash-logo-wrap">
                <img src="{{ asset('refrensi/logo-veyra-raport.png') }}" alt="Logo VEYRA RAPORT" class="v-splash-logo" width="160" height="160" fetchpriority="high" decoding="async">
            </div>
            <p class="v-splash-brand">VEYRA <span>RAPORT</span></p>
            <p class="v-splash-tagline">Digitalisasi Raport, Untuk Pendidikan Lebih Baik.</p>
            <div class="v-splash-loader" aria-hidden="true"></div>
        </div>
        <p class="v-splash-powered">Powered by VEYRA EDUCATE</p>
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
            var splash = document.getElementById('vraport-splash');
            if (splash) {
                var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                var started = (window.performance && performance.now) ? performance.now() : Date.now();
                var loaded = false;
                var minVisibleMs = 4200; // ensures brand sequence is visible; not a fake loading timer
                var hideSplash = function () {
                    if (!splash || splash.classList.contains('is-hiding')) return;
                    splash.classList.add('is-hiding');
                    splash.setAttribute('aria-busy', 'false');
                    setTimeout(function () {
                        if (splash && splash.parentNode) splash.parentNode.removeChild(splash);
                    }, 700);
                };
                var tryHide = function () {
                    if (!loaded) return;
                    if (reduce) { hideSplash(); return; }
                    var now = (window.performance && performance.now) ? performance.now() : Date.now();
                    var wait = Math.max(0, minVisibleMs - (now - started));
                    // Wait for real load first, then keep visible only until brand sequence is readable.
                    setTimeout(hideSplash, wait);
                };
                var onReady = function () { loaded = true; tryHide(); };
                if (document.readyState === 'complete') {
                    onReady();
                } else {
                    window.addEventListener('load', onReady, { once: true });
                    // Safety fallback only if load event never fires.
                    setTimeout(onReady, 4000);
                }
            }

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
