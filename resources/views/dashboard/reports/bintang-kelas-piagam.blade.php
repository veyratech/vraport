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
        <div class="piagam-frame frame-1"></div>
        <div class="piagam-frame frame-2"></div>
        <div class="piagam-frame frame-3"></div>

        <div class="orn orn-tl"></div>
        <div class="orn orn-tr"></div>
        <div class="orn orn-bl"></div>
        <div class="orn orn-br"></div>

        <div class="piagam-content">
            <div class="piagam-top">
                <div class="piagam-brand">
                    @if(($school->logo ?? null))
                        <img src="{{ asset('storage/' . $school->logo) }}" alt="Logo sekolah" class="piagam-logo">
                    @else
                        <img src="{{ asset('refrensi/logo-veyra-raport.png') }}" alt="Logo" class="piagam-logo">
                    @endif
                    <div>
                        <p class="school-name">{{ $school->name ?? 'Nama Sekolah' }}</p>
                        <p class="school-address">{{ $school->address ?? '' }}</p>
                        @if(!empty($school->npsn))<p class="school-address">NPSN: {{ $school->npsn }}</p>@endif
                    </div>
                </div>
                <div class="top-line"></div>
            </div>

            <div class="title-block">
                <p class="kicker">PIAGAM PENGHARGAAN</p>
                <h1 class="title-main">SISWA BINTANG KELAS</h1>
                <div class="title-rule"><span class="rule-diamond"></span></div>
                <p class="nomor">Tahun Ajaran {{ $activeAcademicYear->name ?? '-' }} Semester {{ $activeAcademicYear->semester ?? '-' }}</p>
            </div>

            <div class="body-block">
                <p class="lead">Dengan bangga diberikan kepada:</p>
                <p class="student-name">{{ $recipient['student']->user->name ?? '-' }}</p>
                <div class="name-line"></div>
                <p class="student-class">Kelas: <strong>{{ $recipient['class'] ?? '-' }}</strong></p>

                <div class="award-row">
                    <div class="award-box">
                        <span class="award-label">Akumulasi Nilai</span>
                        <span class="award-value gold">{{ number_format($recipient['total'] ?? 0, 2, ',', '.') }}</span>
                    </div>
                    <div class="award-box">
                        <span class="award-label">Nilai Rata-Rata</span>
                        <span class="award-value green">{{ number_format($recipient['average'], 2, ',', '.') }}</span>
                    </div>
                </div>

                <p class="description">
                    Sebagai bentuk apresiasi atas prestasi akademik dengan pencapaian nilai rata-rata tertinggi
                    dari seluruh kelas pada tahun ajaran {{ $activeAcademicYear->name ?? '-' }}.
                    Semoga prestasi ini menjadi motivasi untuk terus meraih hasil terbaik.
                </p>
            </div>

            <div class="footer-block">
                <div class="sign-block">
                    <p class="sign-place">Mengetahui,</p>
                    <p class="sign-role">Kepala Sekolah</p>
                    <div class="sign-gap"></div>
                    <p class="sign-name">{{ $school->principal_name ?? '........................................' }}</p>
                    <p class="sign-nip">@if(!empty($school->principal_nip))NIP. {{ $school->principal_nip }}@else &nbsp; @endif</p>
                </div>

                <div class="seal-wrap">
                    <div class="seal">
                        <div class="seal-in">
                            <div class="seal-star">★</div>
                            <div class="seal-text">BINTANG<br>KELAS</div>
                        </div>
                    </div>
                </div>

                <div class="sign-block">
                    <p class="sign-place">{{ $school->city ?? '................' }}, {{ now()->translatedFormat('d F Y') }}</p>
                    <p class="sign-role">Wali Kelas</p>
                    <div class="sign-gap"></div>
                    <p class="sign-name">........................................</p>
                    <p class="sign-nip">&nbsp;</p>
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
.piagam-a4{width:210mm;min-height:297mm;margin:0 auto;background:#fcfefd;position:relative;padding:20mm 18mm;box-sizing:border-box;color:#1f2937;box-shadow:0 10px 30px rgba(15,23,42,.08);overflow:hidden}
.piagam-frame{position:absolute;border-style:solid;pointer-events:none}
.frame-1{inset:8mm;border-width:3px;border-color:#0a6a3a}
.frame-2{inset:11mm;border-width:1.5px;border-color:#d2aa2a}
.frame-3{inset:13.5mm;border-width:1px;border-color:#0a6a3a}
.orn{position:absolute;width:22mm;height:22mm;z-index:2}
.orn::before,.orn::after{content:'';position:absolute;background:#d2aa2a}
.orn-tl{top:14mm;left:14mm;border-top:3px solid #0a6a3a;border-left:3px solid #0a6a3a}
.orn-tr{top:14mm;right:14mm;border-top:3px solid #0a6a3a;border-right:3px solid #0a6a3a}
.orn-bl{bottom:14mm;left:14mm;border-bottom:3px solid #0a6a3a;border-left:3px solid #0a6a3a}
.orn-br{bottom:14mm;right:14mm;border-bottom:3px solid #0a6a3a;border-right:3px solid #0a6a3a}
.orn-tl::before,.orn-tr::before,.orn-bl::before,.orn-br::before{width:10mm;height:1.5px;top:4mm}
.orn-tl::after,.orn-tr::after,.orn-bl::after,.orn-br::after{width:1.5px;height:10mm;left:4mm}
.orn-tl::before,.orn-bl::before{left:4mm}
.orn-tr::before,.orn-br::before{right:4mm}
.orn-tl::after,.orn-tr::after{top:4mm}
.orn-bl::after,.orn-br::after{bottom:4mm}
.piagam-content{position:relative;z-index:3;min-height:257mm;display:flex;flex-direction:column;justify-content:space-between}
.piagam-top{text-align:center}
.piagam-brand{display:flex;align-items:center;justify-content:center;gap:14px}
.piagam-logo{width:20mm;height:20mm;object-fit:contain}
.school-name{margin:0;font-size:16px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#0a5c32}
.school-address{margin:2px 0 0;font-size:10px;color:#64748b;max-width:140mm}
.top-line{margin:8mm auto 0;width:100%;max-width:150mm;height:2px;background:linear-gradient(90deg,transparent,#0a6a3a 15%,#d2aa2a 50%,#0a6a3a 85%,transparent)}
.title-block{text-align:center;padding:6mm 0 2mm}
.kicker{margin:0;font-size:16px;letter-spacing:.28em;font-weight:700;color:#0a6a3a}
.title-main{margin:8px 0 0;font-size:42px;line-height:1.1;font-weight:800;color:#b38a00;font-family:Georgia,'Times New Roman',serif;letter-spacing:.03em}
.title-rule{display:flex;align-items:center;justify-content:center;gap:10px;margin:12px auto 0;width:100mm}
.title-rule::before,.title-rule::after{content:'';flex:1;height:1px;background:#d2aa2a}
.rule-diamond{width:8px;height:8px;background:#d2aa2a;transform:rotate(45deg);display:inline-block}
.nomor{margin:10px 0 0;font-size:12px;color:#64748b}
.body-block{text-align:center;padding:8mm 10mm 4mm}
.lead{margin:0;font-size:14px;color:#475569}
.student-name{margin:10mm 0 0;font-size:34px;line-height:1.2;font-weight:800;color:#14532d;font-family:Georgia,'Times New Roman',serif}
.name-line{width:110mm;height:1.5px;background:linear-gradient(90deg,transparent,#d2aa2a,transparent);margin:10px auto 0}
.student-class{margin:10px 0 0;font-size:15px;color:#334155}
.award-row{margin-top:12mm;display:flex;justify-content:center;gap:12mm;flex-wrap:wrap}
.award-box{min-width:52mm;padding:10px 14px;border:1.5px solid #ead9a8;background:linear-gradient(180deg,#fffdf5,#fbf7ea);border-radius:8px}
.award-label{display:block;font-size:10px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#7a5a00}
.award-value{display:block;margin-top:5px;font-size:28px;font-weight:800}
.award-value.gold{color:#b38a00}.award-value.green{color:#166534}
.description{margin:14mm auto 0;max-width:145mm;font-size:13px;line-height:1.9;color:#475569}
.footer-block{display:flex;justify-content:space-between;align-items:flex-end;gap:8mm;padding:0 6mm}
.sign-block{width:58mm;text-align:center}
.sign-place,.sign-role{margin:0;font-size:11px;color:#475569}
.sign-role{margin-top:2px;font-weight:600;color:#334155}
.sign-gap{height:20mm}
.sign-name{margin:0;padding-top:4px;border-top:1px solid #64748b;font-size:12px;font-weight:700;color:#0f172a}
.sign-nip{margin:3px 0 0;font-size:10px;color:#64748b}
.seal-wrap{display:flex;align-items:center;justify-content:center}
.seal{width:32mm;height:32mm;border-radius:999px;border:2px solid #d2aa2a;background:radial-gradient(circle at 30% 30%,#fff9df,#f0df9a);display:flex;align-items:center;justify-content:center;box-shadow:0 0 0 3px #fff,0 0 0 5px #ead9a8}
.seal-in{text-align:center;color:#a16207}
.seal-star{font-size:20px;line-height:1}
.seal-text{font-size:7px;font-weight:800;letter-spacing:.08em;line-height:1.4;margin-top:2px}
@page{size:A4 portrait;margin:8mm}
@media print{
  .no-print,header,aside,nav{display:none!important}
  body{background:#fff!important}
  main{padding:0!important;margin:0!important;overflow:visible!important}
  .piagam-a4{box-shadow:none!important;margin:0!important;width:100%!important;min-height:277mm!important}
}
</style>
@endsection