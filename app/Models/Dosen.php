<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'NIP';
    public $incrementing = false;
    protected $keyType = 'string';
    
    // Tambahkan ini agar Laravel tidak mencari kolom created_at & updated_at
    public $timestamps = false; 

    protected $fillable = ['NIP', 'Nama', 'Alamat', 'Nohp'];
}