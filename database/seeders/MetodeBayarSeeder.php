<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetodeBayarSeeder extends Seeder
{
    public function run(): void
    {
        $metode = [
            ['nama_metode' => 'Transfer Bank', 'deskripsi' => 'Pembayaran via transfer bank'],
            ['nama_metode' => 'E-Wallet', 'deskripsi' => 'Pembayaran via OVO, GoPay, Dana'],
            ['nama_metode' => 'COD', 'deskripsi' => 'Cash On Delivery'],
            ['nama_metode' => 'Kartu Kredit', 'deskripsi' => 'Pembayaran via kartu kredit'],
            ['nama_metode' => 'QRIS', 'deskripsi' => 'Pembayaran via QRIS'],
        ];

        foreach ($metode as $m) {
            DB::table('metodebayar')->insert([
                'nama_metode' => $m['nama_metode'],
                'deskripsi' => $m['deskripsi'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}