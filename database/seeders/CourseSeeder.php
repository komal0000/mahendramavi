<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Seeds the grade levels of a normal school (up to Grade 10) as course
     * entries, and adds an "All Classes" child under the PROGRAMS menu
     * (when present). Idempotent: existing entries (matched by slug) are
     * skipped. Legacy Page prog entries are NOT imported — this school
     * runs classes, not university programs.
     */
    public function run(): void
    {
        $levels = [
            [
                'title' => 'Primary Classes (Grade 1–5)',
                'slug' => 'primary-classes-grade-1-5',
                'short_name' => 'Grade 1–5',
                'short_desc' => 'Strong foundations in literacy, numeracy and language for young learners, with activity-based learning in small, caring classes.',
                'description' => '<p>Our primary classes (Grade 1–5) focus on reading, writing, mathematics, English, Nepali, science and social studies through activity-based learning. Students build study habits, confidence and curiosity in a friendly environment.</p>',
                'duration' => 'Per Academic Year',
                'language' => 'English / Nepali',
                'location' => 'On Campus',
            ],
            [
                'title' => 'Lower Secondary Classes (Grade 6–8)',
                'slug' => 'lower-secondary-classes-grade-6-8',
                'short_name' => 'Grade 6–8',
                'short_desc' => 'Deeper subject learning in science, mathematics, English and social studies, with computer education and extra-curricular activities.',
                'description' => '<p>Lower secondary classes (Grade 6–8) build on primary foundations with subject teachers for science, mathematics, English, Nepali, social studies and computer education. Students take part in sports, clubs and school events alongside regular assessment.</p>',
                'duration' => 'Per Academic Year',
                'language' => 'English / Nepali',
                'location' => 'On Campus',
            ],
            [
                'title' => 'Secondary Classes (Grade 9–10)',
                'slug' => 'secondary-classes-grade-9-10',
                'short_name' => 'Grade 9–10',
                'short_desc' => 'Complete secondary education up to Grade 10 with focused SEE preparation, regular examinations and career guidance.',
                'description' => '<p>Secondary classes (Grade 9–10) complete the school program up to the Secondary Education Examination (SEE). Students follow the national curriculum with regular tests, revision support and guidance for further studies after Grade 10.</p>',
                'duration' => 'Per Academic Year',
                'language' => 'English / Nepali',
                'location' => 'On Campus',
            ],
        ];

        foreach ($levels as $index => $level) {
            Course::firstOrCreate(['slug' => $level['slug']], $level + [
                'course_category_id' => null,
                'image' => null,
                'fee' => null,
                'lessons' => null,
                'seats' => null,
                'skill_level' => null,
                'rating' => null,
                'rating_count' => 0,
                'is_active' => true,
                'sort_order' => $index,
            ]);
        }

        $programs = Menu::whereNull('parent_id')->where('name', 'PROGRAMS')->first();
        if ($programs) {
            $child = Menu::where('parent_id', $programs->id)
                ->where(function ($q) {
                    $q->where('link', '/courses')->orWhere('name', 'All Courses')->orWhere('name', 'All Classes');
                })->first();

            if (! $child) {
                $child = new Menu();
                $child->parent_id = $programs->id;
                $child->sn = 0;
                $child->save();
            }
            $child->name = 'All Classes';
            $child->link = '/courses';
            $child->is_header = 0;
            $child->save();
        }
    }
}
