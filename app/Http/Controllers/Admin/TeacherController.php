<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\Section;
use App\Models\TeacherClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Super-admin (role=1) management of teacher accounts (role=3) and the
 * classes each teacher may take attendance for. School feature only.
 */
class TeacherController extends Controller
{
    public function __construct()
    {
        abort_unless(config('app.school'), 404);
    }

    public function index()
    {
        $teachers = User::where('role', User::ROLE_TEACHER)
            ->with(['teacherClasses.level', 'teacherClasses.section'])
            ->orderBy('name')
            ->get();

        return view('admin.teacher.index', compact('teachers'));
    }

    public function add(Request $request)
    {
        $levels = Level::with('sections')->orderBy('title')->get();

        if ($request->getMethod() === 'POST') {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => 'required|string|min:6',
                'classes' => 'nullable|array',
                'classes.*' => 'string',
            ]);

            $teacher = DB::transaction(function () use ($request, $data) {
                $teacher = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'role' => User::ROLE_TEACHER,
                ]);
                $this->syncClasses($teacher, $request->input('classes', []));
                return $teacher;
            });

            return redirect()->route('admin.teacher.index')->with('message', "Teacher {$teacher->name} added successfully.");
        }

        return view('admin.teacher.form', compact('levels'));
    }

    public function edit(Request $request, User $teacher)
    {
        abort_unless($teacher->isTeacher(), 404);
        $levels = Level::with('sections')->orderBy('title')->get();

        if ($request->getMethod() === 'POST') {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($teacher->id)],
                'password' => 'nullable|string|min:6',
                'classes' => 'nullable|array',
                'classes.*' => 'string',
            ]);

            DB::transaction(function () use ($request, $data, $teacher) {
                $teacher->name = $data['name'];
                $teacher->email = $data['email'];
                if (!empty($data['password'])) {
                    $teacher->password = Hash::make($data['password']);
                }
                $teacher->save();
                $this->syncClasses($teacher, $request->input('classes', []));
            });

            return redirect()->route('admin.teacher.index')->with('message', "Teacher {$teacher->name} updated successfully.");
        }

        $teacher->load('teacherClasses');
        return view('admin.teacher.form', compact('levels', 'teacher'));
    }

    public function delete(User $teacher)
    {
        abort_unless($teacher->isTeacher(), 404);
        $name = $teacher->name;
        // teacher_classes cascade; teacher_attendances rows are removed by
        // the FK-less history policy of that table — delete them explicitly.
        DB::transaction(function () use ($teacher) {
            DB::table('teacher_attendances')->where('user_id', $teacher->id)->delete();
            $teacher->delete();
        });

        return redirect()->route('admin.teacher.index')->with('message', "Teacher {$name} deleted successfully.");
    }

    /**
     * @param  array<int,string>  $classes  Values "level_id" (whole level)
     *                                      or "level_id:section_id".
     */
    private function syncClasses(User $teacher, array $classes): void
    {
        $teacher->teacherClasses()->delete();

        $seen = [];
        foreach ($classes as $value) {
            [$levelId, $sectionId] = array_pad(explode(':', (string) $value, 2), 2, null);
            $levelId = (int) $levelId;
            $sectionId = ($sectionId === null || $sectionId === '') ? null : (int) $sectionId;
            $key = $levelId . ':' . ($sectionId ?? 0);
            if (isset($seen[$key]) || !Level::whereKey($levelId)->exists()) {
                continue;
            }
            if ($sectionId !== null && !Section::whereKey($sectionId)->where('level_id', $levelId)->exists()) {
                continue;
            }
            $seen[$key] = true;
            TeacherClass::create([
                'teacher_id' => $teacher->id,
                'level_id' => $levelId,
                'section_id' => $sectionId,
            ]);
        }
    }
}
