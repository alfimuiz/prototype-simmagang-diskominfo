<?php

use App\Enums\MasterStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('divisis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_divisi');
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('kuota')->default(0);
            $table->string('status')->default(MasterStatus::Active->value)->index();
            $table->timestamps();
        });

        Schema::create('periodes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_periode');
            $table->year('tahun')->index();
            $table->date('start_date')->index();
            $table->date('end_date')->index();
            $table->string('status')->default(MasterStatus::Active->value)->index();
            $table->timestamps();
        });

        Schema::create('lokasi_magangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->decimal('latitude', 11, 8);
            $table->decimal('longitude', 11, 8);
            $table->unsignedInteger('radius_meter');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi_magangs');
        Schema::dropIfExists('periodes');
        Schema::dropIfExists('divisis');
    }
};
