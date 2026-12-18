<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Super-admin teacher attendance — separate page from student attendance.
 * School feature only. Mirrors the student attendance AJAX flow.
 */
class TeacherAttendanceController extends Controller
{
    public function __construct()
    {
        abort_unless(config('app.school') && config('app.attendance', true), 404);
    }

    public function index(Request $request)
    {
        if ($request->getMethod() === 'POST') {
            $request->validate(['date' => 'required|date_format:Y-m-d']);

            $teachers = User::where('role', User::ROLE_TEACHER)
                ->orderBy('name')
                ->get(['id', 'name', 'email']);

            $attendances = DB::table('teacher_attendances')
                ->where('date', $request->date)
                ->whereIn('user_id', $teachers->pluck('id'))
                ->select(DB::raw("concat('std_',user_id) as id"), 'present')
                ->get();

            return response()->json([
                'teachers' => $teachers,
                'attendances' => $attendances,
                'holiday' => Holiday::onDate($request->date)?->name,
            ]);
        }

        return view('admin.teacher-attendance.index');
    }

    public function add(Request $request)
    {
        $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'std' => 'nullable|array',
            'std.*' => 'integer',
        ]);

        $ay = DB::table('academic_years')
            ->where('status', 1)
            ->where('start_date', '<=', $request->date)
            ->where('end_date', '>=', $request->date)
            ->orderByDesc('end_date')
            ->first();

        if (!$ay) {
            throw new \Exception('Cannot Determine Academic Year For Date');
        }

        $teacherIds = User::where('role', User::ROLE_TEACHER)->pluck('id')->all();
        $submitted = array_map('intval', $request->input('std') ?? []);
        if (array_diff($submitted, $teacherIds)) {
            abort(403, 'Attendance contains users who are not teachers.');
        }

        DB::transaction(function () use ($request, $ay, $teacherIds) {
            foreach ($teacherIds as $uid) {
                DB::table('teacher_attendances')->updateOrInsert(
                    ['user_id' => $uid, 'date' => $request->date],
                    [
                        'academic_year_id' => $ay->id,
                        'present' => $request->input('std_' . $uid) ? 1 : 0,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });

        return response()->json([
            'status' => true,
            'holiday' => Holiday::onDate($request->date)?->name,
        ]);
    }
}
