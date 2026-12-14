<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Rename existing columns to match Module 12 naming
            $table->renameColumn('event_date', 'date');
            $table->renameColumn('start_time', 'time_start');
            $table->renameColumn('end_time', 'time_end');

            // Add missing columns
            $table->string('category', 100)->default('General')->after('location');
            $table->enum('status', ['upcoming', 'ongoing', 'past', 'cancelled'])
                  ->default('upcoming')
                  ->after('is_full');
            $table->boolean('is_free')->default(true)->after('capacity');
            $table->string('contact_email')->nullable()->after('is_free');
            $table->date('registration_deadline')->nullable()->after('contact_email');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'status',
                'is_free',
                'contact_email',
                'registration_deadline'
            ]);

            $table->renameColumn('date', 'event_date');
            $table->renameColumn('time_start', 'start_time');
            $table->renameColumn('time_end', 'end_time');
        });
    }
};