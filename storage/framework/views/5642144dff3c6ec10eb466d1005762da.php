<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor P5 - <?php echo e($student->user->name ?? '-'); ?> | <?php echo e($school->name ?? 'E-Rapor'); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 13mm 15mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 9pt;
            color: #111827;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }

        /* ===== KOP SEKOLAH ===== */
        .kop-table {
            width: 100%; border-collapse: collapse;
            border-bottom: 2.5px solid #1e3a8a;
            padding-bottom: 5px; margin-bottom: 9px;
        }

        .kop-logo-cell { width: 62px; text-align: left; vertical-align: middle; padding-right: 8px; }
        .kop-text-cell  { text-align: center; vertical-align: middle; }

        .kop-title   { font-size: 12.5pt; font-weight: bold; color: #1e3a8a; margin: 0; text-transform: uppercase; }
        .kop-subtitle { font-size: 10pt;  font-weight: bold; color: #1f2937; margin: 1px 0; text-transform: uppercase; }
        .kop-info     { font-size: 7.5pt; color: #4b5563; margin: 1px 0 0; line-height: 1.25; }

        /* ===== HEADER DOKUMEN ===== */
        .doc-header { text-align: center; margin-bottom: 9px; }
        .doc-title  { font-size: 10.5pt; font-weight: bold; color: #1e3a8a; text-transform: uppercase; letter-spacing: 0.5px; margin: 0; }
        .doc-subtitle { font-size: 8pt; color: #475569; margin-top: 1px; font-weight: bold; }

        /* ===== IDENTITAS SISWA ===== */
        .identitas-table {
            width: 100%; border-collapse: collapse;
            background-color: #f8fafc; border: 1px solid #cbd5e1;
            margin-bottom: 9px; font-size: 8.5pt;
        }

        .identitas-table td { padding: 3px 5px; vertical-align: top; border: none; }
        .id-label    { color: #475569; font-weight: bold; width: 110px; }
        .id-colon    { width: 8px; text-align: center; }
        .id-value    { color: #0f172a; }

        /* ===== BOX DESKRIPSI PROJEK ===== */
        .project-box {
            border: 1px solid #cbd5e1; background-color: #f1f5f9;
            padding: 7px 10px; border-radius: 4px;
            margin-bottom: 9px; font-size: 8.5pt;
        }

        .project-title { font-size: 9pt; font-weight: bold; color: #1e3a8a; margin-bottom: 2px; }
        .project-desc  { font-size: 8pt; color: #334155; line-height: 1.3; margin-top: 2px; }

        /* ===== TABEL RUBRIK PENILAIAN ===== */
        .rubrik-table {
            width: 100%; border-collapse: collapse;
            margin-bottom: 9px; font-size: 8pt;
        }

        .rubrik-table th, .rubrik-table td {
            border: 1px solid #64748b; padding: 4px 5px;
        }

        .rubrik-table th {
            background-color: #e2e8f0; color: #1e293b;
            font-weight: bold; text-align: center; vertical-align: middle;
        }

        .rubrik-table td.dimensi-text { vertical-align: top; line-height: 1.3; }
        .rubrik-table td.check-col {
            text-align: center; vertical-align: middle;
            font-size: 11pt; font-weight: bold; color: #1e3a8a; width: 30px;
        }

        /* ===== KETERANGAN PREDIKAT ===== */
        .legend-box {
            border: 1px dashed #cbd5e1; background-color: #f8fafc;
            padding: 5px 8px; margin-bottom: 9px;
            font-size: 7.5pt; color: #475569; line-height: 1.3;
        }

        /* ===== CATATAN PROSES ===== */
        .notes-box {
            border: 1px solid #cbd5e1; padding: 7px 10px;
            border-radius: 4px; margin-bottom: 10px;
            background-color: #fafafa;
        }

        .notes-heading { font-size: 8.5pt; font-weight: bold; color: #1e3a8a; margin-bottom: 3px; }
        .notes-content { font-size: 8pt; color: #1e293b; line-height: 1.35; font-style: italic; }

        /* ===== TANDA TANGAN ===== */
        .ttd-table {
            width: 100%; border-collapse: collapse; margin-top: 9px; font-size: 8pt;
        }

        .ttd-table td {
            width: 33.33%; text-align: center; vertical-align: top; padding: 0 3px;
        }

        .ttd-title {
            color: #475569; font-size: 8pt; margin-bottom: 42px; line-height: 1.25;
        }

        .ttd-name {
            font-weight: bold; color: #0f172a;
            border-bottom: 1px solid #64748b;
            display: inline-block; padding-bottom: 1px; font-size: 8.5pt;
        }

        .ttd-nip { font-size: 7.5pt; color: #475569; margin-top: 2px; }

        .qr-wrapper {
            margin-top: 8px; padding-top: 5px;
            border-top: 1px solid #e2e8f0;
            font-size: 7pt; color: #64748b; text-align: center;
        }

        /* Cegah potongan halaman */
        .rubrik-table, .ttd-table, .identitas-table { page-break-inside: avoid; }
        .rubrik-table tr { page-break-inside: avoid; }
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
            $parts      = explode(',', $school->address);
            $schoolCity = trim(end($parts));
            if (strlen($schoolCity) > 20 || empty(trim($schoolCity))) { $schoolCity = 'Kota'; }
        }
    ?>

    
    <table class="kop-table">
        <tr>
            <?php if($logoPath): ?>
                <td class="kop-logo-cell">
                    <img src="<?php echo e($logoPath); ?>" style="max-height:58px; max-width:58px; object-fit:contain;">
                </td>
            <?php endif; ?>
            <td class="kop-text-cell">
                <div class="kop-title"><?php echo e($school->name ?? 'LEMBAGA PENDIDIKAN'); ?></div>
                <div class="kop-subtitle">RAPOR PROJEK PENGUATAN PROFIL PELAJAR PANCASILA</div>
                <div class="kop-info">
                    NPSN: <?php echo e($school->npsn ?? '-'); ?> &bull; <?php echo e($school->address ?? 'Alamat Lembaga Pendidikan'); ?><br>
                    Email: <?php echo e($school->email ?? '-'); ?> &bull; Website: <?php echo e($school->website ?? '-'); ?>

                </div>
            </td>
        </tr>
    </table>

    
    <div class="doc-header">
        <h2 class="doc-title">CAPAIAN PROJEK PROFIL PELAJAR PANCASILA (P5)</h2>
        <div class="doc-subtitle">Kurikulum Merdeka &mdash; Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi</div>
    </div>

    
    <table class="identitas-table">
        <tr>
            <td class="id-label">Nama Peserta Didik</td>
            <td class="id-colon">:</td>
            <td class="id-value"><b><?php echo e(strtoupper($student->user->name ?? '-')); ?></b></td>
            <td class="id-label">Kelas / Rombel</td>
            <td class="id-colon">:</td>
            <td class="id-value"><b><?php echo e($class->name ?? '-'); ?></b></td>
        </tr>
        <tr>
            <td class="id-label">NIS / NISN</td>
            <td class="id-colon">:</td>
            <td class="id-value"><?php echo e($student->nis ?? '-'); ?> / <?php echo e($student->nisn ?? '-'); ?></td>
            <td class="id-label">Fase Capaian</td>
            <td class="id-colon">:</td>
            <td class="id-value"><b><?php echo e($phase); ?></b> (Tingkat <?php echo e($class->grade_level ?? 10); ?>)</td>
        </tr>
        <tr>
            <td class="id-label">Nama Sekolah</td>
            <td class="id-colon">:</td>
            <td class="id-value"><?php echo e($school->name ?? '-'); ?></td>
            <td class="id-label">Semester / Tahun</td>
            <td class="id-colon">:</td>
            <td class="id-value"><?php echo e($academicYear->semester ?? '-'); ?> / <?php echo e($academicYear->name ?? '-'); ?></td>
        </tr>
    </table>

    
    <div class="project-box">
        <div class="project-title">
            Tema: <?php echo e($project->theme); ?> &mdash; <?php echo e($project->title); ?>

        </div>
        <div class="project-desc">
            <b>Gambaran Projek:</b> <?php echo e($project->description ?: 'Projek penguatan profil pelajar Pancasila ini bertujuan melatih kemandirian, nalar kritis, dan gotong royong peserta didik dalam memecahkan permasalahan nyata di lingkungan sekitar.'); ?>

        </div>
    </div>

    
    <table class="rubrik-table">
        <thead>
            <tr>
                <th style="width:24px;">No</th>
                <th>Dimensi, Elemen & Sub-Elemen yang Dinilai</th>
                <th style="width:30px;" title="Mulai Berkembang">MB</th>
                <th style="width:30px;" title="Sedang Berkembang">SB</th>
                <th style="width:30px;" title="Berkembang Sesuai Harapan">BSH</th>
                <th style="width:30px;" title="Sangat Berkembang">SAB</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $targets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $target): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $predicate = $target->scores->first()?->predicate ?? null;
                ?>
                <tr>
                    <td style="text-align:center; vertical-align:top; font-weight:bold;"><?php echo e($index + 1); ?></td>
                    <td class="dimensi-text">
                        <strong style="color:#1e3a8a;"><?php echo e($target->dimension); ?></strong>
                        <?php if($target->element): ?>
                            <span style="color:#64748b;"> &bull; <?php echo e($target->element); ?></span>
                        <?php endif; ?>
                        <div style="font-size:7.5pt; color:#334155; margin-top:2px;"><?php echo e($target->sub_element); ?></div>
                    </td>
                    <td class="check-col"><?php echo $predicate === 'MB' ? '&#10003;' : '&nbsp;'; ?></td>
                    <td class="check-col"><?php echo $predicate === 'SB' ? '&#10003;' : '&nbsp;'; ?></td>
                    <td class="check-col"><?php echo $predicate === 'BSH' ? '&#10003;' : '&nbsp;'; ?></td>
                    <td class="check-col"><?php echo $predicate === 'SAB' ? '&#10003;' : '&nbsp;'; ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" style="text-align:center; color:#94a3b8; padding:12px;">
                        Belum ada target sub-elemen capaian yang ditetapkan pada projek ini.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    
    <div class="legend-box">
        <b>Keterangan Capaian Fase:</b><br>
        &bull; <b>MB (Mulai Berkembang):</b> Peserta didik mulai mengembangkan kemampuan namun masih memerlukan pendampingan aktif guru.<br>
        &bull; <b>SB (Sedang Berkembang):</b> Peserta didik telah mengembangkan kemampuan namun belum konsisten.<br>
        &bull; <b>BSH (Berkembang Sesuai Harapan):</b> Peserta didik telah mengembangkan kemampuan secara mandiri dan konsisten sesuai capaian fase.<br>
        &bull; <b>SAB (Sangat Berkembang):</b> Peserta didik telah mengembangkan kemampuan melampaui ekspektasi fase dan mampu menginspirasi rekan lain.
    </div>

    
    <div class="notes-box">
        <div class="notes-heading">Catatan Proses Perkembangan Peserta Didik:</div>
        <div class="notes-content">
            "<?php echo e($studentNote->process_notes ?? 'Peserta didik aktif mengikuti setiap alur kegiatan projek dengan antusiasme yang baik, mampu bekerjasama dalam tim, dan menyelesaikan artefak karya projek sesuai target waktu yang ditetapkan.'); ?>"
        </div>
    </div>

    
    <table class="ttd-table">
        <tr>
            <td>
                <div class="ttd-title">Mengetahui,<br>Orang Tua / Wali Peserta Didik</div>
                <span class="ttd-name">___________________________</span>
                <div class="ttd-nip">&nbsp;</div>
            </td>
            <td>
                <div class="ttd-title">
                    Fasilitator / Koordinator P5<br>Kelas <?php echo e($class->name ?? '-'); ?>

                </div>
                <?php
                    $facSigPath = null;
                    if (!empty($facilitator->signature) && file_exists(public_path('storage/' . $facilitator->signature))) {
                        $facSigPath = public_path('storage/' . $facilitator->signature);
                    }
                ?>
                <?php if($facSigPath): ?>
                    <div style="height:38px; margin:2px auto 0; text-align:center;"><img src="<?php echo e($facSigPath); ?>" style="max-height:38px; max-width:105px; object-fit:contain;"></div>
                    <span class="ttd-name" style="margin-top:2px;"><?php echo e($facilitator->name ?? '___________________________'); ?></span>
                <?php else: ?>
                    <span class="ttd-name"><?php echo e($facilitator->name ?? '___________________________'); ?></span>
                <?php endif; ?>
                <div class="ttd-nip">NIP. <?php echo e($facilitator->nip ?? '………………………………'); ?></div>
            </td>
            <td>
                <?php
                    $p5ReportDate = $academicYear?->report_date
                        ? \Carbon\Carbon::parse($academicYear->report_date)->locale('id')->isoFormat('D MMMM YYYY')
                        : now()->locale('id')->isoFormat('D MMMM YYYY');
                    $sigPath = null;
                    if (!empty($school->principal_signature) && file_exists(public_path('storage/' . $school->principal_signature))) {
                        $sigPath = public_path('storage/' . $school->principal_signature);
                    }
                ?>
                <div class="ttd-title">
                    <?php echo e($schoolCity); ?>, <?php echo e($p5ReportDate); ?><br>Kepala Sekolah
                </div>
                <?php if($sigPath): ?>
                    <div style="height:38px; margin:2px auto 0; text-align:center;"><img src="<?php echo e($sigPath); ?>" style="max-height:38px; max-width:105px; object-fit:contain;"></div>
                    <span class="ttd-name" style="margin-top:2px;"><?php echo e($school->principal_name ?? '___________________________'); ?></span>
                <?php else: ?>
                    <span class="ttd-name"><?php echo e($school->principal_name ?? '___________________________'); ?></span>
                <?php endif; ?>
                <div class="ttd-nip">NIP. <?php echo e($school->principal_nip ?? '………………………………'); ?></div>
            </td>
        </tr>
    </table>

    <div class="qr-wrapper">
        Dokumen ini diterbitkan secara sah oleh <?php echo e($school->name ?? 'Satuan Pendidikan'); ?> melalui Sistem E-Rapor Digital Kurikulum Merdeka.
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\vraport\resources\views/pdf/p5-report-card.blade.php ENDPATH**/ ?>