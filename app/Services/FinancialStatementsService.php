<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Party;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Nepali school financial statements built on the double-entry books:
 * Income & Expenditure, Balance Sheet, Receipts & Payments, Day Book,
 * Party statement, VAT/TDS registers and the daily Goswara register
 * (per Bidyalaya Lekha Nirdeshika practice).
 */
class FinancialStatementsService
{
    public function __construct(private AccountingService $accounting)
    {
    }

    /** @return array{income:array,expense:array,total_income:float,total_expense:float,surplus:float} */
    public function incomeExpenditure(string $fyLabel): array
    {
        $fy = FiscalYearService::forLabel($fyLabel);
        $rows = $this->accountMovements($fy['start'], $fy['end'], ['income', 'expense']);

        $income = [];
        $expense = [];
        $totalIncome = 0.0;
        $totalExpense = 0.0;
        foreach ($rows as $row) {
            if ($row['type'] === 'income') {
                $income[] = $row;
                $totalIncome += $row['net'];
            } else {
                $expense[] = $row;
                $totalExpense += $row['net'];
            }
        }

        return [
            'income' => $income,
            'expense' => $expense,
            'total_income' => round($totalIncome, 2),
            'total_expense' => round($totalExpense, 2),
            'surplus' => round($totalIncome - $totalExpense, 2),
        ];
    }

    /** Balance sheet as of a date: assets vs liabilities + surplus/deficit. */
    public function balanceSheet(string $asOf): array
    {
        $trial = $this->accounting->trialBalance($asOf);
        $assets = [];
        $liabilities = [];
        $incomeTotal = 0.0;
        $expenseTotal = 0.0;
        foreach ($trial['rows'] as $row) {
            $account = $row['account'];
            $amount = $row['debit'] > 0 ? $row['debit'] : $row['credit'];
            $side = $row['debit'] > 0 ? 'debit' : 'credit';
            $entry = ['account' => $account, 'amount' => round($amount, 2), 'side' => $side];
            match ($account->type) {
                'asset' => $assets[] = $entry,
                'liability' => $liabilities[] = $entry,
                'income' => $incomeTotal += $row['credit'],
                'expense' => $expenseTotal += $row['debit'],
                default => null,
            };
        }

        $assetsTotal = round(array_sum(array_map(fn ($e) => $e['side'] === 'debit' ? $e['amount'] : -$e['amount'], $assets)), 2);
        $liabilitiesTotal = round(array_sum(array_map(fn ($e) => $e['side'] === 'credit' ? $e['amount'] : -$e['amount'], $liabilities)), 2);
        $surplus = round($incomeTotal - $expenseTotal, 2);

        return [
            'assets' => $assets,
            'liabilities' => $liabilities,
            'assets_total' => $assetsTotal,
            'liabilities_total' => $liabilitiesTotal,
            'surplus' => $surplus,
            'balanced' => round($assetsTotal, 2) === round($liabilitiesTotal + $surplus, 2),
            'as_of' => $asOf,
        ];
    }

    /** Cash-basis Receipts & Payments account for a fiscal year. */
    public function receiptsAndPayments(string $fyLabel): array
    {
        $fy = FiscalYearService::forLabel($fyLabel);
        $cashBankIds = Account::where('type', 'asset')
            ->where(function ($q) {
                $q->whereIn('code', ['1001', '1002'])->orWhere('name', 'like', '%cash%')->orWhere('name', 'like', '%bank%');
            })->pluck('id')->all();

        $opening = 0.0;
        foreach (Account::whereIn('id', $cashBankIds)->get() as $account) {
            $opening += $this->accounting->accountBalance($account, Carbon::parse($fy['start'])->subDay()->format('Y-m-d'));
        }

        $lines = DB::table('voucher_lines as vl')
            ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
            ->join('accounts as a', 'a.id', '=', 'vl.account_id')
            ->whereIn('vl.account_id', $cashBankIds)
            ->whereBetween('v.voucher_date', [$fy['start'], $fy['end']])
            ->orderBy('v.voucher_date')->orderBy('v.id')
            ->select('v.voucher_date', 'v.voucher_no', 'v.narration', 'vl.debit', 'vl.credit', 'a.name as cash_account')
            ->get();

        $receipts = [];
        $payments = [];
        foreach ($lines as $line) {
            $entry = [
                'date' => $line->voucher_date,
                'voucher_no' => $line->voucher_no,
                'narration' => $line->narration,
                'cash_account' => $line->cash_account,
                'amount' => round((float) ($line->debit > 0 ? $line->debit : $line->credit), 2),
            ];
            if ((float) $line->debit > 0) {
                $receipts[] = $entry;
            } else {
                $payments[] = $entry;
            }
        }

        $totalReceipts = round(array_sum(array_column($receipts, 'amount')), 2);
        $totalPayments = round(array_sum(array_column($payments, 'amount')), 2);

        return [
            'fy' => $fy,
            'opening' => round($opening, 2),
            'receipts' => $receipts,
            'payments' => $payments,
            'total_receipts' => $totalReceipts,
            'total_payments' => $totalPayments,
            'closing' => round($opening + $totalReceipts - $totalPayments, 2),
        ];
    }

    /** Chronological journal (Day Book) lines for a period. */
    public function dayBook(string $from, string $to): array
    {
        return DB::table('voucher_lines as vl')
            ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
            ->join('accounts as a', 'a.id', '=', 'vl.account_id')
            ->leftJoin('parties as p', 'p.id', '=', 'v.party_id')
            ->whereBetween('v.voucher_date', [$from, $to])
            ->orderBy('v.voucher_date')->orderBy('v.id')->orderBy('vl.id')
            ->select('v.voucher_date', 'v.voucher_no', 'v.type as voucher_type', 'v.narration as voucher_narration', 'v.party_id', 'p.name as party_name', 'a.code as account_code', 'a.name as account_name', 'vl.debit', 'vl.credit', 'vl.narration as line_narration', 'vl.voucher_id')
            ->get()
            ->map(fn ($r) => [
                'date' => $r->voucher_date,
                'voucher_no' => $r->voucher_no,
                'voucher_id' => $r->voucher_id,
                'type' => $r->voucher_type,
                'party' => $r->party_name,
                'account' => $r->account_code . ' · ' . $r->account_name,
                'narration' => $r->line_narration ?: $r->voucher_narration,
                'debit' => round((float) $r->debit, 2),
                'credit' => round((float) $r->credit, 2),
            ])
            ->all();
    }

    /** Vouchers involving one party within a period, with totals. */
    public function partyStatement(Party $party, string $from, string $to): array
    {
        $vouchers = \App\Models\Voucher::with('lines.account')
            ->where('party_id', $party->id)
            ->whereBetween('voucher_date', [$from, $to])
            ->orderBy('voucher_date')->orderBy('id')
            ->get();

        return [
            'party' => $party,
            'vouchers' => $vouchers,
            'total' => round((float) $vouchers->sum('total_amount'), 2),
            'count' => $vouchers->count(),
        ];
    }

    /**
     * VAT summary (13% output − input) and TDS register for a period.
     * Accounts are found by the seeded system codes: 2311 VAT Payable
     * (output = credits), 2312 VAT Input (debits), 2321 TDS Payable.
     */
    public function vatReport(string $from, string $to): array
    {
        $movement = function (string $code) use ($from, $to) {
            $account = Account::where('code', $code)->first();
            if (!$account) {
                return ['debit' => 0.0, 'credit' => 0.0];
            }
            $row = DB::table('voucher_lines as vl')
                ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
                ->where('vl.account_id', $account->id)
                ->whereBetween('v.voucher_date', [$from, $to])
                ->selectRaw('COALESCE(SUM(vl.debit),0) as d, COALESCE(SUM(vl.credit),0) as c')
                ->first();
            return ['debit' => round((float) $row->d, 2), 'credit' => round((float) $row->c, 2)];
        };

        $output = $movement('2311');
        $input = $movement('2312');

        $books = DB::table('vouchers as v')
            ->leftJoin('parties as p', 'p.id', '=', 'v.party_id')
            ->whereBetween('v.voucher_date', [$from, $to])
            ->whereIn('v.type', ['sales', 'purchase'])
            ->orderBy('v.voucher_date')->orderBy('v.id')
            ->select('v.voucher_no', 'v.voucher_date', 'v.type', 'v.total_amount', 'p.name as party_name', 'p.pan_no', 'p.vat_no')
            ->get()
            ->map(fn ($r) => [
                'voucher_no' => $r->voucher_no, 'date' => $r->voucher_date, 'type' => $r->type,
                'party' => $r->party_name, 'pan_no' => $r->pan_no, 'vat_no' => $r->vat_no,
                'amount' => round((float) $r->total_amount, 2),
            ])->all();

        return [
            'output_vat' => $output['credit'],
            'input_vat' => $input['debit'],
            'net_payable' => round($output['credit'] - $input['debit'], 2),
            'books' => $books,
        ];
    }

    /** TDS deducted in a period: one row per voucher paying a party. */
    public function tdsReport(string $from, string $to): array
    {
        $tdsAccount = Account::where('code', '2321')->first();
        if (!$tdsAccount) {
            return ['rows' => [], 'total_tds' => 0.0];
        }

        $rows = DB::table('voucher_lines as vl')
            ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
            ->leftJoin('parties as p', 'p.id', '=', 'v.party_id')
            ->where('vl.account_id', $tdsAccount->id)
            ->where('vl.credit', '>', 0)
            ->whereBetween('v.voucher_date', [$from, $to])
            ->orderBy('v.voucher_date')->orderBy('v.id')
            ->select('v.voucher_date', 'v.voucher_no', 'v.total_amount', 'vl.credit as tds_amount', 'p.name as party_name', 'p.pan_no', 'p.vat_no')
            ->get()
            ->map(function ($r) {
                $gross = round((float) $r->total_amount, 2);
                $tds = round((float) $r->tds_amount, 2);
                return [
                    'date' => $r->voucher_date,
                    'voucher_no' => $r->voucher_no,
                    'party' => $r->party_name,
                    'pan_no' => $r->pan_no,
                    'vat_no' => $r->vat_no,
                    'gross' => $gross,
                    'tds' => $tds,
                    'rate' => $gross > 0 ? round($tds / $gross * 100, 2) : 0.0,
                ];
            })->all();

        return ['rows' => $rows, 'total_tds' => round(array_sum(array_column($rows, 'tds')), 2)];
    }

    /**
     * Daily Goswara register for one date: billing cash receipts,
     * accounting income postings, and expense postings that day.
     * Register number counts transaction days in the FY up to this date.
     */
    public function goswara(string $date): array
    {
        $fy = FiscalYearService::forDate(Carbon::parse($date));

        $feePayments = DB::table('fee_payments as fp')
            ->leftJoin('students as s', 's.id', '=', 'fp.student_id')
            ->where('fp.paid_date', $date)
            ->orderBy('fp.id')
            ->select('fp.receipt_no', 'fp.amount', 'fp.method', 's.name as student_name')
            ->get()
            ->map(fn ($r) => [
                'receipt_no' => $r->receipt_no, 'student' => $r->student_name,
                'method' => $r->method, 'amount' => round((float) $r->amount, 2),
            ])->all();

        $incomeLines = $this->linesOnDate($date, 'income', 'credit');
        $expenseLines = $this->linesOnDate($date, 'expense', 'debit');

        $transactionDays = DB::table('vouchers')
            ->whereBetween('voucher_date', [$fy['start'], $date])
            ->distinct()->pluck('voucher_date')->count();
        $feeDays = DB::table('fee_payments')
            ->whereBetween('paid_date', [$fy['start'], $date])
            ->distinct()->pluck('paid_date')->count();

        return [
            'date' => $date,
            'fy' => $fy,
            'register_no' => max($transactionDays, $feeDays),
            'fee_payments' => $feePayments,
            'fee_total' => round(array_sum(array_column($feePayments, 'amount')), 2),
            'income_lines' => $incomeLines,
            'income_total' => round(array_sum(array_column($incomeLines, 'amount')), 2),
            'expense_lines' => $expenseLines,
            'expense_total' => round(array_sum(array_column($expenseLines, 'amount')), 2),
        ];
    }

    private function linesOnDate(string $date, string $accountType, string $side): array
    {
        return DB::table('voucher_lines as vl')
            ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
            ->join('accounts as a', 'a.id', '=', 'vl.account_id')
            ->leftJoin('parties as p', 'p.id', '=', 'v.party_id')
            ->where('v.voucher_date', $date)
            ->where('a.type', $accountType)
            ->where('vl.' . $side, '>', 0)
            ->orderBy('v.id')->orderBy('vl.id')
            ->select('v.voucher_no', 'a.code as account_code', 'a.name as account_name', 'p.name as party_name', DB::raw("vl.{$side} as amount"))
            ->get()
            ->map(fn ($r) => [
                'voucher_no' => $r->voucher_no,
                'account' => $r->account_code . ' · ' . $r->account_name,
                'party' => $r->party_name,
                'amount' => round((float) $r->amount, 2),
            ])->all();
    }

    /** Net movement per account of given types inside a period (normal side). */
    private function accountMovements(string $from, string $to, array $types): array
    {
        $rows = DB::table('voucher_lines as vl')
            ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
            ->join('accounts as a', 'a.id', '=', 'vl.account_id')
            ->whereIn('a.type', $types)
            ->whereBetween('v.voucher_date', [$from, $to])
            ->select('a.id as account_id', 'a.code', 'a.name', 'a.type')
            ->selectRaw('COALESCE(SUM(vl.debit),0) as d, COALESCE(SUM(vl.credit),0) as c')
            ->groupBy('a.id', 'a.code', 'a.name', 'a.type')
            ->orderBy('a.code')
            ->get();

        return $rows->map(function ($r) {
            $net = ($r->type === 'income')
                ? round((float) $r->c - (float) $r->d, 2)
                : round((float) $r->d - (float) $r->c, 2);
            return [
                'account_id' => (int) $r->account_id,
                'code' => $r->code,
                'name' => $r->name,
                'type' => $r->type,
                'debit' => round((float) $r->d, 2),
                'credit' => round((float) $r->c, 2),
                'net' => $net,
            ];
        })->filter(fn ($r) => $r['net'] != 0.0 || $r['debit'] > 0 || $r['credit'] > 0)->values()->all();
    }
}
