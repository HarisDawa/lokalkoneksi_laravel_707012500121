<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan_jasa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_jasa')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_pemesan', 150);
            $table->string('lokasi_alamat', 200);
            $table->text('keterangan');
            $table->integer('estimasi_tarif')->default(50000);
            $table->string('status', 50)->default('Menunggu Konfirmasi');
            $table->string('foto_name')->nullable();
            $table->string('foto_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_jasa');
    }
};
