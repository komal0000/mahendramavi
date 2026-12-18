<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Level;
use App\Models\Section;
use App\Models\User;
use App\Services\AttendanceReportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Super-admin attendance reports (students + teachers). School feature. */
class AttendanceReportController extends Controller
{
    public function __construct(private AttendanceReportService $reports)
    {
        abort_unless(config('app.school') && config('app.attendance', true), 404);
    }

    public function index(Request $request)
    {
        $type = $request->input('type') === 'teacher' ? 'teacher' : 'student';
        $filters = $this->filters($request, $type);
        $report = $type === 'teacher'
            ? $this->reports->teacherReport($filters)
            : $this->reports->studentReport($filters);

        return view('admin.attendance-report.index', [
            'type' => $type,
            'filters' => $filters,
            'report' => $report,
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
            'levels' => Level::with('sections')->orderBy('title')->get(),
            'sections' => Section::orderBy('title')->get(),
            'teachers' => User::where('role', User::ROLE_TEACHER)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $type = $request->input('type') === 'teacher' ? 'teacher' : 'student';
        $filters = $this->filters($request, $type);
        $report = $type === 'teacher'
            ? $this->reports->teacherReport($filters)
            : $this->reports->studentReport($filters);
        $csv = $this->reports->toCsv($report, $type);
        $filename = "attendance-{$type}-report-{$filters['from']}-to-{$filters['to']}.csv";

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function filters(Request $request, string $type): array
    {
        $today = now()->format('Y-m-d');
        $data = $request->validate([
            'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d|after_or_equal:from',
            'academic_year_id' => 'nullable|integer|exists:academic_years,id',
            'level_id' => 'nullable|integer|exists:levels,id',
            'section_id' => 'nullable|integer|exists:sections,id',
            'student_id' => 'nullable|integer|exists:students,id',
            'teacher_id' => 'nullable|integer|exists:users,id',
        ]);

        $from = $data['from'] ?? now()->startOfMonth()->format('Y-m-d');
        $to = $data['to'] ?? $today;
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        return [
            'from' => $from,
            'to' => $to,
            'academic_year_id' => $data['academic_year_id'] ?? null,
            'level_id' => $data['level_id'] ?? null,
            'section_id' => $data['section_id'] ?? null,
            'student_id' => $data['student_id'] ?? null,
            'teacher_id' => $data['teacher_id'] ?? null,
            'type' => $type,
        ];
    }
}
