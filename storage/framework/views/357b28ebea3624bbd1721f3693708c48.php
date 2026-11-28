<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | VRAPORT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-slate-900 via-indigo-950 to-blue-950 min-h-screen flex items-center justify-center p-6 text-white font-sans antialiased">
    <div class="max-w-md w-full text-center">
        <div class="relative mb-6 inline-block">
            <div class="w-24 h-24 rounded-3xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mx-auto text-blue-400 text-4xl shadow-xl">
                <i class="fa-solid fa-compass-drafting"></i>
            </div>
            <span class="absolute -bottom-2 -right-2 px-2.5 py-0.5 rounded-full bg-blue-400 text-slate-950 text-xs font-black">
                404
            </span>
        </div>

        <h1 class="text-3xl font-black tracking-tight text-white mb-2">Halaman Tidak Ditemukan</h1>
        <p class="text-blue-200/80 text-sm leading-relaxed mb-8">
            Tautan yang Anda tuju mungkin sudah kedaluwarsa, dipindahkan, atau alamat URL yang dimasukkan salah.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="<?php echo e(url('/')); ?>"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-sm font-bold shadow-lg transition">
                <i class="fa-solid fa-house text-xs"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <button onclick="window.history.back()"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-white/10 hover:bg-white/15 text-white border border-white/10 rounded-xl text-sm font-semibold transition">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Halaman Sebelumnya</span>
            </button>
        </div>

        <p class="text-xs text-gray-500 mt-10">VRAPORT Enterprise Multi-tenant &copy; <?php echo e(date('Y')); ?></p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\vraport\resources\views/errors/404.blade.php ENDPATH**/ ?>