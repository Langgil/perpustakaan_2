<?php

namespace Database\Seeders;

use Database\Seeders\UserSeeder;
use Database\Seeders\BukuSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
           KategoriSeeder::class,
            UserSeeder::class,
            BukuSeeder::class,
        ]);
    }
}
