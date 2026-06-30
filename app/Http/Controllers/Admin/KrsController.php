<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    
    public function index()
    {
        $krs = \App\Models\Krs::with(['mahasiswa', 'matakuliah'])->get();
        return view('admin.krs.index', compact('krs'));
    }

    public function create()
    {
        $mahasiswa = \App\Models\Mahasiswa::all();
        $matakuliah = \App\Models\Matakuliah::all();
        return view('admin.krs.create', compact('mahasiswa', 'matakuliah'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
