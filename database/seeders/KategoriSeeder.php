<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        $kategoriList = [
            'Elektronik',
            'Fashion',
            'Makanan & Minuman',
            'Kesehatan & Kecantikan',
            'Rumah Tangga',
            'Olahraga',
            'Mainan & Hobi',
            'Buku & Alat Tulis'
        ];

        foreach ($kategoriList as $kategori) {
            DB::table('kategori')->insert([
                'nama_kategori' => $kategori,
                'deskripsi' => $faker->sentence(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}