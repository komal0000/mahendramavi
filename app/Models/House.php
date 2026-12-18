<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Wildside\Userstamps\Userstamps;

class House extends Model
{
    use HasFactory, Userstamps;

    protected $fillable = [
        'name',
        'code',
        'color',
        'motto',
        'captain_name',
        'description',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'house_id');
    }
}
