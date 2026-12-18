@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item"><a href="{{ route('admin.teacher.index') }}">Teachers</a></li>
    <li class="breadcrumb-item active">{{ isset($teacher) ? 'Edit' : 'Add' }}</li>
@endsection
@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <h5>{{ isset($teacher) ? 'Edit Teacher' : 'Add Teacher' }}</h5>
            @if ($errors->any())
                <div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>
            @endif
            <form method="POST" action="{{ isset($teacher) ? route('admin.teacher.edit', $teacher) : route('admin.teacher.add') }}">
                @csrf
                <div class="form-group">
                    <label>Name</label>
                    <input name="name" class="form-control" required value="{{ old('name', $teacher->name ?? '') }}">
                </div>
                <div class="form-group">
                    <label>Email (login)</label>
                    <input name="email" type="email" class="form-control" required value="{{ old('email', $teacher->email ?? '') }}">
                </div>
                <div class="form-group">
                    <label>Password {{ isset($teacher) ? '(leave blank to keep current password)' : '' }}</label>
                    <input name="password" type="password" class="form-control" {{ isset($teacher) ? '' : 'required' }}>
                </div>

                <div class="form-group">
                    <label>Classes this teacher may mark attendance for</label>
                    <p class="text-muted mb-1">Tick a whole level, or specific sections of a level.</p>
                    @php
                        $assigned = collect(old('classes', isset($teacher) ? $teacher->teacherClasses->map(fn ($c) => $c->level_id . ':' . ($c->section_id ?? ''))->all() : []));
                    @endphp
                    @foreach ($levels as $level)
                        <div class="border rounded p-2 mb-2">
                            <div class="custom-control custom-control-inline">
                                <input type="checkbox" class="custom-control-input" id="lvl-{{ $level->id }}"
                                       name="classes[]" value="{{ $level->id }}"
                                       {{ $assigned->contains($level->id . ':') ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="lvl-{{ $level->id }}">{{ $level->title }} (all sections)</label>
                            </div>
                            @foreach ($level->sections as $section)
                                <div class="custom-control custom-control-inline ml-3">
                                    <input type="checkbox" class="custom-control-input" id="sec-{{ $section->id }}"
                                           name="classes[]" value="{{ $level->id }}:{{ $section->id }}"
                                           {{ $assigned->contains($level->id . ':' . $section->id) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="sec-{{ $section->id }}">{{ $section->title }}</label>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <button class="btn btn-primary">{{ isset($teacher) ? 'Update Teacher' : 'Add Teacher' }}</button>
                <a class="btn btn-secondary" href="{{ route('admin.teacher.index') }}">Cancel</a>
            </form>
        </div>
    </div>
@endsection
