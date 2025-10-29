<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        for ($i = 0; $i < 25; $i++) {
            DB::table('pesanan')->insert([
                'kode_pesanan' => 'ORD-' . strtoupper($faker->bothify('??##??##')),
                'pembeli_id' => $faker->numberBetween(1, 15),
                'total_harga' => $faker->numberBetween(50000, 5000000),
                'status_id' => $faker->numberBetween(1, 6),
                'metodebayar_id' => $faker->numberBetween(1, 5),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}