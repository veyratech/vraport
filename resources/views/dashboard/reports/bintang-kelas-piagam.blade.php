@extends('layouts.app')

@section('title', 'Piagam Bintang Kelas')
@section('header-title', 'Piagam Bintang Kelas')

@section('content')
<div class="space-y-4 no-print action-bar-embed">
    <div class="flex items-center justify-between gap-3">
        @unless(request('embed'))
        <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        @else
        <div></div>
        @endunless
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm">
            <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
        </button>
    </div>
</div>

<div class="mt-4 overflow-auto">
    <div id="piagam-area" class="piagam-a4">
        <div class="frame-left"></div>
        <div class="frame-right"></div>
        <div class="frame-bottom"></div>

        <div class="header-band">
            <div class="header-inner">
                <div class="header-logo">
                    @if(($school->logo ?? null))
                        <img src="{{ asset('storage/' . $school->logo) }}" alt="Logo sekolah" class="logo-img">
                    @else
                        <img src="{{ asset('refrensi/logo-veyra-raport.png') }}" alt="Logo" class="logo-img">
                    @endif
                </div>
                <div class="header-kop">
                    <p class="kop-name">{{ $school->name ?? 'Nama Sekolah' }}</p>
                    <p class="kop-address">{{ $school->address ?? '' }}</p>
                    <p class="kop-address">@if(!empty($school->npsn))NPSN: {{ $school->npsn }}@endif @if(!empty($school->phone)) • Telp: {{ $school->phone }}@endif</p>
                </div>
            </div>
        </div>

        <div class="ribbon-wrap">
            <div class="ribbon-fold left"></div>
            <div class="ribbon">
                <span class="ribbon-text">PIAGAM PENGHARGAAN</span>
            </div>
            <div class="ribbon-fold right"></div>
        </div>

        <div class="content-area">
            <div class="watermark" aria-hidden="true">
                <svg viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="islm" x="0" y="0" width="100" height="100" patternUnits="userSpaceOnUse">
                            <path d="M50 5 L61 35 L95 35 L68 54 L78 86 L50 66 L22 86 L32 54 L5 35 L39 35 Z" fill="none" stroke="#0a6a3a" stroke-width="0.8"/>
                            <circle cx="50" cy="50" r="18" fill="none" stroke="#0a6a3a" stroke-width="0.8"/>
                            <circle cx="50" cy="50" r="30" fill="none" stroke="#0a6a3a" stroke-width="0.5"/>
                        </pattern>
                    </defs>
                    <rect width="400" height="400" fill="url(#islm)"/>
                </svg>
            </div>

            <p class="subtitle">Diberikan kepada:</p>
            <div class="name-line-wrap">
                <p class="recipient-name">{{ $recipient['student']->user->name ?? '-' }}</p>
                <div class="name-line"></div>
            </div>

            <div class="identity-row">
                <div class="photo-box">
                    <span class="photo-label">Foto</span>
                    <span class="photo-size">3 x 4</span>
                </div>
                <div class="biodata">
                    <table class="biodata-table">
                        <tr><td class="bio-key">Kelas</td><td class="bio-sep">:</td><td class="bio-val">{{ $recipient['class'] ?? '-' }}</td></tr>
                        <tr><td class="bio-key">Peringkat</td><td class="bio-sep">:</td><td class="bio-val">Peringkat {{ $recipient['rank'] }} ({{ $scopeLabel ?? 'Gabungan Semua Kelas' }})</td></tr>
                        <tr><td class="bio-key">Akumulasi Nilai</td><td class="bio-sep">:</td><td class="bio-val">{{ number_format($recipient['total'] ?? 0, 2, ',', '.') }}</td></tr>
                        <tr><td class="bio-key">Nilai Rata-Rata</td><td class="bio-sep">:</td><td class="bio-val">{{ number_format($recipient['average'], 2, ',', '.') }}</td></tr>
                        <tr><td class="bio-key">Tahun Ajaran</td><td class="bio-sep">:</td><td class="bio-val">{{ $activeAcademicYear->name ?? '-' }} Semester {{ $activeAcademicYear->semester ?? '-' }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="award-desc">
                <p>
                    Sebagai apresiasi atas prestasi akademik yang diraih dengan perolehan nilai tertinggi
                    {{ isset($class) ? 'di ' . ($class->name ?? 'kelas ini') : 'dari seluruh kelas' }} pada tahun ajaran tersebut.
                </p>
            </div>

            <div class="footer-row">
                <div class="sign-block">
                    <p class="sign-date">&nbsp;</p>
                    <p class="sign-role">Mengetahui, Kepala Sekolah</p>
                    <div class="sign-gap">
                        @if(!empty($school->principal_signature))
                            <img src="{{ asset('storage/' . $school->principal_signature) }}" alt="Tanda tangan kepala sekolah" class="sign-image">
                        @endif
                    </div>
                    <p class="sign-name">{{ $school->principal_name ?? '........................................' }}</p>
                    <p class="sign-nip">@if(!empty($school->principal_nip))NIP. {{ $school->principal_nip }}@else &nbsp; @endif</p>
                </div>
                <div class="sign-block">
                    <p class="sign-date">{{ $school->city ?? '................' }}, {{ now()->translatedFormat('d F Y') }}</p>
                    <p class="sign-role">Wali Kelas {{ $recipient['class'] ?? '' }}</p>
                    <div class="sign-gap"></div>
                    <p class="sign-name">{{ $recipient['student']->class->homeroomTeacher->name ?? '........................................' }}</p>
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
                    <th class="px-6 py-3 text-center">Akumulasi</th>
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
                    <td class="px-6 py-3 text-center font-semibold text-amber-700">{{ number_format($row['total'] ?? 0, 2, ',', '.') }}</td>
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
.piagam-a4{width:210mm;min-height:297mm;margin:0 auto;background:#ffffff;position:relative;box-sizing:border-box;box-shadow:0 10px 30px rgba(15,23,42,.10);overflow:hidden;font-family:'Times New Roman', Georgia, serif;color:#1f2937}
.frame-left,.frame-right,.frame-bottom{position:absolute;z-index:5;background:linear-gradient(180deg,#d8b43a,#f3d86a,#c89b1f);pointer-events:none}
.frame-left{top:52mm;bottom:0;left:0;width:7mm;background:linear-gradient(180deg,#d8b43a,#e8c84e,#c89b1f)}
.frame-right{top:52mm;bottom:0;right:0;width:7mm;background:linear-gradient(180deg,#d8b43a,#e8c84e,#c89b1f)}
.frame-bottom{left:0;right:0;bottom:0;height:7mm;background:linear-gradient(90deg,#c89b1f,#f3d86a,#d8b43a,#f3d86a,#c89b1f)}

.header-band{min-height:52mm;background:linear-gradient(90deg,#0a5a2f 0%,#0f7a45 45%,#4caf50 100%);padding:10mm 16mm 10mm 16mm;position:relative}
.header-inner{display:flex;align-items:center;gap:14px}
.header-logo{width:26mm;height:26mm;flex:0 0 26mm;display:flex;align-items:center;justify-content:center}
.logo-img{width:26mm;height:26mm;object-fit:contain;background:rgba(255,255,255,.08);border-radius:6px;padding:2px}
.header-kop{flex:1;color:#fff}
.kop-name{margin:0;font-size:24px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;line-height:1.2}
.kop-address{margin:4px 0 0;font-size:11px;line-height:1.6;color:rgba(255,255,255,.92)}

.ribbon-wrap{position:relative;margin:-9mm auto 0;width:150mm;height:20mm;z-index:10;display:flex;align-items:flex-start;justify-content:center}
.ribbon{position:relative;width:130mm;height:16mm;background:linear-gradient(180deg,#f0d86a 0%,#d4ad2f 45%,#c0931f 100%);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 8px rgba(0,0,0,.12)}
.ribbon::before,.ribbon::after{content:'';position:absolute;top:0;width:0;height:0;border-top:8mm solid transparent;border-bottom:8mm solid transparent}
.ribbon::before{left:-8mm;border-right:8mm solid #d4ad2f}
.ribbon::after{right:-8mm;border-left:8mm solid #d4ad2f}
.ribbon-fold{width:12mm;height:12mm;background:linear-gradient(180deg,#b88a16,#d8b43a);margin-top:6mm;position:relative}
.ribbon-fold.left{margin-right:-2mm;clip-path:polygon(0 0,100% 0,100% 100%,0 100%,25% 50%)}
.ribbon-fold.right{margin-left:-2mm;clip-path:polygon(0 0,100% 0,75% 50%,100% 100%,0 100%)}
.ribbon-text{font-size:20px;font-weight:800;letter-spacing:.18em;color:#5a4308;text-transform:uppercase}

.content-area{position:relative;padding:16mm 20mm 14mm 20mm;min-height:225mm}
.watermark{position:absolute;inset:70mm 25mm 35mm 25mm;opacity:.05;pointer-events:none;display:flex;align-items:center;justify-content:center}
.watermark svg{width:100%;height:100%}

.subtitle{text-align:center;margin:2mm 0 0;font-size:14px;color:#475569;font-style:italic}
.name-line-wrap{margin:10mm auto 0;max-width:130mm;text-align:center}
.recipient-name{margin:0;font-size:34px;line-height:1.2;font-weight:700;color:#1f2937;min-height:14mm}
.name-line{margin-top:2mm;height:1px;background:#4b5563}

.identity-row{margin-top:14mm;display:flex;gap:14mm;align-items:flex-start}
.photo-box{width:24mm;min-width:24mm;height:32mm;border:1px solid #94a3b8;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#94a3b8;background:#fafafa}
.photo-label{font-size:11px}
.photo-size{font-size:10px;margin-top:2px}
.biodata{flex:1;padding-top:2mm}
.biodata-table{width:100%;border-collapse:collapse;font-size:13px}
.biodata-table td{padding:3px 0;vertical-align:top}
.bio-key{width:38mm;color:#374151}
.bio-sep{width:8mm;text-align:center;color:#374151}
.bio-val{color:#111827;font-weight:500}

.award-desc{margin-top:16mm;max-width:150mm}
.award-desc p{margin:0;font-size:13px;line-height:1.9;color:#475569;text-align:justify}

.footer-row{margin-top:18mm;display:flex;justify-content:space-between;gap:20mm;padding-right:4mm}
.sign-block{width:70mm;text-align:center}
.sign-date,.sign-role{margin:0;font-size:12px;color:#334155}
.sign-role{margin-top:2px}
.sign-gap{height:22mm;display:flex;align-items:flex-end;justify-content:center}
.sign-image{max-height:20mm;max-width:55mm;object-fit:contain}
.sign-name{margin:0;padding-top:4px;border-top:1px solid #4b5563;font-size:12px;font-weight:700;color:#111827}
.sign-nip{margin:3px 0 0;font-size:11px;color:#475569}

@page{size:A4 portrait;margin:0}
@media print{
  .no-print,header,aside,nav{display:none!important}
  body{background:#fff!important}
  main{padding:0!important;margin:0!important;overflow:visible!important}
  .piagam-a4{box-shadow:none!important;margin:0!important;width:210mm!important;min-height:297mm!important}
}
</style>
@if(request('embed'))
<style>
html,body{background:#d7e5df !important; margin:0 !important; padding:0 !important; height:100% !important; overflow:hidden !important;}
main{padding:0 !important; margin:0 !important; height:100vh !important; overflow:hidden !important;}
.mt-4.overflow-auto{padding:10px !important; margin:0 !important; overflow:hidden !important; height:100vh !important; display:flex !important; align-items:flex-start !important; justify-content:center !important;}
.no-print.action-bar-embed{display:none !important;}
.piagam-a4{box-shadow:0 18px 50px rgba(15,23,42,.22) !important;}
</style>
<script>
function fitPiagam(){
  const el=document.querySelector('.piagam-a4'); if(!el) return;
  const padW=16, padH=16;
  const availW = (document.documentElement.clientWidth || window.innerWidth) - padW;
  const availH = (document.documentElement.clientHeight || window.innerHeight) - padH;
  const w = el.offsetWidth;
  const h = el.offsetHeight;
  const scale = Math.min(availW / w, availH / h, 1.6);
  el.style.transformOrigin = 'top center';
  el.style.transform = 'scale(' + scale + ')';
  el.style.marginBottom = ((h * scale) - h + 8) + 'px';
  el.style.marginLeft = 'auto';
  el.style.marginRight = 'auto';
}
window.addEventListener('load', fitPiagam);
window.addEventListener('resize', fitPiagam);
setTimeout(fitPiagam, 150);
setTimeout(fitPiagam, 500);
</script>
@endif
@endsection