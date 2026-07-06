<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navigation_nodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('floor_id')->constrained('floors')->cascadeOnDelete();
            $table->string('node_id', 50)->unique(); // e.g., "GDA-L1-N001"
            $table->enum('tipe', ['ruangan', 'koridor', 'tangga', 'pintu_masuk', 'lift', 'parkiran']);
            $table->decimal('x', 8, 2);
            $table->decimal('y', 8, 2);
            $table->string('label')->nullable();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_nodes');
    }
};
