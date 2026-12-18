<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    protected $fillable = ['level_id', 'academic_year_id', 'name', 'tuition_amount', 'tuition_frequency', 'active'];

    protected $casts = ['active' => 'boolean', 'tuition_amount' => 'decimal:2'];

    public const FREQUENCIES = ['monthly', 'term', 'annual'];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function heads()
    {
        return $this->hasMany(FeeStructureHead::class)->orderBy('sort_order')->orderBy('id');
    }
}
