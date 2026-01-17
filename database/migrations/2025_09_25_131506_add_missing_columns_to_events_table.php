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
            // Add missing columns for enhanced event management
            $table->string('location')->nullable()->after('description');
            $table->integer('max_attendees')->nullable()->after('location');
            $table->datetime('registration_deadline')->nullable()->after('max_attendees');
            $table->boolean('is_featured')->default(false)->after('registration_deadline');
            $table->boolean('requires_approval')->default(false)->after('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'location',
                'max_attendees',
                'registration_deadline',
                'is_featured',
                'requires_approval'
            ]);
        });
    }
};
