@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Billing</li>@endsection
@section('css')<style>td,th{text-align:center !important}</style>@endsection
@section('content')
    <div class="d-flex justify-content-between flex-wrap mb-3">
        <h4 class="mb-2">Billing Dashboard</h4>
        <form method="GET" class="d-flex">
            <select name="academic_year_id" class="form-control mr-2" onchange="this.form.submit()">
                @foreach ($academicYears as $ay)
                    <option value="{{ $ay->id }}" {{ (int) $academicYearId === $ay->id ? 'selected' : '' }}>{{ $ay->title }}</option>
                @endforeach
            </select>
            <a class="btn btn-primary" href="{{ route('admin.billing.payments') }}">Record Payment</a>
        </form>
    </div>

    <div class="row stats-row mb-3">
        @foreach ([['account_balance_wallet', 'Expected (after discount)', 'Rs ' . number_format($totals['net'], 2)], ['local_offer', 'Discounts Given', 'Rs ' . number_format($totals['discount'], 2)], ['payments', 'Collected', 'Rs ' . number_format($totals['paid'], 2)], ['warning', 'Outstanding', 'Rs ' . number_format($totals['outstanding'], 2)]] as [$icon, $title, $count])
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="card card-transparent stats-card h-100"><div class="card-body d-flex justify-content-between">
                    <div><h5 class="card-title">{{ $count }}</h5><p class="stats-text">{{ $title }}</p></div>
                    <div class="stats-icon change-success"><i class="material-icons">{{ $icon }}</i></div>
                </div></div>
            </div>
        @endforeach
    </div>

    <div class="card shadow mb-4"><div class="card-body">
        <h5>Grade-wise Collection</h5>
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Grade</th><th>Students</th><th>Net Expected</th><th>Discount</th><th>Collected</th><th>Outstanding</th></tr>
            @forelse ($summary as $row)
                <tr><td>{{ $row['level_title'] }}</td><td>{{ $row['students'] }}</td><td>{{ number_format($row['net'], 2) }}</td><td>{{ number_format($row['discount'], 2) }}</td><td>{{ number_format($row['paid'], 2) }}</td><td>{{ number_format($row['outstanding'], 2) }}</td></tr>
            @empty
                <tr><td colspan="6" class="text-muted">No fee structures/invoices for this year yet. <a href="{{ route('admin.billing.structures.add') }}">Create a fee structure</a>.</td></tr>
            @endforelse
        </table></div>
    </div></div>

    <div class="row">
        <div class="col-12 col-lg-6 mb-3"><div class="card shadow h-100"><div class="card-body">
            <h5>Top Defaulters <a class="float-right" href="{{ route('admin.billing.defaulters', ['academic_year_id' => $academicYearId]) }}">View all</a></h5>
            @forelse ($defaulters as $d)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><a href="{{ route('admin.billing.ledger', ['student_id' => $d['student_id'], 'academic_year_id' => $academicYearId]) }}">{{ $d['name'] }}</a> <small class="text-muted">{{ $d['class'] }}</small></span>
                    <strong>Rs {{ number_format($d['outstanding'], 2) }}</strong>
                </div>
            @empty <p class="text-muted mb-0">No outstanding dues. 🎉</p> @endforelse
        </div></div></div>
        <div class="col-12 col-lg-6 mb-3"><div class="card shadow h-100"><div class="card-body">
            <h5>Recent Payments</h5>
            @forelse ($recentPayments as $p)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><a href="{{ route('admin.billing.receipt', $p) }}">{{ $p->receipt_no }}</a> · {{ $p->student->name ?? '' }} <small class="text-muted">{{ $p->paid_date->format('Y-m-d') }} · {{ $p->method }}</small></span>
                    <strong>Rs {{ number_format((float) $p->amount, 2) }}</strong>
                </div>
            @empty <p class="text-muted mb-0">No payments yet.</p> @endforelse
        </div></div></div>
    </div>
@endsection
