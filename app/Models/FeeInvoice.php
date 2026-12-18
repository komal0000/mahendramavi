<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeInvoice extends Model
{
    protected $fillable = [
        'student_id', 'academic_year_id', 'level_id', 'fee_structure_id', 'title',
        'period_key', 'period_start', 'period_end', 'due_date',
        'gross_amount', 'discount_amount', 'net_amount', 'paid_amount', 'status',
    ];

    protected $casts = [
        'gross_amount' => 'decimal:2', 'discount_amount' => 'decimal:2',
        'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2',
        'due_date' => 'date:Y-m-d', 'period_start' => 'date:Y-m-d', 'period_end' => 'date:Y-m-d',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function items()
    {
        return $this->hasMany(FeeInvoiceItem::class)->orderBy('id');
    }

    public function allocations()
    {
        return $this->hasMany(FeeAllocation::class);
    }

    public function balance(): float
    {
        return round((float) $this->net_amount - (float) $this->paid_amount, 2);
    }

    public function refreshStatus(): void
    {
        $this->paid_amount = (float) $this->allocations()->sum('amount');
        $this->status = $this->paid_amount <= 0 ? 'unpaid' : ($this->balance() <= 0 ? 'paid' : 'partial');
        if ($this->isDirty()) {
            $this->save();
        }
    }
}
