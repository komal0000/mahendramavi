@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Parties</li>@endsection
@section('css')<style>td,th{text-align:center !important}</style>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <div class="d-flex justify-content-between mb-3"><h5>Parties</h5><a class="btn btn-primary" href="{{ route('admin.accounting.parties.add') }}">Add Party</a></div>
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Name</th><th>Type</th><th>Phone</th><th>Email</th><th>Address</th><th>Opening</th><th>Active</th><th></th></tr>
            @forelse ($parties as $p)
                <tr><td>{{ $p->name }}</td><td>{{ ucfirst($p->type) }}</td><td>{{ $p->phone }}</td><td>{{ $p->email }}</td><td style="text-align:left">{{ $p->address }}</td>
                <td">{{ number_format((float) $p->opening_balance, 2) }} {{ ucfirst($p->opening_type) }}</td><td>{{ $p->active ? 'Yes' : 'No' }}</td>
                <td><a class="btn btn-sm btn-warning" href="{{ route('admin.accounting.parties.edit', $p) }}">Edit</a>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.accounting.vouchers', ['party_id' => $p->id]) }}">Vouchers</a></td></tr>
            @empty <tr><td colspan="8" class="text-muted">No parties yet — vendors, customers, guardians, staff…</td></tr> @endforelse
        </table></div>
    </div></div>
@endsection
