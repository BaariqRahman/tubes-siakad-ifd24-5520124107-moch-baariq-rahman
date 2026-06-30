<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan daftar mahasiswa + Fitur Pencarian & Filter (Bonus Nilai Tambah)
    public function index(Request $request)
    {
        $query = Mahasiswa::with('dosen'); // Memakai Eager Loading agar query efisien

        // Logika Bonus Pencarian berdasarkan nama/npm
        if ($request->has('search') && $request->search != '') {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('npm', 'like', '%' . $request->search . '%');
        }

        $mahasiswa = $query->get();
        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    // Form Tambah Mahasiswa
    public function create()
    {
        // Mengambil data dosen untuk dipilih sebagai dosen wali di select-option
        $daftar_dosen = Dosen::all();
        return view('admin.mahasiswa.create', compact('daftar_dosen'));
    }

    // Simpan Data dengan Validasi Ketat
    public function store(Request $request)
    {
        // Validasi Laravel sesuai ketentuan teknis
        $request->validate([
            'npm' => 'required|digits:10|unique:mahasiswa,npm',
            'nidn' => 'required|exists:dosen,nidn', // Pastikan NIDN dosen wali ada di tabel dosen
            'nama' => 'required|string|max:50',
        ], [
            'npm.required' => 'NPM wajib diisi.',
            'npm.digits' => 'NPM harus tepat 10 digit.',
            'npm.unique' => 'NPM ini sudah terdaftar.',
            'nama.required' => 'Nama mahasiswa wajib diisi.',
        ]);

        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil ditambahkan!');
    }

    // Form Edit Mahasiswa
    public function edit(string $npm)
    {
        $mahasiswa = Mahasiswa::findOrFail($npm);
        $daftar_dosen = Dosen::all();
        return view('admin.mahasiswa.edit', compact('mahasiswa', 'daftar_dosen'));
    }

    // Update Data Mahasiswa
    public function update(Request $request, string $npm)
    {
        $request->validate([
            'nidn' => 'required|exists:dosen,nidn',
            'nama' => 'required|string|max:50',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($npm);
        $mahasiswa->update($request->only('nidn', 'nama'));

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil diperbarui!');
    }

    // Hapus Data Mahasiswa
    public function destroy(string $npm)
    {
        $mahasiswa = Mahasiswa::findOrFail($npm);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil dihapus!');
    }
}