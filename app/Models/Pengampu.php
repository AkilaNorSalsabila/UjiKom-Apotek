<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengampu extends Model
{
    protected $table = 'pengampu';
    public $timestamps = false;
    
    // Karena tabel pengampu biasanya tidak pakai 'id', melainkan Kode_mk & NIP
    protected $fillable = ['Kode_mk', 'NIP'];

    // 1. Relasi ke Dosen (Sudah benar)
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'NIP', 'NIP');
    }

    // 2. TAMBAHKAN INI: Relasi ke Matakuliah agar tidak error lagi
    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class, 'Kode_mk', 'Kode_mk');
    }
}