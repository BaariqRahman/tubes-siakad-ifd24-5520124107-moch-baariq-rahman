<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Dosen;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    // Tampilkan data jadwal kuliah
    public function index()
    {
        // Mengambil semua data jadwal beserta relasi matakuliah dan dosen
        $jadwal = Jadwal::with(['matakuliah', 'dosen'])->get();
        return view('admin.jadwal.index', compact('jadwal'));
    }

    // Form tambah jadwal
    public function create()
    {
        $dosen = Dosen::all();
        $matakuliah = Matakuliah::all();
        return view('admin.jadwal.create', compact('dosen', 'matakuliah'));
    }

    // Fungsi store, edit, update, destroy bisa dikosongkan dulu atau dilengkapi nanti
    public function store(Request $request) {}
    public function show($id) {}
    public function edit($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}
}