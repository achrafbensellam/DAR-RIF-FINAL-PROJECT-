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
        Schema::create('houses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('neighborhood_id')->constrained();
            $table->string('title');
            $table->string('type');
            $table->text('description');
            $table->string('address');
            $table->integer('rooms');
            $table->integer('beds');
            $table->integer('bathrooms');
            $table->integer('max_guests');
            $table->decimal('price_per_night',8,2);
            $table->decimal('summer_price_per_night',8,2)->nullable();
            $table->decimal('monthly_price',10,2)->nullable();
            $table->decimal('cleaning_fee',8,2);
            $table->integer('min_nights')->default(2);
            $table->boolean('is_published')->default(false);
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('houses');
    }
};
