@extends('layouts.app')

@section('header-title', 'Kelola Target & Nilai Projek P5')

@section('content')
<div class="space-y-6">

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl flex items-center justify-between text-emerald-800 shadow-sm animate-fade-in">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                <span class="text-sm font-semibold">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    {{-- Top Navigation & Info Card --}}
    <div class="bg-white rounded-2xl border border-gray-200/80 p-6 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-gray-100">
            <div>
                <div class="flex items-center gap-2 text-xs text-gray-500 mb-1.5">
                    <a href="{{ route('p5.index', ['class_id' => $project->class_id]) }}" class="hover:text-primary flex items-center gap-1 text-primary font-bold">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Projek
                    </a>
                    <span>&bull;</span>
                    <span class="px-2 py-0.5 bg-blue-50 text-blue-700 rounded font-semibold">Kelas {{ $project->class->name }}</span>
                    <span>&bull;</span>
                    <span class="px-2 py-0.5 bg-amber-50 text-amber-800 rounded font-semibold">{{ $project->theme }}</span>
                </div>
                <h1 class="text-xl font-black text-gray-900">{{ $project->title }}</h1>
                @if($project->description)
                    <p class="text-xs text-gray-500 mt-1 max-w-3xl leading-relaxed">{{ $project->description }}</p>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <button type="button" onclick="openAddTargetModal()"
                    class="inline-flex items-center gap-2 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Tambah Target Dimensi</span>
                </button>

                <a href="{{ route('p5.download-zip', $project->id) }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold shadow-sm transition"
                    title="Unduh seluruh lembar rapor P5 kelas ini dalam format arsip .ZIP">
                    <i class="fa-solid fa-file-zipper text-amber-400"></i>
                    <span>Unduh Semua Rapor P5 (.zip)</span>
                </a>
            </div>
        </div>

        {{-- Meta Badges --}}
        <div class="pt-4 flex flex-wrap items-center gap-4 text-xs text-gray-600">
            <div>
                <span class="text-gray-400">Fasilitator / Koordinator:</span>
                <span class="font-bold text-gray-800 ml-1">{{ $project->facilitator->name ?? 'Wali Kelas' }}</span>
            </div>
            <div class="h-4 w-px bg-gray-200"></div>
            <div>
                <span class="text-gray-400">Jumlah Siswa:</span>
                <span class="font-bold text-gray-800 ml-1">{{ $students->count() }} Siswa</span>
            </div>
            <div class="h-4 w-px bg-gray-200"></div>
            <div>
                <span class="text-gray-400">Target Capaian:</span>
                <span class="font-bold text-primary ml-1">{{ $targets->count() }} Sub-elemen Dimensi</span>
            </div>
        </div>
    </div>

    {{-- Section 1: Daftar Target Dimensi & Sub-elemen --}}
    <div class="bg-white rounded-2xl border border-gray-200/80 p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-bullseye text-primary"></i> Target Dimensi & Sub-elemen Projek
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Dimensi dan sub-elemen profil pelajar Pancasila yang diobservasi dan dinilai pada projek ini</p>
            </div>
            @if($targets->isNotEmpty())
                <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-lg">
                    {{ $targets->count() }} Target Aktif
                </span>
            @endif
        </div>

        @if($targets->isEmpty())
            <div class="p-6 bg-amber-50/50 border border-dashed border-amber-200 rounded-xl text-center">
                <i class="fa-solid fa-circle-exclamation text-amber-500 text-2xl mb-2"></i>
                <p class="text-xs font-bold text-amber-900">Belum ada target dimensi & sub-elemen yang ditentukan untuk projek ini.</p>
                <p class="text-[11px] text-amber-700 mt-0.5 mb-3">Pilih minimal 1 target dimensi untuk memulai penilaian asesmen siswa.</p>
                <button type="button" onclick="openAddTargetModal()"
                    class="px-3.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-slate-950 rounded-lg text-xs font-bold shadow-sm transition inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-plus"></i> Tambah Target Sekarang
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($targets as $index => $target)
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex items-start justify-between gap-3 hover:bg-slate-100/70 transition">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-primary/10 text-primary font-bold text-[10px] flex items-center justify-center">
                                    {{ $index + 1 }}
                                </span>
                                <span class="text-xs font-bold text-primary">{{ $target->dimension }}</span>
                                @if($target->element)
                                    <span class="text-[10px] bg-slate-200 text-slate-700 px-1.5 py-0.5 rounded font-semibold">{{ $target->element }}</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-700 leading-relaxed font-medium pl-7">
                                {{ $target->sub_element }}
                            </p>
                        </div>
                        <form method="POST" action="{{ route('p5.targets.destroy', $target->id) }}"
                            onsubmit="return confirm('Hapus target sub-elemen ini beserta seluruh nilai siswa yang telah diinput?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-gray-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Hapus Target">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Section 2: Matriks Penilaian Siswa (Asesmen Kualitatif & Catatan Proses) --}}
    @if($targets->isNotEmpty() && $students->isNotEmpty())
        <form method="POST" action="{{ route('p5.scores.save', $project->id) }}" class="space-y-4">
            @csrf

            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gray-50/50">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-square-poll-vertical text-emerald-600"></i> Matriks Penilaian Capaian Projek Siswa
                        </h3>
                        <p class="text-xs text-gray-400 mt-0.5">
                            Pilih predikat capaian fase: 
                            <span class="font-bold text-rose-600">MB</span> (Mulai), 
                            <span class="font-bold text-amber-600">SB</span> (Sedang), 
                            <span class="font-bold text-blue-600">BSH</span> (Sesuai Harapan), 
                            <span class="font-bold text-emerald-600">SAB</span> (Sangat Berkembang).
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="setAllBSH()"
                            class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-lg text-xs font-bold transition flex items-center gap-1.5"
                            title="Set seluruh target siswa yang belum dinilai menjadi BSH">
                            <i class="fa-solid fa-wand-magic-sparkles text-blue-600"></i>
                            <span>Isi Cepat BSH</span>
                        </button>
                        <button type="submit"
                            class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow transition flex items-center gap-1.5">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Simpan Nilai</span>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-gray-100/80 text-gray-700 text-[11px] font-bold uppercase border-b border-gray-200">
                            <tr>
                                <th class="py-3 px-3 w-10 text-center">No</th>
                                <th class="py-3 px-4 min-w-[180px]">Nama Peserta Didik</th>
                                @foreach($targets as $index => $target)
                                    <th class="py-3 px-3 min-w-[160px] text-center border-l border-gray-200">
                                        <div class="font-bold text-gray-800 truncate" title="{{ $target->dimension }}">
                                            Target {{ $index + 1 }}
                                        </div>
                                        <div class="text-[10px] text-gray-400 font-normal truncate" title="{{ $target->sub_element }}">
                                            {{ Str::limit($target->sub_element, 25) }}
                                        </div>
                                    </th>
                                @endforeach
                                <th class="py-3 px-4 min-w-[220px] border-l border-gray-200">Catatan Proses Fasilitator</th>
                                <th class="py-3 px-3 w-20 text-center border-l border-gray-200">Cetak</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            @foreach($students as $sIndex => $student)
                                <tr class="hover:bg-blue-50/30 transition">
                                    <td class="py-3 px-3 text-center font-bold text-gray-400">{{ $sIndex + 1 }}</td>
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-gray-900">{{ $student->user->name }}</div>
                                        <div class="text-[10px] text-gray-400 font-mono">NIS: {{ $student->nis ?? '-' }} &bull; NISN: {{ $student->nisn ?? '-' }}</div>
                                    </td>
                                    @foreach($targets as $target)
                                        @php
                                            $currentScore = $scoresMap[$target->id][$student->id] ?? '';
                                        @endphp
                                        <td class="py-2 px-2 text-center border-l border-gray-100">
                                            <div class="inline-flex rounded-lg border border-gray-200 bg-white p-0.5 shadow-xs">
                                                @foreach(['MB', 'SB', 'BSH', 'SAB'] as $pred)
                                                    <label class="cursor-pointer">
                                                        <input type="radio"
                                                            name="scores[{{ $target->id }}][{{ $student->id }}]"
                                                            value="{{ $pred }}"
                                                            class="sr-only peer score-radio"
                                                            data-student="{{ $student->id }}"
                                                            data-target="{{ $target->id }}"
                                                            {{ $currentScore === $pred ? 'checked' : '' }}>
                                                        <span class="px-1.5 py-1 text-[10px] font-bold rounded-md block transition peer-checked:text-white
                                                            {{ $pred === 'MB' ? 'peer-checked:bg-rose-600 text-gray-500 hover:bg-rose-50' : '' }}
                                                            {{ $pred === 'SB' ? 'peer-checked:bg-amber-600 text-gray-500 hover:bg-amber-50' : '' }}
                                                            {{ $pred === 'BSH' ? 'peer-checked:bg-blue-600 text-gray-500 hover:bg-blue-50' : '' }}
                                                            {{ $pred === 'SAB' ? 'peer-checked:bg-emerald-600 text-gray-500 hover:bg-emerald-50' : '' }}">
                                                            {{ $pred }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </td>
                                    @endforeach
                                    <td class="py-2 px-3 border-l border-gray-100">
                                        <textarea
                                            name="notes[{{ $student->id }}]"
                                            rows="2"
                                            placeholder="Catatan perkembangan proses..."
                                            class="w-full px-2.5 py-1.5 text-xs border border-gray-200 rounded-lg outline-none focus:ring-1 focus:ring-primary focus:bg-white bg-gray-50/50 resize-y">{{ $notesMap[$student->id] ?? '' }}</textarea>
                                    </td>
                                    <td class="py-2 px-2 text-center border-l border-gray-100">
                                        <a href="{{ route('p5.student.pdf', ['projectId' => $project->id, 'studentId' => $student->id]) }}"
                                            class="inline-flex items-center justify-center p-2 text-primary hover:text-white hover:bg-primary rounded-lg transition border border-blue-200"
                                            title="Cetak Rapor P5 untuk {{ $student->user->name }}">
                                            <i class="fa-solid fa-file-pdf"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-xs text-gray-500">Pastikan untuk menyimpan seluruh perubahan penilaian secara berkala.</span>
                    <button type="submit"
                        class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md hover:shadow-lg transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk text-sm"></i>
                        <span>Simpan Seluruh Penilaian P5</span>
                    </button>
                </div>
            </div>
        </form>
    @endif

</div>

{{-- MODAL TAMBAH TARGET DIMENSI & SUB-ELEMEN DENGAN PRESET KEMENDIKBUD --}}
<div id="addTargetModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Tambah Target Capaian Dimensi P5</h3>
                <p class="text-xs text-gray-400 mt-0.5">Pilih dari preset resmi Profil Pelajar Pancasila atau tulis sendiri</p>
            </div>
            <button type="button" onclick="closeAddTargetModal()" class="text-gray-400 hover:text-gray-600 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        {{-- Preset Helper --}}
        <div class="my-3 p-3 bg-indigo-50/70 border border-indigo-200 rounded-xl space-y-2">
            <span class="text-[11px] font-bold text-indigo-900 flex items-center gap-1.5">
                <i class="fa-solid fa-wand-magic-sparkles text-indigo-600"></i> Preset Cepat Kemendikbudristek:
            </span>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" onclick="applyPresetTarget('Bergotong Royong', 'Kolaborasi', 'Kerjasama: Menyelaraskan tindakan sendiri dengan tindakan orang lain untuk melaksanakan kegiatan dan mencapai tujuan bersama.')"
                    class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-semibold transition">
                    🤝 Gotong Royong (Kerjasama)
                </button>
                <button type="button" onclick="applyPresetTarget('Bernalar Kritis', 'Memperoleh Informasi', 'Mengidentifikasi, mengklarifikasi, dan mengolah informasi serta gagasan secara objektif.')"
                    class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-semibold transition">
                    🧠 Bernalar Kritis (Analisis)
                </button>
                <button type="button" onclick="applyPresetTarget('Kreatif', 'Menghasilkan Karya', 'Mengeksplorasi dan mengekspresikan pikiran atau perasaan dalam bentuk karya dan tindakan inovatif.')"
                    class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-semibold transition">
                    🎨 Kreatif (Inovasi Karya)
                </button>
                <button type="button" onclick="applyPresetTarget('Mandiri', 'Regulasi Diri', 'Percaya diri, tangguh, dan adaptif dalam menghadapi tantangan selama pelaksanaan projek.')"
                    class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-semibold transition">
                    🌱 Mandiri (Tangguh)
                </button>
                <button type="button" onclick="applyPresetTarget('Beriman, Bertakwa kepada Tuhan YME, dan Berakhlak Mulia', 'Akhlak kepada Alam', 'Memahami keterhubungan ekosistem bumi dan menjaga kelestarian lingkungan alam sekitar.')"
                    class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-semibold transition">
                    🌿 Akhlak kepada Alam
                </button>
                <button type="button" onclick="applyPresetTarget('Berkebinekaan Global', 'Komunikasi Antar Budaya', 'Menghargai keberagaman budaya dan berpartisipasi aktif dalam lingkungan multikultural.')"
                    class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-semibold transition">
                    🌏 Kebinekaan Global
                </button>
            </div>
        </div>

        <form method="POST" action="{{ route('p5.targets.store', $project->id) }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Dimensi Profil Pelajar Pancasila *</label>
                <select id="target_dimension" name="dimension" required class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-primary focus:bg-white">
                    <option value="Beriman, Bertakwa kepada Tuhan YME, dan Berakhlak Mulia">Beriman, Bertakwa kepada Tuhan YME, dan Berakhlak Mulia</option>
                    <option value="Berkebinekaan Global">Berkebinekaan Global</option>
                    <option value="Bergotong Royong">Bergotong Royong</option>
                    <option value="Mandiri">Mandiri</option>
                    <option value="Bernalar Kritis">Bernalar Kritis</option>
                    <option value="Kreatif">Kreatif</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Elemen Dimensi (Opsional)</label>
                <input type="text" id="target_element" name="element" placeholder="Contoh: Kolaborasi, Regulasi Diri, dsb."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Sub-elemen / Capaian Akhir Fase *</label>
                <textarea id="target_sub_element" name="sub_element" rows="3" required placeholder="Tuliskan rumusan capaian sub-elemen yang diobservasi..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary leading-relaxed"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeAddTargetModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-medium hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Tambahkan Target
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openAddTargetModal() {
        const modal = document.getElementById('addTargetModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeAddTargetModal() {
        const modal = document.getElementById('addTargetModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function applyPresetTarget(dimension, element, subElement) {
        document.getElementById('target_dimension').value = dimension;
        document.getElementById('target_element').value = element;
        document.getElementById('target_sub_element').value = subElement;
    }

    function setAllBSH() {
        if (!confirm('Apakah Anda ingin mengisi seluruh target siswa yang belum terpilih menjadi predikat BSH (Berkembang Sesuai Harapan)?')) {
            return;
        }

        const groups = {};
        document.querySelectorAll('.score-radio').forEach(radio => {
            const groupKey = radio.dataset.target + '_' + radio.dataset.student;
            if (!groups[groupKey]) {
                groups[groupKey] = [];
            }
            groups[groupKey].push(radio);
        });

        Object.values(groups).forEach(radios => {
            const hasChecked = radios.some(r => r.checked);
            if (!hasChecked) {
                const bshRadio = radios.find(r => r.value === 'BSH');
                if (bshRadio) {
                    bshRadio.checked = true;
                }
            }
        });
    }
</script>
@endpush
@endsection
