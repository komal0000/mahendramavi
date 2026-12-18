@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Payments</li>@endsection
@section('css')<style>td,th{text-align:center !important}</style>@endsection
@section('content')
    <div class="card shadow mb-4"><div class="card-body">
        <h5>Record Payment <span class="text-muted">(allocated FIFO: oldest dues first)</span></h5>
        @if ($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif
        <form method="POST" action="{{ route('admin.billing.payments.store') }}">
            @csrf
            <div class="row">
                <div class="col-12 col-md-4 mb-3"><label>Student</label>
                    <select name="student_id" class="form-control" required>
                        <option value="">Select student</option>
                        @foreach ($students as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-2 mb-3"><label>Amount (Rs)</label><input name="amount" type="number" min="0.01" step="0.01" class="form-control" required></div>
                <div class="col-12 col-md-3 mb-3"><label>Date</label>
                    @include('partials.date-picker', ['id' => 'payment-date', 'name' => 'paid_date'])</div>
                <div class="col-12 col-md-3 mb-3"><label>Method</label>
                    <select name="method" class="form-control">
                        @foreach (\App\Models\FeePayment::METHODS as $m)<option value="{{ $m }}">{{ ucfirst($m) }}</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-4 mb-3"><label>Reference No (optional)</label><input name="reference_no" class="form-control" placeholder="Cheque / transaction no"></div>
                <div class="col-12 col-md-8 mb-3"><label>Remarks</label><input name="remarks" class="form-control"></div>
            </div>
            <button class="btn btn-primary btn-block d-md-inline-block">Record &amp; Allocate FIFO</button>
            <p class="text-muted mt-2 mb-0">If the amount exceeds dues, the excess stays as advance credit and is used for future invoices.</p>
        </form>
    </div></div>

    <div class="card shadow"><div class="card-body">
        <h5>Recent Payments</h5>
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Receipt</th><th>Date</th><th>Student</th><th>Method</th><th>Amount</th><th>Credit Left</th></tr>
            @forelse ($recentPayments as $p)
                <tr><td><a href="{{ route('admin.billing.receipt', $p) }}">{{ $p->receipt_no }}</a></td><td>{{ $p->paid_date->format('Y-m-d') }}</td><td>{{ $p->student->name ?? '' }}</td><td>{{ $p->method }}</td><td>{{ number_format((float) $p->amount, 2) }}</td><td>{{ number_format($p->unallocated(), 2) }}</td></tr>
            @empty <tr><td colspan="6" class="text-muted">No payments yet.</td></tr> @endforelse
        </table></div>
        {{ $recentPayments->links() }}
    </div></div>
@endsection
