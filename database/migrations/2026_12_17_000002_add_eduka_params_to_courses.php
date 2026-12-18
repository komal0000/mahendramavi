<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('instructor_name')->nullable()->after('short_name');
            $table->string('instructor_photo')->nullable()->after('instructor_name');
            $table->unsignedInteger('students_enrolled')->nullable()->after('seats');
            $table->unsignedInteger('quizzes')->nullable()->after('students_enrolled');
            $table->string('language')->nullable()->after('quizzes');
            $table->string('skill_level')->nullable()->after('language');
            $table->string('location')->nullable()->after('skill_level');
            $table->boolean('has_certificate')->default(false)->after('location');
            $table->boolean('has_assessments')->default(false)->after('has_certificate');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'instructor_name', 'instructor_photo', 'students_enrolled', 'quizzes',
                'language', 'skill_level', 'location', 'has_certificate', 'has_assessments',
            ]);
        });
    }
};
