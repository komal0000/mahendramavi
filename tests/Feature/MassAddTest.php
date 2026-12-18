<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Level;
use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MassAddTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;
    private AcademicYear $ay;
    private Level $level;
    private Section $section;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::firstOrCreate(
            ['email' => 'mass-admin@admin.com'],
            ['name' => 'Mass Admin', 'password' => Hash::make('admin'), 'role' => 1]
        );

        AcademicYear::query()->update(['status' => 0]);
        $this->ay = new AcademicYear();
        $this->ay->title = 'Mass AY';
        $this->ay->start_date = '2026-01-01';
        $this->ay->end_date = '2026-12-31';
        $this->ay->status = 1;
        $this->ay->is_open_for_admission = 1;
        $this->ay->save();

        $this->level = new Level();
        $this->level->title = 'Mass Grade';
        $this->level->save();

        $this->section = new Section();
        $this->section->title = 'A';
        $this->section->level_id = $this->level->id;
        $this->section->save();
    }

    public function test_mass_add_creates_students_with_partial_success_and_auto_roll(): void
    {
        User::firstOrCreate(
            ['email' => 'taken@example.com'],
            ['name' => 'Taken', 'password' => Hash::make('x'), 'role' => 2]
        );

        $this->actingAs($this->admin);

        $this->get(route('admin.student.mass-add'))->assertOk()->assertSee('Mass Add');

        $res = $this->postJson(route('admin.student.mass-add'), [
            'academic_year_id' => $this->ay->id,
            'level_id' => $this->level->id,
            'section_id' => $this->section->id,
            'students' => [
                [
                    'name' => 'Mass One',
                    'rollno' => '10',
                    'gender' => 0,
                    'phone' => '9841000001',
                    'email' => 'one@example.com',
                    'father_name' => 'Father One',
                    'mother_name' => 'Mother One',
                    'dob' => '2018-05-01',
                ],
                [
                    'name' => 'Mass Dup Email',
                    'rollno' => '11',
                    'email' => 'taken@example.com',
                ],
                [
                    'name' => 'Mass Auto Roll',
                    'father_name' => 'Father Three',
                ],
            ],
        ])->assertOk()->assertJson(['created' => 2, 'failed' => 1]);

        $this->assertDatabaseHas('students', ['name' => 'Mass One', 'gaurdian_name' => 'Father One', 'dob' => '2018-05-01']);
        $this->assertDatabaseHas('student_registrations', ['rollno' => '10', 'level_id' => $this->level->id]);
        // Auto-assigned roll continues after the explicit 10
        $auto = Student::where('name', 'Mass Auto Roll')->firstOrFail();
        $this->assertDatabaseHas('student_registrations', ['student_id' => $auto->id, 'rollno' => '11']);
        $this->assertDatabaseMissing('students', ['name' => 'Mass Dup Email']);
    }

    public function test_dob_is_saved_on_add_and_update(): void
    {
        $this->actingAs($this->admin);

        $add = $this->postJson(route('admin.student.add'), [
            'name' => 'Dob Kid',
            'phone' => '9841000002',
            'email' => 'dobkid@example.com',
            'gender' => 1,
            'dob' => '2019-06-15',
            'rollno' => '21',
            'academic_year_id' => $this->ay->id,
            'level_id' => $this->level->id,
            'section_id' => $this->section->id,
            'father_name' => 'Dob Father',
            'mother_name' => 'Dob Mother',
            'gaurdian_name' => 'Dob Father',
        ])->assertOk()->assertJson(['status' => true]);

        $studentId = $add->json('id');
        $this->assertDatabaseHas('students', ['id' => $studentId, 'dob' => '2019-06-15']);

        $this->postJson(route('admin.student.update', ['id' => $studentId]), [
            'name' => 'Dob Kid',
            'dob' => '2019-06-20',
            'gaurdian_name' => 'Dob Father',
        ])->assertOk()->assertJson(['status' => true]);

        $this->assertDatabaseHas('students', ['id' => $studentId, 'dob' => '2019-06-20']);
    }
}
