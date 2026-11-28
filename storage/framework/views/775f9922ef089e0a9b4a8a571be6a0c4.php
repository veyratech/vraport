<?php $__env->startSection('header-title', 'Projek Penguatan Profil Pelajar Pancasila (P5)'); ?>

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

    
    <div class="bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-56 h-56 bg-amber-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-amber-400/20 text-amber-300 rounded-full text-xs font-bold uppercase tracking-wider mb-2 border border-amber-400/30">
                    <i class="fa-solid fa-certificate text-amber-400"></i> Kurikulum Merdeka Kemendikbudristek
                </div>
                <h1 class="text-2xl font-black tracking-tight">Rapor Projek Penguatan Profil Pelajar Pancasila</h1>
                <p class="text-sm text-blue-200 mt-1 max-w-2xl">
                    Kelola tema projek, target dimensi profil pelajar Pancasila, penilaian capaian fase (MB, SB, BSH, SAB), dan cetak lembar Rapor P5 resmi.
                </p>
            </div>
            <div class="flex items-center gap-2.5">
                <button type="button" onclick="openCreateProjectModal()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-950 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Buat Projek P5 Baru</span>
                </button>
            </div>
        </div>
    </div>

    
    <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="<?php echo e(route('p5.index')); ?>" class="flex items-center gap-3 w-full sm:w-auto">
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
                <?php echo e($projects->count()); ?> Projek Terdaftar
            </span>
        </div>
    </div>

    
    <?php if($projects->isEmpty()): ?>
        <div class="bg-white rounded-2xl p-12 text-center border border-gray-100 shadow-sm">
            <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-2xl mx-auto flex items-center justify-center text-3xl mb-4">
                <i class="fa-solid fa-seedling"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800">Belum Ada Projek P5 di Kelas Ini</h3>
            <p class="text-xs text-gray-500 max-w-md mx-auto mt-1 mb-5">
                Kurikulum Merdeka mewajibkan 2 hingga 3 projek profil per tahun ajaran. Silakan buat projek P5 pertama untuk kelas <?php echo e($selectedClass->name ?? ''); ?>.
            </p>
            <button type="button" onclick="openCreateProjectModal()"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-blue-800 text-white rounded-xl text-xs font-bold shadow transition">
                <i class="fa-solid fa-plus"></i>
                <span>Buat Projek Sekarang</span>
            </button>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $themeColors = [
                        'Gaya Hidup Berkelanjutan' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'badge' => 'bg-emerald-600'],
                        'Kearifan Lokal'            => ['bg' => 'bg-amber-50', 'text' => 'text-amber-800', 'border' => 'border-amber-200', 'badge' => 'bg-amber-600'],
                        'Bhinneka Tunggal Ika'      => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'badge' => 'bg-rose-600'],
                        'Bangunlah Jiwa dan Raganya' => ['bg' => 'bg-teal-50', 'text' => 'text-teal-700', 'border' => 'border-teal-200', 'badge' => 'bg-teal-600'],
                        'Suara Demokrasi'           => ['bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'border' => 'border-purple-200', 'badge' => 'bg-purple-600'],
                        'Rekayasa dan Teknologi'    => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'border' => 'border-indigo-200', 'badge' => 'bg-indigo-600'],
                        'Kewirausahaan'             => ['bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'border' => 'border-orange-200', 'badge' => 'bg-orange-600'],
                        'Kebekerjaan'               => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200', 'badge' => 'bg-blue-600'],
                    ];
                    $tStyle = $themeColors[$project->theme] ?? ['bg' => 'bg-slate-50', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'badge' => 'bg-slate-600'];
                ?>
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between overflow-hidden">
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-block px-2.5 py-1 <?php echo e($tStyle['bg']); ?> <?php echo e($tStyle['text']); ?> border <?php echo e($tStyle['border']); ?> rounded-lg text-[10px] font-bold uppercase tracking-wider">
                                <i class="fa-solid fa-shapes mr-1"></i> <?php echo e($project->theme); ?>

                            </span>
                            <div class="relative inline-block text-left" x-data="{ open: false }">
                                <form method="POST" action="<?php echo e(route('p5.destroy', $project->id)); ?>"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus projek \'<?php echo e($project->title); ?>\' beserta seluruh target dan penilaiannya?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Hapus Projek">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <h3 class="text-base font-bold text-gray-900 line-clamp-2" title="<?php echo e($project->title); ?>">
                            <?php echo e($project->title); ?>

                        </h3>

                        <p class="text-xs text-gray-500 mt-2 line-clamp-3 leading-relaxed">
                            <?php echo e($project->description ?: 'Belum ada uraian deskripsi rincian projek.'); ?>

                        </p>

                        <div class="mt-4 pt-3 border-t border-gray-100 space-y-1.5 text-xs text-gray-600">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400">Fasilitator / Koordinator:</span>
                                <span class="font-semibold text-gray-800 truncate max-w-[170px]" title="<?php echo e($project->facilitator->name ?? '-'); ?>">
                                    <?php echo e($project->facilitator->name ?? 'Wali Kelas'); ?>

                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400">Target Sub-Elemen:</span>
                                <span class="font-bold <?php echo e($project->targets->count() > 0 ? 'text-primary' : 'text-amber-600'); ?>">
                                    <?php echo e($project->targets->count()); ?> Dimensi
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-gray-50/70 border-t border-gray-100 flex items-center gap-2">
                        <a href="<?php echo e(route('p5.show', $project->id)); ?>"
                            class="flex-1 text-center px-3.5 py-2 bg-primary hover:bg-blue-800 text-white rounded-xl text-xs font-bold shadow-sm transition inline-flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-list-check"></i>
                            <span>Kelola Target & Nilai</span>
                        </a>

                        <a href="<?php echo e(route('p5.download-zip', $project->id)); ?>"
                            class="px-3 py-2 bg-white hover:bg-gray-100 text-gray-700 border border-gray-200 rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center gap-1.5"
                            title="Unduh seluruh buku rapor P5 kelas ini dalam format ZIP">
                            <i class="fa-solid fa-file-zipper text-amber-600"></i>
                            <span>ZIP</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    
    <div class="bg-indigo-50/70 border border-indigo-200 rounded-2xl p-5 text-indigo-900 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-lg shrink-0">
            <i class="fa-solid fa-lightbulb"></i>
        </div>
        <div class="text-xs space-y-1">
            <h4 class="font-bold text-sm text-indigo-950">Pedoman Asesmen Projek Profil Pelajar Pancasila (Kemendikbudristek)</h4>
            <p class="text-indigo-800 leading-relaxed">
                Asesmen P5 dinilai secara kualitatif berbasis fase menggunakan 4 predikat baku: 
                <b>MB (Mulai Berkembang)</b>, <b>SB (Sedang Berkembang)</b>, <b>BSH (Berkembang Sesuai Harapan)</b>, dan <b>SAB (Sangat Berkembang)</b>. 
                Rapor P5 diterbitkan di akhir semester/tahun bersamaan dengan catatan proses perkembangan peserta didik.
            </p>
        </div>
    </div>

</div>


<div id="createProjectModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Buat Projek P5 Baru</h3>
                <p class="text-xs text-gray-400 mt-0.5">Daftarkan projek profil penguatan pelajar Pancasila untuk kelas ini</p>
            </div>
            <button type="button" onclick="closeCreateProjectModal()" class="text-gray-400 hover:text-gray-600 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('p5.store')); ?>" class="space-y-4 mt-4">
            <?php echo csrf_field(); ?>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Rombel / Kelas Sasaran *</label>
                <select name="class_id" required class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-primary focus:bg-white">
                    <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php echo e($selectedClass && $selectedClass->id == $c->id ? 'selected' : ''); ?>>
                            Kelas <?php echo e($c->name); ?> (Tingkat <?php echo e($c->grade_level); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tema Resmi Kemendikbudristek *</label>
                <select name="theme" required class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-primary focus:bg-white">
                    <option value="Gaya Hidup Berkelanjutan">Gaya Hidup Berkelanjutan</option>
                    <option value="Kearifan Lokal">Kearifan Lokal</option>
                    <option value="Bhinneka Tunggal Ika">Bhinneka Tunggal Ika</option>
                    <option value="Bangunlah Jiwa dan Raganya">Bangunlah Jiwa dan Raganya</option>
                    <option value="Suara Demokrasi">Suara Demokrasi</option>
                    <option value="Rekayasa dan Teknologi">Rekayasa dan Teknologi</option>
                    <option value="Kewirausahaan">Kewirausahaan</option>
                    <option value="Kebekerjaan">Kebekerjaan (Khusus SMK)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Judul / Nama Projek P5 *</label>
                <input type="text" name="title" required placeholder="Contoh: Pengolahan Sampah Plastik Menjadi Ecobrick"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi Singkat / Gambaran Projek</label>
                <textarea name="description" rows="3" placeholder="Jelaskan tujuan, ruang lingkup aktivitas dan hasil karya yang diharapkan..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Fasilitator / Koordinator Projek</label>
                <select name="facilitator_id" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                    <option value="">-- Gunakan Wali Kelas --</option>
                    <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($teacher->id); ?>"><?php echo e($teacher->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeCreateProjectModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-medium hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Simpan Projek
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function openCreateProjectModal() {
        const modal = document.getElementById('createProjectModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeCreateProjectModal() {
        const modal = document.getElementById('createProjectModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/p5/index.blade.php ENDPATH**/ ?>