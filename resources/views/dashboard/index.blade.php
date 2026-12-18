@extends('layouts.app')

@section('title', 'Dashboard - ' . (auth()->user()->school->name ?? 'Veyra Educate'))
@section('header-title', $isSuperAdmin ? 'Ringkasan Platform Veyra Educate' : 'Dashboard ' . (auth()->user()->school->name ?? 'E-Rapor'))

@push('styles')
<style>
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.08); }
    .stat-card { transition: all 0.2s ease; }
</style>
@endpush

@section('content')
<div class="space-y-6">

    @if($isSuperAdmin)
        {{-- ================= SUPER ADMIN VEYRA EDUCATE VIEW ================= --}}
        <div class="bg-gradient-to-r from-[#0f5f4a] via-[#1a8a63] to-[#2ea879] p-6 rounded-2xl text-white shadow-lg flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-xs font-semibold uppercase tracking-wider mb-2">
                    Super Admin Console &bull; Veyra Educate
                </span>
                <h2 class="text-2xl font-bold">Ringkasan Eksekutif Platform</h2>
                <p class="text-emerald-50/85 text-xs sm:text-sm mt-1">Pantau kemitraan lembaga, status lisensi, aktivitas rapor digital, dan kontrol platform secara menyeluruh.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="openAnnouncementModal()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white rounded-xl text-xs font-bold transition border border-white/20 shadow-sm">
                    <i class="fa-solid fa-bullhorn text-amber-300"></i>
                    <span>Broadcast Pengumuman</span>
                </button>

                <a href="{{ route('schools.export') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-xs font-bold transition shadow-sm">
                    <i class="fa-solid fa-file-csv"></i>
                    <span>Ekspor CSV</span>
                </a>

                <a href="{{ route('schools.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-400 hover:bg-amber-300 text-gray-900 rounded-xl text-xs font-bold shadow-md transition whitespace-nowrap">
                    <i class="fa-solid fa-school-flag"></i>
                    <span>Kelola Lembaga ({{ $stats['total_schools'] }})</span>
                </a>
            </div>
        </div>

        {{-- Super Admin Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Total Lembaga Mitra</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['total_schools'] }}</p>
                        <p class="text-xs text-emerald-600 mt-1 font-semibold flex items-center gap-1">
                            <i class="fa-solid fa-check"></i> {{ $stats['active_schools'] }} aktif &bull; {{ $stats['trial_schools'] }} trial
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-school-flag"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Total Siswa Terdaftar</p>
                        <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_students']) }}</p>
                        <p class="text-xs text-teal-700 mt-1 font-semibold">Di seluruh sekolah mitra</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Total Guru & Staf</p>
                        <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_teachers']) }}</p>
                        <p class="text-xs text-emerald-600 mt-1 font-semibold">Tersebar di {{ $stats['total_classes'] }} rombel</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Status Rapor Digital</p>
                        <p class="text-3xl font-bold text-emerald-600">{{ number_format($stats['locked_reports']) }}</p>
                        <p class="text-xs text-amber-500 mt-1 font-semibold">{{ number_format($stats['pending_reports']) }} masih draf/pending</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-file-shield"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Two-Column Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left Column (2 spans): Lembaga Mitra Terbaru --}}
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <div>
                        <h3 class="font-bold text-gray-800 text-sm">Lembaga Mitra Baru Mendaftar</h3>
                        <p class="text-xs text-gray-400">Pendaftaran terbaru beserta akses penyamaran admin.</p>
                    </div>
                    <a href="{{ route('schools.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline flex items-center gap-1">
                        <span>Lihat Semua ({{ $stats['total_schools'] }})</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-gray-50 text-gray-500 uppercase font-semibold">
                            <tr>
                                <th class="py-3 px-5">Lembaga</th>
                                <th class="py-3 px-5">NPSN & Jenjang</th>
                                <th class="py-3 px-5 text-center">Siswa & Kelas</th>
                                <th class="py-3 px-5 text-center">Status</th>
                                <th class="py-3 px-5 text-center">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentSchools as $sch)
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="py-3 px-5">
                                    <a href="{{ route('schools.show', $sch->id) }}" class="font-bold text-gray-800 hover:text-emerald-700 transition flex items-center gap-1.5">
                                        <span>{{ $sch->name }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-gray-300"></i>
                                    </a>
                                    <div class="text-[10px] text-gray-400 font-mono mt-0.5">Kode: {{ $sch->code }}</div>
                                </td>
                                <td class="py-3 px-5">
                                    <div class="font-medium text-gray-800">{{ $sch->npsn ?? '-' }}</div>
                                    <span class="text-[9px] font-bold bg-emerald-50 text-emerald-700 px-1.5 py-0.5 rounded">{{ $sch->level }}</span>
                                </td>
                                <td class="py-3 px-5 text-center">
                                    <span class="font-bold text-emerald-700">{{ $sch->students_count }}</span> Siswa &bull;
                                    <span class="font-bold text-purple-600">{{ $sch->classes_count }}</span> Kelas
                                </td>
                                <td class="py-3 px-5 text-center">
                                    @if($sch->status === 'active')
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-700">Aktif</span>
                                    @elseif($sch->status === 'trial')
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-700">Trial</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-gray-100 text-gray-500">Non-Aktif</span>
                                    @endif
                                </td>
                                <td class="py-3 px-5 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        {{-- Impersonate button --}}
                                        <form method="POST" action="{{ route('schools.impersonate', $sch->id) }}" class="inline"
                                            onsubmit="return confirm('Masuk sementara sebagai Admin {{ $sch->name }}?')">
                                            @csrf
                                            <button type="submit" class="px-2 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 text-[10px] font-bold rounded-md transition" title="Masuk sebagai Admin Lembaga">
                                                <i class="fa-solid fa-user-ninja"></i> Login
                                            </button>
                                        </form>

                                        {{-- Detail --}}
                                        <a href="{{ route('schools.show', $sch->id) }}" class="px-2 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold rounded-md transition" title="Lihat Profil">
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-gray-400">Belum ada lembaga terdaftar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Right Column (1 span): System Announcements & Activity Logs --}}
            <div class="space-y-6">

                {{-- Broadcast Announcement Status Box --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-bullhorn text-amber-500"></i>
                            <h4 class="font-bold text-gray-800 text-xs uppercase tracking-wider">Broadcast Pengumuman</h4>
                        </div>
                        @if($announcement['is_active'])
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 animate-pulse">Tayang</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500">Mati</span>
                        @endif
                    </div>

                    <div class="mt-3 text-xs">
                        @if($announcement['is_active'] && !empty($announcement['message']))
                            <p class="font-bold text-gray-800">{{ $announcement['title'] ?: 'Pengumuman Penting' }}</p>
                            <p class="text-gray-600 text-[11px] mt-1 line-clamp-2 leading-relaxed">{{ $announcement['message'] }}</p>
                        @else
                            <p class="text-gray-400 text-xs italic">Saat ini tidak ada pengumuman broadcast yang aktif ke sekolah.</p>
                        @endif

                        <button type="button" onclick="openAnnouncementModal()"
                            class="mt-3.5 w-full py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-bold rounded-lg border border-gray-200 transition">
                            Atur Broadcast Pengumuman
                        </button>
                    </div>
                </div>

                {{-- Activity Logs Audit Trail --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-clock-rotate-left text-emerald-700"></i>
                            <h4 class="font-bold text-gray-800 text-xs uppercase tracking-wider">Log Aktivitas Platform</h4>
                        </div>
                    </div>

                    <div class="space-y-3.5 max-h-80 overflow-y-auto pr-1">
                        @forelse($recentActivities as $act)
                        <div class="flex items-start gap-2.5 text-xs">
                            <div class="w-6 h-6 rounded-md bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-0.5 text-[11px]">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 font-medium text-[11px] leading-tight">{{ $act->description }}</p>
                                <div class="flex items-center gap-2 text-[10px] text-gray-400 mt-1">
                                    <span>{{ $act->created_at->diffForHumans() }}</span>
                                    @if($act->school)
                                        <span>&bull;</span>
                                        <span class="text-emerald-700 font-semibold">{{ $act->school->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-xs text-gray-400 text-center py-4">Belum ada catatan log aktivitas.</p>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>

        {{-- MODAL BROADCAST PENGUMUMAN --}}
        <div id="announcementModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                            <i class="fa-solid fa-bullhorn text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-800">Broadcast Pengumuman Sistem</h3>
                            <p class="text-[11px] text-gray-500">Pesan akan muncul di bagian atas dashboard seluruh admin & guru.</p>
                        </div>
                    </div>
                    <button onclick="closeAnnouncementModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('announcements.update') }}" class="space-y-4 mt-4">
                    @csrf

                    <div class="flex items-center gap-2 p-3 bg-amber-50 rounded-xl border border-amber-200">
                        <input type="checkbox" id="is_active_toggle" name="is_active" value="1" {{ $announcement['is_active'] ? 'checked' : '' }}
                            class="w-4 h-4 text-emerald-700 rounded border-gray-300 focus:ring-emerald-500">
                        <label for="is_active_toggle" class="text-xs font-bold text-amber-900 cursor-pointer">
                            Aktifkan & Tayangkan Pengumuman Sekarang
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tipe Pesan</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="info" {{ $announcement['type'] === 'info' ? 'selected' : '' }}>Informasi (Biru)</option>
                            <option value="warning" {{ $announcement['type'] === 'warning' ? 'selected' : '' }}>Peringatan / Maintenance (Kuning)</option>
                            <option value="success" {{ $announcement['type'] === 'success' ? 'selected' : '' }}>Pengumuman Sukses / Rilis Fitur (Hijau)</option>
                            <option value="danger" {{ $announcement['type'] === 'danger' ? 'selected' : '' }}>Penting / Mendesak (Merah)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Judul Pengumuman</label>
                        <input type="text" name="title" value="{{ $announcement['title'] }}" placeholder="Contoh: Jadwal Maintenance Server & Batas Akhir Nilai"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Isi Pesan Pengumuman</label>
                        <textarea name="message" rows="3" placeholder="Tuliskan pesan yang ingin disampaikan ke seluruh sekolah mitra..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-emerald-500">{{ $announcement['message'] }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                        <button type="button" onclick="closeAnnouncementModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow-sm transition">
                            Simpan Pengumuman
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openAnnouncementModal() {
                document.getElementById('announcementModal').classList.remove('hidden');
                document.getElementById('announcementModal').classList.add('flex');
            }
            function closeAnnouncementModal() {
                document.getElementById('announcementModal').classList.add('hidden');
                document.getElementById('announcementModal').classList.remove('flex');
            }
        </script>

    @elseif(auth()->user()->role === 'teacher')
        {{-- ================= TEACHER VIEW ================= --}}
        @php
            $hour = now()->hour;
            $greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
            $fullName = auth()->user()->name ?? 'Guru';
            $subjectLabel = collect($teacherSubjectNames ?? [])->filter()->take(2)->implode(', ');
            if ($subjectLabel === '') { $subjectLabel = 'Guru'; } else { $subjectLabel = 'Guru ' . $subjectLabel; }
            $notifCount = collect($teacherActivities ?? [])->count();
            $completeness = (int) ($stats['teacher_completeness'] ?? 0);
            $statsCards = [
                ['label' => 'Kelas Aktif', 'value' => number_format($stats['teacher_classes'] ?? 0), 'icon' => 'fa-chalkboard-user', 'tone' => 'emerald', 'sub' => 'Kelas yang Anda ampu'],
                ['label' => 'Jumlah Siswa', 'value' => number_format($stats['teacher_students'] ?? 0), 'icon' => 'fa-user-graduate', 'tone' => 'teal', 'sub' => 'Siswa di kelas Anda'],
                ['label' => 'Data Lengkap', 'value' => $completeness . '%', 'icon' => 'fa-circle-check', 'tone' => 'amber', 'sub' => 'Kelengkapan nilai'],
                ['label' => 'Penilaian Bulan Ini', 'value' => number_format($stats['teacher_scores_this_month'] ?? 0), 'icon' => 'fa-pen-to-square', 'tone' => 'sky', 'sub' => 'Nilai diperbarui'],
            ];
            $toneMap = [
                'emerald' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'ring' => 'ring-emerald-100', 'bar' => 'from-emerald-500 to-teal-400'],
                'teal' => ['bg' => 'bg-teal-50', 'text' => 'text-teal-600', 'ring' => 'ring-teal-100', 'bar' => 'from-teal-500 to-cyan-400'],
                'amber' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'ring' => 'ring-amber-100', 'bar' => 'from-amber-400 to-orange-400'],
                'sky' => ['bg' => 'bg-sky-50', 'text' => 'text-sky-600', 'ring' => 'ring-sky-100', 'bar' => 'from-sky-500 to-blue-400'],
            ];
        @endphp

        <div class="space-y-4 sm:space-y-5">
            {{-- Hero / Banner --}}
            <div class="relative overflow-hidden rounded-[28px] border border-emerald-200/60 bg-gradient-to-br from-[#0a5a43] via-[#148a62] to-[#67d3a7] p-5 sm:p-7 text-white shadow-lg">
                <div class="absolute -right-16 -top-16 h-44 w-44 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -left-10 bottom-0 h-36 w-36 rounded-full bg-emerald-200/10 blur-2xl"></div>
                <div class="absolute right-6 top-6 hidden sm:flex h-24 w-24 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15">
                    <i class="fa-solid fa-chart-column text-4xl text-white/70"></i>
                </div>
                <div class="relative">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.18em] text-emerald-50 ring-1 ring-white/15">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-200"></span>VEYRA RAPORT
                            </p>
                            <p class="mt-4 text-[13px] sm:text-sm text-emerald-50/80">{{ $greeting }},</p>
                            <h2 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight leading-tight">{{ $fullName }}</h2>
                            <p class="mt-1 text-[13px] sm:text-sm text-emerald-50/85">{{ $subjectLabel }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <div class="relative flex h-10 w-10 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/15">
                                <i class="fa-regular fa-bell"></i>
                                @if($notifCount > 0)
                                    <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-amber-400 px-1 text-[10px] font-bold text-amber-950 ring-2 ring-[#148a62]">{{ $notifCount }}</span>
                                @endif
                            </div>
                            <div class="hidden sm:flex h-10 w-10 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/15 font-bold">{{ strtoupper(substr($fullName, 0, 1)) }}</div>
                        </div>
                    </div>

                    <div class="mt-6 max-w-xl">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-100/75">Dashboard Guru</p>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold leading-tight">Kelola nilai dan rapor dengan mudah, <span class="text-[#bff3dd]">untuk pendidikan yang lebih baik.</span></h3>
                        <p class="mt-2 text-[13px] sm:text-sm text-emerald-50/80 leading-relaxed">Pantau progres penilaian, rekap rapor, dan Projek P5 dari satu tempat.</p>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-[11px] font-medium ring-1 ring-white/15"><i class="fa-regular fa-calendar"></i>{{ $stats['academic_year'] }} • Semester {{ $stats['semester'] }}</span>
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-[11px] font-medium ring-1 ring-white/15"><i class="fa-regular fa-clock"></i>{{ now()->translatedFormat('d M Y') }}</span>
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach($statsCards as $card)
                    @php $t = $toneMap[$card['tone']]; @endphp
                    <div class="stat-card rounded-2xl border border-gray-100 bg-white p-4 sm:p-5 shadow-sm min-w-0">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[11px] sm:text-xs font-medium text-gray-500 leading-snug">{{ $card['label'] }}</p>
                                <p class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-gray-900">{{ $card['value'] }}</p>
                                <p class="mt-1 text-[10px] sm:text-[11px] text-gray-400 leading-snug">{{ $card['sub'] }}</p>
                            </div>
                            <div class="flex h-10 w-10 sm:h-11 sm:w-11 shrink-0 items-center justify-center rounded-2xl {{ $t['bg'] }} {{ $t['text'] }} ring-1 {{ $t['ring'] }}">
                                <i class="fa-solid {{ $card['icon'] }}"></i>
                            </div>
                        </div>
                        <div class="mt-4 h-1.5 w-full rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-1.5 rounded-full bg-gradient-to-r {{ $t['bar'] }}" style="width: {{ $card['label'] === 'Data Lengkap' ? $completeness : min(100, max(18, (int) filter_var($card['value'], FILTER_SANITIZE_NUMBER_INT))) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Main menu shortcuts --}}
            <div>
                <div class="flex items-center justify-between gap-3 mb-3">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-gray-800">Menu Utama</h3>
                        <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5">Akses cepat fitur yang sering digunakan.</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <a href="{{ route('dashboard') }}" class="group rounded-2xl border border-emerald-100 bg-white p-4 sm:p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md min-w-0 {{ request()->routeIs('dashboard') ? 'ring-2 ring-emerald-200' : '' }}">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100 group-hover:bg-emerald-600 group-hover:text-white transition"><i class="fa-solid fa-house text-lg"></i></div>
                        <p class="mt-4 text-sm font-semibold text-gray-800">Dashboard</p>
                        <p class="mt-1 text-[11px] text-gray-500 leading-relaxed">Ringkasan aktivitas guru.</p>
                    </a>
                    <a href="{{ route('scores.index') }}" class="group rounded-2xl border border-sky-100 bg-white p-4 sm:p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md min-w-0">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 ring-1 ring-sky-100 group-hover:bg-sky-600 group-hover:text-white transition"><i class="fa-solid fa-pen-to-square text-lg"></i></div>
                        <p class="mt-4 text-sm font-semibold text-gray-800">Input Nilai</p>
                        <p class="mt-1 text-[11px] text-gray-500 leading-relaxed">Kelola nilai asesmen siswa.</p>
                    </a>
                    <a href="{{ route('reports.index') }}" class="group rounded-2xl border border-amber-100 bg-white p-4 sm:p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md min-w-0">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-100 group-hover:bg-amber-500 group-hover:text-white transition"><i class="fa-solid fa-file-lines text-lg"></i></div>
                        <p class="mt-4 text-sm font-semibold text-gray-800">Rekap Rapor</p>
                        <p class="mt-1 text-[11px] text-gray-500 leading-relaxed">Pantau dan cetak rapor.</p>
                    </a>
                    <a href="{{ route('p5.index') }}" class="group rounded-2xl border border-violet-100 bg-white p-4 sm:p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md min-w-0">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-50 text-violet-600 ring-1 ring-violet-100 group-hover:bg-violet-600 group-hover:text-white transition"><i class="fa-solid fa-shapes text-lg"></i></div>
                        <p class="mt-4 text-sm font-semibold text-gray-800">Projek P5</p>
                        <p class="mt-1 text-[11px] text-gray-500 leading-relaxed">Projek Profil Pelajar Pancasila.</p>
                    </a>
                </div>
            </div>

            {{-- Recent activity + summary --}}
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-6">
                <div class="xl:col-span-2 rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 sm:px-6 py-4">
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-gray-800">Aktivitas Terbaru</h3>
                            <p class="mt-0.5 text-[11px] sm:text-xs text-gray-500">Aktivitas terbaru dari akun Anda.</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-100">Realtime</span>
                    </div>
                    <div class="p-5 sm:p-6">
                        @php
                            $timeline = collect($teacherActivities ?? [])->take(6);
                        @endphp
                        @if($timeline->count() > 0)
                            <div class="space-y-4">
                                @foreach($timeline as $act)
                                    <div class="flex gap-3 sm:gap-4">
                                        <div class="flex flex-col items-center">
                                            <div class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100 shrink-0">
                                                <i class="fa-solid fa-clock-rotate-left text-sm"></i>
                                            </div>
                                            @if(!$loop->last)
                                                <div class="mt-2 w-px flex-1 bg-emerald-100"></div>
                                            @endif
                                        </div>
                                        <div class="min-w-0 pb-1">
                                            <p class="text-sm font-semibold text-gray-800 leading-snug">{{ $act->description ?: ucfirst(str_replace('_', ' ', $act->action)) }}</p>
                                            <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] text-gray-500">
                                                <span class="inline-flex items-center gap-1"><i class="fa-regular fa-clock"></i>{{ $act->created_at?->diffForHumans() ?? '-' }}</span>
                                                <span class="text-gray-300">•</span>
                                                <span class="inline-flex items-center gap-1"><i class="fa-solid fa-circle-check text-emerald-500"></i>{{ ucfirst(str_replace('_', ' ', $act->action)) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50/70 px-6 py-10 text-center">
                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-gray-400 ring-1 ring-gray-100 shadow-sm"><i class="fa-regular fa-clipboard"></i></div>
                                <p class="text-sm font-semibold text-gray-700">Belum ada aktivitas terbaru</p>
                                <p class="mt-1 text-xs text-gray-500 leading-relaxed">Aktivitas input nilai dan pengelolaan rapor Anda akan muncul di sini.</p>
                                <a href="{{ route('scores.index') }}" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition">Mulai Input Nilai <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                    <div class="border-b border-gray-100 px-5 sm:px-6 py-4">
                        <h3 class="text-sm sm:text-base font-bold text-gray-800">Ringkasan Rapor</h3>
                        <p class="mt-0.5 text-[11px] sm:text-xs text-gray-500">Progres rapor sekolah.</p>
                    </div>
                    <div class="p-5 sm:p-6 space-y-5">
                        <div>
                            <div class="flex items-center justify-between text-sm"><span class="text-gray-600">Rapor Terkunci</span><span class="font-semibold text-emerald-700">{{ $stats['locked_reports'] }} <span class="text-gray-400 font-normal">({{ $stats['locked_percentage'] }}%)</span></span></div>
                            <div class="mt-2 h-2.5 w-full rounded-full bg-gray-100"><div class="h-2.5 rounded-full bg-gradient-to-r from-emerald-500 to-teal-400" style="width: {{ $stats['locked_percentage'] }}%"></div></div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between text-sm"><span class="text-gray-600">Rapor Draf</span><span class="font-semibold text-amber-700">{{ $stats['pending_reports'] }} <span class="text-gray-400 font-normal">({{ $stats['pending_percentage'] }}%)</span></span></div>
                            <div class="mt-2 h-2.5 w-full rounded-full bg-gray-100"><div class="h-2.5 rounded-full bg-gradient-to-r from-amber-400 to-orange-400" style="width: {{ $stats['pending_percentage'] }}%"></div></div>
                        </div>
                        <div class="rounded-xl bg-emerald-50/70 border border-emerald-100 p-4">
                            <p class="text-xs font-semibold text-emerald-900">Tips guru</p>
                            <p class="mt-1 text-[11px] leading-relaxed text-emerald-800/80">Lengkapi nilai asesmen secara berkala agar rekap rapor dan proses penguncian berjalan lancar.</p>
                        </div>
                        <div class="space-y-2 pt-1 text-xs">
                            <div class="flex items-center justify-between text-gray-500"><span>Total berkas rapor</span><span class="font-semibold text-gray-800">{{ $stats['total_reports'] }}</span></div>
                            <div class="flex items-center justify-between text-gray-500"><span>Penilaian bulan ini</span><span class="font-semibold text-gray-800">{{ number_format($stats['teacher_scores_this_month'] ?? 0) }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- ================= SCHOOL ADMIN VIEW ================= --}}

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Siswa</p>
                        <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_students']) }}</p>
                        <p class="text-xs text-emerald-700 mt-1 font-medium">Siswa terdaftar</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                        <i class="fa-solid fa-user-graduate text-emerald-700 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Rombel / Kelas</p>
                        <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_classes']) }}</p>
                        <p class="text-xs text-gray-400 mt-1">Kelas aktif</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                        <i class="fa-solid fa-school text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Guru</p>
                        <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_teachers']) }}</p>
                        <p class="text-xs text-emerald-600 mt-1 font-medium">Pendidik aktif</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <i class="fa-solid fa-chalkboard-user text-emerald-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Tahun Ajaran Aktif</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['academic_year'] }}</p>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700 mt-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Semester {{ $stats['semester'] }}
                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center">
                        <i class="fa-solid fa-calendar-check text-amber-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Activity & Summary --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Aktivitas Penilaian Terkini</h3>
                    <span class="text-xs text-gray-400">Realtime database</span>
                </div>
                <div class="p-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b border-gray-100">
                                <th class="pb-3 font-medium">Siswa</th>
                                <th class="pb-3 font-medium">Kelas</th>
                                <th class="pb-3 font-medium">Mapel</th>
                                <th class="pb-3 font-medium text-center">Nilai</th>
                                <th class="pb-3 font-medium text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($recentScores as $score)
                            @php
                                $studentClass = $score->student->class->name ?? null;
                                $assessmentClass = $score->assessment->teacherSubjectClass->class->name ?? null;
                                $classMismatch = $studentClass && $assessmentClass && $studentClass !== $assessmentClass;
                            @endphp
                            <tr>
                                <td class="py-3 font-medium text-gray-800">{{ $score->student->user->name ?? '-' }}</td>
                                <td class="py-3 text-gray-500">
                                    <div>{{ $studentClass ?? $assessmentClass ?? '-' }}</div>
                                    @if($classMismatch)
                                        <div class="text-[10px] text-amber-600 mt-0.5" title="Data nilai ini tercatat pada asesmen kelas {{ $assessmentClass }}, tapi data siswa sekarang berada di kelas {{ $studentClass }}.">Nilai dari kelas: {{ $assessmentClass }}</div>
                                    @endif
                                </td>
                                <td class="py-3 text-gray-500">{{ $score->assessment->teacherSubjectClass->subject->name ?? '-' }}</td>
                                <td class="py-3 text-center">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-semibold">
                                        {{ number_format($score->score, 2, ',', '.') }}
                                    </span>
                                </td>
                                <td class="py-3 text-gray-400 text-xs text-right">{{ $score->updated_at?->diffForHumans() ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-gray-400">Belum ada aktivitas input nilai terkini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Ringkasan Rapor</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Rapor Sah (Dikunci)</span>
                        <span class="text-sm font-semibold text-emerald-600">{{ $stats['locked_reports'] }} ({{ $stats['locked_percentage'] }}%)</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-emerald-500 h-2 rounded-full transition-all duration-500" style="width: {{ $stats['locked_percentage'] }}%"></div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Rapor Draf (Belum Kunci)</span>
                        <span class="text-sm font-semibold text-amber-600">{{ $stats['pending_reports'] }} ({{ $stats['pending_percentage'] }}%)</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-amber-500 h-2 rounded-full transition-all duration-500" style="width: {{ $stats['pending_percentage'] }}%"></div>
                    </div>

                    <hr class="border-gray-100">

                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>Total Rapor</span>
                        <span class="font-semibold text-gray-800">{{ $stats['total_reports'] }} berkas</span>
                    </div>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>Tahun Ajaran</span>
                        <span class="font-semibold text-gray-800">{{ $stats['academic_year'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Top 10 Students Leaderboard --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-amber-500/5 via-blue-500/5 to-transparent">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg font-bold shadow-sm">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-base">Peringkat 10 Besar Siswa Terbaik</h3>
                        <p class="text-xs text-gray-500">Berdasarkan kalkulasi nilai rata-rata akhir akademik pada semester aktif.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                        <i class="fa-solid fa-crown text-amber-600"></i>
                        Top 10 Siswa
                    </span>
                    <a href="{{ route('reports.index') }}" class="text-xs text-emerald-700 font-semibold hover:underline">
                        Buku Leger Lengkap &rarr;
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-600 uppercase font-semibold text-xs border-b border-gray-100">
                        <tr>
                            <th class="py-3.5 px-6 text-center w-20">Peringkat</th>
                            <th class="py-3.5 px-6">Identitas Siswa</th>
                            <th class="py-3.5 px-6">NIS / NISN</th>
                            <th class="py-3.5 px-6">Rombel Kelas</th>
                            <th class="py-3.5 px-6 text-center">Gender</th>
                            <th class="py-3.5 px-6 text-center">Nilai Rata-Rata</th>
                            <th class="py-3.5 px-6 text-center">Predikat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($topStudents as $index => $ts)
                        <tr class="hover:bg-amber-50/30 transition {{ $index < 3 ? 'bg-amber-50/10' : '' }}">
                            <td class="py-4 px-6 text-center">
                                @if($index === 0)
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-tr from-yellow-500 to-amber-300 text-white font-bold text-sm shadow-md shadow-amber-500/20" title="Juara 1">
                                        🥇
                                    </span>
                                @elseif($index === 1)
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-tr from-gray-400 to-slate-200 text-gray-800 font-bold text-sm shadow-md shadow-gray-400/20" title="Juara 2">
                                        🥈
                                    </span>
                                @elseif($index === 2)
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-tr from-amber-700 to-amber-600 text-white font-bold text-sm shadow-md shadow-amber-700/20" title="Juara 3">
                                        🥉
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-gray-100 text-gray-700 font-bold text-xs">
                                        #{{ $index + 1 }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 font-semibold text-gray-800">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 text-emerald-700 flex items-center justify-center font-bold text-xs">
                                        {{ strtoupper(substr($ts['name'], 0, 1)) }}
                                    </div>
                                    <span>{{ $ts['name'] }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-xs font-mono text-gray-800 font-medium">{{ $ts['nis'] }}</div>
                                <div class="text-[11px] font-mono text-gray-400">{{ $ts['nisn'] }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-blue-100">
                                    {{ $ts['class_name'] }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($ts['gender'] === 'L')
                                    <span class="px-2 py-0.5 rounded text-xs font-medium bg-indigo-50 text-indigo-700">Laki-Laki</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-xs font-medium bg-pink-50 text-pink-700">Perempuan</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="text-base font-bold text-gray-900 font-mono">
                                    {{ number_format($ts['average_score'], 2, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($ts['average_score'] >= 85)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        A (Istimewa)
                                    </span>
                                @elseif($ts['average_score'] >= 75)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                        B (Amat Baik)
                                    </span>
                                @elseif($ts['average_score'] >= 65)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        C (Cukup)
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                        D (Perlu Bimbingan)
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">
                                <i class="fa-solid fa-trophy text-3xl mb-2 text-gray-300 block"></i>
                                Belum ada data nilai asesmen yang mencukupi untuk pemeringkatan siswa.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
