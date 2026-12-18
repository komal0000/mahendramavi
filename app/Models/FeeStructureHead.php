<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeStructureHead extends Model
{
    protected $fillable = ['fee_structure_id', 'name', 'amount', 'frequency', 'sort_order'];

    protected $casts = ['amount' => 'decimal:2'];

    public const FREQUENCIES = ['one_time', 'monthly', 'term', 'annual'];
}
