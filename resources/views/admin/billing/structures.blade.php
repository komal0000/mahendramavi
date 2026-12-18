@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Fee Structures</li>@endsection
@section('css')<style>td,th{text-align:center !important}</style>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <div class="d-flex justify-content-between mb-3"><h5>Fee Structures (per Grade)</h5><a class="btn btn-primary" href="{{ route('admin.billing.structures.add') }}">Add Structure</a></div>
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Grade</th><th>Academic Year</th><th>Structure</th><th>Tuition</th><th>Custom Heads</th><th>Active</th><th></th></tr>
            @forelse ($structures as $s)
                <tr>
                    <td>{{ $s->level->title ?? $s->level_id }}</td><td>{{ $s->academicYear->title ?? $s->academic_year_id }}</td><td>{{ $s->name }}</td>
                    <td>Rs {{ number_format((float) $s->tuition_amount, 2) }} / {{ $s->tuition_frequency }}</td>
                    <td style="text-align:left">@forelse($s->heads as $h)<span class="badge badge-info">{{ $h->name }}: Rs {{ number_format((float) $h->amount, 2) }} ({{ str_replace('_', ' ', $h->frequency) }})</span> @empty <span class="text-muted">—</span> @endforelse</td>
                    <td>{{ $s->active ? 'Yes' : 'No' }}</td>
                    <td><a class="btn btn-sm btn-warning" href="{{ route('admin.billing.structures.edit', $s) }}">Edit</a></td>
                </tr>
            @empty <tr><td colspan="7" class="text-muted">No fee structures yet.</td></tr> @endforelse
        </table></div>
    </div></div>
@endsection
