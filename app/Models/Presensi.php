<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $table = 'presensi_akademik'; // Sesuai gambar DB kamu
    protected $primaryKey = 'id_presensi';
    public $timestamps = false;
    protected $fillable = ['hari', 'tanggal', 'status_kehadiran', 'NIM', 'Kode_mk'];

    public function mahasiswa() {
        return $this->belongsTo(Mahasiswa::class, 'NIM', 'NIM');
    }

    public function matakuliah() {
        return $this->belongsTo(Matakuliah::class, 'Kode_mk', 'Kode_mk');
    }
}