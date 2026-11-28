<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Rapor - E-Rapor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#3b82f6',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-lg">

        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary text-white text-2xl font-bold mb-4 shadow-lg">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">E-RAPOR</h1>
            <p class="text-gray-500 text-sm mt-1">Sistem Verifikasi Rapor Digital</p>
        </div>

        
        <?php if($isPrompt ?? false): ?>
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-primary px-6 py-6 text-center text-white">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-white/20 mb-3 shadow-inner">
                        <i class="fa-solid fa-qrcode text-white text-2xl"></i>
                    </div>
                    <span class="inline-block bg-white/20 backdrop-blur-sm text-blue-100 text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
                        Portal Validasi Resmi
                    </span>
                    <h2 class="text-white text-xl font-bold">Verifikasi Dokumen Rapor & SKL</h2>
                    <p class="text-blue-100 text-xs mt-1 max-w-sm mx-auto">
                        Periksa keaslian dokumen rapor digital dan surat kelulusan yang diterbitkan secara resmi melalui sistem Veyra Educate.
                    </p>
                </div>

                <div class="p-6">
                    <form method="GET" action="<?php echo e(route('report-cards.verify.index')); ?>" class="space-y-4">
                        <div>
                            <label for="tokenInput" class="block text-xs font-bold text-gray-700 mb-1.5 uppercase tracking-wider">
                                Kode / Token Verifikasi Dokumen
                            </label>
                            <div class="relative">
                                <i class="fa-solid fa-key absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="text" name="token" id="tokenInput" required autofocus
                                    placeholder="Tempel / ketik token QR-Code disini..."
                                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 hover:bg-white focus:bg-white border border-gray-200 rounded-xl text-sm font-mono text-gray-800 placeholder-gray-400 outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">
                            </div>
                            <span class="text-[11px] text-gray-400 mt-1 block">
                                * Kode token dapat ditemukan di bawah QR-Code pada lembar rapor cetak atau SKL.
                            </span>
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 px-4 bg-primary hover:bg-blue-800 text-white font-bold rounded-xl text-sm shadow-md transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                            <span>Periksa Keabsahan Dokumen</span>
                        </button>
                    </form>

                    <div class="mt-5 pt-5 border-t border-gray-100 flex items-center justify-between text-xs">
                        <span class="text-gray-500">Pendidik atau Siswa?</span>
                        <a href="<?php echo e(route('login')); ?>" class="font-semibold text-primary hover:underline">
                            Masuk ke Akun Portal &rarr;
                        </a>
                    </div>
                </div>
            </div>
        <?php elseif($valid ?? false): ?>
            <div class="bg-white rounded-2xl shadow-xl border border-green-100 overflow-hidden">

                
                <div class="bg-gradient-to-r from-emerald-600 to-teal-700 px-6 py-5 text-center">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-white/20 mb-3">
                        <i class="fa-solid fa-circle-check text-white text-2xl"></i>
                    </div>
                    <div>
                        <span class="inline-block bg-white text-emerald-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-xs">
                            Terverifikasi Resmi
                        </span>
                    </div>
                    <h2 class="text-white text-lg font-bold mt-2">DOKUMEN VALID & SAH</h2>
                    <p class="text-emerald-100 text-xs mt-1 font-medium"><?php echo e($data['jenis_dokumen'] ?? 'Buku Rapor Hasil Belajar Siswa'); ?></p>
                </div>

                
                <div class="px-6 py-6 space-y-3.5 divide-y divide-gray-100 text-xs sm:text-sm">
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-gray-500">Nama Sekolah</span>
                        <span class="font-bold text-gray-900 text-right"><?php echo e($data['nama_sekolah'] ?? '-'); ?></span>
                    </div>
                    <div class="flex justify-between items-center pt-3">
                        <span class="text-gray-500">Nama Siswa</span>
                        <span class="font-bold text-primary text-right"><?php echo e($data['nama_siswa'] ?? '-'); ?></span>
                    </div>
                    <div class="flex justify-between items-center pt-3">
                        <span class="text-gray-500">NISN / NIS</span>
                        <span class="font-mono font-semibold text-gray-800"><?php echo e($data['nisn'] ?? '-'); ?> / <?php echo e($data['nis'] ?? '-'); ?></span>
                    </div>
                    <?php if(isset($data['nomor_surat'])): ?>
                    <div class="flex justify-between items-center pt-3">
                        <span class="text-gray-500">Nomor Surat SKL</span>
                        <span class="font-mono font-bold text-gray-900 text-right"><?php echo e($data['nomor_surat']); ?></span>
                    </div>
                    <div class="flex justify-between items-center pt-3">
                        <span class="text-gray-500">Status Kelulusan</span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                            <i class="fa-solid fa-award"></i> <?php echo e($data['status_kelulusan'] ?? 'LULUS'); ?>

                        </span>
                    </div>
                    <div class="flex justify-between items-center pt-3">
                        <span class="text-gray-500">Rata-rata Nilai</span>
                        <span class="font-bold text-base text-gray-900"><?php echo e($data['nilai_rata_rata'] ?? '-'); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="flex justify-between items-center pt-3">
                        <span class="text-gray-500">Kelas</span>
                        <span class="font-semibold text-gray-800"><?php echo e($data['nama_kelas'] ?? '-'); ?> (Tingkat <?php echo e($data['tingkat_kelas'] ?? '-'); ?>)</span>
                    </div>
                    <div class="flex justify-between items-center pt-3">
                        <span class="text-gray-500">Tahun Ajaran</span>
                        <span class="font-semibold text-gray-800"><?php echo e($data['tahun_ajaran'] ?? '-'); ?> (<?php echo e($data['semester'] ?? '-'); ?>)</span>
                    </div>
                    <div class="flex justify-between items-center pt-3">
                        <span class="text-gray-500">Waktu Terbit Sistem</span>
                        <span class="font-semibold text-gray-600"><?php echo e($data['tanggal_diterbitkan'] ?? '-'); ?></span>
                    </div>
                </div>

                
                <div class="bg-green-50 px-6 py-4 text-center border-t border-green-100">
                    <p class="text-xs text-green-600">
                        <i class="fa-solid fa-shield-halved mr-1"></i>
                        Dokumen ini sah dan dapat diverifikasi ulang kapan saja
                    </p>
                    <p class="text-xs text-green-400 mt-1 font-mono"><?php echo e($data['token_verifikasi'] ?? 'a1b2c3d4...'); ?></p>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-2xl shadow-xl border border-red-100 overflow-hidden">

                
                <div class="bg-gradient-to-r from-red-500 to-rose-600 px-6 py-5 text-center">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-white/20 mb-3">
                        <i class="fa-solid fa-circle-xmark text-white text-2xl"></i>
                    </div>
                    <span class="inline-block bg-white text-red-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                        Tidak Valid
                    </span>
                    <h2 class="text-white text-lg font-semibold mt-2">DOKUMEN TIDAK SAH</h2>
                    <p class="text-red-100 text-sm mt-1"><?php echo e($message ?? 'Token tidak dikenali atau rapor belum diterbitkan'); ?></p>
                </div>

                
                <div class="px-6 py-6 text-center space-y-4">
                    <div class="bg-red-50 border border-red-100 rounded-xl p-4">
                        <p class="text-red-700 text-sm font-medium">
                            <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                            Token verifikasi yang Anda masukkan tidak ditemukan atau rapor belum dikunci secara resmi.
                        </p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-left">
                        <p class="text-xs text-gray-500 mb-1">Token yang dimasukkan:</p>
                        <p class="text-xs font-mono text-gray-700 break-all"><?php echo e($token ?? ''); ?></p>
                    </div>
                    <div class="text-sm text-gray-500">
                        <p><i class="fa-solid fa-info-circle mr-1 text-blue-500"></i>
                            Pastikan QR code yang discan berasal dari sumber resmi sekolah.
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        
        <div class="text-center mt-6">
            <a href="<?php echo e(url('/')); ?>" class="text-sm text-gray-400 hover:text-primary transition inline-flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\vraport\resources\views/public/verify.blade.php ENDPATH**/ ?>