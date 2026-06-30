@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Master Data Mata Kuliah</h1>
            <p class="text-sm text-slate-500">Kelola daftar mata kuliah, bobot SKS, dan semester.</p>
        </div>
        <!-- Perubahan rute tambah data -->
        <a href="{{ route('matakuliah.create') }}" class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm px-4 py-2.5 rounded-xl shadow-sm transition-all">
            <i class="fa-solid fa-plus mr-2"></i> Tambah Mata Kuliah
        </a>
    </div>

    <!-- FITUR BONUS: Form Pencarian Data -->
    <form action="{{ route('matakuliah.index') }}" method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama mata kuliah..." class="px-4 py-2 border border-slate-200 rounded-xl text-sm w-full max-w-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all shadow-sm">
            <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
        </button>
        @if(request('search'))
            <a href="{{ route('matakuliah.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium px-4 py-2 rounded-xl transition-all flex items-center">
                Reset
            </a>
        @endif
    </form>

    <!-- Card Tabel Data Mata Kuliah -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider text-[11px]">
                        <th class="p-4 w-20 text-center">No</th>
                        <th class="p-4">Kode MK</th>
                        <th class="p-4">Nama Mata Kuliah</th>
                        <th class="p-4 text-center">SKS</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($matakuliah as $index => $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="p-4 text-center font-medium text-slate-400">{{ $index + 1 }}</td>
                        <td class="p-4 font-mono font-bold text-slate-900">{{ $item->kode_mk }}</td>
                        <td class="p-4 font-medium">{{ $item->nama_mk }}</td>
                        <td class="p-4 text-center font-semibold text-indigo-600">{{ $item->sks }} SKS</td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="#" class="p-2 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg transition-colors" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <button class="p-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg transition-colors" title="Hapus">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-slate-400">
                            <i class="fa-regular fa-folder-open text-4xl mb-3 block text-slate-300"></i>
                            <span class="text-sm">Tidak ada data mata kuliah ditemukan. Silakan tambah data baru.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection