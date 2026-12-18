@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item"><a href="{{ route('admin.accounting.accounts') }}">Chart of Accounts</a></li><li class="breadcrumb-item active">{{ isset($account) ? 'Edit' : 'Add' }}</li>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <h5>{{ isset($account) ? 'Edit' : 'Add' }} Account</h5>
        @if ($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif
        <form method="POST" action="{{ isset($account) ? route('admin.accounting.accounts.edit', $account) : route('admin.accounting.accounts.add') }}">
            @csrf
            <div class="row">
                <div class="col-12 col-md-3 mb-3"><label>Code</label><input name="code" class="form-control" required value="{{ old('code', $account->code ?? '') }}" placeholder="e.g. 1003"></div>
                <div class="col-12 col-md-4 mb-3"><label>Name</label><input name="name" class="form-control" required value="{{ old('name', $account->name ?? '') }}"></div>
                <div class="col-12 col-md-3 mb-3"><label>Type</label>
                    <select name="type" class="form-control">@foreach (\App\Models\Account::TYPES as $t)<option value="{{ $t }}" {{ old('type', $account->type ?? '') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>@endforeach</select></div>
                <div class="col-12 col-md-2 mb-3"><label>Group (parent)</label>
                    <select name="parent_id" class="form-control"><option value="">— None —</option>
                        @foreach ($parents as $p)<option value="{{ $p->id }}" {{ (int) old('parent_id', $account->parent_id ?? 0) === $p->id ? 'selected' : '' }}>{{ $p->code }} · {{ $p->name }} ({{ $p->type }})</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-5 mb-3"><label>Description</label><input name="description" class="form-control" value="{{ old('description', $account->description ?? '') }}"></div>
                <div class="col-12 col-md-3 mb-3"><label>Opening Balance</label><input name="opening_balance" type="number" min="0" step="0.01" class="form-control" value="{{ old('opening_balance', $account->opening_balance ?? 0) }}"></div>
                <div class="col-12 col-md-2 mb-3"><label>Opening Side</label><select name="opening_type" class="form-control"><option value="debit" {{ old('opening_type', $account->opening_type ?? 'debit') === 'debit' ? 'selected' : '' }}>Debit</option><option value="credit" {{ old('opening_type', $account->opening_type ?? '') === 'credit' ? 'selected' : '' }}>Credit</option></select></div>
                <div class="col-12 col-md-2 mb-3 d-flex align-items-end"><label class="custom-control custom-control-checkbox"><input type="checkbox" class="custom-control-input" name="active" value="1" {{ old('active', $account->active ?? true) ? 'checked' : '' }}><span class="custom-control-label">Active</span></label></div>
            </div>
            <button class="btn btn-primary">Save Account</button>
            <a class="btn btn-secondary" href="{{ route('admin.accounting.accounts') }}">Cancel</a>
        </form>
    </div></div>
@endsection
