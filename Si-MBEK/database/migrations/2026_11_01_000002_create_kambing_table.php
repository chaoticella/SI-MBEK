<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kambing', function (Blueprint $table) {
            $table->id('id_kambing');
            $table->foreignId('id_kandang')
                ->constrained('kandang', 'id_kandang')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('jenis_ras', 50);
            $table->enum('jenis_kelamin', ['jantan', 'betina']);
            $table->date('tanggal_lahir')->nullable();
            $table->enum('status_ternak', ['indukan', 'anakan']);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();

            $table->index('id_kandang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kambing');
    }
};
