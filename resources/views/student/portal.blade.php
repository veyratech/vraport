@extends('layouts.app')

@section('title', 'Portal Rapor Siswa - ' . ($student->user->name ?? 'Siswa'))
@section('header-title', 'Portal Hasil Belajar Siswa')

@section('content')
<div class="space-y-6">

    {{-- Pengumuman Sekolah & SKL Alert --}}
    @php
        $activeAnnouncements = \App\Models\Announcement::where('school_id', $student->school_id)
            ->whereIn('target_role', ['all', 'student'])
            ->orderByDesc('is_pinned')
            ->latest()
            ->take(2)
            ->get();
        $studentSkl = \App\Models\SklRecord::where('student_id', $student->id)->latest()->first();
    @endphp

    @if(!$student->is_cleared)
        <div class="bg-gradient-to-r from-amber-600 via-orange-600 to-rose-600 rounded-2xl p-5 text-white shadow-md flex items-start gap-4 animate-fade-in">
            <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
            <div class="flex-1 text-xs space-y-1">
                <span class="px-2 py-0.5 rounded bg-black/20 text-[10px] font-black uppercase tracking-wider text-amber-100">
                    Akses Unduh Dokumen Ditangguhkan
                </span>
                <h4 class="font-bold text-sm mt-0.5">Pemberitahuan Tanggungan Administrasi / Perpustakaan</h4>
                <p class="text-amber-100 leading-relaxed">
                    {{ $student->clearance_notes ?: 'Anda masih memiliki tanggungan di sekolah. Silakan menyelesaikan urusan administrasi atau peminjaman buku di ruang Tata Usaha untuk mengaktifkan kembali unduh berkas resmi.' }}
                </p>
            </div>
        </div>
    @endif

    @if($studentSkl)
        <div class="bg-gradient-to-r from-amber-600 via-yellow-600 to-amber-700 rounded-2xl p-6 text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4 animate-fade-in">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-2xl text-amber-200 shrink-0">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded bg-black/20 text-[10px] font-black uppercase tracking-wider text-amber-100">
                            Kelulusan Resmi
                        </span>
                        <span class="text-xs text-amber-100 font-mono">No: {{ $studentSkl->letter_number }}</span>
                    </div>
                    <h3 class="text-lg font-bold mt-0.5">Surat Keterangan Lulus (SKL) Telah Diterbitkan</h3>
                    <p class="text-xs text-amber-100 mt-0.5">
                        Status Kelulusan: <strong class="underline">{{ $studentSkl->status }}</strong> dengan rata-rata nilai {{ number_format($studentSkl->average_score, 2) }}.
                    </p>
                </div>
            </div>
            @if($student->is_cleared)
            <a href="{{ route('student.skl.download') }}"
                class="px-4 py-2.5 bg-white hover:bg-amber-50 text-amber-900 font-bold rounded-xl text-xs shadow-md transition inline-flex items-center gap-2 shrink-0">
                <i class="fa-solid fa-file-pdf text-rose-600"></i>
                <span>Unduh Surat Kelulusan (.pdf)</span>
            </a>
            @else
            <button disabled title="{{ $student->clearance_notes ?: 'Menunggu penyelesaian tanggungan di Tata Usaha' }}"
                class="px-4 py-2.5 bg-white/30 text-amber-100 font-bold rounded-xl text-xs shadow-none cursor-not-allowed inline-flex items-center gap-2 shrink-0">
                <i class="fa-solid fa-lock"></i>
                <span>Unduh SKL (Ditangguhkan)</span>
            </button>
            @endif
        </div>
    @endif

    @if($activeAnnouncements->isNotEmpty())
        <div class="space-y-2">
            @foreach($activeAnnouncements as $ann)
                <div class="p-4 bg-blue-50/80 border border-blue-200 rounded-2xl flex items-start justify-between gap-3 text-xs text-blue-950">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-bullhorn text-primary text-base mt-0.5"></i>
                        <div>
                            <div class="flex items-center gap-2 mb-0.5">
                                <span class="font-bold text-sm text-blue-900">{{ $ann->title }}</span>
                                @if($ann->event_date)
                                    <span class="px-2 py-0.5 bg-blue-200 text-blue-800 rounded font-bold text-[10px]">
                                        {{ $ann->event_date->translatedFormat('d M Y') }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-blue-800 leading-relaxed">{{ $ann->content }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Hero Profile Banner --}}
    <div class="relative overflow-hidden rounded-[28px] border border-emerald-200/60 bg-gradient-to-br from-[#0a5a43] via-[#148a62] to-[#67d3a7] p-5 sm:p-8 text-white shadow-lg">
        <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
        <div class="absolute -left-10 bottom-0 h-36 w-36 rounded-full bg-emerald-200/10 blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-start sm:items-center gap-4 sm:gap-5 min-w-0">
                <div class="w-14 h-14 sm:w-20 sm:h-20 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-2xl sm:text-3xl font-black text-emerald-100 shadow-inner shrink-0">
                    {{ strtoupper(substr($student->user->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] sm:text-[11px] font-semibold bg-white/12 text-emerald-50 border border-white/20 ring-1 ring-white/10">
                            <i class="fa-solid fa-graduation-cap mr-1"></i> Peserta Didik Aktif
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] sm:text-[11px] font-medium bg-white/10 text-emerald-50/90">
                            NIS: {{ $student->nis }} • NISN: {{ $student->nisn }}
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight break-words">{{ $student->user->name }}</h1>
                    <p class="text-[12px] sm:text-sm text-emerald-50/85 mt-2 flex flex-wrap items-center gap-x-4 gap-y-1.5">
                        <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-school text-emerald-200"></i>{{ $student->school->name ?? 'Lembaga Pendidikan' }}</span>
                        <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-users-rectangle text-emerald-200"></i>Kelas: <strong>{{ $student->class->name ?? '-' }}</strong></span>
                        @if($student->class?->homeroomTeacher)
                        <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-user-tie text-emerald-200"></i>Wali Kelas: {{ $student->class->homeroomTeacher->name }}</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 text-left sm:text-center sm:min-w-[190px] shrink-0">
                <p class="text-[10px] sm:text-[11px] text-emerald-100/80 uppercase font-semibold tracking-wider">Tahun Pelajaran</p>
                <p class="text-lg font-bold text-white mt-0.5">{{ $activeAcademicYear->name ?? '-' }}</p>
                <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-white/10 text-emerald-50 mt-1 ring-1 ring-white/10">
                    Semester {{ $activeAcademicYear->semester ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Report Card Publication Status Card --}}
    @if($currentReportCard && $currentReportCard->is_locked)
    <div class="bg-gradient-to-r from-emerald-600 to-teal-700 rounded-2xl p-6 text-white shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-2xl text-white shrink-0">
                <i class="fa-solid fa-certificate"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-emerald-500/40 text-[11px] font-bold uppercase tracking-wider">
                        Resmi & Disahkan
                    </span>
                    <span class="text-xs text-emerald-100">Token: {{ substr($currentReportCard->qr_hash_token, 0, 10) }}...</span>
                </div>
                <h3 class="text-lg font-bold mt-1">Rapor Hasil Belajar Telah Diterbitkan</h3>
                <p class="text-xs text-emerald-100 mt-0.5">
                    Laporan hasil belajar Anda telah disahkan dengan tanda tangan digital kepala sekolah dan QR Code verifikasi resmi.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            @if($student->is_cleared)
            <a href="{{ route('report-cards.bundle-pdf', $currentReportCard->id) }}" target="_blank"
                class="px-4 py-2.5 bg-white hover:bg-emerald-50 text-emerald-800 font-bold rounded-xl text-sm shadow-md transition inline-flex items-center justify-center gap-2">
                <i class="fa-solid fa-file-zipper text-indigo-600 text-base"></i>
                <span>Bundel Lengkap</span>
            </a>
            <a href="{{ route('report-cards.pdf', $currentReportCard->id) }}" target="_blank"
                class="px-3.5 py-2.5 bg-emerald-700/90 hover:bg-emerald-800 text-white font-semibold rounded-xl text-sm border border-emerald-400/30 transition inline-flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Nilai</span>
            </a>
            <a href="{{ route('report-cards.biodata-pdf', $currentReportCard->id) }}" target="_blank"
                class="px-3.5 py-2.5 bg-emerald-700/80 hover:bg-emerald-800 text-white font-semibold rounded-xl text-sm border border-emerald-400/30 transition inline-flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-id-card"></i>
                <span>Biodata</span>
            </a>
            <a href="{{ route('report-cards.cover-pdf', $currentReportCard->id) }}" target="_blank"
                class="px-3.5 py-2.5 bg-emerald-700/80 hover:bg-emerald-800 text-white font-semibold rounded-xl text-sm border border-emerald-400/30 transition inline-flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-book"></i>
                <span>Sampul</span>
            </a>
            @else
            <button disabled title="{{ $student->clearance_notes ?: 'Menunggu penyelesaian tanggungan di Tata Usaha' }}"
                class="px-5 py-2.5 bg-white/30 text-emerald-100 font-bold rounded-xl text-sm shadow-none cursor-not-allowed inline-flex items-center justify-center gap-2">
                <i class="fa-solid fa-lock"></i>
                <span>Unduh Rapor Ditangguhkan</span>
            </button>
            @endif
        </div>
    </div>
    @else
    <div class="bg-gradient-to-r from-amber-500/15 via-orange-500/10 to-amber-500/10 border border-amber-300/40 rounded-2xl p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div>
                <span class="px-2 py-0.5 rounded bg-amber-200/70 text-amber-900 text-[11px] font-bold uppercase tracking-wider">
                    Tahap Penilaian
                </span>
                <h3 class="text-base font-bold text-gray-800 mt-1">Proses Asesmen Sedang Berlangsung</h3>
                <p class="text-xs text-gray-600 mt-0.5 leading-relaxed">
                    Dewan guru sedang melengkapi pengisian nilai formatif dan sumatif semester ini. Dokumen rapor digital lengkap akan tersedia untuk diunduh setelah disahkan oleh wali kelas & kepala sekolah.
                </p>
            </div>
        </div>
        <span class="text-xs font-semibold text-amber-800 bg-amber-100/80 px-3 py-1.5 rounded-lg shrink-0 text-center">
            <i class="fa-solid fa-lock mr-1"></i> Belum Diterbitkan
        </span>
    </div>
    @endif

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] sm:text-xs text-gray-400 font-medium uppercase tracking-wider">Rata-Rata Nilai</p>
                <p class="text-2xl font-black text-emerald-700 mt-1">
                    {{ $averageScore !== null ? number_format($averageScore, 1) : '-' }}
                </p>
                <span class="text-[11px] text-gray-500">Skala 0 - 100</span>
            </div>
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-lg sm:text-xl shrink-0 ring-1 ring-emerald-100">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] sm:text-xs text-gray-400 font-medium uppercase tracking-wider">Mata Pelajaran</p>
                <p class="text-2xl font-black text-gray-800 mt-1">{{ count($subjectScores) }}</p>
                <span class="text-[11px] text-emerald-600 font-medium">Semester Aktif</span>
            </div>
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center text-lg sm:text-xl shrink-0 ring-1 ring-teal-100">
                <i class="fa-solid fa-book-bookmark"></i>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] sm:text-xs text-gray-400 font-medium uppercase tracking-wider">Kehadiran</p>
                <p class="text-2xl font-black text-indigo-600 mt-1">
                    {{ $attendanceData['sick'] + $attendanceData['permission'] + $attendanceData['alpha'] }} <span class="text-xs font-normal text-gray-400">Hari</span>
                </p>
                <span class="text-[11px] text-gray-500">S: {{ $attendanceData['sick'] }} | I: {{ $attendanceData['permission'] }} | A: {{ $attendanceData['alpha'] }}</span>
            </div>
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg sm:text-xl shrink-0 ring-1 ring-indigo-100">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] sm:text-xs text-gray-400 font-medium uppercase tracking-wider">Status Rapor</p>
                <p class="text-lg font-bold text-gray-800 mt-1">
                    @if($currentReportCard?->is_locked)
                        <span class="text-emerald-600">Terverifikasi</span>
                    @else
                        <span class="text-amber-600">Penilaian</span>
                    @endif
                </p>
                <span class="text-[11px] text-gray-400">Kurikulum Merdeka</span>
            </div>
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg sm:text-xl shrink-0 ring-1 ring-amber-100">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
    </div>

    {{-- Main Grades Table Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-gray-800 text-base sm:text-lg">Capaian Hasil Belajar Peserta Didik</h3>
                <p class="text-xs text-gray-500 mt-0.5">Daftar nilai akhir dan catatan pencapaian kompetensi mata pelajaran.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs text-emerald-700 font-semibold bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100 w-fit">
                <i class="fa-solid fa-circle-info"></i> Kurikulum Merdeka
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-700 uppercase font-semibold text-xs border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-6 w-12 text-center">No</th>
                        <th class="py-3.5 px-6">Mata Pelajaran & Guru Pengampu</th>
                        <th class="py-3.5 px-6 text-center">Kategori</th>
                        <th class="py-3.5 px-6 text-center">Nilai Akhir</th>
                        <th class="py-3.5 px-6">Capaian Kompetensi & Catatan Guru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($subjectScores as $index => $item)
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="py-4 px-6 text-center text-xs font-semibold text-gray-400">
                            {{ $index + 1 }}
                        </td>
                        <td class="py-4 px-6">
                            <p class="font-bold text-gray-800 text-sm">{{ $item['subject']->name ?? '-' }}</p>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-[11px] font-mono text-gray-400">{{ $item['subject']->code ?? '-' }}</span>
                                <span class="text-gray-300">&bull;</span>
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <i class="fa-solid fa-chalkboard-user text-blue-400 text-[10px]"></i>
                                    {{ $item['teacher']->name ?? 'Belum Ditugaskan' }}
                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-700">
                                {{ $item['subject']->category ?? 'Umum' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($item['final_score'] !== null)
                                @php
                                    $score = $item['final_score'];
                                    $badgeClass = $score >= 85 ? 'bg-emerald-100 text-emerald-800' : ($score >= 75 ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800');
                                @endphp
                                <span class="px-3 py-1 text-sm font-bold rounded-xl {{ $badgeClass }}">
                                    {{ number_format($score, 1) }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-xs text-gray-400 font-medium italic">
                                    Belum ada nilai
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <p class="text-xs text-gray-700 leading-relaxed max-w-xl">
                                {{ $item['narrative'] }}
                            </p>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-gray-400">
                            <div class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center text-2xl mx-auto mb-2 text-gray-300">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <p class="text-sm font-medium">Belum ada mata pelajaran yang terdaftar untuk kelas ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Ekstrakurikuler & Prestasi Card --}}
    @if($currentReportCard && (!empty($currentReportCard->extracurriculars) || !empty($currentReportCard->achievements)))
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @if(!empty($currentReportCard->extracurriculars))
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-medal"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-base">Kegiatan Ekstrakurikuler</h3>
                    <p class="text-xs text-gray-400">Pengembangan diri dan kepemimpinan</p>
                </div>
            </div>
            <div class="space-y-2">
                @foreach($currentReportCard->extracurriculars as $ekskul)
                <div class="p-3 rounded-xl bg-gray-50 border border-gray-200/60 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-gray-800">{{ $ekskul['name'] ?? '-' }}</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">{{ $ekskul['notes'] ?? '-' }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800 whitespace-nowrap">
                        {{ $ekskul['predicate'] ?? 'A' }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if(!empty($currentReportCard->achievements))
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-trophy"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-base">Prestasi yang Diraih</h3>
                    <p class="text-xs text-gray-400">Penghargaan semester ini</p>
                </div>
            </div>
            <div class="space-y-2">
                @foreach($currentReportCard->achievements as $pres)
                <div class="p-3 rounded-xl bg-indigo-50/40 border border-indigo-100 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-gray-800">{{ $pres['name'] ?? '-' }}</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">{{ $pres['notes'] ?? '-' }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-indigo-100 text-indigo-800 whitespace-nowrap">
                        {{ $pres['category'] ?? 'Akademik' }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- Homeroom Teacher Notes Card --}}
    @if($currentReportCard && !empty($currentReportCard->notes_homeroom))
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-quote-left"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800 text-base">Catatan Wali Kelas</h3>
                <p class="text-xs text-gray-400">{{ $student->class->homeroomTeacher->name ?? 'Wali Kelas' }}</p>
            </div>
        </div>
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 text-sm text-slate-700 leading-relaxed italic">
            "{{ $currentReportCard->notes_homeroom }}"
        </div>
    </div>
    @endif

    {{-- Report Card History Archive --}}
    @if($reportHistory->isNotEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 text-base mb-1">Riwayat Rapor Semester Sebelumnya</h3>
        <p class="text-xs text-gray-500 mb-4">Arsip laporan hasil belajar resmi yang telah diterbitkan pada semester-semester sebelumnya.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($reportHistory as $history)
            <div class="p-4 rounded-xl border border-gray-200 hover:border-primary/50 transition flex items-center justify-between gap-3 bg-gray-50/50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg font-bold">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">{{ $history->academicYear->name ?? 'Tahun Pelajaran' }}</p>
                        <span class="text-xs text-gray-500">Semester {{ $history->academicYear->semester ?? '-' }} &bull; {{ $history->class->name ?? '-' }}</span>
                    </div>
                </div>
                <a href="{{ route('report-cards.pdf', $history->id) }}" target="_blank"
                    class="px-3 py-1.5 bg-white hover:bg-emerald-50 text-emerald-700 font-semibold border border-emerald-300 rounded-lg text-xs shadow-sm transition inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-download"></i>
                    <span>PDF</span>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
