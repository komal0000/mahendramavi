@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item"><a href="{{ route('admin.accounting.vouchers') }}">Vouchers</a></li><li class="breadcrumb-item active">New Voucher</li>@endsection
@section('css')<style>td,th{text-align:center !important} @media (max-width:767px){.page-content{padding:10px !important}.card-body{padding:14px !important}}</style>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <h5>New Voucher <span class="text-muted">(number auto-generated per fiscal year: {{ $fiscalYear['label'] }})</span></h5>
        @if ($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif
        <form method="POST" action="{{ route('admin.accounting.vouchers.add') }}" id="voucher-form">
            @csrf
            <div class="row">
                <div class="col-12 col-md-3 mb-3"><label>Date</label>
                    @include('partials.date-picker', ['id' => 'voucher-date', 'name' => 'voucher_date'])</div>
                <div class="col-12 col-md-3 mb-3"><label>Type</label>
                    <select name="type" class="form-control">@foreach (\App\Models\Voucher::TYPES as $k => $label)<option value="{{ $k }}" {{ old('type') === $k ? 'selected' : '' }}>{{ $label }}</option>@endforeach</select></div>
                <div class="col-12 col-md-3 mb-3"><label>Party <span class="text-muted">(optional)</span></label>
                    <select name="party_id" class="form-control"><option value="">— No party —</option>
                        @foreach ($parties as $p)<option value="{{ $p->id }}" {{ (int) old('party_id') === $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ ucfirst($p->type) }})</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-3 mb-3"><label>Narration</label><input name="narration" class="form-control" value="{{ old('narration') }}" placeholder="e.g. Paid office rent for Mangsir"></div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered w-100" id="lines-table">
                    <thead><tr><th style="width:38%">Account</th><th>Debit (Rs)</th><th>Credit (Rs)</th><th>Narration</th><th></th></tr></thead>
                    <tbody id="voucher-lines"></tbody>
                    <tfoot><tr>
                        <th style="text-align:right">Totals</th>
                        <th id="total-debit">0.00</th><th id="total-credit">0.00</th>
                        <th colspan="2" id="balance-msg" class="text-muted">Balanced ✓</th>
                    </tr></tfoot>
                </table>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary mb-3" onclick="addLine()">+ Add Line</button>
            <br>
            <button class="btn btn-primary btn-lg btn-block d-md-inline-block" id="save-voucher-btn">Save Voucher</button>
        </form>
    </div></div>
@endsection
@section('script')
<script>
    const accountsData = @json($accounts->map(fn ($a) => ['id' => $a->id, 'label' => $a->code . ' · ' . $a->name . ' (' . ucfirst($a->type) . ')'])->values());
    let lineIndex = 0;
    function accountOptions(selected) {
        return '<option value="">Select account</option>' + accountsData.map(a =>
            `<option value="${a.id}" ${a.id == selected ? 'selected' : ''}>${a.label}</option>`).join('');
    }
    function addLine(values) {
        values = values || {};
        const i = lineIndex++;
        const html = `<tr>
            <td><select class="form-control line-account" name="lines[${i}][account_id]">${accountOptions(values.account_id || '')}</select></td>
            <td><input type="number" min="0" step="0.01" class="form-control line-debit" name="lines[${i}][debit]" value="${values.debit || ''}" oninput="recalc()"></td>
            <td><input type="number" min="0" step="0.01" class="form-control line-credit" name="lines[${i}][credit]" value="${values.credit || ''}" oninput="recalc()"></td>
            <td><input class="form-control" name="lines[${i}][narration]" value="${values.narration || ''}"></td>
            <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove(); recalc();">✕</button></td>
        </tr>`;
        document.getElementById('voucher-lines').insertAdjacentHTML('beforeend', html);
        recalc();
    }
    function recalc() {
        let d = 0, c = 0;
        document.querySelectorAll('.line-debit').forEach(el => d += parseFloat(el.value || 0));
        document.querySelectorAll('.line-credit').forEach(el => c += parseFloat(el.value || 0));
        document.getElementById('total-debit').textContent = d.toFixed(2);
        document.getElementById('total-credit').textContent = c.toFixed(2);
        const msg = document.getElementById('balance-msg');
        const diff = Math.abs(d - c);
        if (diff < 0.005 && d > 0) { msg.textContent = 'Balanced ✓'; msg.className = 'text-success'; }
        else { msg.textContent = 'Not balanced — difference Rs ' + diff.toFixed(2); msg.className = 'text-danger'; }
    }
    // Restore old input after a validation error, else start with 2 lines.
    const oldLines = @json(old('lines', []));
    if (oldLines && Object.keys(oldLines).length) {
        Object.values(oldLines).forEach(l => addLine(l));
    } else {
        addLine(); addLine();
    }
</script>
@endsection
