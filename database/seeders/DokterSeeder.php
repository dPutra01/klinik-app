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
        $data = [
            ['nama' => 'dr. Andi Pratama',  'spesialis' => 'Dokter Umum',   'no_hp' => '081234567801', 'poli' => 'Poli Umum'],
            ['nama' => 'drg. Siti Rahma',   'spesialis' => 'Dokter Gigi',   'no_hp' => '081234567802', 'poli' => 'Poli Gigi'],
            ['nama' => 'dr. Budi Santoso',  'spesialis' => 'Spesialis Anak', 'no_hp' => '081234567803', 'poli' => 'Poli Anak'],
        ];

        foreach ($data as $d) {
            $poli = \App\Models\Poliklinik::where('nama', $d['poli'])->first();

            \App\Models\Dokter::create([
                'nama'          => $d['nama'],
                'spesialis'     => $d['spesialis'],
                'no_hp'         => $d['no_hp'],
                'poliklinik_id' => $poli->id,
            ]);
        }
    }
}
