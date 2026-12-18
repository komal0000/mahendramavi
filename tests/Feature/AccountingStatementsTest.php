<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\FixedAsset;
use App\Models\Party;
use App\Models\User;
use App\Models\Voucher;
use App\Services\AccountingService;
use App\Services\FeeService;
use App\Services\FinancialStatementsService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountingStatementsTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;
    private AccountingService $accounting;
    private FinancialStatementsService $statements;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.accounting' => true, 'app.accounting_fiscal_year' => 'nepali', 'app.billing' => true]);
        $this->admin = User::firstOrCreate(
            ['email' => 'stmt-admin@admin.com'],
            ['name' => 'Stmt Admin', 'password' => Hash::make('admin'), 'role' => 1]
        );
        $this->actingAs($this->admin);
        $this->accounting = app(AccountingService::class);
        $this->statements = app(FinancialStatementsService::class);
    }

    private function acc(string $code): Account
    {
        return Account::where('code', $code)->firstOrFail();
    }

    private function postEntry(string $date, array $lines, string $type = 'general', ?Party $party = null, string $narration = ''): Voucher
    {
        return $this->accounting->createVoucher([
            'voucher_date' => $date,
            'type' => $type,
            'party_id' => $party?->id,
            'narration' => $narration,
        ], $lines, $this->admin->id);
    }

    private function seedActivity(): array
    {
        $party = Party::create([
            'name' => 'Tax Vendor', 'type' => 'vendor', 'pan_no' => '123456789', 'vat_no' => '123456789', 'active' => true,
        ]);

        // Income: tuition 50,000 in cash (Aug 2026, FY 2083/84)
        $this->postEntry('2026-08-05', [
            ['account_id' => $this->acc('1001')->id, 'debit' => 50000, 'credit' => 0],
            ['account_id' => $this->acc('4101')->id, 'debit' => 0, 'credit' => 50000],
        ], 'receipt', null, 'Tuition collected');

        // Salary expense 20,000
        $this->postEntry('2026-08-06', [
            ['account_id' => $this->acc('5101')->id, 'debit' => 20000, 'credit' => 0],
            ['account_id' => $this->acc('1001')->id, 'debit' => 0, 'credit' => 20000],
        ], 'payment', null, 'Salary paid');

        // Rent with 1.5% TDS on 100,000
        $this->postEntry('2026-08-07', [
            ['account_id' => $this->acc('5201')->id, 'debit' => 100000, 'credit' => 0],
            ['account_id' => $this->acc('1001')->id, 'debit' => 0, 'credit' => 98500],
            ['account_id' => $this->acc('2321')->id, 'debit' => 0, 'credit' => 1500],
        ], 'payment', $party, 'Office rent with TDS');

        // Sales with 13% VAT
        $this->postEntry('2026-08-08', [
            ['account_id' => $this->acc('1001')->id, 'debit' => 113000, 'credit' => 0],
            ['account_id' => $this->acc('4103')->id, 'debit' => 0, 'credit' => 100000],
            ['account_id' => $this->acc('2311')->id, 'debit' => 0, 'credit' => 13000],
        ], 'sales', $party, 'Transport sales with VAT');

        // Purchase with 13% input VAT
        $this->postEntry('2026-08-09', [
            ['account_id' => $this->acc('5401')->id, 'debit' => 10000, 'credit' => 0],
            ['account_id' => $this->acc('2312')->id, 'debit' => 1300, 'credit' => 0],
            ['account_id' => $this->acc('1001')->id, 'debit' => 0, 'credit' => 11300],
        ], 'purchase', $party, 'Stationery purchase with VAT');

        return [$party];
    }

    public function test_income_expenditure_balance_sheet_and_receipts_payments(): void
    {
        [$party] = $this->seedActivity();

        $ie = $this->statements->incomeExpenditure('2083/84');
        // Income: tuition 50,000 + transport 100,000 = 150,000
        // Expenses: salary 20,000 + rent 100,000 + stationery 10,000 = 130,000
        $this->assertSame(150000.0, $ie['total_income']);
        $this->assertSame(130000.0, $ie['total_expense']);
        $this->assertSame(20000.0, $ie['surplus']);

        $bs = $this->statements->balanceSheet('2026-12-31');
        $this->assertTrue($bs['balanced']);
        // Cash: 50,000 -20,000 -98,500 +113,000 -11,300 = 33,200; VAT input is an asset +1,300
        $this->assertSame(34500.0, $bs['assets_total']);
        $this->assertSame(14500.0, $bs['liabilities_total']); // VAT payable 13,000 + TDS 1,500

        $rp = $this->statements->receiptsAndPayments('2083/84');
        $this->assertSame(163000.0, $rp['total_receipts']);
        $this->assertSame(129800.0, $rp['total_payments']);
        $this->assertSame(33200.0, $rp['closing']);

        $this->get(route('admin.accounting.statements.income-expenditure', ['fiscal_year' => '2083/84']))
            ->assertOk()->assertSee('150,000.00')->assertSee('Surplus');
        $this->get(route('admin.accounting.statements.balance-sheet', ['as_of' => '2026-12-31']))
            ->assertOk()->assertSee('34,500.00');
    }

    public function test_vat_and_tds_reports(): void
    {
        [$party] = $this->seedActivity();

        $vat = $this->statements->vatReport('2026-08-01', '2026-08-31');
        $this->assertSame(13000.0, $vat['output_vat']);
        $this->assertSame(1300.0, $vat['input_vat']);
        $this->assertSame(11700.0, $vat['net_payable']);
        $this->assertCount(2, $vat['books']);

        $tds = $this->statements->tdsReport('2026-08-01', '2026-08-31');
        $this->assertSame(1500.0, $tds['total_tds']);
        $this->assertSame(1.5, $tds['rows'][0]['rate']);
        $this->assertSame('123456789', $tds['rows'][0]['pan_no']);

        $this->get(route('admin.accounting.statements.tax', ['from' => '2026-08-01', 'to' => '2026-08-31']))
            ->assertOk()->assertSee('11,700.00')->assertSee('Tax Vendor');
    }

    public function test_day_book_party_statement_and_goswara(): void
    {
        [$party] = $this->seedActivity();

        $dayBook = $this->statements->dayBook('2026-08-01', '2026-08-31');
        $this->assertSame(13, count($dayBook)); // 2 + 2 + 3 + 3 + 3 lines

        $this->get(route('admin.accounting.statements.day-book', ['from' => '2026-08-01', 'to' => '2026-08-31']))
            ->assertOk()->assertSee('Tuition collected');
    }

    public function test_goswara_and_party_statement(): void
    {
        [$party] = $this->seedActivity();

        // A billing fee receipt on 2026-08-05 (supports Section A of Goswara)
        $student = new \App\Models\Student();
        $student->name = 'Goswara Student';
        $student->gaurdian_name = 'G';
        $student->save();
        DB::table('fee_payments')->insert([
            'student_id' => $student->id, 'receipt_no' => 'BILL-000001', 'amount' => 5000,
            'paid_date' => '2026-08-05', 'method' => 'cash', 'created_at' => now(), 'updated_at' => now(),
        ]);

        $goswara = $this->statements->goswara('2026-08-05');
        $this->assertSame(5000.0, $goswara['fee_total']);
        $this->assertSame(50000.0, $goswara['income_total']); // tuition voucher that day
        $this->assertSame(0.0, $goswara['expense_total']);
        $this->assertGreaterThanOrEqual(1, $goswara['register_no']);

        $statement = $this->statements->partyStatement($party, '2026-08-01', '2026-08-31');
        $this->assertSame(3, $statement['count']);
        $this->assertSame(224300.0, $statement['total']); // 100,000 + 113,000 + 11,300

        $this->get(route('admin.accounting.statements.goswara', ['date' => '2026-08-05']))
            ->assertOk()->assertSee('Goswara Student')->assertSee('BILL-000001');
    }

    public function test_voucher_reversal(): void
    {
        $voucher = $this->postEntry('2026-08-10', [
            ['account_id' => $this->acc('5401')->id, 'debit' => 2000, 'credit' => 0],
            ['account_id' => $this->acc('1001')->id, 'debit' => 0, 'credit' => 2000],
        ], 'payment', null, 'Stationery');

        $reversal = $this->accounting->reverseVoucher($voucher, '2026-08-15', $this->admin->id);
        $this->assertStringContainsString('Reversal of', $reversal->narration);
        $this->assertSame($voucher->id, (int) $reversal->reversal_of_id);

        $this->expectException(\InvalidArgumentException::class);
        $this->accounting->reverseVoucher($voucher, '2026-08-16', $this->admin->id);
    }

    public function test_fiscal_year_closing_locks_and_carries_forward(): void
    {
        $this->seedActivity();

        $result = $this->accounting->closeFiscalYear('2083/84', $this->admin->id);
        $this->assertSame(20000.0, $result['surplus']);
        $this->assertNotNull($result['closing_voucher_no']);

        // Surplus now sits in Accumulated Fund; nominal accounts net zero for the FY
        $fund = $this->acc('2902');
        $this->assertSame(20000.0, round($this->accounting->accountBalance($fund, '2026-12-31'), 2));
        $ie = $this->statements->incomeExpenditure('2083/84');
        $this->assertSame(0.0, $ie['surplus']);

        // Cash opening carried forward = FY-end cash balance 33,200
        $cash = $this->acc('1001')->fresh();
        $this->assertSame(33200.0, (float) $cash->opening_balance);
        $this->assertSame('debit', $cash->opening_type);

        // Locked: posting into the closed FY is rejected
        $this->expectException(\InvalidArgumentException::class);
        $this->postEntry('2026-08-20', [
            ['account_id' => $this->acc('5401')->id, 'debit' => 100, 'credit' => 0],
            ['account_id' => $this->acc('1001')->id, 'debit' => 0, 'credit' => 100],
        ]);
    }

    public function test_fixed_asset_depreciation(): void
    {
        $asset = FixedAsset::create([
            'name' => 'School Bus', 'purchase_date' => '2026-08-01',
            'cost' => 1200000, 'salvage_value' => 0, 'life_years' => 5,
        ]);

        $this->assertSame(20000.0, $asset->monthlyDepreciation());
        $this->assertSame(240000.0, $asset->accumulatedDepreciation('2027-08-01'));
        $this->assertSame(960000.0, $asset->bookValue('2027-08-01'));

        $this->get(route('admin.accounting.assets', ['as_of' => '2027-08-01']))
            ->assertOk()->assertSee('School Bus')->assertSee('960,000.00');
    }

    public function test_fee_payment_auto_posts_to_accounts(): void
    {
        $level = new \App\Models\Level();
        $level->title = 'AutoPost Grade';
        $level->save();
        $ay = new AcademicYearStub();
        $ayId = $ay->id;

        $structure = \App\Models\FeeStructure::create([
            'level_id' => $level->id, 'academic_year_id' => $ayId, 'name' => 'Std',
            'tuition_amount' => 3000, 'tuition_frequency' => 'monthly', 'active' => true,
        ]);
        $student = new \App\Models\Student();
        $student->name = 'Auto Post Kid';
        $student->gaurdian_name = 'G';
        $student->save();
        $reg = new \App\Models\StudentRegistration();
        $reg->student_id = $student->id;
        $reg->academic_year_id = $ayId;
        $reg->level_id = $level->id;
        $reg->rollno = '1';
        $reg->save();

        app(FeeService::class)->generateForAcademicYear($ayId);

        $this->post(route('admin.billing.payments.store'), [
            'student_id' => $student->id,
            'amount' => 4000,
            'paid_date' => '2026-08-10',
            'method' => 'cash',
        ])->assertRedirect();

        $voucher = Voucher::where('narration', 'like', 'Fee receipt%')->latest('id')->firstOrFail();
        $this->assertEqualsWithDelta(4000, (float) $voucher->total_amount, 0.01);
        $receivableLine = $voucher->lines->firstWhere('account_id', $this->acc('1102')->id);
        $this->assertNotNull($receivableLine);
        $this->assertEqualsWithDelta(4000, (float) $receivableLine->credit, 0.01); // 3000 Aug + 1000 Sep allocated FIFO
    }
}

class AcademicYearStub
{
    public int $id;

    public function __construct()
    {
        $ay = new \App\Models\AcademicYear();
        $ay->title = 'AutoPost AY';
        $ay->start_date = '2026-08-01';
        $ay->end_date = '2026-10-31';
        $ay->status = 0;
        $ay->save();
        $this->id = $ay->id;
    }
}
