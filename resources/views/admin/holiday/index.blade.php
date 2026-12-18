@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item active">Holidays</li>
@endsection
@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <h5>Mark a Holiday</h5>
            <p class="text-muted">Holidays are shown as a label on the attendance screens; attendance can still be recorded on them.</p>
            @if ($errors->any())
                <div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>
            @endif
            <form method="POST" action="{{ route('admin.holiday.index') }}" class="mb-4">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <label>Date</label>
                        @include('partials.date-picker', ['id' => 'holiday-date'])
                    </div>
                    <div class="col-md-5">
                        <label>Holiday Name</label>
                        <input name="name" class="form-control" required placeholder="e.g. Dashain" value="{{ old('name') }}">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-primary">Save Holiday</button>
                    </div>
                </div>
            </form>

            <h5>Holidays</h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead><tr><th>Date (AD)</th><th>Date (BS)</th><th>Name</th><th>Marked By</th><th style="width:110px">Action</th></tr></thead>
                    <tbody>
                    @forelse ($holidays as $holiday)
                        <tr>
                            <td>{{ $holiday->date->format('Y-m-d (D)') }}</td>
                            <td>
                                @try
                                    {{ \App\Services\NepaliCalendar::formatBs($holiday->date->format('Y-m-d')) }}
                                @catch (\Throwable $e)
                                    —
                                @endtry
                            </td>
                            <td>{{ $holiday->name }}</td>
                            <td>{{ $holiday->creator->name ?? '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.holiday.delete', $holiday) }}" onsubmit="return confirm('Delete this holiday?')">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">No holidays marked yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $holidays->links() }}
        </div>
    </div>
@endsection
