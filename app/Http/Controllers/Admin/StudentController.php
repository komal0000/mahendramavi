<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\House;
use App\Models\OfficeMail;
use App\Models\Student;
use App\Models\StudentDoc;
use App\Models\StudentRegistration;
use App\Models\User;
use App\Providers\OfficeEmailProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function detail(Request $r)
    {
        $student = Student::with('house')->find($r->id);
        if ($student == null) {
            abort(404);
        }
        $registrations = DB::table('student_registrations')
            ->leftJoin('academic_years', 'academic_years.id', '=', 'student_registrations.academic_year_id')
            ->leftJoin('levels', 'levels.id', '=', 'student_registrations.level_id')
            ->leftJoin('sections', 'sections.id', '=', 'student_registrations.section_id')
            ->where('student_registrations.student_id', $student->id)
            ->select(
                'student_registrations.rollno',
                'academic_years.title as academic_year',
                'levels.title as level',
                'sections.title as section'
            )
            ->get();
        $docs = StudentDoc::where('student_id', $student->id)->get();
        return view('admin.student.detail', compact('student', 'registrations', 'docs'));
    }

    public function update(Request $r)
    {
        $s = Student::find($r->id);
        if ($s == null) {
            abort(404);
        }
        if ($r->getMethod() == "POST") {
            if ($r->filled('no')) {
                if (Student::where('no', $r->no)->where('id', '!=', $s->id)->count() > 0) {
                    throw new \Exception("Student With Registration No - {$r->no} already Exists.");
                }
            }
            if ($r->filled('email')) {
                $emailExists = User::where('email', $r->email)
                    ->when($s->user_id, fn ($q) => $q->where('id', '!=', $s->user_id))
                    ->count() > 0;
                if ($emailExists) {
                    throw new \Exception("Email Already Used in account", 1);
                }
            }

            try {
                DB::transaction(function () use ($r, $s) {
                    if ($r->filled('no')) {
                        $s->no = $r->no;
                    }
                    $s->name = $r->name;
                    if ($r->has('email')) {
                        $s->email = $r->email;
                    }
                    $s->gender = $r->gender ?? $s->gender;
                    if ($r->has('dob')) {
                        $s->dob = $r->filled('dob') ? $r->dob : null;
                    }
                    $s->height = $r->height;
                    $s->weight = $r->weight;
                    $s->phone = $r->phone;
                    $s->iq = $r->iq;
                    $s->aadhar_no = $r->aadhar_no;
                    $s->religion_id = $r->religion_id;
                    $s->category_id = $r->category_id;
                    $s->caste_id = $r->caste_id;
                    if ($r->has('house_id')) {
                        $s->house_id = $r->filled('house_id') ? $r->house_id : null;
                    }
                    if ($r->boolean('remove_photo')) {
                        $s->photo = null;
                    }
                    $photoFile = $r->file('photo') ?? $r->file('image');
                    if ($photoFile) {
                        $s->photo = $photoFile->store('uploads/student/' . getIDPath($s->id));
                    }

                    //Address
                    $s->country = $r->country;
                    $s->state = $r->state;
                    $s->district = $r->district;
                    $s->tehsil = $r->tehsil;
                    $s->town = $r->town;
                    $s->block = $r->block;
                    $s->pin = $r->pin;

                    //Parent Detail
                    $s->father_name = $r->father_name;
                    $s->father_aadhar_no = $r->father_aadhar_no;
                    $s->father_occupation = $r->father_occupation;
                    $s->father_education = $r->father_education;
                    $s->father_phone = $r->father_phone;
                    $s->father_email = $r->father_email;
                    $s->father_pan = $r->father_pan;

                    $s->mother_name = $r->mother_name;
                    $s->mother_aadhar_no = $r->mother_aadhar_no;
                    $s->mother_occupation = $r->mother_occupation;
                    $s->mother_education = $r->mother_education;
                    $s->mother_phone = $r->mother_phone;
                    $s->mother_email = $r->mother_email;
                    $s->mother_pan = $r->mother_pan;

                    $s->parent_income = $r->parent_income;

                    //Gaurdian Detail
                    $s->gaurdian_name = $r->gaurdian_name ?? $s->gaurdian_name ?? '';
                    $s->gaurdian_aadhar_no = $r->gaurdian_aadhar_no;
                    $s->gaurdian_occupation = $r->gaurdian_occupation;
                    $s->gaurdian_phone = $r->gaurdian_phone;
                    $s->gaurdian_email = $r->gaurdian_email;
                    $s->gaurdian_relation = $r->gaurdian_relation;

                    //BPL INFO
                    $s->bpl = $r->bpl ?? 0;
                    $s->bpl_certificate_no = $r->bpl_certificate_no;
                    $s->bpl_issue_date = $r->bpl_issue_date;
                    $s->bpl_authority = $r->bpl_authority;

                    //Health and medical condition
                    $s->is_handicap = $r->is_handicap ?? 0;
                    $s->handicap = $r->handicap;
                    $s->handicap_per = $r->handicap_per ?? 0;

                    $s->is_mentally_chalanged = $r->is_mentally_chalanged ?? 0;
                    $s->mentally_chalanged = $r->mentally_chalanged;
                    $s->mentally_chalanged_per = $r->mentally_chalanged_per ?? 0;

                    $s->has_genetic_disorder = $r->has_genetic_disorder ?? 0;
                    $s->genetic_disorder = $r->genetic_disorder;

                    //previous School Info
                    $s->prev_school = $r->prev_school;
                    $s->prev_school_srn = $r->prev_school_srn;
                    $s->prev_school_code = $r->prev_school_code;
                    $s->prev_school_leave = $r->prev_school_leave;
                    $s->prev_school_reason = $r->prev_school_reason;
                    $s->prev_achivements = $r->prev_achivements;
                    $s->hobbies = $r->hobbies;
                    $s->save();

                $photoFile = $r->file('photo') ?? $r->file('image');
                if ($photoFile) {
                    $s->photo = $photoFile->store('uploads/student/' . getIDPath($s->id));
                    $s->save();
                }

                    if ($s->user_id && $r->filled('email')) {
                        $u = User::find($s->user_id);
                        if ($u) {
                            $u->email = $r->email;
                            $u->name = $r->name;
                            $u->save();
                        }
                    }

                    if ($r->filled('docs')) {
                        foreach ($r->docs as $doc) {
                            if ($r->hasFile('doc_image_' . $doc)) {
                                $d = new StudentDoc();
                                $d->name = $r->input('doc_name_' . $doc) ?? '';
                                $d->file = $r->file('doc_image_' . $doc)->store('uploads/student/' . getIDPath($s->id));
                                $d->student_id = $s->id;
                                $d->save();
                            }
                        }
                    }
                });
                return response()->json(['status' => true, 'memory' => memory_get_peak_usage()]);
            } catch (\Throwable $th) {
                throw new \Exception('Memory:-' . memory_get_peak_usage() . ' ->' . $th->getMessage(), 1);
            }
        } else {
            $data = DB::selectOne('select
             (select GROUP_CONCAT(id,concat(":",name)) from religions) as religions,
             (select GROUP_CONCAT(id,concat(":",name)) from schemes) as schemes,
             (select GROUP_CONCAT(id,concat(":",name)) from categories) as categories,
             (select GROUP_CONCAT(id,concat(":",name)) from castes) as castes,
             (select GROUP_CONCAT(id,concat(":",name)) from houses where active=1) as houses,
             (select GROUP_CONCAT(c.data) from (select distinct(country) as data from students where country is not null )as c) as countries,
             (select GROUP_CONCAT(s.data) from (select distinct(state) as data from students where state is not null )as s) as states,
             (select GROUP_CONCAT(d.data) from (select distinct(district) as data from students where district is not null )as d) as districts,
             (select GROUP_CONCAT(t.data) from (select distinct(tehsil) as data from students where tehsil is not null )as t) as tehsils,
             (select GROUP_CONCAT(town.data) from (select distinct(town) as data from students where town is not null )as town) as towns,
             (select GROUP_CONCAT(p.data) from (select distinct(pin) as data from students where pin is not null )as p) as pins
            ');
            $houses = House::where('active', true)->orderBy('name')->get();
            return view('admin.student.update', ['data' => $data, 'student' => $s, 'houses' => $houses]);
        }
    }

    public function add(Request $r)
    {
        if ($r->getMethod() == "POST") {
            if ($r->filled('email')) {
                if (User::where('email', $r->email)->count() > 0) {
                    throw new \Exception("Email Already Used in account", 1);
                }
            }
            if ($r->filled('no')) {
                if (Student::where('no', $r->no)->count() > 0) {
                    throw new \Exception("Student With Registration No - {$r->no} already Exists.");
                }
            }
            $s = new Student();
            $u = new User();
            $reg = new StudentRegistration();

            try {
                if ($r->filled('no')) {
                    $s->no = $r->no;
                }
                $s->name = $r->name;
                $s->email = $r->email;
                $s->height = $r->height;
                $s->weight = $r->weight;
                $s->gender = $r->gender ?? 1;
                $s->dob = $r->filled('dob') ? $r->dob : null;
                $s->phone = $r->phone;
                $s->iq = $r->iq;
                $s->aadhar_no = $r->aadhar_no;
                $s->religion_id = $r->religion_id;
                $s->category_id = $r->category_id;
                $s->caste_id = $r->caste_id;
                $s->house_id = $r->filled('house_id') ? $r->house_id : null;

                //Address
                $s->country = $r->country;
                $s->state = $r->state;
                $s->district = $r->district;
                $s->tehsil = $r->tehsil;
                $s->town = $r->town;
                $s->block = $r->block;
                $s->pin = $r->pin;

                //Parent Detail
                $s->father_name = $r->father_name;
                $s->father_aadhar_no = $r->father_aadhar_no;
                $s->father_occupation = $r->father_occupation;
                $s->father_education = $r->father_education;
                $s->father_phone = $r->father_phone;
                $s->father_email = $r->father_email;
                $s->father_pan = $r->father_pan;

                $s->mother_name = $r->mother_name;
                $s->mother_aadhar_no = $r->mother_aadhar_no;
                $s->mother_occupation = $r->mother_occupation;
                $s->mother_education = $r->mother_education;
                $s->mother_phone = $r->mother_phone;
                $s->mother_email = $r->mother_email;
                $s->mother_pan = $r->mother_pan;

                $s->parent_income = $r->parent_income;

                //Gaurdian Detail
                $s->gaurdian_name = $r->gaurdian_name ?? '';
                $s->gaurdian_aadhar_no = $r->gaurdian_aadhar_no;
                $s->gaurdian_occupation = $r->gaurdian_occupation;
                $s->gaurdian_phone = $r->gaurdian_phone;
                $s->gaurdian_email = $r->gaurdian_email;
                $s->gaurdian_relation = $r->gaurdian_relation;

                //BPL INFO
                $s->bpl = $r->bpl ?? 0;
                $s->bpl_certificate_no = $r->bpl_certificate_no;
                $s->bpl_issue_date = $r->bpl_issue_date;
                $s->bpl_authority = $r->bpl_authority;

                //Health and medical condition
                $s->is_handicap = $r->is_handicap ?? 0;
                $s->handicap = $r->handicap;
                $s->handicap_per = $r->handicap_per ?? 0;

                $s->is_mentally_chalanged = $r->is_mentally_chalanged ?? 0;
                $s->mentally_chalanged = $r->mentally_chalanged;
                $s->mentally_chalanged_per = $r->mentally_chalanged_per ?? 0;

                $s->has_genetic_disorder = $r->has_genetic_disorder ?? 0;
                $s->genetic_disorder = $r->genetic_disorder;

                //previous School Info
                $s->prev_school = $r->prev_school;
                $s->prev_school_srn = $r->prev_school_srn;
                $s->prev_school_code = $r->prev_school_code;
                $s->prev_school_leave = $r->prev_school_leave;
                $s->prev_school_reason = $r->prev_school_reason;
                $s->prev_achivements = $r->prev_achivements;
                $s->hobbies = $r->hobbies;

                if ($r->filled('email')) {
                    $u->email = $r->email;
                    $u->password = bcrypt((string) ($r->phone ?? ''));
                    $u->name = $r->name;
                    $u->role = 2;
                    $u->save();
                    $s->user_id = $u->id;
                }
                $s->save();

                $photoFile = $r->file('photo') ?? $r->file('image');
                if ($photoFile) {
                    $s->photo = $photoFile->store('uploads/student/' . getIDPath($s->id));
                    $s->save();
                }

                $reg->student_id = $s->id;
                $reg->rollno = $r->rollno;
                $reg->academic_year_id = $r->academic_year_id;
                $reg->level_id = $r->level_id;
                $reg->section_id = $r->section_id;
                $reg->save();

                if ($r->filled('docs')) {
                    foreach ($r->docs as $doc) {
                        if ($r->hasFile('doc_image_' . $doc)) {
                            $d = new StudentDoc();
                            $d->name = $r->input('doc_name_' . $doc) ?? '';
                            $d->file = $r->file('doc_image_' . $doc)->store('uploads/student/' . getIDPath($s->id));
                            $d->student_id = $s->id;
                            $d->save();
                        }
                    }
                }
                return response()->json(['status' => true, 'id' => $s->id, 'memory' => memory_get_peak_usage()]);
            } catch (\Throwable $th) {
                if ($s->id != 0 && $s->id != null) {
                    StudentDoc::where('student_id', $s->id)->delete();
                    StudentRegistration::where('student_id', $s->id)->delete();
                    $s->delete();
                }
                if ($u->id != 0 && $u->id != null) {
                    $u->delete();
                }
                throw new \Exception('Memory:-' . memory_get_peak_usage() . ' ->' . $th->getMessage(), 1);
            }
        } else {
            $data = DB::selectOne('select
             (select GROUP_CONCAT(id,concat(":",name)) from religions) as religions,
             (select GROUP_CONCAT(id,concat(":",name)) from schemes) as schemes,
             (select GROUP_CONCAT(id,concat(":",name)) from categories) as categories,
             (select GROUP_CONCAT(id,concat(":",name)) from castes) as castes,
             (select GROUP_CONCAT(id,concat(":",name)) from houses where active=1) as houses,
             (select GROUP_CONCAT(id,concat(":",title)) from levels) as levels,
             (select GROUP_CONCAT(id,concat(":",title)) from academic_years where status=1 and is_open_for_admission=1) as academic_years,
             (select GROUP_CONCAT(id,concat(":",level_id),concat(":",title)) from sections) as sections,
             (select GROUP_CONCAT(c.data) from (select distinct(country) as data from students where country is not null )as c) as countries,
             (select GROUP_CONCAT(s.data) from (select distinct(state) as data from students where state is not null )as s) as states,
             (select GROUP_CONCAT(d.data) from (select distinct(district) as data from students where district is not null )as d) as districts,
             (select GROUP_CONCAT(t.data) from (select distinct(tehsil) as data from students where tehsil is not null )as t) as tehsils,
             (select GROUP_CONCAT(town.data) from (select distinct(town) as data from students where town is not null )as town) as towns,
             (select GROUP_CONCAT(p.data) from (select distinct(pin) as data from students where pin is not null )as p) as pins
            ');
            // Next suggested roll number per AY+level+section, for the
            // quick-entry wizard in the add view.
            $nextRollnos = [];
            foreach (DB::table('student_registrations')
                ->select('academic_year_id', 'level_id', 'section_id', DB::raw('MAX(CAST(rollno AS UNSIGNED)) as max_roll'))
                ->groupBy('academic_year_id', 'level_id', 'section_id')
                ->get() as $row) {
                $key = $row->academic_year_id . ':' . $row->level_id . ':' . ($row->section_id ?? '');
                $nextRollnos[$key] = (string) (((int) ($row->max_roll ?? 0)) + 1);
            }

            $houses = House::where('active', true)->orderBy('name')->get();
            return view('admin.student.add', compact('data', 'nextRollnos', 'houses'));
        }
    }

    /** Mass-add form: bulk grid for creating many students in one visit. */
    public function massAdd(Request $r)
    {
        if ($r->getMethod() == "GET") {
            $data = DB::selectOne('select
             (select GROUP_CONCAT(id,concat(":",title)) from levels) as levels,
             (select GROUP_CONCAT(id,concat(":",title)) from academic_years where status=1 and is_open_for_admission=1) as academic_years,
             (select GROUP_CONCAT(id,concat(":",level_id),concat(":",title)) from sections) as sections
            ');
            $nextRollnos = [];
            foreach (DB::table('student_registrations')
                ->select('academic_year_id', 'level_id', 'section_id', DB::raw('MAX(CAST(rollno AS UNSIGNED)) as max_roll'))
                ->groupBy('academic_year_id', 'level_id', 'section_id')
                ->get() as $row) {
                $nextRollnos[$row->academic_year_id . ':' . $row->level_id . ':' . ($row->section_id ?? '')] = (int) ($row->max_roll ?? 0) + 1;
            }
            return view('admin.student.mass-add', compact('data', 'nextRollnos'));
        }

        $r->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'level_id' => 'required|exists:levels,id',
            'section_id' => 'nullable|exists:sections,id',
            'students' => 'required|array|min:1|max:500',
            'students.*.name' => 'required|string|max:100',
            'students.*.rollno' => 'nullable|string|max:30',
            'students.*.gender' => 'nullable|integer|in:0,1,2',
            'students.*.phone' => 'nullable|string|max:15',
            'students.*.email' => 'nullable|email|max:100',
            'students.*.dob' => 'nullable|date_format:Y-m-d',
            'students.*.father_name' => 'nullable|string|max:100',
            'students.*.mother_name' => 'nullable|string|max:100',
            'students.*.gaurdian_name' => 'nullable|string|max:100',
        ]);

        $results = [];
        $nextRoll = DB::table('student_registrations')
            ->where('academic_year_id', $r->academic_year_id)
            ->where('level_id', $r->level_id)
            ->when($r->filled('section_id'), fn ($q) => $q->where('section_id', $r->section_id))
            ->max(DB::raw('CAST(rollno AS UNSIGNED)')) ?? 0;

        foreach ($r->students as $i => $row) {
            try {
                $id = DB::transaction(function () use ($r, $row, &$nextRoll) {
                    $email = trim((string) ($row['email'] ?? ''));
                    if ($email !== '' && User::where('email', $email)->exists()) {
                        throw new \Exception("Email {$email} is already used.");
                    }

                    $rollno = trim((string) ($row['rollno'] ?? ''));
                    if ($rollno === '') {
                        $rollno = (string) (++$nextRoll);
                    } else {
                        $nextRoll = max($nextRoll, (int) $rollno);
                    }
                    $rollExists = StudentRegistration::where('academic_year_id', $r->academic_year_id)
                        ->where('level_id', $r->level_id)
                        ->when($r->filled('section_id'), fn ($q) => $q->where('section_id', $r->section_id))
                        ->where('rollno', $rollno)
                        ->exists();
                    if ($rollExists) {
                        throw new \Exception("Roll No {$rollno} already exists in this class.");
                    }

                    $userId = null;
                    if ($email !== '') {
                        $u = new User();
                        $u->name = $row['name'];
                        $u->email = $email;
                        $u->password = bcrypt((string) ($row['phone'] ?? '') !== '' ? $row['phone'] : 'student123');
                        $u->role = 2;
                        $u->save();
                        $userId = $u->id;
                    }

                    $s = new Student();
                    $s->name = $row['name'];
                    $s->email = $email !== '' ? $email : null;
                    $s->phone = $row['phone'] ?? null;
                    $s->gender = $row['gender'] ?? 1;
                    $s->dob = $row['dob'] ?? null;
                    $s->father_name = $row['father_name'] ?? null;
                    $s->mother_name = $row['mother_name'] ?? null;
                    $s->gaurdian_name = ($row['gaurdian_name'] ?? '') ?: ($row['father_name'] ?? $row['mother_name'] ?? '');
                    $s->house_id = $row['house_id'] ?? ($r->filled('house_id') ? $r->house_id : null);
                    $s->user_id = $userId;
                    $s->save();

                $photoFile = $r->file('photo') ?? $r->file('image');
                if ($photoFile) {
                    $s->photo = $photoFile->store('uploads/student/' . getIDPath($s->id));
                    $s->save();
                }

                    $reg = new StudentRegistration();
                    $reg->student_id = $s->id;
                    $reg->academic_year_id = $r->academic_year_id;
                    $reg->level_id = $r->level_id;
                    $reg->section_id = $r->section_id;
                    $reg->rollno = $rollno;
                    $reg->save();

                    return $s->id;
                });
                $results[] = ['index' => $i, 'name' => $row['name'], 'ok' => true, 'id' => $id];
            } catch (\Throwable $th) {
                $results[] = ['index' => $i, 'name' => $row['name'] ?? '', 'ok' => false, 'error' => $th->getMessage()];
            }
        }

        return response()->json([
            'status' => true,
            'created' => count(array_filter($results, fn ($x) => $x['ok'])),
            'failed' => count(array_filter($results, fn ($x) => !$x['ok'])),
            'results' => $results,
        ]);
    }

    public function index(Request $r)
    {
        if ($r->getMethod() == "POST") {
            $query = "select s.id, s.name as s_name, s.photo," . (config('app.manual_registration') == 1 ? "s.no" : "concat(r.id,'.',Right(concat('0000000000' , s.id) , 8))") . " as admission_no,r.rollno,s.phone,s.dob,l.title l_name,s.gender, h.name as house_name, h.color as house_color from students s join student_registrations r on s.id=r.student_id join levels l on l.id=r.level_id left join houses h on h.id=s.house_id where r.academic_year_id=? and r.level_id=? " . ($r->filled('s_id') ? " and r.section_id=?" : "");
            $data = DB::select($query, $r->filled('s_id') ? [$r->a_y_id, $r->l_id, $r->s_id] : [$r->a_y_id, $r->l_id]);
            return response()->json([$data, $query]);
        } else {
            $data = DB::selectOne('select
            (select GROUP_CONCAT(id,concat(":",title)) from levels) as levels,
            (select GROUP_CONCAT(id,concat(":",title)) from academic_years where status=1) as academic_years,
            (select GROUP_CONCAT(id,concat(":",level_id),concat(":",title)) from sections) as sections
           ');
            return view('admin.student.index', compact('data'));
        }
    }

    public function massinsert(Request $request)
    {
        if ($request->getMethod() == "GET") {
            return view('admin.student.insert.index');
        } else {
            $request->validate([
                'file' => 'required|file',
            ]);
            $file = $request->file('file')->store('uploads/mass');
            $path = public_path($file);
            $students = [];
            $emails = [];
            $seenEmails = [];
            $now = now();
            $i = 0;
            if (($open = fopen($path, "r")) !== false) {
                while (($data = fgetcsv($open, 1000, ",")) !== false) {
                    if ($i != 0 && count($data) >= 2) {
                        $email = trim($data[0]);
                        $name = trim($data[1]);
                        if ($email === '') {
                            $i++;
                            continue;
                        }
                        $token = mt_rand(100000, 999999);
                        if (User::where('email', $email)->count() > 0 || isset($seenEmails[$email])) {
                            User::where('email', $email)->update(['token' => $token]);
                        } else {
                            $seenEmails[$email] = true;
                            array_push($students, [
                                'name' => $name,
                                'email' => $email,
                                'password' => bcrypt($name),
                                'token' => $token,
                                'role' => 2,
                                'confirmed' => 0,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);
                        }
                        array_push($emails, [
                            'subject' => "Fill Your Information",
                            'mail' => "Hello {$name},
                            <br> Your Student token is {$token}
                            <br><a href=\"" . route('student.info', ['token' => $token, 'name' => $name, 'email' => $email]) . "\">CLICK HERE TO FILL INFO</a>
                            ",
                            'emails' => json_encode([
                                [
                                    'emailAddress' => [
                                        'name' => $name,
                                        'address' => config('app.mockofficeemail') ? "cms@puse.edu.np" : $email,
                                    ]
                                ]
                            ]),
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                    $i++;
                }

                fclose($open);
            }

            if (count($students) > 0) {
                User::insert($students);
            }
            if (count($emails) > 0) {
                OfficeMail::insert($emails);
            }
            return redirect()->back()->with('message', 'Insered Sucessfully');
        }
    }

    public function approve(Request $request)
    {
        if ($request->getMethod() == "POST") {
            return response()->json([
                'students' => DB::table('students')->where('program', $request->l_id)->where('semester', $request->s_id)->get(['id', 'name', 'photo', 'block', 'email', 'phone', 'confirmed'])
            ]);
        } else {
            $data = DB::selectOne('select
            (select GROUP_CONCAT(id,concat(":",title)) from levels) as levels,
            (select GROUP_CONCAT(id,concat(":",level_id),concat(":",title)) from sections) as sections
           ');
            return view('admin.student.approve.index', compact('data'));
        }
    }

    public function accept(Request $request)
    {
        try {
            $student = DB::table('students')->where('id', $request->id)->first();
            if (!$student) {
                return response()->json(['status' => false, 'message' => 'Student not found'], 404);
            }

            DB::table('students')->where('id', $request->id)->update([
                'confirmed' => 1
            ]);

            $user = DB::selectOne('select s.name,u.email,u.token from users u join students s on u.id=s.user_id where s.id=?', [$request->id]);
            if ($user) {
                $mail = new OfficeMail([
                    'subject' => 'Information Accepted.',
                    'mail' => "
                    {$user->name},
                    <br>
                    Your info has been Accepted.",
                    'emails' => json_encode([
                        [
                            'emailAddress' => [
                                'address' => $user->email,
                                'name' => $user->name
                            ]
                        ]
                    ])
                ]);
                $mail->save();
                try {
                    $pro = new OfficeEmailProvider();
                    $pro->sendUrgent($mail);
                } catch (\Throwable $th) {
                }
            }

            return response()->json(['status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()]);
        }
    }

    public function reject(Request $request)
    {
        try {
            $student = DB::table('students')->where('id', $request->id)->first();
            if (!$student) {
                return response()->json(['status' => false, 'message' => 'Student not found'], 404);
            }

            DB::table('students')->where('id', $request->id)->update([
                'confirmed' => 2
            ]);

            $user = DB::selectOne('select s.name,u.email,u.token from users u join students s on u.id=s.user_id where s.id=?', [$request->id]);
            if ($user) {
                $mail = new OfficeMail([
                    'subject' => 'Information Rejected.',
                    'mail' => "
                    {$user->name},
                    <br>
                    Your info has been rejected.please use new token {$user->token} to fill in your information.
                    <br><a href=\"" . route('student.info', ['token' => $user->token, 'name' => $user->name, 'email' => $user->email]) . "\">CLICK HERE TO FILL INFO</a>",
                    'emails' => json_encode([
                        [
                            'emailAddress' => [
                                'address' => $user->email,
                                'name' => $user->name
                            ]
                        ]
                    ])
                ]);
                $mail->save();
                try {
                    $pro = new OfficeEmailProvider();
                    $pro->sendUrgent($mail);
                } catch (\Throwable $th) {
                }
            }

            return response()->json(['status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()]);
        }
    }
}
