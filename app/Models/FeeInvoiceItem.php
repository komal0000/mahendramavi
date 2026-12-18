<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeInvoiceItem extends Model
{
    protected $fillable = ['fee_invoice_id', 'head_name', 'kind', 'amount', 'discount_amount', 'net_amount'];

    protected $casts = ['amount' => 'decimal:2', 'discount_amount' => 'decimal:2', 'net_amount' => 'decimal:2'];
}
