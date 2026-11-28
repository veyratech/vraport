@extends('layouts.app')

@section('header-title', 'Pengumuman & Kalender Akademik Sekolah')

@section('content')
<div class="space-y-6">

    {{-- Flash Notifications --}}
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

    {{-- Header Banner & Toolbar --}}
    <div class="bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-56 h-56 bg-amber-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-blue-500/30 text-blue-200 rounded-full text-xs font-bold uppercase tracking-wider mb-2 border border-blue-400/30">
                    <i class="fa-solid fa-bullhorn text-amber-400"></i> Informasi & Kalender Sekolah
                </div>
                <h1 class="text-2xl font-black tracking-tight">Pengumuman & Agenda Akademik</h1>
                <p class="text-sm text-blue-200 mt-1 max-w-2xl">
                    Publikasikan jadwal kegiatan, tenggat pengisian nilai rapor, pleno kelulusan, dan agenda libur semester ke dashboard guru dan portal siswa.
                </p>
            </div>
            <div>
                <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-950 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Buat Pengumuman Baru</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Announcement Cards --}}
    @if($announcements->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center text-gray-400 border border-gray-100 shadow-sm">
            <div class="w-16 h-16 bg-blue-50 text-primary rounded-2xl mx-auto flex items-center justify-center text-3xl mb-4">
                <i class="fa-solid fa-bullhorn"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800">Belum Ada Pengumuman Sekolah</h3>
            <p class="text-xs text-gray-500 max-w-md mx-auto mt-1 mb-5">
                Bagikan pengumuman atau agenda kalender akademik pertama kepada seluruh warga sekolah.
            </p>
            <button type="button" onclick="openCreateModal()"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-blue-800 text-white rounded-xl text-xs font-bold shadow transition">
                <i class="fa-solid fa-plus"></i>
                <span>Tulis Pengumuman Sekarang</span>
            </button>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($announcements as $ann)
                @php
                    $catStyles = [
                        'rapor'    => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'icon' => 'fa-file-lines'],
                        'akademik' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200', 'icon' => 'fa-graduation-cap'],
                        'ujian'    => ['bg' => 'bg-amber-50', 'text' => 'text-amber-800', 'border' => 'border-amber-200', 'icon' => 'fa-pen-to-square'],
                        'libur'    => ['bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'border' => 'border-purple-200', 'icon' => 'fa-umbrella-beach'],
                        'umum'     => ['bg' => 'bg-slate-50', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'icon' => 'fa-circle-info'],
                    ];
                    $cStyle = $catStyles[$ann->category] ?? $catStyles['umum'];
                @endphp
                <div class="bg-white rounded-2xl border {{ $ann->is_pinned ? 'border-amber-300 ring-2 ring-amber-100 shadow-md' : 'border-gray-200/80 shadow-sm' }} p-6 flex flex-col justify-between hover:shadow-md transition relative">
                    @if($ann->is_pinned)
                        <div class="absolute -top-3 right-6 bg-amber-500 text-slate-950 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider flex items-center gap-1 shadow-sm">
                            <i class="fa-solid fa-thumbtack text-[9px]"></i> Disematkan
                        </div>
                    @endif

                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider {{ $cStyle['bg'] }} {{ $cStyle['text'] }} border {{ $cStyle['border'] }} flex items-center gap-1">
                                <i class="fa-solid {{ $cStyle['icon'] }}"></i> {{ ucfirst($ann->category) }}
                            </span>
                            <span class="text-[10px] bg-gray-100 text-gray-600 px-2 py-0.5 rounded font-semibold">
                                Target: {{ $ann->target_role === 'all' ? 'Semua Warga Sekolah' : ($ann->target_role === 'teacher' ? 'Dewan Guru' : 'Peserta Didik') }}
                            </span>
                            @if($ann->event_date)
                                <span class="text-[10px] bg-rose-50 text-rose-700 border border-rose-200 px-2 py-0.5 rounded font-bold flex items-center gap-1">
                                    <i class="fa-solid fa-calendar-day"></i> {{ $ann->event_date->translatedFormat('d M Y') }}
                                </span>
                            @endif
                        </div>

                        <h3 class="text-base font-bold text-gray-900 mb-2 leading-snug">{{ $ann->title }}</h3>
                        <div class="text-xs text-gray-600 leading-relaxed space-y-1 whitespace-pre-line">{{ $ann->content }}</div>
                    </div>

                    <div class="pt-4 mt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                        <div class="flex items-center gap-1.5">
                            <i class="fa-solid fa-user-circle"></i>
                            <span>{{ $ann->author->name ?? 'Admin Sekolah' }} &bull; {{ $ann->created_at->diffForHumans() }}</span>
                        </div>

                        <div class="flex items-center gap-1">
                            <button type="button" onclick="openEditModal({{ json_encode($ann) }})"
                                class="p-1.5 text-gray-400 hover:text-primary rounded-lg hover:bg-gray-100 transition" title="Ubah Pengumuman">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </button>
                            <form method="POST" action="{{ route('school-announcements.destroy', $ann->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-gray-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Hapus">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>

{{-- MODAL TAMBAH PENGUMUMAN --}}
<div id="createModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800">Buat Pengumuman Baru</h3>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('school-announcements.store') }}" class="space-y-4 mt-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Judul Pengumuman *</label>
                <input type="text" name="title" required placeholder="Contoh: Jadwal Rapat Pleno Kelulusan Semester Genap"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kategori *</label>
                    <select name="category" required class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-primary">
                        <option value="umum">Umum</option>
                        <option value="rapor">Rapor / Penilaian</option>
                        <option value="akademik">Akademik</option>
                        <option value="ujian">Ujian Sekolah / SAS</option>
                        <option value="libur">Libur Semester</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Target Sasaran *</label>
                    <select name="target_role" required class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-primary">
                        <option value="all">Semua Warga Sekolah</option>
                        <option value="teacher">Hanya Dewan Guru</option>
                        <option value="student">Hanya Peserta Didik</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Agenda / Deadline (Opsional)</label>
                <input type="date" name="event_date"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Isi Pengumuman *</label>
                <textarea name="content" rows="4" required placeholder="Tuliskan isi rincian pengumuman di sini..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary leading-relaxed"></textarea>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" id="is_pinned" name="is_pinned" value="1" class="rounded text-primary focus:ring-primary h-4 w-4">
                <label for="is_pinned" class="text-xs text-gray-700 font-semibold">Sematkan di bagian paling atas (Pinned)</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-medium hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Publikasikan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT PENGUMUMAN --}}
<div id="editModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800">Ubah Pengumuman</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editForm" method="POST" action="" class="space-y-4 mt-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Judul Pengumuman *</label>
                <input type="text" id="edit_title" name="title" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kategori *</label>
                    <select id="edit_category" name="category" required class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-primary">
                        <option value="umum">Umum</option>
                        <option value="rapor">Rapor / Penilaian</option>
                        <option value="akademik">Akademik</option>
                        <option value="ujian">Ujian Sekolah / SAS</option>
                        <option value="libur">Libur Semester</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Target Sasaran *</label>
                    <select id="edit_target_role" name="target_role" required class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-primary">
                        <option value="all">Semua Warga Sekolah</option>
                        <option value="teacher">Hanya Dewan Guru</option>
                        <option value="student">Hanya Peserta Didik</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Agenda / Deadline</label>
                <input type="date" id="edit_event_date" name="event_date"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Isi Pengumuman *</label>
                <textarea id="edit_content" name="content" rows="4" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-primary leading-relaxed"></textarea>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" id="edit_is_pinned" name="is_pinned" value="1" class="rounded text-primary focus:ring-primary h-4 w-4">
                <label for="edit_is_pinned" class="text-xs text-gray-700 font-semibold">Sematkan di bagian paling atas (Pinned)</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-medium hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-blue-800 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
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

    function openEditModal(ann) {
        document.getElementById('editForm').action = "{{ url('/dashboard/school-announcements') }}/" + ann.id;
        document.getElementById('edit_title').value = ann.title || '';
        document.getElementById('edit_content').value = ann.content || '';
        document.getElementById('edit_category').value = ann.category || 'umum';
        document.getElementById('edit_target_role').value = ann.target_role || 'all';
        document.getElementById('edit_event_date').value = ann.event_date ? ann.event_date.substring(0, 10) : '';
        document.getElementById('edit_is_pinned').checked = !!ann.is_pinned;

        const modal = document.getElementById('editModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endsection
