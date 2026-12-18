<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherClass extends Model
{
    protected $fillable = ['teacher_id', 'level_id', 'section_id'];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function label(): string
    {
        return trim(($this->level->title ?? 'Level ' . $this->level_id)
            . ($this->section_id ? ' — ' . ($this->section->title ?? 'Section ' . $this->section_id) : ' (all sections)'));
    }
}
