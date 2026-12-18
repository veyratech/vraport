@extends('layouts.app')

@section('title', 'Mata Pelajaran & Plotting Guru - ' . (auth()->user()->school->name ?? 'E-Rapor'))
@section('header-title', 'Kurikulum & Mata Pelajaran')

@section('content')
<div class="space-y-6">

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
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-red-500 text-lg"></i>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl shadow-sm">
            <div class="flex items-center gap-2 mb-2 font-semibold text-sm">
                <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                <span>Gagal menyimpan data:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tab Navigation --}}
    @php
        $activeTab = request('tab', 'subjects');
    @endphp
    <div class="flex items-center gap-2 border-b border-gray-200 bg-white px-4 rounded-xl shadow-sm">
        <a href="{{ route('subjects.index', ['tab' => 'subjects']) }}"
            class="px-5 py-3 text-xs sm:text-sm font-bold border-b-2 transition flex items-center gap-2 {{ $activeTab !== 'assignments' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            <i class="fa-solid fa-book-bookmark"></i>
            <span>1. Daftar Mata Pelajaran ({{ $stats['total'] }})</span>
        </a>
        <a href="{{ route('subjects.index', ['tab' => 'assignments']) }}"
            class="px-5 py-3 text-xs sm:text-sm font-bold border-b-2 transition flex items-center gap-2 {{ $activeTab === 'assignments' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            <i class="fa-solid fa-chalkboard-user"></i>
            <span>2. Plotting Guru Pengampu ({{ $assignments->count() }})</span>
        </a>
    </div>

    @if($activeTab !== 'assignments')
        {{-- ================= TAB 1: DAFTAR MATA PELAJARAN ================= --}}

        {{-- Stats Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Total Mapel</span>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5">{{ $stats['total'] }}</p>
                    <span class="text-[11px] text-gray-400">Dalam kurikulum</span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-book-bookmark"></i>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Kelompok Wajib</span>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5">{{ $stats['wajib'] }}</p>
                    <span class="text-[11px] text-gray-400">Mapel umum</span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-base">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Kelompok Pilihan</span>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5">{{ $stats['pilihan'] }}</p>
                    <span class="text-[11px] text-gray-400">Peminatan / Kejuruan</span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-puzzle-piece"></i>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Muatan Lokal</span>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800 mt-0.5">{{ $stats['mulok'] }}</p>
                    <span class="text-[11px] text-gray-400">Kearifan lokal</span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-pink-50 text-pink-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-earth-asia"></i>
                </div>
            </div>
        </div>

        {{-- Main Container Card --}}
        <div class="bg-white rounded-xl shadow-xs border border-gray-200/80 overflow-hidden">

            {{-- Table Action Header --}}
            <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <h3 class="text-sm font-bold text-gray-800">Daftar Mata Pelajaran</h3>
                    <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md bg-blue-50 text-blue-700 border border-blue-100">
                        {{ $stats['total'] }} Mapel
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    @if($stats['total'] > 0)
                    <button type="button" onclick="openDeleteAllModal()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus seluruh data mata pelajaran sekolah">
                        <i class="fa-solid fa-trash-can text-[11px]"></i>
                        <span>Hapus Semua</span>
                    </button>
                    @endif
                    <a href="{{ route('subjects.template') }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg transition" title="Unduh template CSV import mapel">
                        <i class="fa-solid fa-download text-[11px]"></i>
                        <span>Template</span>
                    </a>
                    <button type="button" onclick="openImportSubjectModal()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg transition">
                        <i class="fa-solid fa-file-import text-[11px]"></i>
                        <span>Import CSV</span>
                    </button>
                    <button type="button" onclick="openCreateModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-xs transition">
                        <i class="fa-solid fa-plus text-[11px]"></i>
                        <span>Tambah Mapel Baru</span>
                    </button>
                </div>
            </div>

            {{-- Filter & Search Bar --}}
            <div class="px-5 py-3 bg-gray-50/70 border-b border-gray-100">
                <form method="GET" action="{{ route('subjects.index') }}" class="flex flex-wrap items-center gap-2.5">
                    <input type="hidden" name="tab" value="subjects">

                    <div class="relative flex-1 min-w-[200px]">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama atau kode mapel..."
                            class="w-full pl-8 pr-3 py-1.5 bg-white border border-gray-200 rounded-lg text-xs text-gray-800 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition">
                    </div>

                    @if(auth()->user()->role === 'super_admin')
                    <select name="school_id" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                        <option value="">Semua Lembaga Mitra</option>
                        @foreach($schools as $sch)
                            <option value="{{ $sch->id }}" {{ request('school_id') == $sch->id ? 'selected' : '' }}>
                                {{ $sch->name }} ({{ $sch->level }})
                            </option>
                        @endforeach
                    </select>
                    @endif

                    <select name="category" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                        <option value="">Semua Kategori</option>
                        <option value="wajib" {{ request('category') === 'wajib' ? 'selected' : '' }}>Wajib</option>
                        <option value="pilihan" {{ request('category') === 'pilihan' ? 'selected' : '' }}>Pilihan / Kejuruan</option>
                        <option value="muatan_lokal" {{ request('category') === 'muatan_lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                    </select>

                    @if(request('search') || request('category') || request('school_id'))
                        <a href="{{ route('subjects.index', ['tab' => 'subjects']) }}" class="text-xs text-gray-400 hover:text-red-600 font-medium transition px-1">
                            <i class="fa-solid fa-rotate-left mr-1"></i>Reset
                        </a>
                    @endif
                </form>
            </div>

            {{-- Hidden Bulk Delete Form --}}
            <form id="bulkDeleteForm" method="POST" action="{{ route('subjects.bulk-destroy') }}">
                @csrf
            </form>

            {{-- Bulk Selection Action Bar --}}
            <div id="bulkActionBar" class="hidden mx-6 my-3 p-3 bg-red-50 border border-red-200 text-red-800 rounded-xl items-center justify-between shadow-sm">
                <div class="flex items-center gap-2 text-xs font-semibold">
                    <i class="fa-solid fa-check-double text-red-600"></i>
                    <span id="selectedCountText">0 mata pelajaran dipilih</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="submitBulkDelete()" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-semibold shadow-sm transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Hapus Terpilih</span>
                    </button>
                    <button type="button" onclick="uncheckAll()" class="px-2.5 py-1.5 text-xs text-red-700 hover:bg-red-100 rounded-lg transition font-medium">
                        Batal
                    </button>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 uppercase font-semibold text-xs border-b border-gray-100">
                        <tr>
                            <th class="py-3.5 px-4 w-10 text-center">
                                <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)" title="Pilih Semua"
                                    class="w-4 h-4 rounded text-primary focus:ring-primary border-gray-300 cursor-pointer">
                            </th>
                            <th class="py-3.5 px-6">Kode Mapel</th>
                            <th class="py-3.5 px-6">Nama Mata Pelajaran</th>
                            @if(auth()->user()->role === 'super_admin')
                            <th class="py-3.5 px-6">Lembaga / Sekolah</th>
                            @endif
                            <th class="py-3.5 px-6">Kategori Kurikulum</th>
                            <th class="py-3.5 px-6 text-center">Rombel Diajar</th>
                            <th class="py-3.5 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($subjects as $subject)
                        <tr class="hover:bg-blue-50/40 transition">
                            <td class="py-4 px-4 text-center">
                                <input type="checkbox" name="ids[]" value="{{ $subject->id }}" form="bulkDeleteForm" onchange="updateBulkActionState()"
                                    class="subject-checkbox w-4 h-4 rounded text-primary focus:ring-primary border-gray-300 cursor-pointer">
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-mono bg-blue-50 text-blue-700 px-2.5 py-1 rounded font-bold text-xs border border-blue-200">
                                    {{ $subject->code }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-semibold text-gray-800">
                                {{ $subject->name }}
                            </td>
                            @if(auth()->user()->role === 'super_admin')
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-800 border border-blue-200">
                                    <i class="fa-solid fa-school text-[10px]"></i>
                                    {{ $subject->school->name ?? 'Semua / Umum' }}
                                </span>
                            </td>
                            @endif
                            <td class="py-4 px-6">
                                @if($subject->category === 'wajib')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Wajib</span>
                                @elseif($subject->category === 'pilihan')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Pilihan</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-pink-100 text-pink-700">Muatan Lokal</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <a href="{{ route('subjects.index', ['tab' => 'assignments']) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-50 hover:bg-blue-50 text-gray-700 hover:text-blue-700 border border-gray-100 transition" title="Lihat penugasan guru di kelas">
                                    <i class="fa-solid fa-chalkboard-user text-blue-600"></i>
                                    <span>{{ $subject->teacher_subject_classes_count }} kelas</span>
                                </a>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" onclick="openEditModal({{ json_encode($subject) }})"
                                        class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition" title="Edit Mapel">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <form method="POST" action="{{ route('subjects.destroy', $subject->id) }}"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus mapel {{ $subject->name }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-500 hover:bg-red-100 rounded-lg transition" title="Hapus Mapel">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'super_admin' ? '7' : '6' }}" class="py-8 text-center text-gray-400">
                                <i class="fa-solid fa-book-open text-3xl mb-2 block"></i>
                                Belum ada data mata pelajaran yang ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($subjects->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $subjects->links() }}
            </div>
            @endif
        </div>

    @else
        {{-- ================= TAB 2: PLOTTING PENUGASAN GURU MENGAJAR ================= --}}

        <div class="bg-white rounded-xl shadow-xs border border-gray-200/80 overflow-hidden">

            {{-- Table Action Header --}}
            <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <h3 class="text-sm font-bold text-gray-800">Plotting Penugasan Guru Mengajar</h3>
                    <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md bg-blue-50 text-blue-700 border border-blue-100">
                        {{ $assignments->count() }} Penugasan
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="openAssignModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-xs transition">
                        <i class="fa-solid fa-plus text-[11px]"></i>
                        <span>Tugaskan Guru Mengajar</span>
                    </button>
                </div>
            </div>

            {{-- Filter Bar --}}
            <div class="px-5 py-3 bg-gray-50/70 border-b border-gray-100">
                <form method="GET" action="{{ route('subjects.index') }}" class="flex flex-wrap items-center gap-2.5">
                    <input type="hidden" name="tab" value="assignments">

                    @if(auth()->user()->role === 'super_admin')
                    <select name="school_id" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                        <option value="">Semua Lembaga Mitra</option>
                        @foreach($schools as $sch)
                            <option value="{{ $sch->id }}" {{ request('school_id') == $sch->id ? 'selected' : '' }}>
                                {{ $sch->name }} ({{ $sch->level }})
                            </option>
                        @endforeach
                    </select>
                    @endif

                    <select name="filter_class_id" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                        <option value="">Semua Rombel / Kelas</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ request('filter_class_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} (Tingkat {{ $c->grade_level }})
                            </option>
                        @endforeach
                    </select>

                    <select name="filter_teacher_id" onchange="this.form.submit()" class="py-1.5 px-3 bg-white border border-gray-200 rounded-lg text-xs text-gray-700 outline-none">
                        <option value="">Semua Guru Pengampu</option>
                        @foreach($teachers as $t)
                            <option value="{{ $t->id }}" {{ request('filter_teacher_id') == $t->id ? 'selected' : '' }}>
                                {{ $t->name }}
                            </option>
                        @endforeach
                    </select>

                    @if(request('filter_class_id') || request('filter_teacher_id') || request('school_id'))
                        <a href="{{ route('subjects.index', ['tab' => 'assignments']) }}" class="text-xs text-gray-400 hover:text-red-600 font-medium transition px-1">
                            <i class="fa-solid fa-rotate-left mr-1"></i>Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 uppercase font-semibold text-[11px] border-b border-gray-100">
                        <tr>
                            <th class="py-3.5 px-6">Guru Pengampu</th>
                            @if(auth()->user()->role === 'super_admin')
                            <th class="py-3.5 px-6">Lembaga / Sekolah</th>
                            @endif
                            <th class="py-3.5 px-6">Mata Pelajaran</th>
                            <th class="py-3.5 px-6">Kelas / Rombel</th>
                            <th class="py-3.5 px-6">Tahun Pelajaran</th>
                            <th class="py-3.5 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($assignments as $assign)
                        <tr class="hover:bg-blue-50/40 transition">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-gray-800 flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs">
                                        {{ strtoupper(substr($assign->teacher->name ?? 'G', 0, 1)) }}
                                    </div>
                                    <span>{{ $assign->teacher->name ?? '-' }}</span>
                                </div>
                                <div class="text-[11px] text-gray-400 mt-0.5">{{ $assign->teacher->email ?? '-' }}</div>
                            </td>
                            @if(auth()->user()->role === 'super_admin')
                            <td class="py-3.5 px-6">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-800 border border-blue-200">
                                    <i class="fa-solid fa-school text-[9px]"></i>
                                    {{ $assign->class?->school?->name ?? $assign->teacher?->school?->name ?? '-' }}
                                </span>
                            </td>
                            @endif
                            <td class="py-3.5 px-6">
                                <div class="font-semibold text-gray-800">{{ $assign->subject->name ?? '-' }}</div>
                                <span class="font-mono text-[10px] text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">{{ $assign->subject->code ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-6">
                                <span class="font-bold text-gray-800">{{ $assign->class->name ?? '-' }}</span>
                                <div class="text-[10px] text-gray-400">Tingkat {{ $assign->class->grade_level ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-6">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-700">
                                    {{ $assign->academicYear->name ?? '2026/2027' }} ({{ $assign->academicYear->semester ?? 'Ganjil' }})
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-center">
                                <form method="POST" action="{{ route('subjects.unassign', $assign->id) }}"
                                    onsubmit="return confirm('Hapus penugasan mengajar ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition" title="Batalkan Penugasan">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'super_admin' ? '6' : '5' }}" class="py-8 text-center text-gray-400">
                                <i class="fa-solid fa-chalkboard-user text-3xl mb-2 block"></i>
                                Belum ada plotting penugasan guru mengajar. Klik tombol "Tugaskan Guru Mengajar".
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @endif

</div>

{{-- MODAL IMPORT MAPEL --}}
<div id="importSubjectModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <div>
                <h3 class="font-bold text-gray-800 text-base">Import Mata Pelajaran (Excel/CSV)</h3>
                <p class="text-xs text-gray-400 mt-0.5">Tambah banyak mapel sekaligus dari file Excel atau CSV</p>
            </div>
            <button onclick="closeImportSubjectModal()" class="text-gray-400 hover:text-gray-600 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="p-5 space-y-4">
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                <p class="text-xs font-semibold text-blue-800 mb-1">Langkah 1: Unduh Template</p>
                <p class="text-[11px] text-blue-600 mb-3">Gunakan template agar format kolom sesuai.</p>
                <a href="{{ route('subjects.template') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 bg-blue-100/70 hover:bg-blue-200/70 px-3 py-1.5 rounded-lg transition">
                    <i class="fa-solid fa-download"></i>
                    <span>Unduh Template Mapel (.xlsx)</span>
                </a>
            </div>

            <form method="POST" action="{{ route('subjects.import') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @if(auth()->user()->role === 'super_admin')
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Sekolah Target *</label>
                    <select name="school_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-primary outline-none">
                        <option value="">-- Pilih Sekolah --</option>
                        @foreach($schools ?? [] as $sch)
                            <option value="{{ $sch->id }}" {{ (session('superadmin_active_school_id') == $sch->id || request('school_id') == $sch->id) ? 'selected' : '' }}>
                                {{ $sch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Langkah 2: Unggah File Excel/CSV</label>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv,.txt" required
                        class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-gray-200 rounded-lg">
                    <p class="text-[10px] text-gray-400 mt-1.5">Format: .xlsx / .csv. Kolom: kode, nama, kategori, kkm.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100">
                    <button type="button" onclick="closeImportSubjectModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-sm font-semibold transition">
                        <i class="fa-solid fa-upload"></i>
                        <span>Mulai Import Mapel</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH MAPEL --}}
<div id="createModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800">Tambah Mata Pelajaran Baru</h3>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('subjects.store') }}" class="space-y-4 mt-4">
            @csrf

            @if(auth()->user()->role === 'super_admin')
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Lembaga / Sekolah *</label>
                <select name="school_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">-- Pilih Lembaga / Sekolah --</option>
                    @foreach($schools as $sch)
                        <option value="{{ $sch->id }}" {{ (session('superadmin_active_school_id') == $sch->id || request('school_id') == $sch->id) ? 'selected' : '' }}>
                            {{ $sch->name }} ({{ $sch->level }})
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Mapel *</label>
                <input type="text" name="code" required placeholder="Contoh: MTK, BIND, FIS"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary uppercase">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Mata Pelajaran *</label>
                <input type="text" name="name" required placeholder="Contoh: Matematika Wajib"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kelompok Kurikulum *</label>
                <select name="category" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="wajib">Kelompok Wajib (Nasional)</option>
                    <option value="pilihan">Kelompok Pilihan / Peminatan</option>
                    <option value="muatan_lokal">Muatan Lokal</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Simpan Mapel
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT MAPEL --}}
<div id="editModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800">Edit Mata Pelajaran</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editForm" method="POST" action="" class="space-y-4 mt-4">
            @csrf
            @method('PUT')

            @if(auth()->user()->role === 'super_admin')
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Lembaga / Sekolah *</label>
                <select id="edit_school_id" name="school_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    @foreach($schools as $sch)
                        <option value="{{ $sch->id }}">
                            {{ $sch->name }} ({{ $sch->level }})
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Mapel *</label>
                <input type="text" id="edit_code" name="code" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary uppercase">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Mata Pelajaran *</label>
                <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kelompok Kurikulum *</label>
                <select id="edit_category" name="category" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="wajib">Kelompok Wajib (Nasional)</option>
                    <option value="pilihan">Kelompok Pilihan / Peminatan</option>
                    <option value="muatan_lokal">Muatan Lokal</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL PLOTTING PENUGASAN GURU MENGAJAR --}}
<div id="assignModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Tugaskan Guru Mengajar</h3>
                <p class="text-xs text-gray-500 mt-0.5">Petakan guru ke mata pelajaran dan kelas yang diampu.</p>
            </div>
            <button onclick="closeAssignModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('subjects.assign') }}" class="space-y-4 mt-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Guru Pengampu *</label>
                <select name="teacher_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">-- Pilih Guru --</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}">
                            {{ $t->name }} ({{ $t->email }})@if(auth()->user()->role === 'super_admin' && $t->school) - [{{ $t->school->name }}]@endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Mata Pelajaran *</label>
                <select name="subject_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach($allSubjects as $sub)
                        <option value="{{ $sub->id }}">{{ $sub->name }} ({{ $sub->code }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Rombel / Kelas *</label>
                <select name="class_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                    <option value="">-- Pilih Kelas --</option>
                    <option value="all">✅ Semua Kelas (guru mengajar di semua rombel)</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}">
                            {{ $c->name }} (Tingkat {{ $c->grade_level }})@if(auth()->user()->role === 'super_admin' && $c->school) - [{{ $c->school->name }}]@endif
                        </option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-[11px] text-gray-500">Pilih "Semua Kelas" untuk guru yang mengampu mapel ini di seluruh kelas/tingkat.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Tahun Pelajaran</label>
                <select name="academic_year_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bg-white outline-none focus:ring-2 focus:ring-primary">
                    @foreach($academicYears as $ay)
                        <option value="{{ $ay->id }}" {{ $ay->is_active ? 'selected' : '' }}>
                            {{ $ay->name }} ({{ $ay->semester }}) {{ $ay->is_active ? '— Aktif' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeAssignModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Simpan Penugasan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL HAPUS SEMUA MAPEL --}}
<div id="deleteAllModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-base font-bold text-red-600 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>Konfirmasi Hapus Semua Mapel</span>
            </h3>
            <button onclick="closeDeleteAllModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="py-4 space-y-3 text-xs text-gray-600">
            <p class="font-semibold text-gray-800">Perhatian: Tindakan ini akan mengosongkan seluruh mata pelajaran sekolah Anda.</p>
        </div>

        <form method="POST" action="{{ route('subjects.destroy-all') }}" class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteAllModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                Batal
            </button>
            <button type="submit" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-bold shadow-sm transition">
                Ya, Hapus Semua Mapel
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openCreateModal() {
        const modal = document.getElementById('createModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCreateModal() {
        const modal = document.getElementById('createModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openEditModal(subject) {
        document.getElementById('editForm').action = `{{ url('dashboard/subjects') }}/${subject.id}`;
        document.getElementById('edit_code').value = subject.code;
        document.getElementById('edit_name').value = subject.name;
        document.getElementById('edit_category').value = subject.category;

        if (document.getElementById('edit_school_id') && subject.school_id) {
            document.getElementById('edit_school_id').value = subject.school_id;
        }

        const modal = document.getElementById('editModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openAssignModal() {
        const modal = document.getElementById('assignModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeAssignModal() {
        const modal = document.getElementById('assignModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openImportSubjectModal() {
        const modal = document.getElementById('importSubjectModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeImportSubjectModal() {
        const modal = document.getElementById('importSubjectModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openDeleteAllModal() {
        const modal = document.getElementById('deleteAllModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteAllModal() {
        const modal = document.getElementById('deleteAllModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.subject-checkbox');
        checkboxes.forEach(cb => cb.checked = master.checked);
        updateBulkActionState();
    }

    function updateBulkActionState() {
        const checkboxes = document.querySelectorAll('.subject-checkbox:checked');
        const bulkBar = document.getElementById('bulkActionBar');
        const countText = document.getElementById('selectedCountText');
        const master = document.getElementById('selectAllCheckbox');
        const allCheckboxes = document.querySelectorAll('.subject-checkbox');

        const count = checkboxes.length;
        if (countText) {
            countText.innerText = count + ' mata pelajaran dipilih';
        }

        if (count > 0) {
            bulkBar.classList.remove('hidden');
            bulkBar.classList.add('flex');
        } else {
            bulkBar.classList.add('hidden');
            bulkBar.classList.remove('flex');
        }

        if (master && allCheckboxes.length > 0) {
            master.checked = (checkboxes.length === allCheckboxes.length);
        }
    }

    function uncheckAll() {
        const master = document.getElementById('selectAllCheckbox');
        if (master) master.checked = false;
        const checkboxes = document.querySelectorAll('.subject-checkbox');
        checkboxes.forEach(cb => cb.checked = false);
        updateBulkActionState();
    }

    function submitBulkDelete() {
        const count = document.querySelectorAll('.subject-checkbox:checked').length;
        if (count === 0) return;
        if (confirm(`Apakah Anda yakin ingin menghapus ${count} mata pelajaran terpilih?`)) {
            document.getElementById('bulkDeleteForm').submit();
        }
    }
</script>
@endpush
@endsection
