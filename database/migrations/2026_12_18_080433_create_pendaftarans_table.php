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
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->foreignId('peserta_id')->constrained('pesertas')->onDelete('cascade');
            $table->string('kode_tiket')->unique();
            $table->enum('status', ['menunggu', 'terkonfirmasi', 'batal'])->default('menunggu');
            $table->dateTime('tanggal_daftar')->useCurrent();
            $table->timestamps();

            $table->unique(['event_id', 'peserta_id']); //untuk cegah pendaftar ganda di event yang sama
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
