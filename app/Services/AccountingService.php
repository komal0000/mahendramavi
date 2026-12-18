<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AccountingService
{
    /**
     * Create a balanced double-entry voucher inside one transaction and
     * assign the next continuous voucher number for its fiscal year
     * (sequence row locked → no gaps/duplicates under concurrency).
     *
     * $lines: [['account_id'=>int,'debit'=>float,'credit'=>float,'narration'=>?], ...]
     */
    public function createVoucher(array $data, array $lines, ?int $createdBy = null): Voucher
    {
        $totalDebit = 0.0;
        $totalCredit = 0.0;
        foreach ($lines as $line) {
            $d = round((float) ($line['debit'] ?? 0), 2);
            $c = round((float) ($line['credit'] ?? 0), 2);
            if (($d > 0 && $c > 0) || ($d <= 0 && $c <= 0)) {
                throw new InvalidArgumentException('Each voucher line must have exactly one of debit or credit greater than zero.');
            }
            $totalDebit += $d;
            $totalCredit += $c;
        }
        if (round($totalDebit, 2) !== round($totalCredit, 2) || $totalDebit <= 0) {
            throw new InvalidArgumentException('Voucher is not balanced: total debits must equal total credits.');
        }

        return DB::transaction(function () use ($data, $lines, $createdBy, $totalDebit) {
            $date = Carbon::parse($data['voucher_date']);
            $fy = FiscalYearService::forDate($date);

            if (DB::table('fiscal_year_locks')->where('fiscal_year', $fy['label'])->exists()) {
                throw new InvalidArgumentException("Fiscal year {$fy['label']} is closed and locked. Postings into it are not allowed.");
            }

            $sequence = DB::table('accounting_sequences')->where('fiscal_year', $fy['label'])->lockForUpdate()->first();
            if (!$sequence) {
                DB::table('accounting_sequences')->insert([
                    'fiscal_year' => $fy['label'], 'last_number' => 0,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                $sequence = DB::table('accounting_sequences')->where('fiscal_year', $fy['label'])->lockForUpdate()->first();
            }
            $next = ((int) $sequence->last_number) + 1;
            DB::table('accounting_sequences')->where('id', $sequence->id)->update([
                'last_number' => $next, 'updated_at' => now(),
            ]);

            $voucher = Voucher::create([
                'voucher_no' => $fy['label'] . '/VCH/' . str_pad((string) $next, 4, '0', STR_PAD_LEFT),
                'fiscal_year' => $fy['label'],
                'voucher_date' => $date->format('Y-m-d'),
                'type' => $data['type'] ?? 'general',
                'party_id' => $data['party_id'] ?? null,
                'narration' => $data['narration'] ?? null,
                'total_amount' => round($totalDebit, 2),
                'created_by' => $createdBy,
                'reversal_of_id' => $data['reversal_of_id'] ?? null,
            ]);

            foreach ($lines as $line) {
                $voucher->lines()->create([
                    'account_id' => $line['account_id'],
                    'debit' => round((float) ($line['debit'] ?? 0), 2),
                    'credit' => round((float) ($line['credit'] ?? 0), 2),
                    'narration' => $line['narration'] ?? null,
                ]);
            }

            return $voucher->load(['lines.account', 'party']);
        });
    }

    /** Signed balance on the account's normal side (positive = normal). */
    public function accountBalance(Account $account, ?string $asOfDate = null): float
    {
        $opening = $this->openingSigned($account);
        $lines = DB::table('voucher_lines as vl')
            ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
            ->where('vl.account_id', $account->id)
            ->when($asOfDate, fn ($q) => $q->where('v.voucher_date', '<=', $asOfDate));
        $debit = (float) (clone $lines)->sum('vl.debit');
        $credit = (float) (clone $lines)->sum('vl.credit');
        $movement = $account->normalSide() === 'debit' ? $debit - $credit : $credit - $debit;
        return round($opening + $movement, 2);
    }

    private function openingSigned(Account $account): float
    {
        $amount = (float) $account->opening_balance;
        if ($amount === 0.0) {
            return 0.0;
        }
        // Opening is stored as a positive amount + side. Convert to the
        // account's normal-side sign (debit-normal: dr +, cr −; etc.).
        $signedBySide = $account->opening_type === 'credit' ? -$amount : $amount;
        return $account->normalSide() === 'debit' ? $signedBySide : -$signedBySide;
    }

    /**
     * Trial balance as of a date (or fiscal year end): per account the
     * debit/credit totals including opening balance, so the columns balance.
     *
     * @return array{rows:array<int,array<string,mixed>>,total_debit:float,total_credit:float}
     */
    public function trialBalance(?string $asOfDate = null, ?string $fromDate = null): array
    {
        $accounts = Account::where('active', true)->orderBy('type')->orderBy('code')->get();
        $query = DB::table('voucher_lines as vl')
            ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
            ->select('vl.account_id', DB::raw('COALESCE(SUM(vl.debit),0) as d'), DB::raw('COALESCE(SUM(vl.credit),0) as c'))
            ->groupBy('vl.account_id');
        if ($asOfDate) {
            $query->where('v.voucher_date', '<=', $asOfDate);
        }
        if ($fromDate) {
            $query->where('v.voucher_date', '>=', $fromDate);
        }
        $totals = $query->get()->keyBy('account_id');

        $rows = [];
        $totalDebit = 0.0;
        $totalCredit = 0.0;
        foreach ($accounts as $account) {
            $t = $totals->get($account->id);
            $debit = (float) ($t->d ?? 0);
            $credit = (float) ($t->c ?? 0);
            // Fold opening balance into its side, then net to one column.
            if ($account->opening_type === 'credit') {
                $credit += (float) $account->opening_balance;
            } else {
                $debit += (float) $account->opening_balance;
            }
            $netDebit = round($debit - $credit, 2);
            if ($netDebit === 0.0) {
                continue;
            }
            $rows[] = [
                'account' => $account,
                'debit' => $netDebit > 0 ? $netDebit : 0.0,
                'credit' => $netDebit < 0 ? round(-$netDebit, 2) : 0.0,
            ];
            $totalDebit += $netDebit > 0 ? $netDebit : 0;
            $totalCredit += $netDebit < 0 ? -$netDebit : 0;
        }

        return [
            'rows' => $rows,
            'total_debit' => round($totalDebit, 2),
            'total_credit' => round($totalCredit, 2),
            'balanced' => round($totalDebit, 2) === round($totalCredit, 2),
        ];
    }

    /**
     * Ledger entries for one account between dates, with running balance
     * on the account's normal side.
     */
    public function ledger(Account $account, string $from, string $to): array
    {
        $before = DB::table('voucher_lines as vl')
            ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
            ->where('vl.account_id', $account->id)
            ->where('v.voucher_date', '<', $from);
        $openingMovement = $account->normalSide() === 'debit'
            ? (float) (clone $before)->sum('vl.debit') - (float) (clone $before)->sum('vl.credit')
            : (float) (clone $before)->sum('vl.credit') - (float) (clone $before)->sum('vl.debit');
        $opening = round($this->openingSigned($account) + $openingMovement, 2);

        $entries = DB::table('voucher_lines as vl')
            ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
            ->leftJoin('parties as p', 'p.id', '=', 'v.party_id')
            ->where('vl.account_id', $account->id)
            ->whereBetween('v.voucher_date', [$from, $to])
            ->orderBy('v.voucher_date')->orderBy('v.id')->orderBy('vl.id')
            ->select('v.voucher_date', 'v.voucher_no', 'v.type as voucher_type', 'v.narration as voucher_narration', 'p.name as party_name', 'vl.debit', 'vl.credit', 'vl.narration as line_narration', 'vl.voucher_id')
            ->get();

        $running = $opening;
        $normalDebit = $account->normalSide() === 'debit';
        $rows = [];
        foreach ($entries as $e) {
            $running = round($running + ($normalDebit ? (float) $e->debit - (float) $e->credit : (float) $e->credit - (float) $e->debit), 2);
            $rows[] = [
                'date' => $e->voucher_date,
                'voucher_no' => $e->voucher_no,
                'voucher_id' => $e->voucher_id,
                'type' => $e->voucher_type,
                'party' => $e->party_name,
                'narration' => $e->line_narration ?: $e->voucher_narration,
                'debit' => round((float) $e->debit, 2),
                'credit' => round((float) $e->credit, 2),
                'balance' => $running,
            ];
        }

        return ['opening' => $opening, 'rows' => $rows, 'closing' => $running];
    }

    public function isFiscalYearLocked(string $fyLabel): bool
    {
        return DB::table('fiscal_year_locks')->where('fiscal_year', $fyLabel)->exists();
    }

    /** Mirror-image reversal voucher (posted vouchers are never edited). */
    public function reverseVoucher(Voucher $voucher, string $date, ?int $userId = null): Voucher
    {
        $existingReversal = Voucher::where('reversal_of_id', $voucher->id)->first();
        if ($existingReversal) {
            throw new InvalidArgumentException("Voucher {$voucher->voucher_no} has already been reversed by {$existingReversal->voucher_no}.");
        }
        $lines = $voucher->lines->map(fn ($l) => [
            'account_id' => $l->account_id,
            'debit' => (float) $l->credit,
            'credit' => (float) $l->debit,
            'narration' => 'Reversal',
        ])->values()->all();

        return $this->createVoucher([
            'voucher_date' => $date,
            'type' => $voucher->type,
            'party_id' => $voucher->party_id,
            'narration' => 'Reversal of ' . $voucher->voucher_no . ($voucher->narration ? ' — ' . $voucher->narration : ''),
            'reversal_of_id' => $voucher->id,
        ], $lines, $userId);
    }

    /**
     * Close a fiscal year: transfer income/expense balances to the
     * Accumulated Fund (2902) via a closing voucher on the FY last day,
     * carry asset/liability balances into opening balances for the next
     * year, reset nominal openings, and lock the year against postings.
     *
     * @return array{label:string,surplus:float,closing_voucher_no:?string,accounts_carried:int}
     */
    public function closeFiscalYear(string $fyLabel, ?int $userId = null): array
    {
        $fy = FiscalYearService::forLabel($fyLabel);
        if (!$fy) {
            throw new InvalidArgumentException("Unknown fiscal year label: {$fyLabel}");
        }
        if ($this->isFiscalYearLocked($fyLabel)) {
            throw new InvalidArgumentException("Fiscal year {$fyLabel} is already closed.");
        }

        $fund = Account::where('code', '2902')->firstOrFail();

        $totals = DB::table('voucher_lines as vl')
            ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
            ->join('accounts as a', 'a.id', '=', 'vl.account_id')
            ->whereBetween('v.voucher_date', [$fy['start'], $fy['end']])
            ->select('vl.account_id', 'a.type')
            ->selectRaw('COALESCE(SUM(vl.debit),0) as d')
            ->selectRaw('COALESCE(SUM(vl.credit),0) as c')
            ->groupBy('vl.account_id', 'a.type')
            ->get();

        $incomeNet = 0.0;
        $expenseNet = 0.0;
        $closingLines = [];
        foreach ($totals as $t) {
            if ($t->type === 'income') {
                $net = round((float) $t->c - (float) $t->d, 2);
                $incomeNet += $net;
                if ($net > 0) {
                    $closingLines[] = ['account_id' => $t->account_id, 'debit' => $net, 'credit' => 0];
                } elseif ($net < 0) {
                    $closingLines[] = ['account_id' => $t->account_id, 'debit' => 0, 'credit' => -$net];
                }
            } elseif ($t->type === 'expense') {
                $net = round((float) $t->d - (float) $t->c, 2);
                $expenseNet += $net;
                if ($net > 0) {
                    $closingLines[] = ['account_id' => $t->account_id, 'debit' => 0, 'credit' => $net];
                } elseif ($net < 0) {
                    $closingLines[] = ['account_id' => $t->account_id, 'debit' => -$net, 'credit' => 0];
                }
            }
        }
        $surplus = round($incomeNet - $expenseNet, 2);

        $closingVoucher = null;
        if ($closingLines) {
            if ($surplus > 0) {
                $closingLines[] = ['account_id' => $fund->id, 'debit' => 0, 'credit' => $surplus];
            } elseif ($surplus < 0) {
                $closingLines[] = ['account_id' => $fund->id, 'debit' => -$surplus, 'credit' => 0];
            }
            $closingVoucher = $this->createVoucher([
                'voucher_date' => $fy['end'],
                'type' => 'general',
                'narration' => "Closing entries for FY {$fyLabel}",
            ], $closingLines, $userId);
        }

        // Carry balance-sheet balances into next year's openings.
        $carried = 0;
        foreach (Account::whereIn('type', ['asset', 'liability'])->get() as $account) {
            $balance = $this->accountBalance($account, $fy['end']);
            $normal = $account->normalSide();
            $account->opening_balance = abs($balance);
            $account->opening_type = $balance >= 0 ? $normal : ($normal === 'debit' ? 'credit' : 'debit');
            $account->save();
            $carried++;
        }
        Account::whereIn('type', ['income', 'expense'])->update(['opening_balance' => 0]);

        DB::table('fiscal_year_locks')->insert([
            'fiscal_year' => $fyLabel,
            'mode' => FiscalYearService::mode(),
            'closed_by' => $userId,
            'closed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'label' => $fyLabel,
            'surplus' => $surplus,
            'closing_voucher_no' => $closingVoucher?->voucher_no,
            'accounts_carried' => $carried,
        ];
    }

    /** Dashboard totals for a fiscal year label. */
    public function fiscalYearTotals(string $fyLabel): array
    {
        $fy = FiscalYearService::forLabel($fyLabel);
        $byType = DB::table('voucher_lines as vl')
            ->join('vouchers as v', 'v.id', '=', 'vl.voucher_id')
            ->join('accounts as a', 'a.id', '=', 'vl.account_id')
            ->whereBetween('v.voucher_date', [$fy['start'], $fy['end']])
            ->select('a.type', DB::raw('SUM(vl.debit) as d'), DB::raw('SUM(vl.credit) as c'))
            ->groupBy('a.type')
            ->get()
            ->keyBy('type');

        $net = fn (string $type, string $normal) => round(
            $normal === 'debit'
                ? (float) ($byType[$type]->d ?? 0) - (float) ($byType[$type]->c ?? 0)
                : (float) ($byType[$type]->c ?? 0) - (float) ($byType[$type]->d ?? 0),
            2
        );

        return [
            'assets' => $net('asset', 'debit'),
            'liabilities' => $net('liability', 'credit'),
            'income' => $net('income', 'credit'),
            'expenses' => $net('expense', 'debit'),
            'vouchers' => Voucher::whereBetween('voucher_date', [$fy['start'], $fy['end']])->count(),
        ];
    }
}
