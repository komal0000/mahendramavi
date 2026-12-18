<?php

namespace App\Http\Controllers\Admin;

use App\Data;
use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentPart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'name' => 'required',
        ]);
        return response()->json(Assessment::create($request->except('_token')));
    }

    public function del(Request $request)
    {
        $assessment = Assessment::where('id', $request->id)->first();
        if (!$assessment) {
            return response()->json(['status' => false, 'message' => 'Assessment not found'], 404);
        }
        DB::transaction(function () use ($assessment) {
            AssessmentPart::where('assessment_id', $assessment->id)->delete();
            $assessment->delete();
        });
        return response()->json(['status' => true]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'academic_year_id' => 'required|exists:academic_years,id',
            'name' => 'required',
        ]);
        $assessment = Assessment::where('id', $request->id)->first();
        if (!$assessment) {
            abort(404);
        }
        $assessment->academic_year_id = $request->academic_year_id;
        $assessment->name = $request->name;
        $assessment->save();
        return response()->json($assessment);
    }

    public function index()
    {
        $data = DB::selectOne('select
        (select GROUP_CONCAT(id,concat(":",title)) from levels) as levels,
        (select GROUP_CONCAT(id,concat(":",title)) from academic_years) as academic_years,
        (select GROUP_CONCAT(id,concat(":",level_id),concat(":",title)) from sections) as sections
        ');
        $assessments = Assessment::join('academic_years', 'academic_years.id', '=', 'assessments.academic_year_id')
            ->select('academic_years.title', 'name', 'assessments.id', 'assessments.academic_year_id')->get();
        return view('admin.student.assessment.index', compact('data', 'assessments'));
    }

    public function addPoint(Request $request)
    {
        $assessment = Assessment::where('id', $request->id)->first();
        if (!$assessment) {
            abort(404);
        }
        if ($request->filled('std') && $request->filled('options')) {
            foreach ($request->std as $sid) {
                foreach ($request->options as $option) {
                    $point = AssessmentPart::where('student_id', $sid)
                        ->where('assessment_id', $request->id)
                        ->where('code', $option)
                        ->first();
                    if ($point == null) {
                        $point = new AssessmentPart();
                        $point->student_id = $sid;
                        $point->assessment_id = $request->id;
                        $point->academic_year_id = $assessment->academic_year_id;
                        $point->code = $option;
                    }
                    $point->point = $request->input("std_" . $sid . "_" . $option) ?? 0;
                    $point->save();
                }
            }
        }
        return response()->json(['status' => true]);
    }

    public function manage(Request $request)
    {
        $assessment = Assessment::where('id', $request->id)->first();
        if (!$assessment) {
            abort(404);
        }
        if ($request->method() == "POST") {
            $bindings = [$assessment->academic_year_id, $request->level_id];
            $sectionClause = '';
            if ($request->filled('section_id')) {
                $sectionClause = ' and sr.section_id = ?';
                $bindings[] = $request->section_id;
            }
            $students = DB::select(
                'select s.name,s.id,sr.rollno from student_registrations sr join students s on sr.student_id=s.id where sr.academic_year_id=? and sr.level_id=?' . $sectionClause,
                $bindings
            );
            $adata = Data::assesments;
            $points = DB::select(
                "select concat('std_',s.id,'_',a.code) as id,point from students s join assessment_parts a on s.id=a.student_id where a.assessment_id=?",
                [$request->id]
            );
            return response()->json(compact('students', 'adata', 'points'));
        } else {
            $data = DB::selectOne('select
            (select GROUP_CONCAT(id,concat(":",title)) from levels) as levels,
            (select GROUP_CONCAT(id,concat(":",title)) from academic_years) as academic_years,
            (select GROUP_CONCAT(id,concat(":",level_id),concat(":",title)) from sections) as sections
            ');
            return view('admin.student.assessment.manage.index', compact('data', 'assessment'));
        }
    }
}
