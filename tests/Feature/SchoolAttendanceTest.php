<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Holiday;
use App\Models\Level;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentRegistration;
use App\Models\TeacherClass;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SchoolAttendanceTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;
    private AcademicYear $ay;
    private Level $level;
    private Level $otherLevel;
    private Section $section;
    private Student $student;
    private Student $otherStudent;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.school' => true, 'app.attendance' => true]);

        $this->admin = User::firstOrCreate(
            ['email' => 'school-admin@admin.com'],
            ['name' => 'Super Admin', 'password' => Hash::make('admin'), 'role' => 1]
        );

        AcademicYear::query()->update(['status' => 0]);
        $this->ay = new AcademicYear();
        $this->ay->title = '2082-2083 School AY';
        $this->ay->start_date = '2026-01-01';
        $this->ay->end_date = '2026-12-31';
        $this->ay->status = 1;
        $this->ay->save();

        $this->level = new Level();
        $this->level->title = 'Grade 5';
        $this->level->save();
        $this->otherLevel = new Level();
        $this->otherLevel->title = 'Grade 9';
        $this->otherLevel->save();
        $this->section = new Section();
        $this->section->title = 'A';
        $this->section->level_id = $this->level->id;
        $this->section->save();

        $this->student = $this->makeStudent('Assigned Student');
        $this->otherStudent = $this->makeStudent('Other Student');

        $this->register($this->student, $this->level, $this->section, '1');
        $this->register($this->otherStudent, $this->otherLevel, null, '2');
    }

    private function makeStudent(string $name): Student
    {
        $s = new Student();
        $s->name = $name;
        $s->gaurdian_name = 'Guardian';
        $s->save();
        return $s;
    }

    private function register(Student $student, Level $level, ?Section $section, string $rollno): void
    {
        $r = new StudentRegistration();
        $r->student_id = $student->id;
        $r->academic_year_id = $this->ay->id;
        $r->level_id = $level->id;
        $r->section_id = $section?->id;
        $r->rollno = $rollno;
        $r->save();
    }

    private function makeTeacherWithClass(): User
    {
        $this->actingAs($this->admin);
        $this->post(route('admin.teacher.add'), [
            'name' => 'Test Teacher',
            'email' => 'teacher@school.edu',
            'password' => 'secret123',
            'classes' => [$this->level->id . ':' . $this->section->id],
        ])->assertRedirect(route('admin.teacher.index'));

        $teacher = User::where('email', 'teacher@school.edu')->firstOrFail();
        $this->assertSame(3, (int) $teacher->role);
        $this->assertDatabaseHas('teacher_classes', [
            'teacher_id' => $teacher->id,
            'level_id' => $this->level->id,
            'section_id' => $this->section->id,
        ]);
        return $teacher;
    }

    public function test_super_admin_creates_teacher_and_teacher_marks_own_and_assigned_class_attendance(): void
    {
        $teacher = $this->makeTeacherWithClass();

        // Teacher logs in through the normal admin login and lands on attendance.
        auth()->logout();
        $this->post(route('admin.login.submit'), [
            'email' => 'teacher@school.edu',
            'password' => 'secret123',
        ])->assertRedirect(route('teacher.dashboard'));

        $this->actingAs($teacher);
        $classKey = $this->level->id . ':' . $this->section->id;

        $this->get(route('teacher.attendance.index'))
            ->assertOk()
            ->assertSee('Grade 5')
            ->assertSee('A');

        // Own attendance
        $this->post(route('teacher.attendance.mine'), [
            'date' => '2026-05-10',
            'my_present' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('teacher_attendances', [
            'user_id' => $teacher->id,
            'date' => '2026-05-10',
            'present' => 1,
        ]);

        // Load assigned class students
        $this->post(route('teacher.attendance.index'), [
            'date' => '2026-05-10',
            'class' => $classKey,
        ])->assertOk()->assertSee('Assigned Student')->assertDontSee('Other Student');

        // Mark assigned student present
        $this->post(route('teacher.attendance.students'), [
            'date' => '2026-05-10',
            'class' => $classKey,
            'std' => [$this->student->id],
            'std_' . $this->student->id => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('attendances', [
            'student_id' => $this->student->id,
            'date' => '2026-05-10',
            'present' => 1,
        ]);

        // Cannot mark a student from a class that is not assigned
        $this->post(route('teacher.attendance.students'), [
            'date' => '2026-05-10',
            'class' => $classKey,
            'std' => [$this->otherStudent->id],
            'std_' . $this->otherStudent->id => '1',
        ])->assertForbidden();

        $this->assertDatabaseMissing('attendances', [
            'student_id' => $this->otherStudent->id,
            'date' => '2026-05-10',
        ]);

        // Cannot open a class that is not assigned at all
        $this->post(route('teacher.attendance.index'), [
            'date' => '2026-05-10',
            'class' => $this->otherLevel->id . ':',
        ])->assertForbidden();
    }

    public function test_teacher_cannot_access_admin_screens_or_create_holidays(): void
    {
        $teacher = $this->makeTeacherWithClass();

        $this->actingAs($teacher);
        $this->get(route('admin.teacher.index'))->assertRedirect();
        $this->post(route('admin.holiday.index'), [
            'date' => '2026-10-02',
            'name' => 'Dashain',
        ])->assertRedirect();

        $this->assertDatabaseMissing('holidays', ['date' => '2026-10-02']);
    }

    public function test_super_admin_holiday_is_visible_on_attendance_screens(): void
    {
        $this->actingAs($this->admin);
        $this->post(route('admin.holiday.index'), [
            'date' => '2026-10-02',
            'name' => 'Dashain',
        ])->assertRedirect(route('admin.holiday.index'));

        $holiday = Holiday::where('date', '2026-10-02')->firstOrFail();
        $this->assertSame('Dashain', $holiday->name);

        // Admin student-attendance load response carries the holiday label
        $this->postJson(route('admin.student.attendance.index'), [
            'date' => '2026-10-02',
            'level_id' => $this->level->id,
            'section_id' => $this->section->id,
        ])->assertOk()->assertJson(['holiday' => 'Dashain']);

        // Non-holiday date has no label
        $this->postJson(route('admin.student.attendance.index'), [
            'date' => '2026-10-03',
            'level_id' => $this->level->id,
            'section_id' => $this->section->id,
        ])->assertOk()->assertJson(['holiday' => null]);
    }

    public function test_calendar_preference_is_saved_per_user(): void
    {
        $teacher = $this->makeTeacherWithClass();

        $this->actingAs($teacher);
        $this->postJson(route('calendar.preference'), ['calendar' => 'bs'])
            ->assertOk()->assertJson(['calendar' => 'bs']);
        $this->assertSame('bs', $teacher->fresh()->calendar_preference);

        $this->postJson(route('calendar.preference'), ['calendar' => 'xx'])
            ->assertUnprocessable();
    }

    public function test_teacher_dashboard_and_separate_attendance_pages(): void
    {
        $teacher = $this->makeTeacherWithClass();

        $this->actingAs($teacher);

        // Dashboard landing shows both shortcuts as cards
        $this->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('My Attendance')
            ->assertSee('Student Attendance')
            ->assertSee('Grade 5');

        // Own-attendance page is separate from the student page
        $this->get(route('teacher.my-attendance.index'))
            ->assertOk()
            ->assertSee('I am present')
            ->assertDontSee('Load Students');

        $this->get(route('teacher.attendance.index'))
            ->assertOk()
            ->assertSee('Load Students')
            ->assertDontSee('I am present');
    }

    public function test_super_admin_teacher_attendance_page_is_separate_from_student_attendance(): void
    {
        $teacher = $this->makeTeacherWithClass();

        $this->actingAs($this->admin);

        $this->get(route('admin.teacherattendance.index'))->assertOk()->assertSee('Teacher Attendance');

        $this->postJson(route('admin.teacherattendance.index'), [
            'date' => '2026-05-11',
        ])->assertOk()->assertJsonFragment(['email' => 'teacher@school.edu']);

        $this->postJson(route('admin.teacherattendance.add'), [
            'date' => '2026-05-11',
            'std' => [$teacher->id],
            'std_' . $teacher->id => 1,
        ])->assertOk()->assertJson(['status' => true]);

        $this->assertDatabaseHas('teacher_attendances', [
            'user_id' => $teacher->id,
            'date' => '2026-05-11',
            'present' => 1,
        ]);

        // Non-teacher users cannot be marked through this page
        $this->postJson(route('admin.teacherattendance.add'), [
            'date' => '2026-05-11',
            'std' => [$this->admin->id],
        ])->assertForbidden();
    }

    public function test_admin_dashboard_shows_school_attendance_icons_only_when_enabled(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.dashboard.index'))
            ->assertOk()
            ->assertSee('Teacher Attendance')
            ->assertSee('Student Attendance')
            ->assertSee('Holidays');

        config(['app.school' => false]);

        $this->get(route('admin.dashboard.index'))
            ->assertOk()
            ->assertDontSee('Teacher Attendance');
    }

    private function recordStudentAttendance(Student $student, string $date, int $present): void
    {
        \Illuminate\Support\Facades\DB::table('attendances')->updateOrInsert(
            ['student_id' => $student->id, 'date' => $date],
            ['academic_year_id' => $this->ay->id, 'present' => $present, 'created_at' => now(), 'updated_at' => now()]
        );
    }

    public function test_admin_student_attendance_report_summary_and_csv(): void
    {
        $teacher = $this->makeTeacherWithClass();

        // Assigned student: 2 present / 3 marked. Other student: 1/3.
        $this->recordStudentAttendance($this->student, '2026-05-01', 1);
        $this->recordStudentAttendance($this->student, '2026-05-02', 1);
        $this->recordStudentAttendance($this->student, '2026-05-03', 0);
        $this->recordStudentAttendance($this->otherStudent, '2026-05-01', 1);
        $this->recordStudentAttendance($this->otherStudent, '2026-05-02', 0);
        $this->recordStudentAttendance($this->otherStudent, '2026-05-03', 0);
        \Illuminate\Support\Facades\DB::table('teacher_attendances')->updateOrInsert(
            ['user_id' => $teacher->id, 'date' => '2026-05-01'],
            ['academic_year_id' => $this->ay->id, 'present' => 1, 'created_at' => now(), 'updated_at' => now()]
        );

        $this->actingAs($this->admin);

        $this->get(route('admin.attendance-report.index', [
            'from' => '2026-05-01',
            'to' => '2026-05-03',
            'type' => 'student',
        ]))->assertOk()
          ->assertSee('Assigned Student')
          ->assertSee('66.7%')
          ->assertSee('Other Student')
          ->assertSee('33.3%');

        // Filter by the assigned student's level
        $this->get(route('admin.attendance-report.index', [
            'from' => '2026-05-01', 'to' => '2026-05-03', 'type' => 'student',
            'level_id' => $this->level->id, 'academic_year_id' => $this->ay->id,
        ]))->assertOk()->assertSee('Assigned Student')->assertDontSee('Other Student');

        // Teacher report type
        $this->get(route('admin.attendance-report.index', [
            'from' => '2026-05-01', 'to' => '2026-05-03', 'type' => 'teacher',
        ]))->assertOk()->assertSee('teacher@school.edu')->assertSee('100%');

        // CSV export
        $csv = $this->get(route('admin.attendance-report.export', [
            'from' => '2026-05-01', 'to' => '2026-05-03', 'type' => 'student',
        ]))->assertOk();
        $csv->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Assigned Student', $csv->streamedContent());
        $this->assertStringContainsString('66.7', $csv->streamedContent());
    }

    public function test_teacher_report_is_restricted_to_assigned_classes(): void
    {
        $teacher = $this->makeTeacherWithClass();
        $this->recordStudentAttendance($this->student, '2026-05-01', 1);
        $this->recordStudentAttendance($this->otherStudent, '2026-05-01', 1);

        $this->actingAs($teacher);

        $this->get(route('teacher.report.index', [
            'from' => '2026-05-01', 'to' => '2026-05-03',
        ]))->assertOk()->assertSee('Assigned Student')->assertDontSee('Other Student');

        // Asking for another level still only yields assigned-class data
        $this->get(route('teacher.report.index', [
            'from' => '2026-05-01', 'to' => '2026-05-03', 'level_id' => $this->otherLevel->id,
        ]))->assertOk()->assertSee('Assigned Student')->assertDontSee('Other Student');
    }

    public function test_date_picker_calendar_is_driven_by_env_without_ui_toggle(): void
    {
        $this->actingAs($this->admin);

        config(['app.default_calendar' => 'bs']);
        $this->get(route('admin.holiday.index'))
            ->assertOk()
            ->assertSee('class="form-control picker-bs-input"', false)
            ->assertSee('nepali.datepicker.v5.0.6.min.js')
            ->assertDontSee('picker-cal-btn');

        config(['app.default_calendar' => 'ad']);
        $this->get(route('admin.holiday.index'))
            ->assertOk()
            ->assertSee('picker-ad')
            ->assertDontSee('class="form-control picker-bs-input"', false)
            ->assertDontSee('picker-cal-btn');
    }

    public function test_attendance_flag_off_disables_attendance_but_keeps_school_features(): void
    {
        $teacher = $this->makeTeacherWithClass();

        config(['app.attendance' => false]);

        $this->actingAs($this->admin);
        $this->get(route('admin.student.attendance.index'))->assertNotFound();
        $this->get(route('admin.teacherattendance.index'))->assertNotFound();
        $this->get(route('admin.attendance-report.index'))->assertNotFound();
        $this->get(route('admin.holiday.index'))->assertNotFound();
        // Teacher management (school feature) still works
        $this->get(route('admin.teacher.index'))->assertOk();
        $this->get(route('admin.dashboard.index'))->assertOk()->assertDontSee('admin/student/attendance');

        $this->actingAs($teacher);
        $this->get(route('teacher.attendance.index'))->assertNotFound();
        $this->get(route('teacher.my-attendance.index'))->assertNotFound();
        $this->get(route('teacher.report.index'))->assertNotFound();
        // Landing page still reachable after login
        $this->get(route('teacher.dashboard'))->assertOk();
    }

    public function test_school_flag_off_disables_feature(): void
    {
        $teacher = $this->makeTeacherWithClass();

        config(['app.school' => false]);

        $this->actingAs($this->admin);
        $this->get(route('admin.holiday.index'))->assertNotFound();
        $this->get(route('admin.teacher.index'))->assertNotFound();
        $this->get(route('admin.attendance-report.index'))->assertNotFound();

        $this->actingAs($teacher);
        $this->get(route('teacher.attendance.index'))->assertNotFound();
        $this->get(route('teacher.report.index'))->assertNotFound();
    }
}
