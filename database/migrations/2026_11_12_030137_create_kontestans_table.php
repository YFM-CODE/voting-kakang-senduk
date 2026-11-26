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
        Schema::create('kontestans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_peserta', 10)->unique();
            $table->string('nama', 100);
            $table->enum('kategori', ['Kakang', 'Senduk']);
            $table->string('foto', 255);
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('asal_instansi', 150);
            $table->text('visi');
            $table->text('misi');
            $table->text('prestasi')->nullable();
            $table->text('deskripsi');
            $table->timestamps();

            $table->index(['kategori', 'nomor_peserta']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontestans');
    }
};
