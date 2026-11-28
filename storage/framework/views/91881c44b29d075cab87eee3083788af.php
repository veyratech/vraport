<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Lulus (SKL) - <?php echo e($student->user->name ?? '-'); ?> | <?php echo e($school->name ?? 'E-Rapor'); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 16mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 9.5pt;
            color: #111827;
            line-height: 1.35;
            margin: 0;
            padding: 0;
        }

        /* ===== KOP SURAT ===== */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #1e3a8a;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }

        .kop-logo-cell {
            width: 62px;
            text-align: left;
            vertical-align: middle;
            padding-right: 8px;
        }

        .kop-text-cell {
            text-align: center;
            vertical-align: middle;
        }

        .kop-title {
            font-size: 13pt;
            font-weight: bold;
            color: #1e3a8a;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop-subtitle {
            font-size: 10.5pt;
            font-weight: bold;
            color: #1f2937;
            margin: 2px 0;
            text-transform: uppercase;
        }

        .kop-info {
            font-size: 7.5pt;
            color: #4b5563;
            margin: 2px 0 0;
            line-height: 1.3;
        }

        /* ===== JUDUL SURAT ===== */
        .doc-header {
            text-align: center;
            margin-bottom: 10px;
        }

        .doc-title {
            font-size: 13pt;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: underline;
            margin: 0;
        }

        .doc-no {
            font-size: 9pt;
            font-weight: bold;
            color: #334155;
            margin-top: 2px;
        }

        /* ===== NARASI ===== */
        .narrative {
            font-size: 9pt;
            text-align: justify;
            margin-bottom: 6px;
            line-height: 1.4;
        }

        /* ===== TABEL BIOGRAFI ===== */
        table.bio-table {
            width: 100%;
            margin: 0 auto 8px auto;
            border-collapse: collapse;
            font-size: 9pt;
        }

        table.bio-table td {
            padding: 2px 4px;
            vertical-align: top;
        }

        .bio-label {
            width: 175px;
            color: #334155;
        }

        .bio-colon {
            width: 10px;
            text-align: center;
        }

        .bio-val {
            font-weight: bold;
            color: #0f172a;
        }

        /* ===== KOTAK KEPUTUSAN ===== */
        .decision-box {
            border: 2px solid #1e3a8a;
            background-color: #f0f4ff;
            padding: 10px 12px;
            text-align: center;
            margin: 10px 0;
        }

        .decision-sub {
            font-size: 8.5pt;
            color: #475569;
        }

        .decision-status {
            font-size: 14pt;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 2px;
            margin: 3px 0;
            text-transform: uppercase;
        }

        /* ===== TRANSKRIP NILAI ===== */
        table.transcript-table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
            font-size: 8pt;
        }

        table.transcript-table th,
        table.transcript-table td {
            border: 1px solid #64748b;
            padding: 3px 6px;
        }

        table.transcript-table th {
            background-color: #e2e8f0;
            color: #1e293b;
            font-weight: bold;
            text-align: center;
        }

        /* ===== TANDA TANGAN ===== */
        .ttd-section {
            margin-top: 10px;
            font-size: 8.5pt;
        }

        .ttd-table {
            width: 100%;
            border-collapse: collapse;
        }

        .ttd-table td {
            width: 50%;
            vertical-align: top;
        }

        .ttd-title {
            color: #475569;
            font-size: 8.5pt;
            margin-bottom: 44px;
            line-height: 1.3;
        }

        .ttd-name {
            font-weight: bold;
            color: #0f172a;
            border-bottom: 1px solid #64748b;
            display: inline-block;
            padding-bottom: 1px;
            font-size: 9pt;
        }

        /* ===== VERIFIKASI ===== */
        .verify-box {
            margin-top: 8px;
            padding: 5px 8px;
            border-top: 1px dashed #cbd5e1;
            font-size: 7pt;
            color: #64748b;
            text-align: center;
        }

        /* Cegah potongan halaman */
        table.bio-table, table.transcript-table, .ttd-table {
            page-break-inside: avoid;
        }
        table.transcript-table tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

    <?php
        $logoPath = null;
        if (!empty($school->logo) && file_exists(public_path('storage/' . $school->logo))) {
            $logoPath = public_path('storage/' . $school->logo);
        }

        $schoolCity = 'Jakarta';
        if (!empty($school->address)) {
            $parts   = explode(',', $school->address);
            $schoolCity = trim(end($parts));
            if (strlen($schoolCity) > 20 || empty(trim($schoolCity))) {
                $schoolCity = 'Kota';
            }
        }

        $birthDateFormatted = !empty($student->birth_date)
            ? \Carbon\Carbon::parse($student->birth_date)->locale('id')->isoFormat('D MMMM YYYY')
            : '-';
        $birthInfo = trim(($student->birth_place ?? '') . ', ' . $birthDateFormatted, ', ');
    ?>

    
    <table class="kop-table">
        <tr>
            <?php if($logoPath): ?>
                <td class="kop-logo-cell">
                    <img src="<?php echo e($logoPath); ?>" style="max-height: 58px; max-width: 58px; object-fit: contain;">
                </td>
            <?php endif; ?>
            <td class="kop-text-cell">
                <div class="kop-title"><?php echo e($school->name ?? 'LEMBAGA PENDIDIKAN'); ?></div>
                <div class="kop-subtitle">SURAT KETERANGAN LULUS SEMENTARA</div>
                <div class="kop-info">
                    NPSN: <?php echo e($school->npsn ?? '-'); ?> &bull; <?php echo e($school->address ?? 'Alamat Lembaga Pendidikan'); ?><br>
                    Email: <?php echo e($school->email ?? '-'); ?> &bull; Website: <?php echo e($school->website ?? '-'); ?>

                </div>
            </td>
        </tr>
    </table>

    
    <div class="doc-header">
        <h1 class="doc-title">SURAT KETERANGAN LULUS</h1>
        <div class="doc-no">Nomor: <?php echo e($skl->letter_number); ?></div>
    </div>

    
    <div class="narrative">
        Yang bertanda tangan di bawah ini, Kepala <b><?php echo e($school->name); ?></b>, Kabupaten/Kota <?php echo e($schoolCity); ?>,
        dengan ini menerangkan dengan sesungguhnya bahwa:
    </div>

    
    <table class="bio-table">
        <tr>
            <td class="bio-label">Nama Lengkap Peserta Didik</td>
            <td class="bio-colon">:</td>
            <td class="bio-val"><?php echo e(strtoupper($student->user->name ?? '-')); ?></td>
        </tr>
        <tr>
            <td class="bio-label">Tempat dan Tanggal Lahir</td>
            <td class="bio-colon">:</td>
            <td class="bio-val"><?php echo e($birthInfo ?: '-'); ?></td>
        </tr>
        <tr>
            <td class="bio-label">Nomor Induk Siswa (NIS)</td>
            <td class="bio-colon">:</td>
            <td class="bio-val"><?php echo e($student->nis ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="bio-label">Nomor Induk Siswa Nasional (NISN)</td>
            <td class="bio-colon">:</td>
            <td class="bio-val"><?php echo e($student->nisn ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="bio-label">Kelas / Rombongan Belajar</td>
            <td class="bio-colon">:</td>
            <td class="bio-val"><?php echo e($student->class->name ?? '-'); ?> (Tingkat <?php echo e($student->class->grade_level ?? 12); ?>)</td>
        </tr>
        <tr>
            <td class="bio-label">Tahun Pelajaran</td>
            <td class="bio-colon">:</td>
            <td class="bio-val"><?php echo e($academicYear->name ?? '-'); ?></td>
        </tr>
    </table>

    
    <div class="narrative">
        Berdasarkan kriteria kelulusan peserta didik yang ditetapkan oleh satuan pendidikan dan hasil musyawarah dewan guru,
        peserta didik tersebut di atas dinyatakan:
    </div>

    <div class="decision-box">
        <div class="decision-sub">KEPUTUSAN DEWAN GURU MENYATAKAN:</div>
        <div class="decision-status"><?php echo e($skl->status); ?></div>
        <div class="decision-sub">DARI SATUAN PENDIDIKAN <?php echo e(strtoupper($school->name)); ?></div>
    </div>

    
    <?php if($subjectsData->isNotEmpty()): ?>
        <div style="font-size: 8.5pt; font-weight: bold; color: #1e3a8a; margin-top: 5px; margin-bottom: 3px;">
            Daftar Rekapitulasi Nilai Hasil Belajar:
        </div>
        <table class="transcript-table">
            <thead>
                <tr>
                    <th style="width: 24px;">No</th>
                    <th>Mata Pelajaran</th>
                    <th style="width: 80px;">Kelompok</th>
                    <th style="width: 70px;">Nilai Akhir</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $subjectsData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($index + 1); ?></td>
                        <td><?php echo e($sub['subject']->name); ?></td>
                        <td style="text-align: center; color: #475569;"><?php echo e($sub['subject']->category ?? 'Umum'); ?></td>
                        <td style="text-align: center; font-weight: bold;"><?php echo e(number_format($sub['finalScore'], 1)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr style="background-color: #e2e8f0; font-weight: bold;">
                    <td colspan="3" style="text-align: right; padding-right: 10px;">Rata-Rata Nilai Kelulusan:</td>
                    <td style="text-align: center; color: #1e3a8a; font-size: 9pt;"><?php echo e(number_format($skl->average_score, 2)); ?></td>
                </tr>
            </tbody>
        </table>
    <?php else: ?>
        <div style="font-size: 9pt; margin-top: 4px;">
            Dengan nilai rata-rata pencapaian kompetensi kelulusan: <b><?php echo e(number_format($skl->average_score, 2)); ?></b>.
        </div>
    <?php endif; ?>

    
    <div class="narrative" style="margin-top: 6px;">
        Surat Keterangan Lulus ini berlaku sebagai dokumen resmi sementara sampai dengan diterbitkannya Ijazah fisik resmi
        oleh Kementerian Pendidikan Dasar dan Menengah. Surat ini dapat dipergunakan untuk keperluan pendaftaran perguruan tinggi
        atau melamar pekerjaan.
    </div>

    
    <table class="ttd-table">
        <tr>
            <td style="text-align: left; vertical-align: bottom;">
                <div style="font-size: 7.5pt; color: #475569; border: 1px dashed #cbd5e1; padding: 5px; border-radius: 3px; display: inline-block;">
                    <strong>VERIFIKASI KEASLIAN:</strong><br>
                    Dokumen ini disahkan secara digital oleh <?php echo e($school->name); ?>.<br>
                    Hash SHA-1: <code style="font-size: 6pt;"><?php echo e(substr($skl->qr_hash_token, 0, 20)); ?>...</code>
                </div>
            </td>
            <td style="text-align: center;">
                <div class="ttd-title">
                    <?php echo e($schoolCity); ?>, <?php echo e($graduationDate); ?><br>
                    Kepala Sekolah
                </div>
                <?php
                    $sigPath = null;
                    if (!empty($school->principal_signature) && file_exists(public_path('storage/' . $school->principal_signature))) {
                        $sigPath = public_path('storage/' . $school->principal_signature);
                    }
                ?>
                <?php if($sigPath): ?>
                    <div style="height: 42px; margin: 2px auto 0; text-align: center;">
                        <img src="<?php echo e($sigPath); ?>" style="max-height: 42px; max-width: 115px; object-fit: contain;">
                    </div>
                    <span class="ttd-name" style="margin-top: 2px;"><?php echo e($school->principal_name ?? '___________________________'); ?></span>
                <?php else: ?>
                    <span class="ttd-name"><?php echo e($school->principal_name ?? '___________________________'); ?></span>
                <?php endif; ?>
                <div style="font-size: 8pt; color: #475569; margin-top: 2px;">NIP. <?php echo e($school->principal_nip ?? '………………………………'); ?></div>
            </td>
        </tr>
    </table>

    <div class="verify-box">
        Dokumen Surat Keterangan Lulus (SKL) Resmi Elektronik &bull; Diterbitkan melalui Sistem E-Rapor Digital Kurikulum Merdeka
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\vraport\resources\views/pdf/skl.blade.php ENDPATH**/ ?>