@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('jadwal.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-2">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Tambah Jadwal Kuliah Baru</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <form action="#" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Mata Kuliah</label>
                <select name="kode_mk" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20" required>
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->kode_mk }}">{{ $mk->kode_mk }} - {{ $mk->nama_mk }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Dosen Pengampu</label>
                <select name="nidn" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20" required>
                    @foreach($dosen as $dsn)
                        <option value="{{ $dsn->nidn }}">{{ $dsn->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Hari</label>
                    <select name="hari" class="w-full px-3 py-2 border border-slate-200 rounded-lg" required>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jam</label>
                    <input type="text" name="jam" class="w-full px-3 py-2 border border-slate-200 rounded-lg" placeholder="Contoh: 08:00 - 10:30" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Ruangan</label>
                    <input type="text" name="ruangan" class="w-full px-3 py-2 border border-slate-200 rounded-lg" placeholder="Contoh: LAB-02" required>
                </div>
            </div>

            <div class="pt-2 flex justify-end space-x-3">
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium shadow-sm transition-all">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>
@endsection