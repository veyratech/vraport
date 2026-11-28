<?php $__env->startSection('title', 'Rapor Projek P5 - ' . ($student->user->name ?? 'Siswa')); ?>
<?php $__env->startSection('header-title', 'Rapor Projek Penguatan Profil Pelajar Pancasila'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-amber-500/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-2xl sm:text-3xl font-black text-amber-300 shadow-inner">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-400/20 text-amber-300 border border-amber-400/30">
                            <i class="fa-solid fa-certificate mr-1"></i> Rapor Kokurikuler P5
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-white/10 text-blue-100">
                            Kelas <?php echo e($student->class->name ?? '-'); ?>

                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight"><?php echo e($student->user->name); ?></h1>
                    <p class="text-xs sm:text-sm text-blue-200 mt-1">
                        <?php echo e($student->school->name ?? 'Lembaga Pendidikan'); ?> &bull; NISN: <?php echo e($student->nisn ?? '-'); ?>

                    </p>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 text-center min-w-[170px]">
                <p class="text-[11px] text-blue-200 uppercase font-semibold tracking-wider">Total Projek</p>
                <p class="text-2xl font-black text-amber-300 mt-0.5"><?php echo e($projects->count()); ?></p>
                <span class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-semibold bg-blue-500/30 text-blue-100 mt-1">
                    Kurikulum Merdeka
                </span>
            </div>
        </div>
    </div>

    
    <?php if($projects->isEmpty()): ?>
        <div class="bg-white rounded-2xl p-12 text-center border border-gray-100 shadow-sm">
            <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-2xl mx-auto flex items-center justify-center text-3xl mb-4">
                <i class="fa-solid fa-seedling"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800">Belum Ada Projek P5 yang Terdaftar</h3>
            <p class="text-xs text-gray-500 max-w-md mx-auto mt-1">
                Fasilitator atau koordinator projek belum menerbitkan projek profil pelajar Pancasila untuk kelas Anda pada periode ini.
            </p>
        </div>
    <?php else: ?>
        <div class="space-y-6">
            <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $studentNote = $project->notes->first();
                ?>
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="px-2.5 py-0.5 bg-amber-100 text-amber-800 rounded-md text-[10px] font-bold uppercase tracking-wider">
                                    Tema: <?php echo e($project->theme); ?>

                                </span>
                                <span class="text-xs text-gray-400">&bull;</span>
                                <span class="text-xs text-gray-500 font-medium">
                                    Fasilitator: <strong><?php echo e($project->facilitator->name ?? 'Wali Kelas'); ?></strong>
                                </span>
                            </div>
                            <h2 class="text-lg font-bold text-gray-900"><?php echo e($project->title); ?></h2>
                            <?php if($project->description): ?>
                                <p class="text-xs text-gray-500 mt-1 leading-relaxed max-w-3xl"><?php echo e($project->description); ?></p>
                            <?php endif; ?>
                        </div>

                        <a href="<?php echo e(route('student.p5.pdf', $project->id)); ?>"
                            class="px-4 py-2.5 bg-primary hover:bg-blue-800 text-white rounded-xl text-xs font-bold shadow-sm transition inline-flex items-center gap-2 shrink-0">
                            <i class="fa-solid fa-file-pdf"></i>
                            <span>Unduh Rapor P5 (.pdf)</span>
                        </a>
                    </div>

                    
                    <div class="p-6 space-y-4">
                        <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fa-solid fa-bullseye text-primary"></i> Capaian Dimensi Profil Pelajar Pancasila
                        </h4>

                        <?php if($project->targets->isEmpty()): ?>
                            <p class="text-xs text-gray-400 italic">Target dimensi belum ditentukan oleh fasilitator.</p>
                        <?php else: ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <?php $__currentLoopData = $project->targets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $target): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $score = $target->scores->first()?->predicate;
                                        $badgeStyles = [
                                            'MB'  => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'label' => 'Mulai Berkembang'],
                                            'SB'  => ['bg' => 'bg-amber-50', 'text' => 'text-amber-800', 'border' => 'border-amber-200', 'label' => 'Sedang Berkembang'],
                                            'BSH' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200', 'label' => 'Berkembang Sesuai Harapan'],
                                            'SAB' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'label' => 'Sangat Berkembang'],
                                        ];
                                        $bStyle = $badgeStyles[$score] ?? ['bg' => 'bg-gray-50', 'text' => 'text-gray-500', 'border' => 'border-gray-200', 'label' => 'Belum Dinilai'];
                                    ?>
                                    <div class="p-4 rounded-xl border <?php echo e($bStyle['border']); ?> <?php echo e($bStyle['bg']); ?> flex flex-col justify-between gap-2">
                                        <div>
                                            <div class="flex items-center justify-between gap-2 mb-1">
                                                <span class="text-xs font-bold text-gray-900"><?php echo e($target->dimension); ?></span>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold <?php echo e($bStyle['bg']); ?> <?php echo e($bStyle['text']); ?> border <?php echo e($bStyle['border']); ?>">
                                                    <?php echo e($score ?? '-'); ?> &bull; <?php echo e($bStyle['label']); ?>

                                                </span>
                                            </div>
                                            <?php if($target->element): ?>
                                                <div class="text-[10px] text-gray-500 font-semibold mb-1"><?php echo e($target->element); ?></div>
                                            <?php endif; ?>
                                            <p class="text-xs text-gray-700 leading-relaxed font-medium">
                                                <?php echo e($target->sub_element); ?>

                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>

                        
                        <div class="pt-3 border-t border-gray-100">
                            <span class="text-xs font-bold text-gray-700 block mb-1">
                                <i class="fa-solid fa-comment-dots text-emerald-600 mr-1"></i> Catatan Proses Fasilitator:
                            </span>
                            <div class="p-3 bg-gray-50 rounded-xl border border-gray-200/80 text-xs text-gray-700 italic leading-relaxed">
                                "<?php echo e($studentNote->process_notes ?? 'Peserta didik aktif berpartisipasi dalam setiap tahapan projek dengan baik.'); ?>"
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/student/p5-index.blade.php ENDPATH**/ ?>