<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswa')->insert([
            ['NIM' => 'E41229909', 'Nama' => 'Anggi Ajijah', 'id_Gol' => 'A', 'Alamat' => 'Jember', 'Nohp' => '0812', 'Semester' => 4],
            ['NIM' => 'E41220089', 'Nama' => 'Akila Nor', 'id_Gol' => 'A', 'Alamat' => 'Mojokerto', 'Nohp' => '0813', 'Semester' => 4],
            ['NIM' => 'E41220098', 'Nama' => 'Wildatu', 'id_Gol' => 'A', 'Alamat' => 'Situbondo', 'Nohp' => '0814', 'Semester' => 4],
            ['NIM' => 'E41220076', 'Nama' => 'Nazira', 'id_Gol' => 'A', 'Alamat' => 'Jember', 'Nohp' => '0815', 'Semester' => 4],
            ['NIM' => 'E41220354', 'Nama' => 'Ananta Ghaisani', 'id_Gol' => 'A', 'Alamat' => 'Jember', 'Nohp' => '0816', 'Semester' => 4],
            ['NIM' => 'E41223354', 'Nama' => 'Insan Hidayah', 'id_Gol' => 'B', 'Alamat' => 'Jember', 'Nohp' => '0817', 'Semester' => 4],
            ['NIM' => 'E41228879', 'Nama' => 'Greta', 'id_Gol' => 'B', 'Alamat' => 'Jember', 'Nohp' => '0818', 'Semester' => 4],
            ['NIM' => 'E41227865', 'Nama' => 'Wulan', 'id_Gol' => 'B', 'Alamat' => 'Jember', 'Nohp' => '0819', 'Semester' => 4],
        ]);
    }
}