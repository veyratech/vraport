<?php $__env->startSection('title', 'Data Rombel & Kelas'); ?>
<?php $__env->startSection('header-title', 'Data Rombel & Kelas'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Total Rombel</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($totalClasses); ?></p>
                <span class="text-[11px] text-gray-400">Kelas aktif</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-door-open"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Siswa Terdaftar</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($totalStudents); ?></p>
                <span class="text-[11px] text-gray-400">Tergabung dalam kelas</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Rata-rata Kapasitas</span>
                <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5"><?php echo e($totalClasses > 0 ? round($totalStudents / $totalClasses) : 0); ?></p>
                <span class="text-[11px] text-gray-400">Siswa per rombel</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow-xs border border-gray-200/80 overflow-hidden">

        
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <h3 class="text-sm font-bold text-gray-800">Daftar Kelas & Wali Kelas</h3>
                <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md bg-blue-50 text-blue-700 border border-blue-100">
                    <?php echo e($totalClasses); ?> Kelas
                </span>
            </div>

            <div class="flex items-center gap-2">
                <?php if($totalClasses > 0): ?>
                <button type="button" onclick="openDeleteAllModal()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus seluruh rombel kelas">
                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                    <span>Hapus Semua</span>
                </button>
                <?php endif; ?>
                <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-xs transition">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Tambah Rombel Kelas</span>
                </button>
            </div>
        </div>

        
        <div class="px-5 py-3 bg-gray-50/70 border-b border-gray-100">
            <form method="GET" action="<?php echo e(route('classes.index')); ?>" class="flex flex-wrap items-center gap-2.5">
                <div class="relative flex-1 min-w-[200px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                        placeholder="Cari berdasarkan nama kelas (misal: X RPL 1, VII A)..."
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

                <select name="grade_level" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                    <option value="">Semua Tingkat</option>
                    <?php for($i = 1; $i <= 12; $i++): ?>
                        <option value="<?php echo e($i); ?>" <?php echo e(request('grade_level') == $i ? 'selected' : ''); ?>>Tingkat <?php echo e($i); ?></option>
                    <?php endfor; ?>
                </select>

                <?php if(request('search') || request('grade_level') || request('school_id')): ?>
                    <a href="<?php echo e(route('classes.index')); ?>" class="text-xs text-gray-400 hover:text-red-600 font-medium transition px-1">
                        <i class="fa-solid fa-rotate-left mr-1"></i>Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        
        <form id="bulkDeleteForm" method="POST" action="<?php echo e(route('classes.bulk-destroy')); ?>">
            <?php echo csrf_field(); ?>
        </form>

        
        <div id="bulkActionBar" class="hidden mx-6 my-3 p-3 bg-red-50 border border-red-200 text-red-800 rounded-xl items-center justify-between shadow-sm">
            <div class="flex items-center gap-2 text-xs font-semibold">
                <i class="fa-solid fa-check-double text-red-600"></i>
                <span id="selectedCountText">0 kelas dipilih</span>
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
                        <th class="py-3 px-5">Nama Rombel</th>
                        <?php if(auth()->user()->role === 'super_admin'): ?>
                        <th class="py-3 px-5">Lembaga / Sekolah</th>
                        <?php endif; ?>
                        <th class="py-3 px-5">Tingkat Kelas</th>
                        <th class="py-3 px-5">Guru Wali Kelas</th>
                        <th class="py-3 px-5">Tahun Ajaran</th>
                        <th class="py-3 px-5">Jumlah Siswa</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 text-center">
                                <?php if($c->students_count === 0): ?>
                                    <input type="checkbox" name="ids[]" value="<?php echo e($c->id); ?>" form="bulkDeleteForm" onchange="updateBulkActionState()"
                                        class="class-checkbox w-4 h-4 rounded text-primary focus:ring-primary border-gray-300 cursor-pointer">
                                <?php else: ?>
                                    <span title="Masih ada <?php echo e($c->students_count); ?> siswa di kelas ini"><i class="fa-solid fa-lock text-gray-300 text-xs"></i></span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-primary flex items-center justify-center font-bold text-sm">
                                        <i class="fa-solid fa-chalkboard"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-base"><?php echo e($c->name); ?></p>
                                        <a href="<?php echo e(route('students.index', ['class_id' => $c->id])); ?>" class="text-[11px] text-blue-600 hover:underline">
                                            <i class="fa-solid fa-arrow-up-right-from-square mr-0.5"></i> Lihat siswa kelas ini
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <?php if(auth()->user()->role === 'super_admin'): ?>
                            <td class="py-3.5 px-5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-800 border border-blue-200">
                                    <i class="fa-solid fa-school text-[10px]"></i>
                                    <?php echo e($c->school->name ?? 'Belum terhubung'); ?>

                                </span>
                            </td>
                            <?php endif; ?>
                            <td class="py-3.5 px-5">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-gray-100 text-gray-700">
                                    Tingkat <?php echo e($c->grade_level); ?>

                                </span>
                            </td>
                            <td class="py-3.5 px-5">
                                <?php if($c->homeroomTeacher): ?>
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-[10px] font-bold">
                                            <?php echo e(strtoupper(substr($c->homeroomTeacher->name, 0, 1))); ?>

                                        </div>
                                        <div>
                                            <span class="text-xs font-semibold text-gray-800 block"><?php echo e($c->homeroomTeacher->name); ?></span>
                                            <?php if(auth()->user()->role === 'super_admin' && $c->homeroomTeacher->school): ?>
                                                <span class="text-[10px] text-gray-400 block"><?php echo e($c->homeroomTeacher->school->name); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs text-amber-600 italic">Belum ditentukan</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 px-5 text-xs text-gray-600">
                                <?php echo e($c->academicYear ? $c->academicYear->name . ' (' . $c->academicYear->semester . ')' : '-'); ?>

                            </td>
                            <td class="py-3.5 px-5">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full <?php echo e($c->students_count > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-500'); ?>">
                                    <i class="fa-solid fa-user-graduate mr-1"></i> <?php echo e($c->students_count); ?> Siswa
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick="openEditModal(<?php echo e(json_encode($c)); ?>)" class="p-2 text-gray-400 hover:text-primary transition" title="Edit Kelas">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    <form method="POST" action="<?php echo e(route('classes.destroy', $c->id)); ?>" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition" title="Hapus">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e(auth()->user()->role === 'super_admin' ? '8' : '7'); ?>" class="py-12 text-center text-gray-400">
                                <i class="fa-solid fa-door-closed text-3xl mb-2 text-gray-300 block"></i>
                                <p class="text-sm">Belum ada data rombel kelas.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($classes->hasPages()): ?>
            <div class="p-4 border-t border-gray-100">
                <?php echo e($classes->links()); ?>

            </div>
        <?php endif; ?>
    </div>

</div>


<div id="createModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Tambah Rombel Kelas</h3>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('classes.store')); ?>" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>

            <?php if(auth()->user()->role === 'super_admin'): ?>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Lembaga / Sekolah *</label>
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
                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Rombel / Kelas *</label>
                <input type="text" name="name" required placeholder="Contoh: X RPL-1, XI IPA-2, VII-A"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tingkat Pendidikan (Grade) *</label>
                <select name="grade_level" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <optgroup label="Tingkat SMA / SMK">
                        <option value="10">Kelas 10</option>
                        <option value="11">Kelas 11</option>
                        <option value="12">Kelas 12</option>
                    </optgroup>
                    <optgroup label="Tingkat SMP / MTs">
                        <option value="7">Kelas 7</option>
                        <option value="8">Kelas 8</option>
                        <option value="9">Kelas 9</option>
                    </optgroup>
                    <optgroup label="Tingkat SD / MI">
                        <option value="1">Kelas 1</option>
                        <option value="2">Kelas 2</option>
                        <option value="3">Kelas 3</option>
                        <option value="4">Kelas 4</option>
                        <option value="5">Kelas 5</option>
                        <option value="6">Kelas 6</option>
                    </optgroup>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Guru Wali Kelas *</label>
                <select name="homeroom_teacher_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Pilih Wali Kelas</option>
                    <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($teacher->id); ?>">
                            <?php echo e($teacher->name); ?><?php if(auth()->user()->role === 'super_admin' && $teacher->school): ?> - (<?php echo e($teacher->school->name); ?>)<?php endif; ?>
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tahun Ajaran</label>
                <select name="academic_year_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <?php $__currentLoopData = $academicYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($year->id); ?>" <?php echo e($year->is_active ? 'selected' : ''); ?>>
                            <?php echo e($year->name); ?> - <?php echo e($year->semester); ?> <?php echo e($year->is_active ? '(Aktif)' : ''); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                    Simpan Rombel
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Edit Rombel Kelas</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editForm" method="POST" action="" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <?php if(auth()->user()->role === 'super_admin'): ?>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Lembaga / Sekolah *</label>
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
                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Rombel / Kelas *</label>
                <input type="text" id="edit_name" name="name" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tingkat Pendidikan *</label>
                <select id="edit_grade_level" name="grade_level" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <?php for($i = 1; $i <= 12; $i++): ?>
                        <option value="<?php echo e($i); ?>">Kelas <?php echo e($i); ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Guru Wali Kelas *</label>
                <select id="edit_homeroom_teacher_id" name="homeroom_teacher_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($teacher->id); ?>">
                            <?php echo e($teacher->name); ?><?php if(auth()->user()->role === 'super_admin' && $teacher->school): ?> - (<?php echo e($teacher->school->name); ?>)<?php endif; ?>
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tahun Ajaran</label>
                <select id="edit_academic_year_id" name="academic_year_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <?php $__currentLoopData = $academicYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($year->id); ?>">
                            <?php echo e($year->name); ?> - <?php echo e($year->semester); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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


<div id="deleteAllModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative text-center">
        <div class="w-14 h-14 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-4 text-2xl">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <h3 class="text-lg font-bold text-gray-900 mb-2">Hapus Seluruh Rombel Kelas?</h3>
        <p class="text-sm text-gray-500 mb-4 leading-relaxed">
            Tindakan ini akan menghapus <strong>seluruh data rombongan belajar (kelas)</strong> di sekolah Anda. Kelas yang masih memiliki siswa terdaftar tidak akan dapat dihapus secara sembarangan demi keamanan data.
        </p>

        <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-left text-xs text-amber-800 mb-6 flex items-start gap-2">
            <i class="fa-solid fa-circle-info text-amber-600 mt-0.5"></i>
            <span>Jika terdapat siswa di dalam kelas, kosongkan atau pindahkan siswa terlebih dahulu sebelum menghapus rombel.</span>
        </div>

        <form method="POST" action="<?php echo e(route('classes.destroy-all')); ?>" class="flex items-center justify-center gap-3">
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

    function openEditModal(c) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        form.action = "<?php echo e(url('/dashboard/classes')); ?>/" + c.id;

        document.getElementById('edit_name').value = c.name;
        document.getElementById('edit_grade_level').value = c.grade_level;
        document.getElementById('edit_homeroom_teacher_id').value = c.homeroom_teacher_id;
        document.getElementById('edit_academic_year_id').value = c.academic_year_id;

        if (document.getElementById('edit_school_id') && c.school_id) {
            document.getElementById('edit_school_id').value = c.school_id;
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
        const checkboxes = document.querySelectorAll('.class-checkbox');
        checkboxes.forEach(cb => cb.checked = master.checked);
        updateBulkActionState();
    }

    function updateBulkActionState() {
        const checkboxes = document.querySelectorAll('.class-checkbox:checked');
        const bulkBar = document.getElementById('bulkActionBar');
        const countText = document.getElementById('selectedCountText');
        const master = document.getElementById('selectAllCheckbox');
        const allCheckboxes = document.querySelectorAll('.class-checkbox');

        const count = checkboxes.length;
        if (countText) {
            countText.innerText = count + ' kelas dipilih';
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
        const checkboxes = document.querySelectorAll('.class-checkbox');
        checkboxes.forEach(cb => cb.checked = false);
        updateBulkActionState();
    }

    function submitBulkDelete() {
        const count = document.querySelectorAll('.class-checkbox:checked').length;
        if (count === 0) return;
        if (confirm(`Apakah Anda yakin ingin menghapus ${count} rombel kelas terpilih?`)) {
            document.getElementById('bulkDeleteForm').submit();
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/classes/index.blade.php ENDPATH**/ ?>