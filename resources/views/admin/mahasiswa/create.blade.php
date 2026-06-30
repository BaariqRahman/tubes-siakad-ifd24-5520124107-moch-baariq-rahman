@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('mahasiswa.index') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-600 transition-all">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Daftar
        </a>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Tambah Mahasiswa Baru</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <form action="{{ route('mahasiswa.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="npm" class="block text-sm font-medium text-slate-700 mb-1">NPM (Nomor Pokok Mahasiswa)</label>
                <input type="text" name="npm" id="npm" value="{{ old('npm') }}" placeholder="Contoh: 5520124107"
                       class="w-full bg-white border rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-1 transition-all {{ $errors->has('npm') ? 'border-rose-500 focus:ring-rose-500 focus:border-rose-500' : 'border-slate-300 focus:ring-indigo-500 focus:border-indigo-500' }}">
                @error('npm')
                    <p class="mt-1 text-xs text-rose-600 font-medium"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" placeholder="Nama Lengkap Mahasiswa"
                       class="w-full bg-white border rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-1 transition-all {{ $errors->has('nama') ? 'border-rose-500 focus:ring-rose-500 focus:border-rose-500' : 'border-slate-300 focus:ring-indigo-500 focus:border-indigo-500' }}">
                @error('nama')
                    <p class="mt-1 text-xs text-rose-600 font-medium"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nidn" class="block text-sm font-medium text-slate-700 mb-1">Dosen Wali (Relasi)</label>
                <select name="nidn" id="nidn" 
                        class="w-full bg-white border rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-1 transition-all {{ $errors->has('nidn') ? 'border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:ring-indigo-500' }}">
                    <option value="">-- Pilih Dosen Wali --</option>
                    @foreach($daftar_dosen as $dosen)
                        <option value="{{ $dosen->nidn }}" {{ old('nidn') == $dosen->nidn ? 'selected' : '' }}>
                            {{ $dosen->nama }} ({{ $dosen->nidn }})
                        </option>
                    @endforeach
                </select>
                @error('nidn')
                    <p class="mt-1 text-xs text-rose-600 font-medium"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end space-x-3">
                <a href="{{ route('mahasiswa.index') }}" class="px-4 py-2.5 border border-slate-300 text-slate-700 font-medium text-sm rounded-lg hover:bg-slate-50 transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow-sm transition-all">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@endsection