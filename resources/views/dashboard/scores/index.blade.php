@extends('layouts.app')

@section('title', 'Input Nilai Siswa - ' . (auth()->user()->school->name ?? 'E-Rapor'))
@section('header-title', 'Penilaian Akademik Siswa')

@section('content')
<div class="space-y-6">

    {{-- Flash Message --}}
    {{-- Flash Message --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-xmark text-rose-500 text-lg"></i>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if(session('warning'))
        <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-amber-500 text-lg"></i>
                <p class="text-sm font-medium">{{ session('warning') }}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-amber-500 hover:text-amber-700">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    {{-- Selection Bar --}}
    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
        <form method="GET" action="{{ route('scores.index') }}" class="grid grid-cols-1 {{ auth()->user()->role === 'super_admin' ? 'sm:grid-cols-4' : 'sm:grid-cols-3' }} gap-4 items-end">
            @if(auth()->user()->role === 'super_admin')
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wider">Lembaga / Sekolah</label>
                <select name="school_id" onchange="this.form.submit()" class="w-full py-2.5 px-3 border border-indigo-200 bg-indigo-50/40 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary font-semibold text-gray-800">
                    <option value="">-- Semua Lembaga --</option>
                    @foreach($schools as $sch)
                        <option value="{{ $sch->id }}" {{ request('school_id', session('superadmin_active_school_id')) == $sch->id ? 'selected' : '' }}>
                            {{ $sch->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wider">1. Pilih Rombel / Kelas</label>
                <select name="class_id" onchange="this.form.submit()" class="w-full py-2.5 px-3 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary font-medium text-gray-800">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ $selectedClass && $selectedClass->id == $c->id ? 'selected' : '' }}>
                            {{ $c->name }} (Kelas {{ $c->grade_level }}) {{ auth()->user()->role === 'super_admin' && $c->school ? ' - ' . $c->school->name : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wider">2. Pilih Mata Pelajaran</label>
                <select name="teacher_subject_class_id" onchange="this.form.submit()" {{ $teacherSubjectClasses->isEmpty() ? 'disabled' : '' }}
                    class="w-full py-2.5 px-3 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary font-medium text-gray-800 {{ $teacherSubjectClasses->isEmpty() ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : '' }}">
                    @if($teacherSubjectClasses->isEmpty())
                        <option value="">Tidak ada mata pelajaran di kelas ini</option>
                    @else
                        @foreach($teacherSubjectClasses as $tsc)
                            <option value="{{ $tsc->id }}" {{ $selectedTsc && $selectedTsc->id == $tsc->id ? 'selected' : '' }}>
                                {{ $tsc->subject->name ?? '-' }} ({{ $tsc->teacher->name ?? '-' }})
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="flex items-center gap-2">
                @if($selectedTsc && !$isClassLocked)
                    <button type="button" onclick="openAssessmentModal()"
                        class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span>Tambah Kolom Asesmen</span>
                    </button>
                @endif
            </div>
        </form>
    </div>

    {{-- Locked Banner Alert --}}
    @if($selectedClass)
        @if($isClassLocked)
            <div class="bg-amber-50 border border-amber-300 text-amber-900 px-5 py-4 rounded-xl flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm">
                <div class="flex items-start md:items-center gap-3.5">
                    <div class="w-10 h-10 rounded-lg bg-amber-200/80 text-amber-900 flex items-center justify-center text-xl shrink-0 mt-0.5 md:mt-0">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-amber-950 flex items-center gap-2">
                            <span>Rapor Kelas Ini Telah Dikunci</span>
                            <span class="text-[10px] bg-amber-200 text-amber-900 px-2 py-0.5 rounded font-extrabold uppercase">Mode Hanya-Lihat</span>
                        </h4>
                        <p class="text-xs text-amber-800 mt-1">
                            Seluruh lembar rapor siswa pada rombel <strong>{{ $selectedClass->name }}</strong> telah disahkan dan dikunci oleh Wali Kelas. Pengubahan nilai dan impor CSV dinonaktifkan demi menjaga integritas dokumen rapor resmi.
                        </p>
                    </div>
                </div>
                <div class="shrink-0 flex items-center gap-2">
                    <a href="{{ route('reports.index', ['class_id' => $selectedClass->id]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        <span>Kelola Kunci Rapor</span>
                    </a>
                </div>
            </div>
        @elseif($lockedStudentIds->isNotEmpty())
            <div class="bg-blue-50 border border-blue-200 text-blue-900 px-4 py-3 rounded-xl flex items-center gap-3 text-xs shadow-sm">
                <i class="fa-solid fa-circle-info text-blue-600 text-base shrink-0"></i>
                <div>
                    Terdapat <strong>{{ $lockedStudentIds->count() }} siswa</strong> yang rapornya telah berstatus dikunci. Kolom nilai untuk siswa tersebut dinonaktifkan secara otomatis.
                </div>
            </div>
        @endif
    @endif

    {{-- Main Score Table --}}
    @if($selectedTsc && $selectedClass)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-gray-800">
                        Penilaian: {{ $selectedTsc->subject->name ?? '-' }} &bull; {{ $selectedClass->name }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Guru Pengampu: {{ $selectedTsc->teacher->name ?? '-' }} &bull; Total Asesmen: {{ $assessments->count() }} kolom
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('scores.template', $selectedTsc->id) }}"
                        class="inline-flex items-center gap-2 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                        <i class="fa-solid fa-file-csv"></i>
                        <span>Unduh Template CSV</span>
                    </a>
                    @if(!$isClassLocked)
                        <button type="button" onclick="openImportScoresModal()"
                            class="inline-flex items-center gap-2 px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                            <i class="fa-solid fa-file-arrow-up"></i>
                            <span>Upload Nilai CSV</span>
                        </button>
                        @if(in_array(auth()->user()->role, ['super_admin', 'school_admin']))
                            <button type="button" onclick="openAssessmentModal()"
                                class="inline-flex items-center gap-2 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition">
                                <i class="fa-solid fa-plus-circle text-emerald-600"></i>
                                <span>Tambah Asesmen</span>
                            </button>
                            @if($assessments->isNotEmpty())
                            <button type="button" onclick="openPresetWeightsModal()"
                                class="inline-flex items-center gap-2 px-3.5 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold border border-indigo-200 transition" title="Atur formula pembobotan nilai Kurikulum Merdeka">
                                <i class="fa-solid fa-sliders text-indigo-600"></i>
                                <span>Atur Bobot Merdeka</span>
                            </button>
                            @endif
                        @endif
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 text-gray-400 rounded-lg text-xs font-medium cursor-not-allowed" title="Pengunggahan nilai dinonaktifkan karena rapor kelas ini telah dikunci">
                            <i class="fa-solid fa-lock text-[11px]"></i>
                            <span>Upload Nilai Ditutup</span>
                        </span>
                    @endif
                </div>
            </div>

            @if($assessments->isEmpty())
                <div class="p-12 text-center text-gray-400">
                    <i class="fa-solid fa-clipboard-list text-4xl mb-3 text-gray-300 block"></i>
                    <p class="text-sm font-medium text-gray-600">Belum ada kolom penilaian untuk mata pelajaran ini.</p>
                    @if(in_array(auth()->user()->role, ['super_admin', 'school_admin']))
                        <p class="text-xs text-gray-400 mt-1 mb-4">Silakan buat kolom penilaian terlebih dahulu (misal: Tugas 1, UH 1, UTS, UAS).</p>
                        @if(!$isClassLocked)
                        <button type="button" onclick="openAssessmentModal()"
                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm transition inline-flex items-center gap-2">
                            <i class="fa-solid fa-plus"></i>
                            <span>Buat Kolom Asesmen Baru</span>
                        </button>
                        @endif
                    @else
                        <p class="text-xs text-gray-400 mt-1">Admin sekolah belum membuat kolom asesmen. Guru hanya mengisi nilai setelah asesmen tersedia.</p>
                    @endif
                </div>
            @elseif($students->isEmpty())
                <div class="p-12 text-center text-gray-400">
                    <i class="fa-solid fa-user-slash text-4xl mb-3 text-gray-300 block"></i>
                    <p class="text-sm font-medium text-gray-600">Belum ada siswa yang terdaftar di kelas {{ $selectedClass->name }}.</p>
                </div>
            @else
                <form method="POST" action="{{ route('scores.store') }}">
                    @csrf
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600 border-collapse">
                            <thead class="bg-gray-50 text-gray-700 text-xs uppercase font-semibold border-b border-gray-100">
                                <tr>
                                    <th class="py-3 px-4 w-12 text-center">No</th>
                                    <th class="py-3 px-4 min-w-[200px]">Nama Siswa</th>
                                    @foreach($assessments as $asm)
                                        <th class="py-3 px-3 min-w-[130px] text-center border-l border-gray-200 group relative">
                                            <div class="flex items-center justify-between gap-1 mb-1">
                                                <span class="font-bold text-gray-800 truncate" title="{{ $asm->title }}">{{ $asm->title }}</span>
                                                @if(!$isClassLocked && in_array(auth()->user()->role, ['super_admin', 'school_admin']))
                                                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition">
                                                    <button type="button" onclick="openEditAssessmentModal({{ json_encode($asm) }})"
                                                        class="p-0.5 text-gray-400 hover:text-primary transition" title="Ubah Bobot / Judul">
                                                        <i class="fa-solid fa-pen text-[9px]"></i>
                                                    </button>
                                                    <button type="button"
                                                        onclick="submitDeleteAssessment('{{ route('scores.assessment.destroy', $asm->id) }}', @js($asm->title))"
                                                        class="p-0.5 text-gray-400 hover:text-rose-600 transition" title="Hapus Asesmen">
                                                        <i class="fa-solid fa-trash-can text-[9px]"></i>
                                                    </button>
                                                </div>
                                                @endif
                                            </div>
                                            <div class="flex items-center justify-center gap-1 text-[10px]">
                                                <span class="px-1.5 py-0.5 rounded font-semibold {{ in_array($asm->type, ['sumative', 'uts', 'uas']) ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                                    {{ ucfirst($asm->type) }}
                                                </span>
                                                <span class="text-gray-600 font-bold bg-gray-100 px-1.5 py-0.5 rounded font-mono" title="Bobot Penilaian">b:{{ (float)$asm->weight }}</span>
                                            </div>
                                        </th>
                                    @endforeach
                                    <th class="py-3 px-4 text-center min-w-[100px] border-l border-gray-200 bg-gray-100/60 font-bold">Rata-Rata</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($students as $index => $student)
                                    @php
                                        $totalWeightedScore = 0;
                                        $totalWeight = 0;
                                        $isStudentLocked = $isClassLocked || $lockedStudentIds->contains($student->id);
                                    @endphp
                                    <tr class="hover:bg-blue-50/30 transition {{ $isStudentLocked ? 'bg-amber-50/20' : '' }}">
                                        <td class="py-3 px-4 text-center text-xs text-gray-400 font-medium">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-2">
                                                <span class="font-semibold text-gray-800">{{ $student->user->name ?? '-' }}</span>
                                                @if($isStudentLocked)
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-700 bg-amber-100 px-1.5 py-0.5 rounded" title="Rapor siswa ini telah dikunci">
                                                        <i class="fa-solid fa-lock text-[9px]"></i> Dikunci
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-[11px] text-gray-400 font-mono">NISN: {{ $student->nisn }}</div>
                                        </td>

                                        @foreach($assessments as $asm)
                                            @php
                                                $scoreVal = $scoresMatrix[$student->id][$asm->id] ?? '';
                                                if ($scoreVal !== '' && $scoreVal !== null) {
                                                    $totalWeightedScore += ((float) $scoreVal * (float) $asm->weight);
                                                    $totalWeight += (float) $asm->weight;
                                                }
                                            @endphp
                                            <td class="py-2 px-3 text-center border-l border-gray-100">
                                                <input type="number" step="0.01" min="0" max="100"
                                                    name="scores[{{ $student->id }}][{{ $asm->id }}]"
                                                    value="{{ $scoreVal }}"
                                                    placeholder="0"
                                                    {{ $isStudentLocked ? 'disabled readonly' : '' }}
                                                    class="w-20 text-center py-1.5 px-2 border rounded-lg text-sm font-semibold outline-none transition {{ $isStudentLocked ? 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed' : 'bg-white text-gray-800 border-gray-200 focus:ring-2 focus:ring-primary focus:border-primary' }}">
                                            </td>
                                        @endforeach

                                        @php
                                            $finalAverage = $totalWeight > 0 ? round($totalWeightedScore / $totalWeight, 1) : null;
                                        @endphp
                                        <td class="py-3 px-4 text-center border-l border-gray-100 bg-gray-50/50 font-bold">
                                            @if($finalAverage !== null)
                                                <span class="px-2 py-1 rounded text-xs {{ $finalAverage >= 75 ? 'bg-emerald-100 text-emerald-800' : ($finalAverage >= 60 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                                    {{ number_format($finalAverage, 1, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="text-xs text-gray-300">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-4 bg-gray-50 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <span class="text-xs text-gray-500">
                            @if($isClassLocked)
                                <i class="fa-solid fa-lock text-amber-600 mr-1"></i> Rapor telah dikunci secara penuh. Mode pengubahan nilai ditutup.
                            @else
                                Nilai tersimpan langsung terhitung otomatis ke rekap rapor siswa.
                            @endif
                        </span>
                        @if($isClassLocked)
                            <button type="button" disabled class="px-6 py-2.5 bg-gray-300 text-gray-500 rounded-lg text-sm font-bold shadow-none cursor-not-allowed flex items-center gap-2">
                                <i class="fa-solid fa-lock"></i>
                                <span>Nilai Terkunci (Hanya-Lihat)</span>
                            </button>
                        @else
                            <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-blue-800 text-white rounded-lg text-sm font-bold shadow-md transition flex items-center gap-2">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Simpan Perubahan Nilai</span>
                            </button>
                        @endif
                    </div>
                </form>
                <form id="deleteAssessmentForm" method="POST" action="" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center text-gray-400">
            <i class="fa-solid fa-chalkboard text-4xl mb-3 text-gray-300 block"></i>
            <p class="text-base font-semibold text-gray-700">Silakan Pilih Kelas dan Mata Pelajaran di Atas</p>
            <p class="text-xs text-gray-400 mt-1">Daftar siswa dan lembar input nilai akan muncul secara otomatis.</p>
        </div>
    @endif
</div>

{{-- MODAL TAMBAH ASESMEN --}}
@if($selectedTsc)
<div id="assessmentModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Tambah Kolom Penilaian</h3>
            <button onclick="closeAssessmentModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('scores.assessment.store') }}" class="space-y-4 mt-4">
            @csrf
            <input type="hidden" name="teacher_subject_class_id" value="{{ $selectedTsc->id }}">

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Judul Asesmen / Tugas *</label>
                <input type="text" name="title" required placeholder="Contoh: Ulangan Harian 1, UTS, Portofolio"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Penilaian *</label>
                <select name="type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="formative" selected>Formatif (Tugas, Kuis, PR)</option>
                    <option value="sumative">Sumatif (Ulangan Harian, Proyek)</option>
                    <option value="uts">UTS (Ujian Tengah Semester)</option>
                    <option value="uas">UAS (Ujian Akhir Semester)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Bobot Penilaian (1-100) *</label>
                <input type="number" name="weight" required value="1" min="1" max="100"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
                <span class="text-[10px] text-gray-400">Standar bobot untuk perhitungan rata-rata nilai akhir rapor.</span>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeAssessmentModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                    Tambahkan Kolom
                </button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Import Scores Modal --}}
@if($selectedTsc)
<div id="importScoresModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-gray-100 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-file-csv"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-base">Upload Nilai Siswa via CSV</h3>
                    <p class="text-xs text-gray-400">{{ $selectedTsc->subject->name ?? '-' }} &bull; {{ $selectedClass->name ?? '-' }}</p>
                </div>
            </div>
            <button onclick="closeImportScoresModal()" class="text-gray-400 hover:text-gray-600 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="my-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-info text-blue-500"></i> Panduan Pengisian Nilai:
                </p>
                <ul class="text-[11px] text-slate-600 space-y-1 list-disc list-inside">
                    <li>Unduh template terlebih dahulu menggunakan tombol di bawah.</li>
                    <li>File template sudah otomatis memuat seluruh nama & NIS siswa di kelas ini.</li>
                    <li>Isi nilai siswa pada kolom masing-masing asesmen (skala 0 - 100).</li>
                    <li>Simpan file dalam format <b>.CSV</b>, lalu unggah kembali melalui form ini.</li>
                </ul>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-200">
                <a href="{{ route('scores.template', $selectedTsc->id) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-100/70 hover:bg-emerald-200/70 px-3 py-1.5 rounded-lg transition">
                    <i class="fa-solid fa-download"></i>
                    <span>Unduh Template Penilaian (.csv)</span>
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('scores.import') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="teacher_subject_class_id" value="{{ $selectedTsc->id }}">

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Pilih File CSV Penilaian *</label>
                <input type="file" name="file" accept=".csv,text/csv,text/plain" required
                    class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-lg p-2 bg-white cursor-pointer">
                <span class="text-[10px] text-gray-400 mt-1 block">Maksimum ukuran file: 5 MB</span>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeImportScoresModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold shadow-sm transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span>Mulai Upload Nilai</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Modal Edit Asesmen --}}
<div id="editAssessmentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800">Ubah Asesmen & Bobot</h3>
            <button type="button" onclick="closeEditAssessmentModal()" class="text-gray-400 hover:text-gray-600 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editAssessmentForm" method="POST" action="" class="space-y-4 mt-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Judul / Lingkup Materi *</label>
                <input type="text" id="edit_assessment_title" name="title" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tipe Asesmen *</label>
                    <select id="edit_assessment_type" name="type" required
                        class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary font-semibold">
                        <option value="formative">Formatif (Proses/TP)</option>
                        <option value="sumative">Sumatif Lingkup Materi</option>
                        <option value="uts">Sumatif Tengah Semester (STS)</option>
                        <option value="uas">Sumatif Akhir Semester (SAS)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Bobot (1 - 100) *</label>
                    <input type="number" id="edit_assessment_weight" name="weight" min="1" max="100" step="0.5" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary font-bold text-center">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeEditAssessmentModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-medium hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Preset Bobot Kurikulum Merdeka --}}
@if($selectedTsc)
<div id="presetWeightsModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Formula Pembobotan Kurikulum Merdeka</h3>
                <p class="text-xs text-gray-400 mt-0.5">Terapkan proporsi bobot otomatis sesuai regulasi Kemendikbudristek</p>
            </div>
            <button type="button" onclick="closePresetWeightsModal()" class="text-gray-400 hover:text-gray-600 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('scores.weights.preset', $selectedTsc->id) }}" class="space-y-4 mt-4">
            @csrf

            <div class="space-y-3">
                <label class="p-3.5 border border-indigo-200 bg-indigo-50/40 rounded-xl flex items-start gap-3 cursor-pointer hover:bg-indigo-50 transition">
                    <input type="radio" name="preset" value="merdeka_standard" checked class="mt-1 text-primary focus:ring-primary">
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-indigo-950">Standar Kemendikbudristek (Direkomendasikan)</span>
                            <span class="px-2 py-0.5 bg-indigo-100 text-indigo-800 rounded text-[10px] font-bold">30% : 40% : 30%</span>
                        </div>
                        <p class="text-[11px] text-gray-600 mt-0.5">30% Rerata Formatif, 40% Sumatif Lingkup Materi, 30% Sumatif Akhir Semester (SAS).</p>
                    </div>
                </label>

                <label class="p-3.5 border border-gray-200 bg-gray-50/50 rounded-xl flex items-start gap-3 cursor-pointer hover:bg-gray-100 transition">
                    <input type="radio" name="preset" value="balanced" class="mt-1 text-primary focus:ring-primary">
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-800">Seimbang (Formatif & Sumatif)</span>
                            <span class="px-2 py-0.5 bg-gray-200 text-gray-800 rounded text-[10px] font-bold">50% : 50%</span>
                        </div>
                        <p class="text-[11px] text-gray-600 mt-0.5">50% Total Asesmen Formatif dan 50% Total Asesmen Sumatif (termasuk SAS/UAS).</p>
                    </div>
                </label>

                <label class="p-3.5 border border-gray-200 bg-gray-50/50 rounded-xl flex items-start gap-3 cursor-pointer hover:bg-gray-100 transition">
                    <input type="radio" name="preset" value="summative_focus" class="mt-1 text-primary focus:ring-primary">
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-800">Fokus Praktik / Kejuruan (SMK)</span>
                            <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded text-[10px] font-bold">20% : 50% : 30%</span>
                        </div>
                        <p class="text-[11px] text-gray-600 mt-0.5">20% Formatif, 50% Sumatif Lingkup Materi (Unjuk Kerja/Projek), 30% SAS.</p>
                    </div>
                </label>

                <label class="p-3.5 border border-gray-200 bg-gray-50/50 rounded-xl flex items-start gap-3 cursor-pointer hover:bg-gray-100 transition">
                    <input type="radio" name="preset" value="equal" class="mt-1 text-primary focus:ring-primary">
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-800">Rata Sama Rata</span>
                            <span class="px-2 py-0.5 bg-gray-200 text-gray-800 rounded text-[10px] font-bold">Proporsional</span>
                        </div>
                        <p class="text-[11px] text-gray-600 mt-0.5">Semua kolom asesmen yang telah dibuat dibagi rata bobotnya hingga total bernilai 100.</p>
                    </div>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closePresetWeightsModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-medium hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Terapkan Formula Bobot
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@push('scripts')
<script>
    function openAssessmentModal() {
        const modal = document.getElementById('assessmentModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeAssessmentModal() {
        const modal = document.getElementById('assessmentModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function submitDeleteAssessment(action, title) {
        if (!confirm('Apakah Anda yakin ingin menghapus kolom asesmen "' + title + '" beserta nilai yang telah tersimpan?')) return;
        const form = document.getElementById('deleteAssessmentForm');
        form.action = action;
        form.submit();
    }

    function openEditAssessmentModal(asm) {
        document.getElementById('editAssessmentForm').action = "{{ url('/dashboard/scores/assessment') }}/" + asm.id;
        document.getElementById('edit_assessment_title').value = asm.title || '';
        document.getElementById('edit_assessment_type').value = asm.type || 'formative';
        document.getElementById('edit_assessment_weight').value = parseFloat(asm.weight) || 1;

        const modal = document.getElementById('editAssessmentModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeEditAssessmentModal() {
        const modal = document.getElementById('editAssessmentModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function openPresetWeightsModal() {
        const modal = document.getElementById('presetWeightsModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closePresetWeightsModal() {
        const modal = document.getElementById('presetWeightsModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function openImportScoresModal() {
        const modal = document.getElementById('importScoresModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeImportScoresModal() {
        const modal = document.getElementById('importScoresModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
</script>
@endpush
@endsection
