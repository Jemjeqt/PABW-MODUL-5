<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        for ($i = 0; $i < 20; $i++) {
            DB::table('produk')->insert([
                'nama_produk' => $faker->words(3, true),
                'deskripsi' => $faker->paragraph(2),
                'harga' => $faker->numberBetween(10000, 1000000),
                'stok' => $faker->numberBetween(0, 100),
                'kategori_id' => $faker->numberBetween(1, 8),
                'gambar' => 'produk_' . ($i + 1) . '.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}