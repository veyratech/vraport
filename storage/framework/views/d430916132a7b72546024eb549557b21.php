<?php $__env->startSection('title', 'Profil & Kop Lembaga'); ?>
<?php $__env->startSection('header-title', 'Profil & Identitas Lembaga'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                    <i class="fa-solid fa-building-columns mr-1"></i> Identitas Sekolah
                </span>
                <span class="text-xs text-gray-500">Kode: <?php echo e($school->code); ?></span>
            </div>
            <h1 class="text-xl font-bold text-gray-800 mt-2">Pengaturan Profil, Logo & Kop Rapor</h1>
            <p class="text-xs text-gray-500 mt-0.5">Kelola data resmi lembaga, logo sekolah, serta tanda tangan & stempel kepala sekolah untuk cetak dokumen rapor.</p>
        </div>

        <a href="<?php echo e(route('reports.index')); ?>" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-700 hover:bg-gray-50 rounded-xl text-sm font-medium transition">
            <i class="fa-solid fa-file-lines text-primary"></i>
            <span>Buka Rekap Rapor</span>
        </a>
    </div>

    <?php if(auth()->user()->role === 'super_admin' && count($schools) > 0): ?>
    <div class="bg-blue-50/70 border border-blue-200 p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-school-flag text-primary"></i>
            <span class="text-xs font-bold text-blue-900">Kelola Profil Lembaga:</span>
            <span class="text-xs text-blue-700">Pilih lembaga yang ingin Anda sesuaikan profil, logo, dan kop cetak rapornya.</span>
        </div>
        <form method="GET" action="<?php echo e(route('school.profile')); ?>" class="flex items-center gap-2">
            <select name="school_id" onchange="this.form.submit()" class="px-3 py-1.5 border border-blue-300 rounded-xl text-xs bg-white text-blue-900 font-semibold focus:ring-2 focus:ring-primary outline-none">
                <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($sch->id); ?>" <?php echo e($school->id === $sch->id ? 'selected' : ''); ?>>
                        <?php echo e($sch->name); ?> (<?php echo e($sch->level); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </form>
    </div>
    <?php endif; ?>

    
    <form method="POST" action="<?php echo e(route('school.profile.update')); ?>" enctype="multipart/form-data" class="space-y-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <?php if(auth()->user()->role === 'super_admin'): ?>
            <input type="hidden" name="school_id" value="<?php echo e($school->id); ?>">
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="fa-solid fa-school text-primary"></i>
                        <span>1. Data Pokok Lembaga</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap Lembaga *</label>
                            <input type="text" name="name" value="<?php echo e(old('name', $school->name)); ?>" required
                                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">NPSN (Nomor Pokok)</label>
                            <input type="text" name="npsn" value="<?php echo e(old('npsn', $school->npsn)); ?>" placeholder="Contoh: 20101234"
                                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Jenjang Pendidikan *</label>
                            <select name="level" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm bg-white focus:ring-2 focus:ring-primary outline-none">
                                <?php $__currentLoopData = ['SD', 'SMP', 'SMA', 'SMK', 'Madrasah', 'Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($lvl); ?>" <?php echo e(old('level', $school->level) === $lvl ? 'selected' : ''); ?>><?php echo e($lvl); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Nomor Telepon</label>
                            <input type="text" name="phone" value="<?php echo e(old('phone', $school->phone)); ?>" placeholder="021-..."
                                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Email Resmi</label>
                            <input type="email" name="email" value="<?php echo e(old('email', $school->email)); ?>" placeholder="info@sekolah.sch.id"
                                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Website Lembaga</label>
                            <input type="url" name="website" value="<?php echo e(old('website', $school->website)); ?>" placeholder="https://..."
                                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea name="address" rows="3" placeholder="Alamat jalan, kelurahan, kecamatan, kota/kabupaten..."
                                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none"><?php echo e(old('address', $school->address)); ?></textarea>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="fa-solid fa-user-tie text-primary"></i>
                        <span>2. Kepala Sekolah / Pimpinan Lembaga</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Nama Kepala Sekolah & Gelar *</label>
                            <input type="text" name="principal_name" value="<?php echo e(old('principal_name', $school->principal_name)); ?>" placeholder="Contoh: Dr. H. Mulyono, M.Ed."
                                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">NIP Kepala Sekolah</label>
                            <input type="text" name="principal_nip" value="<?php echo e(old('principal_nip', $school->principal_nip)); ?>" placeholder="Contoh: 19750812 200003 1 002"
                                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Resmi Kelulusan (SKL)</label>
                            <input type="date" name="graduation_date" value="<?php echo e(old('graduation_date', $school->graduation_date ? $school->graduation_date->format('Y-m-d') : '')); ?>"
                                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary outline-none">
                            <span class="text-[10px] text-gray-400">Dicetak pada titimangsa surat kelulusan peserta didik.</span>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Format Penomoran SKL</label>
                            <input type="text" name="skl_letter_number_format" value="<?php echo e(old('skl_letter_number_format', $school->skl_letter_number_format)); ?>" placeholder="421.3/{no}/{school_code}/SKL/{year}"
                                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm font-mono focus:ring-2 focus:ring-primary outline-none">
                            <span class="text-[10px] text-gray-400">Tag yang tersedia: {no}, {year}, {school_code}</span>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="space-y-6">

                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="fa-solid fa-image text-primary"></i>
                        <span>Logo Lembaga</span>
                    </h3>

                    <div class="flex flex-col items-center justify-center p-4 bg-gray-50 rounded-xl border border-dashed border-gray-200 text-center">
                        <?php if($school->logo && file_exists(public_path('storage/' . $school->logo))): ?>
                            <img src="<?php echo e(asset('storage/' . $school->logo)); ?>" alt="Logo <?php echo e($school->name); ?>" class="h-24 w-24 object-contain mb-2 p-1 bg-white rounded-lg shadow-sm border border-gray-200">
                            <span class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                                <i class="fa-solid fa-circle-check"></i> Logo Resmi Terpasang
                            </span>
                        <?php else: ?>
                            <div class="w-20 h-20 rounded-2xl bg-blue-100 text-primary flex items-center justify-center text-3xl font-black mb-2 shadow-inner">
                                <?php echo e(strtoupper(substr($school->name, 0, 2))); ?>

                            </div>
                            <span class="text-xs text-gray-400">Belum ada file logo</span>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Unggah Logo Baru (PNG/JPG)</label>
                        <input type="file" name="logo" accept="image/*"
                            class="w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-primary hover:file:bg-blue-100">
                        <span class="text-[10px] text-gray-400 block mt-1">Ukuran maks: 2MB. Format PNG berlatar transparan disarankan.</span>
                    </div>
                </div>

                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="fa-solid fa-signature text-emerald-600"></i>
                        <span>Tanda Tangan & Stempel</span>
                    </h3>

                    <div class="flex flex-col items-center justify-center p-4 bg-gray-50 rounded-xl border border-dashed border-gray-200 text-center">
                        <?php if($school->principal_signature && file_exists(public_path('storage/' . $school->principal_signature))): ?>
                            <img src="<?php echo e(asset('storage/' . $school->principal_signature)); ?>" alt="Tanda Tangan" class="max-h-20 max-w-full object-contain mb-2 p-1 bg-white rounded-lg shadow-sm border border-gray-200">
                            <span class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                                <i class="fa-solid fa-circle-check"></i> Tanda Tangan & Stempel Siap
                            </span>
                        <?php else: ?>
                            <div class="h-16 w-32 border border-gray-300 border-dashed rounded-lg flex items-center justify-center text-gray-300 text-xs mb-2">
                                [ Belum Diunggah ]
                            </div>
                            <span class="text-xs text-gray-400">Scan TTD & Stempel belum ada</span>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Unggah Scan TTD / Stempel (PNG)</label>
                        <input type="file" name="principal_signature" accept="image/*"
                            class="w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        <span class="text-[10px] text-gray-400 block mt-1">Otomatis dicetak di bagian pengesahan kepala sekolah rapor PDF.</span>
                    </div>
                </div>

                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <button type="submit" class="w-full py-3 bg-primary hover:bg-blue-800 text-white font-bold rounded-xl text-sm shadow-md transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Perubahan Identitas</span>
                    </button>
                    <span class="text-[11px] text-gray-400 text-center block mt-2">Perubahan langsung diterapkan ke cetakan rapor PDF.</span>
                </div>

            </div>

        </div>
    </form>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/schools/profile.blade.php ENDPATH**/ ?>