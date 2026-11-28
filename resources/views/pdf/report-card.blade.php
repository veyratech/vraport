<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor - {{ $reportCard->student->user->name ?? '-' }} | {{ $school->name ?? 'E-Rapor' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 15mm;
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
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #1e3a8a;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .kop-logo-cell {
            width: 70px;
            text-align: left;
            vertical-align: middle;
            padding-right: 10px;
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

        /* ===== IDENTITAS SISWA ===== */
        .identitas-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            margin-bottom: 10px;
            font-size: 8.5pt;
        }

        .identitas-table td {
            padding: 3px 6px;
            vertical-align: top;
            border: none;
        }

        .id-label {
            color: #475569;
            font-weight: bold;
            width: 105px;
        }

        .id-colon {
            width: 10px;
            text-align: center;
        }

        .id-value {
            color: #0f172a;
        }

        /* ===== JUDUL BAGIAN ===== */
        .section-heading {
            font-size: 9.5pt;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 9px 0 4px 0;
            border-bottom: 1.5px solid #1e3a8a;
            padding-bottom: 2px;
        }

        /* ===== TABEL NILAI / DATA ===== */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
            margin-bottom: 8px;
        }

        table.data-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            padding: 4px 5px;
            border: 1px solid #1e3a8a;
            text-align: left;
            text-transform: uppercase;
            font-size: 7.5pt;
        }

        table.data-table td {
            padding: 3.5px 5px;
            border: 1px solid #94a3b8;
            vertical-align: top;
        }

        table.data-table tr:nth-child(even) {
            background-color: #f0f4ff;
        }

        /* Badge kategori mapel */
        .badge-cat {
            display: inline-block;
            font-size: 6.5pt;
            font-weight: bold;
            padding: 1px 4px;
            border-radius: 2px;
            text-transform: uppercase;
        }

        .badge-wajib   { background-color: #dbeafe; color: #1e40af; }
        .badge-pilihan { background-color: #d1fae5; color: #065f46; }
        .badge-lokal   { background-color: #fce7f3; color: #9d174d; }

        /* ===== BOX CATATAN & KEPUTUSAN ===== */
        .note-box {
            background-color: #fefce8;
            border: 1px solid #fef08a;
            padding: 5px 9px;
            margin-bottom: 8px;
            font-size: 8pt;
        }

        .decision-box {
            background-color: #f0fdf4;
            border: 1.5px solid #86efac;
            padding: 7px 11px;
            margin-bottom: 8px;
            font-size: 8.5pt;
            font-weight: bold;
            color: #166534;
        }

        /* ===== TANDA TANGAN ===== */
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .ttd-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            font-size: 8pt;
            padding: 0 4px;
        }

        .ttd-title {
            color: #334155;
            line-height: 1.3;
            margin-bottom: 44px;
        }

        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
            display: block;
        }

        .ttd-nip {
            font-size: 7pt;
            color: #64748b;
            margin-top: 2px;
        }

        /* ===== QR CODE VERIFIKASI ===== */
        .qr-wrapper {
            margin-top: 8px;
            padding: 5px 9px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .qr-table {
            width: 100%;
            border-collapse: collapse;
        }

        .qr-text-col {
            vertical-align: middle;
            font-size: 7pt;
            color: #475569;
        }

        .qr-code-col {
            width: 80px;
            text-align: right;
            vertical-align: middle;
        }

        .token-mono {
            font-family: monospace;
            font-size: 6.5pt;
            color: #1e3a8a;
            font-weight: bold;
            word-break: break-all;
        }

        /* Cegah tabel terpotong halaman */
        table.data-table, .identitas-table, .ttd-table {
            page-break-inside: avoid;
        }

        table.data-table tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

    @php
        // Helper ambil path logo
        $logoPath = null;
        if (!empty($school->logo) && file_exists(public_path('storage/' . $school->logo))) {
            $logoPath = public_path('storage/' . $school->logo);
        }

        // Ambil kota dari alamat
        $schoolCity = 'Jakarta';
        if (!empty($school->address)) {
            $parts = explode(',', $school->address);
            $schoolCity = trim(end($parts));
            if (strlen($schoolCity) > 20 || empty($schoolCity)) {
                $schoolCity = 'Kota';
            }
        }

        $gradeLevel      = (int) ($reportCard->class?->grade_level ?? 10);
        $isSecondSemester = str_contains(strtolower($reportCard->academicYear?->semester ?? ''), 'genap')
                         || str_contains(strtolower($reportCard->academicYear?->semester ?? ''), '2');
    @endphp

    {{-- ===================== KOP SEKOLAH ===================== --}}
    <table class="kop-table">
        <tr>
            @if($logoPath)
                <td class="kop-logo-cell">
                    <img src="{{ $logoPath }}" style="max-height: 62px; max-width: 62px; object-fit: contain;">
                </td>
            @endif
            <td class="kop-text-cell">
                <h1 class="kop-title">{{ strtoupper($school->name ?? 'LEMBAGA PENDIDIKAN') }}</h1>
                <h2 class="kop-subtitle">LAPORAN HASIL BELAJAR PESERTA DIDIK (RAPOR)</h2>
                <p class="kop-info">
                    @if(!empty($school->npsn))<strong>NPSN:</strong> {{ $school->npsn }} &bull; @endif
                    @if(!empty($school->address)){{ $school->address }} &bull; @endif
                    @if(!empty($school->phone))Telp: {{ $school->phone }} @endif
                    @if(!empty($school->email))&bull; Email: {{ $school->email }} @endif
                </p>
            </td>
            @if($logoPath)
                <td style="width: 65px;"></td>
            @endif
        </tr>
    </table>

    {{-- ===================== IDENTITAS SISWA ===================== --}}
    <table class="identitas-table">
        <tr>
            <td class="id-label">Nama Siswa</td>
            <td class="id-colon">:</td>
            <td class="id-value"><strong>{{ strtoupper($reportCard->student->user->name ?? '-') }}</strong></td>
            <td class="id-label" style="padding-left: 12px;">Kelas / Fase</td>
            <td class="id-colon">:</td>
            <td class="id-value">{{ $reportCard->class->name ?? '-' }} (Tingkat {{ $gradeLevel }})</td>
        </tr>
        <tr>
            <td class="id-label">NIS / NISN</td>
            <td class="id-colon">:</td>
            <td class="id-value">{{ $reportCard->student->nis ?? '-' }} / {{ $reportCard->student->nisn ?? '-' }}</td>
            <td class="id-label" style="padding-left: 12px;">Semester</td>
            <td class="id-colon">:</td>
            <td class="id-value">{{ $reportCard->academicYear->semester ?? '-' }}</td>
        </tr>
        <tr>
            <td class="id-label">Wali Kelas</td>
            <td class="id-colon">:</td>
            <td class="id-value">{{ $reportCard->class->homeroomTeacher->name ?? '-' }}</td>
            <td class="id-label" style="padding-left: 12px;">Tahun Ajaran</td>
            <td class="id-colon">:</td>
            <td class="id-value">{{ $reportCard->academicYear->name ?? '-' }}</td>
        </tr>
    </table>

    {{-- ===================== A. NILAI AKADEMIK ===================== --}}
    <div class="section-heading">A. Capaian Hasil Belajar (Nilai Akademik)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 22px; text-align: center;">No</th>
                <th style="width: 165px;">Mata Pelajaran</th>
                <th style="width: 48px; text-align: center;">Nilai</th>
                <th style="width: 42px; text-align: center;">Predikat</th>
                <th>Capaian Kompetensi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subjectScores as $index => $subj)
                @php
                    $numScore = is_numeric(str_replace(',', '.', $subj['final_score']))
                        ? (float)str_replace(',', '.', $subj['final_score'])
                        : null;
                    $predicate = '-';
                    if ($numScore !== null) {
                        if ($numScore >= 85) $predicate = 'A';
                        elseif ($numScore >= 75) $predicate = 'B';
                        elseif ($numScore >= 65) $predicate = 'C';
                        else $predicate = 'D';
                    }
                    // Kategori badge yang benar
                    $catClass = match(true) {
                        $subj['category'] === 'wajib'          => 'wajib',
                        $subj['category'] === 'muatan_lokal'   => 'lokal',
                        default                                => 'pilihan',
                    };
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $subj['name'] }}</strong>
                        <div style="font-size: 6.5pt; color: #64748b; margin-top: 1px;">
                            <span class="badge-cat badge-{{ $catClass }}">
                                {{ ucfirst(str_replace('_', ' ', $subj['category'] ?? 'wajib')) }}
                            </span>
                        </div>
                    </td>
                    <td style="text-align: center; font-weight: bold; font-size: 9.5pt;">
                        {{ $subj['final_score'] }}
                    </td>
                    <td style="text-align: center; font-weight: bold; font-size: 9pt;
                        color: {{ $predicate === 'A' ? '#16a34a' : ($predicate === 'B' ? '#2563eb' : ($predicate === 'C' ? '#d97706' : '#dc2626')) }}">
                        {{ $predicate }}
                    </td>
                    <td style="font-size: 7.5pt; color: #334155; line-height: 1.25;">
                        {{ $subj['narrative'] ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #94a3b8; padding: 10px;">
                        Belum ada data nilai mata pelajaran untuk semester ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ===================== B. EKSTRAKURIKULER ===================== --}}
    <div class="section-heading">B. Kegiatan Ekstrakurikuler</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 22px; text-align: center;">No</th>
                <th style="width: 195px;">Nama Kegiatan</th>
                <th style="width: 85px; text-align: center;">Predikat</th>
                <th>Keterangan / Capaian</th>
            </tr>
        </thead>
        <tbody>
            @php
                $ekskulList = $extracurriculars ?? [
                    ['name' => 'Praja Muda Karana (Pramuka)', 'predicate' => 'A (Sangat Baik)', 'notes' => 'Aktif, disiplin, berdedikasi tinggi, dan menunjukkan jiwa kepemimpinan serta kemandirian yang unggul.'],
                    ['name' => 'Palang Merah Remaja (PMR / UKS)', 'predicate' => 'B (Baik)',        'notes' => 'Memiliki kepedulian sosial tinggi dan tanggap dalam memberikan pertolongan pertama pada teman.'],
                ];
            @endphp
            @foreach($ekskulList as $eIdx => $ekskul)
                <tr>
                    <td style="text-align: center;">{{ $eIdx + 1 }}</td>
                    <td><strong>{{ $ekskul['name'] }}</strong></td>
                    <td style="text-align: center; font-weight: bold; color: #166534;">{{ $ekskul['predicate'] }}</td>
                    <td style="font-size: 7.5pt; color: #334155;">{{ $ekskul['notes'] ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ===================== C. PRESTASI (JIKA ADA) ===================== --}}
    @if(!empty($achievements))
    <div class="section-heading">C. Prestasi yang Diraih</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 22px; text-align: center;">No</th>
                <th style="width: 210px;">Jenis Prestasi / Kejuaraan</th>
                <th style="width: 90px; text-align: center;">Bidang</th>
                <th>Keterangan / Tingkat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($achievements as $pIdx => $pres)
                <tr>
                    <td style="text-align: center;">{{ $pIdx + 1 }}</td>
                    <td><strong>{{ $pres['name'] }}</strong></td>
                    <td style="text-align: center; font-weight: bold; color: #1e40af;">{{ $pres['category'] ?? 'Akademik' }}</td>
                    <td style="font-size: 7.5pt; color: #334155;">{{ $pres['notes'] ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- ===================== D. KEHADIRAN & CATATAN WALI KELAS ===================== --}}
    <div class="section-heading">{{ !empty($achievements) ? 'D' : 'C' }}. Ketidakhadiran & Catatan Perkembangan</div>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 6px;" class="data-table">
        <tr>
            <td style="width: 44%; vertical-align: top; padding-right: 6px; border: none;">
                <table class="data-table" style="margin-bottom: 0;">
                    <thead>
                        <tr>
                            <th colspan="2" style="text-align: center;">Rekapitulasi Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Sakit (S)</td>
                            <td style="width: 55px; text-align: center; font-weight: bold;">{{ $attendanceData['sick'] ?? 0 }} hari</td>
                        </tr>
                        <tr>
                            <td>Izin (I)</td>
                            <td style="width: 55px; text-align: center; font-weight: bold;">{{ $attendanceData['permission'] ?? 0 }} hari</td>
                        </tr>
                        <tr>
                            <td>Tanpa Keterangan (A)</td>
                            <td style="width: 55px; text-align: center; font-weight: bold;">{{ $attendanceData['alpha'] ?? 0 }} hari</td>
                        </tr>
                    </tbody>
                </table>
            </td>
            <td style="width: 56%; vertical-align: top; border: none;">
                <div class="note-box" style="height: 62px; box-sizing: border-box;">
                    <div style="font-weight: bold; color: #854d0e; font-size: 8pt; margin-bottom: 3px;">
                        Catatan Wali Kelas:
                    </div>
                    <div style="color: #1f2937; font-style: italic; font-size: 8pt; line-height: 1.3;">
                        "{{ $reportCard->notes_homeroom ?: 'Pertahankan semangat belajar, tingkatkan kedisiplinan dan terus gali potensi diri untuk meraih prestasi terbaik.' }}"
                    </div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ===================== KEPUTUSAN KELULUSAN ===================== --}}
    @if(!empty($promotionDecision))
        <div class="decision-box">
            {!! $promotionDecision !!}
        </div>
    @endif

    {{-- ===================== PENGESAHAN TANDA TANGAN ===================== --}}
    <table class="ttd-table">
        <tr>
            <td>
                <div class="ttd-title">Mengetahui,<br>Orang Tua / Wali Siswa</div>
                <span class="ttd-name">___________________________</span>
                <div class="ttd-nip">&nbsp;</div>
            </td>
            <td>
                <div class="ttd-title">
                    Wali Kelas<br>{{ $reportCard->class->name ?? '-' }}
                </div>
                @php
                    $teacherSigPath = null;
                    $teacherSig = $reportCard->class?->homeroomTeacher?->signature;
                    if (!empty($teacherSig) && file_exists(public_path('storage/' . $teacherSig))) {
                        $teacherSigPath = public_path('storage/' . $teacherSig);
                    }
                @endphp
                @if($teacherSigPath)
                    <div style="height: 42px; margin: 2px auto 0; text-align: center;">
                        <img src="{{ $teacherSigPath }}" style="max-height: 42px; max-width: 115px; object-fit: contain;">
                    </div>
                    <span class="ttd-name" style="margin-top: 2px;">{{ $reportCard->class->homeroomTeacher->name ?? '___________________________' }}</span>
                @else
                    <span class="ttd-name">{{ $reportCard->class->homeroomTeacher->name ?? '___________________________' }}</span>
                @endif
                <div class="ttd-nip">NIP. {{ $reportCard->class->homeroomTeacher->nip ?? '………………………………' }}</div>
            </td>
            <td>
                @php
                    $titimangsaDate = $reportCard->academicYear?->report_date
                        ? \Carbon\Carbon::parse($reportCard->academicYear->report_date)->locale('id')->isoFormat('D MMMM YYYY')
                        : ($reportCard->updated_at ? \Carbon\Carbon::parse($reportCard->updated_at)->locale('id')->isoFormat('D MMMM YYYY') : now()->locale('id')->isoFormat('D MMMM YYYY'));
                @endphp
                <div class="ttd-title">
                    {{ $schoolCity }}, {{ $titimangsaDate }}<br>
                    Kepala Sekolah
                </div>
                @php
                    $sigPath = null;
                    if (!empty($school->principal_signature) && file_exists(public_path('storage/' . $school->principal_signature))) {
                        $sigPath = public_path('storage/' . $school->principal_signature);
                    }
                @endphp
                @if($sigPath)
                    <div style="height: 42px; margin: 2px auto 0; text-align: center;">
                        <img src="{{ $sigPath }}" style="max-height: 42px; max-width: 115px; object-fit: contain;">
                    </div>
                    <span class="ttd-name" style="margin-top: 2px;">{{ $school->principal_name ?? '___________________________' }}</span>
                @else
                    <span class="ttd-name">{{ $school->principal_name ?? '___________________________' }}</span>
                @endif
                <div class="ttd-nip">NIP. {{ $school->principal_nip ?? '………………………………' }}</div>
            </td>
        </tr>
    </table>

    {{-- ===================== VERIFIKASI QR CODE ===================== --}}
    <div class="qr-wrapper">
        <table class="qr-table">
            <tr>
                <td class="qr-text-col">
                    <strong style="color: #1e3a8a;">LEMBAR DOKUMEN ELEKTRONIK RESMI</strong><br>
                    Dokumen ini disahkan secara digital oleh {{ $school->name ?? 'Satuan Pendidikan' }}.<br>
                    Verifikasi keabsahan di: <u>{{ $qrCodeUrl }}</u><br>
                    <span class="token-mono">Hash SHA-1: {{ $reportCard->qr_hash_token }}</span>
                </td>
                <td class="qr-code-col">
                    <div style="display: inline-block; border: 1.5px solid #1e3a8a; padding: 4px; background: white; text-align: center;">
                        <div style="font-size: 6pt; font-weight: bold; color: #1e3a8a; margin-bottom: 2px;">SCAN KEASLIAN</div>
                        <div style="font-family: monospace; font-size: 5.5pt; color: #475569; word-break: break-all; width: 68px;">
                            {{ substr($reportCard->qr_hash_token, 0, 16) }}...
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
