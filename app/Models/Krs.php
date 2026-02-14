<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    protected $table = 'krs';
    public $incrementing = false;
    protected $primaryKey = null; 
    public $timestamps = false;

    // Tambahkan 'status' di dalam fillable agar bisa di-update
    protected $fillable = ['NIM', 'Kode_mk', 'status'];

    public function mahasiswa() {
        return $this->belongsTo(Mahasiswa::class, 'NIM', 'NIM');
    }

    public function matakuliah() {
        return $this->belongsTo(Matakuliah::class, 'Kode_mk', 'Kode_mk');
    }
}