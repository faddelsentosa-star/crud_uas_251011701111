<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('desserts', function (Blueprint $table) {
            $table->id('id_dessert');
            $table->string('gambar', 255);
            $table->string('nama_dessert', 150);
            $table->text('komposisi');
            $table->unsignedBigInteger('harga');
            $table->string('kategori', 100);
            $table->string('deskripsi_singkat', 255)->nullable();
            $table->enum('status', ['Tersedia', 'Habis'])->default('Tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('desserts');
    }
};
