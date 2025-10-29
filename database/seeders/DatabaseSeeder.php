<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MetodeBayarSeeder::class,
            StatusSeeder::class,
            KategoriSeeder::class,
            PembeliSeeder::class,
            ProdukSeeder::class,
            PesananSeeder::class,
        ]);
    }
}