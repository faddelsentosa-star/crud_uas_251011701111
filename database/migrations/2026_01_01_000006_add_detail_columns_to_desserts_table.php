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
        Schema::table('desserts', function (Blueprint $table) {
            if (!Schema::hasColumn('desserts', 'porsi')) {
                $table->string('porsi', 50)->default('1 Pax')->after('status');
            }
            if (!Schema::hasColumn('desserts', 'kalori')) {
                $table->string('kalori', 50)->default('320 kkal')->after('porsi');
            }
            if (!Schema::hasColumn('desserts', 'ketahanan')) {
                $table->string('ketahanan', 60)->default('2 Hari')->after('kalori');
            }
            if (!Schema::hasColumn('desserts', 'rating')) {
                $table->decimal('rating', 2, 1)->default(4.9)->after('ketahanan');
            }
            if (!Schema::hasColumn('desserts', 'jumlah_ulasan')) {
                $table->unsignedInteger('jumlah_ulasan')->default(85)->after('rating');
            }
            if (!Schema::hasColumn('desserts', 'badge_label')) {
                $table->string('badge_label', 50)->nullable()->default('Signature')->after('jumlah_ulasan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('desserts', function (Blueprint $table) {
            $cols = ['porsi', 'kalori', 'ketahanan', 'rating', 'jumlah_ulasan', 'badge_label'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('desserts', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
