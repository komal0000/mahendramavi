<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentDiscount extends Model
{
    protected $fillable = ['student_id', 'academic_year_id', 'discount_scheme_id', 'custom_value'];

    protected $casts = ['custom_value' => 'decimal:2'];

    public function scheme()
    {
        return $this->belongsTo(DiscountScheme::class, 'discount_scheme_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /** Effective value: per-student override wins over the scheme default. */
    public function effectiveValue(): float
    {
        return $this->custom_value !== null ? (float) $this->custom_value : (float) $this->scheme->value;
    }
}
