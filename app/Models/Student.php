<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Wildside\Userstamps\Userstamps;

class Student extends Model
{
    use HasFactory,UserStamps;

    public function house()
    {
        return $this->belongsTo(House::class, 'house_id');
    }
}
