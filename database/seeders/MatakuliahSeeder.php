<?php

namespace Database\Seeders;

use App\Models\Matakuliah;
use App\Models\Jurusan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        $jurusanIds = Jurusan::pluck('id_jurusan')->toArray();

        $matakuliahData = [
            ['nama_matakuliah' => 'Pemrograman Web 1', 'sks' => 3, 'id_jurusan' => $jurusanIds[0] ?? 1],
            ['nama_matakuliah' => 'Pemrograman Web 2', 'sks' => 3, 'id_jurusan' => $jurusanIds[0] ?? 1],
            ['nama_matakuliah' => 'Database Design', 'sks' => 3, 'id_jurusan' => $jurusanIds[0] ?? 1],
            
            ['nama_matakuliah' => 'Sistem Produksi', 'sks' => 3, 'id_jurusan' => $jurusanIds[1] ?? 2],
            ['nama_matakuliah' => 'Optimasi Proses', 'sks' => 4, 'id_jurusan' => $jurusanIds[1] ?? 2],
            
            ['nama_matakuliah' => 'Desain Grafis', 'sks' => 3, 'id_jurusan' => $jurusanIds[2] ?? 3],
            ['nama_matakuliah' => 'Fotografi', 'sks' => 3, 'id_jurusan' => $jurusanIds[2] ?? 3],
            
            ['nama_matakuliah' => 'E-Commerce', 'sks' => 3, 'id_jurusan' => $jurusanIds[3] ?? 4],
            ['nama_matakuliah' => 'Digital Marketing', 'sks' => 3, 'id_jurusan' => $jurusanIds[3] ?? 4],
            
            ['nama_matakuliah' => 'Manajemen Toko', 'sks' => 3, 'id_jurusan' => $jurusanIds[4] ?? 5],
            ['nama_matakuliah' => 'Customer Service', 'sks' => 3, 'id_jurusan' => $jurusanIds[4] ?? 5],
            ['nama_matakuliah' => 'Supply Chain', 'sks' => 3, 'id_jurusan' => $jurusanIds[4] ?? 5],
        ];

        foreach ($matakuliahData as $data) {
            Matakuliah::create($data);
        }
    }
}
