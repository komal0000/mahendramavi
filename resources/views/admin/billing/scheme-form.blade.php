@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item"><a href="{{ route('admin.billing.schemes') }}">Discount Schemes</a></li><li class="breadcrumb-item active">{{ isset($scheme) ? 'Edit' : 'Add' }}</li>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <h5>{{ isset($scheme) ? 'Edit' : 'Add' }} Discount Scheme</h5>
        @if ($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif
        <form method="POST" action="{{ isset($scheme) ? route('admin.billing.schemes.edit', $scheme) : route('admin.billing.schemes.add') }}">
            @csrf
            <div class="row">
                <div class="col-12 col-md-4 mb-3"><label>Scheme Name</label><input name="name" class="form-control" required value="{{ old('name', $scheme->name ?? '') }}" placeholder="e.g. Sibling Discount 2nd Child"></div>
                <div class="col-12 col-md-4 mb-3"><label>Category</label>
                    <select name="category" class="form-control">
                        @foreach (\App\Models\DiscountScheme::CATEGORIES as $k => $label)<option value="{{ $k }}" {{ old('category', $scheme->category ?? 'other') === $k ? 'selected' : '' }}>{{ $label }}</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-2 mb-3"><label>Type</label><select name="type" class="form-control"><option value="percent" {{ old('type', $scheme->type ?? 'percent') === 'percent' ? 'selected' : '' }}>Percent %</option><option value="fixed" {{ old('type', $scheme->type ?? '') === 'fixed' ? 'selected' : '' }}>Fixed Rs</option></select></div>
                <div class="col-12 col-md-2 mb-3"><label>Value</label><input name="value" type="number" min="0" step="0.01" class="form-control" required value="{{ old('value', $scheme->value ?? '') }}"></div>
                <div class="col-12 col-md-4 mb-3"><label>Applies To</label><select name="applies_to" class="form-control"><option value="all" {{ old('applies_to', $scheme->applies_to ?? 'all') === 'all' ? 'selected' : '' }}>All fees</option><option value="tuition" {{ old('applies_to', $scheme->applies_to ?? '') === 'tuition' ? 'selected' : '' }}>Tuition only</option></select></div>
                <div class="col-12 col-md-8 mb-3"><label>Description</label><input name="description" class="form-control" value="{{ old('description', $scheme->description ?? '') }}" placeholder="Rules/notes (e.g. min 10% seats reserved for scholarship categories)"></div>
                <div class="col-12 mb-3"><label class="custom-control custom-control-checkbox"><input type="checkbox" class="custom-control-input" name="active" value="1" {{ old('active', $scheme->active ?? true) ? 'checked' : '' }}><span class="custom-control-label">Active</span></label></div>
            </div>
            <button class="btn btn-primary">Save Scheme</button>
            <a class="btn btn-secondary" href="{{ route('admin.billing.schemes') }}">Cancel</a>
        </form>
    </div></div>
@endsection
