@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Student Discounts</li>@endsection
@section('content')
    <div class="card shadow mb-4"><div class="card-body">
        <h5>Assign Discount Schemes to a Student</h5>
        <form method="GET" action="{{ route('admin.billing.discounts') }}" class="row">
            <div class="col-12 col-md-5 mb-3"><label>Student</label>
                <select name="student_id" class="form-control" onchange="this.form.submit()">
                    <option value="">Select student</option>
                    @foreach ($students as $s)<option value="{{ $s->id }}" {{ (int) request('student_id') === $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach
                </select></div>
            <div class="col-12 col-md-5 mb-3"><label>Academic Year</label>
                <select name="academic_year_id" class="form-control" onchange="this.form.submit()">
                    @foreach ($academicYears as $ay)<option value="{{ $ay->id }}" {{ (int) $academicYearId === $ay->id ? 'selected' : '' }}>{{ $ay->title }}</option>@endforeach
                </select></div>
        </form>
    </div></div>

    @if ($student)
        <div class="card shadow"><div class="card-body">
            <h5>Discounts for {{ $student->name }}</h5>
            <p class="text-muted">Tick schemes to apply. Optional custom value overrides the scheme default for this student (leave blank = scheme value). Applies to invoices generated after saving.</p>
            @php $assignedIds = $assigned->pluck('discount_scheme_id')->all(); $customs = $assigned->pluck('custom_value', 'discount_scheme_id')->all(); @endphp
            <form method="POST" action="{{ route('admin.billing.discounts.save') }}">
                @csrf
                <input type="hidden" name="student_id" value="{{ $student->id }}">
                <input type="hidden" name="academic_year_id" value="{{ $academicYearId }}">
                @forelse ($schemes as $scheme)
                    <div class="border rounded p-2 mb-2 d-flex flex-wrap align-items-center">
                        <label class="custom-control custom-control-checkbox mr-3 mb-0" style="min-width:280px">
                            <input type="checkbox" class="custom-control-input" name="scheme_ids[]" value="{{ $scheme->id }}" {{ in_array($scheme->id, $assignedIds) ? 'checked' : '' }}>
                            <span class="custom-control-label">{{ $scheme->label() }} <small class="text-muted">· {{ \App\Models\DiscountScheme::CATEGORIES[$scheme->category] ?? $scheme->category }}</small></span>
                        </label>
                        <input type="number" min="0" step="0.01" name="custom_values[{{ $scheme->id }}]" class="form-control" style="max-width:170px" placeholder="Custom value (optional)" value="{{ $customs[$scheme->id] ?? '' }}">
                    </div>
                @empty <p class="text-muted">No active schemes. <a href="{{ route('admin.billing.schemes.add') }}">Create one</a>.</p> @endforelse
                <button class="btn btn-primary mt-2">Save Student Discounts</button>
            </form>
        </div></div>
    @endif
@endsection
