<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Wildside\Userstamps\Userstamps;

class IdCardTemplate extends Model
{
    use HasFactory, Userstamps;

    protected $fillable = [
        'name',
        'orientation',
        'width_mm',
        'height_mm',
        'background_color',
        'background_image',
        'elements',
        'is_default',
    ];

    protected $casts = [
        'elements' => 'array',
        'is_default' => 'boolean',
        'width_mm' => 'float',
        'height_mm' => 'float',
    ];

    public static function defaultElements(string $orientation = 'portrait'): array
    {
        if ($orientation === 'landscape') {
            return [
                ['id' => 'el_header', 'type' => 'shape', 'x' => 0, 'y' => 0, 'width' => 514, 'height' => 64, 'backgroundColor' => '#1e3a8a', 'borderRadius' => 0, 'zIndex' => 1],
                ['id' => 'el_school', 'type' => 'placeholder', 'key' => '{{school_name}}', 'text' => 'School Name', 'x' => 16, 'y' => 12, 'width' => 482, 'height' => 26, 'fontSize' => 16, 'fontWeight' => '700', 'color' => '#ffffff', 'textAlign' => 'center', 'zIndex' => 2],
                ['id' => 'el_subtitle', 'type' => 'text', 'text' => 'STUDENT IDENTITY CARD', 'x' => 16, 'y' => 38, 'width' => 482, 'height' => 18, 'fontSize' => 10, 'fontWeight' => '600', 'color' => '#dbeafe', 'textAlign' => 'center', 'zIndex' => 2],
                ['id' => 'el_photo', 'type' => 'photo', 'x' => 20, 'y' => 82, 'width' => 110, 'height' => 130, 'borderRadius' => 8, 'borderWidth' => 2, 'borderColor' => '#1e3a8a', 'backgroundColor' => '#f1f5f9', 'zIndex' => 3],
                ['id' => 'el_name', 'type' => 'placeholder', 'key' => '{{student_name}}', 'text' => 'Student Name', 'x' => 148, 'y' => 84, 'width' => 346, 'height' => 28, 'fontSize' => 18, 'fontWeight' => '700', 'color' => '#0f172a', 'textAlign' => 'left', 'zIndex' => 3],
                ['id' => 'el_class', 'type' => 'placeholder', 'key' => '{{class_section}}', 'text' => 'Class & Section', 'x' => 148, 'y' => 116, 'width' => 220, 'height' => 22, 'fontSize' => 13, 'fontWeight' => '600', 'color' => '#334155', 'textAlign' => 'left', 'zIndex' => 3],
                ['id' => 'el_house', 'type' => 'house_badge', 'key' => '{{house_name}}', 'text' => 'House', 'x' => 380, 'y' => 114, 'width' => 114, 'height' => 24, 'fontSize' => 11, 'fontWeight' => '700', 'color' => '#ffffff', 'backgroundColor' => '#dc2626', 'borderRadius' => 12, 'textAlign' => 'center', 'zIndex' => 3],
                ['id' => 'el_adm', 'type' => 'placeholder', 'key' => '{{admission_no}}', 'text' => 'Adm: 0001', 'x' => 148, 'y' => 146, 'width' => 180, 'height' => 20, 'fontSize' => 12, 'fontWeight' => '500', 'color' => '#475569', 'textAlign' => 'left', 'zIndex' => 3],
                ['id' => 'el_roll', 'type' => 'placeholder', 'key' => '{{roll_no}}', 'text' => 'Roll: 1', 'x' => 334, 'y' => 146, 'width' => 160, 'height' => 20, 'fontSize' => 12, 'fontWeight' => '500', 'color' => '#475569', 'textAlign' => 'left', 'zIndex' => 3],
                ['id' => 'el_dob', 'type' => 'placeholder', 'key' => '{{dob}}', 'text' => 'DOB', 'x' => 148, 'y' => 172, 'width' => 180, 'height' => 20, 'fontSize' => 11, 'fontWeight' => '400', 'color' => '#475569', 'textAlign' => 'left', 'zIndex' => 3],
                ['id' => 'el_phone', 'type' => 'placeholder', 'key' => '{{phone}}', 'text' => 'Phone', 'x' => 334, 'y' => 172, 'width' => 160, 'height' => 20, 'fontSize' => 11, 'fontWeight' => '400', 'color' => '#475569', 'textAlign' => 'left', 'zIndex' => 3],
                ['id' => 'el_address', 'type' => 'placeholder', 'key' => '{{address}}', 'text' => 'Address', 'x' => 148, 'y' => 198, 'width' => 346, 'height' => 20, 'fontSize' => 11, 'fontWeight' => '400', 'color' => '#64748b', 'textAlign' => 'left', 'zIndex' => 3],
                ['id' => 'el_footer', 'type' => 'shape', 'x' => 0, 'y' => 294, 'width' => 514, 'height' => 30, 'backgroundColor' => '#0f172a', 'borderRadius' => 0, 'zIndex' => 1],
                ['id' => 'el_year', 'type' => 'placeholder', 'key' => '{{academic_year}}', 'text' => 'Academic Year', 'x' => 16, 'y' => 300, 'width' => 240, 'height' => 18, 'fontSize' => 11, 'fontWeight' => '600', 'color' => '#ffffff', 'textAlign' => 'left', 'zIndex' => 2],
                ['id' => 'el_valid', 'type' => 'text', 'text' => 'Principal Sign', 'x' => 354, 'y' => 300, 'width' => 144, 'height' => 18, 'fontSize' => 10, 'fontWeight' => '500', 'color' => '#cbd5e1', 'textAlign' => 'right', 'zIndex' => 2],
            ];
        }

        return [
            ['id' => 'el_header', 'type' => 'shape', 'x' => 0, 'y' => 0, 'width' => 324, 'height' => 92, 'backgroundColor' => '#1e3a8a', 'borderRadius' => 0, 'zIndex' => 1],
            ['id' => 'el_school', 'type' => 'placeholder', 'key' => '{{school_name}}', 'text' => 'School Name', 'x' => 12, 'y' => 14, 'width' => 300, 'height' => 38, 'fontSize' => 15, 'fontWeight' => '700', 'color' => '#ffffff', 'textAlign' => 'center', 'zIndex' => 2],
            ['id' => 'el_subtitle', 'type' => 'text', 'text' => 'STUDENT IDENTITY CARD', 'x' => 12, 'y' => 56, 'width' => 300, 'height' => 20, 'fontSize' => 10, 'fontWeight' => '600', 'color' => '#dbeafe', 'textAlign' => 'center', 'zIndex' => 2],
            ['id' => 'el_photo', 'type' => 'photo', 'x' => 102, 'y' => 106, 'width' => 120, 'height' => 140, 'borderRadius' => 10, 'borderWidth' => 3, 'borderColor' => '#1e3a8a', 'backgroundColor' => '#f1f5f9', 'zIndex' => 3],
            ['id' => 'el_name', 'type' => 'placeholder', 'key' => '{{student_name}}', 'text' => 'Student Name', 'x' => 14, 'y' => 256, 'width' => 296, 'height' => 28, 'fontSize' => 17, 'fontWeight' => '700', 'color' => '#0f172a', 'textAlign' => 'center', 'zIndex' => 3],
            ['id' => 'el_class', 'type' => 'placeholder', 'key' => '{{class_section}}', 'text' => 'Class & Section', 'x' => 14, 'y' => 286, 'width' => 296, 'height' => 22, 'fontSize' => 13, 'fontWeight' => '600', 'color' => '#334155', 'textAlign' => 'center', 'zIndex' => 3],
            ['id' => 'el_house', 'type' => 'house_badge', 'key' => '{{house_name}}', 'text' => 'House', 'x' => 92, 'y' => 314, 'width' => 140, 'height' => 24, 'fontSize' => 11, 'fontWeight' => '700', 'color' => '#ffffff', 'backgroundColor' => '#dc2626', 'borderRadius' => 12, 'textAlign' => 'center', 'zIndex' => 3],
            ['id' => 'el_adm', 'type' => 'placeholder', 'key' => '{{admission_no}}', 'text' => 'Adm No', 'x' => 20, 'y' => 352, 'width' => 284, 'height' => 20, 'fontSize' => 12, 'fontWeight' => '500', 'color' => '#334155', 'textAlign' => 'left', 'zIndex' => 3],
            ['id' => 'el_roll', 'type' => 'placeholder', 'key' => '{{roll_no}}', 'text' => 'Roll No', 'x' => 20, 'y' => 374, 'width' => 284, 'height' => 20, 'fontSize' => 12, 'fontWeight' => '500', 'color' => '#334155', 'textAlign' => 'left', 'zIndex' => 3],
            ['id' => 'el_dob', 'type' => 'placeholder', 'key' => '{{dob}}', 'text' => 'DOB', 'x' => 20, 'y' => 396, 'width' => 284, 'height' => 20, 'fontSize' => 12, 'fontWeight' => '400', 'color' => '#475569', 'textAlign' => 'left', 'zIndex' => 3],
            ['id' => 'el_phone', 'type' => 'placeholder', 'key' => '{{phone}}', 'text' => 'Phone', 'x' => 20, 'y' => 418, 'width' => 284, 'height' => 20, 'fontSize' => 12, 'fontWeight' => '400', 'color' => '#475569', 'textAlign' => 'left', 'zIndex' => 3],
            ['id' => 'el_address', 'type' => 'placeholder', 'key' => '{{address}}', 'text' => 'Address', 'x' => 20, 'y' => 440, 'width' => 284, 'height' => 20, 'fontSize' => 11, 'fontWeight' => '400', 'color' => '#64748b', 'textAlign' => 'left', 'zIndex' => 3],
            ['id' => 'el_footer', 'type' => 'shape', 'x' => 0, 'y' => 480, 'width' => 324, 'height' => 34, 'backgroundColor' => '#0f172a', 'borderRadius' => 0, 'zIndex' => 1],
            ['id' => 'el_year', 'type' => 'placeholder', 'key' => '{{academic_year}}', 'text' => 'Academic Year', 'x' => 14, 'y' => 488, 'width' => 160, 'height' => 18, 'fontSize' => 11, 'fontWeight' => '600', 'color' => '#ffffff', 'textAlign' => 'left', 'zIndex' => 2],
            ['id' => 'el_sign', 'type' => 'text', 'text' => 'Principal', 'x' => 210, 'y' => 488, 'width' => 100, 'height' => 18, 'fontSize' => 10, 'fontWeight' => '500', 'color' => '#cbd5e1', 'textAlign' => 'right', 'zIndex' => 2],
        ];
    }
}
