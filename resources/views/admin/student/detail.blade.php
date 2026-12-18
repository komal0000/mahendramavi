@extends('admin.layout.app')
@section('page-option')
    <a href="{{ route('admin.student.update', ['id' => $student->id]) }}" class="btn btn-primary">Edit Student</a>
@endsection
@section('s-title')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.student.index') }}">Students</a>
    </li>
    <li class="breadcrumb-item active">
        {{ $student->name }}
    </li>
@endsection
@section('content')
    <div class="card shadow mb-3">
        <div class="card-header">
            <h5 class="mb-0">Student Profile</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @if (!empty($student->photo))
                    <div class="col-md-3 mb-3">
                        <img src="{{ asset($student->photo) }}" alt="{{ $student->name }}" class="img-fluid rounded border">
                    </div>
                @endif
                <div class="{{ !empty($student->photo) ? 'col-md-9' : 'col-md-12' }}">
                    <div class="row">
                        <div class="col-md-4 mb-2"><strong>Name:</strong> {{ $student->name }}</div>
                        <div class="col-md-4 mb-2">
                            <strong>House:</strong>
                            @if ($student->house)
                                <span class="badge" style="background:{{ $student->house->color }};color:#fff;">{{ $student->house->name }}</span>
                            @else
                                -
                            @endif
                        </div>
                        <div class="col-md-4 mb-2"><strong>Registration No:</strong> {{ $student->no ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><strong>Phone:</strong> {{ $student->phone ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><strong>Email:</strong> {{ $student->email ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><strong>Gender:</strong> {{ \App\Data::data['gender'][$student->gender] ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><strong>{{ config('app.citizen') }}:</strong> {{ $student->aadhar_no ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><strong>Height / Weight:</strong> {{ $student->height ?? '-' }} / {{ $student->weight ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><strong>IQ:</strong> {{ $student->iq ?? '-' }}</div>
                        <div class="col-md-12 mb-2">
                            <strong>Address:</strong>
                            {{ collect([$student->town, $student->block, $student->tehsil, $student->district, $student->state, $student->country, $student->pin])->filter()->implode(', ') ?: '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-3">
        <div class="card-header">
            <h5 class="mb-0">Parent &amp; Guardian Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-2"><strong>Father Name:</strong> {{ $student->father_name ?? '-' }}</div>
                <div class="col-md-4 mb-2"><strong>Father Phone:</strong> {{ $student->father_phone ?? '-' }}</div>
                <div class="col-md-4 mb-2"><strong>Father Occupation:</strong> {{ $student->father_occupation ?? '-' }}</div>
                <div class="col-md-4 mb-2"><strong>Mother Name:</strong> {{ $student->mother_name ?? '-' }}</div>
                <div class="col-md-4 mb-2"><strong>Mother Phone:</strong> {{ $student->mother_phone ?? '-' }}</div>
                <div class="col-md-4 mb-2"><strong>Mother Occupation:</strong> {{ $student->mother_occupation ?? '-' }}</div>
                <div class="col-md-4 mb-2"><strong>Guardian Name:</strong> {{ $student->gaurdian_name ?? '-' }}</div>
                <div class="col-md-4 mb-2"><strong>Guardian Phone:</strong> {{ $student->gaurdian_phone ?? '-' }}</div>
                <div class="col-md-4 mb-2"><strong>Guardian Occupation:</strong> {{ $student->gaurdian_occupation ?? '-' }}</div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-3">
        <div class="card-header">
            <h5 class="mb-0">Registrations</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Academic Year</th>
                        <th>{{ config('app.iscollage') ? 'Program' : 'Level' }}</th>
                        <th>{{ config('app.iscollage') ? 'Semester' : 'Section' }}</th>
                        <th>Roll No</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $registration)
                        <tr>
                            <td>{{ $registration->academic_year ?? '-' }}</td>
                            <td>{{ $registration->level ?? '-' }}</td>
                            <td>{{ $registration->section ?? '-' }}</td>
                            <td>{{ $registration->rollno ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No registrations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow mb-3">
        <div class="card-header">
            <h5 class="mb-0">Documents</h5>
        </div>
        <div class="card-body">
            @if ($docs->isEmpty())
                <p class="mb-0">No documents uploaded.</p>
            @else
                <div class="row">
                    @foreach ($docs as $doc)
                        <div class="col-md-3 mb-3">
                            <div class="border p-2 rounded">
                                <p class="font-weight-bold mb-2">{{ $doc->name ?: 'Document' }}</p>
                                <a href="{{ asset($doc->file) }}" target="_blank" class="btn btn-sm btn-outline-primary">View File</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
