<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = [
            [
                'NIP' => '198501012010011001',
                'Nama' => 'Dr. Aris Sudarman, M.Kom', // Kolom sesuai Model
                'Alamat' => 'Jl. Merdeka No. 10, Jakarta',
                'Nohp' => '081234567890', // Kolom sesuai Model
            ],
            [
                'NIP' => '198805122015032002',
                'Nama' => 'Siti Aminah, S.T., M.T.',
                'Alamat' => 'Jl. Mawar No. 5, Bandung',
                'Nohp' => '082198765432',
            ],
            [
                'NIP' => '199011202020121005',
                'Nama' => 'Budi Raharjo, Ph.D',
                'Alamat' => 'Jl. Melati No. 22, Surabaya',
                'Nohp' => '085711223344',
            ],
        ];

        // Pastikan nama tabel adalah 'dosen' (tanpa s)
        DB::table('dosen')->insert($dosen);
    }
}