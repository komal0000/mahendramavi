<?php

namespace App\Services\Mcp;

use App\Data;
use App\Http\Controllers\Admin\IdCardController;
use App\Http\Controllers\Admin\ManualController;
use App\Models\AcademicYear;
use App\Models\Account;
use App\Models\AccountingDocument;
use App\Models\ActivityLog;
use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Caste;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\DiscountScheme;
use App\Models\Download;
use App\Models\DownloadType;
use App\Models\Employee;
use App\Models\Event;
use App\Models\Exam;
use App\Models\ExamSubject;
use App\Models\Faq;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\FixedAsset;
use App\Models\Gallery;
use App\Models\GalleryType;
use App\Models\Holiday;
use App\Models\House;
use App\Models\IdCardTemplate;
use App\Models\Level;
use App\Models\McpToken;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Party;
use App\Models\Popup;
use App\Models\Religion;
use App\Models\Section;
use App\Models\Slider;
use App\Models\Student;
use App\Models\StudentDiscount;
use App\Models\StudentRegistration;
use App\Models\TeacherAttendance;
use App\Models\TeacherClass;
use App\Models\Team;
use App\Models\TeamType;
use App\Models\User;
use App\Models\Voucher;
use App\Services\AccountingService;
use App\Services\AttendanceReportService;
use App\Services\FeeService;
use App\Services\FinancialStatementsService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class McpToolRegistry
{
    private array $tools = [];

    public function __construct()
    {
        $this->registerAll();
    }

    public function listTools(?McpToken $token = null): array
    {
        $list = [];
        foreach ($this->tools as $name => $def) {
            if ($token && !$token->allowsTool($name)) {
                continue;
            }
            $list[] = [
                'name' => $name,
                'description' => $def['description'],
                'inputSchema' => $def['inputSchema'],
            ];
        }

        return $list;
    }

    public function hasTool(string $name): bool
    {
        return isset($this->tools[$name]);
    }

    public function callTool(string $name, array $args): mixed
    {
        if (!isset($this->tools[$name])) {
            throw new \InvalidArgumentException("Unknown MCP tool: {$name}");
        }

        return ($this->tools[$name]['handler'])($args);
    }

    private function register(string $name, string $description, array $properties, array $required, callable $handler): void
    {
        $this->tools[$name] = [
            'description' => $description,
            'inputSchema' => [
                'type' => 'object',
                'properties' => empty($properties) ? new \stdClass() : $properties,
                'required' => $required,
            ],
            'handler' => $handler,
        ];
    }

    private function actionSchema(array $actions, array $extraProps = []): array
    {
        return array_merge([
            'action' => [
                'type' => 'string',
                'enum' => $actions,
                'description' => 'Operation to perform: ' . implode(', ', $actions),
            ],
            'id' => ['type' => 'integer', 'description' => 'Record ID when applicable'],
            'data' => ['type' => 'object', 'description' => 'Payload fields for create/update/action'],
            'filters' => ['type' => 'object', 'description' => 'Optional query filters'],
        ], $extraProps);
    }

    private function registerAll(): void
    {
        $this->registerCoreTools();
        $this->registerSchoolAndStudentTools();
        $this->registerAttendanceAndAcademicTools();
        $this->registerBillingTools();
        $this->registerAccountingTools();
        $this->registerWebsiteAndPageTools();
        $this->registerFrontSettingTools();
        $this->registerSystemTools();
    }

    private function registerCoreTools(): void
    {
        $this->register(
            'admin_dashboard',
            'Get admin dashboard overview counts (students, houses, teachers, courses, exams, invoices, vouchers, pages).',
            [],
            [],
            fn () => [
                'students' => Student::count(),
                'houses' => House::count(),
                'levels' => Level::count(),
                'sections' => Section::count(),
                'teachers' => User::where('role', 3)->count(),
                'employees' => Employee::count(),
                'courses' => Course::count(),
                'exams' => Exam::count(),
                'id_card_templates' => IdCardTemplate::count(),
                'pages' => Page::count(),
                'events' => Event::count(),
                'fee_invoices' => FeeInvoice::count(),
                'vouchers' => Voucher::count(),
            ]
        );

        $this->register(
            'admin_profile',
            'Manage authenticated admin profile, password, and recent activity logs.',
            $this->actionSchema(['get', 'update', 'change_password', 'activity_logs']),
            ['action'],
            function (array $args) {
                $user = Auth::user();
                return match ($args['action']) {
                    'get' => $user->only(['id', 'name', 'email', 'role']),
                    'update' => tap($user, function ($u) use ($args) {
                        $d = $args['data'] ?? [];
                        if (!empty($d['name'])) {
                            $u->name = $d['name'];
                        }
                        if (!empty($d['email'])) {
                            $u->email = $d['email'];
                        }
                        $u->save();
                    })->only(['id', 'name', 'email', 'role']),
                    'change_password' => (function () use ($user, $args) {
                        $pw = $args['data']['password'] ?? null;
                        if (!$pw || strlen($pw) < 6) {
                            throw new \InvalidArgumentException('Password must be at least 6 characters.');
                        }
                        $user->password = Hash::make($pw);
                        $user->save();
                        return ['updated' => true];
                    })(),
                    'activity_logs' => ActivityLog::orderByDesc('id')->limit((int) ($args['filters']['limit'] ?? 50))->get()->toArray(),
                    default => throw new \InvalidArgumentException('Unsupported action'),
                };
            }
        );

        $this->register(
            'admin_manual',
            'List or view admin user manual sections.',
            $this->actionSchema(['list_sections', 'get_section']),
            ['action'],
            function (array $args) {
                $sections = ManualController::allSections();
                if ($args['action'] === 'get_section') {
                    $key = $args['data']['section'] ?? '';
                    if (!isset($sections[$key])) {
                        throw new \InvalidArgumentException("Unknown manual section: {$key}");
                    }
                    return [
                        'key' => $key,
                        'title' => $sections[$key]['title'],
                        'content' => trim(strip_tags($sections[$key]['html'])),
                    ];
                }
                return [
                    'sections' => collect($sections)->map(fn ($s, $k) => ['key' => $k, 'title' => $s['title']])->values()->all(),
                ];
            }
        );
    }

    private function registerSchoolAndStudentTools(): void
    {
        $this->register(
            'students',
            'Full admin control for students: list, get, create, update, delete, mass_add, approve, reject (supports photo & house_id).',
            $this->actionSchema(['list', 'get', 'create', 'update', 'delete', 'mass_add', 'approve', 'reject']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                $f = $args['filters'] ?? [];
                switch ($args['action']) {
                    case 'list':
                        $q = Student::with('house');
                        if (!empty($f['house_id'])) {
                            $q->where('house_id', $f['house_id']);
                        }
                        if (!empty($f['search'])) {
                            $term = '%' . $f['search'] . '%';
                            $q->where(fn ($sub) => $sub->where('name', 'like', $term)->orWhere('no', 'like', $term)->orWhere('phone', 'like', $term));
                        }
                        return $q->orderByDesc('id')->limit((int) ($f['limit'] ?? 100))->get()->toArray();

                    case 'get':
                        return Student::with('house')->findOrFail($args['id'] ?? $d['id'])->toArray();

                    case 'create':
                        if (empty($d['name'])) {
                            throw new \InvalidArgumentException('Student name is required.');
                        }
                        return DB::transaction(function () use ($d) {
                            $s = new Student();
                            $this->fillStudent($s, $d);
                            if (!empty($d['email'])) {
                                if (User::where('email', $d['email'])->exists()) {
                                    throw new \InvalidArgumentException('Email already used.');
                                }
                                $u = new User();
                                $u->name = $d['name'];
                                $u->email = $d['email'];
                                $u->password = bcrypt((string) ($d['phone'] ?? 'student123'));
                                $u->role = 2;
                                $u->save();
                                $s->user_id = $u->id;
                            }
                            $s->save();
                            if (!empty($d['academic_year_id']) && !empty($d['level_id'])) {
                                $reg = new StudentRegistration();
                                $reg->student_id = $s->id;
                                $reg->academic_year_id = $d['academic_year_id'];
                                $reg->level_id = $d['level_id'];
                                $reg->section_id = $d['section_id'] ?? null;
                                $reg->rollno = $d['rollno'] ?? null;
                                $reg->save();
                            }
                            return $s->fresh('house')->toArray();
                        });

                    case 'update':
                        $s = Student::findOrFail($args['id'] ?? $d['id']);
                        $this->fillStudent($s, $d);
                        $s->save();
                        return $s->fresh('house')->toArray();

                    case 'delete':
                        $s = Student::findOrFail($args['id'] ?? $d['id']);
                        StudentRegistration::where('student_id', $s->id)->delete();
                        $s->delete();
                        return ['deleted' => true, 'id' => $args['id'] ?? $d['id']];

                    case 'mass_add':
                        $rows = $d['students'] ?? [];
                        $created = [];
                        foreach ($rows as $row) {
                            if (empty($row['name'])) {
                                continue;
                            }
                            $s = new Student();
                            $this->fillStudent($s, $row);
                            $s->save();
                            if (!empty($d['academic_year_id']) && !empty($d['level_id'])) {
                                $reg = new StudentRegistration();
                                $reg->student_id = $s->id;
                                $reg->academic_year_id = $d['academic_year_id'];
                                $reg->level_id = $d['level_id'];
                                $reg->section_id = $d['section_id'] ?? null;
                                $reg->rollno = $row['rollno'] ?? null;
                                $reg->save();
                            }
                            $created[] = $s->id;
                        }
                        return ['created_ids' => $created, 'count' => count($created)];

                    case 'approve':
                        $s = Student::findOrFail($args['id'] ?? $d['id']);
                        $s->confirmed = 1;
                        $s->save();
                        return ['approved' => true, 'id' => $s->id];

                    case 'reject':
                        $s = Student::findOrFail($args['id'] ?? $d['id']);
                        $s->confirmed = 0;
                        $s->save();
                        return ['rejected' => true, 'id' => $s->id];
                }
                throw new \InvalidArgumentException('Unsupported action');
            }
        );

        $this->register(
            'houses',
            'Manage school House System (list, create, update, delete, assign_student).',
            $this->actionSchema(['list', 'create', 'update', 'delete', 'assign_student']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                return match ($args['action']) {
                    'list' => House::withCount('students')->orderBy('name')->get()->toArray(),
                    'create' => House::create([
                        'name' => $d['name'] ?? throw new \InvalidArgumentException('House name required'),
                        'code' => $d['code'] ?? null,
                        'color' => $d['color'] ?? '#3b82f6',
                        'motto' => $d['motto'] ?? null,
                        'captain_name' => $d['captain_name'] ?? null,
                        'description' => $d['description'] ?? null,
                        'active' => $d['active'] ?? true,
                    ])->toArray(),
                    'update' => tap(House::findOrFail($args['id'] ?? $d['id']), fn ($h) => $h->update($d))->toArray(),
                    'delete' => (function () use ($args, $d) {
                        $h = House::findOrFail($args['id'] ?? $d['id']);
                        $h->delete();
                        return ['deleted' => true];
                    })(),
                    'assign_student' => (function () use ($d) {
                        $s = Student::findOrFail($d['student_id']);
                        $s->house_id = $d['house_id'] ?? null;
                        $s->save();
                        return $s->fresh('house')->toArray();
                    })(),
                    default => throw new \InvalidArgumentException('Unsupported action'),
                };
            }
        );

        $this->register(
            'id_cards',
            'Manage ID Card templates and generate student ID card payloads (list_templates, get_template, create_template, update_template, delete_template, generate_cards).',
            $this->actionSchema(['list_templates', 'get_template', 'create_template', 'update_template', 'delete_template', 'generate_cards']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                $f = $args['filters'] ?? [];
                return match ($args['action']) {
                    'list_templates' => IdCardTemplate::orderByDesc('is_default')->orderBy('id')->get()->toArray(),
                    'get_template' => IdCardTemplate::findOrFail($args['id'] ?? $d['id'])->toArray(),
                    'create_template' => IdCardTemplate::create([
                        'name' => $d['name'] ?? 'New Template',
                        'orientation' => $d['orientation'] ?? 'portrait',
                        'width_mm' => ($d['orientation'] ?? 'portrait') === 'landscape' ? 85.6 : 54.0,
                        'height_mm' => ($d['orientation'] ?? 'portrait') === 'landscape' ? 54.0 : 85.6,
                        'background_color' => $d['background_color'] ?? '#ffffff',
                        'elements' => $d['elements'] ?? IdCardTemplate::defaultElements($d['orientation'] ?? 'portrait'),
                        'is_default' => (bool) ($d['is_default'] ?? false),
                    ])->toArray(),
                    'update_template' => tap(IdCardTemplate::findOrFail($args['id'] ?? $d['id']), fn ($t) => $t->update($d))->toArray(),
                    'delete_template' => (function () use ($args, $d) {
                        IdCardTemplate::findOrFail($args['id'] ?? $d['id'])->delete();
                        return ['deleted' => true];
                    })(),
                    'generate_cards' => [
                        'template' => !empty($d['template_id'])
                            ? IdCardTemplate::findOrFail($d['template_id'])->toArray()
                            : (IdCardTemplate::orderByDesc('is_default')->first()?->toArray()),
                        'students' => app(IdCardController::class)->queryStudents($f ?: $d),
                        'print_url' => route('admin.id-cards.print', array_filter([
                            'template_id' => $d['template_id'] ?? null,
                            'student_ids' => !empty($f['student_ids']) ? implode(',', (array) $f['student_ids']) : null,
                        ])),
                    ],
                    default => throw new \InvalidArgumentException('Unsupported action'),
                };
            }
        );

        $this->registerSimpleModelTool('employees', 'Manage HR Employees.', Employee::class, ['name', 'email', 'phone', 'designation', 'salary', 'address']);
        $this->registerSimpleModelTool('academic_years', 'Manage Academic Years.', AcademicYear::class, ['title', 'status', 'is_open_for_admission']);
        $this->registerSimpleModelTool('castes', 'Manage Castes master data.', Caste::class, ['name']);
        $this->registerSimpleModelTool('religions', 'Manage Religions master data.', Religion::class, ['name']);
        $this->registerSimpleModelTool('categories', 'Manage Categories master data.', Category::class, ['name']);

        $this->register(
            'levels_and_sections',
            'Manage Levels (Classes) and Sections.',
            $this->actionSchema(['list', 'create_level', 'update_level', 'delete_level', 'create_section', 'update_section', 'delete_section']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                return match ($args['action']) {
                    'list' => ['levels' => Level::all()->toArray(), 'sections' => Section::all()->toArray()],
                    'create_level' => tap(new Level(), function ($l) use ($d) { $l->title = $d['title']; $l->save(); })->toArray(),
                    'update_level' => tap(Level::findOrFail($args['id'] ?? $d['id']), function ($l) use ($d) { $l->title = $d['title']; $l->save(); })->toArray(),
                    'delete_level' => ['deleted' => (bool) Level::findOrFail($args['id'] ?? $d['id'])->delete()],
                    'create_section' => tap(new Section(), function ($s) use ($d) { $s->level_id = $d['level_id']; $s->title = $d['title']; $s->save(); })->toArray(),
                    'update_section' => tap(Section::findOrFail($args['id'] ?? $d['id']), function ($s) use ($d) { $s->title = $d['title']; $s->save(); })->toArray(),
                    'delete_section' => ['deleted' => (bool) Section::findOrFail($args['id'] ?? $d['id'])->delete()],
                    default => throw new \InvalidArgumentException('Unsupported action'),
                };
            }
        );

        $this->registerSimpleModelTool('assessments', 'Manage student assessments.', Assessment::class, ['name', 'code']);

        $this->register(
            'exams',
            'Manage Exams and Exam Subjects.',
            $this->actionSchema(['list', 'create', 'update', 'delete', 'list_subjects', 'add_subject']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                return match ($args['action']) {
                    'list' => Exam::orderByDesc('id')->get()->toArray(),
                    'create' => tap(new Exam(), function ($e) use ($d) {
                        $e->name = $d['name'];
                        $e->academic_year_id = $d['academic_year_id'] ?? null;
                        $e->start = $d['start'] ?? null;
                        $e->end = $d['end'] ?? null;
                        $e->save();
                    })->toArray(),
                    'update' => tap(Exam::findOrFail($args['id'] ?? $d['id']), function ($e) use ($d) {
                        foreach (['name', 'academic_year_id', 'start', 'end'] as $k) {
                            if (array_key_exists($k, $d)) $e->$k = $d[$k];
                        }
                        $e->save();
                    })->toArray(),
                    'delete' => ['deleted' => (bool) Exam::findOrFail($args['id'] ?? $d['id'])->delete()],
                    'list_subjects' => ExamSubject::where('exam_id', $args['id'] ?? $d['exam_id'])->get()->toArray(),
                    'add_subject' => tap(new ExamSubject(), function ($s) use ($d) {
                        $s->exam_id = $d['exam_id'];
                        $s->level_id = $d['level_id'];
                        $s->name = $d['name'];
                        $s->code = $d['code'] ?? '';
                        $s->fm = $d['fm'] ?? 100;
                        $s->pm = $d['pm'] ?? 40;
                        $s->save();
                    })->toArray(),
                    default => throw new \InvalidArgumentException('Unsupported action'),
                };
            }
        );
    }

    private function registerAttendanceAndAcademicTools(): void
    {
        $this->register(
            'student_attendance',
            'List or mark student attendance.',
            $this->actionSchema(['list', 'mark']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                $f = $args['filters'] ?? [];
                if ($args['action'] === 'list') {
                    return Attendance::query()
                        ->when(!empty($f['date']), fn ($q) => $q->where('date', $f['date']))
                        ->when(!empty($f['level_id']), fn ($q) => $q->where('level_id', $f['level_id']))
                        ->orderByDesc('date')->limit(200)->get()->toArray();
                }
                if ($args['action'] === 'mark') {
                    $records = $d['records'] ?? [];
                    $count = 0;
                    foreach ($records as $rec) {
                        Attendance::updateOrCreate(
                            ['student_id' => $rec['student_id'], 'date' => $d['date']],
                            ['status' => $rec['status'] ?? 1, 'level_id' => $d['level_id'] ?? null, 'section_id' => $d['section_id'] ?? null]
                        );
                        $count++;
                    }
                    return ['marked' => $count];
                }
                throw new \InvalidArgumentException('Unsupported action');
            }
        );

        $this->register(
            'teacher_attendance',
            'List or mark teacher attendance.',
            $this->actionSchema(['list', 'mark']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                $f = $args['filters'] ?? [];
                if ($args['action'] === 'list') {
                    return TeacherAttendance::query()
                        ->when(!empty($f['date']), fn ($q) => $q->where('date', $f['date']))
                        ->orderByDesc('date')->limit(200)->get()->toArray();
                }
                if ($args['action'] === 'mark') {
                    $att = TeacherAttendance::updateOrCreate(
                        ['teacher_id' => $d['teacher_id'], 'date' => $d['date']],
                        ['status' => $d['status'] ?? 1]
                    );
                    return $att->toArray();
                }
                throw new \InvalidArgumentException('Unsupported action');
            }
        );

        $this->register(
            'teachers_and_classes',
            'Manage teachers (role=3) and their class assignments.',
            $this->actionSchema(['list', 'create', 'delete', 'assign_class']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                return match ($args['action']) {
                    'list' => User::where('role', 3)->with('teacherClasses')->get()->toArray(),
                    'create' => User::create([
                        'name' => $d['name'],
                        'email' => $d['email'],
                        'password' => Hash::make($d['password'] ?? 'teacher123'),
                        'role' => 3,
                    ])->toArray(),
                    'delete' => ['deleted' => (bool) User::where('role', 3)->findOrFail($args['id'] ?? $d['id'])->delete()],
                    'assign_class' => TeacherClass::create([
                        'user_id' => $d['user_id'],
                        'academic_year_id' => $d['academic_year_id'],
                        'level_id' => $d['level_id'],
                        'section_id' => $d['section_id'] ?? null,
                    ])->toArray(),
                    default => throw new \InvalidArgumentException('Unsupported action'),
                };
            }
        );

        $this->registerSimpleModelTool('courses', 'Manage Courses.', Course::class, ['title', 'slug', 'course_category_id', 'short_desc', 'description', 'duration', 'fee', 'status']);
        $this->registerSimpleModelTool('holidays', 'Manage school Holidays.', Holiday::class, ['date', 'name']);

        $this->register(
            'attendance_report',
            'Get student attendance report summary.',
            $this->actionSchema(['summary']),
            ['action'],
            function (array $args) {
                $f = $args['filters'] ?? [];
                $service = app(AttendanceReportService::class);
                return $service->studentSummary($f);
            }
        );
    }

    private function registerBillingTools(): void
    {
        $this->register('billing_dashboard', 'Get billing dashboard summary.', [], [], fn () => [
            'fee_structures' => FeeStructure::count(),
            'discount_schemes' => DiscountScheme::count(),
            'invoices' => FeeInvoice::count(),
            'total_invoiced' => (float) FeeInvoice::sum('net_amount'),
            'total_paid' => (float) FeePayment::sum('amount'),
        ]);

        $this->registerSimpleModelTool('billing_fee_structures', 'Manage Billing Fee Structures.', FeeStructure::class, ['name', 'level_id', 'academic_year_id', 'frequency', 'amount']);
        $this->registerSimpleModelTool('billing_discount_schemes', 'Manage Billing Discount Schemes.', DiscountScheme::class, ['name', 'type', 'value', 'active']);

        $this->register(
            'billing_student_discounts',
            'List or assign student discount schemes.',
            $this->actionSchema(['list', 'assign']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                if ($args['action'] === 'list') {
                    return StudentDiscount::orderByDesc('id')->limit(100)->get()->toArray();
                }
                return StudentDiscount::updateOrCreate(
                    ['student_id' => $d['student_id'], 'discount_scheme_id' => $d['discount_scheme_id']],
                    ['academic_year_id' => $d['academic_year_id'] ?? null]
                )->toArray();
            }
        );

        $this->register(
            'billing_generate_dues',
            'Generate fee invoices/dues for a level/academic year.',
            $this->actionSchema(['generate']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                return app(FeeService::class)->generateForClass(
                    (int) $d['academic_year_id'],
                    (int) $d['level_id'],
                    $d['period_label'] ?? date('Y-m'),
                    $d['section_id'] ?? null
                );
            }
        );

        $this->register(
            'billing_payments',
            'List fee payments, record a payment, or view a receipt.',
            $this->actionSchema(['list', 'record', 'receipt']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                return match ($args['action']) {
                    'list' => FeePayment::orderByDesc('id')->limit(100)->get()->toArray(),
                    'record' => app(FeeService::class)->recordPayment(
                        (int) $d['student_id'],
                        (float) $d['amount'],
                        $d['payment_method'] ?? 'cash',
                        $d['remarks'] ?? null
                    ),
                    'receipt' => FeePayment::findOrFail($args['id'] ?? $d['id'])->toArray(),
                    default => throw new \InvalidArgumentException('Unsupported action'),
                };
            }
        );

        $this->register(
            'billing_student_ledger',
            'Get a student fee ledger (invoices and payments).',
            $this->actionSchema(['get']),
            ['action'],
            function (array $args) {
                $studentId = $args['id'] ?? $args['data']['student_id'] ?? $args['filters']['student_id'] ?? null;
                return [
                    'invoices' => FeeInvoice::where('student_id', $studentId)->get()->toArray(),
                    'payments' => FeePayment::where('student_id', $studentId)->get()->toArray(),
                ];
            }
        );

        $this->register(
            'billing_defaulters',
            'List students with unpaid/overdue fee invoices.',
            [],
            [],
            fn () => FeeInvoice::whereColumn('paid_amount', '<', 'net_amount')->orderByDesc('id')->limit(200)->get()->toArray()
        );
    }

    private function registerAccountingTools(): void
    {
        $this->register('accounting_dashboard', 'Get accounting dashboard overview.', [], [], fn () => [
            'accounts' => Account::count(),
            'parties' => Party::count(),
            'vouchers' => Voucher::count(),
            'fixed_assets' => FixedAsset::count(),
        ]);

        $this->registerSimpleModelTool('accounting_chart_of_accounts', 'Manage Chart of Accounts.', Account::class, ['code', 'name', 'type', 'parent_id', 'is_active']);
        $this->registerSimpleModelTool('accounting_parties', 'Manage Accounting Parties (vendors/customers).', Party::class, ['name', 'type', 'pan_no', 'phone', 'email', 'address']);

        $this->register(
            'accounting_vouchers',
            'List, view, create, or reverse accounting vouchers.',
            $this->actionSchema(['list', 'get', 'create', 'reverse']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                return match ($args['action']) {
                    'list' => Voucher::with('lines')->orderByDesc('id')->limit(100)->get()->toArray(),
                    'get' => Voucher::with('lines')->findOrFail($args['id'] ?? $d['id'])->toArray(),
                    'create' => app(AccountingService::class)->createVoucher($d),
                    'reverse' => app(AccountingService::class)->reverseVoucher(Voucher::findOrFail($args['id'] ?? $d['id']), $d['reason'] ?? 'Reversed via MCP'),
                    default => throw new \InvalidArgumentException('Unsupported action'),
                };
            }
        );

        $this->register('accounting_trial_balance', 'Get Trial Balance report.', $this->actionSchema(['get']), [], fn (array $a) => app(AccountingService::class)->trialBalance($a['filters'] ?? []));
        $this->register('accounting_ledger', 'Get Account Ledger.', $this->actionSchema(['get']), [], fn (array $a) => app(AccountingService::class)->accountLedger((int) ($a['id'] ?? $a['filters']['account_id']), $a['filters'] ?? []));
        $this->register('accounting_income_expenditure', 'Get Income & Expenditure statement.', $this->actionSchema(['get']), [], fn (array $a) => app(FinancialStatementsService::class)->incomeExpenditure($a['filters'] ?? []));
        $this->register('accounting_balance_sheet', 'Get Balance Sheet statement.', $this->actionSchema(['get']), [], fn (array $a) => app(FinancialStatementsService::class)->balanceSheet($a['filters'] ?? []));
        $this->register('accounting_receipts_payments', 'Get Receipts & Payments statement.', $this->actionSchema(['get']), [], fn (array $a) => app(FinancialStatementsService::class)->receiptsPayments($a['filters'] ?? []));
        $this->register('accounting_day_book', 'Get Accounting Day Book.', $this->actionSchema(['get']), [], fn (array $a) => app(FinancialStatementsService::class)->dayBook($a['filters'] ?? []));
        $this->register('accounting_party_statement', 'Get Party Statement.', $this->actionSchema(['get']), [], fn (array $a) => app(FinancialStatementsService::class)->partyStatement((int) ($a['id'] ?? $a['filters']['party_id']), $a['filters'] ?? []));
        $this->register('accounting_vat_tds', 'Get VAT & TDS tax report.', $this->actionSchema(['get']), [], fn (array $a) => app(FinancialStatementsService::class)->taxReport($a['filters'] ?? []));
        $this->register('accounting_goswara', 'Get Goswara Register.', $this->actionSchema(['get']), [], fn (array $a) => app(FinancialStatementsService::class)->goswara($a['filters'] ?? []));
        $this->registerSimpleModelTool('accounting_fixed_assets', 'Manage Fixed Assets.', FixedAsset::class, ['name', 'asset_code', 'purchase_date', 'purchase_cost', 'depreciation_rate']);
        $this->registerSimpleModelTool('accounting_document_vault', 'List or delete Accounting Document Vault records.', AccountingDocument::class, ['title', 'fiscal_year', 'notes']);
        $this->register('accounting_fiscal_year_close', 'Close an accounting fiscal year.', $this->actionSchema(['close']), ['action'], fn (array $a) => app(AccountingService::class)->closeFiscalYear($a['data']['fiscal_year'] ?? ''));
    }

    private function registerWebsiteAndPageTools(): void
    {
        $this->registerSimpleModelTool('website_gallery', 'Manage Website Gallery Types and Galleries.', GalleryType::class, ['name']);
        $this->registerSimpleModelTool('website_downloads', 'Manage Website Download Types.', DownloadType::class, ['name']);
        $this->registerSimpleModelTool('website_teams', 'Manage Website Team Types and Members.', TeamType::class, ['name']);
        $this->registerSimpleModelTool('website_events', 'Manage Website Events.', Event::class, ['title', 'short_desc', 'desc', 'start', 'end', 'address']);

        // Every separate page type in the sidebar gets its own dedicated MCP tool!
        foreach (Data::pageTypes as $typeKey => $meta) {
            $singular = $meta[0];
            $plural = $meta[1];
            $this->register(
                'page_' . $typeKey,
                "Manage '{$plural}' sidebar pages (type={$typeKey}): list, get, create, update, delete.",
                $this->actionSchema(['list', 'get', 'create', 'update', 'delete']),
                ['action'],
                function (array $args) use ($typeKey, $singular) {
                    $d = $args['data'] ?? [];
                    return match ($args['action']) {
                        'list' => Page::where('type', $typeKey)->orderByDesc('id')->get()->toArray(),
                        'get' => Page::where('type', $typeKey)->findOrFail($args['id'] ?? $d['id'])->toArray(),
                        'create' => tap(new Page(), function ($p) use ($d, $typeKey) {
                            $p->type = $typeKey;
                            $p->title = $d['title'] ?? throw new \InvalidArgumentException('Title required');
                            $p->short_desc = $d['short_desc'] ?? '';
                            $p->desc = $d['desc'] ?? '';
                            $p->image = $d['image'] ?? '';
                            $p->save();
                        })->toArray(),
                        'update' => tap(Page::where('type', $typeKey)->findOrFail($args['id'] ?? $d['id']), function ($p) use ($d) {
                            foreach (['title', 'short_desc', 'desc', 'image'] as $k) {
                                if (array_key_exists($k, $d)) $p->$k = $d[$k];
                            }
                            $p->save();
                        })->toArray(),
                        'delete' => ['deleted' => (bool) Page::where('type', $typeKey)->findOrFail($args['id'] ?? $d['id'])->delete(), 'type' => $singular],
                        default => throw new \InvalidArgumentException('Unsupported action'),
                    };
                }
            );
        }
    }

    private function registerFrontSettingTools(): void
    {
        foreach ([
            'setting_sharing' => ['meta', 'Manage Sharing / Meta front settings.'],
            'setting_homepage' => ['homepage', 'Manage HomePage front settings.'],
            'setting_contact' => ['contact', 'Manage Contact front settings.'],
            'setting_header' => ['top', 'Manage Header front settings.'],
            'setting_footer' => ['footer', 'Manage Footer front settings.'],
            'setting_social_links' => ['social', 'Manage Social Links front settings.'],
            'setting_copyright' => ['copy', 'Manage Copyright front settings.'],
        ] as $toolName => [$settingKey, $desc]) {
            $this->register(
                $toolName,
                $desc,
                $this->actionSchema(['get', 'update']),
                ['action'],
                function (array $args) use ($settingKey) {
                    if ($args['action'] === 'get') {
                        return ['key' => $settingKey, 'value' => getSetting($settingKey)];
                    }
                    setSetting($settingKey, $args['data'] ?? []);
                    return ['key' => $settingKey, 'value' => getSetting($settingKey)];
                }
            );
        }

        $this->registerSimpleModelTool('setting_faqs', 'Manage FAQs.', Faq::class, ['q', 'a']);
        $this->registerSimpleModelTool('setting_menus', 'Manage Website Menus.', Menu::class, ['name', 'link', 'parent_id', 'index']);
        $this->registerSimpleModelTool('setting_sliders', 'Manage Homepage Sliders.', Slider::class, ['title', 'subtitle', 'link', 'image']);
        $this->registerSimpleModelTool('setting_popups', 'Manage Popups.', Popup::class, ['image', 'mobile_image', 'url', 'active', 'links']);
    }

    private function registerSystemTools(): void
    {
        $this->register(
            'mcp_tokens',
            'Manage MCP API tokens (list, create, toggle, delete).',
            $this->actionSchema(['list', 'create', 'toggle', 'delete']),
            ['action'],
            function (array $args) {
                $d = $args['data'] ?? [];
                return match ($args['action']) {
                    'list' => McpToken::orderByDesc('id')->get()->toArray(),
                    'create' => (function () use ($d) {
                        $res = McpToken::generate(Auth::user(), $d['name'] ?? 'MCP Token', $d['abilities'] ?? ['*']);
                        return ['token' => $res['plainText'], 'record' => $res['model']->toArray()];
                    })(),
                    'toggle' => tap(McpToken::findOrFail($args['id'] ?? $d['id']), function ($t) {
                        $t->is_active = !$t->is_active;
                        $t->revoked_at = $t->is_active ? null : now();
                        $t->save();
                    })->toArray(),
                    'delete' => ['deleted' => (bool) McpToken::findOrFail($args['id'] ?? $d['id'])->delete()],
                    default => throw new \InvalidArgumentException('Unsupported action'),
                };
            }
        );
    }

    private function registerSimpleModelTool(string $name, string $description, string $modelClass, array $fields): void
    {
        $this->register(
            $name,
            "{$description} Actions: list, get, create, update, delete.",
            $this->actionSchema(['list', 'get', 'create', 'update', 'delete']),
            ['action'],
            function (array $args) use ($modelClass, $fields) {
                $d = $args['data'] ?? [];
                return match ($args['action']) {
                    'list' => $modelClass::orderByDesc('id')->limit(200)->get()->toArray(),
                    'get' => $modelClass::findOrFail($args['id'] ?? $d['id'])->toArray(),
                    'create' => (function () use ($modelClass, $d, $fields) {
                        $m = new $modelClass();
                        foreach ($fields as $f) {
                            if (array_key_exists($f, $d)) {
                                $m->$f = $d[$f];
                            }
                        }
                        $m->save();
                        return $m->toArray();
                    })(),
                    'update' => (function () use ($modelClass, $args, $d, $fields) {
                        $m = $modelClass::findOrFail($args['id'] ?? $d['id']);
                        foreach ($fields as $f) {
                            if (array_key_exists($f, $d)) {
                                $m->$f = $d[$f];
                            }
                        }
                        $m->save();
                        return $m->toArray();
                    })(),
                    'delete' => ['deleted' => (bool) $modelClass::findOrFail($args['id'] ?? $d['id'])->delete()],
                    default => throw new \InvalidArgumentException('Unsupported action'),
                };
            }
        );
    }

    private function fillStudent(Student $s, array $d): void
    {
        $fillable = [
            'no', 'name', 'dob', 'gender', 'email', 'phone', 'iq', 'height', 'weight',
            'aadhar_no', 'religion_id', 'category_id', 'caste_id', 'house_id', 'photo',
            'country', 'state', 'district', 'tehsil', 'town', 'block', 'pin',
            'father_name', 'father_aadhar_no', 'father_occupation', 'father_education', 'father_phone', 'father_email', 'father_pan',
            'mother_name', 'mother_aadhar_no', 'mother_occupation', 'mother_education', 'mother_phone', 'mother_email', 'mother_pan',
            'parent_income', 'gaurdian_name', 'gaurdian_aadhar_no', 'gaurdian_occupation', 'gaurdian_phone', 'gaurdian_email', 'gaurdian_relation',
            'hobbies', 'prev_school', 'prev_achivements',
        ];
        foreach ($fillable as $f) {
            if (array_key_exists($f, $d)) {
                $s->$f = $d[$f];
            }
        }
        if (array_key_exists('image', $d) && !array_key_exists('photo', $d)) {
            $s->photo = $d['image'];
        }
        if ($s->gaurdian_name === null) {
            $s->gaurdian_name = $d['father_name'] ?? $d['mother_name'] ?? '';
        }
    }
}
