<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('amenities', 'icon')) {
            Schema::table('amenities', function (Blueprint $table) {
                $table->string('icon')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Preserve icons, including any column that predated this module.
    }
};
