<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class FixedAsset extends Model
{
    protected $fillable = [
        'name', 'asset_code', 'purchase_date', 'cost', 'salvage_value',
        'life_years', 'account_id', 'location', 'notes',
    ];

    protected $casts = [
        'purchase_date' => 'date:Y-m-d', 'cost' => 'decimal:2', 'salvage_value' => 'decimal:2',
        'life_years' => 'integer',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    /** Straight-line monthly depreciation. */
    public function monthlyDepreciation(): float
    {
        $months = max(1, (int) $this->life_years * 12);
        return round(((float) $this->cost - (float) $this->salvage_value) / $months, 2);
    }

    public function accumulatedDepreciation(?string $asOf = null): float
    {
        $asOfDate = $asOf ? Carbon::parse($asOf) : now();
        $purchase = Carbon::parse($this->purchase_date)->startOfMonth();
        $months = (int) $purchase->diffInMonths($asOfDate->copy()->startOfMonth());
        $months = max(0, min($months, (int) $this->life_years * 12));
        return round($this->monthlyDepreciation() * $months, 2);
    }

    public function bookValue(?string $asOf = null): float
    {
        return round((float) $this->cost - $this->accumulatedDepreciation($asOf), 2);
    }
}
