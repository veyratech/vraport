@extends('layouts.app')

@section('title', 'Piagam Bintang Kelas')
@section('header-title', 'Piagam Bintang Kelas')

@section('content')
<div class="space-y-4 no-print">
    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm">
            <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
        </button>
    </div>
</div>

<div class="mt-4 overflow-auto">
    <div id="piagam-area" class="piagam-a4">
        <div class="piagam-border-outer"></div>
        <div class="piagam-border-inner"></div>
        <div class="piagam-corner tl"></div>
        <div class="piagam-corner tr"></div>
        <div class="piagam-corner bl"></div>
        <div class="piagam-corner br"></div>

        <div class="piagam-content">
            <div class="piagam-header">
                <div class="piagam-header-brand">
                    @if(($school->logo ?? null))
                        <img src="{{ asset('storage/' . $school->logo) }}" alt="Logo sekolah" class="piagam-logo">
                    @else
                        <img src="{{ asset('refrensi/logo-veyra-raport.png') }}" alt="Logo" class="piagam-logo">
                    @endif
                    <div class="piagam-school">
                        <p class="piagam-school-name">{{ $school->name ?? 'Nama Sekolah' }}</p>
                        <p class="piagam-school-sub">{{ $school->address ?? 'Alamat sekolah' }}</p>
                    </div>
                </div>
            </div>

            <div class="piagam-title-wrap">
                <p class="piagam-kicker">PIAGAM PENGHARGAAN</p>
                <h1 class="piagam-title">BINTANG KELAS</h1>
                <div class="piagam-title-line"></div>
                <p class="piagam-period">Tahun Ajaran {{ $activeAcademicYear->name ?? '-' }} • Semester {{ $activeAcademicYear->semester ?? '-' }}</p>
            </div>

            <div class="piagam-body">
                <p class="piagam-given">Diberikan kepada:</p>
                <p class="piagam-name">{{ $recipient['student']->user->name ?? '-' }}</p>
                <p class="piagam-class">Kelas {{ $recipient['class'] ?? '-' }}</p>

                <div class="piagam-badges">
                    <div class="piagam-badge">
                        <span class="piagam-badge-label">Peringkat</span>
                        <span class="piagam-badge-value rank">#{{ $recipient['rank'] }}</span>
                    </div>
                    <div class="piagam-badge">
                        <span class="piagam-badge-label">Rata-Rata Nilai</span>
                        <span class="piagam-badge-value score">{{ number_format($recipient['average'], 2, ',', '.') }}</span>
                    </div>
                </div>

                <p class="piagam-desc">
                    Atas prestasi akademik yang diraih dengan memperoleh nilai rata-rata tertinggi
                    dalam peringkat gabungan seluruh kelas pada tahun ajaran tersebut.
                </p>
            </div>

            <div class="piagam-footer">
                <div class="piagam-sign">
                    <p class="piagam-sign-place">Mengetahui,</p>
                    <p class="piagam-sign-role">Kepala Sekolah</p>
                    <div class="piagam-sign-space"></div>
                    <p class="piagam-sign-name">{{ $school->principal_name ?? '........................................' }}</p>
                    @if(!empty($school->principal_nip))
                        <p class="piagam-sign-nip">NIP. {{ $school->principal_nip }}</p>
                    @endif
                </div>

                <div class="piagam-seal">
                    <div class="piagam-seal-inner">
                        <span class="seal-top">PRESTASI</span>
                        <span class="seal-mid">★</span>
                        <span class="seal-bot">AKADEMIK</span>
                    </div>
                </div>

                <div class="piagam-sign">
                    <p class="piagam-sign-place">{{ $school->city ?? 'Kota' }}, {{ now()->translatedFormat('d F Y') }}</p>
                    <p class="piagam-sign-role">Wali Kelas / Admin Sekolah</p>
                    <div class="piagam-sign-space"></div>
                    <p class="piagam-sign-name">........................................</p>
                </div>
            </div>
        </div>
    </div>
</div>

@if($top3->count() > 0)
<div class="mt-4 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden no-print">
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

<style>
.piagam-a4 {
    width: 210mm;
    min-height: 297mm;
    margin: 0 auto;
    background: #fffefb;
    position: relative;
    padding: 18mm 20mm;
    box-sizing: border-box;
    color: #1f2937;
    box-shadow: 0 10px 30px rgba(15,23,42,.08);
}
.piagam-border-outer { position:absolute; inset:10mm; border: 2.5px solid #1f6f5a; }
.piagam-border-inner { position:absolute; inset:13mm; border: 1px solid #c8a95a; }
.piagam-corner { position:absolute; width:18mm; height:18mm; border-color:#c8a95a; border-style:solid; }
.piagam-corner.tl { top:14mm; left:14mm; border-width:2px 0 0 2px; }
.piagam-corner.tr { top:14mm; right:14mm; border-width:2px 2px 0 0; }
.piagam-corner.bl { bottom:14mm; left:14mm; border-width:0 0 2px 2px; }
.piagam-corner.br { bottom:14mm; right:14mm; border-width:0 2px 2px 0; }
.piagam-content { position:relative; z-index:2; height:100%; display:flex; flex-direction:column; justify-content:space-between; min-height:261mm; }
.piagam-header { display:flex; justify-content:center; margin-bottom:6mm; }
.piagam-header-brand { display:flex; align-items:center; gap:14px; text-align:left; }
.piagam-logo { width:18mm; height:18mm; object-fit:contain; }
.piagam-school-name { font-size:15px; font-weight:800; letter-spacing:.08em; text-transform:uppercase; color:#14532d; margin:0; }
.piagam-school-sub { font-size:10px; color:#64748b; margin:2px 0 0; max-width:170mm; }
.piagam-title-wrap { text-align:center; margin-top:2mm; }
.piagam-kicker { margin:0; font-size:14px; letter-spacing:.42em; color:#a16207; font-weight:700; }
.piagam-title { margin:6px 0 0; font-size:44px; line-height:1.05; font-weight:800; color:#14532d; font-family: Georgia, 'Times New Roman', serif; letter-spacing:.04em; }
.piagam-title-line { width:70mm; height:2px; margin:10px auto 0; background:linear-gradient(90deg,transparent,#c8a95a,transparent); }
.piagam-period { margin:10px 0 0; font-size:12px; color:#64748b; }
.piagam-body { text-align:center; margin-top:8mm; }
.piagam-given { margin:0; font-size:14px; color:#475569; }
.piagam-name { margin:10px 0 0; font-size:38px; line-height:1.15; font-weight:800; color:#0f172a; font-family: Georgia, 'Times New Roman', serif; }
.piagam-class { margin:8px 0 0; font-size:16px; color:#334155; }
.piagam-badges { margin-top:12mm; display:flex; justify-content:center; gap:10mm; flex-wrap:wrap; }
.piagam-badge { min-width:52mm; padding:10px 16px; border:1px solid #eadfbf; background:#fffaf0; border-radius:10px; text-align:center; }
.piagam-badge-label { display:block; font-size:10px; letter-spacing:.14em; text-transform:uppercase; color:#92400e; font-weight:700; }
.piagam-badge-value { display:block; margin-top:4px; font-size:30px; font-weight:800; }
.piagam-badge-value.rank { color:#b45309; }
.piagam-badge-value.score { color:#166534; }
.piagam-desc { margin:14mm auto 0; max-width:150mm; font-size:13px; line-height:1.9; color:#475569; }
.piagam-footer { margin-top:18mm; display:flex; justify-content:space-between; align-items:flex-end; gap:8mm; }
.piagam-sign { width:58mm; text-align:center; }
.piagam-sign-place, .piagam-sign-role { margin:0; font-size:11px; color:#475569; }
.piagam-sign-role { color:#334155; font-weight:600; margin-top:2px; }
.piagam-sign-space { height:18mm; }
.piagam-sign-name { margin:0; border-top:1px solid #64748b; padding-top:4px; font-size:12px; font-weight:700; color:#0f172a; }
.piagam-sign-nip { margin:3px 0 0; font-size:10px; color:#64748b; }
.piagam-seal { width:30mm; height:30mm; border:2px solid #c8a95a; border-radius:999px; display:flex; align-items:center; justify-content:center; background: radial-gradient(circle at 30% 30%, #fff8e7, #f6e7bf); box-shadow: inset 0 0 0 3px #fffaf0; }
.piagam-seal-inner { text-align:center; color:#a16207; font-weight:800; line-height:1.1; }
.piagam-seal-inner .seal-top,.piagam-seal-inner .seal-bot{ display:block; font-size:6px; letter-spacing:.1em; }
.piagam-seal-inner .seal-mid{ display:block; font-size:16px; margin:2px 0; }

@page { size: A4 portrait; margin: 8mm; }
@media print {
    .no-print, header, aside, nav { display: none !important; }
    body { background: #fff !important; }
    main { padding: 0 !important; margin: 0 !important; overflow: visible !important; }
    .piagam-a4 { box-shadow: none !important; margin: 0 !important; width: 100% !important; min-height: 277mm !important; }
    #piagam-area, #piagam-area * { visibility: visible !important; }
}
</style>
@endsection