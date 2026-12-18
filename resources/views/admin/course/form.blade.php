@extends('admin.layout.app')
@section('css')
    <link rel="stylesheet" href="{{ vasset('admin/plugins/drophify/css/dropify.min.css') }}">
    <style>
        label { font-weight: 600; color: black; margin-top: 5px; }
        .form-control, .tox { border-radius: 5px !important; }
    </style>
@endsection
@section('s-title')
    <li class="breadcrumb-item"><a href="{{ route('admin.course.index') }}">Courses</a></li>
    <li class="breadcrumb-item active">{{ isset($course) ? 'Edit' : 'Add' }}</li>
@endsection
@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <h5>{{ isset($course) ? 'Edit Course' : 'Add Course' }}</h5>
            @if ($errors->any())
                <div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>
            @endif
            <form method="POST" enctype="multipart/form-data"
                action="{{ isset($course) ? route('admin.course.edit', $course) : route('admin.course.add') }}">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <label for="photo">Feature Image</label>
                        <input type="file" name="photo" id="photo" accept="image/*">
                        @if (!empty($course->image))
                            <img src="{{ asset($course->image) }}" class="img-fluid mt-2 rounded" alt="">
                        @endif
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="title">Title *</label>
                            <input type="text" name="title" id="title" class="form-control" required
                                value="{{ old('title', $course->title ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label for="slug">Slug (leave blank to auto-generate)</label>
                            <input type="text" name="slug" id="slug" class="form-control"
                                value="{{ old('slug', $course->slug ?? '') }}" placeholder="e.g. plus-two-science">
                        </div>
                        <div class="form-group">
                            <label for="course_category_id">Category</label>
                            <select name="course_category_id" id="course_category_id" class="form-control">
                                <option value="">— None —</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('course_category_id', $course->course_category_id ?? '') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="short_name">Short Name / Category Label</label>
                            <input type="text" name="short_name" id="short_name" class="form-control"
                                value="{{ old('short_name', $course->short_name ?? '') }}">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="short_desc">Short Description (shown on cards)</label>
                    <textarea name="short_desc" id="short_desc" rows="3" class="form-control">{{ old('short_desc', $course->short_desc ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="description">Full Description</label>
                    <textarea name="description" id="description" rows="10" class="form-control desc">{{ old('description', $course->description ?? '') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-3 form-group">
                        <label for="fee">Fee (e.g. Rs. 75,000 / year)</label>
                        <input type="text" name="fee" id="fee" class="form-control" value="{{ old('fee', $course->fee ?? '') }}">
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="duration">Duration (e.g. 2 Years)</label>
                        <input type="text" name="duration" id="duration" class="form-control" value="{{ old('duration', $course->duration ?? '') }}">
                    </div>
                    <div class="col-md-2 form-group">
                        <label for="lessons">Lessons</label>
                        <input type="number" name="lessons" id="lessons" min="0" class="form-control" value="{{ old('lessons', $course->lessons ?? '') }}">
                    </div>
                    <div class="col-md-2 form-group">
                        <label for="seats">Seats</label>
                        <input type="number" name="seats" id="seats" min="0" class="form-control" value="{{ old('seats', $course->seats ?? '') }}">
                    </div>
                    <div class="col-md-2 form-group">
                        <label for="rating">Rating (0–5)</label>
                        <input type="number" name="rating" id="rating" min="0" max="5" step="0.1" class="form-control" value="{{ old('rating', $course->rating ?? '') }}">
                    </div>
                </div>
                <hr>
                <h6>Eduka-style Course Parameters</h6>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label for="instructor_name">Instructor / Teacher Name</label>
                        <input type="text" name="instructor_name" id="instructor_name" class="form-control" value="{{ old('instructor_name', $course->instructor_name ?? '') }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="instructor_photo_file">Instructor Photo</label>
                        <input type="file" name="instructor_photo_file" id="instructor_photo_file" accept="image/*" class="form-control-file">
                        @if (!empty($course->instructor_photo))
                            <img src="{{ asset($course->instructor_photo) }}" class="mt-2 rounded-circle" style="width:56px;height:56px;object-fit:cover" alt="">
                        @endif
                    </div>
                    <div class="col-md-2 form-group">
                        <label for="students_enrolled">Students Enrolled</label>
                        <input type="number" name="students_enrolled" id="students_enrolled" min="0" class="form-control" value="{{ old('students_enrolled', $course->students_enrolled ?? '') }}">
                    </div>
                    <div class="col-md-2 form-group">
                        <label for="quizzes">Quizzes</label>
                        <input type="number" name="quizzes" id="quizzes" min="0" class="form-control" value="{{ old('quizzes', $course->quizzes ?? '') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label for="language">Language</label>
                        <input type="text" name="language" id="language" class="form-control" placeholder="English" value="{{ old('language', $course->language ?? '') }}">
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="skill_level">Skill Level</label>
                        <input type="text" name="skill_level" id="skill_level" class="form-control" placeholder="Basic / Intermediate / Advanced" value="{{ old('skill_level', $course->skill_level ?? '') }}">
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="location">Location / Mode</label>
                        <input type="text" name="location" id="location" class="form-control" placeholder="On Campus / Online" value="{{ old('location', $course->location ?? '') }}">
                    </div>
                    <div class="col-md-3 form-group">
                        <label class="d-block">&nbsp;</label>
                        <div class="custom-control custom-control-inline">
                            <input type="checkbox" class="custom-control-input" id="has_certificate" name="has_certificate" value="1" {{ old('has_certificate', $course->has_certificate ?? false) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="has_certificate">Certificate</label>
                        </div>
                        <div class="custom-control custom-control-inline">
                            <input type="checkbox" class="custom-control-input" id="has_assessments" name="has_assessments" value="1" {{ old('has_assessments', $course->has_assessments ?? false) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="has_assessments">Assessments</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label for="rating_count">Rating Count</label>
                        <input type="number" name="rating_count" id="rating_count" min="0" class="form-control" value="{{ old('rating_count', $course->rating_count ?? 0) }}">
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="sort_order">Sort Order</label>
                        <input type="number" name="sort_order" id="sort_order" min="0" class="form-control" value="{{ old('sort_order', $course->sort_order ?? 0) }}">
                    </div>
                    <div class="col-md-3 form-group">
                        <label class="d-block">&nbsp;</label>
                        <div class="custom-control custom-control-inline">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                                {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active (visible on website)</label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">{{ isset($course) ? 'Update Course' : 'Add Course' }}</button>
                <a href="{{ route('admin.course.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/tinymce@5.10.9/tinymce.min.js" referrerpolicy="origin"></script>
    @include('admin.partials.tinymce-upload')
    <script src="{{ vasset('admin/plugins/drophify/js/dropify.min.js') }}"></script>
    <script>
        pusoeInitTinyMCE('.desc');
        $('#photo').dropify();
    </script>
@endsection
