<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Biodata Peserta Didik - <?php echo e($reportCard->student->user->name ?? '-'); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 18mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10.5pt;
            color: #0f172a;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }

        /* Judul dokumen */
        .doc-title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 22px;
            text-decoration: underline;
        }

        /* Tabel biodata */
        table.biodata-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }

        table.biodata-table td {
            padding: 4px 3px;
            vertical-align: top;
            border: none;
        }

        .col-num {
            width: 28px;
            text-align: left;
            font-weight: normal;
            color: #334155;
        }

        .col-label {
            width: 205px;
            padding-left: 4px !important;
        }

        .col-colon {
            width: 15px;
            text-align: center;
        }

        .col-value {
            font-weight: normal;
        }

        .section-header td {
            font-weight: bold;
            padding-top: 10px !important;
            padding-bottom: 4px !important;
            color: #1e3a8a;
        }

        /* Sub-item indentasi */
        .sub-item td.col-label {
            padding-left: 22px !important;
        }

        /* Area tanda tangan */
        .footer-area {
            margin-top: 28px;
            width: 100%;
        }

        table.footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .foto-box {
            width: 75mm;
            height: 100mm;
            border: 1px dashed #94a3b8;
            text-align: center;
            vertical-align: middle;
            font-size: 9pt;
            color: #94a3b8;
            margin: 0 auto;
            line-height: 100mm;
            background-color: #f8fafc;
        }

        .signature-area {
            text-align: center;
            font-size: 10.5pt;
        }

        .signature-date {
            margin-bottom: 6px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 50px;
            display: block;
        }

        .signature-nip {
            font-size: 9.5pt;
            color: #334155;
            margin-top: 2px;
        }

        /* Pastikan table row tidak terpisah halaman */
        tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

    <div class="doc-title">
        KETERANGAN TENTANG DIRI PESERTA DIDIK
    </div>

    <?php
        $student   = $reportCard->student;
        $user      = $student->user;
        $birthDate = $student->birth_date
            ? \Carbon\Carbon::parse($student->birth_date)->locale('id')->isoFormat('D MMMM YYYY')
            : '-';
        $genderText = $student->gender === 'L' ? 'Laki-laki' : 'Perempuan';

        // Ambil kota dari alamat sekolah
        $schoolCity = 'Jakarta';
        if (!empty($school->address)) {
            $parts = explode(',', $school->address);
            $schoolCity = trim(end($parts));
            if (strlen($schoolCity) > 25 || empty(trim($schoolCity))) {
                $schoolCity = 'Indonesia';
            }
        }
    ?>

    <table class="biodata-table">
        
        <tr>
            <td class="col-num">1.</td>
            <td class="col-label">Nama Lengkap Peserta Didik</td>
            <td class="col-colon">:</td>
            <td class="col-value"><strong><?php echo e(strtoupper($user->name ?? '-')); ?></strong></td>
        </tr>
        <tr>
            <td class="col-num">2.</td>
            <td class="col-label">Nomor Induk Siswa (NIS)</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($student->nis ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="col-num">3.</td>
            <td class="col-label">Nomor Induk Siswa Nasional (NISN)</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($student->nisn ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="col-num">4.</td>
            <td class="col-label">Tempat, Tanggal Lahir</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($birthDate); ?></td>
        </tr>
        <tr>
            <td class="col-num">5.</td>
            <td class="col-label">Jenis Kelamin</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($genderText); ?></td>
        </tr>
        <tr>
            <td class="col-num">6.</td>
            <td class="col-label">Agama</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($student->religion ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="col-num">7.</td>
            <td class="col-label">Status dalam Keluarga</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($student->family_status ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="col-num">8.</td>
            <td class="col-label">Anak Ke-</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($student->birth_order ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="col-num">9.</td>
            <td class="col-label">Alamat Peserta Didik</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($school->address ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="col-num">10.</td>
            <td class="col-label">Nomor Telepon Rumah / HP</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($school->phone ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="col-num">11.</td>
            <td class="col-label">Sekolah Asal (SMP / MTs)</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($student->previous_school ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="col-num">12.</td>
            <td class="col-label">Diterima di Sekolah Ini</td>
            <td class="col-colon">:</td>
            <td class="col-value"></td>
        </tr>
        <tr class="sub-item">
            <td class="col-num"></td>
            <td class="col-label">a. Di Kelas</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($reportCard->class->name ?? '-'); ?></td>
        </tr>
        <tr class="sub-item">
            <td class="col-num"></td>
            <td class="col-label">b. Pada Tanggal</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($reportCard->created_at ? \Carbon\Carbon::parse($reportCard->created_at)->locale('id')->isoFormat('D MMMM YYYY') : '-'); ?></td>
        </tr>

        
        <tr class="section-header">
            <td class="col-num">13.</td>
            <td class="col-label" colspan="3">Data Orang Tua / Wali</td>
        </tr>
        <tr class="sub-item">
            <td class="col-num"></td>
            <td class="col-label">a. Nama Ayah Kandung</td>
            <td class="col-colon">:</td>
            <td class="col-value">-</td>
        </tr>
        <tr class="sub-item">
            <td class="col-num"></td>
            <td class="col-label">b. Nama Ibu Kandung</td>
            <td class="col-colon">:</td>
            <td class="col-value">-</td>
        </tr>
        <tr class="sub-item">
            <td class="col-num"></td>
            <td class="col-label">c. Alamat Orang Tua</td>
            <td class="col-colon">:</td>
            <td class="col-value"><?php echo e($school->address ?? '-'); ?></td>
        </tr>
        <tr class="sub-item">
            <td class="col-num"></td>
            <td class="col-label">d. Pekerjaan Ayah</td>
            <td class="col-colon">:</td>
            <td class="col-value">-</td>
        </tr>
        <tr class="sub-item">
            <td class="col-num"></td>
            <td class="col-label">e. Pekerjaan Ibu</td>
            <td class="col-colon">:</td>
            <td class="col-value">-</td>
        </tr>
    </table>

    
    <div class="footer-area">
        <table class="footer-table">
            <tr>
                <td style="width: 42%; vertical-align: middle; text-align: center;">
                    <div class="foto-box">
                        Pas Foto 3 x 4
                    </div>
                </td>
                <td style="width: 58%; vertical-align: top;">
                    <div class="signature-area">
                        <div class="signature-date">
                            Ditetapkan di: <?php echo e($schoolCity); ?><br>
                            Pada tanggal: <?php echo e($reportCard->updated_at
                                ? \Carbon\Carbon::parse($reportCard->updated_at)->locale('id')->isoFormat('D MMMM YYYY')
                                : now()->locale('id')->isoFormat('D MMMM YYYY')); ?>

                        </div>
                        <div>Kepala <?php echo e($school->name ?? 'Sekolah'); ?></div>

                        <?php
                            $signaturePath = null;
                            if (!empty($school->principal_signature) && file_exists(public_path('storage/' . $school->principal_signature))) {
                                $signaturePath = public_path('storage/' . $school->principal_signature);
                            }
                        ?>

                        <?php if($signaturePath): ?>
                            <div style="height: 50px; margin: 4px auto 0;">
                                <img src="<?php echo e($signaturePath); ?>" style="max-height: 50px; max-width: 130px; object-fit: contain;">
                            </div>
                            <span class="signature-name" style="margin-top: 4px;"><?php echo e($school->principal_name ?? '___________________________'); ?></span>
                        <?php else: ?>
                            <span class="signature-name"><?php echo e($school->principal_name ?? '___________________________'); ?></span>
                        <?php endif; ?>

                        <div class="signature-nip">NIP. <?php echo e($school->principal_nip ?? '………………………………'); ?></div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\vraport\resources\views/pdf/biodata.blade.php ENDPATH**/ ?>