<?php $__env->startSection('title', 'Detail Lembaga: ' . $school->name . ' - Veyra Educate'); ?>
<?php $__env->startSection('header-title', 'Detail Lembaga: ' . $school->name); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-primary"><i class="fa-solid fa-house"></i></a>
            <span>/</span>
            <a href="<?php echo e(route('schools.index')); ?>" class="hover:text-primary">Kelola Lembaga</a>
            <span>/</span>
            <span class="text-gray-800 font-semibold"><?php echo e($school->name); ?></span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            
            <form method="POST" action="<?php echo e(route('schools.impersonate', $school->id)); ?>" class="inline"
                onsubmit="return confirm('Apakah Anda ingin login sementara sebagai Administrator <?php echo e($school->name); ?>?')">
                <?php echo csrf_field(); ?>
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    <i class="fa-solid fa-user-ninja"></i>
                    <span>Masuk sebagai Admin</span>
                </button>
            </form>

            <button type="button" onclick="openEditModal()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Lembaga</span>
            </button>

            <a href="<?php echo e(route('schools.index')); ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold rounded-xl shadow-sm transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-6 border-b border-gray-100">
            <div class="flex items-center gap-5">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-tr from-blue-50 to-indigo-50 border border-blue-100 flex items-center justify-center overflow-hidden flex-shrink-0 shadow-inner">
                    <?php if($school->logo_url): ?>
                        <img src="<?php echo e($school->logo_url); ?>" alt="<?php echo e($school->name); ?>" class="w-full h-full object-contain p-2">
                    <?php else: ?>
                        <i class="fa-solid fa-school text-3xl text-primary/70"></i>
                    <?php endif; ?>
                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-xl font-bold text-gray-800"><?php echo e($school->name); ?></h2>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                            <?php echo e($school->level); ?>

                        </span>
                        <?php if($school->status === 'active'): ?>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 flex items-center gap-1">
                                <i class="fa-solid fa-circle-check text-[10px]"></i> Aktif
                            </span>
                        <?php elseif($school->status === 'trial'): ?>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 flex items-center gap-1">
                                <i class="fa-solid fa-clock text-[10px]"></i> Trial
                            </span>
                        <?php else: ?>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">
                                Non-Aktif
                            </span>
                        <?php endif; ?>

                        <?php if($school->subscription_expires_at): ?>
                            <?php if($school->is_expired): ?>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                    <i class="fa-solid fa-ban text-[10px]"></i> Expired (<?php echo e($school->subscription_expires_at->format('d/m/Y')); ?>)
                                </span>
                            <?php else: ?>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                    <i class="fa-solid fa-calendar text-[10px]"></i> Sisa <?php echo e($school->days_left); ?> hari (s.d <?php echo e($school->subscription_expires_at->format('d/m/Y')); ?>)
                                </span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                <i class="fa-solid fa-infinity text-[10px]"></i> Lisensi Tanpa Batas
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="flex flex-wrap items-center gap-y-1 gap-x-4 text-xs text-gray-500 mt-2">
                        <span><strong>NPSN:</strong> <?php echo e($school->npsn ?? '-'); ?></span>
                        <span>&bull;</span>
                        <span><strong>Kode:</strong> <code class="bg-gray-100 px-1.5 py-0.5 rounded text-gray-800"><?php echo e($school->code); ?></code></span>
                        <span>&bull;</span>
                        <span><strong>Terdaftar:</strong> <?php echo e($school->created_at->format('d M Y')); ?></span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <form method="POST" action="<?php echo e(route('schools.switch-context')); ?>" class="inline">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="school_id" value="<?php echo e($school->id); ?>">
                    <button type="submit" class="px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold rounded-xl transition border border-blue-200 flex items-center gap-2">
                        <i class="fa-solid fa-filter"></i>
                        <span>Fokuskan Modul ke Lembaga Ini</span>
                    </button>
                </form>
            </div>
        </div>

        
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 pt-6">
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-center">
                <p class="text-[11px] text-gray-400 font-semibold uppercase">Total Siswa</p>
                <p class="text-xl font-bold text-gray-800 mt-1"><?php echo e(number_format($metrics['students_count'])); ?></p>
                <span class="text-[10px] text-blue-600 font-medium">Terdaftar</span>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-center">
                <p class="text-[11px] text-gray-400 font-semibold uppercase">Guru & Staf</p>
                <p class="text-xl font-bold text-gray-800 mt-1"><?php echo e(number_format($metrics['teachers_count'])); ?></p>
                <span class="text-[10px] text-emerald-600 font-medium">Pendidik</span>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-center">
                <p class="text-[11px] text-gray-400 font-semibold uppercase">Rombel / Kelas</p>
                <p class="text-xl font-bold text-gray-800 mt-1"><?php echo e(number_format($metrics['classes_count'])); ?></p>
                <span class="text-[10px] text-purple-600 font-medium">Aktif</span>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-center">
                <p class="text-[11px] text-gray-400 font-semibold uppercase">Admin Sekolah</p>
                <p class="text-xl font-bold text-gray-800 mt-1"><?php echo e(number_format($metrics['admins_count'])); ?></p>
                <span class="text-[10px] text-indigo-600 font-medium">Pengelola</span>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-center">
                <p class="text-[11px] text-gray-400 font-semibold uppercase">Rapor Terkunci</p>
                <p class="text-xl font-bold text-emerald-600 mt-1"><?php echo e(number_format($metrics['locked_reports'])); ?></p>
                <span class="text-[10px] text-emerald-600 font-medium">Sudah Final</span>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-center">
                <p class="text-[11px] text-gray-400 font-semibold uppercase">Rapor Draf</p>
                <p class="text-xl font-bold text-amber-600 mt-1"><?php echo e(number_format($metrics['pending_reports'])); ?></p>
                <span class="text-[10px] text-amber-600 font-medium">Dalam Proses</span>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-address-card text-primary"></i>
                    <span>Informasi Lembaga</span>
                </h3>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-gray-400 block font-medium mb-0.5">Nama Resmi:</span>
                        <p class="font-semibold text-gray-800 text-sm"><?php echo e($school->name); ?></p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <span class="text-gray-400 block font-medium mb-0.5">NPSN:</span>
                            <p class="font-semibold text-gray-800"><?php echo e($school->npsn ?? '-'); ?></p>
                        </div>
                        <div>
                            <span class="text-gray-400 block font-medium mb-0.5">Jenjang:</span>
                            <p class="font-semibold text-gray-800"><?php echo e($school->level); ?></p>
                        </div>
                    </div>

                    <div>
                        <span class="text-gray-400 block font-medium mb-0.5">Kepala Sekolah:</span>
                        <p class="font-semibold text-gray-800"><?php echo e($school->principal_name ?? '-'); ?></p>
                        <p class="text-gray-400">NIP: <?php echo e($school->principal_nip ?? '-'); ?></p>
                    </div>

                    <div class="border-t border-gray-100 pt-3">
                        <span class="text-gray-400 block font-medium mb-0.5">Email Kontak:</span>
                        <p class="font-medium text-gray-800"><?php echo e($school->email ?? '-'); ?></p>
                    </div>

                    <div>
                        <span class="text-gray-400 block font-medium mb-0.5">No. Telepon:</span>
                        <p class="font-medium text-gray-800"><?php echo e($school->phone ?? '-'); ?></p>
                    </div>

                    <div>
                        <span class="text-gray-400 block font-medium mb-0.5">Website:</span>
                        <?php if($school->website): ?>
                            <a href="<?php echo e($school->website); ?>" target="_blank" class="text-primary hover:underline break-all"><?php echo e($school->website); ?></a>
                        <?php else: ?>
                            <p class="text-gray-400">-</p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <span class="text-gray-400 block font-medium mb-0.5">Alamat:</span>
                        <p class="text-gray-700 leading-relaxed"><?php echo e($school->address ?? '-'); ?></p>
                    </div>

                    <?php if($school->principal_signature_url): ?>
                    <div class="border-t border-gray-100 pt-3">
                        <span class="text-gray-400 block font-medium mb-1">Pratinjau Tanda Tangan KS:</span>
                        <div class="p-2 bg-gray-50 rounded-xl border border-gray-100 max-w-[160px]">
                            <img src="<?php echo e($school->principal_signature_url); ?>" alt="TTD Kepala Sekolah" class="max-h-16 object-contain mx-auto">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                    <span>Kelola Lisensi & Masa Aktif</span>
                </h3>

                <form method="POST" action="<?php echo e(route('schools.update', $school->id)); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <input type="hidden" name="redirect_to" value="show">
                    <input type="hidden" name="name" value="<?php echo e($school->name); ?>">
                    <input type="hidden" name="code" value="<?php echo e($school->code); ?>">
                    <input type="hidden" name="level" value="<?php echo e($school->level); ?>">

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Status Lisensi</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                            <option value="active" <?php echo e($school->status === 'active' ? 'selected' : ''); ?>>Aktif (Langganan Berjalan)</option>
                            <option value="trial" <?php echo e($school->status === 'trial' ? 'selected' : ''); ?>>Masa Uji Coba (Trial)</option>
                            <option value="inactive" <?php echo e($school->status === 'inactive' ? 'selected' : ''); ?>>Non-Aktif (Ditangguhkan)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Berakhir Lisensi</label>
                        <input type="date" name="subscription_expires_at"
                            value="<?php echo e($school->subscription_expires_at ? $school->subscription_expires_at->format('Y-m-d') : ''); ?>"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                        <span class="text-[10px] text-gray-400 mt-1 block">Kosongkan jika lisensi unlimited/tanpa batas waktu.</span>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <button type="button" onclick="setQuickExpiry(30)" class="px-2.5 py-1 text-[11px] bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition font-medium">
                            +1 Bulan
                        </button>
                        <button type="button" onclick="setQuickExpiry(180)" class="px-2.5 py-1 text-[11px] bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition font-medium">
                            +6 Bulan
                        </button>
                        <button type="button" onclick="setQuickExpiry(365)" class="px-2.5 py-1 text-[11px] bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition font-medium">
                            +1 Tahun
                        </button>
                    </div>

                    <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition shadow-sm">
                        Simpan Perubahan Lisensi
                    </button>
                </form>
            </div>
        </div>

        
        <div class="lg:col-span-2 space-y-6">

            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-users-gear text-indigo-600"></i>
                            <span>Akun Administrator Sekolah (<?php echo e($school->schoolAdmins->count()); ?>)</span>
                        </h3>
                        <p class="text-xs text-gray-400 mt-0.5">Penanggung jawab yang memiliki hak kelola data sekolah ini.</p>
                    </div>
                    <button type="button" onclick="openAddAdminModal()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold rounded-lg transition">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Admin</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-gray-50 text-gray-500 uppercase font-semibold">
                            <tr>
                                <th class="py-3 px-5">Nama Admin</th>
                                <th class="py-3 px-5">Email Login</th>
                                <th class="py-3 px-5">Terdaftar</th>
                                <th class="py-3 px-5 text-center">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php $__empty_1 = true; $__currentLoopData = $school->schoolAdmins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="py-3.5 px-5 font-semibold text-gray-800">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs">
                                            <?php echo e(strtoupper(substr($admin->name, 0, 1))); ?>

                                        </div>
                                        <span><?php echo e($admin->name); ?></span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-5 text-gray-700">
                                    <code><?php echo e($admin->email); ?></code>
                                </td>
                                <td class="py-3.5 px-5 text-gray-400">
                                    <?php echo e($admin->created_at->format('d/m/Y')); ?>

                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        
                                        <button type="button" onclick="openResetPasswordModal(<?php echo e($admin->id); ?>, '<?php echo e($admin->name); ?>', '<?php echo e($admin->email); ?>')"
                                            class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 font-semibold rounded-lg transition flex items-center gap-1"
                                            title="Atur ulang kata sandi admin ini">
                                            <i class="fa-solid fa-key text-[10px]"></i>
                                            <span>Reset Password</span>
                                        </button>

                                        
                                        <form method="POST" action="<?php echo e(route('schools.impersonate', $school->id)); ?>" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="user_id" value="<?php echo e($admin->id); ?>">
                                            <button type="submit" class="px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold rounded-lg transition flex items-center gap-1"
                                                title="Masuk sebagai akun <?php echo e($admin->name); ?>">
                                                <i class="fa-solid fa-user-ninja text-[10px]"></i>
                                                <span>Login</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-400">
                                    Belum ada akun admin sekolah terdaftar. Silakan klik "Tambah Admin".
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-door-open text-purple-600"></i>
                            <span>Daftar Kelas & Wali Kelas (<?php echo e($school->classes->count()); ?>)</span>
                        </h3>
                    </div>
                </div>

                <div class="overflow-x-auto max-h-72 overflow-y-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-gray-50 text-gray-500 uppercase font-semibold sticky top-0">
                            <tr>
                                <th class="py-3 px-5">Nama Rombel</th>
                                <th class="py-3 px-5">Tingkat</th>
                                <th class="py-3 px-5">Wali Kelas</th>
                                <th class="py-3 px-5 text-center">Jumlah Siswa</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php $__empty_1 = true; $__currentLoopData = $school->classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="py-3 px-5 font-semibold text-gray-800"><?php echo e($c->name); ?></td>
                                <td class="py-3 px-5"><span class="px-2 py-0.5 rounded bg-gray-100 text-gray-700">Tingkat <?php echo e($c->grade_level); ?></span></td>
                                <td class="py-3 px-5 text-gray-600"><?php echo e($c->homeroomTeacher->name ?? 'Belum Ditentukan'); ?></td>
                                <td class="py-3 px-5 text-center font-bold text-blue-600"><?php echo e($c->students_count); ?> Siswa</td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-400">
                                    Belum ada data rombel/kelas yang dibuat di lembaga ini.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-amber-500"></i>
                        <span>Catatan Aktivitas Lembaga</span>
                    </h3>
                </div>

                <div class="p-5">
                    <div class="space-y-4">
                        <?php $__empty_1 = true; $__currentLoopData = $school->activityLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-start gap-3 text-xs">
                            <div class="w-7 h-7 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-bolt text-xs"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 font-medium"><?php echo e($log->description); ?></p>
                                <div class="flex items-center gap-3 text-[10px] text-gray-400 mt-1">
                                    <span><i class="fa-solid fa-clock"></i> <?php echo e($log->created_at->diffForHumans()); ?></span>
                                    <?php if($log->user): ?>
                                        <span>&bull;</span>
                                        <span><i class="fa-solid fa-user"></i> <?php echo e($log->user->name); ?></span>
                                    <?php endif; ?>
                                    <?php if($log->ip_address): ?>
                                        <span>&bull;</span>
                                        <span>IP: <?php echo e($log->ip_address); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-gray-400 text-center py-4">Belum ada catatan aktivitas khusus lembaga ini.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<div id="resetPasswordModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Reset Password Admin</h3>
                <p id="resetAdminInfo" class="text-xs text-gray-500 mt-0.5"></p>
            </div>
            <button onclick="closeResetPasswordModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="resetPasswordForm" method="POST" action="" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Password Baru *</label>
                <div class="relative">
                    <input type="password" id="newAdminPasswordInput" name="password" required minlength="6"
                        placeholder="Minimal 6 karakter"
                        class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
                    <button type="button" onclick="togglePasswordVisibility('newAdminPasswordInput')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-eye text-xs"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <button type="button" onclick="generateRandomPassword()" class="text-xs text-primary font-semibold hover:underline">
                    <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Buat Password Acak
                </button>
                <span id="generatedPasswordPreview" class="text-xs font-mono font-bold text-emerald-600"></span>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeResetPasswordModal()" class="px-4 py-2 border border-gray-200 text-gray-600 text-xs font-semibold rounded-lg hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white text-xs font-bold rounded-lg shadow-sm">
                    Simpan Password Baru
                </button>
            </div>
        </form>
    </div>
</div>


<div id="addAdminModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Tambah Akun Admin Sekolah</h3>
                <p class="text-xs text-gray-500 mt-0.5">Lembaga: <?php echo e($school->name); ?></p>
            </div>
            <button onclick="closeAddAdminModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('schools.admins.store', $school->id)); ?>" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" required placeholder="Contoh: Budi Santoso, S.Kom"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Email Login *</label>
                <input type="email" name="email" required placeholder="admin.baru@sekolah.sch.id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Password Awal *</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeAddAdminModal()" class="px-4 py-2 border border-gray-200 text-gray-600 text-xs font-semibold rounded-lg hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg shadow-sm">
                    Buat Akun Admin
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editSchoolModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Edit Profil Lembaga</h3>
                <p class="text-xs text-gray-500"><?php echo e($school->name); ?></p>
            </div>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('schools.update', $school->id)); ?>" enctype="multipart/form-data" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <input type="hidden" name="redirect_to" value="show">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lembaga *</label>
                    <input type="text" name="name" required value="<?php echo e($school->name); ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Unik / Slug *</label>
                    <input type="text" name="code" required value="<?php echo e($school->code); ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">NPSN</label>
                    <input type="text" name="npsn" value="<?php echo e($school->npsn); ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jenjang *</label>
                    <select name="level" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                        <?php $__currentLoopData = ['SD', 'SMP', 'SMA', 'SMK', 'Madrasah', 'Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($lvl); ?>" <?php echo e($school->level === $lvl ? 'selected' : ''); ?>><?php echo e($lvl); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Kepala Sekolah</label>
                    <input type="text" name="principal_name" value="<?php echo e($school->principal_name); ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">NIP Kepala Sekolah</label>
                    <input type="text" name="principal_nip" value="<?php echo e($school->principal_nip); ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Email Kontak</label>
                    <input type="email" name="email" value="<?php echo e($school->email); ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" name="phone" value="<?php echo e($school->phone); ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Website</label>
                    <input type="url" name="website" value="<?php echo e($school->website); ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status Lembaga *</label>
                    <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                        <option value="active" <?php echo e($school->status === 'active' ? 'selected' : ''); ?>>Aktif</option>
                        <option value="trial" <?php echo e($school->status === 'trial' ? 'selected' : ''); ?>>Trial</option>
                        <option value="inactive" <?php echo e($school->status === 'inactive' ? 'selected' : ''); ?>>Non-Aktif</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Lembaga</label>
                    <textarea name="address" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary"><?php echo e($school->address); ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Ganti Logo Lembaga</label>
                    <input type="file" name="logo" accept="image/*" class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Ganti Tanda Tangan KS</label>
                    <input type="file" name="principal_signature" accept="image/*" class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 border border-gray-200 text-gray-600 text-xs font-semibold rounded-lg hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white text-xs font-bold rounded-lg shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function setQuickExpiry(days) {
        const date = new Date();
        date.setDate(date.getDate() + days);
        const yyyy = date.getFullYear();
        const mm = String(date.getMonth() + 1).padStart(2, '0');
        const dd = String(date.getDate()).padStart(2, '0');
        document.querySelector('input[name="subscription_expires_at"]').value = `${yyyy}-${mm}-${dd}`;
    }

    function openResetPasswordModal(userId, name, email) {
        document.getElementById('resetAdminInfo').innerText = `Akun: ${name} (${email})`;
        document.getElementById('resetPasswordForm').action = `<?php echo e(url('dashboard/schools/' . $school->id . '/admins')); ?>/${userId}/reset-password`;
        document.getElementById('newAdminPasswordInput').value = '';
        document.getElementById('generatedPasswordPreview').innerText = '';
        document.getElementById('resetPasswordModal').classList.remove('hidden');
        document.getElementById('resetPasswordModal').classList.add('flex');
    }

    function closeResetPasswordModal() {
        document.getElementById('resetPasswordModal').classList.add('hidden');
        document.getElementById('resetPasswordModal').classList.remove('flex');
    }

    function openAddAdminModal() {
        document.getElementById('addAdminModal').classList.remove('hidden');
        document.getElementById('addAdminModal').classList.add('flex');
    }

    function closeAddAdminModal() {
        document.getElementById('addAdminModal').classList.add('hidden');
        document.getElementById('addAdminModal').classList.remove('flex');
    }

    function openEditModal() {
        document.getElementById('editSchoolModal').classList.remove('hidden');
        document.getElementById('editSchoolModal').classList.add('flex');
    }

    function closeEditModal() {
        document.getElementById('editSchoolModal').classList.add('hidden');
        document.getElementById('editSchoolModal').classList.remove('flex');
    }

    function togglePasswordVisibility(inputId) {
        const input = document.getElementById(inputId);
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    function generateRandomPassword() {
        const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%';
        let pass = '';
        for (let i = 0; i < 10; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('newAdminPasswordInput').value = pass;
        document.getElementById('newAdminPasswordInput').type = 'text';
        document.getElementById('generatedPasswordPreview').innerText = 'Password: ' + pass;
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/schools/show.blade.php ENDPATH**/ ?>