<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuangSeeder extends Seeder
{
    public function run()
    {
        DB::table('ruang')->insert([
            ['id_ruang' => 'R001', 'nama_ruang' => 'RPL'],
            ['id_ruang' => 'R002', 'nama_ruang' => 'Lab Basis Data'],
            ['id_ruang' => 'R003', 'nama_ruang' => 'Lab AJK'],
            ['id_ruang' => 'R004', 'nama_ruang' => 'Lab Multimedia'],
            ['id_ruang' => 'R005', 'nama_ruang' => 'Aula Utama'],
        ]);
    }
}