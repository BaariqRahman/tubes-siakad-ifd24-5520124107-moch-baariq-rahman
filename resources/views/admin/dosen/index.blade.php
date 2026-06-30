@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Master Data Dosen</h1>
            <p class="text-sm text-slate-500">Kelola data dosen pengampu dan dosen wali akademik.</p>
        </div>
        <a href="#" class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm px-4 py-2.5 rounded-xl shadow-sm transition-all">
            <i class="fa-solid fa-user-plus mr-2"></i> Tambah Dosen
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center text-sm shadow-sm">
        <i class="fa-solid fa-circle-check mr-2 text-emerald-500 text-base"></i>
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider text-[11px]">
                        <th class="p-4 w-20 text-center">No</th>
                        <th class="p-4">NIDN (Nomor Induk Dosen)</th>
                        <th class="p-4">Nama Lengkap Dosen</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($dosen as $index => $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="p-4 text-center font-medium text-slate-400">{{ $index + 1 }}</td>
                        <td class="p-4 font-mono font-bold text-slate-900">{{ $item->nidn }}</td>
                        <td class="p-4 font-medium">{{ $item->nama }}</td>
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
                        <td colspan="4" class="p-12 text-center text-slate-400">
                            <i class="fa-regular fa-folder-open text-4xl mb-3 block text-slate-300"></i>
                            <span class="text-sm">Tidak ada data dosen ditemukan. Silakan jalankan seeder atau tambah manual.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection