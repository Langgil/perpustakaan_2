<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            'Teknologi',
            'Pemrograman',
            'Pendidikan',
            'Novel',
            'Sejarah',
            'Sains',
            'Bisnis',
            'Komik',
            'Agama',
            'Psikologi'
        ];

        for ($i = 0; $i < 5; $i++) {
            DB::table('kategoris')->insert([
                'nama' => $kategoris[array_rand($kategoris)],
                'deskripsi' => 'Kategori ' . Str::random(10),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
