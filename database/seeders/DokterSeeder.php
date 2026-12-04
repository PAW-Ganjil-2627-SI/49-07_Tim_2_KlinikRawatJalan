<?php

namespace Database\Seeders;

use App\Models\Dokter;
use Illuminate\Database\Seeder;

class DokterSeeder extends Seeder
{
    public function run(): void
    {
        Dokter::insert([
            ['nama' => 'dr. Andini Puspita, Sp.PD', 'spesialisasi' => 'Penyakit Dalam', 'no_sip' => '503/DPMPTSP/2021', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'drg. Rafi Hidayat', 'spesialisasi' => 'Gigi', 'no_sip' => '118/DPMPTSP/2022', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'dr. Sinta Wulandari, Sp.A', 'spesialisasi' => 'Anak', 'no_sip' => '274/DPMPTSP/2020', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
