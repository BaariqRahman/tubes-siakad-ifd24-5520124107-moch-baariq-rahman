<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Mahasiswa;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $mahasiswa = null;

        // Jika yang login memiliki role mahasiswa, ambil data akademiknya
        if ($user->role === 'mahasiswa') {
            // Mencari data mahasiswa yang namanya mirip atau mencocokkan relasi data
            // (Untuk sistem produksi idealnya menggunakan foreign key id_user di tabel mahasiswa)
            $mahasiswa = Mahasiswa::with('dosen')->where('nama', $user->name)->first();
        }

        return view('dashboard', compact('user', 'mahasiswa'));
    }
}