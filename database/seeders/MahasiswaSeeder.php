<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mahasiswa')->insert([
            ['npm' => 'MH24017', 'nidn' => 'D001', 'nama' => 'Nazwa Salsabila'],
            ['npm' => 'MH24028', 'nidn' => 'D002', 'nama' => 'Aldi Saputra'],
            ['npm' => 'MH24031', 'nidn' => 'D003', 'nama' => 'Abimana Aryasatya'],
            ['npm' => 'MH24033', 'nidn' => 'D004', 'nama' => 'Morgan Oey'],
    ]);
    
    }
}
