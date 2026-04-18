<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jadwal')->insert([
        [
            'kode_matakuliah' => 'MK001',
            'nidn' => 'D001',
            'kelas' => 'A',
            'hari' => 'Senin',
            'jam' => '08:00:00'
        ],
        [
            'kode_matakuliah' => 'MK002',
            'nidn' => 'D002',
            'kelas' => 'B',
            'hari' => 'Selasa',
            'jam' => '10:00:00'
        ],
        
        [
            'kode_matakuliah' => 'MK003',
            'nidn' => 'D003',
            'kelas' => 'C',
            'hari' => 'Rabu',
            'jam' => '08:00:00'
        ],
        [
            'kode_matakuliah' => 'MK004',
            'nidn' => 'D004',
            'kelas' => 'D',
            'hari' => 'Kamis',
            'jam' => '10:00:00'
        ],
    ]);

    
    }
}
