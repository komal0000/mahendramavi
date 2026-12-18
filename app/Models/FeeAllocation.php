<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeAllocation extends Model
{
    protected $fillable = ['fee_payment_id', 'fee_invoice_id', 'amount'];

    protected $casts = ['amount' => 'decimal:2'];

    public function payment()
    {
        return $this->belongsTo(FeePayment::class, 'fee_payment_id');
    }

    public function invoice()
    {
        return $this->belongsTo(FeeInvoice::class, 'fee_invoice_id');
    }
}
