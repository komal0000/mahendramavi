<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\House;
use App\Models\IdCardTemplate;
use App\Models\Level;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IdCardController extends Controller
{
    public function index()
    {
        if (IdCardTemplate::count() === 0) {
            IdCardTemplate::create([
                'name' => 'Classic Portrait ID Card',
                'orientation' => 'portrait',
                'width_mm' => 54,
                'height_mm' => 85.6,
                'background_color' => '#ffffff',
                'elements' => IdCardTemplate::defaultElements('portrait'),
                'is_default' => true,
            ]);
        }

        $templates = IdCardTemplate::orderByDesc('is_default')->orderBy('id')->get();
        $academicYears = AcademicYear::orderByDesc('id')->get();
        $levels = Level::orderBy('id')->get();
        $sections = Section::orderBy('id')->get();
        $houses = House::where('active', true)->orderBy('name')->get();
        $schoolName = config('app.name', 'School');
        $presets = [
            'portrait' => IdCardTemplate::defaultElements('portrait'),
            'landscape' => IdCardTemplate::defaultElements('landscape'),
        ];

        return view('admin.id-cards.index', compact(
            'templates',
            'academicYears',
            'levels',
            'sections',
            'houses',
            'schoolName',
            'presets'
        ));
    }

    public function saveTemplate(Request $request)
    {
        $data = $request->validate([
            'id' => 'nullable|integer|exists:id_card_templates,id',
            'name' => 'required|string|max:120',
            'orientation' => 'required|in:portrait,landscape',
            'background_color' => 'nullable|string|max:20',
            'elements' => 'required',
            'is_default' => 'nullable|boolean',
        ]);

        $elements = is_string($data['elements'])
            ? json_decode($data['elements'], true)
            : $data['elements'];

        if (!is_array($elements)) {
            return response()->json(['status' => false, 'message' => 'Invalid elements payload.'], 422);
        }

        $template = !empty($data['id'])
            ? IdCardTemplate::findOrFail($data['id'])
            : new IdCardTemplate();

        $template->name = $data['name'];
        $template->orientation = $data['orientation'];
        $template->width_mm = $data['orientation'] === 'landscape' ? 85.6 : 54.0;
        $template->height_mm = $data['orientation'] === 'landscape' ? 54.0 : 85.6;
        $template->background_color = $data['background_color'] ?: '#ffffff';
        $template->elements = $elements;

        if ($request->hasFile('background_image')) {
            $template->background_image = $request->file('background_image')->store('uploads/id-cards');
        } elseif ($request->boolean('clear_background_image')) {
            $template->background_image = null;
        }

        if ($request->boolean('is_default')) {
            IdCardTemplate::query()->update(['is_default' => false]);
            $template->is_default = true;
        }

        $template->save();

        return response()->json([
            'status' => true,
            'template' => $template,
            'background_image_url' => $template->background_image ? asset($template->background_image) : null,
        ]);
    }

    public function uploadAsset(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:4096',
        ]);

        $path = $request->file('file')->store('uploads/id-cards');

        return response()->json([
            'status' => true,
            'path' => $path,
            'url' => asset($path),
        ]);
    }

    public function deleteTemplate(IdCardTemplate $template)
    {
        $template->delete();

        return response()->json(['status' => true]);
    }

    public function students(Request $request)
    {
        $rows = $this->queryStudents($request->only([
            'academic_year_id',
            'level_id',
            'section_id',
            'house_id',
            'search',
            'student_ids',
        ]));

        return response()->json([
            'status' => true,
            'students' => $rows,
        ]);
    }

    public function printView(Request $request)
    {
        $template = $request->filled('template_id')
            ? IdCardTemplate::findOrFail($request->integer('template_id'))
            : IdCardTemplate::orderByDesc('is_default')->firstOrFail();

        $ids = array_filter(array_map('intval', explode(',', (string) $request->input('student_ids', ''))));
        $students = $this->queryStudents([
            'academic_year_id' => $request->input('academic_year_id'),
            'level_id' => $request->input('level_id'),
            'section_id' => $request->input('section_id'),
            'house_id' => $request->input('house_id'),
            'student_ids' => $ids,
        ]);

        $layout = $request->input('layout', 'grid'); // grid | single

        return view('admin.id-cards.print', compact('template', 'students', 'layout'));
    }

    public function queryStudents(array $filters): array
    {
        $schoolName = config('app.name', 'School');

        $query = DB::table('students as s')
            ->leftJoin('student_registrations as r', 'r.student_id', '=', 's.id')
            ->leftJoin('academic_years as ay', 'ay.id', '=', 'r.academic_year_id')
            ->leftJoin('levels as l', 'l.id', '=', 'r.level_id')
            ->leftJoin('sections as sec', 'sec.id', '=', 'r.section_id')
            ->leftJoin('houses as h', 'h.id', '=', 's.house_id')
            ->select([
                's.id',
                's.no',
                's.name',
                's.dob',
                's.phone',
                's.photo',
                's.father_name',
                's.mother_name',
                's.gaurdian_name',
                's.town',
                's.district',
                's.state',
                'r.id as reg_id',
                'r.rollno',
                'ay.title as academic_year',
                'l.title as level_title',
                'sec.title as section_title',
                'h.name as house_name',
                'h.color as house_color',
            ]);

        if (!empty($filters['academic_year_id'])) {
            $query->where('r.academic_year_id', $filters['academic_year_id']);
        }
        if (!empty($filters['level_id'])) {
            $query->where('r.level_id', $filters['level_id']);
        }
        if (!empty($filters['section_id'])) {
            $query->where('r.section_id', $filters['section_id']);
        }
        if (!empty($filters['house_id'])) {
            $query->where('s.house_id', $filters['house_id']);
        }
        if (!empty($filters['student_ids']) && is_array($filters['student_ids'])) {
            $query->whereIn('s.id', $filters['student_ids']);
        }
        if (!empty($filters['search'])) {
            $term = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($term) {
                $q->where('s.name', 'like', $term)
                    ->orWhere('s.no', 'like', $term)
                    ->orWhere('s.phone', 'like', $term);
            });
        }

        $rows = $query->orderBy('r.rollno')->orderBy('s.name')->limit(300)->get();

        $seen = [];
        $result = [];
        foreach ($rows as $row) {
            if (isset($seen[$row->id])) {
                continue;
            }
            $seen[$row->id] = true;
            $admNo = $row->no ?: ($row->reg_id ? ($row->reg_id . '.' . str_pad((string) $row->id, 8, '0', STR_PAD_LEFT)) : (string) $row->id);
            $classSection = trim(($row->level_title ?? '') . ($row->section_title ? ' - ' . $row->section_title : ''));
            $address = collect([$row->town, $row->district, $row->state])->filter()->implode(', ');

            $result[] = [
                'id' => $row->id,
                'student_name' => $row->name,
                'admission_no' => 'Adm: ' . $admNo,
                'admission_raw' => $admNo,
                'roll_no' => 'Roll: ' . ($row->rollno ?: '-'),
                'roll_raw' => $row->rollno ?: '-',
                'class_section' => $classSection ?: '-',
                'academic_year' => $row->academic_year ?: '-',
                'house_name' => $row->house_name ?: 'Unassigned',
                'house_color' => $row->house_color ?: '#64748b',
                'dob' => $row->dob ? 'DOB: ' . $row->dob : 'DOB: -',
                'phone' => $row->phone ? 'Ph: ' . $row->phone : 'Ph: -',
                'father_name' => $row->father_name ?: '-',
                'mother_name' => $row->mother_name ?: '-',
                'guardian_name' => $row->gaurdian_name ?: '-',
                'address' => $address ?: '-',
                'photo_url' => $row->photo ? asset($row->photo) : null,
                'school_name' => $schoolName,
            ];
        }

        return $result;
    }
}
