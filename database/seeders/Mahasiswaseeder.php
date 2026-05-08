<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Facades\DB;
use Illuminate\Database\Seeder;

class Mahasiswaseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mahasiswas')->insert([
            'nama' => 'Rizal Ahmad Fauzi',
            'nim' => '240414026',
            'jurusan' => 'IF',
            'created_at' => now(),
            'Update_at' => now(),
        ]);
    }
}
