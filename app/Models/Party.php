<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    protected $fillable = [
        'name', 'type', 'phone', 'email', 'pan_no', 'vat_no', 'address',
        'opening_balance', 'opening_type', 'notes', 'active',
    ];

    protected $casts = ['active' => 'boolean', 'opening_balance' => 'decimal:2'];

    public const TYPES = ['customer', 'vendor', 'student', 'guardian', 'staff', 'other'];

    public function vouchers()
    {
        return $this->hasMany(Voucher::class);
    }
}
