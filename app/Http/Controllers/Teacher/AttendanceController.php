<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\TeacherClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Teacher (role=3) attendance page — school feature only.
 *
 * A teacher can (a) mark their OWN attendance and (b) mark students ONLY
 * in the classes assigned by the super admin (teacher_classes). The class
 * key submitted by the browser is re-checked server-side on every save;
 * all student writes run in one transaction.
 */
class AttendanceController extends Controller
{
    public function __construct()
    {
        abort_unless(config('app.school'), 404);
    }

    private function requireAttendanceEnabled(): void
    {
        abort_unless(config('app.attendance', true), 404);
    }

    /** Landing page with the two attendance shortcuts as icon cards. */
    public function dashboard(Request $request)
    {
        $today = now()->format('Y-m-d');

        return view('teacher.dashboard', [
            'today' => $today,
            'classes' => $this->assignedClasses($request->user()),
            'myPresentToday' => $this->myPresent($request->user()->id, $today),
            'holiday' => Holiday::onDate($today),
        ]);
    }

    /** Own-attendance page (separate from student attendance). */
    public function myAttendance(Request $request)
    {
        $this->requireAttendanceEnabled();
        $date = $request->input('date') ?: now()->format('Y-m-d');

        return view('teacher.my-attendance', [
            'date' => $date,
            'myPresent' => $this->myPresent($request->user()->id, $date),
            'holiday' => Holiday::onDate($date),
        ]);
    }

    /** Student-attendance page for assigned classes only. */
    public function index(Request $request)
    {
        $this->requireAttendanceEnabled();
        $date = $request->input('date') ?: now()->format('Y-m-d');
        $classes = $this->assignedClasses($request->user());
        $selectedClass = $request->input('class');

        $students = null;
        $attendances = [];
        if ($selectedClass && ($request->getMethod() === 'POST' || $request->filled('date'))) {
            [$students, $attendances] = $this->loadClassStudents($request, $date, $selectedClass);
        }

        return view('teacher.attendance', [
            'date' => $date,
            'classes' => $classes,
            'selectedClass' => $selectedClass,
            'students' => $students,
            'attendances' => $attendances,
            'myPresent' => $this->myPresent($request->user()->id, $date),
            'holiday' => Holiday::onDate($date),
        ]);
    }

    public function saveMine(Request $request)
    {
        $this->requireAttendanceEnabled();
        $data = $request->validate([
            'date' => 'required|date_format:Y-m-d',
        ]);

        $ay = $this->academicYearFor($data['date']);
        if (!$ay) {
            return back()->with('error', 'Cannot determine academic year for this date.')->withInput();
        }

        $present = $request->filled('my_present') ? 1 : 0;
        DB::table('teacher_attendances')->updateOrInsert(
            ['user_id' => $request->user()->id, 'date' => $data['date']],
            ['academic_year_id' => $ay->id, 'present' => $present, 'updated_at' => now(), 'created_at' => now()]
        );

        return redirect()->route('teacher.my-attendance.index', ['date' => $data['date']])
            ->with('message', 'Your attendance saved for ' . $data['date'] . '.');
    }

    public function saveStudents(Request $request)
    {
        $this->requireAttendanceEnabled();
        $data = $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'class' => 'required|string',
            'std' => 'nullable|array',
            'std.*' => 'integer',
        ]);

        $assignment = $this->findAssignment($request->user(), $data['class']);
        abort_unless($assignment, 403, 'This class is not assigned to you.');

        $ay = $this->academicYearFor($data['date']);
        if (!$ay) {
            return back()->with('error', 'Cannot determine academic year for this date.');
        }

        $allowedIds = $this->studentsFor($ay->id, $assignment)->pluck('id')->all();
        $submitted = array_map('intval', $data['std'] ?? []);
        if (array_diff($submitted, $allowedIds)) {
            abort(403, 'Attendance contains students outside your assigned class.');
        }

        DB::transaction(function () use ($data, $ay, $allowedIds, $request) {
            $existing = Attendance::whereIn('student_id', $allowedIds)->where('date', $data['date'])->get()->keyBy('student_id');
            foreach ($allowedIds as $sid) {
                $row = $existing->get($sid) ?? new Attendance();
                if (!$row->exists) {
                    $row->student_id = $sid;
                    $row->academic_year_id = $ay->id;
                    $row->date = $data['date'];
                }
                $row->present = $request->input('std_' . $sid) ? 1 : 0;
                $row->save();
            }
        });

        return redirect()->route('teacher.attendance.index', ['date' => $data['date'], 'class' => $data['class']])
            ->with('message', 'Student attendance saved for ' . $data['date'] . '.');
    }

    private function assignedClasses($user)
    {
        return TeacherClass::where('teacher_id', $user->id)
            ->with(['level', 'section'])
            ->get()
            ->map(fn ($c) => [
                'key' => $c->level_id . ':' . ($c->section_id ?? ''),
                'label' => $c->label(),
                'assignment' => $c,
            ]);
    }

    private function findAssignment($user, string $key): ?TeacherClass
    {
        [$levelId, $sectionId] = array_pad(explode(':', $key, 2), 2, null);

        return TeacherClass::where('teacher_id', $user->id)
            ->where('level_id', (int) $levelId)
            ->where('section_id', $sectionId === '' ? null : (int) $sectionId)
            ->first();
    }

    private function studentsFor(int $academicYearId, TeacherClass $assignment)
    {
        return DB::table('student_registrations as sr')
            ->join('students as s', 's.id', '=', 'sr.student_id')
            ->where('sr.academic_year_id', $academicYearId)
            ->where('sr.level_id', $assignment->level_id)
            ->when($assignment->section_id, fn ($q) => $q->where('sr.section_id', $assignment->section_id))
            ->orderBy('sr.rollno')
            ->select('s.id', 's.name', 'sr.rollno')
            ->get();
    }

    private function loadClassStudents(Request $request, string $date, string $selectedClass): array
    {
        $assignment = $this->findAssignment($request->user(), $selectedClass);
        abort_unless($assignment, 403, 'This class is not assigned to you.');

        $ay = $this->academicYearFor($date);
        if (!$ay) {
            return [[], []];
        }

        $students = $this->studentsFor($ay->id, $assignment);
        $attendances = Attendance::whereIn('student_id', $students->pluck('id'))
            ->where('date', $date)
            ->pluck('present', 'student_id')
            ->all();

        return [$students, $attendances];
    }

    private function myPresent(int $userId, string $date): ?bool
    {
        $row = DB::table('teacher_attendances')->where('user_id', $userId)->where('date', $date)->first();
        return $row ? (bool) $row->present : null;
    }

    private function academicYearFor(string $date)
    {
        return DB::table('academic_years')
            ->where('status', 1)
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->orderByDesc('end_date')
            ->first();
    }
}
