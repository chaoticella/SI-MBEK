<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kondisi_fisik', function (Blueprint $table) {
            $table->id('id_kondisi');

            $table->foreignId('id_kambing')
                ->constrained('kambing', 'id_kambing')
                ->cascadeOnDelete();

            $table->foreignId('id_user')
                ->constrained('user', 'id_user')
                ->restrictOnDelete();

            $table->date('tanggal_cek');
            $table->decimal('berat_badan', 6, 2);
            $table->enum('nafsu_makan', ['baik', 'sedang', 'buruk']);
            $table->decimal('suhu_tubuh', 4, 1);
            $table->decimal('bcs', 2, 1)->nullable();
            $table->smallInteger('famacha')->nullable();

            $table->timestamps();

            $table->unique(['id_kambing', 'tanggal_cek']);
            $table->index('tanggal_cek');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kondisi_fisik');
    }
};
