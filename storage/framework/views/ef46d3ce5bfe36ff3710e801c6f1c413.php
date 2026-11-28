<?php $__env->startSection('title', 'Kelola Lembaga - Veyra Educate'); ?>
<?php $__env->startSection('header-title', 'Manajemen Lembaga & Kemitraan'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <?php if(session('success')): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                <p class="text-sm font-medium"><?php echo e(session('success')); ?></p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl shadow-sm">
            <div class="flex items-center gap-2 mb-2 font-semibold text-sm">
                <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                <span>Gagal menyimpan data:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Total Lembaga</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($stats['total']); ?></p>
                <span class="text-[11px] text-gray-400">Mitra platform</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-school"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Lembaga Aktif</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($stats['active']); ?></p>
                <span class="text-[11px] text-emerald-600 font-medium">Lisensi aktif</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Trial (Uji Coba)</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($stats['trial']); ?></p>
                <span class="text-[11px] text-amber-600 font-medium">Masa percobaan</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Akan Kadaluarsa</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($stats['expiring_soon']); ?></p>
                <span class="text-[11px] text-purple-600 font-medium">&lt; 30 hari lagi</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between col-span-2 sm:col-span-1">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Non-Aktif</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($stats['inactive'] + $stats['expired']); ?></p>
                <span class="text-[11px] text-gray-400 font-medium">Ditangguhkan</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center text-base">
                <i class="fa-solid fa-ban"></i>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow-xs border border-gray-200/80 overflow-hidden">

        
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <h3 class="text-sm font-bold text-gray-800">Manajemen Lembaga Mitra</h3>
                <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md bg-blue-50 text-blue-700 border border-blue-100">
                    <?php echo e($stats['total']); ?> Lembaga
                </span>
            </div>

            <div class="flex items-center gap-2">
                <a href="<?php echo e(route('schools.export')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 rounded-lg text-xs font-semibold shadow-xs transition" title="Download data seluruh lembaga mitra dalam format CSV">
                    <i class="fa-solid fa-file-csv text-gray-400 text-[11px]"></i>
                    <span>Ekspor CSV</span>
                </a>

                <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-xs transition">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Daftarkan Lembaga Baru</span>
                </button>
            </div>
        </div>

        
        <div class="px-5 py-3 bg-gray-50/70 border-b border-gray-100">
            <form method="GET" action="<?php echo e(route('schools.index')); ?>" class="flex flex-wrap items-center gap-2.5">
                <div class="relative flex-1 min-w-[200px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                        placeholder="Cari nama lembaga, NPSN, atau email..."
                        class="w-full pl-8 pr-3 py-1.5 bg-white border border-gray-200 rounded-lg text-xs text-gray-800 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition">
                </div>

                <select name="status" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                    <option value="">Semua Status</option>
                    <option value="active" <?php echo e(request('status') === 'active' ? 'selected' : ''); ?>>Aktif</option>
                    <option value="trial" <?php echo e(request('status') === 'trial' ? 'selected' : ''); ?>>Trial</option>
                    <option value="expiring_soon" <?php echo e(request('status') === 'expiring_soon' ? 'selected' : ''); ?>>Akan Kadaluarsa (&lt; 30 Hari)</option>
                    <option value="expired" <?php echo e(request('status') === 'expired' ? 'selected' : ''); ?>>Kadaluarsa / Non-Aktif</option>
                </select>

                <select name="level" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                    <option value="">Semua Jenjang</option>
                    <?php $__currentLoopData = ['SD', 'SMP', 'SMA', 'SMK', 'Madrasah']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($lvl); ?>" <?php echo e(request('level') === $lvl ? 'selected' : ''); ?>><?php echo e($lvl); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <?php if(request('search') || request('status') || request('level')): ?>
                    <a href="<?php echo e(route('schools.index')); ?>" class="text-xs text-gray-400 hover:text-red-600 font-medium transition px-1">
                        <i class="fa-solid fa-rotate-left mr-1"></i>Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600">
                <thead class="bg-gray-50 text-gray-700 uppercase font-semibold text-[11px] border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-6">Identitas Lembaga</th>
                        <th class="py-3.5 px-6">NPSN & Jenjang</th>
                        <th class="py-3.5 px-6">Admin & Kontak</th>
                        <th class="py-3.5 px-6 text-center">Data Terdaftar</th>
                        <th class="py-3.5 px-6 text-center">Status & Masa Aktif</th>
                        <th class="py-3.5 px-6 text-center">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $school): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-blue-50/40 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <?php if(!empty($school->logo) && file_exists(public_path('storage/' . $school->logo))): ?>
                                    <img src="<?php echo e(asset('storage/' . $school->logo)); ?>" alt="Logo" class="w-10 h-10 rounded-lg object-contain bg-gray-50 border border-gray-200 p-0.5">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs shrink-0">
                                        <?php echo e(strtoupper(substr($school->name, 0, 2))); ?>

                                    </div>
                                <?php endif; ?>
                                <div>
                                    <a href="<?php echo e(route('schools.show', $school->id)); ?>" class="font-bold text-gray-800 text-sm hover:text-primary transition flex items-center gap-1.5 group">
                                        <span><?php echo e($school->name); ?></span>
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-gray-300 group-hover:text-primary transition"></i>
                                    </a>
                                    <div class="flex items-center gap-2 text-[11px] text-gray-400 mt-0.5">
                                        <span class="font-mono bg-gray-100 text-gray-600 px-1 py-0.5 rounded text-[10px]">Kode: <?php echo e($school->code); ?></span>
                                        <?php if(!empty($school->principal_signature)): ?>
                                            <span class="text-emerald-600 font-semibold text-[10px] flex items-center gap-1">
                                                <i class="fa-solid fa-signature"></i> TTD Digital
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-medium text-gray-800"><?php echo e($school->npsn ?? '-'); ?></div>
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-100 text-blue-700 mt-1">
                                <?php echo e($school->level); ?>

                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <?php
                                $firstAdmin = $school->schoolAdmins->first();
                            ?>
                            <?php if($firstAdmin): ?>
                                <div class="font-medium text-gray-800 flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-shield text-indigo-500 text-[10px]"></i>
                                    <span><?php echo e($firstAdmin->name); ?></span>
                                </div>
                                <div class="text-[11px] text-gray-500"><?php echo e($firstAdmin->email); ?></div>
                                <button type="button" onclick="openResetPasswordModal(<?php echo e($school->id); ?>, <?php echo e($firstAdmin->id); ?>, '<?php echo e($firstAdmin->name); ?>', '<?php echo e($firstAdmin->email); ?>')"
                                    class="text-[10px] text-amber-600 hover:text-amber-700 font-bold hover:underline mt-0.5 inline-block">
                                    <i class="fa-solid fa-key text-[9px]"></i> Reset Password
                                </button>
                            <?php else: ?>
                                <span class="text-gray-400 italic">Belum ada akun admin</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="inline-flex items-center gap-2.5 text-[11px] bg-gray-50 px-2.5 py-1.5 rounded-lg border border-gray-100">
                                <span title="Jumlah Siswa"><i class="fa-solid fa-user-graduate text-blue-600"></i> <?php echo e($school->students_count); ?></span>
                                <span title="Jumlah Guru"><i class="fa-solid fa-chalkboard-user text-emerald-600"></i> <?php echo e($school->teachers_count); ?></span>
                                <span title="Jumlah Kelas"><i class="fa-solid fa-door-open text-purple-600"></i> <?php echo e($school->classes_count); ?></span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <?php if($school->status === 'active'): ?>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">Aktif</span>
                            <?php elseif($school->status === 'trial'): ?>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-700">Trial</span>
                            <?php else: ?>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-500">Non-Aktif</span>
                            <?php endif; ?>

                            <div class="text-[10px] text-gray-400 mt-1">
                                <?php if($school->subscription_expires_at): ?>
                                    <?php if($school->is_expired): ?>
                                        <span class="text-red-500 font-bold">Expired (<?php echo e($school->subscription_expires_at->format('d/m/Y')); ?>)</span>
                                    <?php else: ?>
                                        <span class="text-gray-600">Sisa <?php echo e($school->days_left); ?> hari</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-emerald-600 font-medium">Tanpa Batas</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                
                                <form method="POST" action="<?php echo e(route('schools.impersonate', $school->id)); ?>" class="inline"
                                    onsubmit="return confirm('Masuk sementara sebagai Admin <?php echo e($school->name); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="p-1.5 text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Masuk sebagai Admin Lembaga Ini">
                                        <i class="fa-solid fa-user-ninja text-sm"></i>
                                    </button>
                                </form>

                                
                                <a href="<?php echo e(route('schools.show', $school->id)); ?>" class="p-1.5 text-primary hover:bg-blue-50 rounded-lg transition" title="Lihat Profil & Akun Lengkap">
                                    <i class="fa-solid fa-eye text-sm"></i>
                                </a>

                                
                                <button type="button" onclick="openEditModal(<?php echo e(json_encode($school)); ?>)"
                                    class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit Profil Lembaga">
                                    <i class="fa-solid fa-pen-to-square text-sm"></i>
                                </button>

                                
                                <form method="POST" action="<?php echo e(route('schools.destroy', $school->id)); ?>"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan lembaga <?php echo e($school->name); ?>?')" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition" title="Nonaktifkan Lembaga">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-400">
                            <i class="fa-solid fa-school-circle-xmark text-4xl mb-2 block"></i>
                            Belum ada data lembaga terdaftar yang sesuai kriteria pencarian.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($schools->hasPages()): ?>
        <div class="p-4 border-t border-gray-100">
            <?php echo e($schools->links()); ?>

        </div>
        <?php endif; ?>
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


<div id="createModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Daftarkan Lembaga Baru</h3>
                <p class="text-xs text-gray-500">Otomatis membuat lembaga, tahun ajaran aktif, dan akun admin sekolah.</p>
            </div>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('schools.store')); ?>" enctype="multipart/form-data" class="space-y-5 mt-4">
            <?php echo csrf_field(); ?>

            <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100">
                <h4 class="text-xs font-bold text-primary uppercase tracking-wider mb-3">1. Profil Lembaga / Sekolah</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lembaga *</label>
                        <input type="text" name="name" required placeholder="Contoh: SMA Negeri 2 Bandung"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Kode Unik / Slug *</label>
                        <input type="text" name="code" required placeholder="contoh: sman2bdg"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                        <span class="text-[10px] text-gray-400">Huruf kecil tanpa spasi.</span>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">NPSN</label>
                        <input type="text" name="npsn" placeholder="Nomor Pokok Sekolah Nasional"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Jenjang *</label>
                        <select name="level" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                            <option value="SD">SD (Sekolah Dasar)</option>
                            <option value="SMP">SMP (Sekolah Menengah Pertama)</option>
                            <option value="SMA" selected>SMA (Sekolah Menengah Atas)</option>
                            <option value="SMK">SMK (Sekolah Menengah Kejuruan)</option>
                            <option value="Madrasah">Madrasah (MI / MTs / MA)</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Status Lisensi *</label>
                        <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                            <option value="active">Aktif (Berlangganan)</option>
                            <option value="trial" selected>Trial (Masa Percobaan)</option>
                            <option value="inactive">Non-Aktif</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Batas Waktu Lisensi / Trial</label>
                        <input type="date" name="subscription_expires_at" id="create_subscription_expires_at"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                        <div class="flex items-center gap-1.5 mt-1">
                            <button type="button" onclick="setCreateQuickExpiry(30)" class="text-[10px] text-blue-600 font-semibold hover:underline">+30 Hari</button>
                            <span class="text-gray-300">&bull;</span>
                            <button type="button" onclick="setCreateQuickExpiry(180)" class="text-[10px] text-blue-600 font-semibold hover:underline">+6 Bulan</button>
                            <span class="text-gray-300">&bull;</span>
                            <button type="button" onclick="setCreateQuickExpiry(365)" class="text-[10px] text-blue-600 font-semibold hover:underline">+1 Tahun</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Email Kontak</label>
                        <input type="email" name="email" placeholder="info@sekolah.sch.id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">No. Telepon Lembaga</label>
                        <input type="text" name="phone" placeholder="Contoh: 021-12345678"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                        <textarea name="address" rows="2" placeholder="Alamat lengkap lembaga..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary"></textarea>
                    </div>
                </div>
            </div>

            <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100">
                <h4 class="text-xs font-bold text-emerald-800 uppercase tracking-wider mb-1">2. Akun Administrator Sekolah Perdana</h4>
                <p class="text-[11px] text-gray-500 mb-3">Akun utama yang dipakai Kepala Sekolah / Operator TU untuk login.</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Nama Admin *</label>
                        <input type="text" name="admin_name" required placeholder="Nama Operator / Kepsek"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Email Login Admin *</label>
                        <input type="email" name="admin_email" required placeholder="admin@sekolah.id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Password Awal *</label>
                        <input type="text" name="admin_password" required value="sekolah123" minlength="6"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Simpan & Daftarkan Lembaga
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800">Edit Profil Lembaga</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editForm" method="POST" action="" enctype="multipart/form-data" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lembaga *</label>
                    <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kode Slug *</label>
                    <input type="text" id="edit_code" name="code" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">NPSN</label>
                    <input type="text" id="edit_npsn" name="npsn" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Jenjang *</label>
                    <select id="edit_level" name="level" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                        <option value="SD">SD</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA">SMA</option>
                        <option value="SMK">SMK</option>
                        <option value="Madrasah">Madrasah</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Status Lembaga *</label>
                    <select id="edit_status" name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                        <option value="active">Aktif</option>
                        <option value="trial">Trial</option>
                        <option value="inactive">Non-Aktif</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Masa Berlaku Lisensi</label>
                    <input type="date" id="edit_subscription_expires_at" name="subscription_expires_at" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kepala Sekolah</label>
                    <input type="text" id="edit_principal_name" name="principal_name" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">NIP Kepala Sekolah</label>
                    <input type="text" id="edit_principal_nip" name="principal_nip" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Email Kontak</label>
                    <input type="email" id="edit_email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" id="edit_phone" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Alamat Lembaga</label>
                    <textarea id="edit_address" name="address" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Ganti Logo Lembaga</label>
                    <input type="file" name="logo" accept="image/*" class="w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Ganti Tanda Tangan KS</label>
                    <input type="file" name="principal_signature" accept="image/*" class="w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreateModal() {
        document.getElementById('createModal').classList.remove('hidden');
        document.getElementById('createModal').classList.add('flex');
    }

    function closeCreateModal() {
        document.getElementById('createModal').classList.add('hidden');
        document.getElementById('createModal').classList.remove('flex');
    }

    function setCreateQuickExpiry(days) {
        const date = new Date();
        date.setDate(date.getDate() + days);
        const yyyy = date.getFullYear();
        const mm = String(date.getMonth() + 1).padStart(2, '0');
        const dd = String(date.getDate()).padStart(2, '0');
        document.getElementById('create_subscription_expires_at').value = `${yyyy}-${mm}-${dd}`;
    }

    function openEditModal(school) {
        document.getElementById('editForm').action = `<?php echo e(url('dashboard/schools')); ?>/${school.id}`;
        document.getElementById('edit_name').value = school.name || '';
        document.getElementById('edit_code').value = school.code || '';
        document.getElementById('edit_npsn').value = school.npsn || '';
        document.getElementById('edit_level').value = school.level || 'SMA';
        document.getElementById('edit_status').value = school.status || 'active';
        document.getElementById('edit_subscription_expires_at').value = school.subscription_expires_at ? school.subscription_expires_at.substring(0, 10) : '';
        document.getElementById('edit_principal_name').value = school.principal_name || '';
        document.getElementById('edit_principal_nip').value = school.principal_nip || '';
        document.getElementById('edit_email').value = school.email || '';
        document.getElementById('edit_phone').value = school.phone || '';
        document.getElementById('edit_address').value = school.address || '';

        document.getElementById('editModal').classList.remove('hidden');
        document.getElementById('editModal').classList.add('flex');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('editModal').classList.remove('flex');
    }

    function openResetPasswordModal(schoolId, userId, name, email) {
        document.getElementById('resetAdminInfo').innerText = `Akun: ${name} (${email})`;
        document.getElementById('resetPasswordForm').action = `<?php echo e(url('dashboard/schools')); ?>/${schoolId}/admins/${userId}/reset-password`;
        document.getElementById('newAdminPasswordInput').value = '';
        document.getElementById('generatedPasswordPreview').innerText = '';
        document.getElementById('resetPasswordModal').classList.remove('hidden');
        document.getElementById('resetPasswordModal').classList.add('flex');
    }

    function closeResetPasswordModal() {
        document.getElementById('resetPasswordModal').classList.add('hidden');
        document.getElementById('resetPasswordModal').classList.remove('flex');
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/schools/index.blade.php ENDPATH**/ ?>