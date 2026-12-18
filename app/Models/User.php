<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'confirmed',
        'token',
        'calendar_preference'
    ];

    public const ROLE_SUPER_ADMIN = 1;
    public const ROLE_STUDENT = 2;
    public const ROLE_TEACHER = 3;

    public function isSuperAdmin(): bool
    {
        return (int) $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isTeacher(): bool
    {
        return (int) $this->role === self::ROLE_TEACHER;
    }

    /** Classes (level/section) a teacher may mark attendance for. */
    public function teacherClasses()
    {
        return $this->hasMany(TeacherClass::class, 'teacher_id');
    }

    /** 'ad' or 'bs', falling back to the env-configured default. */
    public function calendarPreferenceOrDefault(): string
    {
        return in_array($this->calendar_preference, ['ad', 'bs'], true)
            ? $this->calendar_preference
            : (config('app.default_calendar') === 'bs' ? 'bs' : 'ad');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
