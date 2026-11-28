<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sampul Rapor - <?php echo e($reportCard->student->user->name ?? 'Siswa'); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000000;
            margin: 0;
            padding: 0;
        }
        /* ===== SAMBUL STANDALONE PAGE ===== */
        .page-table {
            width: 210mm;
            height: 297mm;
            border-collapse: collapse;
            margin: 0 auto;
        }
        .page-cell {
            vertical-align: middle;
            text-align: center;
            padding: 0;
        }
        /* Outer frame */
        .frame-out {
            width: calc(210mm - 28mm);
            border: 4px solid #000000;
            padding: 3px;
            margin: 0 auto;
        }
        .frame-out td {
            border: 2px solid #000000;
            padding: 16mm 14mm;
            text-align: center;
            vertical-align: middle;
        }

        /* Typography */
        .h-title  { font-size: 18pt; font-weight: bold; letter-spacing: 3px; text-transform: uppercase; margin: 0 0 3px; }
        .h-sub    { font-size: 12pt; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; margin: 0 0 2px; }
        .h-level  { font-size: 13pt; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; margin: 0 0 22px; }
        .npsn     { font-size: 10pt; font-weight: bold; margin: 10px 0 6px; letter-spacing: 0.5px; }
        .dist     { font-size: 10pt; font-weight: bold; margin: 2px 0; letter-spacing: 0.5px; }
        .sch-name { font-size: 16pt; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; margin: 12px 0 4px; }
        .accred   { font-size: 10pt; font-weight: bold; margin: 0 0 6px; letter-spacing: 0.5px; }
        .email-l  { font-size: 9pt; color: #0000ee; text-decoration: underline; margin: 0 0 4px; }
        .addr-l   { font-size: 8.5pt; line-height: 1.4; margin: 0 0 20px; }
        .year-foot{ font-size: 11pt; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; margin-top: 20px; padding-top: 16px; border-top: 1px solid #000; }

        /* Logo images */
        .school-logo{ max-width: 110px; max-height: 110px; object-fit: contain; display: block; margin: 0 auto 20px; }
        .logo-ph    { display: inline-block; width: 100px; height: 100px; border: 2px solid #000; border-radius: 50%; line-height: 100px; font-size: 32pt; font-weight: bold; background: #fff; }

        /* Student info table */
        .info-tab {
            width: 78%;
            margin: 0 auto 10px;
            border: 2px solid #000;
            border-collapse: collapse;
            background: #f5f5f5;
        }
        .info-tab td {
            padding: 6px 10px;
            font-size: 10pt;
            border: 1px solid #000;
            text-align: left;
        }
        .info-tab td.lbl {
            width: 135px;
            font-weight: bold;
            text-align: right;
            padding-right: 12px;
        }
        .info-tab td.val { font-weight: bold; }
        .info-tab tr.even { background: #fff; }
        .info-tab tr.odd  { background: #f0f0f0; }
    </style>
</head>
<body>

<table class="page-table" cellpadding="0" cellspacing="0">
    <tr><td class="page-cell">

        <table class="frame-out" cellpadding="0" cellspacing="0">
            <tr>
                <td>

                    
                    <p class="h-title">LAPORAN</p>
                    <p class="h-sub">HASIL BELAJAR PESERTA DIDIK</p>
                    <p class="h-level">
                        <?php echo e(strtoupper($school->level ?? 'SEKOLAH DASAR NEGERI')); ?>

                        <?php
                            $lv = strtoupper($school->level ?? '');
                            if (str_contains($lv,'SD')) echo '(SD)';
                            elseif (str_contains($lv,'SMP')) echo '(SMP)';
                            elseif (str_contains($lv,'SMK')) echo '(SMK)';
                            elseif (str_contains($lv,'MA')) echo '(MA)';
                            elseif (str_contains($lv,'MTs')) echo '(MTs)';
                            elseif (str_contains($lv,'SLB')) echo '(SLB)';
                        ?>
                    </p>

                    
                    <?php
                        $logoPath = null;
                        if (!empty($school->logo) && file_exists(public_path('storage/' . $school->logo))) {
                            $logoPath = public_path('storage/' . $school->logo);
                        }
                    ?>
                    <?php if($logoPath): ?>
                        <img src="<?php echo e($logoPath); ?>" class="school-logo" alt="Logo Sekolah">
                    <?php else: ?>
                        <div class="logo-ph"><?php echo e(strtoupper(substr($school->name ?? 'S', 0, 1))); ?></div>
                    <?php endif; ?>

                    
                    <p class="npsn">NPSN : <?php echo e($school->npsn ?? '-'); ?></p>

                    
                    <?php
                        $rn = '';
                        if (!empty($school->address)) {
                            preg_match('/(?:Kab|Kota)\.\s*([A-Za-z\s]+)/i', $school->address, $m);
                            if ($m) { $rn = trim($m[1]); }
                            else {
                                foreach (explode(',', $school->address) as $_p) {
                                    $_p = trim($_p);
                                    if (preg_match('/^(Kab|Kota)/i', $_p)) {
                                        $rn = preg_replace('/^(Kab|Kota)\.\s*/i','', $_p);
                                        break;
                                    }
                                }
                            }
                        }
                        $rn = $rn ?: '-'; // sekolah belum lengkapi alamat (F9)
                    ?>
                    <p class="dist">PEMERINTAH <?php echo e(strtoupper($rn)); ?></p>
                    <p class="dist">DINAS PENDIDIKAN <?php echo e(strtoupper($rn)); ?></p>

                    
                    <p class="sch-name"><?php echo e($school->name ?? 'NAMA SEKOLAH'); ?></p>
                    <p class="accred">TERAKREDITASI : <?php echo e($school->accreditation ?? '-'); ?></p>

                    
                    <?php if(!empty($school->email)): ?>
                    <p class="email-l"><?php echo e($school->email); ?></p>
                    <?php endif; ?>

                    
                    <?php if(!empty($school->address)): ?>
                    <p class="addr-l"><?php echo e($school->address); ?></p>
                    <?php endif; ?>

                    
                    <table class="info-tab" cellpadding="0" cellspacing="0">
                        <tr class="odd"><td class="lbl">Nama Peserta Didik</td><td class="val">: <?php echo e(strtoupper($reportCard->student->user->name ?? '-')); ?></td></tr>
                        <tr class="even"><td class="lbl">NIS / NISN</td><td class="val">: <?php echo e($reportCard->student->nis ?? '-'); ?> / <?php echo e($reportCard->student->nisn ?? '-'); ?></td></tr>
                        <tr class="odd"><td class="lbl">Kelas</td><td class="val">: <?php echo e($reportCard->class->name ?? '-'); ?></td></tr>
                        <tr class="even"><td class="lbl">Semester</td><td class="val">: <?php echo e($reportCard->academicYear->semester ?? '-'); ?></td></tr>
                    </table>

                    
                    <p class="year-foot">TAHUN PELAJARAN <?php echo e(strtoupper($reportCard->academicYear->name ?? '2026/2027')); ?></p>

                </td>
            </tr>
        </table>

    </td></tr>
</table>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\vraport\resources\views/pdf/cover.blade.php ENDPATH**/ ?>