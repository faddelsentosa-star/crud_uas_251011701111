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
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan', 150);
            $table->string('tagline', 220);
            $table->text('deskripsi_hero');
            $table->text('tentang_kami');
            $table->text('visi');
            $table->text('misi');
            $table->string('tahun_berdiri', 10)->default('2019');
            $table->text('alamat');
            $table->string('telepon', 50);
            $table->string('email', 120);
            $table->string('jam_operasional', 150);
            $table->string('instagram', 100)->default('@cremeandco.patisserie');
            $table->string('logo', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
