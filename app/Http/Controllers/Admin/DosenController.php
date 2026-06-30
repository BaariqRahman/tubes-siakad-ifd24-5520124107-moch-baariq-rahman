<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    // Lihat semua data dosen
    public function index()
    {
        $dosen = \App\Models\Dosen::all();
        return view('admin.dosen.index', compact('dosen'));
    }

    // Form tambah dosen
    public function create()
    {
        return view('admin.dosen.create');
    }

    // Simpan data dosen baru
    public function store(Request $request)
    {
        $request->validate([
            // NIDN wajib diisi, harus pas 10 karakter (sesuai jenis CHAR(10) di ERD), dan belum terdaftar
            'nidn' => 'required|digits:10|unique:dosen,nidn', 
    
            // Nama wajib diisi dan maksimal 50 karakter (sesuai VARCHAR(50) di ERD)
            'nama' => 'required|string|max:50',
        ]);

        Dosen::create($request->all());

        return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil ditambahkan!');
    }

    // Form edit dosen
    public function edit($nidn)
    {
        $dosen = Dosen::findOrFail($nidn);
        return view('admin.dosen.edit', compact('dosen'));
    }

    // Update data dosen
    public function update(Request $request, $nidn)
    {
        $request->validate([
            'nama' => 'required|max:50',
        ]);

        $dosen = Dosen::findOrFail($nidn);
        $dosen->update($request->only('nama'));

        return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil diubah!');
    }

    // Hapus data dosen
    public function destroy($nidn)
    {
        $dosen = Dosen::findOrFail($nidn);
        $dosen->delete();

        return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil dihapus!');
    }
}
