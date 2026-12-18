@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Chart of Accounts</li>@endsection
@section('css')<style>td,th{text-align:center !important}</style>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <div class="d-flex justify-content-between flex-wrap mb-3">
            <h5>Chart of Accounts</h5>
            <div>
                <form method="GET" class="d-inline">
                    <select name="type" class="form-control d-inline-block" style="width:auto" onchange="this.form.submit()">
                        <option value="">All types</option>
                        @foreach (\App\Models\Account::TYPES as $t)<option value="{{ $t }}" {{ $typeFilter === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>@endforeach
                    </select>
                </form>
                <a class="btn btn-primary" href="{{ route('admin.accounting.accounts.add') }}">Add Account</a>
            </div>
        </div>
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Code</th><th>A/C Name</th><th>Type</th><th>Group</th><th>Opening</th><th>Balance</th><th>Active</th><th></th></tr>
            @forelse ($accounts as $a)
                <tr>
                    <td>{{ $a->code }}</td>
                    <td style="text-align:left">{{ $a->name }} @if($a->is_system)<span class="badge badge-secondary">system</span>@endif</td>
                    <td>{{ ucfirst($a->type) }}</td><td>{{ $a->parent->name ?? '—' }}</td>
                    <td>{{ number_format((float) $a->opening_balance, 2) }} {{ ucfirst($a->opening_type) }}</td>
                    <td><a href="{{ route('admin.accounting.ledger', ['account_id' => $a->id]) }}"><strong>{{ number_format(abs($a->balance), 2) }} {{ $a->normalSide() }}</strong></a></td>
                    <td>{{ $a->active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a class="btn btn-sm btn-warning" href="{{ route('admin.accounting.accounts.edit', $a) }}">Edit</a>
                        @unless($a->is_system)
                            <form method="POST" action="{{ route('admin.accounting.accounts.delete', $a) }}" style="display:inline" onsubmit="return confirm('Delete this account?')">
                            @csrf<button class="btn btn-sm btn-danger">Delete</button></form>
                        @endunless
                    </td>
                </tr>
            @empty <tr><td colspan="8" class="text-muted">No accounts.</td></tr> @endforelse
        </table></div>
    </div></div>
@endsection
