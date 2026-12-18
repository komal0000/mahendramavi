<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherClass;
use App\Services\AttendanceReportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Teacher attendance report — restricted to the teacher's assigned
 * classes (server-enforced, regardless of submitted filters).
 */
class ReportController extends Controller
{
    public function __construct(private AttendanceReportService $reports)
    {
        abort_unless(config('app.school') && config('app.attendance', true), 404);
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $report = $this->reports->studentReport($filters);

        $levels = TeacherClass::where('teacher_id', $request->user()->id)
            ->with(['level', 'section'])
            ->get();

        return view('teacher.report', [
            'filters' => $filters,
            'report' => $report,
            'assignedClasses' => $levels,
            'myTeacherReport' => $this->reports->teacherReport([
                'from' => $filters['from'],
                'to' => $filters['to'],
                'teacher_id' => $request->user()->id,
            ]),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $report = $this->reports->studentReport($filters);
        $csv = $this->reports->toCsv($report, 'student');
        $filename = "attendance-student-report-{$filters['from']}-to-{$filters['to']}.csv";

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function filters(Request $request): array
    {
        $data = $request->validate([
            'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d|after_or_equal:from',
            'academic_year_id' => 'nullable|integer|exists:academic_years,id',
            'level_id' => 'nullable|integer|exists:levels,id',
            'section_id' => 'nullable|integer|exists:sections,id',
        ]);

        $from = $data['from'] ?? now()->startOfMonth()->format('Y-m-d');
        $to = $data['to'] ?? now()->format('Y-m-d');
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $assignments = TeacherClass::where('teacher_id', $request->user()->id)
            ->get(['level_id', 'section_id'])
            ->map(fn ($c) => ['level_id' => $c->level_id, 'section_id' => $c->section_id])
            ->all();

        // Honour a level/section filter only when it is inside the
        // teacher's assignments; otherwise fall back to all assigned.
        $levelId = $data['level_id'] ?? null;
        $sectionId = $data['section_id'] ?? null;
        if ($levelId) {
            $allowed = collect($assignments)->contains(fn ($a) => (int) $a['level_id'] === (int) $levelId
                && (empty($sectionId) || empty($a['section_id']) || (int) $a['section_id'] === (int) $sectionId));
            if (!$allowed) {
                $levelId = null;
                $sectionId = null;
            }
        }

        return [
            'from' => $from,
            'to' => $to,
            'academic_year_id' => $data['academic_year_id'] ?? null,
            'level_id' => $levelId,
            'section_id' => $sectionId,
            'student_id' => null,
            'assignments' => $assignments,
        ];
    }
}
