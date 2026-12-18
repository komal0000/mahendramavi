@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item"><a href="{{ route('admin.course.index') }}">Courses</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.course.categories.index') }}">Categories</a></li>
    <li class="breadcrumb-item active">{{ isset($category) ? 'Edit' : 'Add' }}</li>
@endsection
@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <h5>{{ isset($category) ? 'Edit Category' : 'Add Category' }}</h5>
            @if ($errors->any())
                <div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>
            @endif
            <form method="POST" action="{{ isset($category) ? route('admin.course.categories.edit', $category) : route('admin.course.categories.add') }}">
                @csrf
                <div class="form-group">
                    <label>Name *</label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name', $category->name ?? '') }}">
                </div>
                <div class="form-group">
                    <label>Slug (leave blank to auto-generate)</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug ?? '') }}">
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                </div>
                <button type="submit" class="btn btn-primary">{{ isset($category) ? 'Update Category' : 'Add Category' }}</button>
                <a href="{{ route('admin.course.categories.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection
