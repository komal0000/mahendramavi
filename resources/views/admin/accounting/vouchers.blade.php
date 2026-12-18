@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Vouchers</li>@endsection
@section('css')<style>td,th{text-align:center !important}</style>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <div class="d-flex justify-content-between flex-wrap mb-3">
            <h5>Vouchers</h5>
            <form method="GET" class="d-flex flex-wrap">
                <select name="fiscal_year" class="form-control mr-2 mb-2" style="width:auto" onchange="this.form.submit()">
                    <option value="">All fiscal years</option>
                    @foreach ($fiscalYears as $label)<option value="{{ $label }}" {{ request('fiscal_year') === $label ? 'selected' : '' }}>FY {{ $label }}</option>@endforeach
                </select>
                <select name="type" class="form-control mr-2 mb-2" style="width:auto" onchange="this.form.submit()">
                    <option value="">All types</option>
                    @foreach (\App\Models\Voucher::TYPES as $k => $label)<option value="{{ $k }}" {{ request('type') === $k ? 'selected' : '' }}>{{ $label }}</option>@endforeach
                </select>
                <select name="party_id" class="form-control mr-2 mb-2" style="width:auto" onchange="this.form.submit()">
                    <option value="">All parties</option>
                    @foreach ($parties as $p)<option value="{{ $p->id }}" {{ (int) request('party_id') === $p->id ? 'selected' : '' }}>{{ $p->name }}</option>@endforeach
                </select>
                <a class="btn btn-primary mb-2" href="{{ route('admin.accounting.vouchers.add') }}">New Voucher</a>
            </form>
        </div>
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Voucher No</th><th>Date</th><th>Type</th><th>Party</th><th>Narration</th><th>Amount</th><th>By</th></tr>
            @forelse ($vouchers as $v)
                <tr><td><a href="{{ route('admin.accounting.vouchers.show', $v) }}">{{ $v->voucher_no }}</a></td><td>{{ $v->voucher_date->format('Y-m-d') }}</td><td>{{ ucfirst($v->type) }}</td><td>{{ $v->party->name ?? '—' }}</td><td style="text-align:left">{{ $v->narration }}</td><td>{{ number_format((float) $v->total_amount, 2) }}</td><td>{{ $v->creator->name ?? '—' }}</td></tr>
            @empty <tr><td colspan="7" class="text-muted">No vouchers found.</td></tr> @endforelse
        </table></div>
        {{ $vouchers->links() }}
    </div></div>
@endsection
