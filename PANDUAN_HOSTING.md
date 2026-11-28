# Panduan Lengkap Deployment Hosting E-Rapor Veyra Educate

Dokumen ini berisi panduan langkah demi langkah untuk mengunggah dan mengaktifkan aplikasi **E-Rapor Veyra Educate** ke server hosting (cPanel, DirectAdmin, CyberPanel, atau VPS).

---

## Daftar Bahan Hosting yang Sudah Disiapkan

Di dalam folder proyek ini telah disediakan berkas-berkas siap pakai:
1. **`database_vraport.sql`**: Berkas database MySQL lengkap (struktur tabel, data awal, akun login sekolah, guru, siswa, dan kurikulum).
2. **`.env.production`**: Berkas contoh konfigurasi lingkungan untuk hosting produksi.
3. **`cpanel_root_htaccess.txt`**: Konfigurasi redirect `.htaccess` jika mengunggah ke dalam `public_html`.
4. **`public/cpanel_symlink_helper.php`**: Skrip pembantu pembuat link storage otomatis di cPanel tanpa perlu terminal SSH.
5. **`vraport_hosting_package.zip`**: Arsip ZIP lengkap yang siap di-upload ke File Manager hosting.

---

## Persyaratan Server Hosting (*Hosting Requirements*)

Pastikan paket hosting Anda memenuhi spesifikasi berikut:
- **PHP Version**: PHP 8.2 atau PHP 8.3 (Disarankan PHP 8.3)
- **Ekstensi PHP Wajib**:
  - `BCMath`, `Ctype`, `cURL`, `DOM`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PCRE`, `PDO`, `PDO_MySQL`, `Tokenizer`, `XML`, `GD` (untuk QR-Code & Gambar), `Zip`
- **Database**: MySQL 8.0+ atau MariaDB 10.4+
- **Kapasitas Penyimpanan**: Minimal 500 MB (Disarankan 1 GB ke atas untuk penyimpanan arsip PDF dan logo sekolah)

---

## Langkah 1: Buat Database di Hosting (cPanel)

1. Masuk ke **cPanel** hosting Anda.
2. Buka menu **MySQL Databases** (atau **MySQL Database Wizard**):
   - Buat nama database baru (misal: `usercpanel_vraport`).
   - Buat pengguna database baru (misal: `usercpanel_dbuser`) dan buat kata sandi yang kuat.
   - Sambungkan user ke database tersebut dan centang **ALL PRIVILEGES** (Semua Hak Akses).
3. Buka menu **phpMyAdmin** di cPanel:
   - Pilih database yang baru Anda buat di panel sebelah kiri.
   - Klik menu **Import** di bagian atas.
   - Klik **Choose File** lalu pilih berkas `database_vraport.sql`.
   - Klik tombol **Import / Go** di bagian bawah dan tunggu hingga muncul pesan sukses berwarna hijau.

---

## Langkah 2: Mengunggah Berkas Aplikasi

Terdapat dua metode struktur folder yang dapat Anda pilih:

### METODE A: Struktur Standar Rekomendasi cPanel (Paling Aman)
1. Di cPanel **File Manager**, buat folder baru di luar `public_html`, misalnya bernama `vraport_core`.
2. Upload `vraport_hosting_package.zip` ke dalam folder `vraport_core`, lalu **Extract**.
3. Pindahkan seluruh isi dari folder `vraport_core/public/*` ke dalam folder `public_html/`.
4. Buka berkas `public_html/index.php` dan sesuaikan jalurnya:
   ```php
   // Ubah baris ini:
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';

   // Menjadi:
   require __DIR__.'/../vraport_core/vendor/autoload.php';
   $app = require_once __DIR__.'/../vraport_core/bootstrap/app.php';
   ```

---

### METODE B: Seluruh Berkas di Dalam `public_html` (Paling Praktis)
1. Buka folder `public_html` di cPanel **File Manager**.
2. Upload `vraport_hosting_package.zip` langsung ke dalam `public_html`, lalu **Extract**.
3. Di dalam `public_html`, buat atau edit file `.htaccess` (pastikan fitur *Show Hidden Files* aktif di File Manager cPanel).
4. Salin isi berkas `cpanel_root_htaccess.txt` ke dalam file `.htaccess` tersebut. Ini akan mengarahkan semua lalu lintas web secara aman ke folder `public/`.

---

## Langkah 3: Konfigurasi Berkas `.env`

1. Di File Manager, temukan berkas `.env.production` (atau buat file baru bernama `.env`).
2. Ganti nama berkas tersebut menjadi `.env`.
3. Buka dan edit nilai-nilai berikut:
   ```ini
   APP_NAME="E-Rapor Veyra Educate"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-anda.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=usercpanel_vraport
   DB_USERNAME=usercpanel_dbuser
   DB_PASSWORD=password_database_anda
   ```
4. Simpan perubahan berkas `.env`.

---

## Langkah 4: Pengaturan Izin Folder (*Permissions*)

Pastikan izin hak akses (*permissions*) folder berikut berstatus **775** atau **755**:
- `storage` dan semua subfoldernya (`storage/app`, `storage/framework`, `storage/logs`).
- `bootstrap/cache`.

---

## Langkah 5: Mengaktifkan Tautan Penyimpanan (*Storage Symlink*)

Agar foto siswa, logo sekolah, dan tanda tangan digital kepala sekolah dapat tampil di browser:

* **Opsi 1 (Melalui Browser - Tanpa SSH)**:
  Buka link berikut di browser Anda:
  ```text
  https://domain-anda.com/cpanel_symlink_helper.php
  ```
  *(Catatan: Setelah berhasil, segera hapus file `cpanel_symlink_helper.php` tersebut).*

* **Opsi 2 (Melalui Terminal SSH)**:
  Jika hosting Anda memiliki fitur Terminal, jalankan perintah:
  ```bash
  php artisan storage:link
  php artisan optimize
  ```

---

## Data Akun Pengguna Default untuk Login Pertama

| Peran (*Role*) | Alamat Email | Kata Sandi | Kegunaan |
| :--- | :--- | :--- | :--- |
| **Admin Sekolah / Kepsek** | `kepsek@sekolah.id` | `kepsek123` | Manajemen sekolah, guru, kelas, titimangsa, dan kunci rapor |
| **Dewan Guru** | `admin@veyra.id` | `guru123` | Penginputan asesmen, bobot nilai harian, sumatif, dan proyek P5 |
| **Siswa** | `ahmad.fauzi@siswa.id` | `password123` | Portal melihat nilai, unduh rapor PDF, dan unduh SKL |

---

*Panduan ini disusun khusus untuk sistem E-Rapor Veyra Educate.*
