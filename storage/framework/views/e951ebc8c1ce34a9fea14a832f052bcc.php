<?php $__env->startSection('title', 'Portal Rapor Siswa - ' . ($student->user->name ?? 'Siswa')); ?>
<?php $__env->startSection('header-title', 'Portal Hasil Belajar Siswa'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <?php
        $activeAnnouncements = \App\Models\Announcement::where('school_id', $student->school_id)
            ->whereIn('target_role', ['all', 'student'])
            ->orderByDesc('is_pinned')
            ->latest()
            ->take(2)
            ->get();
        $studentSkl = \App\Models\SklRecord::where('student_id', $student->id)->latest()->first();
    ?>

    <?php if(!$student->is_cleared): ?>
        <div class="bg-gradient-to-r from-amber-600 via-orange-600 to-rose-600 rounded-2xl p-5 text-white shadow-md flex items-start gap-4 animate-fade-in">
            <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
            <div class="flex-1 text-xs space-y-1">
                <span class="px-2 py-0.5 rounded bg-black/20 text-[10px] font-black uppercase tracking-wider text-amber-100">
                    Akses Unduh Dokumen Ditangguhkan
                </span>
                <h4 class="font-bold text-sm mt-0.5">Pemberitahuan Tanggungan Administrasi / Perpustakaan</h4>
                <p class="text-amber-100 leading-relaxed">
                    <?php echo e($student->clearance_notes ?: 'Anda masih memiliki tanggungan di sekolah. Silakan menyelesaikan urusan administrasi atau peminjaman buku di ruang Tata Usaha untuk mengaktifkan kembali unduh berkas resmi.'); ?>

                </p>
            </div>
        </div>
    <?php endif; ?>

    <?php if($studentSkl): ?>
        <div class="bg-gradient-to-r from-amber-600 via-yellow-600 to-amber-700 rounded-2xl p-6 text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4 animate-fade-in">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-2xl text-amber-200 shrink-0">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded bg-black/20 text-[10px] font-black uppercase tracking-wider text-amber-100">
                            Kelulusan Resmi
                        </span>
                        <span class="text-xs text-amber-100 font-mono">No: <?php echo e($studentSkl->letter_number); ?></span>
                    </div>
                    <h3 class="text-lg font-bold mt-0.5">Surat Keterangan Lulus (SKL) Telah Diterbitkan</h3>
                    <p class="text-xs text-amber-100 mt-0.5">
                        Status Kelulusan: <strong class="underline"><?php echo e($studentSkl->status); ?></strong> dengan rata-rata nilai <?php echo e(number_format($studentSkl->average_score, 2)); ?>.
                    </p>
                </div>
            </div>
            <?php if($student->is_cleared): ?>
            <a href="<?php echo e(route('student.skl.download')); ?>"
                class="px-4 py-2.5 bg-white hover:bg-amber-50 text-amber-900 font-bold rounded-xl text-xs shadow-md transition inline-flex items-center gap-2 shrink-0">
                <i class="fa-solid fa-file-pdf text-rose-600"></i>
                <span>Unduh Surat Kelulusan (.pdf)</span>
            </a>
            <?php else: ?>
            <button disabled title="<?php echo e($student->clearance_notes ?: 'Menunggu penyelesaian tanggungan di Tata Usaha'); ?>"
                class="px-4 py-2.5 bg-white/30 text-amber-100 font-bold rounded-xl text-xs shadow-none cursor-not-allowed inline-flex items-center gap-2 shrink-0">
                <i class="fa-solid fa-lock"></i>
                <span>Unduh SKL (Ditangguhkan)</span>
            </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if($activeAnnouncements->isNotEmpty()): ?>
        <div class="space-y-2">
            <?php $__currentLoopData = $activeAnnouncements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ann): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="p-4 bg-blue-50/80 border border-blue-200 rounded-2xl flex items-start justify-between gap-3 text-xs text-blue-950">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-bullhorn text-primary text-base mt-0.5"></i>
                        <div>
                            <div class="flex items-center gap-2 mb-0.5">
                                <span class="font-bold text-sm text-blue-900"><?php echo e($ann->title); ?></span>
                                <?php if($ann->event_date): ?>
                                    <span class="px-2 py-0.5 bg-blue-200 text-blue-800 rounded font-bold text-[10px]">
                                        <?php echo e($ann->event_date->translatedFormat('d M Y')); ?>

                                    </span>
                                <?php endif; ?>
                            </div>
                            <p class="text-blue-800 leading-relaxed"><?php echo e($ann->content); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    
    <div class="bg-gradient-to-r from-blue-900 via-primary to-indigo-800 rounded-3xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden">
        
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute right-1/4 -top-10 w-48 h-48 bg-emerald-400/10 rounded-full blur-xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-2xl sm:text-3xl font-black text-emerald-300 shadow-inner">
                    <?php echo e(strtoupper(substr($student->user->name, 0, 1))); ?>

                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                            <i class="fa-solid fa-graduation-cap mr-1"></i> Peserta Didik Aktif
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-white/10 text-blue-100">
                            NIS: <?php echo e($student->nis); ?> &bull; NISN: <?php echo e($student->nisn); ?>

                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight"><?php echo e($student->user->name); ?></h1>
                    <p class="text-xs sm:text-sm text-blue-200 mt-1 flex flex-wrap items-center gap-x-4 gap-y-1">
                        <span><i class="fa-solid fa-school text-emerald-300 mr-1.5"></i><?php echo e($student->school->name ?? 'Lembaga Pendidikan'); ?></span>
                        <span><i class="fa-solid fa-users-rectangle text-emerald-300 mr-1.5"></i>Kelas: <strong><?php echo e($student->class->name ?? '-'); ?></strong></span>
                        <?php if($student->class?->homeroomTeacher): ?>
                        <span><i class="fa-solid fa-user-tie text-emerald-300 mr-1.5"></i>Wali Kelas: <?php echo e($student->class->homeroomTeacher->name); ?></span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 text-center min-w-[180px]">
                <p class="text-[11px] text-blue-200 uppercase font-semibold tracking-wider">Tahun Pelajaran</p>
                <p class="text-lg font-bold text-white mt-0.5"><?php echo e($activeAcademicYear->name ?? '-'); ?></p>
                <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-blue-500/30 text-blue-100 mt-1">
                    Semester <?php echo e($activeAcademicYear->semester ?? '-'); ?>

                </span>
            </div>
        </div>
    </div>

    
    <?php if($currentReportCard && $currentReportCard->is_locked): ?>
    <div class="bg-gradient-to-r from-emerald-600 to-teal-700 rounded-2xl p-6 text-white shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-2xl text-white shrink-0">
                <i class="fa-solid fa-certificate"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-emerald-500/40 text-[11px] font-bold uppercase tracking-wider">
                        Resmi & Disahkan
                    </span>
                    <span class="text-xs text-emerald-100">Token: <?php echo e(substr($currentReportCard->qr_hash_token, 0, 10)); ?>...</span>
                </div>
                <h3 class="text-lg font-bold mt-1">Rapor Hasil Belajar Telah Diterbitkan</h3>
                <p class="text-xs text-emerald-100 mt-0.5">
                    Laporan hasil belajar Anda telah disahkan dengan tanda tangan digital kepala sekolah dan QR Code verifikasi resmi.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <?php if($student->is_cleared): ?>
            <a href="<?php echo e(route('report-cards.bundle-pdf', $currentReportCard->id)); ?>" target="_blank"
                class="px-4 py-2.5 bg-white hover:bg-emerald-50 text-emerald-800 font-bold rounded-xl text-sm shadow-md transition inline-flex items-center justify-center gap-2">
                <i class="fa-solid fa-file-zipper text-indigo-600 text-base"></i>
                <span>Bundel Lengkap</span>
            </a>
            <a href="<?php echo e(route('report-cards.pdf', $currentReportCard->id)); ?>" target="_blank"
                class="px-3.5 py-2.5 bg-emerald-700/90 hover:bg-emerald-800 text-white font-semibold rounded-xl text-sm border border-emerald-400/30 transition inline-flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Nilai</span>
            </a>
            <a href="<?php echo e(route('report-cards.biodata-pdf', $currentReportCard->id)); ?>" target="_blank"
                class="px-3.5 py-2.5 bg-emerald-700/80 hover:bg-emerald-800 text-white font-semibold rounded-xl text-sm border border-emerald-400/30 transition inline-flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-id-card"></i>
                <span>Biodata</span>
            </a>
            <a href="<?php echo e(route('report-cards.cover-pdf', $currentReportCard->id)); ?>" target="_blank"
                class="px-3.5 py-2.5 bg-emerald-700/80 hover:bg-emerald-800 text-white font-semibold rounded-xl text-sm border border-emerald-400/30 transition inline-flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-book"></i>
                <span>Sampul</span>
            </a>
            <?php else: ?>
            <button disabled title="<?php echo e($student->clearance_notes ?: 'Menunggu penyelesaian tanggungan di Tata Usaha'); ?>"
                class="px-5 py-2.5 bg-white/30 text-emerald-100 font-bold rounded-xl text-sm shadow-none cursor-not-allowed inline-flex items-center justify-center gap-2">
                <i class="fa-solid fa-lock"></i>
                <span>Unduh Rapor Ditangguhkan</span>
            </button>
            <?php endif; ?>
        </div>
    </div>
    <?php else: ?>
    <div class="bg-gradient-to-r from-amber-500/15 via-orange-500/10 to-amber-500/10 border border-amber-300/40 rounded-2xl p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div>
                <span class="px-2 py-0.5 rounded bg-amber-200/70 text-amber-900 text-[11px] font-bold uppercase tracking-wider">
                    Tahap Penilaian
                </span>
                <h3 class="text-base font-bold text-gray-800 mt-1">Proses Asesmen Sedang Berlangsung</h3>
                <p class="text-xs text-gray-600 mt-0.5 leading-relaxed">
                    Dewan guru sedang melengkapi pengisian nilai formatif dan sumatif semester ini. Dokumen rapor digital lengkap akan tersedia untuk diunduh setelah disahkan oleh wali kelas & kepala sekolah.
                </p>
            </div>
        </div>
        <span class="text-xs font-semibold text-amber-800 bg-amber-100/80 px-3 py-1.5 rounded-lg shrink-0 text-center">
            <i class="fa-solid fa-lock mr-1"></i> Belum Diterbitkan
        </span>
    </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Rata-Rata Nilai</p>
                <p class="text-2xl font-black text-primary mt-1">
                    <?php echo e($averageScore !== null ? number_format($averageScore, 1) : '-'); ?>

                </p>
                <span class="text-[11px] text-gray-500">Skala 0 - 100</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-primary flex items-center justify-center text-xl">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Mata Pelajaran</p>
                <p class="text-2xl font-black text-gray-800 mt-1"><?php echo e(count($subjectScores)); ?></p>
                <span class="text-[11px] text-emerald-600 font-medium">Semester Aktif</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-book-bookmark"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Kehadiran (Absensi)</p>
                <p class="text-2xl font-black text-indigo-600 mt-1">
                    <?php echo e($attendanceData['sick'] + $attendanceData['permission'] + $attendanceData['alpha']); ?> <span class="text-xs font-normal text-gray-400">Hari</span>
                </p>
                <span class="text-[11px] text-gray-500">
                    S: <?php echo e($attendanceData['sick']); ?> | I: <?php echo e($attendanceData['permission']); ?> | A: <?php echo e($attendanceData['alpha']); ?>

                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Status Kelulusan</p>
                <p class="text-lg font-bold text-gray-800 mt-1">
                    <?php if($currentReportCard?->is_locked): ?>
                        <span class="text-emerald-600">Terverifikasi</span>
                    <?php else: ?>
                        <span class="text-amber-600">Penilaian</span>
                    <?php endif; ?>
                </p>
                <span class="text-[11px] text-gray-400">Kurikulum Merdeka</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-shield-check"></i>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-gray-800 text-lg">Capaian Hasil Belajar Peserta Didik</h3>
                <p class="text-xs text-gray-500 mt-0.5">Daftar nilai akhir dan catatan pencapaian kompetensi mata pelajaran.</p>
            </div>
            <span class="text-xs text-gray-500 font-medium bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-200">
                <i class="fa-solid fa-info-circle text-blue-500 mr-1"></i> Asesmen Kurikulum Merdeka
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-700 uppercase font-semibold text-xs border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-6 w-12 text-center">No</th>
                        <th class="py-3.5 px-6">Mata Pelajaran & Guru Pengampu</th>
                        <th class="py-3.5 px-6 text-center">Kategori</th>
                        <th class="py-3.5 px-6 text-center">Nilai Akhir</th>
                        <th class="py-3.5 px-6">Capaian Kompetensi & Catatan Guru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $subjectScores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="py-4 px-6 text-center text-xs font-semibold text-gray-400">
                            <?php echo e($index + 1); ?>

                        </td>
                        <td class="py-4 px-6">
                            <p class="font-bold text-gray-800 text-sm"><?php echo e($item['subject']->name ?? '-'); ?></p>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-[11px] font-mono text-gray-400"><?php echo e($item['subject']->code ?? '-'); ?></span>
                                <span class="text-gray-300">&bull;</span>
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <i class="fa-solid fa-chalkboard-user text-blue-400 text-[10px]"></i>
                                    <?php echo e($item['teacher']->name ?? 'Belum Ditugaskan'); ?>

                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-700">
                                <?php echo e($item['subject']->category ?? 'Umum'); ?>

                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <?php if($item['final_score'] !== null): ?>
                                <?php
                                    $score = $item['final_score'];
                                    $badgeClass = $score >= 85 ? 'bg-emerald-100 text-emerald-800' : ($score >= 75 ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800');
                                ?>
                                <span class="px-3 py-1 text-sm font-bold rounded-xl <?php echo e($badgeClass); ?>">
                                    <?php echo e(number_format($score, 1)); ?>

                                </span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 text-xs text-gray-400 font-medium italic">
                                    Belum ada nilai
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6">
                            <p class="text-xs text-gray-700 leading-relaxed max-w-xl">
                                <?php echo e($item['narrative']); ?>

                            </p>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="py-12 text-center text-gray-400">
                            <div class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center text-2xl mx-auto mb-2 text-gray-300">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <p class="text-sm font-medium">Belum ada mata pelajaran yang terdaftar untuk kelas ini.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <?php if($currentReportCard && (!empty($currentReportCard->extracurriculars) || !empty($currentReportCard->achievements))): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php if(!empty($currentReportCard->extracurriculars)): ?>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-medal"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-base">Kegiatan Ekstrakurikuler</h3>
                    <p class="text-xs text-gray-400">Pengembangan diri dan kepemimpinan</p>
                </div>
            </div>
            <div class="space-y-2">
                <?php $__currentLoopData = $currentReportCard->extracurriculars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ekskul): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="p-3 rounded-xl bg-gray-50 border border-gray-200/60 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-gray-800"><?php echo e($ekskul['name'] ?? '-'); ?></p>
                        <p class="text-[11px] text-gray-500 mt-0.5"><?php echo e($ekskul['notes'] ?? '-'); ?></p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800 whitespace-nowrap">
                        <?php echo e($ekskul['predicate'] ?? 'A'); ?>

                    </span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!empty($currentReportCard->achievements)): ?>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-trophy"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-base">Prestasi yang Diraih</h3>
                    <p class="text-xs text-gray-400">Penghargaan semester ini</p>
                </div>
            </div>
            <div class="space-y-2">
                <?php $__currentLoopData = $currentReportCard->achievements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pres): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="p-3 rounded-xl bg-indigo-50/40 border border-indigo-100 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-gray-800"><?php echo e($pres['name'] ?? '-'); ?></p>
                        <p class="text-[11px] text-gray-500 mt-0.5"><?php echo e($pres['notes'] ?? '-'); ?></p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-indigo-100 text-indigo-800 whitespace-nowrap">
                        <?php echo e($pres['category'] ?? 'Akademik'); ?>

                    </span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    
    <?php if($currentReportCard && !empty($currentReportCard->notes_homeroom)): ?>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-quote-left"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800 text-base">Catatan Wali Kelas</h3>
                <p class="text-xs text-gray-400"><?php echo e($student->class->homeroomTeacher->name ?? 'Wali Kelas'); ?></p>
            </div>
        </div>
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 text-sm text-slate-700 leading-relaxed italic">
            "<?php echo e($currentReportCard->notes_homeroom); ?>"
        </div>
    </div>
    <?php endif; ?>

    
    <?php if($reportHistory->isNotEmpty()): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 text-base mb-1">Riwayat Rapor Semester Sebelumnya</h3>
        <p class="text-xs text-gray-500 mb-4">Arsip laporan hasil belajar resmi yang telah diterbitkan pada semester-semester sebelumnya.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php $__currentLoopData = $reportHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="p-4 rounded-xl border border-gray-200 hover:border-primary/50 transition flex items-center justify-between gap-3 bg-gray-50/50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg font-bold">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800"><?php echo e($history->academicYear->name ?? 'Tahun Pelajaran'); ?></p>
                        <span class="text-xs text-gray-500">Semester <?php echo e($history->academicYear->semester ?? '-'); ?> &bull; <?php echo e($history->class->name ?? '-'); ?></span>
                    </div>
                </div>
                <a href="<?php echo e(route('report-cards.pdf', $history->id)); ?>" target="_blank"
                    class="px-3 py-1.5 bg-white hover:bg-emerald-50 text-emerald-700 font-semibold border border-emerald-300 rounded-lg text-xs shadow-sm transition inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-download"></i>
                    <span>PDF</span>
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/student/portal.blade.php ENDPATH**/ ?>