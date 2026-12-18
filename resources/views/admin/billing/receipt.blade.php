@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Fee Receipt</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow"><div class="card-body" style="max-width:760px;margin:0 auto">
        <div class="text-center mb-3">
            <h4 class="mb-0">{{ config('app.name') }}</h4>
            <div class="text-muted">Fee Receipt</div>
        </div>
        <table class="table table-bordered w-100 mb-3">
            <tr><th style="width:35%">Receipt No</th><td>{{ $payment->receipt_no }}</td></tr>
            <tr><th>Student</th><td>{{ $payment->student->name ?? '' }}</td></tr>
            @php try { $bs = \App\Services\NepaliCalendar::formatBs($payment->paid_date->format('Y-m-d')); } catch (\Throwable $e) { $bs = null; } @endphp
            <tr><th>Date</th><td>{{ $payment->paid_date->format('Y-m-d') }}@if ($bs) ({{ $bs }})@endif</td></tr>
            <tr><th>Method</th><td>{{ ucfirst($payment->method) }}{{ $payment->reference_no ? ' · Ref: ' . $payment->reference_no : '' }}</td></tr>
            <tr><th>Received By</th><td>{{ $payment->receiver->name ?? '—' }}</td></tr>
            <tr><th>Amount Received</th><td><strong>Rs {{ number_format((float) $payment->amount, 2) }}</strong></td></tr>
        </table>

        <h6>Applied FIFO to:</h6>
        <table class="table table-bordered w-100 mb-3">
            <tr><th>Invoice</th><th>Due Date</th><th>Applied</th></tr>
            @forelse ($payment->allocations as $a)
                <tr><td style="text-align:left">{{ $a->invoice->title ?? 'Invoice #' . $a->invoice_id }}</td><td>{{ $a->invoice->due_date?->format('Y-m-d') }}</td><td>Rs {{ number_format((float) $a->amount, 2) }}</td></tr>
            @empty <tr><td colspan="3" class="text-muted">Not applied to any invoice yet (advance credit).</td></tr> @endforelse
            @if ($payment->unallocated() > 0)
                <tr><td colspan="2" style="text-align:right">Advance credit carried forward:</td><td><strong>Rs {{ number_format($payment->unallocated(), 2) }}</strong></td></tr>
            @endif
        </table>
        @if ($payment->remarks)<p><strong>Remarks:</strong> {{ $payment->remarks }}</p>@endif
        <div class="no-print mt-3">
            <button class="btn btn-primary" onclick="window.print()">Print Receipt</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.billing.ledger', ['student_id' => $payment->student_id]) }}">View Ledger</a>
        </div>
    </div></div>
@endsection
