<?php $__env->startSection('header-title', 'Backup & Cadangan Basis Data'); ?>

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

    
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-blue-950 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-56 h-56 bg-primary/20 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-amber-400/20 text-amber-300 rounded-full text-xs font-bold uppercase tracking-wider mb-2 border border-amber-400/30">
                    <i class="fa-solid fa-database text-amber-400"></i> Super Admin Enterprise Tool
                </div>
                <h1 class="text-2xl font-black tracking-tight">Pencadangan Database 1-Click</h1>
                <p class="text-sm text-blue-200 mt-1 max-w-2xl">
                    Ekspor seluruh struktur tabel dan data sekolah ke dalam file SQL mandiri. Gunakan untuk backup berkala sebelum periode cetak rapor massal.
                </p>
            </div>
            <form method="POST" action="<?php echo e(route('backups.create')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-slate-950 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition">
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                    <span>Buat Backup Database Sekarang</span>
                </button>
            </form>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-hard-drive text-primary"></i> Daftar Berkas Cadangan (.SQL)
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Tersimpan secara aman di direktori server <code>storage/app/backups</code></p>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 bg-blue-50 text-blue-700 rounded-lg border border-blue-100">
                <?php echo e(count($backups)); ?> Berkas Tersedia
            </span>
        </div>

        <?php if(empty($backups)): ?>
            <div class="p-12 text-center text-gray-400">
                <i class="fa-solid fa-database text-4xl mb-3 text-gray-300 block"></i>
                <p class="text-sm font-semibold text-gray-600">Belum Ada Berkas Backup</p>
                <p class="text-xs text-gray-400 mt-1">Klik tombol di atas untuk membuat cadangan database pertama Anda.</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-gray-100/80 text-gray-700 text-[11px] font-bold uppercase border-b border-gray-200">
                        <tr>
                            <th class="py-3 px-4 w-12 text-center">No</th>
                            <th class="py-3 px-4">Nama Berkas</th>
                            <th class="py-3 px-4 w-32">Ukuran</th>
                            <th class="py-3 px-4 w-44">Waktu Pembuatan</th>
                            <th class="py-3 px-4 w-36 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        <?php $__currentLoopData = $backups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-blue-50/30 transition">
                                <td class="py-3 px-4 text-center font-bold text-gray-400"><?php echo e($index + 1); ?></td>
                                <td class="py-3 px-4">
                                    <div class="font-mono font-bold text-gray-900 flex items-center gap-2">
                                        <i class="fa-solid fa-file-code text-primary"></i>
                                        <span><?php echo e($b->filename); ?></span>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded bg-gray-100 font-bold font-mono text-[11px] text-gray-700">
                                        <?php echo e($b->size); ?>

                                    </span>
                                </td>
                                <td class="py-3 px-4 text-gray-500">
                                    <?php echo e($b->created_at->translatedFormat('d F Y H:i')); ?>

                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="<?php echo e(route('backups.download', $b->filename)); ?>"
                                            class="px-2.5 py-1 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-xs transition flex items-center gap-1">
                                            <i class="fa-solid fa-download text-[10px]"></i>
                                            <span>Unduh</span>
                                        </a>

                                        <form method="POST" action="<?php echo e(route('backups.destroy', $b->filename)); ?>"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus berkas backup \'<?php echo e($b->filename); ?>\'?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="p-1.5 text-gray-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Hapus Berkas">
                                                <i class="fa-solid fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="bg-blue-50/70 border border-blue-200 rounded-2xl p-5 text-blue-900 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-lg shrink-0">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div class="text-xs space-y-1">
            <h4 class="font-bold text-sm text-blue-950">Disaster Recovery & Keamanan Data (Best Practice)</h4>
            <p class="text-blue-800 leading-relaxed">
                Simpan salinan berkas cadangan di media penyimpanan eksternal (cloud drive atau server sekunder). 
                Berkas cadangan SQL ini bersifat portabel dan dapat dipulihkan secara instan melalui phpMyAdmin, MySQL CLI (`mysql -u user -p db < backup.sql`), atau modul importer sistem.
            </p>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\vraport\resources\views/dashboard/backups/index.blade.php ENDPATH**/ ?>