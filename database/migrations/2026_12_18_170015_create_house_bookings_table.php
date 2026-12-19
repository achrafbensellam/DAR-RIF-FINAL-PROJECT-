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
        Schema::create('house_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('house_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('guests');
            $table->integer('nights');
            $table->decimal('subtotal',10,2);
            $table->decimal('cleaning_fee',8,2);
            $table->decimal('discount',10,2);
            $table->decimal('total',10,2);
            $table->decimal('deposit',10,2);
            $table->dateTime('deposit_paid_at')->nullable();
            $table->text('message')->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('house_bookings');
    }
};
