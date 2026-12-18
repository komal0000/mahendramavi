<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'voucher_no', 'fiscal_year', 'voucher_date', 'type',
        'party_id', 'narration', 'total_amount', 'created_by', 'reversal_of_id',
    ];

    protected $casts = ['voucher_date' => 'date:Y-m-d', 'total_amount' => 'decimal:2'];

    public const TYPES = [
        'general' => 'General (Journal)',
        'payment' => 'Payment',
        'receipt' => 'Receipt',
        'contra' => 'Contra',
        'sales' => 'Sales',
        'purchase' => 'Purchase',
    ];

    public function lines()
    {
        return $this->hasMany(VoucherLine::class)->orderBy('id');
    }

    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reversalOf()
    {
        return $this->belongsTo(Voucher::class, 'reversal_of_id');
    }

    public function reversedBy()
    {
        return $this->hasOne(Voucher::class, 'reversal_of_id');
    }
}
