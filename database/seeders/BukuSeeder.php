<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $buku =[
            [
            //nama kolom sesuai tabel database => value
            'judul' => 'pemrograman Code Igbiter 4',
            'pengarang' => 'Dendy',
            'tahun_terbit' => '2025',
            'created_at' => now(),
            'updated_at' => now()   
        ],
        [
            'judul' => 'pemrograman Laravel 12',
            'pengarang' => 'Kurniawan',
            'tahun_terbit' => '2026',
            'created_at' => now(),
            'updated_at' => now()
        
        ]];
        DB::table('buku')->insert($buku);

    }
}
