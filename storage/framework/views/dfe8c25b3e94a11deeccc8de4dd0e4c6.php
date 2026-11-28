<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bundel Lengkap Rapor - <?php echo e($reportCard->student->user->name ?? '-'); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 15mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            color: #0f172a;
            margin: 0;
            padding: 0;
        }

        .page-break { page-break-after: always; clear: both; }

        /* ===== HALAMAN SAMpUL (COVER) - FORMAL INSTITUSIONAL ===== */
        .cover-wrap { width:100%; min-height:790px; border-collapse:collapse; }
        .cover-wrap td { vertical-align:top; text-align:center; padding:0; }
        .cover-frame { border:4px solid #000000; margin:8mm auto; padding:3px; }
        .cover-frame td { border:2px solid #000000; padding:16mm 14mm; text-align:center; vertical-align:middle; }
        .cover-h-title   { font-size:16pt; font-weight:bold; letter-spacing:3px; text-transform:uppercase; margin:0 0 2px; color:#000; }
        .cover-h-sub     { font-size:11pt; font-weight:bold; letter-spacing:1px; text-transform:uppercase; margin:0 0 2px; color:#000; }
        .cover-h-level   { font-size:12pt; font-weight:bold; letter-spacing:2px; text-transform:uppercase; margin:0 0 18px; color:#000; }
        .cover-logo-img  { max-width:100px; max-height:100px; object-fit:contain; display:block; margin:0 auto 18px; }
        .cover-logo-ph   { display:inline-block; width:90px; height:90px; border:2px solid #000; border-radius:50%; line-height:90px; font-size:28pt; font-weight:bold; color:#000; background:#fff; }
        .cover-npsn      { font-size:10pt; font-weight:bold; margin:10px 0 5px; color:#000; }
        .cover-dist      { font-size:10pt; font-weight:bold; margin:2px 0; color:#000; }
        .cover-sch-name  { font-size:15pt; font-weight:bold; letter-spacing:2px; text-transform:uppercase; margin:12px 0 3px; color:#000; }
        .cover-accred    { font-size:9pt; font-weight:bold; margin:0 0 5px; color:#000; }
        .cover-email     { font-size:8.5pt; color:#0000ee; text-decoration:underline; margin:0 0 3px; }
        .cover-address   { font-size:8pt; line-height:1.4; margin:0 0 18px; color:#000; }
        .cover-st-table  { width:76%; margin:0 auto 10px auto; border:2px solid #000; border-collapse:collapse; background:#f5f5f5; }
        .cover-st-table td { padding:5px 8px; font-size:9.5pt; border:1px solid #000; text-align:left; }
        .cover-st-label  { width:135px; font-weight:bold; text-align:right; padding-right:10px; }
        .cover-st-val    { font-weight:bold; }
        .cover-st-even   { background:#fff; }
        .cover-st-odd    { background:#f0f0f0; }
        .cover-year-foot { font-size:10pt; font-weight:bold; letter-spacing:1px; text-transform:uppercase; margin-top:16px; border-top:1px solid #000; padding-top:8px; color:#000; text-align:center; width:100%; }

        /* ===== HALAMAN BIODATA ===== */
        .bio-title {
            text-align: center; font-size: 13pt; font-weight: bold;
            text-transform: uppercase; letter-spacing: 1.5px;
            margin-bottom: 18px; text-decoration: underline;
        }

        table.bio-table {
            width: 100%; border-collapse: collapse; font-size: 10pt; line-height: 1.4;
        }

        table.bio-table td { padding: 3.5px 2px; vertical-align: top; }

        .bio-num  { width: 24px; }
        .bio-label { width: 195px; }
        .bio-colon  { width: 14px; text-align: center; }

        .sub-item td.bio-label { padding-left: 20px !important; }

        .section-header td {
            font-weight: bold; padding-top: 8px !important;
            padding-bottom: 3px !important; color: #1e3a8a;
        }

        .bio-foto-box {
            width: 73mm; height: 98mm;
            border: 1px dashed #94a3b8; text-align: center;
            vertical-align: middle; font-size: 8.5pt;
            color: #94a3b8; margin: 0 auto;
            line-height: 98mm; background-color: #f8fafc;
        }

        /* ===== RAPOR AKADEMIK ===== */
        .kop-table {
            width: 100%; border-collapse: collapse;
            border-bottom: 2.5px solid #1e3a8a;
            padding-bottom: 5px; margin-bottom: 9px;
        }

        .kop-logo-cell { width: 62px; text-align: left; vertical-align: middle; padding-right: 8px; }
        .kop-text-cell  { text-align: center; vertical-align: middle; }

        .kop-title   { font-size: 12.5pt; font-weight: bold; color: #1e3a8a; margin: 0; text-transform: uppercase; }
        .kop-subtitle { font-size: 10pt;  font-weight: bold; color: #1f2937; margin: 1px 0; text-transform: uppercase; }
        .kop-info     { font-size: 7.5pt; color: #4b5563; margin: 1px 0 0; }

        .identitas-table {
            width: 100%; border-collapse: collapse;
            background-color: #f8fafc; border: 1px solid #cbd5e1;
            margin-bottom: 9px; font-size: 8.5pt;
        }

        .identitas-table td { padding: 3px 5px; vertical-align: top; border: none; }
        .id-label       { color: #475569; font-weight: bold; width: 100px; }
        .id-colon       { width: 10px; text-align: center; }
        .id-value       { color: #0f172a; }

        .section-heading {
            font-size: 9pt; font-weight: bold; color: #1e3a8a;
            text-transform: uppercase; letter-spacing: 0.5px;
            margin: 8px 0 3px 0; border-bottom: 1.5px solid #1e3a8a;
            padding-bottom: 2px;
        }

        table.data-table {
            width: 100%; border-collapse: collapse;
            font-size: 8pt; margin-bottom: 7px;
        }

        table.data-table th {
            background-color: #1e3a8a; color: #fff;
            font-weight: bold; padding: 4px 5px;
            border: 1px solid #1e3a8a; text-align: left;
            text-transform: uppercase; font-size: 7.5pt;
        }

        table.data-table td {
            padding: 3.5px 5px; border: 1px solid #94a3b8; vertical-align: top;
        }

        table.data-table tr:nth-child(even) { background-color: #f0f4ff; }

        .note-box {
            background-color: #fefce8; border: 1px solid #fef08a;
            padding: 5px 8px; margin-bottom: 7px; font-size: 8pt;
        }

        .decision-box {
            background-color: #f0fdf4; border: 1.5px solid #86efac;
            padding: 6px 10px; margin-bottom: 7px;
            font-size: 8.5pt; font-weight: bold; color: #166534;
        }

        .ttd-table {
            width: 100%; border-collapse: collapse; margin-top: 9px;
        }

        .ttd-table td {
            width: 33.33%; text-align: center; vertical-align: top;
            font-size: 8pt; padding: 0 3px;
        }

        .ttd-name {
            font-weight: bold; text-decoration: underline; margin-top: 40px; display: block;
        }

        .qr-wrapper {
            margin-top: 7px; padding: 4px 8px;
            background-color: #f8fafc; border: 1px solid #e2e8f0;
        }

        /* Cegah potongan halaman di tabel */
        table.data-table, .identitas-table, .ttd-table { page-break-inside: avoid; }
        table.data-table tr { page-break-inside: avoid; }
    </style>
</head>
<body>

    <?php
        $student     = $reportCard->student;
        $user        = $student->user;
        $birthDate   = $student->birth_date
            ? \Carbon\Carbon::parse($student->birth_date)->locale('id')->isoFormat('D MMMM YYYY')
            : '-';
        $schoolCity  = '-'; // sekolah belum lengkapi alamat (F9)
        if (!empty($school->address)) {
            $parts      = explode(',', $school->address);
            $schoolCity = trim(end($parts));
            if (strlen($schoolCity) > 20 || empty(trim($schoolCity))) { $schoolCity = 'Kota'; }
        }
        $logoPath = null;
        if (!empty($school->logo) && file_exists(public_path('storage/' . $school->logo))) {
            $logoPath = public_path('storage/' . $school->logo);
        }
        $gradeLevel      = (int) ($reportCard->class?->grade_level ?? 10);
        $isSecondSemester = str_contains(strtolower($reportCard->academicYear?->semester ?? ''), 'genap')
                         || str_contains(strtolower($reportCard->academicYear?->semester ?? ''), '2');
    ?>

    
    
    
    <table class="cover-wrap" cellpadding="0" cellspacing="0">
        <tr><td>
            <table class="cover-frame" cellpadding="0" cellspacing="0">
                <tr><td>
                    <h1 class="cover-h-title">LAPORAN</h1>
                    <p class="cover-h-sub">HASIL BELAJAR PESERTA DIDIK</p>
                    <p class="cover-h-level"><?php echo e(strtoupper($school->level ?? 'SEKOLAH DASAR NEGERI')); ?><?php $lu=strtoupper($school->level??''); if(str_contains($lu,'SD'))echo'(SD)'; elseif(str_contains($lu,'SMP'))echo'(SMP)'; elseif(str_contains($lu,'SMK'))echo'(SMK)'; ?></p>

                    <div style="margin:0 0 18px 0;">
                        <?php if($logoPath): ?>
                            <img src="<?php echo e($logoPath); ?>" class="cover-logo-img" alt="Logo">
                        <?php else: ?>
                            <div class="cover-logo-ph"><?php echo e(strtoupper(substr($school->name ?? 'S', 0, 1))); ?></div>
                        <?php endif; ?>
                    </div>

                    <p class="cover-npsn">NPSN : <?php echo e($school->npsn ?? '-'); ?></p>

                    <?php
                        $regencyName = '';
                        if (!empty($school->address)) {
                            preg_match('/(?:Kab|Kota)\.\s*([A-Za-z\s]+)/i', $school->address, $m);
                            if ($m) { $regencyName = trim($m[1]); }
                            else {
                                $parts = explode(',', $school->address);
                                foreach ($parts as $p) {
                                    $p = trim($p);
                                    if (preg_match('/^(Kab|Kota)/i', $p)) { $regencyName = preg_replace('/^(Kab|Kota)\.\s*/i','', $p); break; }
                                }
                            }
                        }
                        $rn = $regencyName ?: '-'; // sekolah belum lengkapi alamat (F9)
                    ?>
                    <p class="cover-dist">PEMERINTAH <?php echo e(strtoupper($rn)); ?></p>
                    <p class="cover-dist">DINAS PENDIDIKAN <?php echo e(strtoupper($rn)); ?></p>

                    <h2 class="cover-sch-name"><?php echo e($school->name ?? 'NAMA SEKOLAH'); ?></h2>
                    <p class="cover-accred">TERAKREDITASI : <?php echo e($school->accreditation ?? '-'); ?></p>
                    <?php if(!empty($school->email)): ?><p class="cover-email"><?php echo e($school->email); ?></p><?php endif; ?>
                    <?php if(!empty($school->address)): ?><p class="cover-address"><?php echo e($school->address); ?></p><?php endif; ?>

                    <table class="cover-st-table" cellpadding="0" cellspacing="0">
                        <tr class="cover-st-even"><td class="cover-st-label">Nama Peserta Didik</td><td class="cover-st-val">: <?php echo e(strtoupper($user->name ?? '-')); ?></td></tr>
                        <tr class="cover-st-odd"><td class="cover-st-label">NIS / NISN</td><td class="cover-st-val">: <?php echo e($student->nis ?? '-'); ?> / <?php echo e($student->nisn ?? '-'); ?></td></tr>
                        <tr class="cover-st-even"><td class="cover-st-label">Kelas</td><td class="cover-st-val">: <?php echo e($reportCard->class->name ?? '-'); ?></td></tr>
                        <tr class="cover-st-odd"><td class="cover-st-label">Semester</td><td class="cover-st-val">: <?php echo e($reportCard->academicYear->semester ?? '-'); ?></td></tr>
                    </table>

                    <div class="cover-year-foot">TAHUN PELAJARAN <?php echo e(strtoupper($reportCard->academicYear->name ?? '2026/2027')); ?></div>

                </td></tr>
            </table>
        </td></tr>
    </table>

    <div class="page-break"></div>

    
    
    
    <div class="bio-title">KETERANGAN TENTANG DIRI PESERTA DIDIK</div>

    <table class="bio-table">
        <tr><td class="bio-num">1.</td><td class="bio-label">Nama Lengkap Peserta Didik</td><td class="bio-colon">:</td><td><strong><?php echo e(strtoupper($user->name ?? '-')); ?></strong></td></tr>
        <tr><td class="bio-num">2.</td><td class="bio-label">Nomor Induk Siswa (NIS)</td><td class="bio-colon">:</td><td><?php echo e($student->nis ?? '-'); ?></td></tr>
        <tr><td class="bio-num">3.</td><td class="bio-label">Nomor Induk Siswa Nasional (NISN)</td><td class="bio-colon">:</td><td><?php echo e($student->nisn ?? '-'); ?></td></tr>
        <tr><td class="bio-num">4.</td><td class="bio-label">Tempat, Tanggal Lahir</td><td class="bio-colon">:</td><td><?php echo e($birthDate); ?></td></tr>
        <tr><td class="bio-num">5.</td><td class="bio-label">Jenis Kelamin</td><td class="bio-colon">:</td><td><?php echo e($student->gender === 'L' ? 'Laki-laki' : 'Perempuan'); ?></td></tr>
        <tr><td class="bio-num">6.</td><td class="bio-label">Agama</td><td class="bio-colon">:</td><td><?php echo e($student->religion ?? '-'); ?></td></tr>
        <tr><td class="bio-num">7.</td><td class="bio-label">Status dalam Keluarga</td><td class="bio-colon">:</td><td><?php echo e($student->family_status ?? '-'); ?></td></tr>
        <tr><td class="bio-num">8.</td><td class="bio-label">Anak Ke-</td><td class="bio-colon">:</td><td><?php echo e($student->birth_order ?? '-'); ?></td></tr>
        <tr><td class="bio-num">9.</td><td class="bio-label">Alamat Peserta Didik</td><td class="bio-colon">:</td><td><?php echo e($school->address ?? '-'); ?></td></tr>
        <tr><td class="bio-num">10.</td><td class="bio-label">Nomor Telepon Rumah / HP</td><td class="bio-colon">:</td><td><?php echo e($school->phone ?? '-'); ?></td></tr>
        <tr><td class="bio-num">11.</td><td class="bio-label">Sekolah Asal (SMP / MTs)</td><td class="bio-colon">:</td><td><?php echo e($student->previous_school ?? '-'); ?></td></tr>
        <tr><td class="bio-num">12.</td><td class="bio-label">Diterima di Sekolah Ini</td><td class="bio-colon">:</td><td></td></tr>
        <tr class="sub-item"><td class="bio-num"></td><td class="bio-label">a. Di Kelas</td><td class="bio-colon">:</td><td><?php echo e($reportCard->class->name ?? '-'); ?></td></tr>
        <tr class="sub-item"><td class="bio-num"></td><td class="bio-label">b. Pada Tanggal</td><td class="bio-colon">:</td><td><?php echo e($reportCard->created_at ? \Carbon\Carbon::parse($reportCard->created_at)->locale('id')->isoFormat('D MMMM YYYY') : '-'); ?></td></tr>

        <tr class="section-header"><td class="bio-num">13.</td><td class="bio-label" colspan="3">Data Orang Tua / Wali</td></tr>
        <tr class="sub-item"><td class="bio-num"></td><td class="bio-label">a. Nama Ayah Kandung</td><td class="bio-colon">:</td><td>-</td></tr>
        <tr class="sub-item"><td class="bio-num"></td><td class="bio-label">b. Nama Ibu Kandung</td><td class="bio-colon">:</td><td>-</td></tr>
        <tr class="sub-item"><td class="bio-num"></td><td class="bio-label">c. Alamat Orang Tua</td><td class="bio-colon">:</td><td><?php echo e($school->address ?? '-'); ?></td></tr>
        <tr class="sub-item"><td class="bio-num"></td><td class="bio-label">d. Pekerjaan Ayah</td><td class="bio-colon">:</td><td>-</td></tr>
        <tr class="sub-item"><td class="bio-num"></td><td class="bio-label">e. Pekerjaan Ibu</td><td class="bio-colon">:</td><td>-</td></tr>
    </table>

    <table style="width:100%; border-collapse:collapse; margin-top:20px;">
        <tr>
            <td style="width:42%; vertical-align:middle; text-align:center;">
                <div class="bio-foto-box">Pas Foto 3 x 4</div>
            </td>
            <td style="width:58%; vertical-align:top; text-align:center; font-size:10pt;">
                <div>Ditetapkan di: <?php echo e($schoolCity); ?><br>Pada tanggal: <?php echo e($reportCard->updated_at ? \Carbon\Carbon::parse($reportCard->updated_at)->locale('id')->isoFormat('D MMMM YYYY') : now()->locale('id')->isoFormat('D MMMM YYYY')); ?></div>
                <div style="margin-top:4px;">Kepala <?php echo e($school->name ?? 'Sekolah'); ?></div>
                <?php
                    $signaturePath = null;
                    if (!empty($school->principal_signature) && file_exists(public_path('storage/' . $school->principal_signature))) {
                        $signaturePath = public_path('storage/' . $school->principal_signature);
                    }
                ?>
                <?php if($signaturePath): ?>
                    <div style="height:46px; margin:4px auto 0;"><img src="<?php echo e($signaturePath); ?>" style="max-height:46px; max-width:120px; object-fit:contain;"></div>
                    <span style="font-weight:bold; text-decoration:underline; margin-top:2px; display:block;"><?php echo e($school->principal_name ?? '___________________________'); ?></span>
                <?php else: ?>
                    <span style="font-weight:bold; text-decoration:underline; margin-top:46px; display:block;"><?php echo e($school->principal_name ?? '___________________________'); ?></span>
                <?php endif; ?>
                <div style="font-size:9pt; color:#475569; margin-top:2px;">NIP. <?php echo e($school->principal_nip ?? '………………………………'); ?></div>
            </td>
        </tr>
    </table>

    <div class="page-break"></div>

    
    
    
    <table class="kop-table">
        <tr>
            <?php if($logoPath): ?>
                <td class="kop-logo-cell"><img src="<?php echo e($logoPath); ?>" style="max-height:58px; max-width:58px; object-fit:contain;"></td>
            <?php endif; ?>
            <td class="kop-text-cell">
                <h1 class="kop-title"><?php echo e(strtoupper($school->name ?? 'LEMBAGA PENDIDIKAN')); ?></h1>
                <h2 class="kop-subtitle">LAPORAN HASIL BELAJAR PESERTA DIDIK (RAPOR)</h2>
                <p class="kop-info">
                    <?php if(!empty($school->npsn)): ?><strong>NPSN:</strong> <?php echo e($school->npsn); ?> &bull; <?php endif; ?>
                    <?php if(!empty($school->address)): ?><?php echo e($school->address); ?> &bull; <?php endif; ?>
                    <?php if(!empty($school->phone)): ?>Telp: <?php echo e($school->phone); ?> <?php endif; ?>
                </p>
            </td>
            <?php if($logoPath): ?>
                <td style="width:60px;"></td>
            <?php endif; ?>
        </tr>
    </table>

    <table class="identitas-table">
        <tr>
            <td class="id-label">Nama Siswa</td><td class="id-colon">:</td>
            <td class="id-value"><strong><?php echo e(strtoupper($user->name ?? '-')); ?></strong></td>
            <td class="id-label" style="padding-left:12px;">Kelas / Fase</td><td class="id-colon">:</td>
            <td class="id-value"><?php echo e($reportCard->class->name ?? '-'); ?> (Tingkat <?php echo e($gradeLevel); ?>)</td>
        </tr>
        <tr>
            <td class="id-label">NIS / NISN</td><td class="id-colon">:</td>
            <td class="id-value"><?php echo e($student->nis ?? '-'); ?> / <?php echo e($student->nisn ?? '-'); ?></td>
            <td class="id-label" style="padding-left:12px;">Semester</td><td class="id-colon">:</td>
            <td class="id-value"><?php echo e($reportCard->academicYear->semester ?? '-'); ?></td>
        </tr>
        <tr>
            <td class="id-label">Wali Kelas</td><td class="id-colon">:</td>
            <td class="id-value"><?php echo e($reportCard->class->homeroomTeacher->name ?? '-'); ?></td>
            <td class="id-label" style="padding-left:12px;">Tahun Ajaran</td><td class="id-colon">:</td>
            <td class="id-value"><?php echo e($reportCard->academicYear->name ?? '-'); ?></td>
        </tr>
    </table>

    <div class="section-heading">A. Capaian Hasil Belajar (Nilai Akademik)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:22px; text-align:center;">No</th>
                <th style="width:165px;">Mata Pelajaran</th>
                <th style="width:48px; text-align:center;">Nilai</th>
                <th style="width:42px; text-align:center;">Predikat</th>
                <th>Capaian Kompetensi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $subjectScores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $subj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $numScore = is_numeric(str_replace(',', '.', $subj['final_score'])) ? (float)str_replace(',', '.', $subj['final_score']) : null;
                    $predicate = '-';
                    if ($numScore !== null) {
                        if ($numScore >= 85) $predicate = 'A';
                        elseif ($numScore >= 75) $predicate = 'B';
                        elseif ($numScore >= 65) $predicate = 'C';
                        else $predicate = 'D';
                    }
                    $catClass = match(true) {
                        $subj['category'] === 'wajib' => 'wajib',
                        $subj['category'] === 'muatan_lokal' => 'lokal',
                        default => 'pilihan',
                    };
                ?>
                <tr>
                    <td style="text-align:center;"><?php echo e($index + 1); ?></td>
                    <td><strong><?php echo e($subj['name']); ?></strong>
                        <div style="font-size:6.5pt; color:#64748b; margin-top:1px;">
                            <span style="display:inline-block; font-size:6.5pt; font-weight:bold; padding:1px 4px; border-radius:2px;
                                background-color:<?php echo e($catClass==='wajib'?'#dbeafe':($catClass==='lokal'?'#fce7f3':'#d1fae5')); ?>;
                                color:<?php echo e($catClass==='wajib'?'#1e40af':($catClass==='lokal'?'#9d174d':'#065f46')); ?>">
                                <?php echo e(ucfirst(str_replace('_', ' ', $subj['category'] ?? 'wajib'))); ?>

                            </span>
                        </div>
                    </td>
                    <td style="text-align:center; font-weight:bold; font-size:9pt;"><?php echo e($subj['final_score']); ?></td>
                    <td style="text-align:center; font-weight:bold; font-size:9pt; color:<?php echo e($predicate==='A'?'#16a34a':($predicate==='B'?'#2563eb':($predicate==='C'?'#d97706':'#dc2626'))); ?>"><?php echo e($predicate); ?></td>
                    <td style="font-size:7.5pt; color:#334155; line-height:1.25;"><?php echo e($subj['narrative'] ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" style="text-align:center; color:#94a3b8; padding:10px;">Belum ada data nilai mata pelajaran untuk semester ini.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="section-heading">B. Kegiatan Ekstrakurikuler</div>
    <table class="data-table">
        <thead><tr><th style="width:22px; text-align:center;">No</th><th style="width:190px;">Kegiatan Ekstrakurikuler</th><th style="width:85px; text-align:center;">Predikat</th><th>Keterangan / Capaian</th></tr></thead>
        <tbody>
            <?php
                $ekskulList = $extracurriculars ?? [
                    ['name' => 'Praja Muda Karana (Pramuka)', 'predicate' => 'A (Sangat Baik)', 'notes' => 'Aktif, disiplin, berdedikasi tinggi, dan menunjukkan jiwa kepemimpinan serta kemandirian yang unggul.'],
                    ['name' => 'Palang Merah Remaja (PMR / UKS)', 'predicate' => 'B (Baik)',        'notes' => 'Memiliki kepedulian sosial tinggi dan tanggap dalam memberikan pertolongan pertama pada teman.'],
                ];
            ?>
            <?php $__currentLoopData = $ekskulList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eIdx => $ekskul): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="text-align:center;"><?php echo e($eIdx + 1); ?></td>
                    <td><strong><?php echo e($ekskul['name']); ?></strong></td>
                    <td style="text-align:center; font-weight:bold; color:#166534;"><?php echo e($ekskul['predicate']); ?></td>
                    <td style="font-size:7.5pt; color:#334155;"><?php echo e($ekskul['notes'] ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <?php if(!empty($achievements)): ?>
    <div class="section-heading">C. Prestasi yang Diraih</div>
    <table class="data-table">
        <thead><tr><th style="width:22px; text-align:center;">No</th><th style="width:200px;">Jenis Prestasi / Kejuaraan</th><th style="width:90px; text-align:center;">Bidang</th><th>Keterangan / Tingkat</th></tr></thead>
        <tbody>
            <?php $__currentLoopData = $achievements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pIdx => $pres): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="text-align:center;"><?php echo e($pIdx + 1); ?></td>
                    <td><strong><?php echo e($pres['name']); ?></strong></td>
                    <td style="text-align:center; font-weight:bold; color:#1e40af;"><?php echo e($pres['category'] ?? 'Akademik'); ?></td>
                    <td style="font-size:7.5pt; color:#334155;"><?php echo e($pres['notes'] ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php endif; ?>

    <div class="section-heading"><?php echo e(!empty($achievements) ? 'D' : 'C'); ?>. Ketidakhadiran & Catatan Perkembangan</div>
    <table style="width:100%; border-collapse:collapse; margin-bottom:6px;" class="data-table">
        <tr>
            <td style="width:44%; vertical-align:top; padding-right:6px; border:none;">
                <table class="data-table" style="margin-bottom:0;">
                    <thead><tr><th colspan="2" style="text-align:center;">Rekapitulasi Kehadiran</th></tr></thead>
                    <tbody>
                        <tr><td>Sakit (S)</td><td style="width:55px; text-align:center; font-weight:bold;"><?php echo e($attendanceData['sick'] ?? 0); ?> hari</td></tr>
                        <tr><td>Izin (I)</td><td style="width:55px; text-align:center; font-weight:bold;"><?php echo e($attendanceData['permission'] ?? 0); ?> hari</td></tr>
                        <tr><td>Tanpa Keterangan (A)</td><td style="width:55px; text-align:center; font-weight:bold;"><?php echo e($attendanceData['alpha'] ?? 0); ?> hari</td></tr>
                    </tbody>
                </table>
            </td>
            <td style="width:56%; vertical-align:top; border:none;">
                <div class="note-box" style="height:58px; box-sizing:border-box;">
                    <div style="font-weight:bold; color:#854d0e; font-size:8pt; margin-bottom:2px;">Catatan Wali Kelas:</div>
                    <div style="color:#1f2937; font-style:italic; font-size:8pt; line-height:1.3;">
                        "<?php echo e($reportCard->notes_homeroom ?: 'Pertahankan semangat belajar, tingkatkan kedisiplinan dan terus gali potensi diri untuk meraih prestasi terbaik.'); ?>"
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <?php if(!empty($promotionDecision)): ?>
        <div class="decision-box"><?php echo $promotionDecision; ?></div>
    <?php endif; ?>

    <table class="ttd-table">
        <tr>
            <td>
                <div style="color:#334155; font-size:8pt; margin-bottom:40px; line-height:1.3;">Mengetahui,<br>Orang Tua / Wali Siswa</div>
                <span class="ttd-name">___________________________</span>
            </td>
            <td>
                <div style="color:#334155; font-size:8pt; margin-bottom:40px; line-height:1.3;">
                    Wali Kelas<br><?php echo e($reportCard->class->name ?? '-'); ?>

                </div>
                <?php
                    $teacherSigPath = null;
                    $teacherSig = $reportCard->class?->homeroomTeacher?->signature;
                    if (!empty($teacherSig) && file_exists(public_path('storage/' . $teacherSig))) {
                        $teacherSigPath = public_path('storage/' . $teacherSig);
                    }
                ?>
                <?php if($teacherSigPath): ?>
                    <div style="height:38px; margin:2px auto 0; text-align:center;"><img src="<?php echo e($teacherSigPath); ?>" style="max-height:38px; max-width:105px; object-fit:contain;"></div>
                    <span class="ttd-name" style="margin-top:2px;"><?php echo e($reportCard->class->homeroomTeacher->name ?? '___________________________'); ?></span>
                <?php else: ?>
                    <span class="ttd-name"><?php echo e($reportCard->class->homeroomTeacher->name ?? '___________________________'); ?></span>
                <?php endif; ?>
                <div style="font-size:7pt; color:#64748b;">NIP. <?php echo e($reportCard->class->homeroomTeacher->nip ?? '………………………………'); ?></div>
            </td>
            <td>
                <?php
                    $titimangsaDate = $reportCard->academicYear?->report_date
                        ? \Carbon\Carbon::parse($reportCard->academicYear->report_date)->locale('id')->isoFormat('D MMMM YYYY')
                        : ($reportCard->updated_at ? \Carbon\Carbon::parse($reportCard->updated_at)->locale('id')->isoFormat('D MMMM YYYY') : now()->locale('id')->isoFormat('D MMMM YYYY'));
                    $sigPath = null;
                    if (!empty($school->principal_signature) && file_exists(public_path('storage/' . $school->principal_signature))) {
                        $sigPath = public_path('storage/' . $school->principal_signature);
                    }
                ?>
                <div style="color:#334155; font-size:8pt; margin-bottom:40px; line-height:1.3;">
                    <?php echo e($schoolCity); ?>, <?php echo e($titimangsaDate); ?><br>Kepala Sekolah
                </div>
                <?php if($sigPath): ?>
                    <div style="height:38px; margin:2px auto 0; text-align:center;"><img src="<?php echo e($sigPath); ?>" style="max-height:38px; max-width:105px; object-fit:contain;"></div>
                    <span class="ttd-name" style="margin-top:2px;"><?php echo e($school->principal_name ?? '___________________________'); ?></span>
                <?php else: ?>
                    <span class="ttd-name"><?php echo e($school->principal_name ?? '___________________________'); ?></span>
                <?php endif; ?>
                <div style="font-size:7pt; color:#64748b;">NIP. <?php echo e($school->principal_nip ?? '………………………………'); ?></div>
            </td>
        </tr>
    </table>

    <div class="qr-wrapper">
        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <td style="vertical-align:middle; font-size:7pt; color:#475569;">
                    <strong style="color:#1e3a8a;">LEMBAR DOKUMEN ELEKTRONIK RESMI</strong> &bull; <?php echo e($school->name ?? 'Satuan Pendidikan'); ?><br>
                    Verifikasi keabsahan di: <u><?php echo e($qrCodeUrl); ?></u> &bull; Hash: <span style="font-family:monospace; color:#1e3a8a;"><?php echo e($reportCard->qr_hash_token); ?></span>
                </td>
                <td style="width:75px; text-align:right; vertical-align:middle;">
                    <div style="display:inline-block; border:1px solid #1e3a8a; padding:2px 5px; background:white; text-align:center; font-size:5.5pt; font-weight:bold; color:#1e3a8a;">VERIFIKASI RESMI</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\vraport\resources\views/pdf/bundle.blade.php ENDPATH**/ ?>