<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('category')->orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.course.index', compact('courses'));
    }

    public function add(Request $request)
    {
        $categories = CourseCategory::orderBy('sort_order')->orderBy('name')->get();

        if ($request->getMethod() === 'POST') {
            $data = $this->validated($request);
            $course = new Course($data);
            $course->slug = $this->uniqueSlug($data['title'], $data['slug'] ?? null);
            if ($request->hasFile('photo')) {
                $course->image = $request->photo->store('uploads/courses');
            }
            if ($request->hasFile('instructor_photo_file')) {
                $course->instructor_photo = $request->instructor_photo_file->store('uploads/courses/instructors');
            }
            $course->save();

            return redirect()->route('admin.course.index')->with('message', "Course {$course->title} added successfully.");
        }

        return view('admin.course.form', compact('categories'));
    }

    public function edit(Request $request, Course $course)
    {
        $categories = CourseCategory::orderBy('sort_order')->orderBy('name')->get();

        if ($request->getMethod() === 'POST') {
            $data = $this->validated($request, $course);
            $course->fill($data);
            $course->slug = $this->uniqueSlug($data['title'], $data['slug'] ?? null, $course->id);
            if ($request->hasFile('photo')) {
                $course->image = $request->photo->store('uploads/courses');
            }
            if ($request->hasFile('instructor_photo_file')) {
                $course->instructor_photo = $request->instructor_photo_file->store('uploads/courses/instructors');
            }
            $course->save();

            return redirect()->route('admin.course.index')->with('message', "Course {$course->title} updated successfully.");
        }

        return view('admin.course.form', compact('categories', 'course'));
    }

    public function delete(Course $course)
    {
        $title = $course->title;
        $course->delete();

        return redirect()->route('admin.course.index')->with('message', "Course {$title} deleted successfully.");
    }

    public function categories()
    {
        $categories = CourseCategory::withCount('courses')->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.course.categories', compact('categories'));
    }

    public function categoryAdd(Request $request)
    {
        if ($request->getMethod() === 'POST') {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:course_categories,slug',
                'sort_order' => 'nullable|integer|min:0',
            ]);
            $category = new CourseCategory([
                'name' => $data['name'],
                'slug' => $data['slug'] ? Str::slug($data['slug']) : Str::slug($data['name']),
                'sort_order' => $data['sort_order'] ?? 0,
            ]);
            $category->save();

            return redirect()->route('admin.course.categories')->with('message', "Category {$category->name} added successfully.");
        }

        return view('admin.course.category_form');
    }

    public function categoryEdit(Request $request, CourseCategory $category)
    {
        if ($request->getMethod() === 'POST') {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => ['nullable', 'string', 'max:255', Rule::unique('course_categories', 'slug')->ignore($category->id)],
                'sort_order' => 'nullable|integer|min:0',
            ]);
            $category->fill([
                'name' => $data['name'],
                'slug' => $data['slug'] ? Str::slug($data['slug']) : Str::slug($data['name']),
                'sort_order' => $data['sort_order'] ?? 0,
            ]);
            $category->save();

            return redirect()->route('admin.course.categories')->with('message', "Category {$category->name} updated successfully.");
        }

        return view('admin.course.category_form', compact('category'));
    }

    public function categoryDelete(CourseCategory $category)
    {
        $name = $category->name;
        $category->delete(); // courses keep existing; their category becomes null (FK nullOnDelete)

        return redirect()->route('admin.course.categories')->with('message', "Category {$name} deleted successfully.");
    }

    private function validated(Request $request, ?Course $course = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('courses', 'slug')->ignore($course?->id)],
            'course_category_id' => 'nullable|exists:course_categories,id',
            'short_name' => 'nullable|string|max:255',
            'short_desc' => 'nullable|string',
            'description' => 'nullable|string',
            'fee' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:255',
            'lessons' => 'nullable|integer|min:0',
            'seats' => 'nullable|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'rating_count' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'instructor_name' => 'nullable|string|max:255',
            'instructor_photo_file' => 'nullable|image|max:5120',
            'students_enrolled' => 'nullable|integer|min:0',
            'quizzes' => 'nullable|integer|min:0',
            'language' => 'nullable|string|max:255',
            'skill_level' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:5120',
        ]);

        return [
            'title' => $data['title'],
            'slug' => $data['slug'] ?? null,
            'course_category_id' => $data['course_category_id'] ?? null,
            'short_name' => $data['short_name'] ?? null,
            'short_desc' => $data['short_desc'] ?? null,
            'description' => $data['description'] ?? null,
            'fee' => $data['fee'] ?? null,
            'duration' => $data['duration'] ?? null,
            'lessons' => $data['lessons'] ?? null,
            'seats' => $data['seats'] ?? null,
            'rating' => $data['rating'] ?? null,
            'rating_count' => $data['rating_count'] ?? 0,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
            'instructor_name' => $data['instructor_name'] ?? null,
            'students_enrolled' => $data['students_enrolled'] ?? null,
            'quizzes' => $data['quizzes'] ?? null,
            'language' => $data['language'] ?? null,
            'skill_level' => $data['skill_level'] ?? null,
            'location' => $data['location'] ?? null,
            'has_certificate' => $request->boolean('has_certificate'),
            'has_assessments' => $request->boolean('has_assessments'),
        ];
    }

    private function uniqueSlug(string $title, ?string $slug, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $title) ?: 'course';
        $candidate = $base;
        $i = 2;
        while (Course::where('slug', $candidate)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $candidate = $base . '-' . $i++;
        }

        return $candidate;
    }
}
