@extends('layouts.app')

@section('title', 'Bintang Kelas - ' . (auth()->user()->school->name ?? 'E-Rapor'))
@section('header-title', 'Piagam Bintang Kelas')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Piagam Bintang Kelas</h2>
            <p class="text-sm text-gray-500 mt-1">Pilih kelas untuk melihat peringkat 1-3 dan pratinjau piagam per kelas.</p>
        </div>
        <form method="GET" class="flex items-center gap-2 flex-wrap">
            @if(auth()->user()->role === 'super_admin')
            <select name="school_id" onchange="this.form.submit()" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block p-2.5 min-w-[180px]">
                <option value="">Semua Sekolah</option>
                @foreach($schools as $school)
                    <option value="{{ $school->id }}" {{ request('school_id') == $school->id ? 'selected' : '' }}>{{ $school->name }}</option>
                @endforeach
            </select>
            @endif
            <select name="class_id" onchange="this.form.submit()" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block p-2.5 min-w-[220px]">
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ $selectedClass && $selectedClass->id == $c->id ? 'selected' : '' }}>
                        {{ $c->name }} (Kelas {{ $c->grade_level }})
                    </option>
                @endforeach
            </select>
            <span class="text-xs text-gray-400 whitespace-nowrap">TA: <strong class="text-gray-700">{{ $activeAcademicYear->name ?? '-' }} ({{ $activeAcademicYear->semester ?? '-' }})</strong></span>
        </form>
    </div>

    @if($selectedClass)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-gray-800 flex items-center gap-2"><i class="fa-solid fa-star text-amber-500"></i> Peringkat 1-3 — {{ $selectedClass->name }}</h3>
                <p class="text-xs text-gray-500 mt-0.5">Peringkat berdasarkan rata-rata nilai kelas ini.</p>
            </div>
            @if($top3->count() > 0)
            <button type="button" onclick="openPiagamPreview('{{ route('reports.bintang-kelas.certificate', ['rank' => 1, 'class_id' => $selectedClass->id]) }}')" class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-eye"></i> Pratinjau Piagam Juara 1
            </button>
            @endif
        </div>

        @if($top3->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-0 divide-y md:divide-y-0 md:divide-x divide-gray-100">
            @foreach($top3 as $row)
            <div class="p-5 {{ $row['rank'] == 1 ? 'bg-amber-50/40' : '' }}">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider {{ $row['rank'] == 1 ? 'text-amber-700' : ($row['rank'] == 2 ? 'text-slate-600' : 'text-orange-700') }}">Peringkat #{{ $row['rank'] }}</p>
                        <p class="font-bold text-gray-900 mt-1 truncate">{{ $row['student']->user->name ?? '-' }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">Kelas {{ $row['class'] }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-2xl font-black text-emerald-700">{{ number_format($row['average'], 2, ',', '.') }}</p>
                        <p class="text-[11px] text-gray-400">Akumulasi: {{ number_format($row['total'] ?? 0, 2, ',', '.') }}</p>
                        <button type="button" onclick="openPiagamPreview('{{ route('reports.bintang-kelas.certificate', ['rank' => $row['rank'], 'class_id' => $selectedClass->id]) }}')" class="mt-2 inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700 hover:text-amber-800">
                            <i class="fa-solid fa-eye"></i> Pratinjau Piagam
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="p-10 text-center text-gray-500">
            <div class="w-14 h-14 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center text-xl mx-auto mb-3"><i class="fa-solid fa-award"></i></div>
            <p class="font-medium text-gray-700">Belum ada data peringkat untuk kelas ini.</p>
            <p class="text-xs mt-1">Pastikan nilai siswa sudah diinput.</p>
        </div>
        @endif
    </div>
    @endif
</div>

<!-- Modal Pratinjau Piagam -->
<div id="piagamPreviewModal" class="fixed inset-0 bg-black/75 backdrop-blur-sm hidden z-50 items-center justify-center p-0" onclick="if(event.target===this) closePiagamPreview()">
    <div class="relative w-full h-full flex flex-col overflow-hidden">
        <div class="absolute top-3 right-3 z-20 flex items-center gap-2">
            <a id="piagamPreviewOpenNew" href="#" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 bg-white/95 border border-white/40 rounded-lg text-xs font-semibold text-gray-700 hover:bg-white shadow">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Tab
            </a>
            <button type="button" onclick="printPiagamPreview()" class="inline-flex items-center gap-2 px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold shadow">
                <i class="fa-solid fa-print"></i> Cetak
            </button>
            <button type="button" onclick="closePiagamPreview()" class="w-10 h-10 rounded-lg bg-white/95 hover:bg-white text-gray-700 shadow">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="flex-1 overflow-hidden">
            <iframe id="piagamPreviewFrame" src="about:blank" class="w-full h-full border-0" style="background:#dbe5e1;" title="Pratinjau Piagam"></iframe>
        </div>
    </div>
</div>

@push('scripts')
<script>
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
function printPiagamPreview() {
    const frame = document.getElementById('piagamPreviewFrame');
    if (frame && frame.contentWindow) {
        frame.contentWindow.focus();
        frame.contentWindow.print();
    }
}
</script>
@endpush
@endsection