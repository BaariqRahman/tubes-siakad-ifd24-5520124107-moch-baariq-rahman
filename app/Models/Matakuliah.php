<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    use HasFactory;

    protected $table = 'matakuliah'; // sesuaikan dengan nama tabel di database
    protected $primaryKey = 'kode_mk'; // karena primary key kita pakai kode_mk (CHAR/VARCHAR)
    public $incrementing = false; // matikan auto increment karena primary key bukan integer id
    protected $keyType = 'string';

    protected $fillable = ['kode_mk', 'nama_mk', 'sks', 'semester'];
}