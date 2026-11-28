<?php $__env->startSection('title', 'Mata Pelajaran & Plotting Guru - ' . (auth()->user()->school->name ?? 'E-Rapor')); ?>
<?php $__env->startSection('header-title', 'Kurikulum & Mata Pelajaran'); ?>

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

    <?php if(session('error')): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-red-500 text-lg"></i>
                <p class="text-sm font-medium"><?php echo e(session('error')); ?></p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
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

    
    <?php
        $activeTab = request('tab', 'subjects');
    ?>
    <div class="flex items-center gap-2 border-b border-gray-200 bg-white px-4 rounded-xl shadow-sm">
        <a href="<?php echo e(route('subjects.index', ['tab' => 'subjects'])); ?>"
            class="px-5 py-3 text-xs sm:text-sm font-bold border-b-2 transition flex items-center gap-2 <?php echo e($activeTab !== 'assignments' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700'); ?>">
            <i class="fa-solid fa-book-bookmark"></i>
            <span>1. Daftar Mata Pelajaran (<?php echo e($stats['total']); ?>)</span>
        </a>
        <a href="<?php echo e(route('subjects.index', ['tab' => 'assignments'])); ?>"
            class="px-5 py-3 text-xs sm:text-sm font-bold border-b-2 transition flex items-center gap-2 <?php echo e($activeTab === 'assignments' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700'); ?>">
            <i class="fa-solid fa-chalkboard-user"></i>
            <span>2. Plotting Guru Pengampu (<?php echo e($assignments->count()); ?>)</span>
        </a>
    </div>

    <?php if($activeTab !== 'assignments'): ?>
        

        
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Total Mapel</span>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($stats['total']); ?></p>
                    <span class="text-[11px] text-gray-400">Dalam kurikulum</span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-book-bookmark"></i>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Kelompok Wajib</span>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($stats['wajib']); ?></p>
                    <span class="text-[11px] text-gray-400">Mapel umum</span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-base">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Kelompok Pilihan</span>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($stats['pilihan']); ?></p>
                    <span class="text-[11px] text-gray-400">Peminatan / Kejuruan</span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-puzzle-piece"></i>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Muatan Lokal</span>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($stats['mulok']); ?></p>
                    <span class="text-[11px] text-gray-400">Kearifan lokal</span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-pink-50 text-pink-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-earth-asia"></i>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-xl shadow-xs border border-gray-200/80 overflow-hidden">

            
            <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <h3 class="text-sm font-bold text-gray-800">Daftar Mata Pelajaran</h3>
                    <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md bg-blue-50 text-blue-700 border border-blue-100">
                        <?php echo e($stats['total']); ?> Mapel
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <?php if($stats['total'] > 0): ?>
                    <button type="button" onclick="openDeleteAllModal()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus seluruh data mata pelajaran sekolah">
                        <i class="fa-solid fa-trash-can text-[11px]"></i>
                        <span>Hapus Semua</span>
                    </button>
                    <?php endif; ?>
                    <button type="button" onclick="openCreateModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-xs transition">
                        <i class="fa-solid fa-plus text-[11px]"></i>
                        <span>Tambah Mapel Baru</span>
                    </button>
                </div>
            </div>

            
            <div class="px-5 py-3 bg-gray-50/70 border-b border-gray-100">
                <form method="GET" action="<?php echo e(route('subjects.index')); ?>" class="flex flex-wrap items-center gap-2.5">
                    <input type="hidden" name="tab" value="subjects">

                    <div class="relative flex-1 min-w-[200px]">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                            placeholder="Cari nama atau kode mapel..."
                            class="w-full pl-8 pr-3 py-1.5 bg-white border border-gray-200 rounded-lg text-xs text-gray-800 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition">
                    </div>

                    <?php if(auth()->user()->role === 'super_admin'): ?>
                    <select name="school_id" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                        <option value="">Semua Lembaga Mitra</option>
                        <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sch->id); ?>" <?php echo e(request('school_id') == $sch->id ? 'selected' : ''); ?>>
                                <?php echo e($sch->name); ?> (<?php echo e($sch->level); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php endif; ?>

                    <select name="category" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                        <option value="">Semua Kategori</option>
                        <option value="wajib" <?php echo e(request('category') === 'wajib' ? 'selected' : ''); ?>>Wajib</option>
                        <option value="pilihan" <?php echo e(request('category') === 'pilihan' ? 'selected' : ''); ?>>Pilihan / Kejuruan</option>
                        <option value="muatan_lokal" <?php echo e(request('category') === 'muatan_lokal' ? 'selected' : ''); ?>>Muatan Lokal</option>
                    </select>

                    <?php if(request('search') || request('category') || request('school_id')): ?>
                        <a href="<?php echo e(route('subjects.index', ['tab' => 'subjects'])); ?>" class="text-xs text-gray-400 hover:text-red-600 font-medium transition px-1">
                            <i class="fa-solid fa-rotate-left mr-1"></i>Reset
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            
            <form id="bulkDeleteForm" method="POST" action="<?php echo e(route('subjects.bulk-destroy')); ?>">
                <?php echo csrf_field(); ?>
            </form>

            
            <div id="bulkActionBar" class="hidden mx-6 my-3 p-3 bg-red-50 border border-red-200 text-red-800 rounded-xl items-center justify-between shadow-sm">
                <div class="flex items-center gap-2 text-xs font-semibold">
                    <i class="fa-solid fa-check-double text-red-600"></i>
                    <span id="selectedCountText">0 mata pelajaran dipilih</span>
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
                            <th class="py-3.5 px-6">Kode Mapel</th>
                            <th class="py-3.5 px-6">Nama Mata Pelajaran</th>
                            <?php if(auth()->user()->role === 'super_admin'): ?>
                            <th class="py-3.5 px-6">Lembaga / Sekolah</th>
                            <?php endif; ?>
                            <th class="py-3.5 px-6">Kategori Kurikulum</th>
                            <th class="py-3.5 px-6 text-center">Rombel Diajar</th>
                            <th class="py-3.5 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__empty_1 = true; $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-blue-50/40 transition">
                            <td class="py-4 px-4 text-center">
                                <input type="checkbox" name="ids[]" value="<?php echo e($subject->id); ?>" form="bulkDeleteForm" onchange="updateBulkActionState()"
                                    class="subject-checkbox w-4 h-4 rounded text-primary focus:ring-primary border-gray-300 cursor-pointer">
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-mono bg-blue-50 text-blue-700 px-2.5 py-1 rounded font-bold text-xs border border-blue-200">
                                    <?php echo e($subject->code); ?>

                                </span>
                            </td>
                            <td class="py-4 px-6 font-semibold text-gray-800">
                                <?php echo e($subject->name); ?>

                            </td>
                            <?php if(auth()->user()->role === 'super_admin'): ?>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-800 border border-blue-200">
                                    <i class="fa-solid fa-school text-[10px]"></i>
                                    <?php echo e($subject->school->name ?? 'Semua / Umum'); ?>

                                </span>
                            </td>
                            <?php endif; ?>
                            <td class="py-4 px-6">
                                <?php if($subject->category === 'wajib'): ?>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Wajib</span>
                                <?php elseif($subject->category === 'pilihan'): ?>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Pilihan</span>
                                <?php else: ?>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-pink-100 text-pink-700">Muatan Lokal</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <a href="<?php echo e(route('subjects.index', ['tab' => 'assignments'])); ?>" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-50 hover:bg-blue-50 text-gray-700 hover:text-blue-700 border border-gray-100 transition" title="Lihat penugasan guru di kelas">
                                    <i class="fa-solid fa-chalkboard-user text-blue-600"></i>
                                    <span><?php echo e($subject->teacher_subject_classes_count); ?> kelas</span>
                                </a>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" onclick="openEditModal(<?php echo e(json_encode($subject)); ?>)"
                                        class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition" title="Edit Mapel">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <form method="POST" action="<?php echo e(route('subjects.destroy', $subject->id)); ?>"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus mapel <?php echo e($subject->name); ?>?')" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="p-2 text-red-500 hover:bg-red-100 rounded-lg transition" title="Hapus Mapel">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e(auth()->user()->role === 'super_admin' ? '7' : '6'); ?>" class="py-8 text-center text-gray-400">
                                <i class="fa-solid fa-book-open text-3xl mb-2 block"></i>
                                Belum ada data mata pelajaran yang ditemukan.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($subjects->hasPages()): ?>
            <div class="p-4 border-t border-gray-100">
                <?php echo e($subjects->links()); ?>

            </div>
            <?php endif; ?>
        </div>

    <?php else: ?>
        

        <div class="bg-white rounded-xl shadow-xs border border-gray-200/80 overflow-hidden">

            
            <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <h3 class="text-sm font-bold text-gray-800">Plotting Penugasan Guru Mengajar</h3>
                    <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md bg-blue-50 text-blue-700 border border-blue-100">
                        <?php echo e($assignments->count()); ?> Penugasan
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="openAssignModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-xs transition">
                        <i class="fa-solid fa-plus text-[11px]"></i>
                        <span>Tugaskan Guru Mengajar</span>
                    </button>
                </div>
            </div>

            
            <div class="px-5 py-3 bg-gray-50/70 border-b border-gray-100">
                <form method="GET" action="<?php echo e(route('subjects.index')); ?>" class="flex flex-wrap items-center gap-2.5">
                    <input type="hidden" name="tab" value="assignments">

                    <?php if(auth()->user()->role === 'super_admin'): ?>
                    <select name="school_id" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                        <option value="">Semua Lembaga Mitra</option>
                        <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sch->id); ?>" <?php echo e(request('school_id') == $sch->id ? 'selected' : ''); ?>>
                                <?php echo e($sch->name); ?> (<?php echo e($sch->level); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php endif; ?>

                    <select name="filter_class_id" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                        <option value="">Semua Rombel / Kelas</option>
                        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>" <?php echo e(request('filter_class_id') == $c->id ? 'selected' : ''); ?>>
                                <?php echo e($c->name); ?> (Tingkat <?php echo e($c->grade_level); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <select name="filter_teacher_id" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                        <option value="">Semua Guru Pengampu</option>
                        <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($t->id); ?>" <?php echo e(request('filter_teacher_id') == $t->id ? 'selected' : ''); ?>>
                                <?php echo e($t->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <?php if(request('filter_class_id') || request('filter_teacher_id') || request('school_id')): ?>
                        <a href="<?php echo e(route('subjects.index', ['tab' => 'assignments'])); ?>" class="text-xs text-gray-400 hover:text-red-600 font-medium transition px-1">
                            <i class="fa-solid fa-rotate-left mr-1"></i>Reset
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 uppercase font-semibold text-[11px] border-b border-gray-100">
                        <tr>
                            <th class="py-3.5 px-6">Guru Pengampu</th>
                            <?php if(auth()->user()->role === 'super_admin'): ?>
                            <th class="py-3.5 px-6">Lembaga / Sekolah</th>
                            <?php endif; ?>
                            <th class="py-3.5 px-6">Mata Pelajaran</th>
                            <th class="py-3.5 px-6">Kelas / Rombel</th>
                            <th class="py-3.5 px-6">Tahun Pelajaran</th>
                            <th class="py-3.5 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__empty_1 = true; $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-blue-50/40 transition">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-gray-800 flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs">
                                        <?php echo e(strtoupper(substr($assign->teacher->name ?? 'G', 0, 1))); ?>

                                    </div>
                                    <span><?php echo e($assign->teacher->name ?? '-'); ?></span>
                                </div>
                                <div class="text-[11px] text-gray-400 mt-0.5"><?php echo e($assign->teacher->email ?? '-'); ?></div>
                            </td>
                            <?php if(auth()->user()->role === 'super_admin'): ?>
                            <td class="py-3.5 px-6">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-800 border border-blue-200">
                                    <i class="fa-solid fa-school text-[9px]"></i>
                                    <?php echo e($assign->class?->school?->name ?? $assign->teacher?->school?->name ?? '-'); ?>

                                </span>
                            </td>
                            <?php endif; ?>
                            <td class="py-3.5 px-6">
                                <div class="font-semibold text-gray-800"><?php echo e($assign->subject->name ?? '-'); ?></div>
                                <span class="font-mono text-[10px] text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded"><?php echo e($assign->subject->code ?? '-'); ?></span>
                            </td>
                            <td class="py-3.5 px-6">
                                <span class="font-bold text-gray-800"><?php echo e($assign->class->name ?? '-'); ?></span>
                                <div class="text-[10px] text-gray-400">Tingkat <?php echo e($assign->class->grade_level ?? '-'); ?></div>
                            </td>
                            <td class="py-3.5 px-6">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-700">
                                    <?php echo e($assign->academicYear->name ?? '2026/2027'); ?> (<?php echo e($assign->academicYear->semester ?? 'Ganjil'); ?>)
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-center">
                                <form method="POST" action="<?php echo e(route('subjects.unassign', $assign->id)); ?>"
                                    onsubmit="return confirm('Hapus penugasan mengajar ini?')" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition" title="Batalkan Penugasan">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e(auth()->user()->role === 'super_admin' ? '6' : '5'); ?>" class="py-8 text-center text-gray-400">
                                <i class="fa-solid fa-chalkboard-user text-3xl mb-2 block"></i>
                                Belum ada plotting penugasan guru mengajar. Klik tombol "Tugaskan Guru Mengajar".
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php endif; ?>

</div>


<div id="createModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800">Tambah Mata Pelajaran Baru</h3>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('subjects.store')); ?>" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>

            <?php if(auth()->user()->role === 'super_admin'): ?>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Lembaga / Sekolah *</label>
                <select name="school_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">-- Pilih Lembaga / Sekolah --</option>
                    <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($sch->id); ?>" <?php echo e((session('superadmin_active_school_id') == $sch->id || request('school_id') == $sch->id) ? 'selected' : ''); ?>>
                            <?php echo e($sch->name); ?> (<?php echo e($sch->level); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <?php endif; ?>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Mapel *</label>
                <input type="text" name="code" required placeholder="Contoh: MTK, BIND, FIS"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary uppercase">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Mata Pelajaran *</label>
                <input type="text" name="name" required placeholder="Contoh: Matematika Wajib"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kelompok Kurikulum *</label>
                <select name="category" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="wajib">Kelompok Wajib (Nasional)</option>
                    <option value="pilihan">Kelompok Pilihan / Peminatan</option>
                    <option value="muatan_lokal">Muatan Lokal</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Simpan Mapel
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800">Edit Mata Pelajaran</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editForm" method="POST" action="" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <?php if(auth()->user()->role === 'super_admin'): ?>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Lembaga / Sekolah *</label>
                <select id="edit_school_id" name="school_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($sch->id); ?>">
                            <?php echo e($sch->name); ?> (<?php echo e($sch->level); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <?php endif; ?>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Mapel *</label>
                <input type="text" id="edit_code" name="code" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary uppercase">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Mata Pelajaran *</label>
                <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kelompok Kurikulum *</label>
                <select id="edit_category" name="category" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="wajib">Kelompok Wajib (Nasional)</option>
                    <option value="pilihan">Kelompok Pilihan / Peminatan</option>
                    <option value="muatan_lokal">Muatan Lokal</option>
                </select>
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


<div id="assignModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Tugaskan Guru Mengajar</h3>
                <p class="text-xs text-gray-500 mt-0.5">Petakan guru ke mata pelajaran dan kelas yang diampu.</p>
            </div>
            <button onclick="closeAssignModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('subjects.assign')); ?>" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Guru Pengampu *</label>
                <select name="teacher_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">-- Pilih Guru --</option>
                    <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($t->id); ?>">
                            <?php echo e($t->name); ?> (<?php echo e($t->email); ?>)<?php if(auth()->user()->role === 'super_admin' && $t->school): ?> - [<?php echo e($t->school->name); ?>]<?php endif; ?>
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Mata Pelajaran *</label>
                <select name="subject_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    <?php $__currentLoopData = $allSubjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($sub->id); ?>"><?php echo e($sub->name); ?> (<?php echo e($sub->code); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Rombel / Kelas *</label>
                <select name="class_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">-- Pilih Kelas --</option>
                    <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>">
                            <?php echo e($c->name); ?> (Tingkat <?php echo e($c->grade_level); ?>)<?php if(auth()->user()->role === 'super_admin' && $c->school): ?> - [<?php echo e($c->school->name); ?>]<?php endif; ?>
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Tahun Pelajaran</label>
                <select name="academic_year_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                    <?php $__currentLoopData = $academicYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($ay->id); ?>" <?php echo e($ay->is_active ? 'selected' : ''); ?>>
                            <?php echo e($ay->name); ?> (<?php echo e($ay->semester); ?>) <?php echo e($ay->is_active ? '— Aktif' : ''); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeAssignModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Simpan Penugasan
                </button>
            </div>
        </form>
    </div>
</div>


<div id="deleteAllModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-base font-bold text-red-600 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>Konfirmasi Hapus Semua Mapel</span>
            </h3>
            <button onclick="closeDeleteAllModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="py-4 space-y-3 text-xs text-gray-600">
            <p class="font-semibold text-gray-800">Perhatian: Tindakan ini akan mengosongkan seluruh mata pelajaran sekolah Anda.</p>
        </div>

        <form method="POST" action="<?php echo e(route('subjects.destroy-all')); ?>" class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="button" onclick="closeDeleteAllModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                Batal
            </button>
            <button type="submit" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-bold shadow-sm transition">
                Ya, Hapus Semua Mapel
            </button>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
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

    function openEditModal(subject) {
        document.getElementById('editForm').action = `<?php echo e(url('dashboard/subjects')); ?>/${subject.id}`;
        document.getElementById('edit_code').value = subject.code;
        document.getElementById('edit_name').value = subject.name;
        document.getElementById('edit_category').value = subject.category;

        if (document.getElementById('edit_school_id') && subject.school_id) {
            document.getElementById('edit_school_id').value = subject.school_id;
        }

        const modal = document.getElementById('editModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openAssignModal() {
        const modal = document.getElementById('assignModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeAssignModal() {
        const modal = document.getElementById('assignModal');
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
        const checkboxes = document.querySelectorAll('.subject-checkbox');
        checkboxes.forEach(cb => cb.checked = master.checked);
        updateBulkActionState();
    }

    function updateBulkActionState() {
        const checkboxes = document.querySelectorAll('.subject-checkbox:checked');
        const bulkBar = document.getElementById('bulkActionBar');
        const countText = document.getElementById('selectedCountText');
        const master = document.getElementById('selectAllCheckbox');
        const allCheckboxes = document.querySelectorAll('.subject-checkbox');

        const count = checkboxes.length;
        if (countText) {
            countText.innerText = count + ' mata pelajaran dipilih';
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
        const checkboxes = document.querySelectorAll('.subject-checkbox');
        checkboxes.forEach(cb => cb.checked = false);
        updateBulkActionState();
    }

    function submitBulkDelete() {
        const count = document.querySelectorAll('.subject-checkbox:checked').length;
        if (count === 0) return;
        if (confirm(`Apakah Anda yakin ingin menghapus ${count} mata pelajaran terpilih?`)) {
            document.getElementById('bulkDeleteForm').submit();
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/subjects/index.blade.php ENDPATH**/ ?>