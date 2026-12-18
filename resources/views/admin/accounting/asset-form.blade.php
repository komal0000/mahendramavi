@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item"><a href="{{ route('admin.accounting.assets') }}">Fixed Assets</a></li><li class="breadcrumb-item active">{{ isset($asset) ? 'Edit' : 'Add' }}</li>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <h5>{{ isset($asset) ? 'Edit' : 'Add' }} Fixed Asset</h5>
        @if ($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif
        <form method="POST" action="{{ isset($asset) ? route('admin.accounting.assets.edit', $asset) : route('admin.accounting.assets.add') }}">
            @csrf
            <div class="row">
                <div class="col-12 col-md-4 mb-3"><label>Name</label><input name="name" class="form-control" required value="{{ old('name', $asset->name ?? '') }}"></div>
                <div class="col-12 col-md-2 mb-3"><label>Asset Code</label><input name="asset_code" class="form-control" value="{{ old('asset_code', $asset->asset_code ?? '') }}"></div>
                <div class="col-12 col-md-3 mb-3"><label>Purchase Date</label>
                    @include('partials.date-picker', ['id' => 'asset-purchase', 'name' => 'purchase_date', 'value' => old('purchase_date', isset($asset) ? \Carbon\Carbon::parse($asset->purchase_date)->format('Y-m-d') : '')])</div>
                <div class="col-12 col-md-3 mb-3"><label>Cost (Rs)</label><input name="cost" type="number" min="0" step="0.01" class="form-control" required value="{{ old('cost', $asset->cost ?? '') }}"></div>
                <div class="col-12 col-md-3 mb-3"><label>Salvage Value</label><input name="salvage_value" type="number" min="0" step="0.01" class="form-control" value="{{ old('salvage_value', $asset->salvage_value ?? 0) }}"></div>
                <div class="col-12 col-md-3 mb-3"><label>Life (years)</label><input name="life_years" type="number" min="1" max="50" class="form-control" required value="{{ old('life_years', $asset->life_years ?? 5) }}"></div>
                <div class="col-12 col-md-3 mb-3"><label>Asset Account</label>
                    <select name="account_id" class="form-control"><option value="">— None —</option>
                        @foreach ($accounts as $a)<option value="{{ $a->id }}" {{ (int) old('account_id', $asset->account_id ?? 0) === $a->id ? 'selected' : '' }}>{{ $a->code }} · {{ $a->name }}</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-3 mb-3"><label>Location</label><input name="location" class="form-control" value="{{ old('location', $asset->location ?? '') }}"></div>
                <div class="col-12 mb-3"><label>Notes</label><textarea name="notes" class="form-control" rows="2">{{ old('notes', $asset->notes ?? '') }}</textarea></div>
            </div>
            <button class="btn btn-primary">Save Asset</button>
            <a class="btn btn-secondary" href="{{ route('admin.accounting.assets') }}">Cancel</a>
        </form>
    </div></div>
@endsection
