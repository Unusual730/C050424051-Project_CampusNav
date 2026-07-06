<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('floors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();
            $table->integer('nomor_lantai');
            $table->string('label')->nullable(); // e.g., "Lantai 1", "Ground Floor"
            $table->longText('denah_svg')->nullable();
            $table->string('denah_image')->nullable(); // path to uploaded PNG/SVG file
            $table->timestamps();

            $table->unique(['building_id', 'nomor_lantai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('floors');
    }
};
