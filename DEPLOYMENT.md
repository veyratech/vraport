# 🚀 Panduan Deployment & Konfigurasi Produksi - Veyra Educate (E-Rapor)

Dokumen ini berisi panduan teknis langkah demi langkah untuk melakukan deployment sistem **E-Rapor Multi-Tenant (Veyra Educate)** ke server hosting, cPanel, maupun Cloud VPS.

---

## 📋 1. Persyaratan Server (System Requirements)

Pastikan server Anda memenuhi spesifikasi minimum berikut:
* **PHP**: Versi `8.2` atau lebih baru (`PHP 8.3` direkomendasikan).
* **Ekstensi PHP Wajib**:
  - `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
  - `gd` atau `imagick` (wajib untuk pemrosesan logo sekolah & TTD digital kepala sekolah).
* **Database**: MySQL `8.0+` atau MariaDB `10.4+`.
* **Web Server**: Apache (`mod_rewrite` aktif) atau Nginx.
* **Memory Limit**: Minimal `256M` (direkomendasikan `512M` untuk generate PDF rapor massal).

---

## 🌐 2. Konfigurasi Web Server (DocumentRoot)

> [!IMPORTANT]
> Arahkan **DocumentRoot** domain/subdomain Anda langsung ke subfolder `/public`.
> Contoh: Jika folder proyek berada di `/home/username/public_html/rapor`, maka DocumentRoot harus diset ke `/home/username/public_html/rapor/public`.

### Contoh Konfigurasi VirtualHost Nginx:
```nginx
server {
    listen 80;
    server_name rapor.veyraeducate.com;
    root /var/www/vraport/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Konfigurasi Apache (cPanel):
Pastikan file `.htaccess` di dalam folder `public/` aktif dan `mod_rewrite` telah dinyalakan.

---

## ⚙️ 3. Langkah Instalasi di Server

### Langkah 1: Upload File Proyek
Upload seluruh berkas aplikasi ke direktori server Anda (misal via Git, FTP, atau File Manager cPanel).

### Langkah 2: Konfigurasi File Lingkungan (`.env`)
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```

Sesuaikan parameter utama di `.env`:
```ini
APP_NAME="Veyra Educate - E-Rapor"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://rapor.veyraeducate.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=user_database_anda
DB_PASSWORD=password_database_anda

SESSION_DRIVER=file
FILESYSTEM_DISK=public
```

### Langkah 3: Generate App Encryption Key
```bash
php artisan key:generate
```

### Langkah 4: Jalankan Migrasi Database
Jalankan migrasi struktur tabel database multi-tenant:
```bash
php artisan migrate --force
```

*(Opsional)* Jika ingin mengisi data demo awal (sekolah, akun admin, guru, kelas, siswa, nilai):
```bash
php artisan db:seed --force
```

### Langkah 5: Buat Symlink Storage (PENTING)
Agar logo sekolah dan tanda tangan digital kepala sekolah dapat tampil di web dan cetak PDF:
```bash
php artisan storage:link
```

### Langkah 6: Atur Hak Akses Folder (File Permissions)
Pastikan folder `storage` dan `bootstrap/cache` memiliki hak akses tulis:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## ⚡ 4. Optimasi Performa Produksi (Production Caching)

Jalankan perintah-perintah berikut agar aplikasi bekerja dengan kecepatan maksimal di server produksi:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
```

*Catatan: Jika Anda melakukan perubahan pada file konfigurasi atau rute di kemudian hari, jalankan `php artisan optimize:clear` terlebih dahulu, lalu jalankan kembali perintah cache di atas.*

---

## 👥 5. Daftar Akun Default (Demo Credentials)

Jika Anda menjalankan `php artisan db:seed`, akun berikut siap digunakan untuk uji coba:

| Peran (Role) | Email | Password | Hak Akses & Deskripsi |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin@sekolah.id` | `admin123` | Manajemen seluruh sekolah/tenant Veyra Educate |
| **Admin Sekolah / Kepsek** | `kepsek@sekolah.id` | `kepsek123` | Profil sekolah, Kop, TTD digital, Tahun Pelajaran, Leger & Rapor |
| **Guru Pengajar** | `bambang@sekolah.id` | `guru123` | Input nilai formatif/sumatif, Asesmen TP, Catatan Wali Kelas |
| **Peserta Didik** | `ahmad.fauzi@siswa.id` | `siswa123` | Portal Siswa, Cek Nilai Mandiri, Unduh Rapor & Sampul PDF |

---

## 🛡️ 6. Fitur Keamanan & Multi-Tenant Terpasang

1. **Global Tenant Isolation**:
   Setiap query data siswa, kelas, guru, mapel, nilai, dan rapor otomatis dibatasi oleh `school_id` lembaga yang sedang aktif (`SchoolScope`).
2. **QR Code Verification**:
   Setiap lembar rapor memiliki QR code unik berbasis hash token SHA-1 untuk verifikasi publik di `/verify/{token}` guna mencegah pemalsuan dokumen nilai.
3. **Password Security**:
   Seluruh kata sandi dienkripsi dengan algoritma `Bcrypt` standar Laravel. Pengguna dapat mengubah kata sandi mandiri di halaman `/profile`.
4. **Indonesian Excel Compatibility**:
   Import dan Export CSV telah disesuaikan dengan format Excel Windows di Indonesia (dukungan UTF-8 BOM dan auto-detect pemisah `;` dan `,`).

---

*Dikembangkan untuk Platform Veyra Educate &copy; 2026.*
