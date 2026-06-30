<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    // 1. Tentukan nama tabel asli di database agar tidak dibaca 'dosens'
    protected $table = 'dosen'; 

    // 2. Tentukan Primary Key kustom sesuai database-mu
    protected $primaryKey = 'nidn'; 
    
    // 3. Matikan auto-increment karena NIDN biasanya diisi manual (bukan angka 1, 2, 3 otomatis)
    public $incrementing = false;
    
    // 4. Set tipe data primary key menjadi string
    protected $keyType = 'string';

    // 5. Izinkan pengisian massal untuk proses CRUD / Seeder
    protected $fillable = ['nidn', 'nama'];

    /**
     * Relasi Eloquent: Satu Dosen bisa memiliki banyak Mahasiswa Wali (Has Many)
     * Parameter: (NamaModelTarget, ForeignKeyTarget, LocalKeySini)
     */
    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'nidn', 'nidn');
    }
}