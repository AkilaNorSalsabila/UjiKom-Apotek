<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $table = 'matakuliah'; 
    protected $primaryKey = 'Kode_mk';
    public $incrementing = false; 
    protected $keyType = 'string';
    public $timestamps = false; 

    protected $fillable = [
        'Kode_mk', 
        'Nama_mk', 
        'sks', 
        'semester'
    ];

    /**
     * RELASI BARU: Menghubungkan Matakuliah langsung ke Dosen
     * Menggunakan hasOneThrough agar bisa panggil $matakuliah->dosen
     */
    public function dosen()
    {
        // Matakuliah -> Pengampu -> Dosen
        return $this->hasOneThrough(
            Dosen::class,      // Model tujuan (Dosen)
            Pengampu::class,   // Model perantara (Pengampu)
            'Kode_mk',         // FK di tabel pengampu
            'NIP',             // FK di tabel dosen
            'Kode_mk',         // PK di tabel matakuliah
            'NIP'              // PK di tabel pengampu
        );
    }

    // 2. RELASI KE PENGAMPU
    public function pengampu()
    {
        return $this->hasMany(Pengampu::class, 'Kode_mk', 'Kode_mk');
    }

    // 3. RELASI KE JADWAL AKADEMIK
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'Kode_mk', 'Kode_mk');
    }

    // 4. RELASI KE KRS
    public function krs()
    {
        return $this->hasMany(Krs::class, 'Kode_mk', 'Kode_mk');
    }

    // 5. RELASI KE PRESENSI
    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'Kode_mk', 'Kode_mk');
    }
}