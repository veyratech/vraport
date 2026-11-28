@extends('layouts.app')

@section('title', 'Data Siswa Belum Terhubung')
@section('header-title', 'Portal Siswa')

@section('content')
<div class="max-w-xl mx-auto my-12 bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center">
    <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
        <i class="fa-solid fa-triangle-exclamation"></i>
    </div>
    <h2 class="text-xl font-bold text-gray-800 mb-2">Profil Siswa Belum Ditemukan</h2>
    <p class="text-sm text-gray-500 mb-6 leading-relaxed">
        Akun Anda (<strong>{{ $user->email }}</strong>) terdaftar sebagai siswa, namun biodata peserta didik belum terhubung dengan kelas aktif di sekolah Anda. Silakan hubungi bagian Tata Usaha atau Admin Sekolah Anda.
    </p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl text-sm transition">
            <i class="fa-solid fa-arrow-right-from-bracket mr-1.5"></i> Keluar
        </button>
    </form>
</div>
@endsection
