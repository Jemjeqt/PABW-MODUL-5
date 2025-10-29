<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique();
            $table->unsignedBigInteger('pembeli_id');
            $table->decimal('total_harga', 10, 2);
            $table->unsignedBigInteger('status_id');
            $table->unsignedBigInteger('metodebayar_id');
            $table->timestamps();

            // Foreign keys
            $table->foreign('pembeli_id')
                ->references('id')
                ->on('pembeli')
                ->onDelete('cascade');

            $table->foreign('status_id')
                ->references('id')
                ->on('status')
                ->onDelete('cascade');

            $table->foreign('metodebayar_id')
                ->references('id')
                ->on('metodebayar')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
