<?php $__env->startSection('title', 'Dashboard - ' . (auth()->user()->school->name ?? 'Veyra Educate')); ?>
<?php $__env->startSection('header-title', $isSuperAdmin ? 'Ringkasan Platform Veyra Educate' : 'Dashboard ' . (auth()->user()->school->name ?? 'E-Rapor')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.08); }
    .stat-card { transition: all 0.2s ease; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <?php if($isSuperAdmin): ?>
        
        <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-primary p-6 rounded-2xl text-white shadow-lg flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-xs font-semibold uppercase tracking-wider mb-2">
                    Super Admin Console &bull; Veyra Educate
                </span>
                <h2 class="text-2xl font-bold">Ringkasan Eksekutif Platform</h2>
                <p class="text-blue-100 text-xs sm:text-sm mt-1">Pantau kemitraan lembaga, status lisensi, aktivitas rapor digital, dan kontrol platform secara menyeluruh.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="openAnnouncementModal()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white rounded-xl text-xs font-bold transition border border-white/20 shadow-sm">
                    <i class="fa-solid fa-bullhorn text-amber-300"></i>
                    <span>Broadcast Pengumuman</span>
                </button>

                <a href="<?php echo e(route('schools.export')); ?>" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-xs font-bold transition shadow-sm">
                    <i class="fa-solid fa-file-csv"></i>
                    <span>Ekspor CSV</span>
                </a>

                <a href="<?php echo e(route('schools.index')); ?>" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-400 hover:bg-amber-300 text-gray-900 rounded-xl text-xs font-bold shadow-md transition whitespace-nowrap">
                    <i class="fa-solid fa-school-flag"></i>
                    <span>Kelola Lembaga (<?php echo e($stats['total_schools']); ?>)</span>
                </a>
            </div>
        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Total Lembaga Mitra</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo e($stats['total_schools']); ?></p>
                        <p class="text-xs text-emerald-600 mt-1 font-semibold flex items-center gap-1">
                            <i class="fa-solid fa-check"></i> <?php echo e($stats['active_schools']); ?> aktif &bull; <?php echo e($stats['trial_schools']); ?> trial
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-school-flag"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Total Siswa Terdaftar</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo e(number_format($stats['total_students'])); ?></p>
                        <p class="text-xs text-indigo-600 mt-1 font-semibold">Di seluruh sekolah mitra</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Total Guru & Staf</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo e(number_format($stats['total_teachers'])); ?></p>
                        <p class="text-xs text-emerald-600 mt-1 font-semibold">Tersebar di <?php echo e($stats['total_classes']); ?> rombel</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Status Rapor Digital</p>
                        <p class="text-3xl font-bold text-emerald-600"><?php echo e(number_format($stats['locked_reports'])); ?></p>
                        <p class="text-xs text-amber-500 mt-1 font-semibold"><?php echo e(number_format($stats['pending_reports'])); ?> masih draf/pending</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-file-shield"></i>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <div>
                        <h3 class="font-bold text-gray-800 text-sm">Lembaga Mitra Baru Mendaftar</h3>
                        <p class="text-xs text-gray-400">Pendaftaran terbaru beserta akses penyamaran admin.</p>
                    </div>
                    <a href="<?php echo e(route('schools.index')); ?>" class="text-xs font-semibold text-primary hover:underline flex items-center gap-1">
                        <span>Lihat Semua (<?php echo e($stats['total_schools']); ?>)</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-gray-50 text-gray-500 uppercase font-semibold">
                            <tr>
                                <th class="py-3 px-5">Lembaga</th>
                                <th class="py-3 px-5">NPSN & Jenjang</th>
                                <th class="py-3 px-5 text-center">Siswa & Kelas</th>
                                <th class="py-3 px-5 text-center">Status</th>
                                <th class="py-3 px-5 text-center">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php $__empty_1 = true; $__currentLoopData = $recentSchools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="py-3 px-5">
                                    <a href="<?php echo e(route('schools.show', $sch->id)); ?>" class="font-bold text-gray-800 hover:text-primary transition flex items-center gap-1.5">
                                        <span><?php echo e($sch->name); ?></span>
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-gray-300"></i>
                                    </a>
                                    <div class="text-[10px] text-gray-400 font-mono mt-0.5">Kode: <?php echo e($sch->code); ?></div>
                                </td>
                                <td class="py-3 px-5">
                                    <div class="font-medium text-gray-800"><?php echo e($sch->npsn ?? '-'); ?></div>
                                    <span class="text-[9px] font-bold bg-blue-50 text-blue-700 px-1.5 py-0.5 rounded"><?php echo e($sch->level); ?></span>
                                </td>
                                <td class="py-3 px-5 text-center">
                                    <span class="font-bold text-blue-600"><?php echo e($sch->students_count); ?></span> Siswa &bull;
                                    <span class="font-bold text-purple-600"><?php echo e($sch->classes_count); ?></span> Kelas
                                </td>
                                <td class="py-3 px-5 text-center">
                                    <?php if($sch->status === 'active'): ?>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-700">Aktif</span>
                                    <?php elseif($sch->status === 'trial'): ?>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-700">Trial</span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-gray-100 text-gray-500">Non-Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-5 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        
                                        <form method="POST" action="<?php echo e(route('schools.impersonate', $sch->id)); ?>" class="inline"
                                            onsubmit="return confirm('Masuk sementara sebagai Admin <?php echo e($sch->name); ?>?')">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="px-2 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 text-[10px] font-bold rounded-md transition" title="Masuk sebagai Admin Lembaga">
                                                <i class="fa-solid fa-user-ninja"></i> Login
                                            </button>
                                        </form>

                                        
                                        <a href="<?php echo e(route('schools.show', $sch->id)); ?>" class="px-2 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold rounded-md transition" title="Lihat Profil">
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="py-6 text-center text-gray-400">Belum ada lembaga terdaftar.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            
            <div class="space-y-6">

                
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-bullhorn text-amber-500"></i>
                            <h4 class="font-bold text-gray-800 text-xs uppercase tracking-wider">Broadcast Pengumuman</h4>
                        </div>
                        <?php if($announcement['is_active']): ?>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 animate-pulse">Tayang</span>
                        <?php else: ?>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500">Mati</span>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3 text-xs">
                        <?php if($announcement['is_active'] && !empty($announcement['message'])): ?>
                            <p class="font-bold text-gray-800"><?php echo e($announcement['title'] ?: 'Pengumuman Penting'); ?></p>
                            <p class="text-gray-600 text-[11px] mt-1 line-clamp-2 leading-relaxed"><?php echo e($announcement['message']); ?></p>
                        <?php else: ?>
                            <p class="text-gray-400 text-xs italic">Saat ini tidak ada pengumuman broadcast yang aktif ke sekolah.</p>
                        <?php endif; ?>

                        <button type="button" onclick="openAnnouncementModal()"
                            class="mt-3.5 w-full py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-bold rounded-lg border border-gray-200 transition">
                            Atur Broadcast Pengumuman
                        </button>
                    </div>
                </div>

                
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-clock-rotate-left text-primary"></i>
                            <h4 class="font-bold text-gray-800 text-xs uppercase tracking-wider">Log Aktivitas Platform</h4>
                        </div>
                    </div>

                    <div class="space-y-3.5 max-h-80 overflow-y-auto pr-1">
                        <?php $__empty_1 = true; $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-start gap-2.5 text-xs">
                            <div class="w-6 h-6 rounded-md bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-0.5 text-[11px]">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 font-medium text-[11px] leading-tight"><?php echo e($act->description); ?></p>
                                <div class="flex items-center gap-2 text-[10px] text-gray-400 mt-1">
                                    <span><?php echo e($act->created_at->diffForHumans()); ?></span>
                                    <?php if($act->school): ?>
                                        <span>&bull;</span>
                                        <span class="text-blue-600 font-semibold"><?php echo e($act->school->name); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-gray-400 text-center py-4">Belum ada catatan log aktivitas.</p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </div>

        
        <div id="announcementModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                            <i class="fa-solid fa-bullhorn text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-800">Broadcast Pengumuman Sistem</h3>
                            <p class="text-[11px] text-gray-500">Pesan akan muncul di bagian atas dashboard seluruh admin & guru.</p>
                        </div>
                    </div>
                    <button onclick="closeAnnouncementModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form method="POST" action="<?php echo e(route('announcements.update')); ?>" class="space-y-4 mt-4">
                    <?php echo csrf_field(); ?>

                    <div class="flex items-center gap-2 p-3 bg-amber-50 rounded-xl border border-amber-200">
                        <input type="checkbox" id="is_active_toggle" name="is_active" value="1" <?php echo e($announcement['is_active'] ? 'checked' : ''); ?>

                            class="w-4 h-4 text-primary rounded border-gray-300 focus:ring-primary">
                        <label for="is_active_toggle" class="text-xs font-bold text-amber-900 cursor-pointer">
                            Aktifkan & Tayangkan Pengumuman Sekarang
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tipe Pesan</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                            <option value="info" <?php echo e($announcement['type'] === 'info' ? 'selected' : ''); ?>>Informasi (Biru)</option>
                            <option value="warning" <?php echo e($announcement['type'] === 'warning' ? 'selected' : ''); ?>>Peringatan / Maintenance (Kuning)</option>
                            <option value="success" <?php echo e($announcement['type'] === 'success' ? 'selected' : ''); ?>>Pengumuman Sukses / Rilis Fitur (Hijau)</option>
                            <option value="danger" <?php echo e($announcement['type'] === 'danger' ? 'selected' : ''); ?>>Penting / Mendesak (Merah)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Judul Pengumuman</label>
                        <input type="text" name="title" value="<?php echo e($announcement['title']); ?>" placeholder="Contoh: Jadwal Maintenance Server & Batas Akhir Nilai"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Isi Pesan Pengumuman</label>
                        <textarea name="message" rows="3" placeholder="Tuliskan pesan yang ingin disampaikan ke seluruh sekolah mitra..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary"><?php echo e($announcement['message']); ?></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                        <button type="button" onclick="closeAnnouncementModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                            Simpan Pengumuman
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openAnnouncementModal() {
                document.getElementById('announcementModal').classList.remove('hidden');
                document.getElementById('announcementModal').classList.add('flex');
            }
            function closeAnnouncementModal() {
                document.getElementById('announcementModal').classList.add('hidden');
                document.getElementById('announcementModal').classList.remove('flex');
            }
        </script>

    <?php else: ?>
        

        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Siswa</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo e(number_format($stats['total_students'])); ?></p>
                        <p class="text-xs text-blue-600 mt-1 font-medium">Siswa terdaftar</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                        <i class="fa-solid fa-user-graduate text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Rombel / Kelas</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo e(number_format($stats['total_classes'])); ?></p>
                        <p class="text-xs text-gray-400 mt-1">Kelas aktif</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                        <i class="fa-solid fa-school text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Guru</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo e(number_format($stats['total_teachers'])); ?></p>
                        <p class="text-xs text-emerald-600 mt-1 font-medium">Pendidik aktif</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <i class="fa-solid fa-chalkboard-user text-emerald-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Tahun Ajaran Aktif</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo e($stats['academic_year']); ?></p>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700 mt-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Semester <?php echo e($stats['semester']); ?>

                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center">
                        <i class="fa-solid fa-calendar-check text-amber-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Aktivitas Penilaian Terkini</h3>
                    <span class="text-xs text-gray-400">Realtime database</span>
                </div>
                <div class="p-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b border-gray-100">
                                <th class="pb-3 font-medium">Siswa</th>
                                <th class="pb-3 font-medium">Kelas</th>
                                <th class="pb-3 font-medium">Mapel</th>
                                <th class="pb-3 font-medium text-center">Nilai</th>
                                <th class="pb-3 font-medium text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php $__empty_1 = true; $__currentLoopData = $recentScores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="py-3 font-medium text-gray-800"><?php echo e($score->student->user->name ?? '-'); ?></td>
                                <td class="py-3 text-gray-500"><?php echo e($score->assessment->teacherSubjectClass->class->name ?? '-'); ?></td>
                                <td class="py-3 text-gray-500"><?php echo e($score->assessment->teacherSubjectClass->subject->name ?? '-'); ?></td>
                                <td class="py-3 text-center">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-semibold">
                                        <?php echo e(number_format($score->score, 2, ',', '.')); ?>

                                    </span>
                                </td>
                                <td class="py-3 text-gray-400 text-xs text-right"><?php echo e($score->updated_at?->diffForHumans() ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="py-6 text-center text-gray-400">Belum ada aktivitas input nilai terkini.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Ringkasan Rapor</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Rapor Sah (Dikunci)</span>
                        <span class="text-sm font-semibold text-emerald-600"><?php echo e($stats['locked_reports']); ?> (<?php echo e($stats['locked_percentage']); ?>%)</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-emerald-500 h-2 rounded-full transition-all duration-500" style="width: <?php echo e($stats['locked_percentage']); ?>%"></div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Rapor Draf (Belum Kunci)</span>
                        <span class="text-sm font-semibold text-amber-600"><?php echo e($stats['pending_reports']); ?> (<?php echo e($stats['pending_percentage']); ?>%)</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-amber-500 h-2 rounded-full transition-all duration-500" style="width: <?php echo e($stats['pending_percentage']); ?>%"></div>
                    </div>

                    <hr class="border-gray-100">

                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>Total Rapor</span>
                        <span class="font-semibold text-gray-800"><?php echo e($stats['total_reports']); ?> berkas</span>
                    </div>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>Tahun Ajaran</span>
                        <span class="font-semibold text-gray-800"><?php echo e($stats['academic_year']); ?></span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-amber-500/5 via-blue-500/5 to-transparent">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg font-bold shadow-sm">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-base">Peringkat 10 Besar Siswa Terbaik</h3>
                        <p class="text-xs text-gray-500">Berdasarkan kalkulasi nilai rata-rata akhir akademik pada semester aktif.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                        <i class="fa-solid fa-crown text-amber-600"></i>
                        Top 10 Siswa
                    </span>
                    <a href="<?php echo e(route('reports.index')); ?>" class="text-xs text-primary font-semibold hover:underline">
                        Buku Leger Lengkap &rarr;
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-600 uppercase font-semibold text-xs border-b border-gray-100">
                        <tr>
                            <th class="py-3.5 px-6 text-center w-20">Peringkat</th>
                            <th class="py-3.5 px-6">Identitas Siswa</th>
                            <th class="py-3.5 px-6">NIS / NISN</th>
                            <th class="py-3.5 px-6">Rombel Kelas</th>
                            <th class="py-3.5 px-6 text-center">Gender</th>
                            <th class="py-3.5 px-6 text-center">Nilai Rata-Rata</th>
                            <th class="py-3.5 px-6 text-center">Predikat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__empty_1 = true; $__currentLoopData = $topStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $ts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-amber-50/30 transition <?php echo e($index < 3 ? 'bg-amber-50/10' : ''); ?>">
                            <td class="py-4 px-6 text-center">
                                <?php if($index === 0): ?>
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-tr from-yellow-500 to-amber-300 text-white font-bold text-sm shadow-md shadow-amber-500/20" title="Juara 1">
                                        🥇
                                    </span>
                                <?php elseif($index === 1): ?>
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-tr from-gray-400 to-slate-200 text-gray-800 font-bold text-sm shadow-md shadow-gray-400/20" title="Juara 2">
                                        🥈
                                    </span>
                                <?php elseif($index === 2): ?>
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-tr from-amber-700 to-amber-600 text-white font-bold text-sm shadow-md shadow-amber-700/20" title="Juara 3">
                                        🥉
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-gray-100 text-gray-700 font-bold text-xs">
                                        #<?php echo e($index + 1); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-6 font-semibold text-gray-800">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 text-primary flex items-center justify-center font-bold text-xs">
                                        <?php echo e(strtoupper(substr($ts['name'], 0, 1))); ?>

                                    </div>
                                    <span><?php echo e($ts['name']); ?></span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-xs font-mono text-gray-800 font-medium"><?php echo e($ts['nis']); ?></div>
                                <div class="text-[11px] font-mono text-gray-400"><?php echo e($ts['nisn']); ?></div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                                    <?php echo e($ts['class_name']); ?>

                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <?php if($ts['gender'] === 'L'): ?>
                                    <span class="px-2 py-0.5 rounded text-xs font-medium bg-indigo-50 text-indigo-700">Laki-Laki</span>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 rounded text-xs font-medium bg-pink-50 text-pink-700">Perempuan</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="text-base font-bold text-gray-900 font-mono">
                                    <?php echo e(number_format($ts['average_score'], 2, ',', '.')); ?>

                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <?php if($ts['average_score'] >= 85): ?>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        A (Istimewa)
                                    </span>
                                <?php elseif($ts['average_score'] >= 75): ?>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                        B (Amat Baik)
                                    </span>
                                <?php elseif($ts['average_score'] >= 65): ?>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        C (Cukup)
                                    </span>
                                <?php else: ?>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                        D (Perlu Bimbingan)
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">
                                <i class="fa-solid fa-trophy text-3xl mb-2 text-gray-300 block"></i>
                                Belum ada data nilai asesmen yang mencukupi untuk pemeringkatan siswa.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/index.blade.php ENDPATH**/ ?>