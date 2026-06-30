@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Master Data Mahasiswa</h1>
            <p class="text-sm text-slate-500">Kelola informasi mahasiswa, relasi dosen wali, dan data akademik.</p>
        </div>
        <a href="{{ route('mahasiswa.create') }}" class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm px-4 py-2.5 rounded-lg shadow-sm transition-all">
            <i class="fa-solid fa-plus mr-2"></i> Tambah Mahasiswa
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-sm">
        <div class="flex items-center">
            <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-lg"></i>
            <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <form action="{{ route('mahasiswa.index') }}" method="GET" class="w-full sm:w-80 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NPM..." 
                       class="w-full bg-white border border-slate-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </div>
            </form>
            <div class="text-xs text-slate-500">
                Menampilkan <span class="font-semibold text-slate-700">{{ $mahasiswa->count() }}</span> entri data.
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3.5 px-6">NPM</th>
                        <th class="py-3.5 px-6">Nama Mahasiswa</th>
                        <th class="py-3.5 px-6">Dosen Wali (Relasi Eloquent)</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse($mahasiswa as $mhs)
                    <tr class="hover:bg-slate-50/70 transition-all">
                        <td class="py-4 px-6 font-mono font-semibold text-slate-600">{{ $mhs->npm }}</td>
                        <td class="py-4 px-6">
                            <div class="font-medium text-slate-900">{{ $mhs->nama }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    <i class="fa-solid fa-user-tie mr-1.5 text-[10px]"></i>
                                    {{ $mhs->dosen ? $mhs->dosen->nama : 'Belum ditentukan' }}
                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('mahasiswa.edit', $mhs->npm) }}" class="text-amber-600 hover:bg-amber-50 p-2 rounded-lg transition-all" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('mahasiswa.destroy', $mhs->npm) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:bg-rose-50 p-2 rounded-lg transition-all" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center text-slate-400">
                            <i class="fa-solid fa-folder-open text-3xl mb-2 block text-slate-300"></i>
                            Tidak ada data mahasiswa ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection