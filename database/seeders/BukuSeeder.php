<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;
use Faker\Factory as Faker;


class BukuSeeder extends Seeder
{
    public function run(): void
    {
$faker = Faker::create();

        // Kategori:
        // 1 = Fiksi
        // 2 = Nonfiksi
        // 3 = Teknologi

        for ($i = 0; $i < 20; $i++) {
            Buku::create([
                'kategori_id' => $faker->randomElement([1, 2, 3]),
                'judul'       => $faker->sentence(3),
                'penulis'     => $faker->name(),
                'penerbit'    => $faker->company(),
                'tahun'       => $faker->year(),
                'jumlah'      => $faker->numberBetween(3, 20),
            ]);
        }    }
}
