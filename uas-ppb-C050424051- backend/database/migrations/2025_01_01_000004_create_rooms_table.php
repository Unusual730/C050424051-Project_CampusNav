<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('floor_id')->constrained('floors')->cascadeOnDelete();
            $table->string('kode_ruangan', 20)->unique();
            $table->string('nama');
            $table->enum('tipe', ['kelas', 'lab', 'aula', 'kantor', 'toilet', 'mushola', 'lainnya'])->default('kelas');
            $table->integer('kapasitas')->default(0);
            $table->enum('status', ['tersedia', 'digunakan', 'pemeliharaan'])->default('tersedia');
            $table->text('alasan_status')->nullable();
            $table->decimal('posisi_x', 8, 2)->nullable(); // X coordinate on SVG floor plan
            $table->decimal('posisi_y', 8, 2)->nullable(); // Y coordinate on SVG floor plan
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
