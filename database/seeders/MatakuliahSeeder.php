<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatakuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('matakuliah')->insert([
            ['kode_matakuliah' => 'MK001', 'nama_matakuliah' => 'Pemrograman Web II', 'sks' => 3],
            ['kode_matakuliah' => 'MK002', 'nama_matakuliah' => 'Multimedia', 'sks' => 3],
            ['kode_matakuliah' => 'MK003', 'nama_matakuliah' => 'Jaringan Komputer', 'sks' => 3],
            ['kode_matakuliah' => 'MK004', 'nama_matakuliah' => 'Basis Data', 'sks' => 3],
    ]);
    }
}
