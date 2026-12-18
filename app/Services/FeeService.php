<?php

namespace App\Services;

use App\Models\FeeAllocation;
use App\Models\FeeInvoice;
use App\Models\FeeInvoiceItem;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\StudentDiscount;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Billing engine: invoice generation from grade fee structures (custom
 * heads), discount-scheme application, and FIFO payment allocation with
 * advance credit for overpayments.
 */
class FeeService
{
    /** @return array<int,array{key:string,title:string,start:string,end:string,due:string}> */
    public function periodsFor(string $frequency, Carbon $start, Carbon $end): array
    {
        if ($frequency === 'annual' || $frequency === 'one_time') {
            return [[
                'key' => 'annual',
                'title' => 'Annual',
                'start' => $start->format('Y-m-d'),
                'end' => $end->format('Y-m-d'),
                'due' => $start->format('Y-m-d'),
            ]];
        }

        $months = [];
        $cursor = $start->copy()->startOfMonth();
        $last = $end->copy()->startOfMonth();
        while ($cursor->lte($last)) {
            $months[] = $cursor->copy();
            $cursor->addMonth();
        }
        if (!$months) {
            $months = [$start->copy()->startOfMonth()];
        }

        if ($frequency === 'monthly') {
            return array_map(fn (Carbon $m) => [
                'key' => $m->format('Y-m'),
                'title' => $m->format('F Y'),
                'start' => $m->copy()->max($start)->format('Y-m-d'),
                'end' => $m->copy()->endOfMonth()->min($end)->format('Y-m-d'),
                'due' => $m->copy()->max($start)->format('Y-m-d'),
            ], $months);
        }

        // term: split the AY months into 3 near-equal buckets
        $buckets = [];
        $per = (int) ceil(count($months) / 3);
        foreach (array_chunk($months, $per) as $i => $chunk) {
            $first = $chunk[0];
            $lastM = end($chunk);
            $buckets[] = [
                'key' => 'term-' . ($i + 1),
                'title' => 'Term ' . ($i + 1),
                'start' => $first->copy()->max($start)->format('Y-m-d'),
                'end' => $lastM->copy()->endOfMonth()->min($end)->format('Y-m-d'),
                'due' => $first->copy()->max($start)->format('Y-m-d'),
            ];
        }
        return $buckets;
    }

    /**
     * Generate all invoices for one student's registration. Idempotent:
     * existing (student, AY, period_key, title) invoices are skipped.
     * Returns number of invoices created.
     */
    public function generateForStudent(int $studentId, int $academicYearId, int $levelId, FeeStructure $structure): int
    {
        $ay = DB::table('academic_years')->where('id', $academicYearId)->first();
        if (!$ay) {
            return 0;
        }
        $start = Carbon::parse($ay->start_date);
        $end = Carbon::parse($ay->end_date);
        $discounts = $this->studentDiscounts($studentId, $academicYearId);
        $created = 0;

        $makeInvoice = function (string $title, array $period, array $lines) use ($studentId, $academicYearId, $levelId, $structure, $discounts, &$created) {
            $gross = array_sum(array_column($lines, 'amount'));
            if ($gross <= 0) {
                return;
            }
            $invoice = FeeInvoice::firstOrCreate(
                [
                    'student_id' => $studentId,
                    'academic_year_id' => $academicYearId,
                    'period_key' => $period['key'],
                    'title' => $title,
                ],
                [
                    'level_id' => $levelId,
                    'fee_structure_id' => $structure->id,
                    'period_start' => $period['start'],
                    'period_end' => $period['end'],
                    'due_date' => $period['due'],
                ]
            );
            if (!$invoice->wasRecentlyCreated) {
                return;
            }
            $items = $this->applyDiscounts($lines, $discounts);
            $discountTotal = 0;
            foreach ($items as $item) {
                FeeInvoiceItem::create($item + ['fee_invoice_id' => $invoice->id]);
                $discountTotal += $item['discount_amount'];
            }
            $invoice->gross_amount = round($gross, 2);
            $invoice->discount_amount = round($discountTotal, 2);
            $invoice->net_amount = round($gross - $discountTotal, 2);
            $invoice->save();
            $created++;
        };

        // Tuition invoices (frequency chosen per grade structure)
        if ((float) $structure->tuition_amount > 0) {
            foreach ($this->periodsFor($structure->tuition_frequency, $start, $end) as $period) {
                $makeInvoice("Tuition – {$period['title']}", $period, [
                    ['head_name' => 'Tuition Fee', 'kind' => 'tuition', 'amount' => (float) $structure->tuition_amount],
                ]);
            }
        }

        // Custom heads grouped by frequency
        $headsByFreq = $structure->heads->groupBy('frequency');
        foreach ($headsByFreq as $freq => $heads) {
            $lines = $heads->map(fn ($h) => ['head_name' => $h->name, 'kind' => 'custom', 'amount' => (float) $h->amount])->all();
            if ($freq === 'one_time' || $freq === 'annual') {
                $period = $this->periodsFor('annual', $start, $end)[0];
                $makeInvoice('Admission & Annual Charges', $period, $lines);
            } else {
                foreach ($this->periodsFor($freq, $start, $end) as $period) {
                    $makeInvoice("{$heads->first()->name} – {$period['title']}", $period, $lines);
                }
            }
        }

        // Spend any advance credit on the new dues (oldest first)
        $this->applyCredit($studentId);

        return $created;
    }

    public function generateForAcademicYear(int $academicYearId, ?int $levelId = null): int
    {
        $query = DB::table('student_registrations')->where('academic_year_id', $academicYearId);
        if ($levelId) {
            $query->where('level_id', $levelId);
        }
        $created = 0;
        foreach ($query->get(['student_id', 'level_id']) as $reg) {
            $structure = FeeStructure::where('academic_year_id', $academicYearId)
                ->where('level_id', $reg->level_id)
                ->where('active', true)
                ->with('heads')
                ->first();
            if (!$structure) {
                continue;
            }
            $created += $this->generateForStudent((int) $reg->student_id, $academicYearId, (int) $reg->level_id, $structure);
        }
        return $created;
    }

    /** @return StudentDiscount[] with scheme loaded */
    public function studentDiscounts(int $studentId, int $academicYearId): array
    {
        return StudentDiscount::where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->with('scheme')
            ->get()
            ->filter(fn ($d) => $d->scheme && $d->scheme->active)
            ->values()
            ->all();
    }

    /**
     * Apply schemes sequentially to line items. Percent discounts take a
     * share of each applicable line's remaining net; fixed discounts are
     * spread over applicable remaining lines. Totals never exceed gross.
     *
     * @param  array<int,array{head_name:string,kind:string,amount:float}>  $lines
     * @param  StudentDiscount[]  $discounts
     * @return array<int,array{head_name:string,kind:string,amount:float,discount_amount:float,net_amount:float}>
     */
    public function applyDiscounts(array $lines, array $discounts): array
    {
        $items = array_map(fn ($l) => [
            'head_name' => $l['head_name'],
            'kind' => $l['kind'],
            'amount' => round((float) $l['amount'], 2),
            'discount_amount' => 0.0,
            'net_amount' => round((float) $l['amount'], 2),
        ], $lines);

        foreach ($discounts as $studentDiscount) {
            $scheme = $studentDiscount->scheme;
            $value = $studentDiscount->effectiveValue();
            $applicable = [];
            foreach ($items as $i => $item) {
                if ($item['net_amount'] > 0 && ($scheme->applies_to === 'all' || $item['kind'] === 'tuition')) {
                    $applicable[] = $i;
                }
            }
            if (!$applicable || $value <= 0) {
                continue;
            }
            if ($scheme->type === 'percent') {
                $pct = min($value, 100) / 100;
                foreach ($applicable as $i) {
                    $cut = round($items[$i]['net_amount'] * $pct, 2);
                    $items[$i]['discount_amount'] = round($items[$i]['discount_amount'] + $cut, 2);
                    $items[$i]['net_amount'] = round($items[$i]['net_amount'] - $cut, 2);
                }
            } else {
                $remainingTarget = $value;
                $applicableTotal = array_sum(array_map(fn ($i) => $items[$i]['net_amount'], $applicable));
                $totalCut = min($remainingTarget, $applicableTotal);
                foreach ($applicable as $i) {
                    if ($applicableTotal <= 0) {
                        break;
                    }
                    $cut = round($totalCut * $items[$i]['net_amount'] / $applicableTotal, 2);
                    $cut = min($cut, $items[$i]['net_amount']);
                    $items[$i]['discount_amount'] = round($items[$i]['discount_amount'] + $cut, 2);
                    $items[$i]['net_amount'] = round($items[$i]['net_amount'] - $cut, 2);
                }
            }
        }

        return $items;
    }

    /** Allocate one payment FIFO across the student's oldest unpaid invoices. Returns allocations made. */
    public function allocatePayment(FeePayment $payment): int
    {
        $remaining = $payment->unallocated();
        if ($remaining <= 0) {
            return 0;
        }
        $invoices = FeeInvoice::where('student_id', $payment->student_id)
            ->whereColumn('paid_amount', '<', 'net_amount')
            ->orderBy('due_date')->orderBy('id')
            ->get();

        $made = 0;
        foreach ($invoices as $invoice) {
            if ($remaining <= 0) {
                break;
            }
            $due = $invoice->balance();
            if ($due <= 0) {
                continue;
            }
            $amount = round(min($remaining, $due), 2);
            FeeAllocation::updateOrCreate(
                ['fee_payment_id' => $payment->id, 'fee_invoice_id' => $invoice->id],
                ['amount' => $amount]
            );
            $invoice->refreshStatus();
            $remaining = round($remaining - $amount, 2);
            $made++;
        }
        return $made;
    }

    /** Spend all unallocated payment credit, oldest payment first, oldest invoice first. */
    public function applyCredit(int $studentId): void
    {
        $payments = FeePayment::where('student_id', $studentId)->orderBy('paid_date')->orderBy('id')->get();
        foreach ($payments as $payment) {
            if ($payment->unallocated() > 0) {
                $this->allocatePayment($payment);
            }
        }
    }

    public function studentCredit(int $studentId): float
    {
        return round(FeePayment::where('student_id', $studentId)->get()->sum(fn ($p) => $p->unallocated()), 2);
    }

    /** @return array<string,mixed> totals for one student (optionally one AY) */
    public function studentTotals(int $studentId, ?int $academicYearId = null): array
    {
        $q = FeeInvoice::where('student_id', $studentId);
        if ($academicYearId) {
            $q->where('academic_year_id', $academicYearId);
        }
        $invoices = $q->get();
        $gross = (float) $invoices->sum('gross_amount');
        $discount = (float) $invoices->sum('discount_amount');
        $net = (float) $invoices->sum('net_amount');
        $paid = (float) $invoices->sum('paid_amount');
        return [
            'gross' => round($gross, 2),
            'discount' => round($discount, 2),
            'net' => round($net, 2),
            'paid' => round($paid, 2),
            'outstanding' => round($net - $paid, 2),
            'credit' => $this->studentCredit($studentId),
            'invoices_count' => $invoices->count(),
        ];
    }

    /** Grade-wise collection summary for an academic year. */
    public function gradeSummary(int $academicYearId): array
    {
        return DB::table('fee_invoices as fi')
            ->join('levels as l', 'l.id', '=', 'fi.level_id')
            ->where('fi.academic_year_id', $academicYearId)
            ->select('fi.level_id', 'l.title as level_title')
            ->selectRaw('COUNT(DISTINCT fi.student_id) as students')
            ->selectRaw('COALESCE(SUM(fi.net_amount),0) as net_total')
            ->selectRaw('COALESCE(SUM(fi.discount_amount),0) as discount_total')
            ->selectRaw('COALESCE(SUM(fi.paid_amount),0) as paid_total')
            ->selectRaw('COALESCE(SUM(fi.net_amount - fi.paid_amount),0) as outstanding_total')
            ->groupBy('fi.level_id', 'l.title')
            ->orderBy('l.title')
            ->get()
            ->map(fn ($r) => [
                'level_id' => (int) $r->level_id,
                'level_title' => $r->level_title,
                'students' => (int) $r->students,
                'net' => round((float) $r->net_total, 2),
                'discount' => round((float) $r->discount_total, 2),
                'paid' => round((float) $r->paid_total, 2),
                'outstanding' => round((float) $r->outstanding_total, 2),
            ])
            ->all();
    }

    /** Students with outstanding balance, biggest first. */
    public function defaulters(?int $academicYearId = null, int $limit = 200): array
    {
        $q = FeeInvoice::query();
        if ($academicYearId) {
            $q->where('academic_year_id', $academicYearId);
        }
        $studentIds = $q->select('student_id')
            ->selectRaw('SUM(net_amount - paid_amount) as outstanding')
            ->groupBy('student_id')
            ->havingRaw('SUM(net_amount - paid_amount) > 0')
            ->orderByDesc('outstanding')
            ->limit($limit)
            ->pluck('student_id')
            ->all();

        $students = DB::table('students')->whereIn('id', $studentIds)->get()->keyBy('id');
        $rows = [];
        foreach ($studentIds as $sid) {
            $totals = $this->studentTotals((int) $sid, $academicYearId);
            if ($totals['outstanding'] <= 0) {
                continue;
            }
            $reg = DB::table('student_registrations as sr')
                ->leftJoin('levels as l', 'l.id', '=', 'sr.level_id')
                ->leftJoin('sections as sec', 'sec.id', '=', 'sr.section_id')
                ->where('sr.student_id', $sid)
                ->when($academicYearId, fn ($qq) => $qq->where('sr.academic_year_id', $academicYearId))
                ->select('l.title as level_title', 'sec.title as section_title', 'sr.rollno')
                ->first();
            $oldest = FeeInvoice::where('student_id', $sid)
                ->when($academicYearId, fn ($qq) => $qq->where('academic_year_id', $academicYearId))
                ->whereColumn('paid_amount', '<', 'net_amount')
                ->orderBy('due_date')->first();
            $rows[] = [
                'student_id' => (int) $sid,
                'name' => $students[$sid]->name ?? ('Student #' . $sid),
                'rollno' => $reg->rollno ?? '',
                'class' => $reg ? trim($reg->level_title . ($reg->section_title ? ' — ' . $reg->section_title : '')) : '',
                'outstanding' => $totals['outstanding'],
                'paid' => $totals['paid'],
                'net' => $totals['net'],
                'oldest_due_date' => $oldest?->due_date?->format('Y-m-d'),
                'oldest_title' => $oldest?->title,
            ];
        }
        return $rows;
    }
}
