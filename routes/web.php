<?php
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\MatakuliahController; 
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\KrsController;
use Illuminate\Support\Facades\Route;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    // JIKA ROLE ADMIN: Alihkan langsung ke dashboard khusus Admin
    if ($user && $user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // JIKA ROLE MAHASISWA: Tampilkan Portal Mahasiswa seperti biasa
    $mahasiswa = null;
    if ($user && $user->role === 'mahasiswa') {
        $mahasiswa = Mahasiswa::with('dosen')
            ->where('nama', $user->name)
            ->orWhere('nama', 'like', '%Moch Baariq%')
            ->first();
    }

    return view('dashboard', compact('user', 'mahasiswa'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// HAK AKSES: ADMIN (Kelola Semua Data)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    
    // Mengarahkan langsung ke file dashboard.blade.php
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Route CRUD Data Dosen
    Route::resource('dosen', DosenController::class)->parameters([
        'dosen' => 'nidn' 
    ]);

    // Route CRUD Mahasiswa
    Route::resource('mahasiswa', MahasiswaController::class)->parameters([
        'mahasiswa' => 'npm'
    ]);

    // Route CRUD Mata Kuliah
    Route::resource('matakuliah', MatakuliahController::class)->parameters([
        'matakuliah' => 'kode_mk'
    ]);

    // Route CRUD Jadwal Kuliah
Route::resource('jadwal', JadwalController::class);

// Route CRUD KRS Mahasiswa
Route::resource('krs', KrsController::class);

});

// HAK AKSES: MAHASISWA
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->group(function () {
    Route::get('/dashboard', function () {
        return "Halaman Dashboard Mahasiswa";
    })->name('mahasiswa.dashboard');

    // Nanti modul jadwal & krs mahasiswa bisa diarahkan ke controller juga di sini
    Route::get('/jadwal', function () {
        return "Halaman Lihat Jadwal Kuliah (Mata Kuliah & Dosen)";
    })->name('mahasiswa.jadwal');

    Route::get('/krs', function () {
        return "Halaman Pengambilan KRS";
    })->name('mahasiswa.krs');
});

require __DIR__.'/auth.php';