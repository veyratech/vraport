<?php $__env->startSection('title', 'Buku Leger Nilai - ' . ($class->name ?? 'Kelas')); ?>
<?php $__env->startSection('header-title', 'Buku Leger Nilai Peserta Didik'); ?>

<?php $__env->startPush('styles'); ?>
<style>
@media print {
    @page {
        size: landscape;
        margin: 8mm 10mm;
    }
    html, body {
        background: #ffffff !important;
        color: #000000 !important;
        font-family: 'Times New Roman', Times, serif !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .no-print, nav, aside, header, footer, .sidebar, #sidebar {
        display: none !important;
    }
    .main-content {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }
    .print-container {
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
    }
    .table-leger {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 7.5pt !important;
    }
    .table-leger th, .table-leger td {
        border: 1px solid #000 !important;
        padding: 2px 3px !important;
        color: #000 !important;
    }
    .table-leger thead th {
        background-color: #f0f0f0 !important;
        font-weight: bold !important;
    }
    .badge-rank {
        border: none !important;
        background: transparent !important;
        color: #000 !important;
        font-weight: bold !important;
    }
    .avoid-break {
        page-break-inside: avoid !important;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="no-print bg-white rounded-2xl p-4 sm:p-5 border border-gray-100 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <a href="<?php echo e(route('reports.index', ['class_id' => $class->id])); ?>" 
                class="inline-flex items-center gap-2 px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-semibold transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Rekap Rapor</span>
            </a>
            <div>
                <h2 class="text-base font-bold text-gray-800">Buku Leger: Kelas <?php echo e($class->name); ?></h2>
                <p class="text-xs text-gray-500"><?php echo e($class->school->name ?? 'Sekolah'); ?> &bull; TP <?php echo e($activeAcademicYear->name ?? '-'); ?> (Sem. <?php echo e($activeAcademicYear->semester ?? '-'); ?>)</p>
            </div>
        </div>

        <div class="flex items-center gap-2.5 w-full sm:w-auto justify-end">
            <button onclick="window.print()" 
                class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-print"></i>
                <span>Cetak / Cetak PDF (Landscape)</span>
            </button>
            <a href="<?php echo e(route('reports.leger', $class->id)); ?>" 
                class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-file-excel"></i>
                <span>Unduh File CSV / Excel</span>
            </a>
        </div>
    </div>

    
    <div class="no-print grid grid-cols-2 md:grid-cols-5 gap-3.5">
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider">Total Siswa</p>
            <p class="text-xl font-bold text-gray-800 mt-1"><?php echo e($overallStats['total_students']); ?> <span class="text-xs font-normal text-gray-400">anak</span></p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider">Rata-Rata Kelas</p>
            <p class="text-xl font-bold text-indigo-600 mt-1"><?php echo e($overallStats['class_average']); ?></p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider">Rata-Rata Tertinggi</p>
            <p class="text-xl font-bold text-emerald-600 mt-1"><?php echo e($overallStats['highest_average']); ?></p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider">Rata-Rata Terendah</p>
            <p class="text-xl font-bold text-amber-600 mt-1"><?php echo e($overallStats['lowest_average']); ?></p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm col-span-2 md:col-span-1">
            <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider">Total Absensi (S/I/A)</p>
            <p class="text-base font-bold text-gray-700 mt-1.5 font-mono">
                <span class="text-blue-600" title="Sakit">S:<?php echo e($overallStats['total_sick']); ?></span> &bull; 
                <span class="text-amber-600" title="Izin">I:<?php echo e($overallStats['total_permission']); ?></span> &bull; 
                <span class="text-rose-600" title="Alpa">A:<?php echo e($overallStats['total_alpha']); ?></span>
            </p>
        </div>
    </div>

    
    <div class="print-container bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 overflow-hidden">
        
        
        <div class="border-b-2 border-gray-800 pb-3 mb-4 text-center">
            <h1 class="text-base sm:text-lg font-bold text-gray-900 uppercase tracking-wide">
                BUKU LEGER HASIL BELAJAR PESERTA DIDIK
            </h1>
            <p class="text-xs text-gray-700 mt-0.5 font-medium">
                <?php echo e($class->school->name ?? 'NAMA SEKOLAH'); ?> 
                <?php if(!empty($class->school->npsn)): ?> &bull; NPSN: <?php echo e($class->school->npsn); ?> <?php endif; ?>
            </p>
            <div class="flex flex-wrap items-center justify-between text-[11px] text-gray-600 mt-2 px-1">
                <div><strong>Kelas:</strong> <?php echo e($class->name); ?> &nbsp;|&nbsp; <strong>Fase/Tingkat:</strong> <?php echo e($class->grade_level); ?></div>
                <div><strong>Tahun Pelajaran:</strong> <?php echo e($activeAcademicYear->name ?? '-'); ?> (Semester <?php echo e($activeAcademicYear->semester ?? '-'); ?>)</div>
                <div><strong>Wali Kelas:</strong> <?php echo e($class->homeroomTeacher->name ?? '-'); ?></div>
            </div>
        </div>

        
        <div class="overflow-x-auto">
            <table class="table-leger w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-800 uppercase text-[10px] font-bold border-y border-gray-300">
                        <th class="py-2.5 px-2 text-center border border-gray-200 w-10">Rank</th>
                        <th class="py-2.5 px-2 text-center border border-gray-200 w-16">NIS</th>
                        <th class="py-2.5 px-2 text-center border border-gray-200 w-20">NISN</th>
                        <th class="py-2.5 px-3 border border-gray-200 min-w-[160px]">Nama Peserta Didik</th>
                        <th class="py-2.5 px-1.5 text-center border border-gray-200 w-8">L/P</th>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="py-2.5 px-2 text-center border border-gray-200 min-w-[70px]" title="<?php echo e($sub->name); ?>">
                            <div class="truncate"><?php echo e($sub->code ?: Str::limit($sub->name, 8)); ?></div>
                        </th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <th class="py-2.5 px-2 text-center border border-gray-200 bg-indigo-50/70 text-indigo-900 w-16">Total</th>
                        <th class="py-2.5 px-2 text-center border border-gray-200 bg-indigo-100/70 text-indigo-950 w-16">Rata2</th>
                        <th class="py-2.5 px-1.5 text-center border border-gray-200 w-8" title="Sakit">S</th>
                        <th class="py-2.5 px-1.5 text-center border border-gray-200 w-8" title="Izin">I</th>
                        <th class="py-2.5 px-1.5 text-center border border-gray-200 w-8" title="Alpa">A</th>
                        <th class="py-2.5 px-2 text-center border border-gray-200 w-16">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-gray-700">
                    <?php $__empty_1 = true; $__currentLoopData = $studentRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="py-2 px-2 text-center font-bold font-mono border border-gray-200">
                            <?php if($row['rank'] == 1): ?>
                                <span class="badge-rank inline-flex items-center justify-center w-5 h-5 rounded-full bg-amber-100 text-amber-800 text-[10px]">🥇1</span>
                            <?php elseif($row['rank'] == 2): ?>
                                <span class="badge-rank inline-flex items-center justify-center w-5 h-5 rounded-full bg-slate-200 text-slate-800 text-[10px]">🥈2</span>
                            <?php elseif($row['rank'] == 3): ?>
                                <span class="badge-rank inline-flex items-center justify-center w-5 h-5 rounded-full bg-amber-200/60 text-amber-900 text-[10px]">🥉3</span>
                            <?php else: ?>
                                <span class="text-gray-500"><?php echo e($row['rank']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="py-2 px-2 text-center font-mono border border-gray-200"><?php echo e($row['student']->nis ?? '-'); ?></td>
                        <td class="py-2 px-2 text-center font-mono border border-gray-200"><?php echo e($row['student']->nisn ?? '-'); ?></td>
                        <td class="py-2 px-3 font-semibold text-gray-800 border border-gray-200 truncate max-w-[200px]">
                            <?php echo e($row['student']->user->name ?? '-'); ?>

                        </td>
                        <td class="py-2 px-1.5 text-center uppercase font-mono border border-gray-200">
                            <?php echo e(substr($row['student']->gender ?? '-', 0, 1)); ?>

                        </td>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="py-2 px-2 text-center font-mono border border-gray-200">
                            <?php $sc = $row['scores'][$sub->id] ?? null; ?>
                            <?php if($sc !== null): ?>
                                <span class="<?php echo e($sc < 75 ? 'text-rose-600 font-semibold' : 'text-gray-800'); ?>"><?php echo e($sc); ?></span>
                            <?php else: ?>
                                <span class="text-gray-300">-</span>
                            <?php endif; ?>
                        </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <td class="py-2 px-2 text-center font-bold font-mono border border-gray-200 bg-indigo-50/40 text-indigo-900">
                            <?php echo e($row['total_score']); ?>

                        </td>
                        <td class="py-2 px-2 text-center font-bold font-mono border border-gray-200 bg-indigo-100/40 text-indigo-950">
                            <?php echo e($row['average_score']); ?>

                        </td>
                        <td class="py-2 px-1.5 text-center font-mono border border-gray-200 text-blue-700"><?php echo e($row['sick']); ?></td>
                        <td class="py-2 px-1.5 text-center font-mono border border-gray-200 text-amber-700"><?php echo e($row['permission']); ?></td>
                        <td class="py-2 px-1.5 text-center font-mono border border-gray-200 text-rose-700"><?php echo e($row['alpha']); ?></td>
                        <td class="py-2 px-2 text-center border border-gray-200">
                            <?php if($row['status'] === 'Disahkan'): ?>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800">Sah</span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-600">Draf</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="<?php echo e(10 + count($subjects)); ?>" class="py-8 text-center text-gray-400 italic">
                            Belum ada data siswa dalam kelas ini.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                
                <tfoot class="border-t-2 border-gray-300 font-bold text-[10.5px]">
                    <tr class="bg-emerald-50 text-emerald-950">
                        <td colspan="5" class="py-2 px-3 text-right uppercase border border-gray-300">Rata-Rata Kelas</td>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="py-2 px-2 text-center font-mono border border-gray-300"><?php echo e($subjectStats[$sub->id]['average']); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <td class="py-2 px-2 text-center font-mono border border-gray-300">-</td>
                        <td class="py-2 px-2 text-center font-mono border border-gray-300 bg-emerald-100 text-emerald-900"><?php echo e($overallStats['class_average']); ?></td>
                        <td class="py-2 px-1.5 text-center font-mono border border-gray-300 text-blue-800"><?php echo e($overallStats['total_sick']); ?></td>
                        <td class="py-2 px-1.5 text-center font-mono border border-gray-300 text-amber-800"><?php echo e($overallStats['total_permission']); ?></td>
                        <td class="py-2 px-1.5 text-center font-mono border border-gray-300 text-rose-800"><?php echo e($overallStats['total_alpha']); ?></td>
                        <td class="py-2 px-2 text-center border border-gray-300">-</td>
                    </tr>
                    <tr class="bg-blue-50 text-blue-950">
                        <td colspan="5" class="py-2 px-3 text-right uppercase border border-gray-300">Nilai Tertinggi</td>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="py-2 px-2 text-center font-mono border border-gray-300"><?php echo e($subjectStats[$sub->id]['highest']); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <td class="py-2 px-2 text-center font-mono border border-gray-300">-</td>
                        <td class="py-2 px-2 text-center font-mono border border-gray-300 bg-blue-100 text-blue-900"><?php echo e($overallStats['highest_average']); ?></td>
                        <td colspan="4" class="border border-gray-300 bg-blue-50/50"></td>
                    </tr>
                    <tr class="bg-amber-50 text-amber-950">
                        <td colspan="5" class="py-2 px-3 text-right uppercase border border-gray-300">Nilai Terendah</td>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="py-2 px-2 text-center font-mono border border-gray-300"><?php echo e($subjectStats[$sub->id]['lowest']); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <td class="py-2 px-2 text-center font-mono border border-gray-300">-</td>
                        <td class="py-2 px-2 text-center font-mono border border-gray-300 bg-amber-100 text-amber-900"><?php echo e($overallStats['lowest_average']); ?></td>
                        <td colspan="4" class="border border-gray-300 bg-amber-50/50"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        
        <div class="avoid-break mt-8 pt-4 border-t border-gray-200">
            <div class="flex items-start justify-between text-xs text-gray-800 px-6 sm:px-12">
                
                <div class="text-center w-64">
                    <p class="text-gray-500">Mengetahui,</p>
                    <p class="font-bold text-gray-900 mt-0.5">Kepala Sekolah</p>
                    <div class="h-20 flex items-center justify-center">
                        
                        <span class="text-[10px] text-gray-300 italic">( Tanda Tangan / Cap )</span>
                    </div>
                    <p class="font-bold text-gray-900 underline"><?php echo e($class->school->principal_name ?? '( .............................................. )'); ?></p>
                    <p class="text-[11px] text-gray-600 mt-0.5 font-mono">NIP. <?php echo e($class->school->principal_nip ?? '-'); ?></p>
                </div>

                
                <div class="text-center w-64">
                    <p class="text-gray-500"><?php echo e($class->school->city ?? 'Tempat'); ?>, <?php echo e(now()->translatedFormat('d F Y')); ?></p>
                    <p class="font-bold text-gray-900 mt-0.5">Wali Kelas</p>
                    <div class="h-20 flex items-center justify-center">
                        
                        <span class="text-[10px] text-gray-300 italic">( Tanda Tangan )</span>
                    </div>
                    <p class="font-bold text-gray-900 underline"><?php echo e($class->homeroomTeacher->name ?? '( .............................................. )'); ?></p>
                    <p class="text-[11px] text-gray-600 mt-0.5 font-mono">NIP. <?php echo e($class->homeroomTeacher->nip ?? '-'); ?></p>
                </div>
            </div>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/reports/leger.blade.php ENDPATH**/ ?>