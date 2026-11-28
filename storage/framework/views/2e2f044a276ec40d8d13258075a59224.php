<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Dibatasi | VRAPORT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-indigo-950 to-blue-950 min-h-screen flex items-center justify-center p-6 text-white font-sans antialiased">
    <div class="max-w-md w-full text-center">
        <div class="relative mb-6 inline-block">
            <div class="w-24 h-24 rounded-3xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center mx-auto text-amber-400 text-4xl shadow-xl">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <span class="absolute -bottom-2 -right-2 px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-xs font-black">
                403
            </span>
        </div>

        <h1 class="text-3xl font-black tracking-tight text-white mb-2">Akses Dibatasi</h1>
        <p class="text-blue-200/80 text-sm leading-relaxed mb-8">
            Akun Anda tidak memiliki hak akses (*permission*) untuk membuka halaman atau fitur ini. Silakan hubungi Super Admin sekolah Anda jika merasa ini adalah kekeliruan.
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
<?php /**PATH C:\xampp\htdocs\vraport\resources\views/errors/403.blade.php ENDPATH**/ ?>