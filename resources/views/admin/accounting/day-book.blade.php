@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Day Book</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow mb-4 no-print"><div class="card-body">
        <form method="GET" class="row">
            <div class="col-12 col-md-3 mb-3"><label>From</label>@include('partials.date-picker', ['id' => 'db-from', 'name' => 'from', 'value' => $from])</div>
            <div class="col-12 col-md-3 mb-3"><label>To</label>@include('partials.date-picker', ['id' => 'db-to', 'name' => 'to', 'value' => $to])</div>
            <div class="col-12 col-md-3 mb-3 d-flex align-items-end">
                <button class="btn btn-primary mr-2">View Day Book</button>
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button>
            </div>
        </form>
    </div></div>

    <div class="card shadow"><div class="card-body">
        <h5>Day Book (Journal Register) <span class="text-muted">{{ $from }} – {{ $to }}</span></h5>
        <div class="table-responsive"><table class="table table-bordered table-sm w-100">
            <tr><th>Date</th><th>Voucher</th><th style="text-align:left">Account</th><th>Party</th><th style="text-align:left">Narration</th><th>Debit</th><th>Credit</th></tr>
            @forelse ($rows as $r)
                <tr><td>{{ $r['date'] }}</td><td><a href="{{ route('admin.accounting.vouchers.show', $r['voucher_id']) }}">{{ $r['voucher_no'] }}</a></td><td style="text-align:left">{{ $r['account'] }}</td><td>{{ $r['party'] ?? '—' }}</td><td style="text-align:left">{{ $r['narration'] }}</td><td>{{ $r['debit'] ? number_format($r['debit'], 2) : '' }}</td><td>{{ $r['credit'] ? number_format($r['credit'], 2) : '' }}</td></tr>
            @empty <tr><td colspan="7" class="text-muted">No entries in this period.</td></tr> @endforelse
        </table></div>
    </div></div>
@endsection
