<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PoliklinikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'Poli Umum', 'deskripsi' => 'Pemeriksaan kesehatan untuk umum'],
            ['nama' => 'Poli Gigi', 'deskripsi' => 'Pemeriksaan kesehatan gigi dan mulut'],
        ];

        foreach ($data as $row) {
            Poliklinik::updateOrCreate(['nama' => $row['nama']], $row);
        }
    }
}
