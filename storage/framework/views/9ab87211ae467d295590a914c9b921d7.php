<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'E-Rapor'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#3b82f6',
                    }
                }
            }
        }
    </script>
    <style>
        :focus-visible {
            outline: 2px solid #2563eb;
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
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gray-100 min-h-screen">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-[100] focus:bg-white focus:text-primary focus:px-4 focus:py-2 focus:rounded-lg focus:shadow-lg focus:font-semibold">
        Lewati ke konten utama
    </a>
    <?php if(session()->has('impersonator_id')): ?>
        <div class="bg-gradient-to-r from-amber-600 via-orange-600 to-amber-700 text-white px-6 py-2.5 text-xs font-medium flex items-center justify-between shadow-lg sticky top-0 z-50">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
                </span>
                <i class="fa-solid fa-user-ninja text-sm"></i>
                <span><strong>Mode Penyamaran:</strong> Anda sedang mengakses sebagai <strong><?php echo e(auth()->user()->name); ?></strong> (<?php echo e(auth()->user()->school->name ?? 'Lembaga'); ?>).</span>
            </div>
            <form method="POST" action="<?php echo e(route('impersonate.leave')); ?>" class="inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="bg-white hover:bg-amber-50 text-gray-900 font-bold px-3 py-1 rounded-md transition shadow text-xs flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-arrow-right-from-bracket text-red-600"></i>
                    <span>Kembali ke Super Admin</span>
                </button>
            </form>
        </div>
    <?php endif; ?>

    <div class="flex h-screen overflow-hidden">

        
        <div id="sidebarBackdrop" class="fixed inset-0 bg-gray-900/50 z-20 hidden md:hidden" aria-hidden="true"></div>

        
        <aside id="sidebar" aria-label="Navigasi utama" class="bg-primary text-white w-64 flex-shrink-0 fixed inset-y-0 left-0 z-30 transform -translate-x-full md:translate-x-0 transition-transform duration-200 ease-in-out flex flex-col">
            <div class="p-6 border-b border-blue-700">
                <div class="flex items-center gap-2 mb-1">
                    <span class="bg-blue-500 text-white text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded">Veyra Educate</span>
                </div>
                <h1 class="text-xl font-bold tracking-wide truncate" title="<?php echo e(auth()->user()->school->name ?? 'E-RAPOR'); ?>">
                    <?php echo e(auth()->user()->school->name ?? 'E-RAPOR'); ?>

                </h1>
                <p class="text-blue-200 text-xs mt-1">
                    <?php if(auth()->user()->role === 'super_admin'): ?>
                        Platform Administrator
                    <?php else: ?>
                        <?php echo e(auth()->user()->school->code ?? 'Lembaga Pendidikan'); ?>

                    <?php endif; ?>
                </p>
            </div>

            <nav class="flex-1 overflow-y-auto py-4">
                <ul class="space-y-1 px-3">
                    <?php if(auth()->user()->role === 'student'): ?>
                    <li>
                        <a href="<?php echo e(route('student.portal')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('student.portal*') ? 'bg-blue-700 font-semibold text-emerald-300' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-graduation-cap w-5 text-center text-emerald-300"></i>
                            <span>Rapor Hasil Belajar</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('student.p5')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('student.p5*') ? 'bg-blue-700 font-semibold text-amber-300' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-award w-5 text-center text-amber-300"></i>
                            <span>Rapor Projek P5</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('student.skl.download')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('student.skl*') ? 'bg-blue-700 font-semibold text-emerald-300' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-certificate w-5 text-center text-emerald-300"></i>
                            <span>Surat Kelulusan (SKL)</span>
                        </a>
                    </li>
                    <?php else: ?>
                    <li>
                        <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('dashboard') ? 'bg-blue-700 font-semibold' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-chart-line w-5 text-center"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <?php if(auth()->user()->role === 'super_admin'): ?>
                    <li class="pt-3 pb-1 px-4 text-[10px] font-bold text-blue-300 uppercase tracking-wider">
                        Super Admin
                    </li>
                    <li>
                        <a href="<?php echo e(route('schools.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('schools.*') ? 'bg-blue-700 font-semibold text-amber-300' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-school-flag w-5 text-center text-amber-300"></i>
                            <span>Kelola Lembaga</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('schools.export')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition text-blue-100">
                            <i class="fa-solid fa-file-csv w-5 text-center text-emerald-300"></i>
                            <span>Ekspor Data Mitra</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('backups.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('backups.*') ? 'bg-blue-700 font-semibold text-indigo-300' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-database w-5 text-center text-indigo-300"></i>
                            <span>Cadangan Database</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if(in_array(auth()->user()->role, ['school_admin', 'super_admin'])): ?>
                    <li class="pt-3 pb-1 px-4 text-[10px] font-bold text-blue-300 uppercase tracking-wider">
                        Data Master
                    </li>
                    <li>
                        <a href="<?php echo e(route('school.profile')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('school.profile*') ? 'bg-blue-700 font-semibold text-emerald-300' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-building-columns w-5 text-center text-emerald-300"></i>
                            <span>Profil & Kop Sekolah</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('academic-years.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('academic-years.*') ? 'bg-blue-700 font-semibold' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-calendar-days w-5 text-center"></i>
                            <span>Tahun Pelajaran</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('teachers.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('teachers.*') ? 'bg-blue-700 font-semibold' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-chalkboard-user w-5 text-center"></i>
                            <span>Guru & Staf</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('classes.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('classes.*') ? 'bg-blue-700 font-semibold' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-users-rectangle w-5 text-center"></i>
                            <span>Data Kelas</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('students.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('students.*') ? 'bg-blue-700 font-semibold' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-user-graduate w-5 text-center"></i>
                            <span>Data Siswa</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('subjects.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('subjects.*') ? 'bg-blue-700 font-semibold' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-book w-5 text-center"></i>
                            <span>Mata Pelajaran</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="pt-3 pb-1 px-4 text-[10px] font-bold text-blue-300 uppercase tracking-wider">
                        Akademik & Rapor
                    </li>
                    <li>
                        <a href="<?php echo e(route('scores.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('scores.*') ? 'bg-blue-700 font-semibold' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-pen-to-square w-5 text-center"></i>
                            <span>Input Nilai</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('reports.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('reports.*') ? 'bg-blue-700 font-semibold' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-file-lines w-5 text-center"></i>
                            <span>Rekap Rapor</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('p5.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('p5.*') ? 'bg-blue-700 font-semibold text-amber-300' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-award w-5 text-center text-amber-300"></i>
                            <span>Projek P5 (Merdeka)</span>
                        </a>
                    </li>
                    <?php if(in_array(auth()->user()->role, ['school_admin', 'super_admin'])): ?>
                    <li>
                        <a href="<?php echo e(route('graduation.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('graduation.*') ? 'bg-blue-700 font-semibold text-emerald-300' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-graduation-cap w-5 text-center text-emerald-300"></i>
                            <span>Kelulusan & SKL</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('school-announcements.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-blue-700 transition <?php echo e(request()->routeIs('school-announcements.*') ? 'bg-blue-700 font-semibold text-sky-300' : 'text-blue-100'); ?>">
                            <i class="fa-solid fa-bullhorn w-5 text-center text-sky-300"></i>
                            <span>Pengumuman Sekolah</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php endif; ?>
                </ul>
            </nav>

            <div class="p-4 border-t border-blue-700 text-xs text-blue-300 text-center">
                &copy; <?php echo e(date('Y')); ?> E-Rapor v2.5
            </div>
        </aside>

        
        <div class="flex-1 flex flex-col md:ml-64">

            
            <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-20">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center gap-4">
                        <button id="sidebarToggle" aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu navigasi" class="md:hidden text-gray-600 hover:text-primary p-1.5 -ml-1.5 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <i class="fa-solid fa-bars text-xl" aria-hidden="true"></i>
                        </button>
                        <h2 class="text-lg font-semibold text-gray-800"><?php echo $__env->yieldContent('header-title', 'Dashboard'); ?></h2>
                    </div>

                    <div class="flex items-center gap-3 md:gap-4">
                        <?php if(auth()->user()->role === 'super_admin'): ?>
                            
                            <form method="POST" action="<?php echo e(route('schools.switch-context')); ?>" class="hidden lg:flex items-center gap-1.5">
                                <?php echo csrf_field(); ?>
                                <div class="relative flex items-center">
                                    <i class="fa-solid fa-filter absolute left-2.5 text-xs text-primary"></i>
                                    <select name="school_id" onchange="this.form.submit()" class="pl-7 pr-6 py-1.5 text-xs rounded-lg border <?php echo e(session('superadmin_active_school_id') ? 'border-primary bg-blue-50 text-blue-900 font-bold' : 'border-gray-200 bg-gray-50 text-gray-700 font-medium'); ?> outline-none focus:ring-2 focus:ring-primary cursor-pointer max-w-[200px] truncate" title="Filter seluruh modul master berdasarkan lembaga tertentu">
                                        <option value="all">🌐 Semua Lembaga Mitra</option>
                                        <?php $__currentLoopData = \App\Models\School::orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($s->id); ?>" <?php echo e(session('superadmin_active_school_id') == $s->id ? 'selected' : ''); ?>>
                                                <?php echo e($s->name); ?> (<?php echo e($s->level); ?>)
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <?php if(session()->has('superadmin_active_school_id')): ?>
                                    <button type="submit" name="school_id" value="all" title="Reset filter lembaga" class="text-red-500 hover:text-red-700 text-xs px-2 py-1 bg-red-50 hover:bg-red-100 rounded-lg font-semibold flex items-center gap-1 transition">
                                        <i class="fa-solid fa-xmark"></i>
                                        <span>Reset</span>
                                    </button>
                                <?php endif; ?>
                            </form>

                            <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                <i class="fa-solid fa-crown text-[10px]"></i>
                                Super Admin
                            </span>
                        <?php elseif(auth()->user()->school): ?>
                            <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                <i class="fa-solid fa-building-columns text-[10px]"></i>
                                <?php echo e(auth()->user()->school->name); ?>

                            </span>
                        <?php endif; ?>

                        <a href="<?php echo e(route('profile.show')); ?>" title="Pengaturan Akun & Profil" class="flex items-center gap-3 p-1.5 rounded-xl hover:bg-gray-100/80 transition group">
                            <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white font-bold text-sm shadow-sm group-hover:scale-105 transition">
                                <?php echo e(strtoupper(substr(auth()->user()->name ?? 'U', 0, 1))); ?>

                            </div>
                            <div class="hidden sm:block text-left">
                                <p class="text-sm font-semibold text-gray-800 group-hover:text-primary transition flex items-center gap-1.5">
                                    <span><?php echo e(auth()->user()->name ?? 'User'); ?></span>
                                    <i class="fa-solid fa-gear text-gray-400 group-hover:text-primary text-[11px] transition"></i>
                                </p>
                                <p class="text-[11px] text-gray-400 capitalize"><?php echo e(str_replace('_', ' ', auth()->user()->role ?? '-')); ?></p>
                            </div>
                        </a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="flex items-center gap-2 px-3 sm:px-4 py-2 text-sm text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span class="hidden sm:inline">Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            
            <?php
                $globalAnnouncementActive = \App\Models\PlatformSetting::get('announcement_active', '0') === '1';
                $announcementTitle = \App\Models\PlatformSetting::get('announcement_title');
                $announcementMessage = \App\Models\PlatformSetting::get('announcement_message');
                $announcementType = \App\Models\PlatformSetting::get('announcement_type', 'info');
                $annColors = [
                    'info'    => 'bg-blue-50 border-blue-200 text-blue-900',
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
            ?>
            <?php if($globalAnnouncementActive && $announcementMessage): ?>
                <div class="mx-6 mt-4 p-4 rounded-xl border flex items-start justify-between shadow-sm <?php echo e($annColors[$announcementType] ?? $annColors['info']); ?>">
                    <div class="flex items-start gap-3">
                        <i class="<?php echo e($annIcons[$announcementType] ?? $annIcons['info']); ?> text-lg mt-0.5"></i>
                        <div>
                            <?php if($announcementTitle): ?>
                                <h4 class="font-bold text-sm"><?php echo e($announcementTitle); ?></h4>
                            <?php endif; ?>
                            <p class="text-xs mt-0.5 whitespace-pre-line leading-relaxed"><?php echo e($announcementMessage); ?></p>
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-600 text-xs p-1" title="Tutup">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            <?php endif; ?>

            
            <?php if(auth()->user()->role === 'super_admin' && session()->has('superadmin_active_school_id')): ?>
                <?php
                    $activeContextSchool = \App\Models\School::find(session('superadmin_active_school_id'));
                ?>
                <?php if($activeContextSchool): ?>
                    <div class="mx-6 mt-4 px-4 py-2 bg-blue-50 border border-blue-200 rounded-lg flex items-center justify-between text-xs text-blue-800 shadow-sm">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-building-columns text-primary"></i>
                            <span>Menampilkan data khusus lembaga: <strong><?php echo e($activeContextSchool->name); ?></strong> (Kode: <?php echo e($activeContextSchool->code); ?>)</span>
                        </div>
                        <form method="POST" action="<?php echo e(route('schools.switch-context')); ?>" class="inline">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="school_id" value="all">
                            <button type="submit" class="text-blue-600 hover:text-blue-900 underline font-semibold cursor-pointer">
                                Tampilkan Semua Lembaga
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            
            <main id="main-content" class="flex-1 overflow-y-auto p-6">
                <?php
                    $flashTypes = [
                        'success' => ['bg-emerald-50', 'border-emerald-200', 'text-emerald-800', 'fa-circle-check', 'text-emerald-500'],
                        'info'    => ['bg-blue-50', 'border-blue-200', 'text-blue-800', 'fa-circle-info', 'text-blue-500'],
                        'warning' => ['bg-amber-50', 'border-amber-200', 'text-amber-900', 'fa-triangle-exclamation', 'text-amber-500'],
                        'error'   => ['bg-red-50', 'border-red-200', 'text-red-800', 'fa-circle-exclamation', 'text-red-500'],
                    ];
                ?>

                <?php $__currentLoopData = $flashTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flashKey => $flashStyle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(session()->has($flashKey)): ?>
                        <div role="alert" data-flash class="flash-alert mb-4 <?php echo e($flashStyle[0]); ?> <?php echo e($flashStyle[1]); ?> <?php echo e($flashStyle[2]); ?> border px-4 py-3 rounded-xl shadow-sm flex items-start gap-3">
                            <i class="fa-solid <?php echo e($flashStyle[3]); ?> <?php echo e($flashStyle[4]); ?> mt-0.5" aria-hidden="true"></i>
                            <p class="text-sm flex-1 whitespace-pre-line"><?php echo e(session($flashKey)); ?></p>
                            <button type="button" data-flash-close class="text-gray-400 hover:text-gray-600 transition p-1 -m-1 rounded" aria-label="Tutup notifikasi">
                                <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                            </button>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($errors->any()): ?>
                    <div role="alert" data-flash class="flash-alert mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl shadow-sm flex items-start gap-3">
                        <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5" aria-hidden="true"></i>
                        <div class="text-sm flex-1">
                            <p class="font-semibold">Periksa kembali isian Anda:</p>
                            <ul class="mt-1 list-disc list-inside space-y-0.5">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                        <button type="button" data-flash-close class="text-gray-400 hover:text-gray-600 transition p-1 -m-1 rounded" aria-label="Tutup notifikasi">
                            <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                        </button>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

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
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\vraport\resources\views/layouts/app.blade.php ENDPATH**/ ?>