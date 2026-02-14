<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa'; // Nama tabel di database
    protected $primaryKey = 'NIM'; // Nama kolom kunci utama
    public $incrementing = false; // Karena NIM bukan angka urut otomatis
    protected $keyType = 'string'; // Karena NIM isinya huruf & angka
    
    // Matikan timestamps jika di tabelmu tidak ada kolom created_at & updated_at
    public $timestamps = false; 

    protected $fillable = ['NIM', 'Nama', 'Alamat', 'Nohp', 'Semester', 'id_Gol'];
}