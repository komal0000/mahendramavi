<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountScheme extends Model
{
    protected $fillable = ['name', 'category', 'type', 'value', 'applies_to', 'description', 'active'];

    protected $casts = ['active' => 'boolean', 'value' => 'decimal:2'];

    public const CATEGORIES = [
        'sibling' => 'Sibling',
        'merit' => 'Merit / Topper',
        'girls' => 'Girls Scholarship',
        'dalit' => 'Dalit / Underprivileged',
        'poor' => 'Poor / Economically Weak',
        'martyrs_child' => "Martyr's / Conflict-affected Child",
        'disabled' => 'Student with Disability',
        'staff_child' => 'Staff Child',
        'other' => 'Other',
    ];

    public function label(): string
    {
        $v = $this->type === 'percent' ? rtrim(rtrim(number_format((float) $this->value, 2), '0'), '.') . '%' : 'Rs ' . number_format((float) $this->value, 2);
        return "{$this->name} ({$v} off " . ($this->applies_to === 'tuition' ? 'tuition only' : 'all fees') . ')';
    }
}
