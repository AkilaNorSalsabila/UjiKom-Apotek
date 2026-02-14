<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Golongan extends Model
{
    protected $table = 'golongan';
    protected $primaryKey = 'id_Gol';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false; // Karena di database manualmu biasanya tidak ada created_at

    protected $fillable = ['id_Gol', 'nama_Gol'];
}