@extends('layouts.app')

@section('title', 'Rekap Rapor - ' . (auth()->user()->school->name ?? 'E-Rapor'))
@section('header-title', 'Rekap & Pengesahan Rapor Siswa')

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

    {{-- Filter Bar & Stats --}}
    <div class="grid grid-cols-1 {{ auth()->user()->role === 'super_admin' ? 'lg:grid-cols-5' : 'lg:grid-cols-4' }} gap-4 items-center">
        @if(auth()->user()->role === 'super_admin')
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <form method="GET" action="{{ route('reports.index') }}">
                <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wider">Lembaga / Sekolah</label>
                <select name="school_id" onchange="this.form.submit()" class="w-full py-2 px-3 border border-indigo-200 bg-indigo-50/40 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary font-semibold text-gray-800">
                    <option value="">-- Semua Lembaga --</option>
                    @foreach($schools as $sch)
                        <option value="{{ $sch->id }}" {{ request('school_id', session('superadmin_active_school_id')) == $sch->id ? 'selected' : '' }}>
                            {{ $sch->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
        @endif

        <div class="{{ auth()->user()->role === 'super_admin' ? 'lg:col-span-2' : 'lg:col-span-2' }} bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <form method="GET" action="{{ route('reports.index') }}">
                @if(request('school_id'))
                    <input type="hidden" name="school_id" value="{{ request('school_id') }}">
                @endif
                <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wider">Pilih Rombel / Kelas</label>
                <div class="flex items-center gap-3">
                    <select name="class_id" onchange="this.form.submit()" class="flex-1 py-2 px-3 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary font-medium text-gray-800">
                        @if($classes->isEmpty())
                            <option value="">-- Tidak ada kelas --</option>
                        @endif
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ $selectedClass && $selectedClass->id == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} (Kelas {{ $c->grade_level }}) {{ auth()->user()->role === 'super_admin' && $c->school ? ' - ' . $c->school->name : '' }}
                            </option>
                        @endforeach
                    </select>
                    <span class="text-xs text-gray-400 whitespace-nowrap">
                        TA: <strong class="text-gray-700">{{ $activeAcademicYear->name ?? '-' }} ({{ $activeAcademicYear->semester ?? '-' }})</strong>
                    </span>
                </div>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase font-medium">Rapor Dikunci & Sah</p>
                <p class="text-2xl font-bold text-emerald-600 mt-0.5">{{ $stats['locked'] }}</p>
                <span class="text-[11px] text-gray-400">Siap dicetak PDF</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-lock"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase font-medium">Draf Belum Dikunci</p>
                <p class="text-2xl font-bold text-amber-500 mt-0.5">{{ $stats['pending'] }}</p>
                <span class="text-[11px] text-gray-400">Masih draf</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center text-lg">
                <i class="fa-solid fa-lock-open"></i>
            </div>
        </div>
    </div>

    @if(!empty($bintangKelasTop3) && $bintangKelasTop3->count() > 0)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-gray-800 flex items-center gap-2"><i class="fa-solid fa-star text-amber-500"></i> Bintang Kelas (Gabungan Semua Kelas)</h3>
                <p class="text-xs text-gray-500 mt-0.5">Peringkat 1-3 berdasarkan rata-rata tertinggi dari seluruh kelas (tahun ajaran aktif).</p>
            </div>
            <button type="button" onclick="openPiagamPreview('{{ route('reports.bintang-kelas.certificate', ['rank' => 1]) }}')" class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-eye"></i> Pratinjau Piagam Juara 1
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-0 divide-y md:divide-y-0 md:divide-x divide-gray-100">
            @foreach($bintangKelasTop3 as $row)
            <div class="p-5 {{ $row['rank'] == 1 ? 'bg-amber-50/40' : '' }}">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider {{ $row['rank'] == 1 ? 'text-amber-700' : ($row['rank'] == 2 ? 'text-slate-600' : 'text-orange-700') }}">Peringkat #{{ $row['rank'] }}</p>
                        <p class="font-bold text-gray-900 mt-1 truncate">{{ $row['student']->user->name ?? '-' }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">Kelas {{ $row['class'] }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-2xl font-black text-emerald-700">{{ number_format($row['average'], 2, ',', '.') }}</p>
                        <button type="button" onclick="openPiagamPreview('{{ route('reports.bintang-kelas.certificate', ['rank' => $row['rank']]) }}')" class="mt-2 inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700 hover:text-amber-800">
                            <i class="fa-solid fa-eye"></i> Pratinjau
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Main Container Card --}}
    @if($selectedClass)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-gray-800 text-base flex items-center gap-2">
                    <span>Rekap Rapor Kelas: {{ $selectedClass->name }}</span>
                    @if($selectedClass->school)
                        <span class="text-xs font-semibold px-2 py-0.5 bg-slate-100 text-slate-600 rounded">
                            {{ $selectedClass->school->name }}
                        </span>
                    @endif
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Wali Kelas: {{ $selectedClass->homeroomTeacher->name ?? 'Belum ditentukan' }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if($stats['pending'] > 0)
                <form method="POST" action="{{ route('reports.bulk-lock', $selectedClass->id) }}" class="inline"
                    onsubmit="return confirm('Apakah Anda yakin ingin mengunci dan mengesahkan seluruh rapor kelas {{ $selectedClass->name }} secara massal?')">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold shadow-sm transition" title="Kunci semua draf rapor kelas ini sekaligus">
                        <i class="fa-solid fa-lock"></i>
                        <span>Kunci Semua Rapor</span>
                    </button>
                </form>
                @endif
                <a href="{{ route('reports.leger.preview', $selectedClass->id) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold border border-indigo-200 transition" title="Lihat dan Cetak Buku Leger Lengkap (Landscape)">
                    <i class="fa-solid fa-table-list"></i>
                    <span>Buku Leger</span>
                </a>
                <a href="{{ route('reports.leger', $selectedClass->id) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow-sm transition" title="Unduh data leger format CSV / Excel">
                    <i class="fa-solid fa-file-excel"></i>
                    <span>Unduh CSV</span>
                </a>
                @if($stats['locked'] > 0)
                <a href="{{ route('reports.download-zip', $selectedClass->id) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-xs font-bold shadow-sm transition" title="Unduh seluruh rapor siswa kelas ini dalam 1 berkas ZIP">
                    <i class="fa-solid fa-file-zipper"></i>
                    <span>Unduh Semua Rapor (.zip)</span>
                </a>
                @endif
                <div class="text-xs text-gray-500 bg-gray-50 px-3 py-2 rounded-lg border border-gray-200">
                    Total Siswa: <strong>{{ $reportCards->count() }}</strong>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-700 uppercase font-semibold text-xs border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-5 w-12 text-center">No</th>
                        <th class="py-3.5 px-5">Siswa</th>
                        <th class="py-3.5 px-4 text-center">Ketidakhadiran (S/I/A)</th>
                        <th class="py-3.5 px-5">Catatan Wali Kelas</th>
                        <th class="py-3.5 px-4 text-center">Status Rapor</th>
                        <th class="py-3.5 px-5 text-center">Aksi & Unduh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($reportCards as $index => $rc)
                    <tr class="hover:bg-blue-50/40 transition">
                        <td class="py-4 px-5 text-center text-xs text-gray-400 font-medium">{{ $index + 1 }}</td>
                        <td class="py-4 px-5">
                            <div class="font-semibold text-gray-800">{{ $rc->student->user->name ?? '-' }}</div>
                            <div class="text-xs text-gray-400 font-mono">NISN: {{ $rc->student->nisn ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="inline-flex items-center gap-1.5 text-xs bg-gray-50 px-2.5 py-1 rounded-md border border-gray-100 font-mono font-medium">
                                <span class="text-blue-700" title="Sakit">S: {{ $rc->final_attendance_sick }}</span> &bull;
                                <span class="text-amber-700" title="Izin">I: {{ $rc->final_attendance_permission }}</span> &bull;
                                <span class="text-red-700" title="Alpha">A: {{ $rc->final_attendance_alpha }}</span>
                            </span>
                        </td>
                        <td class="py-4 px-5">
                            <p class="text-xs text-gray-600 line-clamp-2 max-w-xs italic">
                                "{{ $rc->notes_homeroom ?: 'Belum ada catatan' }}"
                            </p>
                        </td>
                        <td class="py-4 px-4 text-center">
                            @if($rc->is_locked)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                    <i class="fa-solid fa-lock text-[10px]"></i>
                                    <span>Terkunci & Sah</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                    <i class="fa-solid fa-lock-open text-[10px]"></i>
                                    <span>Draf</span>
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Edit Notes & Attendance Modal Button --}}
                                <button type="button" onclick="openDetailsModal({{ json_encode($rc) }})"
                                    class="p-2 text-gray-500 hover:text-primary hover:bg-gray-100 rounded-lg transition" title="Edit Catatan & Absensi">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>

                                {{-- Lock / Unlock Toggle Button --}}
                                <form method="POST" action="{{ route('reports.lock', $rc->id) }}" class="inline">
                                    @csrf
                                    @if($rc->is_locked)
                                        <button type="submit" class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Buka Kunci Rapor">
                                            <i class="fa-solid fa-lock-open"></i>
                                        </button>
                                    @else
                                        <button type="submit" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Kunci & Sahkan Rapor">
                                            <i class="fa-solid fa-lock"></i>
                                        </button>
                                    @endif
                                </form>

                                {{-- Cetak PDF Download Button Group --}}
                                @if($rc->is_locked)
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('report-cards.bundle-pdf', $rc->id) }}"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold shadow-sm transition" title="Unduh Bundel Lengkap Rapor (Cover + Biodata + Capaian Nilai) dalam 1 File PDF">
                                            <i class="fa-solid fa-file-zipper"></i>
                                            <span>Bundel</span>
                                        </a>
                                        <a href="{{ route('report-cards.pdf', $rc->id) }}"
                                            class="inline-flex items-center gap-1 px-2 py-1.5 bg-blue-50 hover:bg-blue-100 text-primary rounded-lg text-xs font-semibold transition" title="Unduh Lembar Nilai & Capaian Belajar Saja">
                                            <i class="fa-solid fa-file-pdf"></i>
                                            <span>Nilai</span>
                                        </a>
                                        <a href="{{ route('report-cards.biodata-pdf', $rc->id) }}"
                                            class="inline-flex items-center gap-1 px-2 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition" title="Unduh Lembar Biodata Siswa Saja">
                                            <i class="fa-solid fa-id-card"></i>
                                            <span>Biodata</span>
                                        </a>
                                        <a href="{{ route('report-cards.cover-pdf', $rc->id) }}"
                                            class="inline-flex items-center gap-1 px-2 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition" title="Unduh Sampul Rapor Saja">
                                            <i class="fa-solid fa-book"></i>
                                            <span>Sampul</span>
                                        </a>
                                    </div>
                                @else
                                    <button disabled class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 text-gray-400 rounded-lg text-xs font-semibold cursor-not-allowed" title="Kunci rapor terlebih dahulu untuk mencetak">
                                        <i class="fa-solid fa-lock text-[11px]"></i>
                                        <span>Draf (Terkunci)</span>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-400">
                            Belum ada siswa di kelas ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

{{-- MODAL KELOLA DETAIL RAPOR (CATATAN, ABSENSI, EKSKUL, PRESTASI) --}}
<div id="detailsModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl relative max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100 shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-800">Kelola Kelengkapan Rapor Siswa</h3>
                <p id="student_label" class="text-xs text-primary font-semibold mt-0.5"></p>
            </div>
            <button onclick="closeDetailsModal()" class="text-gray-400 hover:text-gray-600 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        {{-- Tab Navigation --}}
        <div class="flex items-center gap-2 border-b border-gray-200 mt-3 shrink-0">
            <button type="button" onclick="switchDetailTab('tab-notes')" id="btn-tab-notes"
                class="tab-btn px-4 py-2 text-xs font-bold border-b-2 border-primary text-primary transition flex items-center gap-1.5">
                <i class="fa-solid fa-clipboard-check"></i>
                <span>Catatan & Absensi</span>
            </button>
            <button type="button" onclick="switchDetailTab('tab-ekskul')" id="btn-tab-ekskul"
                class="tab-btn px-4 py-2 text-xs font-semibold border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition flex items-center gap-1.5">
                <i class="fa-solid fa-medal"></i>
                <span>Ekstrakurikuler</span>
            </button>
            <button type="button" onclick="switchDetailTab('tab-prestasi')" id="btn-tab-prestasi"
                class="tab-btn px-4 py-2 text-xs font-semibold border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition flex items-center gap-1.5">
                <i class="fa-solid fa-trophy"></i>
                <span>Prestasi Siswa</span>
            </button>
            <button type="button" onclick="switchDetailTab('tab-kenaikan')" id="btn-tab-kenaikan"
                class="tab-btn px-4 py-2 text-xs font-semibold border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition flex items-center gap-1.5">
                <i class="fa-solid fa-user-graduate"></i>
                <span>Kenaikan / Kelulusan</span>
            </button>
        </div>

        <form id="detailsForm" method="POST" action="" class="flex-1 overflow-y-auto py-4 space-y-4 pr-1">
            @csrf
            @method('PUT')

            {{-- TAB 1: CATATAN & ABSENSI --}}
            <div id="tab-notes" class="tab-pane space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Catatan & Motivasi Wali Kelas</label>
                    <textarea id="edit_notes" name="notes_homeroom" rows="4" placeholder="Masukkan narasi evaluasi kepribadian, sosial-emosional, atau dorongan belajar untuk siswa..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary"></textarea>
                    <span class="text-[11px] text-gray-400">Catatan ini akan dicetak langsung pada lembar hasil belajar peserta didik.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Ketidakhadiran Semester Ini (Hari)</label>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-blue-50/50 p-3 rounded-xl border border-blue-100">
                            <label class="block text-[11px] font-bold text-blue-900 mb-1">Sakit (S)</label>
                            <input type="number" id="edit_sick" name="final_attendance_sick" min="0" required
                                class="w-full px-3 py-1.5 bg-white border border-blue-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary text-center font-bold">
                        </div>
                        <div class="bg-amber-50/50 p-3 rounded-xl border border-amber-100">
                            <label class="block text-[11px] font-bold text-amber-900 mb-1">Izin (I)</label>
                            <input type="number" id="edit_permission" name="final_attendance_permission" min="0" required
                                class="w-full px-3 py-1.5 bg-white border border-amber-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary text-center font-bold">
                        </div>
                        <div class="bg-rose-50/50 p-3 rounded-xl border border-rose-100">
                            <label class="block text-[11px] font-bold text-rose-900 mb-1">Tanpa Keterangan (A)</label>
                            <input type="number" id="edit_alpha" name="final_attendance_alpha" min="0" required
                                class="w-full px-3 py-1.5 bg-white border border-rose-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary text-center font-bold">
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 2: EKSTRAKURIKULER --}}
            <div id="tab-ekskul" class="tab-pane hidden space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-xs font-bold text-gray-800">Daftar Kegiatan Ekstrakurikuler</h4>
                        <p class="text-[11px] text-gray-400">Nilai dan catatan partisipasi kegiatan non-akademik siswa.</p>
                    </div>
                    <button type="button" onclick="addEkskulRow()"
                        class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                        <span>Tambah Ekskul</span>
                    </button>
                </div>

                <div id="ekskulContainer" class="space-y-2.5">
                    {{-- Dynamic Rows populated via JS --}}
                </div>
            </div>

            {{-- TAB 3: PRESTASI SISWA --}}
            <div id="tab-prestasi" class="tab-pane hidden space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-xs font-bold text-gray-800">Prestasi & Penghargaan (Opsional)</h4>
                        <p class="text-[11px] text-gray-400">Prestasi perlombaan atau penghargaan yang diraih selama semester ini.</p>
                    </div>
                    <button type="button" onclick="addAchievementRow()"
                        class="px-2.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                        <span>Tambah Prestasi</span>
                    </button>
                </div>

                <div id="prestasiContainer" class="space-y-2.5">
                    {{-- Dynamic Rows populated via JS --}}
                </div>
            </div>

            {{-- TAB 4: KENAIKAN KELAS / KELULUSAN --}}
            <div id="tab-kenaikan" class="tab-pane hidden space-y-4">
                <div class="p-3 bg-purple-50/70 rounded-xl border border-purple-100 flex items-start gap-2.5">
                    <i class="fa-solid fa-graduation-cap text-purple-600 text-base mt-0.5"></i>
                    <div>
                        <h4 class="text-xs font-bold text-purple-950">Keputusan Kenaikan Kelas & Kelulusan</h4>
                        <p class="text-[11px] text-purple-800 mt-0.5">Tentukan status kenaikan kelas atau kelulusan siswa. Keputusan ini akan langsung tercetak di kotak keputusan rapor resmi.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Status Keputusan Rapor *</label>
                    <select id="edit_promotion_status" name="promotion_status" onchange="togglePromotionTarget(this.value)"
                        class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary font-bold">
                        <option value="auto">Otomatis (Sesuai Semester & Tingkat Rombel)</option>
                        <option value="naik">Naik ke Kelas Berikutnya</option>
                        <option value="tinggal">Tinggal di Kelas Ini</option>
                        <option value="lulus">Lulus dari Satuan Pendidikan</option>
                        <option value="tidak_lulus">Tidak Lulus</option>
                        <option value="custom">Kustom Narasi Keputusan Rapat Dewan Guru</option>
                    </select>
                </div>

                <div id="targetClassGroup" class="space-y-1">
                    <label class="block text-xs font-bold text-gray-700">Tingkat / Target Kelas Baru (Opsional)</label>
                    <input type="text" id="edit_promotion_target_class" name="promotion_target_class" placeholder="Contoh: XI PPLG 1 / XII"
                        class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
                    <span class="text-[10px] text-gray-400">Kosongkan jika ingin sistem menentukan tingkat kelas secara otomatis.</span>
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-700">Catatan Tambahan / Alasan Keputusan (Opsional)</label>
                    <textarea id="edit_promotion_notes" name="promotion_notes" rows="2" placeholder="Catatan pertimbangan rapat dewan guru jika ada penangguhan atau narasi khusus..."
                        class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-gray-100 shrink-0">
                <span class="text-[11px] text-gray-400">Perubahan otomatis terintegrasi ke dokumen cetak PDF rapor.</span>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeDetailsModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-medium hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                        Simpan Rapor
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Pratinjau Piagam -->
<div id="piagamPreviewModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden z-50 items-center justify-center p-3 sm:p-6" onclick="if(event.target===this) closePiagamPreview()">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-6xl h-[92vh] flex flex-col overflow-hidden">
        <div class="px-4 sm:px-6 py-3 border-b border-gray-100 flex items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-gray-800">Pratinjau Piagam Bintang Kelas</h3>
                <p class="text-xs text-gray-500">Pratinjau dulu, lalu cetak/simpan PDF dari halaman piagam jika sudah sesuai.</p>
            </div>
            <div class="flex items-center gap-2">
                <a id="piagamPreviewOpenNew" href="#" target="_blank" class="hidden sm:inline-flex items-center gap-2 px-3 py-2 bg-white border border-gray-200 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-50">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Tab
                </a>
                <button type="button" onclick="closePiagamPreview()" class="w-9 h-9 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
        <div class="flex-1 bg-slate-100">
            <iframe id="piagamPreviewFrame" src="about:blank" class="w-full h-full bg-white" title="Pratinjau Piagam"></iframe>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let ekskulIndex = 0;
    let prestasiIndex = 0;

    function switchDetailTab(tabId) {
        document.querySelectorAll('.tab-pane').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(el => {
            el.classList.remove('border-primary', 'text-primary', 'font-bold');
            el.classList.add('border-transparent', 'text-gray-500', 'font-semibold');
        });

        document.getElementById(tabId).classList.remove('hidden');
        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.remove('border-transparent', 'text-gray-500', 'font-semibold');
            activeBtn.classList.add('border-primary', 'text-primary', 'font-bold');
        }
    }

    function addEkskulRow(name = '', predicate = 'A (Sangat Baik)', notes = '') {
        const container = document.getElementById('ekskulContainer');
        const rowId = `ekskul_row_${ekskulIndex}`;
        const html = `
            <div id="${rowId}" class="p-3 bg-gray-50 rounded-xl border border-gray-200/80 space-y-2">
                <div class="flex items-center gap-2">
                    <div class="flex-1">
                        <label class="block text-[10px] font-bold text-gray-500 mb-0.5 uppercase">Nama Ekstrakurikuler</label>
                        <input type="text" name="extracurriculars[${ekskulIndex}][name]" value="${escapeHtml(name)}" required placeholder="Contoh: Pramuka, PMR/UKS, Futsal, Seni Tari"
                            class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs outline-none focus:ring-1 focus:ring-primary font-semibold">
                    </div>
                    <div class="w-36">
                        <label class="block text-[10px] font-bold text-gray-500 mb-0.5 uppercase">Predikat Nilai</label>
                        <select name="extracurriculars[${ekskulIndex}][predicate]"
                            class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs outline-none focus:ring-1 focus:ring-primary font-bold text-emerald-800">
                            <option value="A (Sangat Baik)" ${predicate.includes('A') ? 'selected' : ''}>A (Sangat Baik)</option>
                            <option value="B (Baik)" ${predicate.includes('B') ? 'selected' : ''}>B (Baik)</option>
                            <option value="C (Cukup)" ${predicate.includes('C') ? 'selected' : ''}>C (Cukup)</option>
                        </select>
                    </div>
                    <div class="pt-4">
                        <button type="button" onclick="document.getElementById('${rowId}').remove()"
                            class="p-1.5 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition" title="Hapus Ekskul">
                            <i class="fa-solid fa-trash-can text-sm"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 mb-0.5 uppercase">Catatan / Deskripsi Capaian</label>
                    <input type="text" name="extracurriculars[${ekskulIndex}][notes]" value="${escapeHtml(notes)}" placeholder="Contoh: Aktif dan berdedikasi tinggi dalam setiap kegiatan kepramukaan."
                        class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs outline-none focus:ring-1 focus:ring-primary">
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        ekskulIndex++;
    }

    function addAchievementRow(name = '', category = 'Akademik', notes = '') {
        const container = document.getElementById('prestasiContainer');
        const rowId = `prestasi_row_${prestasiIndex}`;
        const html = `
            <div id="${rowId}" class="p-3 bg-gray-50 rounded-xl border border-gray-200/80 space-y-2">
                <div class="flex items-center gap-2">
                    <div class="flex-1">
                        <label class="block text-[10px] font-bold text-gray-500 mb-0.5 uppercase">Nama Prestasi / Kejuaraan</label>
                        <input type="text" name="achievements[${prestasiIndex}][name]" value="${escapeHtml(name)}" required placeholder="Contoh: Juara 1 Olimpiade Sains Matematika"
                            class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs outline-none focus:ring-1 focus:ring-primary font-semibold">
                    </div>
                    <div class="w-32">
                        <label class="block text-[10px] font-bold text-gray-500 mb-0.5 uppercase">Bidang</label>
                        <select name="achievements[${prestasiIndex}][category]"
                            class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs outline-none focus:ring-1 focus:ring-primary font-semibold">
                            <option value="Akademik" ${category === 'Akademik' ? 'selected' : ''}>Akademik</option>
                            <option value="Olahraga" ${category === 'Olahraga' ? 'selected' : ''}>Olahraga</option>
                            <option value="Seni & Budaya" ${category === 'Seni & Budaya' ? 'selected' : ''}>Seni & Budaya</option>
                            <option value="Keagamaan" ${category === 'Keagamaan' ? 'selected' : ''}>Keagamaan</option>
                            <option value="Teknologi" ${category === 'Teknologi' ? 'selected' : ''}>Teknologi</option>
                        </select>
                    </div>
                    <div class="pt-4">
                        <button type="button" onclick="document.getElementById('${rowId}').remove()"
                            class="p-1.5 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition" title="Hapus Prestasi">
                            <i class="fa-solid fa-trash-can text-sm"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 mb-0.5 uppercase">Tingkat / Keterangan</label>
                    <input type="text" name="achievements[${prestasiIndex}][notes]" value="${escapeHtml(notes)}" placeholder="Contoh: Tingkat Kabupaten / Kota diselenggarakan oleh Disdik"
                        class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs outline-none focus:ring-1 focus:ring-primary">
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        prestasiIndex++;
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function openDetailsModal(rc) {
        document.getElementById('detailsForm').action = "{{ url('/dashboard/reports') }}/" + rc.id;
        document.getElementById('student_label').innerText = "Siswa: " + (rc.student?.user?.name || '-');
        document.getElementById('edit_notes').value = rc.notes_homeroom || '';
        document.getElementById('edit_sick').value = rc.final_attendance_sick || 0;
        document.getElementById('edit_permission').value = rc.final_attendance_permission || 0;
        document.getElementById('edit_alpha').value = rc.final_attendance_alpha || 0;

        // Clear and repopulate extracurriculars
        const ekskulContainer = document.getElementById('ekskulContainer');
        ekskulContainer.innerHTML = '';
        ekskulIndex = 0;

        if (Array.isArray(rc.extracurriculars) && rc.extracurriculars.length > 0) {
            rc.extracurriculars.forEach(e => {
                addEkskulRow(e.name || '', e.predicate || 'A (Sangat Baik)', e.notes || '');
            });
        } else {
            // Default row
            addEkskulRow('Praja Muda Karana (Pramuka)', 'A (Sangat Baik)', 'Aktif, disiplin, berdedikasi tinggi, dan menunjukkan kepemimpinan yang unggul.');
        }

        // Clear and repopulate achievements
        const prestasiContainer = document.getElementById('prestasiContainer');
        prestasiContainer.innerHTML = '';
        prestasiIndex = 0;

        if (Array.isArray(rc.achievements) && rc.achievements.length > 0) {
            rc.achievements.forEach(p => {
                addAchievementRow(p.name || '', p.category || 'Akademik', p.notes || '');
            });
        }

        // Set promotion fields
        const promStatus = rc.promotion_status || 'auto';
        document.getElementById('edit_promotion_status').value = promStatus;
        document.getElementById('edit_promotion_target_class').value = rc.promotion_target_class || '';
        document.getElementById('edit_promotion_notes').value = rc.promotion_notes || '';
        togglePromotionTarget(promStatus);

        // Reset to first tab
        switchDetailTab('tab-notes');

        const modal = document.getElementById('detailsModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function togglePromotionTarget(val) {
        const targetGroup = document.getElementById('targetClassGroup');
        if (targetGroup) {
            if (val === 'naik') {
                targetGroup.classList.remove('hidden');
            } else {
                targetGroup.classList.add('hidden');
            }
        }
    }

    function closeDetailsModal() {
        const modal = document.getElementById('detailsModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openPiagamPreview(url) {
        const modal = document.getElementById('piagamPreviewModal');
        const frame = document.getElementById('piagamPreviewFrame');
        const openNew = document.getElementById('piagamPreviewOpenNew');
        const embedUrl = url + (url.includes('?') ? '&' : '?') + 'embed=1';
        frame.src = embedUrl;
        openNew.href = url;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePiagamPreview() {
        const modal = document.getElementById('piagamPreviewModal');
        const frame = document.getElementById('piagamPreviewFrame');
        frame.src = 'about:blank';
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endsection
