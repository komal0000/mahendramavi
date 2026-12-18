<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Attendance reporting for the school feature.
 *
 * Denominators: a student's "marked days" are the dates attendance was
 * recorded for them; "working days" are the distinct dates attendance was
 * taken for the whole cohort in range. Percentage = present / marked days.
 */
class AttendanceReportService
{
    /**
     * @param  array{from:string,to:string,academic_year_id:?int,level_id:?int,section_id:?int,student_id:?int,assignments:?array<int,array{level_id:int,section_id:?int}>}  $filters
     */
    public function studentReport(array $filters): array
    {
        $query = DB::table('student_registrations as sr')
            ->join('students as s', 's.id', '=', 'sr.student_id')
            ->join('levels as l', 'l.id', '=', 'sr.level_id')
            ->leftJoin('sections as sec', 'sec.id', '=', 'sr.section_id')
            ->select('s.id', 's.name', 'sr.rollno', 'l.title as level_title', 'sec.title as section_title');

        if (!empty($filters['academic_year_id'])) {
            $query->where('sr.academic_year_id', $filters['academic_year_id']);
        }
        if (!empty($filters['student_id'])) {
            $query->where('s.id', $filters['student_id']);
        }

        if (!empty($filters['assignments'])) {
            $query->where(function ($q) use ($filters) {
                foreach ($filters['assignments'] as $a) {
                    $q->orWhere(function ($qq) use ($a) {
                        $qq->where('sr.level_id', $a['level_id']);
                        if (!empty($a['section_id'])) {
                            $qq->where('sr.section_id', $a['section_id']);
                        }
                    });
                }
            });
        } else {
            if (!empty($filters['level_id'])) {
                $query->where('sr.level_id', $filters['level_id']);
            }
            if (!empty($filters['section_id'])) {
                $query->where('sr.section_id', $filters['section_id']);
            }
        }

        $students = $query->orderBy('l.title')->orderBy('sr.rollno')->orderBy('s.name')->get();
        $ids = $students->pluck('id')->all();

        $records = $ids ? DB::table('attendances')
            ->whereIn('student_id', $ids)
            ->whereBetween('date', [$filters['from'], $filters['to']])
            ->orderBy('date')
            ->get(['student_id', 'date', 'present']) : collect();

        $workingDays = $records->pluck('date')->unique()->count();
        $dates = $records->pluck('date')->unique()->values()->all();

        $byStudent = [];
        $matrix = [];
        foreach ($records as $r) {
            $byStudent[$r->student_id][] = $r;
            $matrix[$r->student_id][$r->date] = (int) $r->present;
        }

        $rows = $students->map(function ($s) use ($byStudent, $workingDays) {
            $recs = collect($byStudent[$s->id] ?? []);
            $present = (int) $recs->where('present', 1)->count();
            $marked = $recs->count();
            return [
                'id' => $s->id,
                'name' => $s->name,
                'rollno' => $s->rollno,
                'class' => trim($s->level_title . ($s->section_title ? ' — ' . $s->section_title : '')),
                'present' => $present,
                'absent' => $marked - $present,
                'marked_days' => $marked,
                'working_days' => $workingDays,
                'percentage' => $marked > 0 ? round($present / $marked * 100, 1) : 0.0,
            ];
        })->all();

        return [
            'rows' => $rows,
            'dates' => $dates,
            'matrix' => $matrix,
            'working_days' => $workingDays,
            'from' => $filters['from'],
            'to' => $filters['to'],
        ];
    }

    /**
     * @param  array{from:string,to:string,teacher_id:?int}  $filters
     */
    public function teacherReport(array $filters): array
    {
        $query = User::where('role', User::ROLE_TEACHER)->orderBy('name');
        if (!empty($filters['teacher_id'])) {
            $query->where('id', $filters['teacher_id']);
        }
        $teachers = $query->get(['id', 'name', 'email']);
        $ids = $teachers->pluck('id')->all();

        $records = $ids ? DB::table('teacher_attendances')
            ->whereIn('user_id', $ids)
            ->whereBetween('date', [$filters['from'], $filters['to']])
            ->orderBy('date')
            ->get(['user_id', 'date', 'present']) : collect();

        $workingDays = $records->pluck('date')->unique()->count();
        $dates = $records->pluck('date')->unique()->values()->all();

        $byTeacher = [];
        $matrix = [];
        foreach ($records as $r) {
            $byTeacher[$r->user_id][] = $r;
            $matrix[$r->user_id][$r->date] = (int) $r->present;
        }

        $rows = $teachers->map(function ($t) use ($byTeacher, $workingDays) {
            $recs = collect($byTeacher[$t->id] ?? []);
            $present = (int) $recs->where('present', 1)->count();
            $marked = $recs->count();
            return [
                'id' => $t->id,
                'name' => $t->name,
                'email' => $t->email,
                'class' => 'Teacher',
                'present' => $present,
                'absent' => $marked - $present,
                'marked_days' => $marked,
                'working_days' => $workingDays,
                'percentage' => $marked > 0 ? round($present / $marked * 100, 1) : 0.0,
            ];
        })->all();

        return [
            'rows' => $rows,
            'dates' => $dates,
            'matrix' => $matrix,
            'working_days' => $workingDays,
            'from' => $filters['from'],
            'to' => $filters['to'],
        ];
    }

    public function toCsv(array $report, string $type): string
    {
        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['Attendance Report', $type, $report['from'] . ' to ' . $report['to'], 'Working days: ' . $report['working_days']]);
        $header = ['ID', 'Name', $type === 'teacher' ? 'Email' : 'Roll No', 'Class', 'Present', 'Absent', 'Marked Days', 'Working Days', 'Present %'];
        fputcsv($out, $header);
        foreach ($report['rows'] as $row) {
            fputcsv($out, [
                $row['id'], $row['name'], $type === 'teacher' ? $row['email'] : $row['rollno'],
                $row['class'], $row['present'], $row['absent'], $row['marked_days'], $row['working_days'], $row['percentage'],
            ]);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);
        return $csv;
    }
}
