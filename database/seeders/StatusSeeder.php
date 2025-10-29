<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        $status = [
            ['nama_status' => 'Pending', 'deskripsi' => 'Menunggu pembayaran'],
            ['nama_status' => 'Diproses', 'deskripsi' => 'Pesanan sedang diproses'],
            ['nama_status' => 'Dikirim', 'deskripsi' => 'Pesanan sedang dalam pengiriman'],
            ['nama_status' => 'Selesai', 'deskripsi' => 'Pesanan telah selesai'],
            ['nama_status' => 'Dibatalkan', 'deskripsi' => 'Pesanan dibatalkan'],
            ['nama_status' => 'Dikembalikan', 'deskripsi' => 'Pesanan dikembalikan'],
        ];

        foreach ($status as $s) {
            DB::table('status')->insert([
                'nama_status' => $s['nama_status'],
                'deskripsi' => $s['deskripsi'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}