<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('owner_rejection_reason')->nullable();
            $table->timestamp('owner_submitted_at')->nullable();
            $table->timestamp('owner_reviewed_at')->nullable();
            $table->unsignedBigInteger('owner_reviewed_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['owner_rejection_reason','owner_submitted_at','owner_reviewed_at','owner_reviewed_by']);
        });
    }
};
