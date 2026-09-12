<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes for the columns the app filters and sorts on.
 *
 * Without them MySQL scans the whole table for every admin listing, role
 * filter and published-courses query — unnoticeable on a handful of rows,
 * increasingly slow as students and certificates accumulate.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
            $table->index('is_active');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->index(['is_published', 'is_featured']);
            $table->index('level');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->index('status');
            $table->index('student_name');
        });

        Schema::table('lesson_completions', function (Blueprint $table) {
            $table->index('user_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->index('is_approved');
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->index('is_read');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['is_active']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex(['is_published', 'is_featured']);
            $table->dropIndex(['level']);
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['student_name']);
        });

        Schema::table('lesson_completions', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex(['is_approved']);
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropIndex(['is_read']);
        });
    }
};
