<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        $matakuliah = [
            // SEMESTER 1 (Lanjutan)
            ['Kode_mk' => 'MK_1_3', 'Nama_mk' => 'Algoritma & Pemrograman', 'sks' => 3, 'semester' => 1],
            ['Kode_mk' => 'MK_1_4', 'Nama_mk' => 'Matematika Diskrit', 'sks' => 2, 'semester' => 1],
            ['Kode_mk' => 'MK_1_5', 'Nama_mk' => 'Pengantar Teknologi Informasi', 'sks' => 2, 'semester' => 1],
            ['Kode_mk' => 'MK_1_6', 'Nama_mk' => 'Bahasa Inggris Teknis', 'sks' => 2, 'semester' => 1],

            // SEMESTER 2
            ['Kode_mk' => 'MK_2_1', 'Nama_mk' => 'Struktur Data', 'sks' => 3, 'semester' => 2],
            ['Kode_mk' => 'MK_2_3', 'Nama_mk' => 'Arsitektur Komputer', 'sks' => 3, 'semester' => 2],
            ['Kode_mk' => 'MK_2_4', 'Nama_mk' => 'Sistem Operasi', 'sks' => 3, 'semester' => 2],
            ['Kode_mk' => 'MK_2_5', 'Nama_mk' => 'Statistika & Probabilitas', 'sks' => 2, 'semester' => 2],

            // SEMESTER 3
            ['Kode_mk' => 'MK_3_2', 'Nama_mk' => 'Pemrograman Berorientasi Objek', 'sks' => 3, 'semester' => 3],
            ['Kode_mk' => 'MK_3_3', 'Nama_mk' => 'Jaringan Komputer', 'sks' => 3, 'semester' => 3],
            ['Kode_mk' => 'MK_3_4', 'Nama_mk' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'semester' => 3],
            ['Kode_mk' => 'MK_3_5', 'Nama_mk' => 'Sistem Informasi Manajemen', 'sks' => 2, 'semester' => 3],

            // SEMESTER 4
            ['Kode_mk' => 'MK_4_1', 'Nama_mk' => 'Pemrograman Mobile', 'sks' => 3, 'semester' => 4],
            ['Kode_mk' => 'MK_4_2', 'Nama_mk' => 'Keamanan Siber', 'sks' => 3, 'semester' => 4],
            ['Kode_mk' => 'MK_4_3', 'Nama_mk' => 'Desain Antarmuka (UI/UX)', 'sks' => 2, 'semester' => 4],
            ['Kode_mk' => 'MK_4_4', 'Nama_mk' => 'Kecerdasan Buatan', 'sks' => 3, 'semester' => 4],

            // SEMESTER 5
            ['Kode_mk' => 'MK_5_1', 'Nama_mk' => 'Cloud Computing', 'sks' => 3, 'semester' => 5],
            ['Kode_mk' => 'MK_5_2', 'Nama_mk' => 'Data Mining', 'sks' => 3, 'semester' => 5],
            ['Kode_mk' => 'MK_5_3', 'Nama_mk' => 'Metodologi Penelitian', 'sks' => 2, 'semester' => 5],
            ['Kode_mk' => 'MK_5_4', 'Nama_mk' => 'Technopreneurship', 'sks' => 2, 'semester' => 5],

            // SEMESTER 6
            ['Kode_mk' => 'MK_6_1', 'Nama_mk' => 'Etika Profesi', 'sks' => 2, 'semester' => 6],
            ['Kode_mk' => 'MK_6_2', 'Nama_mk' => 'Kriptografi', 'sks' => 3, 'semester' => 6],
            ['Kode_mk' => 'MK_6_3', 'Nama_mk' => 'Manajemen Proyek TI', 'sks' => 3, 'semester' => 6],
            ['Kode_mk' => 'MK_6_4', 'Nama_mk' => 'Sistem Terdistribusi', 'sks' => 3, 'semester' => 6],

            // SEMESTER 7
            ['Kode_mk' => 'MK_7_1', 'Nama_mk' => 'Kuliah Kerja Nyata (KKN)', 'sks' => 4, 'semester' => 7],
            ['Kode_mk' => 'MK_7_2', 'Nama_mk' => 'Pra-Skripsi / Seminar Usul', 'sks' => 2, 'semester' => 7],
            ['Kode_mk' => 'MK_7_3', 'Nama_mk' => 'Analisis Data Besar', 'sks' => 3, 'semester' => 7],
        ];

        DB::table('matakuliah')->insert($matakuliah);
    }
}