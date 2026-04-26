<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $jurusanIds = Jurusan::pluck('id_jurusan')->toArray();

        $mahasiswaData = [
            ['nim' => '23552011067', 'nama' => 'Muhammad Alphin', 'id_jurusan' => $jurusanIds[0] ?? 1],
            ['nim' => '23552011068', 'nama' => 'Siti Nurhaliza', 'id_jurusan' => $jurusanIds[0] ?? 1],
            ['nim' => '23552011069', 'nama' => 'Ahmad Rizki', 'id_jurusan' => $jurusanIds[1] ?? 2],
            ['nim' => '23552011070', 'nama' => 'Eka Putri', 'id_jurusan' => $jurusanIds[1] ?? 2],
            ['nim' => '23552011071', 'nama' => 'Dedi Gunawan', 'id_jurusan' => $jurusanIds[2] ?? 3],
            ['nim' => '23552011072', 'nama' => 'Rini Handayani', 'id_jurusan' => $jurusanIds[3] ?? 4],
            ['nim' => '23552011073', 'nama' => 'Budi Santoso', 'id_jurusan' => $jurusanIds[4] ?? 5],
            ['nim' => '23552011074', 'nama' => 'Windi Pratama', 'id_jurusan' => $jurusanIds[0] ?? 1],
        ];

        foreach ($mahasiswaData as $data) {
            Mahasiswa::create($data);
        }
    }
}
