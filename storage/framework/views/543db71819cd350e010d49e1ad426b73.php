<?php $__env->startSection('title', 'Data Guru & Staf'); ?>
<?php $__env->startSection('header-title', 'Data Guru & Tenaga Pendidik'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Dewan Guru</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($totalTeachers); ?></p>
                <span class="text-[11px] text-gray-400">Pengajar & penilai rapor</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-person-chalkboard"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Administrator Sekolah</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($totalAdmins); ?></p>
                <span class="text-[11px] text-gray-400">Akses konfigurasi lembaga</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-user-shield"></i>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow-xs border border-gray-200/80 overflow-hidden">

        
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <h3 class="text-sm font-bold text-gray-800">Daftar Guru & Akun Pengajar</h3>
                <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md bg-blue-50 text-blue-700 border border-blue-100">
                    <?php echo e($totalTeachers + $totalAdmins); ?> Pendidik
                </span>
            </div>

            <div class="flex items-center gap-2">
                <?php if($totalTeachers > 0): ?>
                <button type="button" onclick="openDeleteAllModal()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus seluruh data guru sekolah">
                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                    <span>Hapus Semua</span>
                </button>
                <?php endif; ?>
                <a href="<?php echo e(route('teachers.template')); ?>"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-xs font-semibold shadow-xs transition"
                    title="Unduh template CSV untuk import akun guru">
                    <i class="fa-solid fa-download text-[11px]"></i>
                    <span>Template</span>
                </a>
                <button type="button" onclick="openImportModal()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 rounded-lg text-xs font-semibold shadow-xs transition">
                    <i class="fa-solid fa-file-arrow-up text-gray-400 text-[11px]"></i>
                    <span>Import CSV</span>
                </button>
                <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-xs transition">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Tambah Guru / Staf</span>
                </button>
            </div>
        </div>

        
        <div class="px-5 py-3 bg-gray-50/70 border-b border-gray-100">
            <form method="GET" action="<?php echo e(route('teachers.index')); ?>" class="flex flex-wrap items-center gap-2.5">
                <div class="relative flex-1 min-w-[200px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                        placeholder="Cari berdasarkan nama atau email guru..."
                        class="w-full pl-8 pr-3 py-1.5 bg-white border border-gray-200 rounded-lg text-xs text-gray-800 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition">
                </div>

                <?php if(auth()->user()->role === 'super_admin'): ?>
                <select name="school_id" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                    <option value="">Semua Lembaga Mitra</option>
                    <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>" <?php echo e((request('school_id') == $s->id || (empty(request('school_id')) && session('superadmin_active_school_id') == $s->id)) ? 'selected' : ''); ?>>
                            <?php echo e($s->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php endif; ?>

                <select name="role" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                    <option value="">Semua Peran</option>
                    <option value="teacher" <?php echo e(request('role') === 'teacher' ? 'selected' : ''); ?>>Guru Pengajar</option>
                    <option value="school_admin" <?php echo e(request('role') === 'school_admin' ? 'selected' : ''); ?>>Admin Sekolah</option>
                </select>

                <?php if(request('search') || request('role') || request('school_id')): ?>
                    <a href="<?php echo e(route('teachers.index')); ?>" class="text-xs text-gray-400 hover:text-red-600 font-medium transition px-1">
                        <i class="fa-solid fa-rotate-left mr-1"></i>Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        
        <form id="bulkDeleteForm" method="POST" action="<?php echo e(route('teachers.bulk-destroy')); ?>">
            <?php echo csrf_field(); ?>
        </form>

        
        <div id="bulkActionBar" class="hidden mx-6 my-3 p-3 bg-red-50 border border-red-200 text-red-800 rounded-xl items-center justify-between shadow-sm">
            <div class="flex items-center gap-2 text-xs font-semibold">
                <i class="fa-solid fa-check-double text-red-600"></i>
                <span id="selectedCountText">0 guru dipilih</span>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="submitBulkDelete()" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-semibold shadow-sm transition inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-trash-can"></i>
                    <span>Hapus Terpilih</span>
                </button>
                <button type="button" onclick="uncheckAll()" class="px-2.5 py-1.5 text-xs text-red-700 hover:bg-red-100 rounded-lg transition font-medium">
                    Batal
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 border-b border-gray-100 text-xs uppercase font-bold text-gray-500">
                    <tr>
                        <th class="py-3 px-4 w-10 text-center">
                            <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)" title="Pilih Semua"
                                class="w-4 h-4 rounded text-primary focus:ring-primary border-gray-300 cursor-pointer">
                        </th>
                        <?php if(auth()->user()->role === 'super_admin'): ?>
                        <th class="py-3 px-5">Lembaga / Sekolah</th>
                        <?php endif; ?>
                        <th class="py-3 px-5">Nama Guru / Staf</th>
                        <th class="py-3 px-5">Email Login</th>
                        <th class="py-3 px-5">Peran Akun</th>
                        <th class="py-3 px-5">Tugas Wali Kelas</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 text-center">
                                <?php if($teacher->id !== auth()->id()): ?>
                                    <input type="checkbox" name="ids[]" value="<?php echo e($teacher->id); ?>" form="bulkDeleteForm" onchange="updateBulkActionState()"
                                        class="teacher-checkbox w-4 h-4 rounded text-primary focus:ring-primary border-gray-300 cursor-pointer">
                                <?php else: ?>
                                    <span title="Akun Anda yang sedang aktif"><i class="fa-solid fa-lock text-gray-300 text-xs"></i></span>
                                <?php endif; ?>
                            </td>
                            <?php if(auth()->user()->role === 'super_admin'): ?>
                            <td class="py-3.5 px-5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                    <i class="fa-solid fa-building-columns text-[10px]"></i>
                                    <?php echo e($teacher->school->name ?? 'Belum terhubung'); ?>

                                </span>
                            </td>
                            <?php endif; ?>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-blue-100 text-primary flex items-center justify-center font-bold text-sm">
                                        <?php echo e(strtoupper(substr($teacher->name, 0, 1))); ?>

                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800"><?php echo e($teacher->name); ?></p>
                                        <span class="text-[11px] text-gray-400">Terdaftar sejak <?php echo e($teacher->created_at->format('d M Y')); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5 text-xs text-gray-700 font-mono">
                                <?php echo e($teacher->email); ?>

                            </td>
                            <td class="py-3.5 px-5">
                                <?php if($teacher->role === 'school_admin'): ?>
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                        <i class="fa-solid fa-shield-halved mr-1"></i> Admin Sekolah
                                    </span>
                                <?php else: ?>
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        <i class="fa-solid fa-chalkboard-user mr-1"></i> Guru Pengajar
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 px-5">
                                <?php if($teacher->homeroomClasses->isNotEmpty()): ?>
                                    <div class="flex flex-wrap gap-1">
                                        <?php $__currentLoopData = $teacher->homeroomClasses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hClass): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="px-2 py-0.5 text-xs rounded bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">
                                                <?php echo e($hClass->name); ?>

                                            </span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs text-gray-300 italic">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick="openEditModal(<?php echo e(json_encode($teacher)); ?>)" class="p-2 text-gray-400 hover:text-primary transition" title="Edit Akun">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    <?php if($teacher->id !== auth()->id()): ?>
                                        <form method="POST" action="<?php echo e(route('teachers.destroy', $teacher->id)); ?>" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun guru ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition" title="Hapus">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e(auth()->user()->role === 'super_admin' ? '7' : '6'); ?>" class="py-12 text-center text-gray-400">
                                <i class="fa-solid fa-user-slash text-3xl mb-2 text-gray-300 block"></i>
                                <p class="text-sm">Tidak ada data guru atau staf ditemukan.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($teachers->hasPages()): ?>
            <div class="p-4 border-t border-gray-100">
                <?php echo e($teachers->links()); ?>

            </div>
        <?php endif; ?>
    </div>

</div>


<div id="createModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Tambah Akun Guru / Staf</h3>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('teachers.store')); ?>" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>
            <?php if(auth()->user()->role === 'super_admin'): ?>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Lembaga Sekolah *</label>
                <select name="school_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Pilih Lembaga Sekolah</option>
                    <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>" <?php echo e(session('superadmin_active_school_id') == $s->id ? 'selected' : ''); ?>>
                            <?php echo e($s->name); ?> (<?php echo e($s->level); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <?php endif; ?>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap & Gelar *</label>
                <input type="text" name="name" required placeholder="Contoh: Dra. Nurhasanah, M.Pd."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Alamat Email *</label>
                <input type="email" name="email" required placeholder="guru@sekolah.id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Password Baru *</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Peran / Hak Akses *</label>
                <select name="role" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="teacher" selected>Guru Pengajar (Bisa input nilai & rekap rapor)</option>
                    <option value="school_admin">Administrator Sekolah (Akses penuh lembaga)</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Edit Akun Guru / Staf</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editForm" method="POST" action="" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <?php if(auth()->user()->role === 'super_admin'): ?>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Lembaga Sekolah *</label>
                <select id="edit_school_id" name="school_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Pilih Lembaga Sekolah</option>
                    <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>"><?php echo e($s->name); ?> (<?php echo e($s->level); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <?php endif; ?>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap & Gelar *</label>
                <input type="text" id="edit_name" name="name" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Alamat Email *</label>
                <input type="email" id="edit_email" name="email" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Ganti Password (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" minlength="6" placeholder="Biarkan kosong jika tetap"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Peran / Hak Akses *</label>
                <select id="edit_role" name="role" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="teacher">Guru Pengajar</option>
                    <option value="school_admin">Administrator Sekolah</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>


<div id="importModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-gray-100 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-file-csv"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-base">Import Akun Guru & Staf Massal</h3>
                    <p class="text-xs text-gray-400">Unggah akun guru & tenaga pendidik sekaligus via file CSV</p>
                </div>
            </div>
            <button onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="my-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
            <div class="flex items-start justify-between gap-3">
                <div class="space-y-1">
                    <p class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-info text-blue-500"></i> Panduan Format File:
                    </p>
                    <ul class="text-[11px] text-slate-600 space-y-1 list-disc list-inside">
                        <li>Gunakan file format <b>.CSV</b> (kompatibel Excel koma/titik-koma).</li>
                        <li>Header: <code>nama, email, role, password</code></li>
                        <li>Role: <code>teacher</code> (Guru) atau <code>school_admin</code> (Admin Sekolah).</li>
                        <li>Password dapat dikosongkan (default: <code>guru123</code>).</li>
                        <li>Email yang sudah terdaftar akan otomatis dilewati untuk mencegah duplikasi.</li>
                    </ul>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-200">
                <a href="<?php echo e(route('teachers.template')); ?>" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-100/70 hover:bg-emerald-200/70 px-3 py-1.5 rounded-lg transition">
                    <i class="fa-solid fa-download"></i>
                    <span>Unduh Contoh Template CSV (.csv)</span>
                </a>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('teachers.import')); ?>" enctype="multipart/form-data" class="space-y-4">
            <?php echo csrf_field(); ?>

            <?php if(auth()->user()->role === 'super_admin' && $schools->isNotEmpty()): ?>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Pilih Lembaga / Sekolah *</label>
                <select name="school_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>"><?php echo e($s->name); ?> (<?php echo e($s->npsn); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <?php endif; ?>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Pilih File CSV *</label>
                <input type="file" name="file" accept=".csv,text/csv,text/plain" required
                    class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-gray-300 rounded-lg p-2 bg-white cursor-pointer">
                <span class="text-[10px] text-gray-400 mt-1 block">Maksimum ukuran file: 5 MB</span>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeImportModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span>Mulai Import Guru</span>
                </button>
            </div>
        </form>
    </div>
</div>


<div id="deleteAllModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative text-center">
        <div class="w-14 h-14 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-4 text-2xl">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <h3 class="text-lg font-bold text-gray-900 mb-2">Hapus Seluruh Data Akun Guru?</h3>
        <p class="text-sm text-gray-500 mb-4 leading-relaxed">
            Tindakan ini akan menghapus <strong>seluruh akun pendidik (guru)</strong> pada sekolah Anda. Akun login administrator Anda yang sedang aktif <strong>tidak</strong> akan terhapus.
        </p>

        <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-left text-xs text-amber-800 mb-6 flex items-start gap-2">
            <i class="fa-solid fa-circle-info text-amber-600 mt-0.5"></i>
            <span>Penugasan rombel dan nilai yang telah diinput guru mungkin akan dinonaktifkan. Pastikan tindakan ini telah disetujui pihak sekolah.</span>
        </div>

        <form method="POST" action="<?php echo e(route('teachers.destroy-all')); ?>" class="flex items-center justify-center gap-3">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="button" onclick="closeDeleteAllModal()"
                class="w-1/2 px-4 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">
                Batal
            </button>
            <button type="submit"
                class="w-1/2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold shadow-lg shadow-red-500/25 transition inline-flex items-center justify-center gap-2">
                <i class="fa-solid fa-trash-can"></i>
                <span>Ya, Hapus Semua</span>
            </button>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function openImportModal() {
        const modal = document.getElementById('importModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeImportModal() {
        const modal = document.getElementById('importModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openCreateModal() {
        const modal = document.getElementById('createModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCreateModal() {
        const modal = document.getElementById('createModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openEditModal(teacher) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        form.action = "<?php echo e(url('/dashboard/teachers')); ?>/" + teacher.id;

        document.getElementById('edit_name').value = teacher.name;
        document.getElementById('edit_email').value = teacher.email;
        document.getElementById('edit_role').value = teacher.role;
        if (document.getElementById('edit_school_id')) {
            document.getElementById('edit_school_id').value = teacher.school_id || '';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openDeleteAllModal() {
        const modal = document.getElementById('deleteAllModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteAllModal() {
        const modal = document.getElementById('deleteAllModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.teacher-checkbox');
        checkboxes.forEach(cb => cb.checked = master.checked);
        updateBulkActionState();
    }

    function updateBulkActionState() {
        const checkboxes = document.querySelectorAll('.teacher-checkbox:checked');
        const bulkBar = document.getElementById('bulkActionBar');
        const countText = document.getElementById('selectedCountText');
        const master = document.getElementById('selectAllCheckbox');
        const allCheckboxes = document.querySelectorAll('.teacher-checkbox');

        const count = checkboxes.length;
        if (countText) {
            countText.innerText = count + ' guru dipilih';
        }

        if (count > 0) {
            bulkBar.classList.remove('hidden');
            bulkBar.classList.add('flex');
        } else {
            bulkBar.classList.add('hidden');
            bulkBar.classList.remove('flex');
        }

        if (master && allCheckboxes.length > 0) {
            master.checked = (checkboxes.length === allCheckboxes.length);
        }
    }

    function uncheckAll() {
        const master = document.getElementById('selectAllCheckbox');
        if (master) master.checked = false;
        const checkboxes = document.querySelectorAll('.teacher-checkbox');
        checkboxes.forEach(cb => cb.checked = false);
        updateBulkActionState();
    }

    function submitBulkDelete() {
        const count = document.querySelectorAll('.teacher-checkbox:checked').length;
        if (count === 0) return;
        if (confirm(`Apakah Anda yakin ingin menghapus ${count} akun guru terpilih?`)) {
            document.getElementById('bulkDeleteForm').submit();
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/teachers/index.blade.php ENDPATH**/ ?>