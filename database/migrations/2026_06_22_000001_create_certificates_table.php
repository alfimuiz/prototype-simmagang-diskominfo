<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->foreignId('penempatan_id')->constrained('penempatan_magangs')->cascadeOnDelete();
            $table->string('nomor_sertifikat')->unique();
            $table->string('snapshot_nama');
            $table->string('snapshot_nim');
            $table->string('snapshot_program_studi');
            $table->string('snapshot_divisi');
            $table->date('snapshot_periode_mulai');
            $table->date('snapshot_periode_selesai');
            $table->decimal('snapshot_nilai_akhir', 5, 2);
            $table->date('tanggal_terbit');
            $table->string('file_path')->nullable();
            $table->string('status')->default('generated')->index();
            $table->string('verification_token', 80)->unique();
            $table->timestamps();

            $table->unique(['mahasiswa_id', 'penempatan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
