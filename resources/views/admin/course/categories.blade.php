@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item"><a href="{{ route('admin.course.index') }}">Courses</a></li>
    <li class="breadcrumb-item active">Categories</li>
@endsection
@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Course Categories</h5>
                <a href="{{ route('admin.course.categories.add') }}" class="btn btn-sm btn-primary">Add Category</a>
            </div>
            @if (session('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif
            <p class="text-muted">Deleting a category does not delete its courses — they become uncategorized.</p>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr><th>Name</th><th>Slug</th><th>Courses</th><th>Sort</th><th style="width:170px">Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td>{{ $category->slug }}</td>
                                <td>{{ $category->courses_count }}</td>
                                <td>{{ $category->sort_order }}</td>
                                <td>
                                    <a href="{{ route('admin.course.categories.edit', $category) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.course.categories.delete', $category) }}" class="d-inline"
                                        onsubmit="return confirm('Delete this category? Courses in it will become uncategorized.')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">No categories yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
