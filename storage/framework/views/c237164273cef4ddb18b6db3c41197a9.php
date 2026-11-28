<?php $__env->startSection('header-title', 'Surat Keterangan Lulus (SKL) & Kelulusan'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <?php if(session('success')): ?>
        <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl flex items-center justify-between text-emerald-800 shadow-sm animate-fade-in">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                <span class="text-sm font-semibold"><?php echo e(session('success')); ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl flex items-center justify-between text-rose-800 shadow-sm animate-fade-in">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg"></i>
                <span class="text-sm font-semibold"><?php echo e(session('error')); ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php endif; ?>

    
    <div class="bg-gradient-to-r from-slate-900 via-blue-950 to-indigo-950 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-56 h-56 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-400/20 text-emerald-300 rounded-full text-xs font-bold uppercase tracking-wider mb-2 border border-emerald-400/30">
                    <i class="fa-solid fa-graduation-cap text-emerald-400"></i> Modul Kelulusan & SKL
                </div>
                <h1 class="text-2xl font-black tracking-tight">Penerbitan Surat Keterangan Lulus (SKL)</h1>
                <p class="text-sm text-blue-200 mt-1 max-w-2xl">
                    Generate nomor surat dinas otomatis, kelola status kelulusan peserta didik tingkat akhir, serta cetak dokumen SKL resmi dengan QR Code verifikasi.
                </p>
            </div>
            <?php if($selectedClass): ?>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?php echo e(route('graduation.template', $selectedClass->id)); ?>"
                    class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs font-semibold border border-white/20 transition">
                    <i class="fa-solid fa-file-csv text-emerald-400"></i>
                    <span>Template Nilai (.csv)</span>
                </a>
                <button type="button" onclick="openImportModal()"
                    class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold shadow-md transition">
                    <i class="fa-solid fa-file-arrow-up"></i>
                    <span>Impor Nilai Masal</span>
                </button>
                <a href="<?php echo e(route('graduation.download-zip', $selectedClass->id)); ?>"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-950 rounded-xl text-xs font-bold shadow-md hover:shadow-lg transition">
                    <i class="fa-solid fa-file-zipper"></i>
                    <span>Unduh Semua SKL (.zip)</span>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="<?php echo e(route('graduation.index')); ?>" class="flex items-center gap-3 w-full sm:w-auto">
            <label for="class_id" class="text-xs font-bold text-gray-700 whitespace-nowrap">
                <i class="fa-solid fa-users-rectangle text-primary mr-1"></i> Pilih Kelas / Rombel:
            </label>
            <select name="class_id" id="class_id" onchange="this.form.submit()"
                class="px-3.5 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 font-semibold focus:ring-2 focus:ring-primary focus:bg-white outline-none cursor-pointer">
                <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php echo e($selectedClass && $selectedClass->id == $c->id ? 'selected' : ''); ?>>
                        Kelas <?php echo e($c->name); ?> (Tingkat <?php echo e($c->grade_level); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </form>

        <div class="flex items-center gap-2 text-xs text-gray-500">
            <span class="px-2.5 py-1 bg-blue-50 text-blue-700 font-bold rounded-lg border border-blue-100">
                Tahun Ajaran: <?php echo e($activeAcademicYear->name ?? '-'); ?> (<?php echo e($activeAcademicYear->semester ?? '-'); ?>)
            </span>
            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-bold rounded-lg border border-emerald-100">
                Tanggal Kelulusan: <?php echo e($school->graduation_date ? $school->graduation_date->translatedFormat('d F Y') : 'Belum ditentukan'); ?>

            </span>
        </div>
    </div>

    
    <?php if($selectedClass): ?>
    <div class="bg-white rounded-2xl p-5 border border-gray-200/80 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-wand-magic-sparkles text-amber-500"></i> Generator Nomor Surat SKL Otomatis
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    Format aktif: <code class="text-primary font-bold bg-blue-50 px-2 py-0.5 rounded"><?php echo e($school->skl_letter_number_format ?: '421.3/{no}/' . ($school->code ?: 'SCH') . '/SKL/' . now()->year); ?></code>
                </p>
            </div>

            <form method="POST" action="<?php echo e(route('graduation.generate', $selectedClass->id)); ?>" class="flex items-center gap-2"
                onsubmit="return confirm('Apakah Anda yakin ingin meng-generate nomor SKL untuk seluruh siswa di kelas ini secara berurutan?')">
                <?php echo csrf_field(); ?>
                <div class="flex items-center gap-1.5 bg-gray-50 border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs">
                    <span class="text-gray-500 font-medium">No. Awal:</span>
                    <input type="number" name="start_number" value="1" min="1" class="w-16 bg-white border border-gray-300 rounded px-1.5 py-0.5 text-center font-bold text-xs outline-none">
                </div>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold shadow-sm transition flex items-center gap-1.5">
                    <i class="fa-solid fa-bolt"></i>
                    <span>Generate Nomor SKL Kelas</span>
                </button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    
    <?php if($studentsData->isEmpty()): ?>
        <div class="bg-white rounded-2xl p-12 text-center text-gray-400 border border-gray-100 shadow-sm">
            <i class="fa-solid fa-user-slash text-4xl mb-3 text-gray-300 block"></i>
            <p class="text-sm font-semibold text-gray-600">Belum Ada Siswa di Kelas Ini</p>
            <p class="text-xs text-gray-400 mt-1">Pilih kelas lain atau tambahkan siswa ke dalam rombel ini.</p>
        </div>
    <?php else: ?>
        <form method="POST" action="<?php echo e(route('graduation.save', $selectedClass->id)); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>

            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gray-50/50">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-list-check text-primary"></i> Data Kelulusan & Surat Keterangan Lulus (SKL)
                        </h3>
                        <p class="text-xs text-gray-400 mt-0.5">Kelola nomor surat, nilai kelulusan, dan status kelulusan dewan guru.</p>
                    </div>
                    <button type="submit"
                        class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Data SKL</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-gray-100/80 text-gray-700 text-[11px] font-bold uppercase border-b border-gray-200">
                            <tr>
                                <th class="py-3 px-3 w-10 text-center">No</th>
                                <th class="py-3 px-4 min-w-[200px]">Nama Peserta Didik</th>
                                <th class="py-3 px-3 min-w-[220px]">Nomor Surat SKL *</th>
                                <th class="py-3 px-3 w-32 text-center">Status Kelulusan</th>
                                <th class="py-3 px-3 w-28 text-center">Rerata Rapor</th>
                                <th class="py-3 px-3 w-28 text-center">Nilai Ujian</th>
                                <th class="py-3 px-3 w-24 text-center">Cetak SKL</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            <?php $__currentLoopData = $studentsData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-blue-50/30 transition">
                                    <td class="py-3 px-3 text-center font-bold text-gray-400"><?php echo e($index + 1); ?></td>
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-gray-900"><?php echo e($row->student->user->name); ?></div>
                                        <div class="text-[10px] text-gray-400 font-mono">NIS: <?php echo e($row->student->nis ?? '-'); ?> &bull; NISN: <?php echo e($row->student->nisn ?? '-'); ?></div>
                                    </td>
                                    <td class="py-2 px-3">
                                        <input type="text"
                                            name="skl[<?php echo e($row->student->id); ?>][letter_number]"
                                            value="<?php echo e($row->letterNumber); ?>"
                                            placeholder="Contoh: 421.3/001/SMK/SKL/2027"
                                            class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs font-mono outline-none focus:ring-1 focus:ring-primary focus:bg-white bg-gray-50/50">
                                    </td>
                                    <td class="py-2 px-3 text-center">
                                        <select
                                            name="skl[<?php echo e($row->student->id); ?>][status]"
                                            class="px-2 py-1.5 rounded-lg border text-xs font-bold outline-none cursor-pointer
                                                <?php echo e($row->status === 'LULUS' ? 'bg-emerald-50 text-emerald-800 border-emerald-300' : 'bg-rose-50 text-rose-800 border-rose-300'); ?>">
                                            <option value="LULUS" <?php echo e($row->status === 'LULUS' ? 'selected' : ''); ?>>LULUS</option>
                                            <option value="TIDAK LULUS" <?php echo e($row->status === 'TIDAK LULUS' ? 'selected' : ''); ?>>TIDAK LULUS</option>
                                        </select>
                                    </td>
                                    <td class="py-2 px-3 text-center">
                                        <input type="number"
                                            name="skl[<?php echo e($row->student->id); ?>][average_score]"
                                            step="0.01" min="0" max="100"
                                            value="<?php echo e($row->averageScore); ?>"
                                            class="w-20 px-2 py-1.5 border border-gray-300 rounded-lg text-xs font-bold text-center outline-none focus:ring-1 focus:ring-primary bg-gray-50">
                                    </td>
                                    <td class="py-2 px-3 text-center">
                                        <input type="number"
                                            name="skl[<?php echo e($row->student->id); ?>][exam_score]"
                                            step="0.01" min="0" max="100"
                                            value="<?php echo e($row->examScore); ?>"
                                            placeholder="-"
                                            class="w-20 px-2 py-1.5 border border-gray-300 rounded-lg text-xs text-center outline-none focus:ring-1 focus:ring-primary">
                                    </td>
                                    <td class="py-2 px-3 text-center">
                                        <?php if($row->skl): ?>
                                            <a href="<?php echo e(route('graduation.pdf', $row->skl->id)); ?>"
                                                class="inline-flex items-center justify-center p-2 text-primary hover:text-white hover:bg-primary rounded-lg transition border border-blue-200"
                                                title="Cetak Dokumen SKL Resmi">
                                                <i class="fa-solid fa-file-pdf text-sm"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-[10px] text-gray-400 italic">Belum ada SKL</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-xs text-gray-500">Pastikan nomor surat dan status kelulusan telah diverifikasi oleh pimpinan sekolah.</span>
                    <button type="submit"
                        class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md hover:shadow-lg transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk text-sm"></i>
                        <span>Simpan Seluruh Data SKL</span>
                    </button>
                </div>
            </div>
        </form>
    <?php endif; ?>

    
    <?php if($selectedClass): ?>
    <div id="importModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-file-csv"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-base">Impor Nilai SKL Massal</h3>
                        <p class="text-xs text-gray-400">Kelas <?php echo e($selectedClass->name); ?></p>
                    </div>
                </div>
                <button onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form method="POST" action="<?php echo e(route('graduation.import', $selectedClass->id)); ?>" enctype="multipart/form-data" class="space-y-4 mt-4">
                <?php echo csrf_field(); ?>
                <div class="p-4 bg-blue-50/70 border border-blue-200 rounded-xl text-xs text-blue-900 space-y-1">
                    <p class="font-bold"><i class="fa-solid fa-circle-info mr-1"></i> Format Berkas CSV:</p>
                    <p class="text-blue-800">
                        Unduh berkas template terlebih dahulu. Kolom NIS, Nilai Rata-rata, Nilai Ujian, dan Status (LULUS/TIDAK LULUS) akan otomatis diperbarui ke database.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Pilih Berkas CSV / Excel *</label>
                    <input type="file" name="csv_file" accept=".csv,.txt" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-blue-800">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                    <button type="button" onclick="closeImportModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                        Unggah & Impor
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function openImportModal() {
        const modal = document.getElementById('importModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeImportModal() {
        const modal = document.getElementById('importModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/graduation/index.blade.php ENDPATH**/ ?>