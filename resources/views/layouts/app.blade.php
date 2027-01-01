<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f5f4a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="VEYRA RAPORT">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('refrensi/logo-veyra-raport.png') }}">
    <title>@yield('title', 'VEYRA RAPORT')</title>
    <link rel="icon" type="image/png" href="{{ asset('refrensi/logo-veyra-raport.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        :focus-visible {
            outline: 2px solid #1f9d6a;
            outline-offset: 2px;
            border-radius: 4px;
        }
        .flash-alert {
            animation: flash-in 0.25s ease-out;
        }
        @keyframes flash-in {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .flash-alert.is-leaving {
            opacity: 0;
            transform: translateY(-6px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f6faf8] min-h-screen text-slate-800">
    @if(request('embed'))
        <style>
            #sidebar, #sidebarBackdrop, header.sticky, .mobile-bottom-nav { display: none !important; }
            .md\:ml-64 { margin-left: 0 !important; }
            main { padding: 0 !important; overflow: visible !important; }
            .flex.h-screen.overflow-hidden { height: auto !important; overflow: visible !important; }
        </style>
    @endif
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-[100] focus:bg-white focus:text-primary focus:px-4 focus:py-2 focus:rounded-lg focus:shadow-lg focus:font-semibold">
        Lewati ke konten utama
    </a>
    @if(session()->has('impersonator_id'))
        <div class="bg-gradient-to-r from-amber-600 via-orange-600 to-amber-700 text-white px-6 py-2.5 text-xs font-medium flex items-center justify-between shadow-lg sticky top-0 z-50">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
                </span>
                <i class="fa-solid fa-user-ninja text-sm"></i>
                <span><strong>Mode Penyamaran:</strong> Anda sedang mengakses sebagai <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->school->name ?? 'Lembaga' }}).</span>
            </div>
            <form method="POST" action="{{ route('impersonate.leave') }}" class="inline">
                @csrf
                <button type="submit" class="bg-white hover:bg-amber-50 text-gray-900 font-bold px-3 py-1 rounded-md transition shadow text-xs flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-arrow-right-from-bracket text-red-600"></i>
                    <span>Kembali ke Super Admin</span>
                </button>
            </form>
        </div>
    @endif

    <div class="flex h-screen overflow-hidden">

        {{-- Mobile sidebar backdrop --}}
        <div id="sidebarBackdrop" class="fixed inset-0 bg-gray-900/50 z-20 hidden md:hidden" aria-hidden="true"></div>

        {{-- Sidebar --}}
        <aside id="sidebar" aria-label="Navigasi utama" class="text-white w-64 flex-shrink-0 fixed inset-y-0 left-0 z-30 transform -translate-x-full md:translate-x-0 transition-transform duration-200 ease-in-out flex flex-col" style="background: linear-gradient(180deg, #0f4d40 0%, #13614f 45%, #167a5d 100%);">
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center overflow-hidden p-1 shrink-0">
                        <img src="{{ asset('refrensi/logo-veyra-raport.png') }}" alt="Logo VEYRA RAPORT" class="w-full h-full object-contain">
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-emerald-100/80">Veyra Educate</p>
                        <h1 class="text-base font-extrabold tracking-wide truncate text-white" title="{{ auth()->user()->school->name ?? 'VEYRA RAPORT' }}">
                            {{ auth()->user()->school->name ?? 'VEYRA RAPORT' }}
                        </h1>
                    </div>
                </div>
                <p class="text-emerald-100/75 text-xs mt-3">
                    @if(auth()->user()->role === 'super_admin')
                        Platform Administrator
                    @else
                        {{ auth()->user()->school->code ?? 'Lembaga Pendidikan' }}
                    @endif
                </p>
            </div>

            <nav class="flex-1 overflow-y-auto py-4">
                <ul class="space-y-1 px-3">
                    @if(auth()->user()->role === 'student')
                    <li>
                        <a href="{{ route('student.portal') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('student.portal*') ? 'bg-white/15 font-semibold text-emerald-300' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-graduation-cap w-5 text-center text-emerald-300"></i>
                            <span>Rapor Hasil Belajar</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('student.p5') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('student.p5*') ? 'bg-white/15 font-semibold text-amber-300' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-award w-5 text-center text-amber-300"></i>
                            <span>Rapor Projek P5</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('student.skl.download') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('student.skl*') ? 'bg-white/15 font-semibold text-emerald-300' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-certificate w-5 text-center text-emerald-300"></i>
                            <span>Surat Kelulusan (SKL)</span>
                        </a>
                    </li>
                    @else
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('dashboard') ? 'bg-white/15 font-semibold' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-chart-line w-5 text-center"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    @if(auth()->user()->role === 'super_admin')
                    <li class="pt-3 pb-1 px-4 text-[10px] font-bold text-emerald-100/70 uppercase tracking-wider">
                        Super Admin
                    </li>
                    <li>
                        <a href="{{ route('schools.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('schools.*') ? 'bg-white/15 font-semibold text-amber-300' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-school-flag w-5 text-center text-amber-300"></i>
                            <span>Kelola Lembaga</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('schools.export') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition text-emerald-50/90">
                            <i class="fa-solid fa-file-csv w-5 text-center text-emerald-300"></i>
                            <span>Ekspor Data Mitra</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('backups.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('backups.*') ? 'bg-white/15 font-semibold text-indigo-300' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-database w-5 text-center text-indigo-300"></i>
                            <span>Cadangan Database</span>
                        </a>
                    </li>
                    @endif

                    @if(in_array(auth()->user()->role, ['school_admin', 'super_admin']))
                    <li class="pt-3 pb-1 px-4 text-[10px] font-bold text-emerald-100/70 uppercase tracking-wider">
                        Data Master
                    </li>
                    <li>
                        <a href="{{ route('school.profile') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('school.profile*') ? 'bg-white/15 font-semibold text-emerald-300' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-building-columns w-5 text-center text-emerald-300"></i>
                            <span>Profil & Kop Sekolah</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('academic-years.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('academic-years.*') ? 'bg-white/15 font-semibold' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-calendar-days w-5 text-center"></i>
                            <span>Tahun Pelajaran</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('teachers.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('teachers.*') ? 'bg-white/15 font-semibold' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-chalkboard-user w-5 text-center"></i>
                            <span>Guru & Staf</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('classes.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('classes.*') ? 'bg-white/15 font-semibold' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-users-rectangle w-5 text-center"></i>
                            <span>Data Kelas</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('students.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('students.*') ? 'bg-white/15 font-semibold' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-user-graduate w-5 text-center"></i>
                            <span>Data Siswa</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('subjects.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('subjects.*') ? 'bg-white/15 font-semibold' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-book w-5 text-center"></i>
                            <span>Mata Pelajaran</span>
                        </a>
                    </li>
                    @endif

                    <li class="pt-3 pb-1 px-4 text-[10px] font-bold text-emerald-100/70 uppercase tracking-wider">
                        Akademik & Rapor
                    </li>
                    <li>
                        <a href="{{ route('scores.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('scores.*') ? 'bg-white/15 font-semibold' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-pen-to-square w-5 text-center"></i>
                            <span>Input Nilai</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('reports.index') ? 'bg-white/15 font-semibold' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-file-lines w-5 text-center"></i>
                            <span>Rekap Rapor</span>
                        </a>
                        <a href="{{ route('reports.bintang-kelas') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('reports.bintang-kelas*') ? 'bg-white/15 font-semibold' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-award w-5 text-center"></i>
                            <span>Piagam Bintang Kelas</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('p5.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('p5.*') ? 'bg-white/15 font-semibold text-amber-300' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-award w-5 text-center text-amber-300"></i>
                            <span>Projek P5 (Merdeka)</span>
                        </a>
                    </li>
                    @if(in_array(auth()->user()->role, ['school_admin', 'super_admin']))
                    <li>
                        <a href="{{ route('graduation.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('graduation.*') ? 'bg-white/15 font-semibold text-emerald-300' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-graduation-cap w-5 text-center text-emerald-300"></i>
                            <span>Kelulusan & SKL</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('school-announcements.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition {{ request()->routeIs('school-announcements.*') ? 'bg-white/15 font-semibold text-sky-300' : 'text-emerald-50/90' }}">
                            <i class="fa-solid fa-bullhorn w-5 text-center text-sky-300"></i>
                            <span>Pengumuman Sekolah</span>
                        </a>
                    </li>
                    @endif
                    @endif
                </ul>
            </nav>

            <div class="p-4 border-t border-white/10 text-xs text-emerald-100/70 text-center">
                &copy; {{ date('Y') }} E-Rapor v2.5
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0 md:ml-64">

            {{-- Header --}}
            <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-20">
                <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4">
                    <div class="flex items-center gap-4">
                        <button id="sidebarToggle" aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu navigasi" class="md:hidden text-gray-600 hover:text-primary p-1.5 -ml-1.5 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500">
                            <i class="fa-solid fa-bars text-xl" aria-hidden="true"></i>
                        </button>
                        <h2 class="text-lg font-semibold text-gray-800">@yield('header-title', 'Dashboard')</h2>
                    </div>

                    <div class="flex items-center gap-3 md:gap-4">
                        @if(auth()->user()->role === 'super_admin')
                            {{-- Global School Context Switcher --}}
                            <form method="POST" action="{{ route('schools.switch-context') }}" class="hidden lg:flex items-center gap-1.5">
                                @csrf
                                <div class="relative flex items-center">
                                    <i class="fa-solid fa-filter absolute left-2.5 text-xs text-primary"></i>
                                    <select name="school_id" onchange="this.form.submit()" class="pl-7 pr-6 py-1.5 text-xs rounded-lg border {{ session('superadmin_active_school_id') ? 'border-primary bg-emerald-50 text-emerald-900 font-bold' : 'border-gray-200 bg-gray-50 text-gray-700 font-medium' }} outline-none focus:ring-2 focus:ring-primary cursor-pointer max-w-[200px] truncate" title="Filter seluruh modul master berdasarkan lembaga tertentu">
                                        <option value="all">🌐 Semua Lembaga Mitra</option>
                                        @foreach(\App\Models\School::orderBy('name')->get() as $s)
                                            <option value="{{ $s->id }}" {{ session('superadmin_active_school_id') == $s->id ? 'selected' : '' }}>
                                                {{ $s->name }} ({{ $s->level }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @if(session()->has('superadmin_active_school_id'))
                                    <button type="submit" name="school_id" value="all" title="Reset filter lembaga" class="text-red-500 hover:text-red-700 text-xs px-2 py-1 bg-red-50 hover:bg-red-100 rounded-lg font-semibold flex items-center gap-1 transition">
                                        <i class="fa-solid fa-xmark"></i>
                                        <span>Reset</span>
                                    </button>
                                @endif
                            </form>

                            <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                <i class="fa-solid fa-crown text-[10px]"></i>
                                Super Admin
                            </span>
                        @elseif(auth()->user()->school)
                            <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                <i class="fa-solid fa-building-columns text-[10px]"></i>
                                {{ auth()->user()->school->name }}
                            </span>
                        @endif

                        <div class="relative" id="profileDropdownWrap">
                            <button type="button" id="profileDropdownToggle" aria-haspopup="menu" aria-expanded="false" aria-controls="profileDropdownMenu"
                                class="flex items-center gap-3 p-1.5 pr-2.5 rounded-xl hover:bg-gray-100/80 transition group cursor-pointer">
                                <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white font-bold text-sm shadow-sm group-hover:scale-105 transition">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="hidden sm:block text-left">
                                    <p class="text-sm font-semibold text-gray-800 group-hover:text-primary transition flex items-center gap-1.5">
                                        <span>{{ auth()->user()->name ?? 'User' }}</span>
                                        <i class="fa-solid fa-chevron-down text-gray-400 group-hover:text-primary text-[10px] transition" aria-hidden="true"></i>
                                    </p>
                                    <p class="text-[11px] text-gray-400 capitalize">{{ str_replace('_', ' ', auth()->user()->role ?? '-') }}</p>
                                </div>
                                <i class="fa-solid fa-chevron-down text-gray-400 text-[10px] sm:hidden" aria-hidden="true"></i>
                            </button>

                            <div id="profileDropdownMenu" role="menu" aria-label="Menu profil"
                                class="hidden absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-2xl shadow-lg shadow-gray-200/60 p-2 z-40">
                                <div class="px-3 py-2 border-b border-gray-100 mb-1">
                                    <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name ?? 'User' }}</p>
                                    <p class="text-[11px] text-gray-500 truncate">{{ auth()->user()->email ?? '' }}</p>
                                </div>
                                <a href="{{ route('profile.show') }}" role="menuitem"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <i class="fa-solid fa-user-gear w-4 text-center text-gray-400" aria-hidden="true"></i>
                                    <span>Profil & Pengaturan</span>
                                </a>
                                <div class="my-1 border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" role="menuitem"
                                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-red-600 hover:bg-red-50 transition cursor-pointer">
                                        <i class="fa-solid fa-right-from-bracket w-4 text-center" aria-hidden="true"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- System Announcement (Broadcast) --}}
            @php
                $globalAnnouncementActive = \App\Models\PlatformSetting::get('announcement_active', '0') === '1';
                $announcementTitle = \App\Models\PlatformSetting::get('announcement_title');
                $announcementMessage = \App\Models\PlatformSetting::get('announcement_message');
                $announcementType = \App\Models\PlatformSetting::get('announcement_type', 'info');
                $annColors = [
                    'info'    => 'bg-emerald-50 border-emerald-200 text-emerald-900',
                    'warning' => 'bg-amber-50 border-amber-200 text-amber-900',
                    'success' => 'bg-emerald-50 border-emerald-200 text-emerald-900',
                    'danger'  => 'bg-red-50 border-red-200 text-red-900',
                ];
                $annIcons = [
                    'info'    => 'fa-solid fa-circle-info text-blue-600',
                    'warning' => 'fa-solid fa-triangle-exclamation text-amber-600',
                    'success' => 'fa-solid fa-circle-check text-emerald-600',
                    'danger'  => 'fa-solid fa-circle-exclamation text-red-600',
                ];
            @endphp
            @if($globalAnnouncementActive && $announcementMessage)
                <div class="mx-4 sm:mx-6 mt-4 p-4 rounded-xl border flex items-start justify-between shadow-sm {{ $annColors[$announcementType] ?? $annColors['info'] }}">
                    <div class="flex items-start gap-3">
                        <i class="{{ $annIcons[$announcementType] ?? $annIcons['info'] }} text-lg mt-0.5"></i>
                        <div>
                            @if($announcementTitle)
                                <h4 class="font-bold text-sm">{{ $announcementTitle }}</h4>
                            @endif
                            <p class="text-xs mt-0.5 whitespace-pre-line leading-relaxed">{{ $announcementMessage }}</p>
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-600 text-xs p-1" title="Tutup">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            @endif

            {{-- Active School Context Banner for Super Admin --}}
            @if(auth()->user()->role === 'super_admin' && session()->has('superadmin_active_school_id'))
                @php
                    $activeContextSchool = \App\Models\School::find(session('superadmin_active_school_id'));
                @endphp
                @if($activeContextSchool)
                    <div class="mx-4 sm:mx-6 mt-4 px-4 py-2 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center justify-between text-xs text-emerald-800 shadow-sm">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-building-columns text-emerald-600"></i>
                            <span>Menampilkan data khusus lembaga: <strong>{{ $activeContextSchool->name }}</strong> (Kode: {{ $activeContextSchool->code }})</span>
                        </div>
                        <form method="POST" action="{{ route('schools.switch-context') }}" class="inline">
                            @csrf
                            <input type="hidden" name="school_id" value="all">
                            <button type="submit" class="text-emerald-700 hover:text-emerald-900 underline font-semibold cursor-pointer">
                                Tampilkan Semua Lembaga
                            </button>
                        </form>
                    </div>
                @endif
            @endif

            {{-- Page Content --}}
            <main id="main-content" class="flex-1 overflow-y-auto overflow-x-hidden p-4 sm:p-6 {{ in_array(auth()->user()->role, ['teacher', 'student']) ? 'pb-24 md:pb-6' : '' }}">
                @php
                    $flashTypes = [
                        'success' => ['bg-emerald-50', 'border-emerald-200', 'text-emerald-800', 'fa-circle-check', 'text-emerald-500'],
                        'info'    => ['bg-blue-50', 'border-blue-200', 'text-emerald-800', 'fa-circle-info', 'text-blue-500'],
                        'warning' => ['bg-amber-50', 'border-amber-200', 'text-amber-900', 'fa-triangle-exclamation', 'text-amber-500'],
                        'error'   => ['bg-red-50', 'border-red-200', 'text-red-800', 'fa-circle-exclamation', 'text-red-500'],
                    ];
                @endphp

                @foreach($flashTypes as $flashKey => $flashStyle)
                    @if(session()->has($flashKey))
                        <div role="alert" data-flash class="flash-alert mb-4 {{ $flashStyle[0] }} {{ $flashStyle[1] }} {{ $flashStyle[2] }} border px-4 py-3 rounded-xl shadow-sm flex items-start gap-3">
                            <i class="fa-solid {{ $flashStyle[3] }} {{ $flashStyle[4] }} mt-0.5" aria-hidden="true"></i>
                            <p class="text-sm flex-1 whitespace-pre-line">{{ session($flashKey) }}</p>
                            <button type="button" data-flash-close class="text-gray-400 hover:text-gray-600 transition p-1 -m-1 rounded" aria-label="Tutup notifikasi">
                                <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                            </button>
                        </div>
                    @endif
                @endforeach

                @if($errors->any())
                    <div role="alert" data-flash class="flash-alert mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl shadow-sm flex items-start gap-3">
                        <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5" aria-hidden="true"></i>
                        <div class="text-sm flex-1">
                            <p class="font-semibold">Periksa kembali isian Anda:</p>
                            <ul class="mt-1 list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" data-flash-close class="text-gray-400 hover:text-gray-600 transition p-1 -m-1 rounded" aria-label="Tutup notifikasi">
                            <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @if(auth()->user()->role === 'teacher')
    {{-- Mobile Bottom Navigation (teacher) --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 border-t border-emerald-100/80 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/85 shadow-[0_-8px_24px_rgba(15,23,42,0.06)]" style="padding-bottom: env(safe-area-inset-bottom);">
        <div class="grid grid-cols-5 items-end px-2 pt-2 pb-1.5 max-w-lg mx-auto">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 py-2 rounded-xl {{ request()->routeIs('dashboard') ? 'text-emerald-700' : 'text-gray-400' }}">
                <div class="h-9 w-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('dashboard') ? 'bg-emerald-50 ring-1 ring-emerald-100' : '' }}"><i class="fa-solid fa-house text-[18px]"></i></div>
                <span class="text-[10px] font-semibold leading-none">Beranda</span>
            </a>
            <a href="{{ route('scores.index') }}" class="flex flex-col items-center gap-1 py-2 rounded-xl {{ request()->routeIs('scores.*') ? 'text-emerald-700' : 'text-gray-400' }}">
                <div class="h-9 w-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('scores.*') ? 'bg-emerald-50 ring-1 ring-emerald-100' : '' }}"><i class="fa-solid fa-pen-to-square text-[18px]"></i></div>
                <span class="text-[10px] font-semibold leading-none">Nilai</span>
            </a>
            <a href="{{ route('reports.index') }}" class="flex flex-col items-center gap-1 py-2 rounded-xl {{ request()->routeIs('reports.*') ? 'text-emerald-700' : 'text-gray-400' }}">
                <div class="h-9 w-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('reports.*') ? 'bg-emerald-50 ring-1 ring-emerald-100' : '' }}"><i class="fa-solid fa-file-lines text-[18px]"></i></div>
                <span class="text-[10px] font-semibold leading-none">Rapor</span>
            </a>
            <a href="{{ route('p5.index') }}" class="flex flex-col items-center gap-1 py-2 rounded-xl {{ request()->routeIs('p5.*') ? 'text-emerald-700' : 'text-gray-400' }}">
                <div class="h-9 w-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('p5.*') ? 'bg-emerald-50 ring-1 ring-emerald-100' : '' }}"><i class="fa-solid fa-shapes text-[18px]"></i></div>
                <span class="text-[10px] font-semibold leading-none">Projek P5</span>
            </a>
            <button type="button" id="teacherMoreBtn" class="flex flex-col items-center gap-1 py-2 rounded-xl text-gray-400" aria-haspopup="dialog" aria-controls="teacherMoreSheet" aria-expanded="false">
                <div class="h-9 w-9 rounded-2xl flex items-center justify-center"><i class="fa-solid fa-ellipsis text-[18px]"></i></div>
                <span class="text-[10px] font-semibold leading-none">Lainnya</span>
            </button>
        </div>
    </nav>
    <div id="teacherMoreSheet" class="md:hidden fixed inset-0 z-50 hidden">
        <div id="teacherMoreBackdrop" class="absolute inset-0 bg-slate-900/40"></div>
        <div class="absolute inset-x-0 bottom-0 rounded-t-[28px] bg-white border-t border-gray-100 shadow-2xl p-5 pb-8 max-w-lg mx-auto" style="padding-bottom: calc(env(safe-area-inset-bottom) + 1.5rem);">
            <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-gray-200"></div>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-bold text-gray-800">Menu Lainnya</p>
                    <p class="text-[11px] text-gray-500">Akses fitur lain yang tersedia.</p>
                </div>
                <button type="button" id="teacherMoreClose" class="h-9 w-9 rounded-xl bg-gray-100 text-gray-500"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('classes.index') }}" class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-gray-50/70 p-3.5 text-sm font-medium text-gray-700"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700"><i class="fa-solid fa-school"></i></span><span>Kelas</span></a>
                <a href="{{ route('students.index') }}" class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-gray-50/70 p-3.5 text-sm font-medium text-gray-700"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700"><i class="fa-solid fa-user-graduate"></i></span><span>Siswa</span></a>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-gray-50/70 p-3.5 text-sm font-medium text-gray-700"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><i class="fa-solid fa-house"></i></span><span>Beranda</span></a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 rounded-2xl border border-red-100 bg-red-50/60 p-3.5 text-sm font-medium text-red-700"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-red-600"><i class="fa-solid fa-arrow-right-from-bracket"></i></span><span>Logout</span></button>
                </form>
            </div>
        </div>
    </div>
    <script>
        (function(){
            const btn = document.getElementById('teacherMoreBtn');
            const sheet = document.getElementById('teacherMoreSheet');
            const close = document.getElementById('teacherMoreClose');
            const backdrop = document.getElementById('teacherMoreBackdrop');
            if(!btn || !sheet) return;
            const open = () => { sheet.classList.remove('hidden'); btn.setAttribute('aria-expanded','true'); };
            const hide = () => { sheet.classList.add('hidden'); btn.setAttribute('aria-expanded','false'); };
            btn.addEventListener('click', open);
            close && close.addEventListener('click', hide);
            backdrop && backdrop.addEventListener('click', hide);
        })();
    </script>
    @endif

    @if(auth()->user()->role === 'student')
    {{-- Mobile Bottom Navigation (student) --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 border-t border-emerald-100/80 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/85 shadow-[0_-8px_24px_rgba(15,23,42,0.06)]" style="padding-bottom: env(safe-area-inset-bottom);">
        <div class="grid grid-cols-4 items-end px-2 pt-2 pb-1.5 max-w-lg mx-auto">
            <a href="{{ route('student.portal') }}" class="flex flex-col items-center gap-1 py-2 rounded-xl {{ request()->routeIs('student.portal*') ? 'text-emerald-700' : 'text-gray-400' }}">
                <div class="h-9 w-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('student.portal*') ? 'bg-emerald-50 ring-1 ring-emerald-100' : '' }}"><i class="fa-solid fa-house text-[18px]"></i></div>
                <span class="text-[10px] font-semibold leading-none">Beranda</span>
            </a>
            <a href="{{ route('student.p5') }}" class="flex flex-col items-center gap-1 py-2 rounded-xl {{ request()->routeIs('student.p5*') ? 'text-emerald-700' : 'text-gray-400' }}">
                <div class="h-9 w-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('student.p5*') ? 'bg-emerald-50 ring-1 ring-emerald-100' : '' }}"><i class="fa-solid fa-shapes text-[18px]"></i></div>
                <span class="text-[10px] font-semibold leading-none">Projek P5</span>
            </a>
            <a href="{{ route('student.skl.download') }}" class="flex flex-col items-center gap-1 py-2 rounded-xl {{ request()->routeIs('student.skl*') ? 'text-emerald-700' : 'text-gray-400' }}">
                <div class="h-9 w-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('student.skl*') ? 'bg-emerald-50 ring-1 ring-emerald-100' : '' }}"><i class="fa-solid fa-certificate text-[18px]"></i></div>
                <span class="text-[10px] font-semibold leading-none">SKL</span>
            </a>
            <button type="button" id="studentMoreBtn" class="flex flex-col items-center gap-1 py-2 rounded-xl text-gray-400" aria-haspopup="dialog" aria-controls="studentMoreSheet" aria-expanded="false">
                <div class="h-9 w-9 rounded-2xl flex items-center justify-center"><i class="fa-solid fa-ellipsis text-[18px]"></i></div>
                <span class="text-[10px] font-semibold leading-none">Lainnya</span>
            </button>
        </div>
    </nav>
    <div id="studentMoreSheet" class="md:hidden fixed inset-0 z-50 hidden">
        <div id="studentMoreBackdrop" class="absolute inset-0 bg-slate-900/40"></div>
        <div class="absolute inset-x-0 bottom-0 rounded-t-[28px] bg-white border-t border-gray-100 shadow-2xl p-5 pb-8 max-w-lg mx-auto" style="padding-bottom: calc(env(safe-area-inset-bottom) + 1.5rem);">
            <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-gray-200"></div>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-bold text-gray-800">Menu Siswa</p>
                    <p class="text-[11px] text-gray-500">Akses cepat fitur siswa.</p>
                </div>
                <button type="button" id="studentMoreClose" class="h-9 w-9 rounded-xl bg-gray-100 text-gray-500"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('student.portal') }}" class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-gray-50/70 p-3.5 text-sm font-medium text-gray-700"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><i class="fa-solid fa-graduation-cap"></i></span><span>Rapor</span></a>
                <a href="{{ route('student.p5') }}" class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-gray-50/70 p-3.5 text-sm font-medium text-gray-700"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700"><i class="fa-solid fa-shapes"></i></span><span>Projek P5</span></a>
                <a href="{{ route('student.skl.download') }}" class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-gray-50/70 p-3.5 text-sm font-medium text-gray-700"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700"><i class="fa-solid fa-certificate"></i></span><span>SKL</span></a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 rounded-2xl border border-red-100 bg-red-50/60 p-3.5 text-sm font-medium text-red-700"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-red-600"><i class="fa-solid fa-arrow-right-from-bracket"></i></span><span>Logout</span></button>
                </form>
            </div>
        </div>
    </div>
    <script>
        (function(){
            const btn = document.getElementById('studentMoreBtn');
            const sheet = document.getElementById('studentMoreSheet');
            const close = document.getElementById('studentMoreClose');
            const backdrop = document.getElementById('studentMoreBackdrop');
            if(!btn || !sheet) return;
            const open = () => { sheet.classList.remove('hidden'); btn.setAttribute('aria-expanded','true'); };
            const hide = () => { sheet.classList.add('hidden'); btn.setAttribute('aria-expanded','false'); };
            btn.addEventListener('click', open);
            close && close.addEventListener('click', hide);
            backdrop && backdrop.addEventListener('click', hide);
        })();
    </script>
    @endif

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('sidebarToggle');
            const backdrop = document.getElementById('sidebarBackdrop');

            function setSidebarOpen(open) {
                if (!sidebar) return;
                sidebar.classList.toggle('-translate-x-full', !open);
                toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (backdrop) {
                    backdrop.classList.toggle('hidden', !open);
                }
                document.body.style.overflow = open && window.innerWidth < 768 ? 'hidden' : '';
            }

            toggle?.addEventListener('click', () => {
                setSidebarOpen(sidebar.classList.contains('-translate-x-full'));
            });

            backdrop?.addEventListener('click', () => setSidebarOpen(false));

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && window.innerWidth < 768) {
                    setSidebarOpen(false);
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    if (backdrop) backdrop.classList.add('hidden');
                    document.body.style.overflow = '';
                }
            });

            // Profile dropdown
            const profileToggle = document.getElementById('profileDropdownToggle');
            const profileMenu = document.getElementById('profileDropdownMenu');
            const profileWrap = document.getElementById('profileDropdownWrap');

            function setProfileDropdown(open) {
                if (!profileMenu || !profileToggle) return;
                profileMenu.classList.toggle('hidden', !open);
                profileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            profileToggle?.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = profileToggle.getAttribute('aria-expanded') === 'true';
                setProfileDropdown(!isOpen);
            });

            document.addEventListener('click', (e) => {
                if (profileWrap && !profileWrap.contains(e.target)) {
                    setProfileDropdown(false);
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') setProfileDropdown(false);
            });

            // Flash messages: dismiss button + auto-hide.
            document.querySelectorAll('[data-flash]').forEach((alert) => {
                const dismiss = () => {
                    alert.classList.add('is-leaving');
                    setTimeout(() => alert.remove(), 250);
                };

                alert.querySelector('[data-flash-close]')?.addEventListener('click', dismiss);

                if (!alert.querySelector('ul')) {
                    setTimeout(dismiss, 8000);
                }
            });
        })();
    </script>
    @stack('scripts')
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            });
        }
    </script>
</body>
</html>
