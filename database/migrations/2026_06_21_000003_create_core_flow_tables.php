<?php

use App\Enums\PenempatanStatus;
use App\Enums\PengajuanStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_magangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->foreignId('divisi_id')->constrained('divisis')->restrictOnDelete();
            $table->foreignId('periode_id')->constrained('periodes')->restrictOnDelete();
            $table->string('surat_pengantar');
            $table->string('cv');
            $table->text('keterangan')->nullable();
            $table->string('status')->default(PengajuanStatus::Pending->value)->index();
            $table->timestamps();

            $table->index(['mahasiswa_id', 'status']);
        });

        Schema::create('penempatan_magangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->foreignId('divisi_id')->constrained('divisis')->restrictOnDelete();
            $table->foreignId('dosen_pembimbing_id')->constrained('dosen_pembimbing')->restrictOnDelete();
            $table->foreignId('pembimbing_lapangan_id')->constrained('pembimbing_lapangan')->restrictOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status')->default(PenempatanStatus::Active->value)->index();
            $table->timestamps();

            $table->index(['mahasiswa_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penempatan_magangs');
        Schema::dropIfExists('pengajuan_magangs');
    }
};
