@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item"><a href="{{ route('admin.billing.structures') }}">Fee Structures</a></li><li class="breadcrumb-item active">{{ isset($structure) ? 'Edit' : 'Add' }}</li>@endsection
@section('content')
    <div class="card shadow"><div class="card-body">
        <h5>{{ isset($structure) ? 'Edit' : 'Add' }} Fee Structure</h5>
        @if ($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif
        <form method="POST" action="{{ isset($structure) ? route('admin.billing.structures.edit', $structure) : route('admin.billing.structures.add') }}">
            @csrf
            <div class="row">
                <div class="col-12 col-md-4 mb-3"><label>Grade (Level)</label>
                    <select name="level_id" class="form-control" required>
                        <option value="">Select grade</option>
                        @foreach ($levels as $l)<option value="{{ $l->id }}" {{ (int) old('level_id', $structure->level_id ?? 0) === $l->id ? 'selected' : '' }}>{{ $l->title }}</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-4 mb-3"><label>Academic Year</label>
                    <select name="academic_year_id" class="form-control" required>
                        <option value="">Select year</option>
                        @foreach ($academicYears as $ay)<option value="{{ $ay->id }}" {{ (int) old('academic_year_id', $structure->academic_year_id ?? 0) === $ay->id ? 'selected' : '' }}>{{ $ay->title }}</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-4 mb-3"><label>Structure Name</label>
                    <input name="name" class="form-control" required value="{{ old('name', $structure->name ?? 'Standard') }}"></div>
                <div class="col-12 col-md-4 mb-3"><label>Tuition Amount</label>
                    <input name="tuition_amount" type="number" min="0" step="0.01" class="form-control" value="{{ old('tuition_amount', $structure->tuition_amount ?? 0) }}"></div>
                <div class="col-12 col-md-4 mb-3"><label>Tuition Frequency (per grade choice)</label>
                    <select name="tuition_frequency" class="form-control">
                        @foreach (['monthly', 'term', 'annual'] as $f)<option value="{{ $f }}" {{ old('tuition_frequency', $structure->tuition_frequency ?? 'monthly') === $f ? 'selected' : '' }}>{{ ucfirst($f) }}</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-4 mb-3 d-flex align-items-end">
                    <label class="custom-control custom-control-checkbox">
                        <input type="checkbox" class="custom-control-input" name="active" value="1" {{ old('active', $structure->active ?? true) ? 'checked' : '' }}>
                        <span class="custom-control-label">Active</span>
                    </label></div>
            </div>

            <h6>Custom Fee Heads</h6>
            <p class="text-muted">Define your own heads — e.g. Admission (One Time), Annual Exam (Term), Transport (Monthly), Lab, Misc.</p>
            <div id="heads-wrap">
                @foreach (($structure->heads ?? collect()) as $head)
                    <div class="row head-row mb-2">
                        <div class="col-6 col-md-5"><input name="heads[][name]" class="form-control" placeholder="Head name" value="{{ $head->name }}"></div>
                        <div class="col-3 col-md-3"><input name="heads[][amount]" type="number" min="0" step="0.01" class="form-control" placeholder="Amount" value="{{ $head->amount }}"></div>
                        <div class="col-3 col-md-3"><select name="heads[][frequency]" class="form-control">
                            @foreach (['one_time', 'monthly', 'term', 'annual'] as $f)<option value="{{ $f }}" {{ $head->frequency === $f ? 'selected' : '' }}>{{ str_replace('_', ' ', ucfirst($f)) }}</option>@endforeach
                        </select></div>
                        <div class="col-12 col-md-1 mt-1 mt-md-0"><button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="this.closest('.head-row').remove()">✕</button></div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary mb-3" onclick="addHead()">+ Add Head</button>
            <br>
            <button class="btn btn-primary">Save Structure</button>
            <a class="btn btn-secondary" href="{{ route('admin.billing.structures') }}">Cancel</a>
        </form>
    </div></div>
@endsection
@section('script')
<script>
    function addHead() {
        const freq = ['one_time','monthly','term','annual'].map(f => `<option value="${f}">${f.replace('_',' ')}</option>`).join('');
        const html = `<div class="row head-row mb-2">
            <div class="col-6 col-md-5"><input name="heads[][name]" class="form-control" placeholder="Head name"></div>
            <div class="col-3 col-md-3"><input name="heads[][amount]" type="number" min="0" step="0.01" class="form-control" placeholder="Amount"></div>
            <div class="col-3 col-md-3"><select name="heads[][frequency]" class="form-control">${freq}</select></div>
            <div class="col-12 col-md-1 mt-1 mt-md-0"><button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="this.closest('.head-row').remove()">✕</button></div>
        </div>`;
        document.getElementById('heads-wrap').insertAdjacentHTML('beforeend', html);
    }
    if (!document.querySelector('.head-row')) addHead();
</script>
@endsection
