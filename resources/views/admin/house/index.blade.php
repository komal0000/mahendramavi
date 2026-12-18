@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item active">Houses</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0">Add New House</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>
                    @endif
                    <form method="POST" action="{{ route('admin.house.add') }}">
                        @csrf
                        <div class="mb-2">
                            <label>House Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g. Red House / Sagarmatha">
                        </div>
                        <div class="row">
                            <div class="col-6 mb-2">
                                <label>Code</label>
                                <input type="text" name="code" class="form-control" placeholder="e.g. RED">
                            </div>
                            <div class="col-6 mb-2">
                                <label>Color</label>
                                <input type="color" name="color" class="form-control" value="#dc3545" style="height: 38px;">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label>Motto</label>
                            <input type="text" name="motto" class="form-control" placeholder="Optional house motto">
                        </div>
                        <div class="mb-2">
                            <label>House Captain</label>
                            <input type="text" name="captain_name" class="form-control" placeholder="Optional captain name">
                        </div>
                        <div class="mb-2">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" name="active" value="1" class="form-check-input" id="add-active" checked>
                            <label class="form-check-label" for="add-active">Active</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add House</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-3">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">House System</h5>
                    <span class="badge bg-secondary">{{ $houses->count() }} Houses</span>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Color</th>
                                <th>Name</th>
                                <th>Code</th>
                                <th>Motto / Captain</th>
                                <th>Students</th>
                                <th>Status</th>
                                <th style="width:150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($houses as $house)
                                <tr>
                                    <td>
                                        <span class="d-inline-block rounded-circle border" style="width:24px;height:24px;background:{{ $house->color }};" title="{{ $house->color }}"></span>
                                    </td>
                                    <td><strong>{{ $house->name }}</strong></td>
                                    <td>{{ $house->code ?: '—' }}</td>
                                    <td>
                                        <div>{{ $house->motto ?: '—' }}</div>
                                        @if ($house->captain_name)
                                            <small class="text-muted">Captain: {{ $house->captain_name }}</small>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-info">{{ $house->students_count }}</span></td>
                                    <td>
                                        <span class="badge {{ $house->active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $house->active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editHouse{{ $house->id }}" onclick="$('#editHouse{{ $house->id }}').modal('show')">Edit</button>
                                        <form method="POST" action="{{ route('admin.house.delete', $house) }}" class="d-inline" onsubmit="return confirm('Delete this house? Students will be unassigned.');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editHouse{{ $house->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form method="POST" action="{{ route('admin.house.update', $house) }}" class="modal-content">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit House: {{ $house->name }}</h5>
                                                <button type="button" class="close btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-2">
                                                    <label>House Name *</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $house->name }}" required>
                                                </div>
                                                <div class="row">
                                                    <div class="col-6 mb-2">
                                                        <label>Code</label>
                                                        <input type="text" name="code" class="form-control" value="{{ $house->code }}">
                                                    </div>
                                                    <div class="col-6 mb-2">
                                                        <label>Color</label>
                                                        <input type="color" name="color" class="form-control" value="{{ $house->color }}" style="height: 38px;">
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <label>Motto</label>
                                                    <input type="text" name="motto" class="form-control" value="{{ $house->motto }}">
                                                </div>
                                                <div class="mb-2">
                                                    <label>Captain Name</label>
                                                    <input type="text" name="captain_name" class="form-control" value="{{ $house->captain_name }}">
                                                </div>
                                                <div class="mb-2">
                                                    <label>Description</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $house->description }}</textarea>
                                                </div>
                                                <div class="form-check">
                                                    <input type="hidden" name="active" value="0">
                                                    <input type="checkbox" name="active" value="1" class="form-check-input" id="active{{ $house->id }}" {{ $house->active ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="active{{ $house->id }}">Active</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No houses created yet. Add one on the left.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
