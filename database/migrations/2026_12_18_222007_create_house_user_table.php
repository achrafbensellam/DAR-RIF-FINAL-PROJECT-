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
        Schema::create('house_user', function (Blueprint $table) {
            $table->foreignId('house_id')->constrained();
            $table->foreignId('user_id')->constrained();


            // hadi kat3tina wahed composite primary key
            // li kaymne3 nafs user yzid nafs house f favorites kter mn merra
            // ya3ni user i9dar it3awed o house i9dar it3awed walkin
            // sfs user o nfs house mkayt3awdox w lafr9 binha o bin unique 
            // anaha kt3ti wahed l key ldak row o unique katmne3
            // ghir repetition.

            $table->primary(['house_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('house_user');
    }
};
