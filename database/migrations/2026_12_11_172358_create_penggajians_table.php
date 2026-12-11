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
        Schema::create('penggajians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained()->cascadeOnDelete();
            $table->string('periode');
            $table->unsignedTinyInteger('hari_hadir');
            $table->unsignedTinyInteger('jam_lembur')->default(0);
            $table->unsignedBigInteger('tunjangan');
            $table->unsignedBigInteger('lembur');
            $table->unsignedBigInteger('potongan_absen');
            $table->unsignedBigInteger('pajak');
            $table->unsignedBigInteger('gaji_bersih');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggajians');
    }
};
