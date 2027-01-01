@extends('layouts.app')

@section('title', 'Leger Peringkat - ' . ($class->name ?? 'Kelas'))
@section('header-title', 'Leger Peringkat Kelas')

@section('content')
<div class="space-y-4 no-print">
    <div class="flex items-center justify-between gap-3 flex-wrap">
        <a href="{{ route('reports.index', ['class_id' => $class->id]) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.leger.ranking', $class->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm">
                <i class="fa-solid fa-file-csv"></i> Export CSV
            </a>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow-sm">
                <i class="fa-solid fa-print"></i> Cetak
            </button>
        </div>
    </div>
</div>

<div class="mt-4 bg-white rounded-2xl border border-gray-100 shadow-sm p-5 print-container">
    <div class="text-center mb-5">
        <h2 class="text-xl font-extrabold text-gray-900 uppercase tracking-wide">Leger Peringkat Nilai Siswa</h2>
        <p class="text-sm text-gray-600 mt-1">{{ $class->school->name ?? 'Sekolah' }}</p>
        <p class="text-xs text-gray-500 mt-1">Kelas: <strong>{{ $class->name }}</strong> • Wali Kelas: <strong>{{ $class->homeroomTeacher->name ?? '-' }}</strong> • TA: <strong>{{ $activeAcademicYear->name ?? '-' }} ({{ $activeAcademicYear->semester ?? '-' }})</strong></p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border border-gray-300 px-3 py-2 text-center w-16">Peringkat</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Nama Siswa</th>
                    <th class="border border-gray-300 px-3 py-2 text-center w-28">NIS</th>
                    <th class="border border-gray-300 px-3 py-2 text-center w-32">Akumulasi Nilai</th>
                    <th class="border border-gray-300 px-3 py-2 text-center w-32">Rata-Rata</th>
                    <th class="border border-gray-300 px-3 py-2 text-center w-16">S</th>
                    <th class="border border-gray-300 px-3 py-2 text-center w-16">I</th>
                    <th class="border border-gray-300 px-3 py-2 text-center w-16">A</th>
                </tr>
            </thead>
            <tbody>
                @forelse($studentRows as $row)
                    @php $total = round(collect($row['scores'] ?? [])->filter(fn($v) => is_numeric($v))->sum(), 2); @endphp
                    <tr class="{{ $row['rank'] <= 3 ? 'bg-amber-50/40' : '' }}">
                        <td class="border border-gray-300 px-3 py-2 text-center font-bold {{ $row['rank'] == 1 ? 'text-amber-600' : 'text-gray-700' }}">{{ $row['rank'] }}</td>
                        <td class="border border-gray-300 px-3 py-2 font-medium text-gray-800">{{ $row['student']->user->name ?? '-' }}</td>
                        <td class="border border-gray-300 px-3 py-2 text-center text-gray-600">{{ $row['student']->nis ?? '-' }}</td>
                        <td class="border border-gray-300 px-3 py-2 text-center font-semibold text-amber-700">{{ number_format($total, 2, ',', '.') }}</td>
                        <td class="border border-gray-300 px-3 py-2 text-center font-bold text-emerald-700">{{ number_format($row['average_score'], 2, ',', '.') }}</td>
                        <td class="border border-gray-300 px-3 py-2 text-center">{{ $row['sick'] }}</td>
                        <td class="border border-gray-300 px-3 py-2 text-center">{{ $row['permission'] }}</td>
                        <td class="border border-gray-300 px-3 py-2 text-center">{{ $row['alpha'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="border border-gray-300 px-3 py-8 text-center text-gray-500">Belum ada data siswa/nilai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="text-[11px] text-gray-500 mt-3">Keterangan: Akumulasi Nilai = jumlah total nilai mapel. Rata-Rata = rata-rata nilai mapel. S/I/A = Sakit/Izin/Alpha.</p>
</div>

<style>
@media print {
    @page { size: A4 portrait; margin: 10mm; }
    .no-print, aside, nav, header, .mobile-bottom-nav { display: none !important; }
    body { background: #fff !important; }
    main { padding: 0 !important; margin: 0 !important; }
    .print-container { box-shadow: none !important; border: none !important; padding: 0 !important; }
}
</style>
@endsection