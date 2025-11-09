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
        Schema::table('events', function (Blueprint $table) {
            // Add indexes for better query performance
            if (!Schema::hasIndex('events', ['event_date'])) {
                $table->index('event_date');
            }
            if (!Schema::hasIndex('events', ['category'])) {
                $table->index('category');
            }
            if (!Schema::hasIndex('events', ['status'])) {
                $table->index('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['event_date']);
            $table->dropIndex(['category']);
            $table->dropIndex(['status']);
        });
    }
};