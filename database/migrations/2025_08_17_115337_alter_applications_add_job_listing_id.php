<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            // Add seeker id if your original table didn't have it (safe to keep)
            if (!Schema::hasColumn('applications', 'user_id')) {
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
            }

            // Add the missing job foreign key
            if (!Schema::hasColumn('applications', 'job_listing_id')) {
                $table->foreignId('job_listing_id')
                      ->constrained('job_listings')
                      ->onDelete('cascade');
            }

            // Optional columns if you don’t already have them
            if (!Schema::hasColumn('applications', 'cover_letter')) {
                $table->text('cover_letter')->nullable();
            }
            if (!Schema::hasColumn('applications', 'cv_file_path')) {
                $table->string('cv_file_path')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            if (Schema::hasColumn('applications', 'job_listing_id')) {
                $table->dropConstrainedForeignId('job_listing_id');
            }
        });
    }
};

