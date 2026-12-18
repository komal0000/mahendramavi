@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item"><a href="{{ route('admin.accounting.parties') }}">Parties</a></li><li class="breadcrumb-item active">{{ isset($party) ? 'Edit' : 'Add' }}</li>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <h5>{{ isset($party) ? 'Edit' : 'Add' }} Party</h5>
        @if ($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif
        <form method="POST" action="{{ isset($party) ? route('admin.accounting.parties.edit', $party) : route('admin.accounting.parties.add') }}">
            @csrf
            <div class="row">
                <div class="col-12 col-md-4 mb-3"><label>Name</label><input name="name" class="form-control" required value="{{ old('name', $party->name ?? '') }}"></div>
                <div class="col-12 col-md-3 mb-3"><label>Type</label><select name="type" class="form-control">@foreach (\App\Models\Party::TYPES as $t)<option value="{{ $t }}" {{ old('type', $party->type ?? 'other') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>@endforeach</select></div>
                <div class="col-12 col-md-3 mb-3"><label>Phone</label><input name="phone" class="form-control" value="{{ old('phone', $party->phone ?? '') }}"></div>
                <div class="col-12 col-md-2 mb-3"><label>Email</label><input name="email" type="email" class="form-control" value="{{ old('email', $party->email ?? '') }}"></div>
                <div class="col-12 col-md-2 mb-3"><label>PAN No</label><input name="pan_no" class="form-control" value="{{ old('pan_no', $party->pan_no ?? '') }}" placeholder="9-digit PAN"></div>
                <div class="col-12 col-md-2 mb-3"><label>VAT No</label><input name="vat_no" class="form-control" value="{{ old('vat_no', $party->vat_no ?? '') }}" placeholder="If VAT registered"></div>
                <div class="col-12 col-md-5 mb-3"><label>Address</label><input name="address" class="form-control" value="{{ old('address', $party->address ?? '') }}"></div>
                <div class="col-12 col-md-3 mb-3"><label>Opening Balance</label><input name="opening_balance" type="number" min="0" step="0.01" class="form-control" value="{{ old('opening_balance', $party->opening_balance ?? 0) }}"></div>
                <div class="col-12 col-md-2 mb-3"><label>Opening Side</label><select name="opening_type" class="form-control"><option value="debit" {{ old('opening_type', $party->opening_type ?? 'debit') === 'debit' ? 'selected' : '' }}>Debit</option><option value="credit" {{ old('opening_type', $party->opening_type ?? '') === 'credit' ? 'selected' : '' }}>Credit</option></select></div>
                <div class="col-12 col-md-2 mb-3 d-flex align-items-end"><label class="custom-control custom-control-checkbox"><input type="checkbox" class="custom-control-input" name="active" value="1" {{ old('active', $party->active ?? true) ? 'checked' : '' }}><span class="custom-control-label">Active</span></label></div>
                <div class="col-12 mb-3"><label>Notes</label><textarea name="notes" class="form-control" rows="2">{{ old('notes', $party->notes ?? '') }}</textarea></div>
            </div>
            <button class="btn btn-primary">Save Party</button>
            <a class="btn btn-secondary" href="{{ route('admin.accounting.parties') }}">Cancel</a>
        </form>
    </div></div>
@endsection
