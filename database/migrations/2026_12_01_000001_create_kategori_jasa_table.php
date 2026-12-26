<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_jasa', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 150)->unique();
            $table->text('deskripsi')->nullable();
            $table->string('tingkat_prioritas', 40)->default('Sedang');
            $table->integer('tarif_mulai')->default(35000);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_jasa');
    }
};
