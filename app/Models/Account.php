<?php

namespace App\Models;

use App\Services\AccountingService;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [
        'code', 'name', 'type', 'parent_id', 'description',
        'opening_balance', 'opening_type', 'is_system', 'active',
    ];

    protected $casts = [
        'active' => 'boolean', 'is_system' => 'boolean',
        'opening_balance' => 'decimal:2',
    ];

    public const TYPES = ['asset', 'liability', 'income', 'expense'];

    public function parent()
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Account::class, 'parent_id');
    }

    public function lines()
    {
        return $this->hasMany(VoucherLine::class);
    }

    public function normalSide(): string
    {
        return in_array($this->type, ['asset', 'expense'], true) ? 'debit' : 'credit';
    }

    /** Signed balance incl. opening (positive = normal side). */
    public function balance(?string $asOfDate = null): float
    {
        return app(AccountingService::class)->accountBalance($this, $asOfDate);
    }
}
