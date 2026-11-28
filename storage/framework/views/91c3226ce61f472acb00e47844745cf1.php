<?php $__env->startSection('title', 'Pengaturan Akun & Profil'); ?>
<?php $__env->startSection('header-title', 'Pengaturan Profil Pengguna'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-6">

    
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
                <span>Gagal memperbarui profil:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    
    <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="flex items-center gap-5">
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-tr from-primary to-blue-500 text-white flex items-center justify-center text-2xl sm:text-3xl font-black shadow-md">
                <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <?php if($user->role === 'super_admin'): ?>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800">
                            <i class="fa-solid fa-crown mr-1"></i> Super Admin
                        </span>
                    <?php elseif($user->role === 'school_admin'): ?>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800">
                            <i class="fa-solid fa-shield-halved mr-1"></i> Administrator Sekolah
                        </span>
                    <?php elseif($user->role === 'teacher'): ?>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                            <i class="fa-solid fa-chalkboard-user mr-1"></i> Dewan Guru
                        </span>
                    <?php elseif($user->role === 'student'): ?>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                            <i class="fa-solid fa-graduation-cap mr-1"></i> Peserta Didik
                        </span>
                    <?php endif; ?>

                    <?php if($school): ?>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                            <i class="fa-solid fa-building-columns mr-1"></i> <?php echo e($school->name); ?>

                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="text-xl sm:text-2xl font-bold text-gray-800"><?php echo e($user->name); ?></h1>
                <p class="text-xs text-gray-400 mt-0.5 font-mono"><?php echo e($user->email); ?></p>
                <p class="text-[11px] text-gray-400 mt-1">
                    <i class="fa-solid fa-calendar-check mr-1"></i> Terdaftar sejak: <?php echo e($user->created_at->format('d F Y')); ?>

                </p>
            </div>
        </div>

        <div class="border-t sm:border-t-0 sm:border-l border-gray-100 pt-4 sm:pt-0 sm:pl-6 text-xs text-gray-500 space-y-1">
            <p class="font-semibold text-gray-700">Status Keamanan Akun:</p>
            <p class="text-emerald-600 flex items-center gap-1.5 font-medium">
                <i class="fa-solid fa-circle-check"></i> Terautentikasi Aktif
            </p>
            <p class="text-[11px] text-gray-400">Multi-tenant session isolation enabled</p>
        </div>
    </div>

    
    <form method="POST" action="<?php echo e(route('profile.update')); ?>" enctype="multipart/form-data" class="space-y-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 space-y-5">
            <div class="border-b border-gray-100 pb-3">
                <h3 class="font-bold text-gray-800 text-base flex items-center gap-2">
                    <i class="fa-solid fa-user-pen text-primary"></i>
                    <span>Informasi Akun</span>
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Perbarui nama lengkap dan email login Anda.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required
                        class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Alamat Email Login *</label>
                    <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required
                        class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1.5">Peran / Hak Akses</label>
                    <div class="relative">
                        <input type="text" disabled value="<?php echo e(ucfirst(str_replace('_', ' ', $user->role))); ?>"
                            class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-500 cursor-not-allowed">
                        <i class="fa-solid fa-lock absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    </div>
                    <span class="text-[10px] text-gray-400 mt-1 block">Peran akun dikelola langsung oleh administrator sistem.</span>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1.5">Asal Lembaga / Sekolah</label>
                    <div class="relative">
                        <input type="text" disabled value="<?php echo e($school->name ?? 'Global (Semua Lembaga)'); ?>"
                            class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-500 cursor-not-allowed">
                        <i class="fa-solid fa-building absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if(in_array($user->role, ['teacher', 'school_admin'])): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 space-y-5">
            <div class="border-b border-gray-100 pb-3 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-gray-800 text-base flex items-center gap-2">
                        <i class="fa-solid fa-signature text-amber-600"></i>
                        <span>Scan Tanda Tangan Digital</span>
                    </h3>
                    <p class="text-xs text-gray-400 mt-0.5">Unggah scan tanda tangan (format PNG transparan direkomendasikan) untuk pengesahan rapor siswa.</p>
                </div>
                <?php if($user->signature && file_exists(public_path('storage/' . $user->signature))): ?>
                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 text-[10px] font-bold rounded-lg flex items-center gap-1">
                        <i class="fa-solid fa-circle-check"></i> Sudah Terpasang
                    </span>
                <?php endif; ?>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-6">
                <div class="w-36 h-20 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 flex items-center justify-center p-2 overflow-hidden shrink-0">
                    <?php if($user->signature && file_exists(public_path('storage/' . $user->signature))): ?>
                        <img src="<?php echo e(asset('storage/' . $user->signature)); ?>" class="max-h-16 max-w-full object-contain">
                    <?php else: ?>
                        <span class="text-[11px] text-gray-400 font-medium text-center">Belum ada tanda tangan</span>
                    <?php endif; ?>
                </div>

                <div class="flex-1 w-full space-y-1.5">
                    <input type="file" name="signature" accept="image/png,image/jpeg,image/webp"
                        class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-primary hover:file:bg-blue-100 border border-gray-300 rounded-xl p-2 bg-white cursor-pointer">
                    <p class="text-[10px] text-gray-400">
                        Format file: PNG transparan atau JPG. Ukuran maksimum: 2 MB. Otomatis tampil di lembar tanda tangan wali kelas rapor.
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 space-y-5">
            <div class="border-b border-gray-100 pb-3">
                <h3 class="font-bold text-gray-800 text-base flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                    <span>Ubah Kata Sandi (Password)</span>
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Biarkan seluruh kolom di bawah ini kosong jika Anda tidak ingin mengganti kata sandi.</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" placeholder="Masukkan kata sandi saat ini"
                        class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">
                    <span class="text-[10px] text-gray-400 mt-1 block">Wajib diisi jika Anda ingin mengganti kata sandi baru.</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Kata Sandi Baru</label>
                        <input type="password" name="password" minlength="6" placeholder="Minimal 6 karakter"
                            class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" minlength="6" placeholder="Ulangi kata sandi baru"
                            class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200/60 flex items-start gap-3">
                <i class="fa-solid fa-lightbulb text-primary text-base mt-0.5"></i>
                <div class="text-xs text-blue-900 leading-relaxed">
                    <p class="font-semibold mb-0.5">Tips Keamanan Akun:</p>
                    <p>Gunakan kombinasi minimal 8 karakter dengan campuran huruf besar, huruf kecil, dan angka untuk menjaga keamanan akun dan kerahasiaan rapor siswa.</p>
                </div>
            </div>
        </div>

        
        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-blue-800 text-white font-semibold rounded-xl text-sm shadow-md transition inline-flex items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Perubahan Profil</span>
            </button>
        </div>
    </form>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/profile/show.blade.php ENDPATH**/ ?>