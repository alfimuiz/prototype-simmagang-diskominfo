<?php

use App\Enums\LaporanStatus;
use App\Enums\LogbookStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->date('tanggal');
            $table->text('kegiatan');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('dokumentasi')->nullable();
            $table->string('status')->default(LogbookStatus::Pending->value)->index();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['mahasiswa_id', 'tanggal']);
        });

        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->string('file_pdf');
            $table->string('status')->default(LaporanStatus::Pending->value)->index();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
        Schema::dropIfExists('logbooks');
    }
};
