<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    protected $fillable = ['date', 'name', 'created_by'];

    protected $casts = ['date' => 'date:Y-m-d'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function onDate(string $date): ?self
    {
        return static::where('date', $date)->first();
    }
}
