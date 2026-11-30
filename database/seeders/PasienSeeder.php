<?php

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Budi Santoso', 'nik' => '3273010101900001', 'tanggal_lahir' => '1990-01-01', 'jenis_kelamin' => 'Laki-laki', 'alamat' => 'Jl. Merdeka No. 1, Bandung', 'no_hp' => '081234567890'],
            ['nama' => 'Siti Aminah', 'nik' => '3273014502950002', 'tanggal_lahir' => '1995-02-05', 'jenis_kelamin' => 'Perempuan', 'alamat' => 'Jl. Asia Afrika No. 5, Bandung', 'no_hp' => '081298765432'],
        ];

        foreach ($data as $row) {
            Pasien::updateOrCreate(['nik' => $row['nik']], $row);
        }
    }
}