<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penutupan_periode', function (Blueprint $table) {
            $table->id('id_penutupan');
            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');
            $table->unsignedInteger('total_pegawai')->default(0);
            $table->integer('total_poin')->default(0);
            $table->string('catatan')->nullable();
            $table->timestamp('waktu_penutupan')->useCurrent();
            $table->foreignId('id_user')->constrained('users', 'id_user');
            $table->unique(['bulan', 'tahun']);
            $table->timestamps();
        });

        Schema::table('monthly_leaderboard', function (Blueprint $table) {
            $table->foreignId('id_penutupan')->nullable()
                ->constrained('penutupan_periode', 'id_penutupan')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('monthly_leaderboard', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_penutupan');
        });

        Schema::dropIfExists('penutupan_periode');
    }
};
