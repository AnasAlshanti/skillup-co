<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->string('student_name_en')->nullable()->after('student_name');
            $table->string('course_name_en')->nullable()->after('course_name');
            $table->unsignedInteger('training_hours')->nullable()->after('instructor_name');
            $table->date('start_date')->nullable()->after('training_hours');
            $table->date('end_date')->nullable()->after('start_date');
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn(['student_name_en', 'course_name_en', 'training_hours', 'start_date', 'end_date']);
        });
    }
};
