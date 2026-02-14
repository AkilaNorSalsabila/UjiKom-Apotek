<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'ruang';

    // Primary key (sesuai gambar skema kamu: id_ruang)
    protected $primaryKey = 'id_ruang';

    // Set false jika id_ruang bukan angka auto-increment (misal: "R01")
    public $incrementing = false;

    // Tipe data primary key
    protected $keyType = 'string';

    // Kolom yang boleh diisi
    protected $fillable = ['id_ruang', 'nama_ruang'];

    // Set false jika tabel kamu tidak punya kolom created_at & updated_at
    public $timestamps = false;
}