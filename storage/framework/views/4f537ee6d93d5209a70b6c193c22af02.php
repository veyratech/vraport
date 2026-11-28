<?php $__env->startSection('title', 'Data Siswa - ' . (auth()->user()->school->name ?? 'E-Rapor')); ?>
<?php $__env->startSection('header-title', 'Data Peserta Didik'); ?>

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

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Total Siswa</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e(number_format($stats['total'])); ?></p>
                <span class="text-[11px] text-gray-400">Terdaftar</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Laki-Laki</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e(number_format($stats['male'])); ?></p>
                <span class="text-[11px] text-gray-400">Siswa putra</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-mars"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Perempuan</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e(number_format($stats['female'])); ?></p>
                <span class="text-[11px] text-gray-400">Siswa putri</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-pink-50 text-pink-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-venus"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Total Kelas</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($stats['classes']); ?></p>
                <span class="text-[11px] text-gray-400">Rombel aktif</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-school"></i>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow-xs border border-gray-200/80 overflow-hidden">

        
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <h3 class="text-sm font-bold text-gray-800">Daftar Siswa</h3>
                <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md bg-blue-50 text-blue-700 border border-blue-100">
                    <?php echo e(number_format($stats['total'])); ?> Siswa
                </span>
            </div>

            <div class="flex items-center gap-2">
                <?php if($stats['total'] > 0): ?>
                <button type="button" onclick="openDeleteAllModal()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus seluruh data siswa sekolah">
                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                    <span>Hapus Semua</span>
                </button>
                <?php endif; ?>
                <a href="<?php echo e(route('students.template')); ?>"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-xs font-semibold shadow-xs transition"
                    title="Unduh template CSV untuk import data siswa">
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
                    <span>Tambah Siswa</span>
                </button>
            </div>
        </div>

        
        <div class="px-5 py-3 bg-gray-50/70 border-b border-gray-100">
            <form method="GET" action="<?php echo e(route('students.index')); ?>" class="flex flex-wrap items-center gap-2.5">
                <div class="relative flex-1 min-w-[200px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                        placeholder="Cari nama, NIS, atau NISN..."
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

                <select name="class_id" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                    <option value="">Semua Kelas</option>
                    <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php echo e(request('class_id') == $c->id ? 'selected' : ''); ?>>
                            <?php echo e($c->name); ?> (Tingkat <?php echo e($c->grade_level); ?>)<?php echo e(auth()->user()->role === 'super_admin' && $c->school ? ' - ' . $c->school->name : ''); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <select name="gender" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                    <option value="">Semua Gender</option>
                    <option value="L" <?php echo e(request('gender') === 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                    <option value="P" <?php echo e(request('gender') === 'P' ? 'selected' : ''); ?>>Perempuan</option>
                </select>

                <?php if(request('search') || request('class_id') || request('gender') || request('school_id')): ?>
                    <a href="<?php echo e(route('students.index')); ?>" class="text-xs text-gray-400 hover:text-red-600 font-medium transition px-1">
                        <i class="fa-solid fa-rotate-left mr-1"></i>Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        
        <form id="bulkDeleteForm" method="POST" action="<?php echo e(route('students.bulk-destroy')); ?>">
            <?php echo csrf_field(); ?>
        </form>

        
        <div id="bulkActionBar" class="hidden mx-6 my-3 p-3 bg-red-50 border border-red-200 text-red-800 rounded-xl items-center justify-between shadow-sm">
            <div class="flex items-center gap-2 text-xs font-semibold">
                <i class="fa-solid fa-check-double text-red-600"></i>
                <span id="selectedCountText">0 siswa dipilih</span>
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
                <thead class="bg-gray-50 text-gray-700 uppercase font-semibold text-xs border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-4 w-10 text-center">
                            <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)" title="Pilih Semua"
                                class="w-4 h-4 rounded text-primary focus:ring-primary border-gray-300 cursor-pointer">
                        </th>
                        <?php if(auth()->user()->role === 'super_admin'): ?>
                        <th class="py-3.5 px-6">Lembaga / Sekolah</th>
                        <?php endif; ?>
                        <th class="py-3.5 px-6">Identitas Siswa</th>
                        <th class="py-3.5 px-6">NIS / NISN</th>
                        <th class="py-3.5 px-6">Kelas</th>
                        <th class="py-3.5 px-6 text-center">Gender</th>
                        <th class="py-3.5 px-6 text-center">Bebas Tanggungan</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-blue-50/40 transition">
                        <td class="py-4 px-4 text-center">
                            <input type="checkbox" name="ids[]" value="<?php echo e($student->id); ?>" form="bulkDeleteForm" onchange="updateBulkActionState()"
                                class="student-checkbox w-4 h-4 rounded text-primary focus:ring-primary border-gray-300 cursor-pointer">
                        </td>
                        <?php if(auth()->user()->role === 'super_admin'): ?>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                <i class="fa-solid fa-building-columns text-[10px]"></i>
                                <?php echo e($student->school->name ?? $student->class?->school?->name ?? 'Belum terhubung'); ?>

                            </span>
                        </td>
                        <?php endif; ?>
                        <td class="py-4 px-6">
                            <div class="font-semibold text-gray-800 flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs">
                                    <?php echo e(strtoupper(substr($student->user->name ?? 'S', 0, 1))); ?>

                                </div>
                                <span><?php echo e($student->user->name ?? '-'); ?></span>
                            </div>
                            <span class="text-xs text-gray-400 ml-9"><?php echo e($student->user->email ?? '-'); ?></span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-medium text-gray-800">NIS: <?php echo e($student->nis); ?></div>
                            <div class="text-xs text-gray-400 font-mono">NISN: <?php echo e($student->nisn); ?></div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                <?php echo e($student->class->name ?? 'Belum Ditentukan'); ?>

                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <?php if($student->gender === 'L'): ?>
                                <span class="px-2 py-0.5 rounded text-xs font-medium bg-indigo-50 text-indigo-700">Laki-Laki</span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 rounded text-xs font-medium bg-pink-50 text-pink-700">Perempuan</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <?php if($student->is_cleared): ?>
                                <button type="button" onclick="openClearanceModal(<?php echo e(json_encode($student)); ?>)"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition"
                                    title="Klik untuk ubah tanggungan">
                                    <i class="fa-solid fa-circle-check text-emerald-500 text-[10px]"></i>
                                    <span>Bebas</span>
                                </button>
                            <?php else: ?>
                                <button type="button" onclick="openClearanceModal(<?php echo e(json_encode($student)); ?>)"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition"
                                    title="<?php echo e($student->clearance_notes ?: 'Tanggungan belum selesai'); ?>">
                                    <i class="fa-solid fa-triangle-exclamation text-amber-500 text-[10px]"></i>
                                    <span>Tertahan</span>
                                </button>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button" onclick="openClearanceModal(<?php echo e(json_encode($student)); ?>)"
                                    class="p-2 text-amber-600 hover:bg-amber-100 rounded-lg transition" title="Atur Bebas Tanggungan">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </button>
                                <button type="button" onclick="openEditModal(<?php echo e(json_encode($student)); ?>)"
                                    class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition" title="Edit Siswa">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form method="POST" action="<?php echo e(route('students.destroy', $student->id)); ?>"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan siswa <?php echo e($student->user->name ?? ''); ?>?')" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="p-2 text-red-500 hover:bg-red-100 rounded-lg transition" title="Hapus Siswa">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="<?php echo e(auth()->user()->role === 'super_admin' ? '7' : '6'); ?>" class="py-8 text-center text-gray-400">
                            <i class="fa-solid fa-user-slash text-3xl mb-2 block"></i>
                            Belum ada data siswa yang cocok dengan filter pencarian.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($students->hasPages()): ?>
        <div class="p-4 border-t border-gray-100">
            <?php echo e($students->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>


<div id="createModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Tambah Peserta Didik</h3>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('students.store')); ?>" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap Siswa *</label>
                <input type="text" name="name" required placeholder="Contoh: Muhammad Rizki"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">NIS *</label>
                    <input type="text" name="nis" required placeholder="Nomor Induk Siswa"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">NISN *</label>
                    <input type="text" name="nisn" required placeholder="10 Digit NISN"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kelas *</label>
                    <select name="class_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                        <option value="">Pilih Kelas</option>
                        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?> (Kelas <?php echo e($c->grade_level); ?>)<?php echo e(auth()->user()->role === 'super_admin' && $c->school ? ' - ' . $c->school->name : ''); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Kelamin *</label>
                    <select name="gender" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Email Siswa *</label>
                <input type="email" name="email" required placeholder="siswa@sekolah.sch.id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                <input type="date" name="birth_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                    Simpan Siswa
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Edit Data Siswa</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editForm" method="POST" action="" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap Siswa *</label>
                <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">NIS *</label>
                    <input type="text" id="edit_nis" name="nis" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">NISN *</label>
                    <input type="text" id="edit_nisn" name="nisn" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kelas *</label>
                    <select id="edit_class_id" name="class_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?> (Kelas <?php echo e($c->grade_level); ?>)<?php echo e(auth()->user()->role === 'super_admin' && $c->school ? ' - ' . $c->school->name : ''); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Kelamin *</label>
                    <select id="edit_gender" name="gender" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Email Siswa *</label>
                <input type="email" id="edit_email" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                <input type="date" id="edit_birth_date" name="birth_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                    Perbarui Data
                </button>
            </div>
        </form>
    </div>
</div>


<div id="clearanceModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-base">Atur Bebas Tanggungan</h3>
                    <p class="text-xs text-gray-400">Prasyarat unduh Rapor & SKL di portal siswa</p>
                </div>
            </div>
            <button onclick="closeClearanceModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="clearanceForm" method="POST" action="" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>

            <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-xs">
                <p class="text-gray-500">Siswa:</p>
                <p id="clearance_student_name" class="font-bold text-gray-800 text-sm mt-0.5">-</p>
                <p id="clearance_student_nisn" class="text-gray-400 font-mono mt-0.5">-</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Status Akses Unduh Dokumen *</label>
                <select id="clearance_status_select" name="is_cleared" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="1">Bebas Tanggungan (Bisa Unduh Rapor & SKL)</option>
                    <option value="0">Ditangguhkan / Tertahan (Unduh Terkunci)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Catatan Tanggungan (Opsional)</label>
                <textarea id="clearance_notes_input" name="clearance_notes" rows="2" placeholder="Contoh: Belum mengembalikan buku paket Matematika XII / Belum lunas administrasi" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary"></textarea>
                <p class="text-[11px] text-gray-400 mt-1">Pesan ini akan ditampilkan dengan ramah kepada siswa di portalnya jika status ditangguhkan.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeClearanceModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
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
                    <h3 class="font-bold text-gray-800 text-base">Import Data Siswa Massal</h3>
                    <p class="text-xs text-gray-400">Unggah ratusan data peserta didik via file CSV</p>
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
                        <li>Header: <code>nama, nis, nisn, gender, birth_date, email, kelas</code></li>
                        <li>Gender diisi <code>L</code> (Laki-laki) atau <code>P</code> (Perempuan).</li>
                        <li>Email dapat dikosongkan (otomatis digenerate sistem).</li>
                    </ul>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-200">
                <a href="<?php echo e(route('students.template')); ?>" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-100/70 hover:bg-emerald-200/70 px-3 py-1.5 rounded-lg transition">
                    <i class="fa-solid fa-download"></i>
                    <span>Unduh Contoh Template CSV (.csv)</span>
                </a>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('students.import')); ?>" enctype="multipart/form-data" class="space-y-4">
            <?php echo csrf_field(); ?>

            <?php if(auth()->user()->role === 'super_admin' && $schools->isNotEmpty()): ?>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Target Lembaga / Sekolah *</label>
                <select name="school_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>" <?php echo e(session('superadmin_active_school_id') == $s->id ? 'selected' : ''); ?>>
                            <?php echo e($s->name); ?> (<?php echo e($s->level); ?>)
                        </option>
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

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Kelas Default (Opsional)</label>
                <select name="default_class_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">-- Gunakan Kelas Dari Kolom CSV / Otomatis --</option>
                    <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?> (Kelas <?php echo e($c->grade_level); ?>)<?php echo e(auth()->user()->role === 'super_admin' && $c->school ? ' - ' . $c->school->name : ''); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <span class="text-[10px] text-gray-400 mt-1 block">Jika kolom 'kelas' di CSV kosong atau tidak cocok, siswa dimasukkan ke kelas ini.</span>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeImportModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span>Mulai Import Data</span>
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

        <h3 class="text-lg font-bold text-gray-900 mb-2">Hapus Seluruh Data Siswa?</h3>
        <p class="text-sm text-gray-500 mb-4 leading-relaxed">
            Tindakan ini akan menghapus <strong>seluruh data siswa dan akun login siswa</strong> yang terdaftar di sekolah Anda. Data nilai dan rapor terkait mungkin akan dinonaktifkan.
        </p>

        <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-left text-xs text-amber-800 mb-6 flex items-start gap-2">
            <i class="fa-solid fa-circle-info text-amber-600 mt-0.5"></i>
            <span>Pastikan Anda telah mencadangkan data jika diperlukan sebelum melakukan penghapusan massal ini.</span>
        </div>

        <form method="POST" action="<?php echo e(route('students.destroy-all')); ?>" class="flex items-center justify-center gap-3">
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

    function openEditModal(student) {
        document.getElementById('editForm').action = "<?php echo e(url('/dashboard/students')); ?>/" + student.id;
        document.getElementById('edit_name').value = student.user?.name || '';
        document.getElementById('edit_email').value = student.user?.email || '';
        document.getElementById('edit_nis').value = student.nis || '';
        document.getElementById('edit_nisn').value = student.nisn || '';
        document.getElementById('edit_class_id').value = student.class_id || '';
        document.getElementById('edit_gender').value = student.gender || 'L';
        document.getElementById('edit_birth_date').value = student.birth_date ? student.birth_date.split('T')[0] : '';

        const modal = document.getElementById('editModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openClearanceModal(student) {
        document.getElementById('clearanceForm').action = "<?php echo e(url('/dashboard/students')); ?>/" + student.id + "/clearance";
        document.getElementById('clearance_student_name').innerText = student.user?.name || '-';
        document.getElementById('clearance_student_nisn').innerText = (student.nis ? 'NIS: ' + student.nis : '') + (student.nisn ? ' | NISN: ' + student.nisn : '');
        document.getElementById('clearance_status_select').value = student.is_cleared ? '1' : '0';
        document.getElementById('clearance_notes_input').value = student.clearance_notes || '';

        const modal = document.getElementById('clearanceModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeClearanceModal() {
        const modal = document.getElementById('clearanceModal');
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
        const checkboxes = document.querySelectorAll('.student-checkbox');
        checkboxes.forEach(cb => cb.checked = master.checked);
        updateBulkActionState();
    }

    function updateBulkActionState() {
        const checkboxes = document.querySelectorAll('.student-checkbox:checked');
        const bulkBar = document.getElementById('bulkActionBar');
        const countText = document.getElementById('selectedCountText');
        const master = document.getElementById('selectAllCheckbox');
        const allCheckboxes = document.querySelectorAll('.student-checkbox');

        const count = checkboxes.length;
        if (countText) {
            countText.innerText = count + ' siswa dipilih';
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
        const checkboxes = document.querySelectorAll('.student-checkbox');
        checkboxes.forEach(cb => cb.checked = false);
        updateBulkActionState();
    }

    function submitBulkDelete() {
        const count = document.querySelectorAll('.student-checkbox:checked').length;
        if (count === 0) return;
        if (confirm(`Apakah Anda yakin ingin menghapus ${count} siswa terpilih?`)) {
            document.getElementById('bulkDeleteForm').submit();
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/students/index.blade.php ENDPATH**/ ?>