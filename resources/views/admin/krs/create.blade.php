@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('krs.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-2">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
        </a>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Form Pengisian KRS</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <form action="#" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Mahasiswa</label>
                <select name="npm" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20" required>
                    @foreach($mahasiswa as $mhs)
                        <option value="{{ $mhs->npm }}">{{ $mhs->npm }} - {{ $mhs->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Mata Kuliah</label>
                <select name="kode_mk" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20" required>
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->kode_mk }}">{{ $mk->nama_mk }} ({{ $mk->sks }} SKS)</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status Verifikasi</label>
                <select name="status" class="w-full px-3 py-2 border border-slate-200 rounded-lg">
                    <option value="Pending">Pending / Belum Disetujui</option>
                    <option value="Disetujui" selected>Disetujui (Aktif)</option>
                </select>
            </div>

            <div class="pt-2 flex justify-end space-x-3">
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium shadow-sm transition-all">Simpan KRS</button>
            </div>
        </form>
    </div>
</div>
@endsection