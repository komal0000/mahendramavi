<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountingDocument extends Model
{
    protected $fillable = [
        'title', 'category', 'original_name', 'stored_path', 'mime',
        'size_bytes', 'zip_entries', 'thumbnail_path', 'description', 'uploaded_by',
    ];

    protected $casts = ['zip_entries' => 'array', 'size_bytes' => 'integer'];

    public const CATEGORIES = [
        'admission' => 'Admission',
        'finance' => 'Finance & Accounts',
        'academic' => 'Academic',
        'hr' => 'HR / Staff',
        'legal' => 'Legal & Compliance',
        'property' => 'Property & Assets',
        'other' => 'Other',
    ];

    public const MAX_BYTES = 3 * 1024 * 1024; // 3 MB

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function sizeHuman(): string
    {
        return $this->size_bytes >= 1048576
            ? round($this->size_bytes / 1048576, 2) . ' MB'
            : round($this->size_bytes / 1024, 1) . ' KB';
    }
}
