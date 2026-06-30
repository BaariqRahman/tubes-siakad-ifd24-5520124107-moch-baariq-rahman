@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('matakuliah.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-2">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Daftar
        </a>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Tambah Mata Kuliah Baru</h1>
        <p class="text-sm text-slate-500">Masukkan data mata kuliah baru sesuai dengan kurikulum yang berlaku.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <form action="{{ route('matakuliah.store') }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label for="kode_mk" class="block text-sm font-medium text-slate-700 mb-1">Kode Mata Kuliah</label>
                <input type="text" name="kode_mk" id="kode_mk" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all font-mono placeholder:font-sans" placeholder="Contoh: MK001" required>
            </div>

            <div>
                <label for="nama_mk" class="block text-sm font-medium text-slate-700 mb-1">Nama Mata Kuliah</label>
                <input type="text" name="nama_mk" id="nama_mk" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all" placeholder="Contoh: Pemrograman Web Lanjut" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="sks" class="block text-sm font-medium text-slate-700 mb-1">Bobot SKS</label>
                    <select name="sks" id="sks" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all" required>
                        <option value="1">1 SKS</option>
                        <option value="2">2 SKS</option>
                        <option value="3" selected>3 SKS</option>
                        <option value="4">4 SKS</option>
                    </select>
                </div>
                <div>
                    <label for="semester" class="block text-sm font-medium text-slate-700 mb-1">Semester</label>
                    <select name="semester" id="semester" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all" required>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}">Semester {{ $i }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="pt-2 flex justify-end space-x-3">
                <a href="{{ route('matakuliah.index') }}" class="px-4 py-2 border border-slate-200 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium shadow-sm transition-all">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection