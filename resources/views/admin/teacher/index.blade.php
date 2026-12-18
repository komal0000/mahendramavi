@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item active">Teachers</li>
@endsection
@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Teachers</h5>
                <a class="btn btn-primary" href="{{ route('admin.teacher.add') }}">Add Teacher</a>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>Name</th><th>Email</th><th>Assigned Classes</th><th style="width:180px">Action</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($teachers as $teacher)
                        <tr>
                            <td>{{ $teacher->name }}</td>
                            <td>{{ $teacher->email }}</td>
                            <td>
                                @forelse ($teacher->teacherClasses as $class)
                                    <span class="badge badge-info">{{ $class->label() }}</span>
                                @empty
                                    <span class="text-muted">None assigned</span>
                                @endforelse
                            </td>
                            <td>
                                <a class="btn btn-sm btn-warning" href="{{ route('admin.teacher.edit', $teacher) }}">Edit / Classes</a>
                                <form method="POST" action="{{ route('admin.teacher.delete', $teacher) }}" style="display:inline" onsubmit="return confirm('Delete this teacher?')">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No teachers yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
