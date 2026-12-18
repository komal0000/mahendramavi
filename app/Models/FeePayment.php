<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    protected $fillable = [
        'student_id', 'receipt_no', 'amount', 'paid_date', 'method',
        'reference_no', 'received_by', 'remarks',
    ];

    protected $casts = ['amount' => 'decimal:2', 'paid_date' => 'date:Y-m-d'];

    public const METHODS = ['cash', 'bank', 'esewa', 'khalti', 'cheque', 'other'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function allocations()
    {
        return $this->hasMany(FeeAllocation::class)->orderBy('id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    /** Amount not yet applied to any invoice (advance credit). */
    public function unallocated(): float
    {
        return round((float) $this->amount - (float) $this->allocations()->sum('amount'), 2);
    }
}
