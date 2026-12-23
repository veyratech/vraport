@extends('layouts.app')

@section('title', 'Piagam Bintang Kelas')
@section('header-title', 'Piagam Bintang Kelas')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm">
            <i class="fa-solid fa-print"></i> Cetak Piagam
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 overflow-auto">
        <div id="piagam-area" class="mx-auto bg-white text-slate-800 relative overflow-hidden" style="width: 1123px; min-height: 794px; padding: 56px 64px; border: 10px double #c9a24a;">
            <div class="absolute inset-0 pointer-events-none" style="background: radial-gradient(circle at top right, rgba(16,185,129,.08), transparent 35%), radial-gradient(circle at bottom left, rgba(245,158,11,.10), transparent 35%);"></div>
            <div style="position:absolute; top:24px; left:24px; right:24px; bottom:24px; border:2px solid #1f7a5a; pointer-events:none;"></div>

            <div class="relative text-center">
                <div class="flex items-center justify-center gap-4 mb-4">
                    @if(($school->logo ?? null))
                        <img src="{{ asset('storage/' . $school->logo) }}" alt="Logo sekolah" style="width:72px;height:72px;object-fit:contain;">
                    @else
                        <img src="{{ asset('refrensi/logo-veyra-raport.png') }}" alt="Logo" style="width:72px;height:72px;object-fit:contain;">
                    @endif
                    <div class="text-left">
                        <p style="font-size:14px; font-weight:700; letter-spacing:.12em; color:#166534; text-transform:uppercase;">{{ $school->name ?? 'Sekolah' }}</p>
                        <p style="font-size:12px; color:#64748b;">{{ $school->address ?? '' }}</p>
                    </div>
                </div>

                <p style="font-size:18px; letter-spacing:.35em; color:#a16207; font-weight:700; margin-top:20px;">PIAGAM PENGHARGAAN</p>
                <h1 style="font-size:48px; line-height:1.1; font-weight:800; color:#14532d; margin-top:10px; font-family: Georgia, 'Times New Roman', serif;">BINTANG KELAS</h1>
                <p style="margin-top:10px; font-size:14px; color:#475569;">Tahun Ajaran {{ $activeAcademicYear->name ?? '-' }} • Semester {{ $activeAcademicYear->semester ?? '-' }}</p>

                <div style="margin-top:40px;">
                    <p style="font-size:16px; color:#475569;">Diberikan dengan bangga kepada:</p>
                    <p style="font-size:42px; font-weight:800; color:#0f172a; margin-top:14px; font-family: Georgia, 'Times New Roman', serif;">{{ $recipient['student']->user->name ?? '-' }}</p>
                    <div style="width:260px; height:3px; background:linear-gradient(90deg,transparent,#d4a853,transparent); margin:16px auto 0;"></div>
                    <p style="font-size:18px; color:#334155; margin-top:16px;">Kelas <strong>{{ $recipient['class'] ?? '-' }}</strong></p>
                </div>

                <div style="margin-top:34px; display:flex; justify-content:center; gap:18px; flex-wrap:wrap;">
                    <div style="min-width:220px; border:1px solid #fde68a; background:#fffbeb; border-radius:16px; padding:16px 20px;">
                        <p style="font-size:11px; letter-spacing:.14em; text-transform:uppercase; color:#92400e; font-weight:700;">Peringkat</p>
                        <p style="font-size:38px; font-weight:900; color:#b45309; margin-top:4px;">#{{ $recipient['rank'] }}</p>
                    </div>
                    <div style="min-width:220px; border:1px solid #bbf7d0; background:#f0fdf4; border-radius:16px; padding:16px 20px;">
                        <p style="font-size:11px; letter-spacing:.14em; text-transform:uppercase; color:#166534; font-weight:700;">Rata-Rata Nilai</p>
                        <p style="font-size:38px; font-weight:900; color:#15803d; margin-top:4px;">{{ number_format($recipient['average'], 2, ',', '.') }}</p>
                    </div>
                </div>

                <p style="margin-top:34px; font-size:15px; color:#475569; max-width:760px; margin-left:auto; margin-right:auto; line-height:1.8;">
                    Sebagai apresiasi atas prestasi belajar yang luar biasa dengan perolehan nilai rata-rata tertinggi
                    dari seluruh kelas pada periode tahun ajaran ini.
                </p>

                <div style="margin-top:54px; display:flex; justify-content:space-between; align-items:flex-end; gap:24px; max-width:860px; margin-left:auto; margin-right:auto;">
                    <div style="text-align:center; min-width:220px;">
                        <p style="font-size:13px; color:#64748b;">Mengetahui,</p>
                        <p style="font-size:13px; color:#334155; font-weight:600;">Kepala Sekolah</p>
                        <div style="height:72px;"></div>
                        <div style="border-top:1px solid #64748b; padding-top:6px; font-weight:700; color:#0f172a;">{{ $school->principal_name ?? '................................' }}</div>
                    </div>
                    <div style="text-align:center; min-width:180px;">
                        <div style="width:96px;height:96px;border-radius:999px;border:3px solid #d4a853;margin:0 auto;display:flex;align-items:center;justify-content:center;color:#b45309;font-weight:800;font-size:12px;letter-spacing:.08em;">VEYRA<br>RAPORT</div>
                    </div>
                    <div style="text-align:center; min-width:220px;">
                        <p style="font-size:13px; color:#64748b;">Ditetapkan pada</p>
                        <p style="font-size:13px; color:#334155; font-weight:600;">{{ now()->translatedFormat('d F Y') }}</p>
                        <div style="height:72px;"></div>
                        <div style="border-top:1px solid #64748b; padding-top:6px; font-weight:700; color:#0f172a;">Wali Kelas / Admin Sekolah</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($top3->count() > 0)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">Ranking 1-3 Bintang Kelas (Semua Kelas)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-3 text-left">Peringkat</th>
                        <th class="px-6 py-3 text-left">Nama Siswa</th>
                        <th class="px-6 py-3 text-left">Kelas</th>
                        <th class="px-6 py-3 text-center">Rata-Rata</th>
                        <th class="px-6 py-3 text-center">Piagam</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($top3 as $row)
                    <tr>
                        <td class="px-6 py-3 font-bold {{ $row['rank'] == 1 ? 'text-amber-600' : 'text-gray-700' }}">#{{ $row['rank'] }}</td>
                        <td class="px-6 py-3 font-medium text-gray-800">{{ $row['student']->user->name ?? '-' }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $row['class'] }}</td>
                        <td class="px-6 py-3 text-center font-semibold text-emerald-700">{{ number_format($row['average'], 2, ',', '.') }}</td>
                        <td class="px-6 py-3 text-center">
                            <a href="{{ route('reports.bintang-kelas.certificate', ['rank' => $row['rank']]) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-xs font-semibold hover:bg-amber-100">
                                <i class="fa-solid fa-certificate"></i> Piagam
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

<style>
@media print {
    body * { visibility: hidden !important; }
    #piagam-area, #piagam-area * { visibility: visible !important; }
    #piagam-area { position: absolute; left: 0; top: 0; margin: 0; box-shadow: none !important; }
}
</style>
@endsection