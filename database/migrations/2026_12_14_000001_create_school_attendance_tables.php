<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Teacher (role=3 user) -> classes they may mark attendance for.
        // section_id null = whole level. Uniqueness of the nullable-section
        // case is enforced in TeacherController (MySQL unique treats NULLs
        // as distinct).
        Schema::create('teacher_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('level_id')->constrained('levels')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['teacher_id', 'level_id', 'section_id']);
            $table->index(['level_id', 'section_id']);
        });

        // Marked by super admin (role=1). Displayed as a label only —
        // attendance can still be recorded on a holiday (by design decision).
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->string('name');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Per-user calendar preference ('ad'|'bs'); null = config default.
        Schema::table('users', function (Blueprint $table) {
            $table->string('calendar_preference', 10)->nullable()->after('role');
        });

        // One attendance row per student/day and per teacher/day.
        // Dedupe first (keep latest row) so the unique index can be added
        // on productions that already contain retry duplicates.
        foreach (['attendances' => 'student_id', 'teacher_attendances' => 'user_id'] as $table => $key) {
            DB::table($table)
                ->select($key, 'date', DB::raw('COUNT(*) as c'))
                ->groupBy($key, 'date')
                ->having('c', '>', 1)
                ->get()
                ->each(function ($row) use ($table, $key) {
                    $keepId = DB::table($table)->where($key, $row->{$key})->where('date', $row->date)->max('id');
                    DB::table($table)->where($key, $row->{$key})->where('date', $row->date)->where('id', '!=', $keepId)->delete();
                });

            Schema::table($table, function (Blueprint $table) use ($key) {
                $table->unique([$key, 'date']);
            });
        }
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique(['student_id', 'date']);
        });
        Schema::table('teacher_attendances', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'date']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('calendar_preference');
        });
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('teacher_classes');
    }
};
