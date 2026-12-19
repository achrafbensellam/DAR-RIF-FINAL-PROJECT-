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
        Schema::create('amenity_house', function (Blueprint $table) {
            $table->foreignId('amenity_id')->constrained();
            $table->foreignId('house_id')->constrained();
            $table->primary(['amenity_id','house_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amenity_houses');
    }
};
