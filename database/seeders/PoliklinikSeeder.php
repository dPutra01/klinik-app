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
        foreach (['Poli Umum', 'Poli Gigi', 'Poli Anak', 'Poli Mata'] as $nama) {
        \App\Models\Poliklinik::firstOrCreate(['nama' => $nama]);
    }
}
