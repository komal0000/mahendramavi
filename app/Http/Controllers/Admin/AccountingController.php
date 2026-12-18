<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\FixedAsset;
use App\Models\Party;
use App\Models\Voucher;
use App\Services\AccountingService;
use App\Services\FinancialStatementsService;
use App\Services\FiscalYearService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Accounting module (env: accounting=true). Super admin only. */
class AccountingController extends Controller
{
    public function __construct(private AccountingService $accounting, private FinancialStatementsService $statements)
    {
        abort_unless(config('app.accounting'), 404);
    }

    public function index(Request $request)
    {
        $fy = $request->filled('fiscal_year')
            ? (FiscalYearService::forLabel((string) $request->fiscal_year) ?? FiscalYearService::current())
            : FiscalYearService::current();

        return view('admin.accounting.index', [
            'fy' => $fy,
            'fiscalYears' => $this->fiscalYears(),
            'totals' => $this->accounting->fiscalYearTotals($fy['label']),
            'recentVouchers' => Voucher::with(['party', 'creator'])->whereBetween('voucher_date', [$fy['start'], $fy['end']])
                ->orderByDesc('voucher_date')->orderByDesc('id')->limit(10)->get(),
        ]);
    }

    // ---------- Chart of accounts ----------

    public function accounts(Request $request)
    {
        $type = $request->input('type');
        $accounts = Account::with('parent')
            ->when(in_array($type, Account::TYPES, true), fn ($q) => $q->where('type', $type))
            ->orderBy('type')->orderBy('code')->get()
            ->map(fn ($a) => tap($a, fn ($acc) => $acc->setAttribute('balance', $this->accounting->accountBalance($acc))));

        return view('admin.accounting.accounts', [
            'accounts' => $accounts,
            'typeFilter' => $type,
        ]);
    }

    public function accountForm(Request $request, ?Account $account = null)
    {
        if ($request->getMethod() === 'POST') {
            $data = $request->validate([
                'code' => ['required', 'string', 'max:20', Rule::unique('accounts', 'code')->ignore($account?->id)],
                'name' => 'required|string|max:255',
                'type' => ['required', Rule::in(Account::TYPES)],
                'parent_id' => 'nullable|exists:accounts,id',
                'description' => 'nullable|string|max:255',
                'opening_balance' => 'nullable|numeric|min:0',
                'opening_type' => 'required|in:debit,credit',
            ]);
            $data['opening_balance'] = $data['opening_balance'] ?? 0;
            $data['active'] = $request->filled('active');

            $account ??= new Account();
            $account->fill($data)->save();

            return redirect()->route('admin.accounting.accounts')->with('message', 'Account saved.');
        }

        return view('admin.accounting.account-form', [
            'account' => $account,
            'parents' => Account::orderBy('code')->get(),
        ]);
    }

    public function deleteAccount(Account $account)
    {
        if ($account->is_system) {
            return back()->with('error', 'System accounts cannot be deleted.');
        }
        if ($account->lines()->exists()) {
            return back()->with('error', 'Account has voucher entries and cannot be deleted.');
        }
        $account->delete();
        return redirect()->route('admin.accounting.accounts')->with('message', 'Account deleted.');
    }

    // ---------- Parties ----------

    public function parties()
    {
        return view('admin.accounting.parties', [
            'parties' => Party::orderBy('name')->get(),
        ]);
    }

    public function partyForm(Request $request, ?Party $party = null)
    {
        if ($request->getMethod() === 'POST') {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'type' => ['required', Rule::in(Party::TYPES)],
                'phone' => 'nullable|string|max:30',
                'email' => 'nullable|email|max:255',
                'pan_no' => 'nullable|string|max:20',
                'vat_no' => 'nullable|string|max:25',
                'address' => 'nullable|string|max:255',
                'opening_balance' => 'nullable|numeric|min:0',
                'opening_type' => 'required|in:debit,credit',
                'notes' => 'nullable|string|max:1000',
            ]);
            $data['opening_balance'] = $data['opening_balance'] ?? 0;
            $data['active'] = $request->filled('active');

            $party ??= new Party();
            $party->fill($data)->save();

            return redirect()->route('admin.accounting.parties')->with('message', 'Party saved.');
        }

        return view('admin.accounting.party-form', compact('party'));
    }

    public function deleteParty(Party $party)
    {
        if ($party->vouchers()->exists()) {
            return back()->with('error', 'Party has vouchers and cannot be deleted. Deactivate it instead.');
        }
        $party->delete();
        return redirect()->route('admin.accounting.parties')->with('message', 'Party deleted.');
    }

    // ---------- Vouchers ----------

    public function vouchers(Request $request)
    {
        $vouchers = Voucher::with(['party', 'creator'])
            ->when($request->filled('fiscal_year'), fn ($q) => $q->where('fiscal_year', $request->fiscal_year))
            ->when($request->filled('party_id'), fn ($q) => $q->where('party_id', $request->party_id))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->orderByDesc('voucher_date')->orderByDesc('id')
            ->paginate(25);

        return view('admin.accounting.vouchers', [
            'vouchers' => $vouchers,
            'parties' => Party::where('active', true)->orderBy('name')->get(),
            'fiscalYears' => $this->fiscalYears(),
        ]);
    }

    public function voucherForm(Request $request)
    {
        if ($request->getMethod() === 'POST') {
            $data = $request->validate([
                'voucher_date' => 'required|date_format:Y-m-d',
                'type' => ['required', Rule::in(array_keys(Voucher::TYPES))],
                'party_id' => 'nullable|exists:parties,id',
                'narration' => 'nullable|string|max:500',
                'lines' => 'required|array|min:2',
                'lines.*.account_id' => 'required|exists:accounts,id',
                'lines.*.debit' => 'nullable|numeric|min:0',
                'lines.*.credit' => 'nullable|numeric|min:0',
                'lines.*.narration' => 'nullable|string|max:255',
            ]);

            $lines = collect($data['lines'])
                ->filter(fn ($l) => ((float) ($l['debit'] ?? 0) > 0) || ((float) ($l['credit'] ?? 0) > 0))
                ->values()->all();

            if (count($lines) < 2) {
                return back()->withErrors(['lines' => 'A voucher needs at least two non-zero lines.'])->withInput();
            }

            try {
                $voucher = $this->accounting->createVoucher([
                    'voucher_date' => $data['voucher_date'],
                    'type' => $data['type'],
                    'party_id' => $data['party_id'] ?? null,
                    'narration' => $data['narration'] ?? null,
                ], $lines, $request->user()->id);
            } catch (\InvalidArgumentException $e) {
                return back()->withErrors(['lines' => $e->getMessage()])->withInput();
            }

            return redirect()->route('admin.accounting.vouchers.show', $voucher)
                ->with('message', "Voucher {$voucher->voucher_no} created.");
        }

        return view('admin.accounting.voucher-form', [
            'accounts' => Account::where('active', true)->orderBy('type')->orderBy('code')->get(),
            'parties' => Party::where('active', true)->orderBy('name')->get(),
            'fiscalYear' => FiscalYearService::current(),
        ]);
    }

    public function voucherShow(Voucher $voucher)
    {
        $voucher->load(['lines.account', 'party', 'creator']);

        return view('admin.accounting.voucher-show', compact('voucher'));
    }

    // ---------- Reports ----------

    public function trialBalance(Request $request)
    {
        $fyLabel = $request->input('fiscal_year');
        $fy = $fyLabel ? FiscalYearService::forLabel((string) $fyLabel) : null;
        $asOf = $request->input('as_of');
        $result = $this->accounting->trialBalance($asOf ?: ($fy['end'] ?? null));

        return view('admin.accounting.trial-balance', [
            'result' => $result,
            'fiscalYears' => $this->fiscalYears(),
            'fy' => $fy,
            'asOf' => $asOf,
        ]);
    }

    public function ledger(Request $request)
    {
        $account = $request->filled('account_id') ? Account::find($request->account_id) : null;
        $fy = FiscalYearService::current();
        $from = $request->input('from') ?: $fy['start'];
        $to = $request->input('to') ?: $fy['end'];
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $data = $account ? $this->accounting->ledger($account, $from, $to) : null;

        return view('admin.accounting.ledger', [
            'accounts' => Account::where('active', true)->orderBy('type')->orderBy('code')->get(),
            'account' => $account,
            'from' => $from,
            'to' => $to,
            'ledger' => $data,
        ]);
    }

    // ---------- Financial statements (Nepal school format) ----------

    public function incomeExpenditure(Request $request)
    {
        $fy = $this->selectedFy($request);
        return view('admin.accounting.income-expenditure', [
            'fy' => $fy,
            'fiscalYears' => $this->fiscalYears(),
            'statement' => $this->statements->incomeExpenditure($fy['label']),
        ]);
    }

    public function balanceSheet(Request $request)
    {
        $asOf = $request->input('as_of') ?: FiscalYearService::current()['end'];
        return view('admin.accounting.balance-sheet', [
            'sheet' => $this->statements->balanceSheet($asOf),
        ]);
    }

    public function receiptsPayments(Request $request)
    {
        $fy = $this->selectedFy($request);
        return view('admin.accounting.receipts-payments', [
            'fy' => $fy,
            'fiscalYears' => $this->fiscalYears(),
            'statement' => $this->statements->receiptsAndPayments($fy['label']),
        ]);
    }

    public function dayBook(Request $request)
    {
        [$from, $to] = $this->period($request);
        return view('admin.accounting.day-book', [
            'from' => $from, 'to' => $to,
            'rows' => $this->statements->dayBook($from, $to),
        ]);
    }

    public function partyStatement(Request $request)
    {
        [$from, $to] = $this->period($request);
        $party = $request->filled('party_id') ? Party::find($request->party_id) : null;
        return view('admin.accounting.party-statement', [
            'parties' => Party::orderBy('name')->get(),
            'party' => $party,
            'from' => $from, 'to' => $to,
            'statement' => $party ? $this->statements->partyStatement($party, $from, $to) : null,
        ]);
    }

    public function taxReport(Request $request)
    {
        [$from, $to] = $this->period($request);
        return view('admin.accounting.tax-report', [
            'from' => $from, 'to' => $to,
            'vat' => $this->statements->vatReport($from, $to),
            'tds' => $this->statements->tdsReport($from, $to),
        ]);
    }

    public function goswara(Request $request)
    {
        $date = $request->input('date') ?: now()->format('Y-m-d');
        return view('admin.accounting.goswara', [
            'date' => $date,
            'goswara' => $this->statements->goswara($date),
        ]);
    }

    public function reverseVoucher(Request $request, Voucher $voucher)
    {
        $data = $request->validate(['voucher_date' => 'required|date_format:Y-m-d']);
        try {
            $reversal = $this->accounting->reverseVoucher($voucher, $data['voucher_date'], $request->user()->id);
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('admin.accounting.vouchers.show', $reversal)
            ->with('message', "Reversal voucher {$reversal->voucher_no} created for {$voucher->voucher_no}.");
    }

    public function closeFiscalYear(Request $request)
    {
        $data = $request->validate(['fiscal_year' => 'required|string|max:20']);
        try {
            $result = $this->accounting->closeFiscalYear($data['fiscal_year'], $request->user()->id);
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('admin.accounting.index', ['fiscal_year' => $data['fiscal_year']])
            ->with('message', "Fiscal year {$result['label']} closed. Surplus/deficit Rs " . number_format($result['surplus'], 2)
                . " carried to Accumulated Fund" . ($result['closing_voucher_no'] ? " via {$result['closing_voucher_no']}" : '')
                . ". {$result['accounts_carried']} account balances carried forward as openings; the year is now locked.");
    }

    // ---------- Fixed asset register ----------

    public function assets(Request $request)
    {
        $asOf = $request->input('as_of') ?: now()->format('Y-m-d');
        $assets = FixedAsset::with('account')->orderBy('purchase_date')->get()
            ->map(function ($a) use ($asOf) {
                $a->setAttribute('accumulated', $a->accumulatedDepreciation($asOf));
                $a->setAttribute('book_value', $a->bookValue($asOf));
                $a->setAttribute('monthly', $a->monthlyDepreciation());
                return $a;
            });

        return view('admin.accounting.assets', [
            'assets' => $assets,
            'asOf' => $asOf,
            'totalBook' => round((float) collect($assets)->sum('book_value'), 2),
        ]);
    }

    public function assetForm(Request $request, ?FixedAsset $asset = null)
    {
        if ($request->getMethod() === 'POST') {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'asset_code' => 'nullable|string|max:30',
                'purchase_date' => 'required|date_format:Y-m-d',
                'cost' => 'required|numeric|min:0',
                'salvage_value' => 'nullable|numeric|min:0',
                'life_years' => 'required|integer|min:1|max:50',
                'account_id' => 'nullable|exists:accounts,id',
                'location' => 'nullable|string|max:255',
                'notes' => 'nullable|string|max:1000',
            ]);
            $data['salvage_value'] = $data['salvage_value'] ?? 0;
            $asset ??= new FixedAsset();
            $asset->fill($data)->save();
            return redirect()->route('admin.accounting.assets')->with('message', 'Fixed asset saved.');
        }

        return view('admin.accounting.asset-form', [
            'asset' => $asset,
            'accounts' => Account::where('type', 'asset')->orderBy('code')->get(),
        ]);
    }

    public function deleteAsset(FixedAsset $asset)
    {
        $asset->delete();
        return redirect()->route('admin.accounting.assets')->with('message', 'Fixed asset deleted.');
    }

    private function selectedFy(Request $request): array
    {
        if ($request->filled('fiscal_year')) {
            $fy = FiscalYearService::forLabel((string) $request->fiscal_year);
            if ($fy) {
                return $fy;
            }
        }
        return FiscalYearService::current();
    }

    /** @return array{0:string,1:string} from,to bounded by current FY by default */
    private function period(Request $request): array
    {
        $fy = FiscalYearService::current();
        $from = $request->input('from') ?: $fy['start'];
        $to = $request->input('to') ?: $fy['end'];
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }
        return [$from, $to];
    }

    private function fiscalYears(): array
    {
        $years = Voucher::select('fiscal_year')->distinct()->orderByDesc('fiscal_year')->pluck('fiscal_year')->all();
        $current = FiscalYearService::current()['label'];
        if (!in_array($current, $years, true)) {
            array_unshift($years, $current);
        }
        return $years;
    }
}
