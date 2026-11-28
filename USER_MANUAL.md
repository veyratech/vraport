# PANDUAN PENGGUNA RESMI SISTEM E-RAPOR ENTERPRISE (VRAPORT)
**Versi:** 2.5 Multi-tenant Enterprise Edition  
**Platform:** Laravel 11 / PHP 8.3 / Tailwind CSS  
**Target Pengguna:** Super Administrator, Administrator Sekolah, Guru / Wali Kelas, Siswa & Orang Tua

---

## DAFTAR ISI
1. [Tentang Sistem & Arsitektur](#1-tentang-sistem--arsitektur)
2. [Hak Akses Peran (Role-Based Access Control)](#2-hak-akses-peran-role-based-access-control)
3. [Panduan Super Administrator](#3-panduan-super-administrator)
4. [Panduan Administrator Sekolah (Tata Usaha)](#4-panduan-administrator-sekolah-tata-usaha)
5. [Panduan Guru Mata Pelajaran & Wali Kelas](#5-panduan-guru-mata-pelajaran--wali-kelas)
6. [Panduan Siswa & Orang Tua](#6-panduan-siswa--orang-tua)
7. [Verifikasi Dokumen & Keamanan QR Code](#7-verifikasi-dokumen--keamanan-qr-code)
8. [Prosedur Pencadangan & Pemulihan Data (Disaster Recovery)](#8-prosedur-pencadangan--pemulihan-data-disaster-recovery)

---

## 1. Tentang Sistem & Arsitektur

VRAPORT adalah aplikasi manajemen rapor digital terpadu berskala perusahaan (*enterprise SaaS*) yang dirancang khusus untuk memenuhi standar Kurikulum Nasional dan Kurikulum Merdeka (termasuk Projek P5). Sistem ini mendukung **Multi-tenant Isolation**, di mana satu instalasi server dapat melayani berbagai lembaga sekolah secara mandiri dan terisolasi tanpa risiko kebocoran data antar-sekolah.

### Fitur Unggulan Sistem:
- **Kurikulum Merdeka P5**: Penilaian dimensi, elemen, sub-elemen, rubrik 4 level (BB, MB, BSH, SB), serta generator rapor P5 resmi.
- **Titimangsa & TTD Digital**: Konfigurasi tanggal resmi pembagian rapor dinas per semester serta integrasi tanda tangan digital wali kelas dan kepala sekolah.
- **Surat Keterangan Lulus (SKL) & Transkrip Nilai**: Penomoran dinas otomatis berurutan, impor nilai ujian massal via CSV, cetak ZIP satu kelas, dan unduh mandiri di portal siswa.
- **Bebas Tanggungan (Clearance Check)**: Proteksi otomatis yang menahan hak unduh rapor dan SKL bagi siswa yang masih memiliki tanggungan buku perpustakaan atau administrasi.
- **Pencadangan Database 1-Click**: Fitur pencadangan mandiri seluruh skema dan data database ke dalam berkas `.sql` portabel.
- **Verifikasi Publik Anti-Pemalsuan**: Setiap lembar dokumen resmi (Rapor & SKL) dilengkapi kode unik SHA-1 dan QR Code yang dapat discan oleh pihak luar/universitas.

---

## 2. Hak Akses Peran (Role-Based Access Control)

Sistem membagi izin akses ke dalam 4 peran utama:

| Peran | Ruang Lingkup | Hak Akses Utama |
|---|---|---|
| **Super Admin** | Seluruh Sistem (Global) | Manajemen lembaga/sekolah, ganti konteks sekolah aktif, pencadangan database, pengaturan platform global. |
| **School Admin** | Lembaga Sekolah | Kelola rombel, siswa, guru, mata pelajaran, kurikulum P5, penomoran SKL, bebas tanggungan siswa, titimangsa rapor, pengumuman sekolah. |
| **Guru / Wali Kelas** | Kelas & Mapel Binaan | Unggah TTD digital, penilaian formatif & sumatif, penilaian rapor P5, catatan wali kelas, kunci rapor, ekspor leger nilai. |
| **Siswa / Orang Tua** | Mandiri | Melihat hasil belajar, rekap absensi, pengumuman sekolah, unduh berkas rapor & SKL (jika bebas tanggungan). |

---

## 3. Panduan Super Administrator

### 3.1 Mengelola Lembaga Sekolah Mitra
1. Masuk ke dashboard dengan akun Super Admin (`superadmin@veyra.id`).
2. Buka menu **Manajemen Sekolah** pada sidebar.
3. Anda dapat:
   - **Menambah Lembaga Baru**: Mengisi nama sekolah, NPSN, jenjang (SD/SMP/SMA/SMK), dan batas masa langganan.
   - **Ganti Konteks Aktif (*Switch Tenant*)**: Memilih sekolah tertentu dari menu dropdown di bilah navigasi atas untuk meninjau data lembaga tersebut secara instan.

### 3.2 Pencadangan Database 1-Click (*Enterprise Backup*)
1. Buka menu **Pencadangan Database** (`/dashboard/backups`).
2. Klik tombol hijau **"Buat Backup Database Sekarang"**.
3. Sistem akan menghasilkan berkas `.sql` portabel yang memuat seluruh struktur tabel dan data.
4. Klik **"Unduh"** untuk menyimpan cadangan ke komputer lokal atau Google Drive/Cloud Storage.

---

## 4. Panduan Administrator Sekolah (Tata Usaha)

### 4.1 Mengatur Profil Lembaga & Format SKL
1. Buka menu **Profil Lembaga** (`/school/profile`).
2. Lengkapi nama sekolah resmi, NPSN, nama dan NIP Kepala Sekolah aktif, serta unggah **Logo Sekolah** resmi (format PNG).
3. Atur konfigurasi kelulusan:
   - **Tanggal Kelulusan Resmi**: Tanggal yudisium/pengumuman kelulusan dinas.
   - **Format Penomoran SKL**: Gunakan pola tag seperti `421.5/{NO}/{SCHOOL_CODE}/SKL/{YEAR}`.
4. Klik **Simpan Profil Lembaga**.

### 4.2 Menetapkan Titimangsa Pembagian Rapor
1. Buka menu **Tahun Pelajaran** (`/academic-years`).
2. Klik tombol **Edit** (ikon pensil) pada tahun ajaran yang sedang aktif.
3. Pada kolom **Titimangsa Rapor (Tanggal Resmi Pembagian)**, pilih tanggal pembagian rapor (contoh: `20 Juni 2026`).
4. Klik **Simpan Perubahan**. Tanggal ini otomatis tercetak pada lembar pengesahan Rapor Akademik dan Rapor P5.

### 4.3 Mengatur Status Bebas Tanggungan (*Clearance Check*)
Untuk menertibkan pengembalian buku perpustakaan atau administrasi sebelum siswa mengunduh rapor/SKL:
1. Buka menu **Data Siswa** (`/students`).
2. Perhatikan kolom **Bebas Tanggungan**:
   - Siswa berstatus hijau **"Bebas"** dapat mengunduh seluruh dokumen secara mandiri.
   - Siswa berstatus kuning **"Tertahan"** akan terkunci tombol unduhnya di portal siswa.
3. **Mengubah Status Per Siswa**:
   - Klik lencana atau tombol **Atur Bebas Tanggungan** (ikon faktur).
   - Pilih status `Bebas Tanggungan` atau `Ditangguhkan / Tertahan`.
   - Masukkan catatan (misal: *"Belum mengembalikan buku paket Fisika XII"*).
   - Klik **Simpan Perubahan**.
4. **Mengubah Status Massal**:
   - Centang kotak pilihan pada beberapa siswa atau gunakan **Pilih Semua**.
   - Pada bilah aksi masal, Anda dapat memperbarui status kelas secara bersamaan.

### 4.4 Menerbitkan Surat Keterangan Lulus (SKL)
1. Buka menu **Kelulusan & SKL** (`/graduation`).
2. Pilih rombel kelas tingkat akhir (misal: *XII MIPA 1*).
3. **Opsi A - Generator Otomatis**:
   - Masukkan Nomor Awal (misal: `1`).
   - Klik **"Generate Nomor SKL Kelas"**. Sistem otomatis menyusun nomor urut dinas dan mengisi status kelulusan.
4. **Opsi B - Impor Nilai Ujian Massal via CSV**:
   - Klik tombol **"Template Nilai (.csv)"** untuk mengunduh format spreadsheet kelas tersebut.
   - Buka di Microsoft Excel, isi nilai ujian sekolah / rata-rata rapor, lalu simpan sebagai `.csv`.
   - Klik tombol **"Impor Nilai Masal"**, unggah file CSV, dan klik **Unggah & Impor**.
5. **Mencetak Berkas**:
   - Klik ikon PDF pada tiap siswa untuk mencetak satuan.
   - Atau klik **"Unduh Semua SKL (.zip)"** di pojok kanan atas untuk mengunduh seluruh berkas PDF kelas dalam satu paket zip.

### 4.5 Mengelola Pengumuman Sekolah
1. Buka menu **Pengumuman Sekolah** (`/school-announcements`).
2. Klik **"Tambah Pengumuman Baru"**.
3. Tentukan judul, kategori (Akademik, Ujian, Rapor, Libur, Umum), target pembaca (Semua, Guru, Siswa), dan tanggal agenda (jika ada).
4. Tandai **Sematkan di Atas (Pin)** agar pengumuman penting selalu tampil paling depan di portal siswa.

---

## 5. Panduan Guru Mata Pelajaran & Wali Kelas

### 5.1 Mengunggah Tanda Tangan Digital Transparan
1. Klik nama/foto profil Anda di pojok kanan atas, lalu pilih **Profil & Akun** (`/profile`).
2. Gulir ke bagian **Tanda Tangan Digital Guru / Wali Kelas**.
3. Klik **Pilih Berkas TTD** dan pilih foto scan tanda tangan Anda (disarankan format `.png` latar transparan).
4. Klik **Perbarui Profil**.
5. *Hasil*: Tanda tangan Anda akan otomatis tercetak secara rapi pada kolom pengesahan Wali Kelas di lembar Rapor Siswa dan Lembar Rapor P5.

### 5.2 Menginput Nilai Asesmen
1. Buka menu **Asesmen & Nilai** (`/assessments`).
2. Pilih mata pelajaran dan kelas yang diampu.
3. Tambahkan lingkup materi / tujuan pembelajaran (TP).
4. Masukkan skor penilaian formatif dan sumatif siswa, lalu klik **Simpan Nilai**.

### 5.3 Menilai Projek Penguatan Profil Pelajar Pancasila (P5)
1. Buka menu **Projek P5** (`/p5`).
2. Pilih projek yang aktif atau tambahkan projek baru (Tema, Dimensi, dan Sub-elemen target).
3. Buka tab **Penilaian Siswa**.
4. Klik predikat capaian untuk tiap sub-elemen siswa:
   - **BB**: Belum Berkembang
   - **MB**: Mulai Berkembang
   - **BSH**: Berkembang Sesuai Harapan
   - **SB**: Sangat Berkembang
5. Berikan catatan proses perkembangan peserta didik, lalu simpan.

### 5.4 Mengunci Rapor & Ekspor Leger (*Wali Kelas*)
1. Buka menu **Cetak Rapor** (`/reports`).
2. Pilih kelas binaan Anda.
3. Klik **"Pratinjau Leger"** atau **"Unduh Leger Nilai (.xlsx)"** untuk mengecek rekapitulasi nilai seluruh mapel.
4. Jika nilai sudah valid, klik tombol **"Kunci Semua Rapor Siswa"**.
   - *Catatan Penting*: Rapor hanya dapat diunduh oleh siswa dan diverifikasi publik setelah berstatus **Dikunci (Locked)**.

---

## 6. Panduan Siswa & Orang Tua

### 6.1 Masuk ke Portal Siswa
1. Buka alamat aplikasi (misal: `http://localhost:8000/login`).
2. Masukkan email siswa dan kata sandi yang telah dibagikan oleh operator sekolah.
3. Halaman utama **Portal Siswa** akan menyajikan ringkasan nilai, kehadiran, pengumuman sekolah aktif, dan berkas kelulusan.

### 6.2 Mengunduh Lembar Rapor & SKL
1. **Rapor Akademik**: Jika telah disahkan dan berstatus Bebas Tanggungan, klik tombol **"Bundel Lengkap"** untuk mengunduh seluruh lembar rapor dalam format PDF resmi.
2. **Surat Keterangan Lulus (SKL)**: Jika Anda merupakan siswa tingkat akhir yang telah terbit SKL-nya, banner emas kelulusan akan muncul di bagian atas. Klik **"Unduh Surat Kelulusan (.pdf)"**.
3. **Jika Akses Ditangguhkan**:
   - Jika tombol unduh terkunci dan muncul peringatan berwarna oranye, baca catatan yang tertera (misal: *"Belum mengembalikan buku perpustakaan"*).
   - Segera hubungi petugas perpustakaan atau ruang Tata Usaha sekolah untuk menyelesaikan tanggungan tersebut.

---

## 7. Verifikasi Dokumen & Keamanan QR Code

Setiap dokumen resmi yang dicetak dari sistem VRAPORT dilengkapi dengan **Segel Keamanan Digital**:
1. **QR Code Unik**: Tercetak di pojok lembar tanda tangan.
2. **Pengecekan Keaslian**:
   - Siapa pun (pihak kampus, perusahaan tempat melamar kerja, atau dinas terkait) dapat mengarahkan kamera ponsel ke QR Code tersebut.
   - Browser akan membuka halaman verifikasi resmi di `/verify/skl/{token}` atau `/verify/{token}`.
3. **Tampilan Hasil Verifikasi**:
   - **Dokumen Sah (Valid)**: Muncul lencana hijau resmi berlogo sekolah yang menampilkan Nama Lengkap Siswa, NISN, Nomor Surat Resmi, Status Kelulusan, dan Nilai Rata-rata.
   - **Dokumen Palsu / Rekayasa**: Jika token diubah atau dokumen belum diterbitkan resmi, sistem menampilkan status merah **"DOKUMEN TIDAK SAH (404)"**.

---

## 8. Prosedur Pencadangan & Pemulihan Data (Disaster Recovery)

### 8.1 Jadwal Cadangan Rutin
Disarankan bagi Super Administrator untuk membuat cadangan database pada momen krusial berikut:
- Menjelang periode Penilaian Akhir Semester (PAS/PAT).
- Sesaat sebelum penguncian rapor massal.
- Sesaat setelah penerbitan Surat Keterangan Lulus (SKL).

### 8.2 Cara Pemulihan Data (*Restore*)
Berkas cadangan `.sql` yang dihasilkan oleh menu Backup bersifat portabel standar:
- **Melalui phpMyAdmin**:
  1. Buka `http://localhost/phpmyadmin`.
  2. Pilih database `vraport`.
  3. Buka tab **Import**, pilih file `.sql` cadangan, lalu klik **Go**.
- **Melalui Baris Perintah (Terminal / MySQL CLI)**:
  ```bash
  mysql -u root -p vraport < storage/app/backups/backup_vraport_YYYY-MM-DD.sql
  ```

---

*Buku panduan ini disusun resmi untuk standarisasi operasional sistem VRAPORT Enterprise.*
