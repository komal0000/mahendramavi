@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Party Statement</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow mb-4 no-print"><div class="card-body">
        <form method="GET" class="row">
            <div class="col-12 col-md-4 mb-3"><label>Party</label>
                <select name="party_id" class="form-control" required>
                    <option value="">Select party</option>
                    @foreach ($parties as $p)<option value="{{ $p->id }}" {{ $party && $party->id === $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ ucfirst($p->type) }})</option>@endforeach
                </select></div>
            <div class="col-12 col-md-3 mb-3"><label>From</label>@include('partials.date-picker', ['id' => 'ps-from', 'name' => 'from', 'value' => $from])</div>
            <div class="col-12 col-md-3 mb-3"><label>To</label>@include('partials.date-picker', ['id' => 'ps-to', 'name' => 'to', 'value' => $to])</div>
            <div class="col-12 col-md-2 mb-3 d-flex align-items-end"><button class="btn btn-primary">View Statement</button></div>
        </form>
    </div></div>

    @if ($statement)
        <div class="card shadow"><div class="card-body">
            <h5>Statement — {{ $statement['party']->name }} <span class="text-muted">({{ $from }} – {{ $to }})</span></h5>
            <p class="text-muted">
                {{ ucfirst($statement['party']->type) }}
                @if ($statement['party']->pan_no) · PAN {{ $statement['party']->pan_no }} @endif
                @if ($statement['party']->vat_no) · VAT {{ $statement['party']->vat_no }} @endif
                · Opening Rs {{ number_format((float) $statement['party']->opening_balance, 2) }} {{ ucfirst($statement['party']->opening_type) }}
            </p>
            <div class="table-responsive"><table class="table table-bordered w-100">
                <tr><th>Date</th><th>Voucher</th><th>Type</th><th style="text-align:left">Narration</th><th>Amount</th></tr>
                @forelse ($statement['vouchers'] as $v)
                    <tr><td>{{ $v->voucher_date->format('Y-m-d') }}</td><td><a href="{{ route('admin.accounting.vouchers.show', $v) }}">{{ $v->voucher_no }}</a></td><td>{{ ucfirst($v->type) }}</td><td style="text-align:left">{{ $v->narration }}</td><td>{{ number_format((float) $v->total_amount, 2) }}</td></tr>
                @empty <tr><td colspan="5" class="text-muted">No vouchers with this party in the period.</td></tr> @endforelse
                <tr><th colspan="4" style="text-align:right">Total voucher amount</th><th>{{ number_format($statement['total'], 2) }}</th></tr>
            </table></div>
        </div></div>
    @endif
@endsection
