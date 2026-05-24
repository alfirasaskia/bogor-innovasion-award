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
        Schema::create('inovasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('judul');
            $table->string('kategori');
            $table->string('bidang_lomba')->nullable();
            $table->text('deskripsi');
            $table->string('nama_inovator');
            $table->string('no_hp_inovator');
            $table->string('instansi');
            $table->string('dokumen')->nullable();
            $table->string('foto')->nullable();
            $table->string('video')->nullable();
            $table->enum('status', ['draft', 'submit', 'valid', 'ditolak'])->default('draft');
            $table->string('kategori_peserta')->nullable(); // Individu/Tim
            $table->string('nama_inovasi')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kategori_pan')->nullable();
            $table->string('asal_instansi')->nullable();
            $table->text('deskripsi_singkat')->nullable();
            $table->string('file_proposal')->nullable();
            $table->string('file_dokumentasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inovasis');
    }
};
