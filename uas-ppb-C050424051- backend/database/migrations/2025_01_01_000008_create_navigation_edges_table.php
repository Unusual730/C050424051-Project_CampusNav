<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navigation_edges', function (Blueprint $table) {
            $table->id();
            $table->string('node_from', 50);
            $table->string('node_to', 50);
            $table->decimal('jarak', 8, 2)->default(1); // distance/weight
            $table->boolean('dua_arah')->default(true); // bidirectional edge
            $table->timestamps();

            $table->foreign('node_from')->references('node_id')->on('navigation_nodes')->cascadeOnDelete();
            $table->foreign('node_to')->references('node_id')->on('navigation_nodes')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_edges');
    }
};
