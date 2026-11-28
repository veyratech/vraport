<?php $__env->startSection('title', 'Tahun Pelajaran & Periode'); ?>
<?php $__env->startSection('header-title', 'Tahun Pelajaran & Periode Akademik'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <h3 class="text-sm font-bold text-gray-800">Manajemen Tahun Pelajaran</h3>
            <span class="px-2.5 py-1 text-xs font-semibold rounded-md bg-blue-50 text-blue-700 border border-blue-100">
                <i class="fa-solid fa-calendar-days mr-1"></i> Kalender Akademik
            </span>
            <?php if($activeYear): ?>
                <span class="px-2.5 py-1 text-xs font-semibold rounded-md bg-emerald-50 text-emerald-700 border border-emerald-100">
                    <i class="fa-solid fa-circle-check mr-1"></i> Aktif: <?php echo e($activeYear->name); ?> - Semester <?php echo e($activeYear->semester); ?>

                </span>
            <?php endif; ?>
        </div>

        <div class="flex items-center gap-2">
            <?php if(auth()->user()->role === 'super_admin'): ?>
            <form method="GET" action="<?php echo e(route('academic-years.index')); ?>" class="flex items-center gap-1.5">
                <select name="school_id" onchange="this.form.submit()" class="py-1.5 px-3 border border-gray-200 rounded-lg text-xs bg-white text-gray-700 outline-none">
                    <option value="">Semua Lembaga Mitra</option>
                    <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($sch->id); ?>" <?php echo e(request('school_id') == $sch->id ? 'selected' : ''); ?>>
                            <?php echo e($sch->name); ?> (<?php echo e($sch->level); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php if(request('school_id')): ?>
                    <a href="<?php echo e(route('academic-years.index')); ?>" class="text-xs text-gray-400 hover:text-red-600 font-medium px-1">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                <?php endif; ?>
            </form>
            <?php endif; ?>

            <button onclick="openCreateModal()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-xs transition">
                <i class="fa-solid fa-plus text-[11px]"></i>
                <span>Tambah Tahun Pelajaran</span>
            </button>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white rounded-2xl p-6 shadow-sm border <?php echo e($year->is_active ? 'border-primary ring-2 ring-blue-100 shadow-md' : 'border-gray-100'); ?> relative flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full <?php echo e($year->semester === 'Ganjil' ? 'bg-amber-100 text-amber-800' : 'bg-purple-100 text-purple-800'); ?>">
                                Semester <?php echo e($year->semester); ?>

                            </span>
                            <?php if(auth()->user()->role === 'super_admin'): ?>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-800 border border-blue-200">
                                    <i class="fa-solid fa-school text-[9px]"></i>
                                    <?php echo e($year->school->name ?? 'Umum'); ?>

                                </span>
                            <?php endif; ?>
                        </div>
                        <?php if($year->is_active): ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-500 text-white rounded-full text-xs font-bold shadow-sm animate-pulse">
                                <i class="fa-solid fa-check"></i> Sedang Aktif
                            </span>
                        <?php endif; ?>
                    </div>

                    <h3 class="text-2xl font-black text-gray-800 mb-1">
                        <?php echo e($year->name); ?>

                    </h3>
                    <p class="text-xs text-gray-500 mb-4">
                        Dibuat pada <?php echo e($year->created_at->format('d M Y')); ?>

                    </p>

                    <div class="grid grid-cols-2 gap-3 py-3 border-y border-gray-100 text-xs">
                        <div>
                            <span class="text-gray-400 block">Total Kelas:</span>
                            <span class="font-bold text-gray-700 text-sm"><?php echo e($year->classes_count ?? 0); ?> Rombel</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block">Total Rapor:</span>
                            <span class="font-bold text-gray-700 text-sm"><?php echo e($year->report_cards_count ?? 0); ?> Dokumen</span>
                        </div>
                    </div>

                    <div class="mt-3 text-xs">
                        <span class="text-gray-400">Titimangsa Rapor:</span>
                        <span class="font-bold <?php echo e($year->report_date ? 'text-primary' : 'text-gray-400 italic'); ?> ml-1">
                            <?php echo e($year->report_date ? \Carbon\Carbon::parse($year->report_date)->translatedFormat('d F Y') : 'Belum diatur'); ?>

                        </span>
                    </div>
                </div>

                <div class="pt-4 mt-4 flex items-center justify-between border-t border-gray-100">
                    <div class="flex items-center gap-2">
                        <?php if(!$year->is_active): ?>
                            <form method="POST" action="<?php echo e(route('academic-years.activate', $year->id)); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="px-3 py-1.5 bg-blue-50 text-primary hover:bg-primary hover:text-white rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-toggle-on"></i>
                                    <span>Aktifkan</span>
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="text-xs font-semibold text-emerald-600 flex items-center gap-1">
                                <i class="fa-solid fa-lock"></i> Aktif
                            </span>
                        <?php endif; ?>

                        <button type="button" onclick="openEditModal(<?php echo e(json_encode($year)); ?>)"
                            class="p-1.5 text-gray-500 hover:text-primary rounded-lg hover:bg-gray-100 transition" title="Ubah Titimangsa & Periode">
                            <i class="fa-solid fa-pen text-xs"></i>
                        </button>
                    </div>

                    <?php if(!$year->is_active): ?>
                        <form method="POST" action="<?php echo e(route('academic-years.destroy', $year->id)); ?>" onsubmit="return confirm('Yakin ingin menghapus tahun pelajaran ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 transition" title="Hapus">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full bg-white rounded-2xl p-12 text-center text-gray-400 border border-gray-100">
                <i class="fa-solid fa-calendar-xmark text-4xl mb-3 text-gray-300"></i>
                <p class="text-sm font-semibold text-gray-600">Belum Ada Tahun Pelajaran</p>
                <p class="text-xs text-gray-400 mt-1">Silakan tambahkan tahun pelajaran pertama untuk lembaga ini.</p>
            </div>
        <?php endif; ?>
    </div>

</div>


<div id="createModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Tambah Tahun Pelajaran</h3>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('academic-years.store')); ?>" class="space-y-4 mt-4">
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
                <label class="block text-xs font-medium text-gray-700 mb-1">Tahun Pelajaran *</label>
                <input type="text" name="name" required placeholder="Contoh: 2026/2027 atau 2027/2028"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Semester *</label>
                <select name="semester" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="Ganjil">Semester Ganjil</option>
                    <option value="Genap">Semester Genap</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Titimangsa Pembagian Rapor</label>
                <input type="date" name="report_date"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
                <p class="text-[10px] text-gray-400 mt-0.5">Tanggal resmi dinas yang dicetak pada tanda tangan rapor peserta didik.</p>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" id="is_active" name="is_active" value="1" class="rounded text-primary focus:ring-primary h-4 w-4">
                <label for="is_active" class="text-xs text-gray-700 font-medium">Jadikan langsung sebagai tahun ajaran aktif</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                    Simpan Periode
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Ubah Tahun Ajaran & Titimangsa</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editForm" method="POST" action="" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tahun Pelajaran *</label>
                <input type="text" id="edit_name" name="name" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Semester *</label>
                <select id="edit_semester" name="semester" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="Ganjil">Semester Ganjil</option>
                    <option value="Genap">Semester Genap</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Titimangsa Pembagian Rapor</label>
                <input type="date" id="edit_report_date" name="report_date"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
                <p class="text-[10px] text-gray-400 mt-0.5">Tanggal resmi dinas yang dicetak pada tanda tangan rapor peserta didik.</p>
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

    function openEditModal(year) {
        document.getElementById('editForm').action = "<?php echo e(url('/dashboard/academic-years')); ?>/" + year.id;
        document.getElementById('edit_name').value = year.name || '';
        document.getElementById('edit_semester').value = year.semester || 'Ganjil';
        document.getElementById('edit_report_date').value = year.report_date ? year.report_date.substring(0, 10) : '';

        const modal = document.getElementById('editModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/academic_years/index.blade.php ENDPATH**/ ?>