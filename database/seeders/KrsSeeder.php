<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KrsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('krs')->insert([
        ['npm' => 'MH24017', 'kode_matakuliah' => 'MK001'],
        ['npm' => 'MH24028', 'kode_matakuliah' => 'MK002'],
        ['npm' => 'MH24031', 'kode_matakuliah' => 'MK003'],
        ['npm' => 'MH24033', 'kode_matakuliah' => 'MK004'],

    ]);
    }
}
