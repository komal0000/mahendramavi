@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Fixed Assets</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media print{.page-sidebar,.page-header,.page-footer,.no-print{display:none !important}.page-container{margin:0 !important;padding:0 !important}}</style>@endsection
@section('content')
    <div class="card shadow mb-4 no-print"><div class="card-body">
        <div class="d-flex justify-content-between flex-wrap">
            <h5>Fixed Asset Register</h5>
            <a class="btn btn-primary" href="{{ route('admin.accounting.assets.add') }}">Add Asset</a>
        </div>
        <form method="GET" class="row mt-3">
            <div class="col-12 col-md-3">@include('partials.date-picker', ['id' => 'asset-asof', 'name' => 'as_of', 'value' => $asOf])</div>
            <div class="col-12 col-md-3 d-flex align-items-end"><button class="btn btn-primary mr-2">Recalculate</button><button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button></div>
        </form>
        <p class="text-muted mt-2">Straight-line depreciation, monthly. Total book value at {{ $asOf }}: <strong>Rs {{ number_format($totalBook, 2) }}</strong></p>
    </div></div>

    <div class="card shadow"><div class="card-body">
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Code</th><th style="text-align:left">Asset</th><th>Purchased</th><th>Cost</th><th>Life</th><th>Monthly Dep.</th><th>Accumulated</th><th>Book Value</th><th>Location</th><th></th></tr>
            @forelse ($assets as $a)
                <tr><td>{{ $a->asset_code ?? '—' }}</td><td style="text-align:left">{{ $a->name }}</td><td>{{ $a->purchase_date->format('Y-m-d') }}</td><td>{{ number_format((float) $a->cost, 2) }}</td><td>{{ $a->life_years }} yrs</td><td>{{ number_format($a->monthly, 2) }}</td><td>{{ number_format($a->accumulated, 2) }}</td><td><strong>{{ number_format($a->book_value, 2) }}</strong></td><td>{{ $a->location }}</td>
                <td><a class="btn btn-sm btn-warning" href="{{ route('admin.accounting.assets.edit', $a) }}">Edit</a></td></tr>
            @empty <tr><td colspan="10" class="text-muted">No fixed assets registered yet.</td></tr> @endforelse
        </table></div>
    </div></div>
@endsection
