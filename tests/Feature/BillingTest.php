<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\DiscountScheme;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\Level;
use App\Models\Student;
use App\Models\StudentDiscount;
use App\Models\User;
use App\Services\FeeService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;
    private AcademicYear $ay;
    private Level $level;
    private Student $studentA;
    private Student $studentB;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.billing' => true, 'app.school' => true]);

        $this->admin = User::firstOrCreate(
            ['email' => 'billing-admin@admin.com'],
            ['name' => 'Billing Admin', 'password' => Hash::make('admin'), 'role' => 1]
        );

        $this->ay = new AcademicYear();
        $this->ay->title = 'Bill AY Jan-Mar 2026';
        $this->ay->start_date = '2026-01-01';
        $this->ay->end_date = '2026-03-31';
        $this->ay->status = 0;
        $this->ay->save();

        $this->level = new Level();
        $this->level->title = 'Grade Bill';
        $this->level->save();

        $this->studentA = $this->makeStudent('Fee Student A');
        $this->studentB = $this->makeStudent('Fee Student B');
        $this->register($this->studentA, 1);
        $this->register($this->studentB, 2);
    }

    private function makeStudent(string $name): Student
    {
        $s = new Student();
        $s->name = $name;
        $s->gaurdian_name = 'Guardian';
        $s->save();
        return $s;
    }

    private function register(Student $student, string $rollno): void
    {
        $reg = new \App\Models\StudentRegistration();
        $reg->student_id = $student->id;
        $reg->academic_year_id = $this->ay->id;
        $reg->level_id = $this->level->id;
        $reg->section_id = null;
        $reg->rollno = $rollno;
        $reg->save();
    }

    private function createStructure(): void
    {
        $this->actingAs($this->admin);
        $this->post(route('admin.billing.structures.add'), [
            'level_id' => $this->level->id,
            'academic_year_id' => $this->ay->id,
            'name' => 'Standard',
            'tuition_amount' => 3000,
            'tuition_frequency' => 'monthly',
            'active' => 1,
            'heads' => [
                ['name' => 'Admission Fee', 'amount' => 5000, 'frequency' => 'one_time'],
                ['name' => 'Transport', 'amount' => 1000, 'frequency' => 'monthly'],
                ['name' => 'Exam Fee', 'amount' => 500, 'frequency' => 'term'],
            ],
        ])->assertRedirect(route('admin.billing.structures'));

        $this->assertDatabaseHas('fee_structures', ['level_id' => $this->level->id, 'tuition_amount' => 3000]);
        $this->assertDatabaseHas('fee_structure_heads', ['name' => 'Transport', 'frequency' => 'monthly']);
    }

    public function test_generate_creates_monthly_term_and_one_time_invoices_idempotently(): void
    {
        $this->createStructure();

        $this->actingAs($this->admin);
        $this->post(route('admin.billing.generate'), [
            'academic_year_id' => $this->ay->id,
        ])->assertRedirect();

        // Per student: 3 tuition + 3 transport + 3 exam(term) + 1 admission = 10
        $this->assertSame(20, FeeInvoice::where('academic_year_id', $this->ay->id)->count());
        $totals = app(FeeService::class)->studentTotals($this->studentA->id, $this->ay->id);
        $this->assertSame(18500.0, $totals['net']); // 9000+3000+1500+5000
        $this->assertSame(18500.0, $totals['outstanding']);

        // Re-run is a no-op
        $this->post(route('admin.billing.generate'), [
            'academic_year_id' => $this->ay->id,
        ])->assertRedirect();
        $this->assertSame(20, FeeInvoice::where('academic_year_id', $this->ay->id)->count());
    }

    public function test_discount_schemes_apply_to_generated_invoices(): void
    {
        $this->createStructure();

        $sibling = DiscountScheme::create([
            'name' => 'Sibling 10%', 'category' => 'sibling', 'type' => 'percent', 'value' => 10, 'applies_to' => 'all', 'active' => true,
        ]);
        $merit = DiscountScheme::create([
            'name' => 'Merit 50% Tuition', 'category' => 'merit', 'type' => 'percent', 'value' => 50, 'applies_to' => 'tuition', 'active' => true,
        ]);

        $this->actingAs($this->admin);
        $this->post(route('admin.billing.discounts.save'), [
            'student_id' => $this->studentA->id,
            'academic_year_id' => $this->ay->id,
            'scheme_ids' => [$sibling->id],
        ])->assertRedirect();
        $this->post(route('admin.billing.discounts.save'), [
            'student_id' => $this->studentB->id,
            'academic_year_id' => $this->ay->id,
            'scheme_ids' => [$merit->id],
        ])->assertRedirect();

        $this->post(route('admin.billing.generate'), ['academic_year_id' => $this->ay->id])->assertRedirect();

        $service = app(FeeService::class);
        // A: 10% off everything -> 18500 - 1850 = 16650
        $this->assertSame(1850.0, $service->studentTotals($this->studentA->id, $this->ay->id)['discount']);
        $this->assertSame(16650.0, $service->studentTotals($this->studentA->id, $this->ay->id)['net']);
        // B: 50% off tuition only -> 9000*0.5 = 4500 discount
        $this->assertSame(4500.0, $service->studentTotals($this->studentB->id, $this->ay->id)['discount']);
        $this->assertSame(14000.0, $service->studentTotals($this->studentB->id, $this->ay->id)['net']);
    }

    public function test_fifo_payment_allocation_overpay_credit_and_defaulters(): void
    {
        $this->createStructure();
        $this->actingAs($this->admin);
        $this->post(route('admin.billing.generate'), ['academic_year_id' => $this->ay->id])->assertRedirect();

        $service = app(FeeService::class);

        // Pay exactly the first tuition invoice (oldest due, lowest id for 2026-01-01 dues is created first)
        $firstTuition = FeeInvoice::where('student_id', $this->studentA->id)
            ->where('title', 'like', 'Tuition%')
            ->orderBy('due_date')->orderBy('id')->firstOrFail();

        $this->post(route('admin.billing.payments.store'), [
            'student_id' => $this->studentA->id,
            'amount' => 3000,
            'paid_date' => '2026-01-05',
            'method' => 'cash',
        ])->assertRedirect();

        $firstTuition->refresh();
        $this->assertSame('paid', $firstTuition->status);
        $this->assertSame(3000.0, (float) $firstTuition->paid_amount);

        // Overpay the rest by 500 -> becomes advance credit
        $remaining = $service->studentTotals($this->studentA->id, $this->ay->id)['outstanding'];
        $this->post(route('admin.billing.payments.store'), [
            'student_id' => $this->studentA->id,
            'amount' => $remaining + 500,
            'paid_date' => '2026-01-06',
            'method' => 'esewa',
            'reference_no' => 'TXN123',
        ])->assertRedirect();

        $totals = $service->studentTotals($this->studentA->id, $this->ay->id);
        $this->assertSame(0.0, $totals['outstanding']);
        $this->assertSame(500.0, $totals['credit']);

        // Receipt exists for the overpayment with allocations + credit
        $payment = FeePayment::where('reference_no', 'TXN123')->firstOrFail();
        $this->assertNotNull($payment->receipt_no);
        $this->get(route('admin.billing.receipt', $payment))->assertOk()->assertSee($payment->receipt_no);

        // Defaulters: B outstanding, A settled
        $defaulters = $service->defaulters($this->ay->id);
        $ids = array_column($defaulters, 'student_id');
        $this->assertContains($this->studentB->id, $ids);
        $this->assertNotContains($this->studentA->id, $ids);

        $this->get(route('admin.billing.defaulters', ['academic_year_id' => $this->ay->id]))
            ->assertOk()->assertSee('Fee Student B')->assertDontSee('Fee Student A');
    }

    public function test_duplicate_fee_structure_for_same_grade_and_year_is_rejected(): void
    {
        $this->createStructure();

        $this->actingAs($this->admin);
        $this->post(route('admin.billing.structures.add'), [
            'level_id' => $this->level->id,
            'academic_year_id' => $this->ay->id,
            'name' => 'Duplicate',
            'tuition_amount' => 1000,
            'tuition_frequency' => 'monthly',
        ])->assertSessionHasErrors('level_id');
    }

    public function test_billing_flag_off_disables_module_and_dashboard_icons(): void
    {
        $this->actingAs($this->admin);
        $this->get(route('admin.dashboard.index'))->assertOk()->assertSee('Billing Dashboard');

        config(['app.billing' => false]);

        $this->get(route('admin.billing.index'))->assertNotFound();
        $this->get(route('admin.billing.structures'))->assertNotFound();
        $this->get(route('admin.dashboard.index'))->assertOk()->assertDontSee('Billing Dashboard');
    }
}
