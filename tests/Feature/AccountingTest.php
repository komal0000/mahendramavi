<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\AccountingDocument;
use App\Models\Party;
use App\Models\User;
use App\Models\Voucher;
use App\Services\AccountingService;
use App\Services\FiscalYearService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class AccountingTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.accounting' => true, 'app.accounting_fiscal_year' => 'nepali']);
        $this->admin = User::firstOrCreate(
            ['email' => 'acc-admin@admin.com'],
            ['name' => 'Accounts Admin', 'password' => Hash::make('admin'), 'role' => 1]
        );
        $this->actingAs($this->admin);
    }

    private function accountByCode(string $code): Account
    {
        return Account::where('code', $code)->firstOrFail();
    }

    private function postVoucher(array $overrides = []): \Illuminate\Testing\TestResponse
    {
        $cash = $this->accountByCode('1001');
        $rent = $this->accountByCode('5201');

        return $this->post(route('admin.accounting.vouchers.add'), array_merge([
            'voucher_date' => '2026-08-10',
            'type' => 'payment',
            'narration' => 'Office rent',
            'lines' => [
                ['account_id' => $rent->id, 'debit' => 10000, 'credit' => ''],
                ['account_id' => $cash->id, 'debit' => '', 'credit' => 10000],
            ],
        ], $overrides));
    }

    public function test_seeded_chart_of_accounts_covers_four_types(): void
    {
        foreach (['asset', 'liability', 'income', 'expense'] as $type) {
            $this->assertTrue(Account::where('type', $type)->where('is_system', true)->exists(), $type);
        }
        $this->assertTrue(Account::where('code', '1001')->exists()); // Cash
        $this->assertTrue(Account::where('code', '4101')->exists()); // Tuition income
    }

    public function test_balanced_voucher_gets_continuous_nepali_fiscal_year_number(): void
    {
        $party = Party::create(['name' => 'Landlord Party', 'type' => 'vendor', 'active' => true]);

        $this->postVoucher(['party_id' => $party->id])
            ->assertRedirect();

        $voucher = Voucher::firstOrFail();
        // 2026-08-10 is after Shrawan 1, 2083 BS -> FY 2083/84
        $this->assertSame('2083/84/VCH/0001', $voucher->voucher_no);
        $this->assertSame('2083/84', $voucher->fiscal_year);
        $this->assertSame($party->id, (int) $voucher->party_id);
        $this->assertSame(2, $voucher->lines()->count());

        $this->postVoucher(['voucher_date' => '2026-08-11'])
            ->assertRedirect();
        $this->assertTrue(Voucher::where('voucher_no', '2083/84/VCH/0002')->exists());

        $this->get(route('admin.accounting.vouchers.show', $voucher))
            ->assertOk()->assertSee('2083/84/VCH/0001')->assertSee('Landlord Party');
    }

    public function test_unbalanced_voucher_is_rejected_and_creates_nothing(): void
    {
        $this->postVoucher([
            'lines' => [
                ['account_id' => $this->accountByCode('5201')->id, 'debit' => 5000, 'credit' => ''],
                ['account_id' => $this->accountByCode('1001')->id, 'debit' => '', 'credit' => 4000],
            ],
        ])->assertSessionHasErrors('lines');

        $this->assertSame(0, Voucher::count());
    }

    public function test_trial_balance_balances_and_ledger_running_balance(): void
    {
        $this->postVoucher()->assertRedirect();
        $this->postVoucher(['voucher_date' => '2026-08-12'])->assertRedirect();

        $service = app(AccountingService::class);

        $trial = $service->trialBalance('2026-12-31');
        $this->assertTrue($trial['balanced']);
        $this->assertSame(20000.0, $trial['total_debit']);
        $this->assertSame(20000.0, $trial['total_credit']);

        $this->get(route('admin.accounting.trial-balance', ['as_of' => '2026-12-31']))
            ->assertOk()->assertSee('20,000.00');

        $cash = $this->accountByCode('1001');
        $ledger = $service->ledger($cash, '2026-08-01', '2026-08-31');
        $this->assertSame(0.0, $ledger['opening']);
        $this->assertSame(-20000.0, $ledger['closing']); // asset account paid out

        $this->get(route('admin.accounting.ledger', [
            'account_id' => $cash->id, 'from' => '2026-08-01', 'to' => '2026-08-31',
        ]))->assertOk()->assertSee('2083/84/VCH/0001');
    }

    public function test_fiscal_year_modes_np_and_indian(): void
    {
        config(['app.accounting_fiscal_year' => 'nepali']);
        $np = FiscalYearService::forDate(Carbon::parse('2026-08-10'));
        $this->assertSame('2083/84', $np['label']);
        $npBefore = FiscalYearService::forDate(Carbon::parse('2026-02-10'));
        $this->assertSame('2082/83', $npBefore['label']);

        config(['app.accounting_fiscal_year' => 'indian']);
        $this->assertSame('2026/27', FiscalYearService::forDate(Carbon::parse('2026-08-10'))['label']);
        $this->assertSame('2025/26', FiscalYearService::forDate(Carbon::parse('2026-02-10'))['label']);

        // Voucher numbering follows the env-selected calendar
        $this->postVoucher(['voucher_date' => '2026-05-10'])
            ->assertRedirect();
        $this->assertTrue(Voucher::where('voucher_no', '2026/27/VCH/0001')->exists());
    }

    public function test_document_vault_stores_zip_privately_and_limits_size(): void
    {
        Storage::fake('documents_private');

        $zipPath = tempnam(sys_get_temp_dir(), 'vault') . '.zip';
        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('receipts/jan.txt', 'january receipts');
        $zip->addFromString('receipts/feb.txt', 'february receipts');
        $zip->close();

        $file = new UploadedFile($zipPath, 'receipts.zip', 'application/zip', null, true);

        $this->post(route('admin.documents.store'), [
            'title' => 'Jan-Feb Receipts',
            'category' => 'finance',
            'file' => $file,
            'thumbnail' => UploadedFile::fake()->image('thumb.jpg', 80, 80),
        ])->assertRedirect(route('admin.documents.index', ['category' => 'finance']));

        $doc = AccountingDocument::firstOrFail();
        $this->assertSame('receipts.zip', $doc->original_name);
        $this->assertCount(2, $doc->zip_entries);
        Storage::disk('documents_private')->assertExists($doc->stored_path);

        // Client-generated thumbnail stored privately and downloadable
        $this->assertNotNull($doc->thumbnail_path);
        Storage::disk('documents_private')->assertExists($doc->thumbnail_path);
        $this->get(route('admin.documents.thumbnail', $doc))->assertOk();

        $this->get(route('admin.documents.download', $doc))->assertOk();

        // Multiple files at once: each ZIP becomes its own document
        $zip2Path = tempnam(sys_get_temp_dir(), 'vault2') . '.zip';
        $zip2 = new ZipArchive();
        $zip2->open($zip2Path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip2->addFromString('notes.txt', 'notes');
        $zip2->close();

        $this->post(route('admin.documents.store'), [
            'category' => 'academic',
            'files' => [
                new UploadedFile($zipPath, 'first.zip', 'application/zip', null, true),
                new UploadedFile($zip2Path, 'second.zip', 'application/zip', null, true),
            ],
        ])->assertRedirect(route('admin.documents.index', ['category' => 'academic']));

        $this->assertSame('academic', AccountingDocument::where('original_name', 'second.zip')->firstOrFail()->category);
        $this->assertTrue(AccountingDocument::where('original_name', 'first.zip')->exists());
        @unlink($zip2Path);

        // A non-ZIP file posted directly (bypassing browser zipping) is rejected
        $this->post(route('admin.documents.store'), [
            'title' => 'Direct PDF',
            'file' => UploadedFile::fake()->create('direct.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('file');

        // Over the 3 MB limit is rejected
        $big = UploadedFile::fake()->create('big.zip', 3073);
        $this->post(route('admin.documents.store'), [
            'title' => 'Too Big',
            'file' => $big,
        ])->assertSessionHasErrors('file');

        @unlink($zipPath);
    }

    public function test_accounting_flag_off_disables_module(): void
    {
        config(['app.accounting' => false]);

        $this->get(route('admin.accounting.index'))->assertNotFound();
        $this->get(route('admin.accounting.vouchers'))->assertNotFound();
        $this->get(route('admin.documents.index'))->assertNotFound();
        $this->get(route('admin.dashboard.index'))->assertOk()->assertDontSee('Trial Balance');
    }
}
