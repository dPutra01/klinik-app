<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $poli = \App\Models\Poliklinik::first();

        \App\Models\Dokter::updateOrCreate(
            ['nama' => 'dr. Andi Wijaya'],
            ['spesialis' => 'Umum', 'no_hp' => '081234567890', 'poliklinik_id' => $poli->id]
        );
    }
}
