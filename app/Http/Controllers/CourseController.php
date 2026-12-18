<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $categories = CourseCategory::orderBy('sort_order')->orderBy('name')->get();
        $selected = $request->query('category');

        $query = Course::active()->with('category');
        if ($selected) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $selected));
        }
        $courses = $query->paginate(9)->withQueryString();
        $teamPreview = \App\Models\Team::latest()->take(4)->get(['id', 'name', 'designation', 'image']);

        return view('theme2.pages.courses.index', compact('courses', 'categories', 'selected', 'teamPreview'));
    }

    public function show(string $slug)
    {
        $course = Course::active()->with('category')
            ->where(fn ($q) => $q->where('slug', $slug)->orWhere('id', is_numeric($slug) ? (int) $slug : 0))
            ->firstOrFail();

        $others = Course::active()->with('category')
            ->whereKeyNot($course->id)
            ->when($course->course_category_id, fn ($q) => $q->where('course_category_id', $course->course_category_id))
            ->take(4)->get();

        if ($others->count() < 4) {
            $others = $others->merge(
                Course::active()->with('category')->whereKeyNot($course->id)->whereNotIn('id', $others->pluck('id'))
                    ->take(4 - $others->count())->get()
            );
        }

        return view('theme2.pages.courses.show', compact('course', 'others'));
    }
}
