@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item active">Courses</li>
@endsection
@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Courses</h5>
                <div>
                    <a href="{{ route('admin.course.categories.index') }}" class="btn btn-sm btn-outline-primary">Categories</a>
                    <a href="{{ route('admin.course.add') }}" class="btn btn-sm btn-primary">Add Course</a>
                </div>
            </div>
            @if (session('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width:80px">Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Fee</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th style="width:170px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <td>
                                    @if ($course->image)
                                        <img src="{{ asset($course->image) }}" style="width:64px;height:44px;object-fit:cover;border-radius:6px" alt="">
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $course->title }}</strong><br>
                                    <small class="text-muted">/{{ $course->slug }}</small>
                                </td>
                                <td>{{ $course->category->name ?? '—' }}</td>
                                <td>{{ $course->fee ?? '—' }}</td>
                                <td>{{ $course->duration ?? '—' }}</td>
                                <td>{{ $course->is_active ? 'Active' : 'Hidden' }}</td>
                                <td>
                                    <a href="{{ route('admin.course.edit', $course) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.course.delete', $course) }}" class="d-inline"
                                        onsubmit="return confirm('Delete this course?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">No courses yet. Click “Add Course” to create one.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
