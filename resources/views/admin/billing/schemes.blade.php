@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Discount Schemes</li>@endsection
@section('css')<style>td,th{text-align:center !important}</style>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <div class="d-flex justify-content-between mb-3"><h5>Discount &amp; Scholarship Schemes</h5><a class="btn btn-primary" href="{{ route('admin.billing.schemes.add') }}">Add Scheme</a></div>
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Name</th><th>Category</th><th>Discount</th><th>Applies To</th><th>Active</th><th></th></tr>
            @forelse ($schemes as $s)
                <tr><td>{{ $s->name }}</td><td>{{ \App\Models\DiscountScheme::CATEGORIES[$s->category] ?? $s->category }}</td>
                <td>{{ $s->type === 'percent' ? rtrim(rtrim(number_format((float) $s->value, 2), '0'), '.') . '%' : 'Rs ' . number_format((float) $s->value, 2) }}</td>
                <td>{{ $s->applies_to === 'tuition' ? 'Tuition only' : 'All fees' }}</td><td>{{ $s->active ? 'Yes' : 'No' }}</td>
                <td><a class="btn btn-sm btn-warning" href="{{ route('admin.billing.schemes.edit', $s) }}">Edit</a></td></tr>
            @empty <tr><td colspan="6" class="text-muted">No schemes yet. Common Nepal school schemes: Sibling, Merit/Topper, Girls, Dalit/Underprivileged, Poor, Martyr's Child, Disability, Staff Child.</td></tr> @endforelse
        </table></div>
    </div></div>
@endsection
