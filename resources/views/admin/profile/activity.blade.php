@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item"><a href="{{ route('admin.profile.index') }}">Profile</a></li>
    <li class="breadcrumb-item active">Activity Log</li>
@endsection
@section('content')
    <div class="card shadow">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">User Activity / Audit Log</h6>
                <form method="get" action="{{ route('admin.profile.activity') }}" class="d-flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search description, event, URL">
                    <button class="btn btn-primary">Search</button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>User</th>
                            <th>Event</th>
                            <th>Description</th>
                            <th>IP</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activities as $activity)
                            <tr>
                                <td class="text-nowrap">{{ $activity->created_at?->format('jS M, Y · h:i A') }}</td>
                                <td>
                                    {{ $activity->user?->name ?? 'Deleted user' }}
                                    <div class="small text-muted">{{ $activity->user?->email }}</div>
                                </td>
                                <td><code>{{ $activity->event }}</code></td>
                                <td>{{ $activity->description }}</td>
                                <td>{{ $activity->ip_address ?: '-' }}</td>
                                <td>
                                    @if ($activity->url)
                                        <div class="small text-break">{{ $activity->url }}</div>
                                    @endif
                                    @if ($activity->user_agent)
                                        <div class="small text-muted text-break">{{ $activity->user_agent }}</div>
                                    @endif
                                    @if ($activity->new_values)
                                        <pre class="small mb-0 mt-1">{{ json_encode($activity->new_values, JSON_PRETTY_PRINT) }}</pre>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No activity recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $activities->links() }}
        </div>
    </div>
@endsection
