<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\DiscountScheme;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\Level;
use App\Models\Student;
use App\Models\StudentDiscount;
use App\Models\Account;
use App\Services\AccountingService;
use App\Services\FeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Billing module (env: billing=true): grade fee structures with custom
 * heads, discount schemes, FIFO payments/receipts, ledgers, defaulters.
 */
class BillingController extends Controller
{
    public function __construct(private FeeService $fees)
    {
        abort_unless(config('app.billing'), 404);
    }

    public function index(Request $request)
    {
        $academicYearId = $this->selectedAcademicYearId($request);
        $summary = $academicYearId ? $this->fees->gradeSummary($academicYearId) : [];

        return view('admin.billing.index', [
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
            'academicYearId' => $academicYearId,
            'summary' => $summary,
            'totals' => [
                'net' => array_sum(array_column($summary, 'net')),
                'discount' => array_sum(array_column($summary, 'discount')),
                'paid' => array_sum(array_column($summary, 'paid')),
                'outstanding' => array_sum(array_column($summary, 'outstanding')),
            ],
            'defaulters' => $academicYearId ? array_slice($this->fees->defaulters($academicYearId, 10), 0, 10) : [],
            'recentPayments' => FeePayment::with('student')->orderByDesc('paid_date')->orderByDesc('id')->limit(10)->get(),
        ]);
    }

    public function structures()
    {
        return view('admin.billing.structures', [
            'structures' => FeeStructure::with(['level', 'academicYear', 'heads'])
                ->orderByDesc('academic_year_id')->orderBy('level_id')->get(),
        ]);
    }

    public function structureForm(Request $request, ?FeeStructure $structure = null)
    {
        if ($request->getMethod() === 'POST') {
            $data = $request->validate([
                'level_id' => ['required', 'exists:levels,id', Rule::unique('fee_structures', 'level_id')->ignore($structure?->id)->where(fn ($q) => $q->where('academic_year_id', $request->academic_year_id))],
                'academic_year_id' => 'required|exists:academic_years,id',
                'name' => 'required|string|max:255',
                'tuition_amount' => 'nullable|numeric|min:0',
                'tuition_frequency' => 'required|in:monthly,term,annual',
                'active' => 'nullable|boolean',
                'heads' => 'nullable|array',
                'heads.*.name' => 'nullable|string|max:255',
                'heads.*.amount' => 'nullable|numeric|min:0',
                'heads.*.frequency' => 'nullable|in:one_time,monthly,term,annual',
            ]);

            DB::transaction(function () use ($request, $data, $structure) {
                $structure ??= new FeeStructure();
                $structure->level_id = $data['level_id'];
                $structure->academic_year_id = $data['academic_year_id'];
                $structure->name = $data['name'];
                $structure->tuition_amount = $data['tuition_amount'] ?? 0;
                $structure->tuition_frequency = $data['tuition_frequency'];
                $structure->active = $request->filled('active');
                $structure->save();

                $structure->heads()->delete();
                foreach ((array) $request->input('heads', []) as $i => $head) {
                    if (empty($head['name'] ?? null)) {
                        continue;
                    }
                    $structure->heads()->create([
                        'name' => $head['name'],
                        'amount' => $head['amount'] ?? 0,
                        'frequency' => $head['frequency'] ?? 'one_time',
                        'sort_order' => $i,
                    ]);
                }
            });

            return redirect()->route('admin.billing.structures')->with('message', 'Fee structure saved.');
        }

        return view('admin.billing.structure-form', [
            'structure' => $structure?->load('heads'),
            'levels' => Level::orderBy('title')->get(),
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
        ]);
    }

    public function schemes()
    {
        return view('admin.billing.schemes', [
            'schemes' => DiscountScheme::orderBy('category')->orderBy('name')->get(),
        ]);
    }

    public function schemeForm(Request $request, ?DiscountScheme $scheme = null)
    {
        if ($request->getMethod() === 'POST') {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'category' => ['required', Rule::in(array_keys(DiscountScheme::CATEGORIES))],
                'type' => 'required|in:percent,fixed',
                'value' => 'required|numeric|min:0',
                'applies_to' => 'required|in:all,tuition',
                'description' => 'nullable|string|max:1000',
            ]);
            $data['active'] = $request->filled('active');
            if ($data['type'] === 'percent' && $data['value'] > 100) {
                return back()->withErrors(['value' => 'Percent discount cannot exceed 100.'])->withInput();
            }
            $scheme ??= new DiscountScheme();
            $scheme->fill($data)->save();

            return redirect()->route('admin.billing.schemes')->with('message', 'Discount scheme saved.');
        }

        return view('admin.billing.scheme-form', compact('scheme'));
    }

    public function discounts(Request $request)
    {
        $studentId = $request->input('student_id');
        $academicYearId = $this->selectedAcademicYearId($request);
        $student = $studentId ? Student::find($studentId) : null;
        $assigned = $student && $academicYearId
            ? StudentDiscount::where('student_id', $student->id)->where('academic_year_id', $academicYearId)->with('scheme')->get()
            : collect();

        return view('admin.billing.discounts', [
            'students' => $this->studentOptions(),
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
            'academicYearId' => $academicYearId,
            'student' => $student,
            'schemes' => DiscountScheme::where('active', true)->orderBy('category')->orderBy('name')->get(),
            'assigned' => $assigned,
        ]);
    }

    public function saveDiscounts(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'scheme_ids' => 'nullable|array',
            'scheme_ids.*' => 'integer|exists:discount_schemes,id',
            'custom_values' => 'nullable|array',
            'custom_values.*' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($data) {
            StudentDiscount::where('student_id', $data['student_id'])
                ->where('academic_year_id', $data['academic_year_id'])
                ->delete();
            foreach ((array) ($data['scheme_ids'] ?? []) as $schemeId) {
                StudentDiscount::create([
                    'student_id' => $data['student_id'],
                    'academic_year_id' => $data['academic_year_id'],
                    'discount_scheme_id' => $schemeId,
                    'custom_value' => $data['custom_values'][$schemeId] ?? null,
                ]);
            }
        });

        return redirect()->route('admin.billing.discounts', [
            'student_id' => $data['student_id'],
            'academic_year_id' => $data['academic_year_id'],
        ])->with('message', 'Student discounts updated. Rules apply from the next generated invoice; already-generated invoices keep their amounts.');
    }

    public function generateForm()
    {
        return view('admin.billing.generate', [
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
            'levels' => Level::orderBy('title')->get(),
        ]);
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'level_id' => 'nullable|exists:levels,id',
        ]);

        $created = $this->fees->generateForAcademicYear((int) $data['academic_year_id'], $data['level_id'] ?? null);

        return redirect()->route('admin.billing.ledger', ['academic_year_id' => $data['academic_year_id']])
            ->with('message', "{$created} invoice(s) generated (existing dues skipped, advance credit applied).");
    }

    public function payments(Request $request)
    {
        $academicYearId = $this->selectedAcademicYearId($request);

        return view('admin.billing.payments', [
            'students' => $this->studentOptions(),
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
            'academicYearId' => $academicYearId,
            'recentPayments' => FeePayment::with('student')->orderByDesc('paid_date')->orderByDesc('id')->paginate(25),
        ]);
    }

    public function storePayment(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric|min:0.01',
            'paid_date' => 'nullable|date_format:Y-m-d',
            'method' => ['required', Rule::in(FeePayment::METHODS)],
            'reference_no' => 'nullable|string|max:100',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $payment = DB::transaction(function () use ($data, $request) {
            $payment = FeePayment::create([
                'student_id' => $data['student_id'],
                'amount' => $data['amount'],
                'paid_date' => $data['paid_date'] ?? now()->format('Y-m-d'),
                'method' => $data['method'],
                'reference_no' => $data['reference_no'] ?? null,
                'received_by' => $request->user()->id,
                'remarks' => $data['remarks'] ?? null,
            ]);
            $payment->receipt_no = 'BILL-' . str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT);
            $payment->save();
            $this->fees->allocatePayment($payment);
            $this->postFeePaymentToAccounts($payment, $request);
            return $payment;
        });

        return redirect()->route('admin.billing.receipt', $payment)
            ->with('message', 'Payment recorded and allocated FIFO (oldest dues first).');
    }

    /**
     * Post the fee receipt into the accounting books when the accounting
     * module is enabled: Dr Cash/Bank, Cr Student Fees Receivable for the
     * allocated part, Cr Other Current Liabilities (advance) for any credit.
     * Failures are reported, never fatal to the receipt itself.
     */
    private function postFeePaymentToAccounts(FeePayment $payment, Request $request): void
    {
        if (!config('app.accounting')) {
            return;
        }
        try {
            $cash = Account::where('code', $payment->method === 'cash' ? '1001' : '1002')->first();
            $receivable = Account::where('code', '1102')->first();
            $advance = Account::where('code', '2901')->first();
            if (!$cash || !$receivable || !$advance) {
                return;
            }
            $allocated = round((float) $payment->allocations()->sum('amount'), 2);
            $credit = round((float) $payment->amount - $allocated, 2);
            $lines = [['account_id' => $cash->id, 'debit' => (float) $payment->amount, 'credit' => 0]];
            if ($allocated > 0) {
                $lines[] = ['account_id' => $receivable->id, 'debit' => 0, 'credit' => $allocated];
            }
            if ($credit > 0) {
                $lines[] = ['account_id' => $advance->id, 'debit' => 0, 'credit' => $credit];
            }
            app(AccountingService::class)->createVoucher([
                'voucher_date' => $payment->paid_date->format('Y-m-d'),
                'type' => 'receipt',
                'narration' => 'Fee receipt ' . $payment->receipt_no . ' — ' . ($payment->student->name ?? ''),
            ], $lines, $request->user()->id);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function receipt(FeePayment $payment)
    {
        $payment->load(['student', 'receiver', 'allocations.invoice']);

        return view('admin.billing.receipt', compact('payment'));
    }

    public function ledger(Request $request)
    {
        $studentId = $request->input('student_id');
        $academicYearId = $this->selectedAcademicYearId($request);
        $student = $studentId ? Student::find($studentId) : null;

        $invoices = $student
            ? FeeInvoice::where('student_id', $student->id)
                ->when($academicYearId, fn ($q) => $q->where('academic_year_id', $academicYearId))
                ->with('items')
                ->orderBy('due_date')->orderBy('id')->get()
            : collect();

        $payments = $student
            ? FeePayment::where('student_id', $student->id)->with('allocations.invoice')->orderByDesc('paid_date')->orderByDesc('id')->get()
            : collect();

        return view('admin.billing.ledger', [
            'students' => $this->studentOptions(),
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
            'academicYearId' => $academicYearId,
            'student' => $student,
            'invoices' => $invoices,
            'payments' => $payments,
            'totals' => $student ? $this->fees->studentTotals((int) $student->id, $academicYearId) : null,
            'discounts' => $student && $academicYearId ? $this->fees->studentDiscounts((int) $student->id, (int) $academicYearId) : [],
        ]);
    }

    public function defaulters(Request $request)
    {
        $academicYearId = $this->selectedAcademicYearId($request);
        $rows = $academicYearId ? $this->fees->defaulters($academicYearId) : [];

        if ($request->filled('export')) {
            $csv = $this->defaultersCsv($rows);
            return response()->streamDownload(fn () => print($csv), 'fee-defaulters.csv', ['Content-Type' => 'text/csv']);
        }

        return view('admin.billing.defaulters', [
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
            'academicYearId' => $academicYearId,
            'rows' => $rows,
        ]);
    }

    private function defaultersCsv(array $rows): string
    {
        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['Student', 'Roll No', 'Class', 'Net Due', 'Paid', 'Outstanding', 'Oldest Due', 'Oldest Invoice']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['name'], $r['rollno'], $r['class'], $r['net'], $r['paid'], $r['outstanding'], $r['oldest_due_date'], $r['oldest_title']]);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);
        return $csv;
    }

    private function studentOptions()
    {
        return Student::orderBy('name')->get(['id', 'name']);
    }

    private function selectedAcademicYearId(Request $request): ?int
    {
        if ($request->filled('academic_year_id')) {
            return (int) $request->academic_year_id;
        }
        $active = AcademicYear::where('status', 1)
            ->where('start_date', '<=', now()->format('Y-m-d'))
            ->where('end_date', '>=', now()->format('Y-m-d'))
            ->orderByDesc('end_date')
            ->value('id');
        return $active ? (int) $active : AcademicYear::orderByDesc('id')->value('id');
    }
}
