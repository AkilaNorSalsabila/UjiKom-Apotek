<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class GolonganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    DB::table('golongan')->insert([
        ['id_Gol' => 'A', 'nama_Gol' => 'Golongan A'],
        ['id_Gol' => 'B', 'nama_Gol' => 'Golongan B'],
        ['id_Gol' => 'C', 'nama_Gol' => 'Golongan C'],
        ['id_Gol' => 'D', 'nama_Gol' => 'Golongan D'],
        ['id_Gol' => 'E', 'nama_Gol' => 'Golongan E'],
    ]);
}
}
