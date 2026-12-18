@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item"><a href="{{ route('admin.accounting.vouchers') }}">Vouchers</a></li><li class="breadcrumb-item active">{{ $voucher->voucher_no }}</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow"><div class="card-body" style="max-width:860px;margin:0 auto">
        <div class="text-center mb-3"><h4 class="mb-0">{{ config('app.name') }}</h4><div class="text-muted">{{ \App\Models\Voucher::TYPES[$voucher->type] ?? ucfirst($voucher->type) }} Voucher</div></div>
        <table class="table table-bordered w-100 mb-3">
            <tr><th style="width:30%">Voucher No</th><td>{{ $voucher->voucher_no }}</td></tr>
            <tr><th>Fiscal Year</th><td>{{ $voucher->fiscal_year }}</td></tr>
            @php try { $bs = \App\Services\NepaliCalendar::formatBs($voucher->voucher_date->format('Y-m-d')); } catch (\Throwable $e) { $bs = null; } @endphp
            <tr><th>Date</th><td>{{ $voucher->voucher_date->format('Y-m-d') }}@if ($bs) ({{ $bs }})@endif</td></tr>
            <tr><th>Party</th><td>{{ $voucher->party->name ?? '—' }}</td></tr>
            <tr><th>Created By</th><td>{{ $voucher->creator->name ?? '—' }}</td></tr>
            <tr><th>Narration</th><td>{{ $voucher->narration ?: '—' }}</td></tr>
        </table>
        <table class="table table-bordered w-100">
            <tr><th style="text-align:left">Account</th><th>Debit</th><th>Credit</th><th style="text-align:left">Narration</th></tr>
            @foreach ($voucher->lines as $line)
                <tr><td style="text-align:left">{{ $line->account->code }} · {{ $line->account->name }}</td><td>{{ (float) $line->debit > 0 ? number_format((float) $line->debit, 2) : '' }}</td><td>{{ (float) $line->credit > 0 ? number_format((float) $line->credit, 2) : '' }}</td><td style="text-align:left">{{ $line->narration }}</td></tr>
            @endforeach
            <tr><th style="text-align:right">Total</th><th>{{ number_format((float) $voucher->total_amount, 2) }}</th><th>{{ number_format((float) $voucher->total_amount, 2) }}</th><th></th></tr>
        </table>
        <div class="no-print">
            <button class="btn btn-primary" onclick="window.print()">Print Voucher</button>
            @if ($voucher->reversal_of_id)
                <span class="badge badge-warning">Reversal of {{ $voucher->reversalOf->voucher_no ?? 'voucher #' . $voucher->reversal_of_id }}</span>
            @elseif ($voucher->reversedBy)
                <span class="badge badge-secondary">Reversed by {{ $voucher->reversedBy->voucher_no }}</span>
            @else
                <form method="POST" action="{{ route('admin.accounting.vouchers.reverse', $voucher) }}" class="d-inline-block mt-3" onsubmit="return confirm('Create a reversal voucher for this voucher?')">
                    @csrf
                    <div class="input-group">
                        <input type="date" name="voucher_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required style="max-width:190px">
                        <button class="btn btn-outline-danger">Reverse Voucher</button>
                    </div>
                </form>
            @endif
        </div>
    </div></div>
@endsection
