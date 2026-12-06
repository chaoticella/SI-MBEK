<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perkawinan', function (Blueprint $table) {
            $table->id('id_perkawinan');

            $table->foreignId('id_pejantan')
                ->constrained('kambing', 'id_kambing')
                ->restrictOnDelete();

            $table->foreignId('id_betina')
                ->constrained('kambing', 'id_kambing')
                ->restrictOnDelete();

            $table->foreignId('id_user')
                ->constrained('user', 'id_user')
                ->restrictOnDelete();

            $table->date('tanggal_kawin');
            $table->date('tanggal_melahirkan')->nullable();
            $table->unsignedInteger('litter_size')->nullable();

            $table->timestamps();

            $table->index('tanggal_kawin');
            $table->index('tanggal_melahirkan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perkawinan');
    }
};
