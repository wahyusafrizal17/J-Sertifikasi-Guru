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
        Schema::create('sertifikasis', function (Blueprint $table) {
            $table->id();
            $table->string('nm_sertifikasi');
            $table->enum('jenis_sertifikasi', ['pendidikan', 'profesi', 'keahlian khusus']);
            $table->string('bidang_sertifikasi');
            $table->date('tgl_pembaruan');
            $table->foreignId('guru_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sertifikasis');
    }
};