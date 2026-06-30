@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Data Jadwal Perkuliahan</h1>
            <p class="text-sm text-slate-500">Kelola hari, jam, ruangan, dan dosen pengampu mata kuliah.</p>
        </div>
        <a href="{{ route('jadwal.create') }}" class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm px-4 py-2.5 rounded-xl shadow-sm transition-all">
            <i class="fa-solid fa-plus mr-2"></i> Tambah Jadwal
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider text-[11px]">
                        <th class="p-4 w-20 text-center">No</th>
                        <th class="p-4">Mata Kuliah</th>
                        <th class="p-4">Dosen Pengampu</th>
                        <th class="p-4">Waktu & Ruangan</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($jadwal as $index => $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="p-4 text-center font-medium text-slate-400">{{ $index + 1 }}</td>
                        <td class="p-4">
                            <span class="block font-mono text-xs font-bold text-slate-400">{{ $item->kode_mk }}</span>
                            <span class="font-semibold text-slate-900">{{ $item->matakuliah->nama_mk ?? 'Mata Kuliah Dihapus' }}</span>
                        </td>
                        <td class="p-4 font-medium text-slate-600">{{ $item->dosen->nama ?? 'Dosen Belum Ditentukan' }}</td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-50 text-indigo-700 mb-1">
                                {{ $item->hari }}, {{ $item->jam }}
                            </span>
                            <span class="block text-xs text-slate-400"><i class="fa-solid fa-location-dot mr-1"></i> Ruang: {{ $item->ruangan }}</span>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="#" class="p-2 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg transition-colors"><i class="fa-solid fa-pen-to-square"></i></a>
                                <button class="p-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg transition-colors"><i class="fa-solid fa-trash-can"></i></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-slate-400">
                            <i class="fa-regular fa-calendar-xmark text-4xl mb-3 block text-slate-300"></i>
                            <span class="text-sm">Belum ada jadwal perkuliahan yang dibuat.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection