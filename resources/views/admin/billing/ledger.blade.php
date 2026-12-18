@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Student Fee Ledger</li>@endsection
@section('css')<style>td,th{text-align:center !important}.paid-badge{background:#d4edda}.partial-badge{background:#fff3cd}.unpaid-badge{background:#f8d7da} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow mb-4 no-print"><div class="card-body">
        <form method="GET" action="{{ route('admin.billing.ledger') }}" class="row">
            <div class="col-12 col-md-5 mb-3"><label>Student</label>
                <select name="student_id" class="form-control" onchange="this.form.submit()">
                    <option value="">Select student</option>
                    @foreach ($students as $s)<option value="{{ $s->id }}" {{ (int) request('student_id') === $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach
                </select></div>
            <div class="col-12 col-md-5 mb-3"><label>Academic Year</label>
                <select name="academic_year_id" class="form-control" onchange="this.form.submit()">
                    <option value="">All years</option>
                    @foreach ($academicYears as $ay)<option value="{{ $ay->id }}" {{ (int) $academicYearId === $ay->id ? 'selected' : '' }}>{{ $ay->title }}</option>@endforeach
                </select></div>
            <div class="col-12 col-md-2 mb-3 d-flex align-items-end"><button type="button" class="btn btn-outline-secondary btn-block" onclick="window.print()">Print Ledger</button></div>
        </form>
    </div></div>

    @if ($student)
        <div class="card shadow mb-3"><div class="card-body">
            <h5>{{ $student->name }} — Fee Ledger</h5>
            @if (!empty($discounts))
                <p class="mb-1">Discount schemes: @foreach ($discounts as $d)<span class="badge badge-success">{{ $d->scheme->label() }}</span> @endforeach</p>
            @endif
            <div class="row text-center mt-3">
                @foreach ([['Gross', $totals['gross']], ['Discount', $totals['discount']], ['Net Due', $totals['net']], ['Paid', $totals['paid']], ['Outstanding', $totals['outstanding']], ['Advance Credit', $totals['credit']]] as [$label, $v])
                    <div class="col-6 col-md-2 mb-2"><div class="border rounded py-2"><div class="text-muted small">{{ $label }}</div><strong>Rs {{ number_format($v, 2) }}</strong></div></div>
                @endforeach
            </div>
        </div></div>

        <div class="card shadow mb-4"><div class="card-body">
            <h6>Invoices (FIFO order — oldest due first)</h6>
            <div class="table-responsive"><table class="table table-bordered w-100">
                <tr><th>Due</th><th>Invoice</th><th>Period</th><th>Gross</th><th>Discount</th><th>Net</th><th>Paid</th><th>Balance</th><th>Status</th></tr>
                @forelse ($invoices as $inv)
                    <tr>
                        <td>{{ $inv->due_date->format('Y-m-d') }}</td>
                        <td style="text-align:left">{{ $inv->title }}<br><small class="text-muted">{{ $inv->items->map(fn ($i) => $i->head_name . ': ' . number_format((float) $i->amount, 2) . ((float) $i->discount_amount > 0 ? ' (-' . number_format((float) $i->discount_amount, 2) . ')' : ''))->implode(', ') }}</small></td>
                        <td>{{ $inv->period_start?->format('Y-m-d') }} – {{ $inv->period_end?->format('Y-m-d') }}</td>
                        <td>{{ number_format((float) $inv->gross_amount, 2) }}</td><td>{{ number_format((float) $inv->discount_amount, 2) }}</td><td>{{ number_format((float) $inv->net_amount, 2) }}</td>
                        <td>{{ number_format((float) $inv->paid_amount, 2) }}</td><td><strong>{{ number_format($inv->balance(), 2) }}</strong></td>
                        <td class="{{ $inv->status }}-badge">{{ ucfirst($inv->status) }}</td>
                    </tr>
                @empty <tr><td colspan="9" class="text-muted">No invoices generated for this student/year.</td></tr> @endforelse
            </table></div>
        </div></div>

        <div class="card shadow"><div class="card-body">
            <h6>Payments &amp; FIFO Allocation</h6>
            @forelse ($payments as $p)
                <div class="border rounded p-2 mb-2">
                    <strong><a href="{{ route('admin.billing.receipt', $p) }}">{{ $p->receipt_no }}</a></strong> · {{ $p->paid_date->format('Y-m-d') }} · {{ $p->method }} · <strong>Rs {{ number_format((float) $p->amount, 2) }}</strong>
                    @if ($p->unallocated() > 0)<span class="badge badge-warning">Credit left: Rs {{ number_format($p->unallocated(), 2) }}</span>@endif
                    <div class="text-muted small mt-1">
                        @forelse ($p->allocations as $a) → {{ $a->invoice->title ?? 'Invoice #' . $a->invoice_id }}: Rs {{ number_format((float) $a->amount, 2) }} @empty Allocated entirely as advance credit. @endforelse
                    </div>
                </div>
            @empty <p class="text-muted mb-0">No payments yet.</p> @endforelse
        </div></div>
    @endif
@endsection
