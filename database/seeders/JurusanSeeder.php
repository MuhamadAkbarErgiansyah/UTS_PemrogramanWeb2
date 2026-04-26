<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        Jurusan::create([
            'nama_jurusan' => 'S1 Teknik Informatika',
            'akreditasi' => 'A',
        ]);

        Jurusan::create([
            'nama_jurusan' => 'S1 Teknik Industri',
            'akreditasi' => 'A',
        ]);

        Jurusan::create([
            'nama_jurusan' => 'S1 Desain Komunikasi Visual (DKV)',
            'akreditasi' => 'B',
        ]);

        Jurusan::create([
            'nama_jurusan' => 'S1 Bisnis Digital',
            'akreditasi' => 'B',
        ]);

        Jurusan::create([
            'nama_jurusan' => 'S1 Manajemen Retail',
            'akreditasi' => 'B',
        ]);
    }
}
