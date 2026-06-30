@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-2xl p-6 md:p-8 shadow-sm text-white relative overflow-hidden border border-slate-800">
        <div class="relative z-10">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 mb-3">
                Tahun Akademik 2024/2025
            </span>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Selamat Datang, Administrator!</h1>
            <p class="text-sm text-slate-300 mt-1 max-w-xl">
                Sistem Informasi Akademik Universitas Suryakancana digunakan untuk mengelola data dosen, mahasiswa, mata kuliah, jadwal perkuliahan, dan KRS secara terintegrasi.
            </p>
        </div>
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-indigo-600/10 rounded-full blur-3xl"></div>
    </div>

    <div>
        <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">Informasi Sistem</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl"><i class="fa-solid fa-user-tie text-lg w-5 text-center"></i></span>
                    <span class="text-xs font-medium text-slate-400">Master Data</span>
                </div>
                <div class="text-2xl font-bold text-slate-900 tracking-tight">0</div>
                <div class="text-xs font-medium text-slate-500 mt-0.5">Total Dosen</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="p-2.5 bg-blue-50 text-blue-600 rounded-xl"><i class="fa-solid fa-users text-lg w-5 text-center"></i></span>
                    <span class="text-xs font-medium text-slate-400">Master Data</span>
                </div>
                <div class="text-2xl font-bold text-slate-900 tracking-tight">0</div>
                <div class="text-xs font-medium text-slate-500 mt-0.5">Total Mahasiswa</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="p-2.5 bg-amber-50 text-amber-600 rounded-xl"><i class="fa-solid fa-book text-lg w-5 text-center"></i></span>
                    <span class="text-xs font-medium text-slate-400">Kurikulum</span>
                </div>
                <div class="text-2xl font-bold text-slate-900 tracking-tight">0</div>
                <div class="text-xs font-medium text-slate-500 mt-0.5">Total Mata Kuliah</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl"><i class="fa-solid fa-calendar-days text-lg w-5 text-center"></i></span>
                    <span class="text-xs font-medium text-slate-400">Operasional</span>
                </div>
                <div class="text-2xl font-bold text-slate-900 tracking-tight">0</div>
                <div class="text-xs font-medium text-slate-500 mt-0.5">Total Jadwal</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="p-2.5 bg-rose-50 text-rose-600 rounded-xl"><i class="fa-solid fa-graduation-cap text-lg w-5 text-center"></i></span>
                    <span class="text-xs font-medium text-slate-400">Akademik</span>
                </div>
                <div class="text-2xl font-bold text-slate-900 tracking-tight">0</div>
                <div class="text-xs font-medium text-slate-500 mt-0.5">Total KRS</div>
            </div>

        </div>
    </div>

    <div>
        <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">Akses Cepat</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            
            <a href="{{ route('dosen.index') }}" class="group flex items-center p-4 bg-slate-50 hover:bg-indigo-600 rounded-xl border border-slate-200 text-slate-700 hover:text-white transition-all shadow-sm">
                <i class="fa-solid fa-user-tie text-xl mr-3 text-slate-400 group-hover:text-indigo-200 w-6 text-center"></i>
                <span class="text-sm font-semibold">Kelola Dosen</span>
            </a>

            <a href="{{ route('mahasiswa.index') }}" class="group flex items-center p-4 bg-slate-50 hover:bg-indigo-600 rounded-xl border border-slate-200 text-slate-700 hover:text-white transition-all shadow-sm">
                <i class="fa-solid fa-users text-xl mr-3 text-slate-400 group-hover:text-indigo-200 w-6 text-center"></i>
                <span class="text-sm font-semibold">Kelola Mahasiswa</span>
            </a>

            <a href="{{ route('matakuliah.index') }}" class="group flex items-center p-4 bg-slate-50 hover:bg-indigo-600 rounded-xl border border-slate-200 text-slate-700 hover:text-white transition-all shadow-sm">
                <i class="fa-solid fa-book text-xl mr-3 text-slate-400 group-hover:text-indigo-200 w-6 text-center"></i>
                <span class="text-sm font-semibold">Kelola Matkul</span>
            </a>

            <a href="{{ route('jadwal.index') }}" class="group flex items-center p-4 bg-slate-50 hover:bg-indigo-600 rounded-xl border border-slate-200 text-slate-700 hover:text-white transition-all shadow-sm">
                <i class="fa-solid fa-calendar-days text-xl mr-3 text-slate-400 group-hover:text-indigo-200 w-6 text-center"></i>
                <span class="text-sm font-semibold">Kelola Jadwal</span>
            </a>

            <a href="{{ route('krs.index') }}" class="group flex items-center p-4 bg-slate-50 hover:bg-indigo-600 rounded-xl border border-slate-200 text-slate-700 hover:text-white transition-all shadow-sm">
                <i class="fa-solid fa-graduation-cap text-xl mr-3 text-slate-400 group-hover:text-indigo-200 w-6 text-center"></i>
                <span class="text-sm font-semibold">Kelola KRS</span>
            </a>

        </div>
    </div>

</div>
@endsection