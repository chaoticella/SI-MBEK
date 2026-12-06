<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyakit', function (Blueprint $table) {
            $table->id('id_penyakit');

            $table->foreignId('id_kambing')
                ->constrained('kambing', 'id_kambing')
                ->cascadeOnDelete();

            $table->foreignId('id_user')
                ->constrained('user', 'id_user')
                ->restrictOnDelete();

            $table->date('tanggal_sakit');
            $table->text('gejala');
            $table->string('jenis_obat_vaksin')->nullable();
            $table->date('tanggal_sembuh')->nullable();
            $table->date('tanggal_kematian')->nullable();

            $table->timestamps();

            $table->index('tanggal_sakit');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyakit');
    }
};
