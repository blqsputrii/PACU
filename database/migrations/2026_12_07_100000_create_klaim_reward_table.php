<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klaim_reward', function (Blueprint $table) {
            $table->id('id_klaim');
            $table->unsignedInteger('jumlah_poin');
            $table->string('keterangan');
            $table->string('status', 20)->default('Pending');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('waktu_keputusan')->nullable();
            $table->foreignId('id_user')->constrained('users', 'id_user');
            $table->foreignId('id_admin')->nullable()->constrained('users', 'id_user');
            $table->foreignId('id_poin')->nullable()->constrained('points_ledger', 'id_poin');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klaim_reward');
    }
};
