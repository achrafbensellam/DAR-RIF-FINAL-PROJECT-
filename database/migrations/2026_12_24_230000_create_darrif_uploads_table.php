<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('darrif_uploads', function (Blueprint $table) {
            $table->string('path')->primary();
            $table->boolean('private');
            $table->longText('contents');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('darrif_uploads');
    }
};
