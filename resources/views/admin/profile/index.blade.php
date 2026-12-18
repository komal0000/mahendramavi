@extends('admin.layout.app')
@section('css')
    <style>
        .profile-avatar {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #38618b;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 600;
        }

        .profile-meta {
            color: #6c757d;
            font-size: 14px;
        }
    </style>
@endsection
@section('s-title')
    <li class="breadcrumb-item active">Profile</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow mb-3">
                <div class="card-body text-center">
                    <div class="profile-avatar">{{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}</div>
                    <h5 class="mt-3 mb-1">{{ $user->name }}</h5>
                    <div class="profile-meta">{{ $user->email }}</div>
                    <div class="profile-meta">
                        {{ $user->role == 1 ? 'Administrator' : 'User' }}
                        @if (!empty($user->created_at))
                            · Member since {{ $user->created_at->format('jS M, Y') }}
                        @endif
                    </div>
                    <a href="{{ route('admin.profile.activity') }}" class="btn btn-outline-primary btn-sm mt-3">
                        View Activity Log
                    </a>
                </div>
            </div>

            <div class="card shadow" id="change-password">
                <div class="card-body">
                    <h6 class="mb-3">Change Password</h6>
                    <form action="{{ route('admin.profile.password') }}" method="post">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="current_password">Current password</label>
                            <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="new_password">New password</label>
                            <input type="password" name="new_password" id="new_password" class="form-control @error('new_password') is-invalid @enderror" autocomplete="new-password" required>
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimum 8 characters, with a mix of letters, numbers and symbols recommended.</small>
                        </div>
                        <div class="form-group mb-3">
                            <label for="new_password_confirmation">Confirm new password</label>
                            <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" autocomplete="new-password" required>
                        </div>
                        <button class="btn btn-primary">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Profile Details</h6>
                    <form action="{{ route('admin.profile.update') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                    class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                    class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <button class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-body">
                    <h6 class="mb-3">Recent Activity</h6>
                    @forelse ($recentActivity as $activity)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                                <div>{{ $activity->description ?: $activity->event }}</div>
                                <div class="small text-muted">
                                    {{ $activity->event }} · {{ $activity->ip_address ?: '-' }}
                                </div>
                            </div>
                            <div class="small text-muted text-nowrap ms-3">
                                {{ $activity->created_at?->format('jS M, Y · h:i A') }}
                            </div>
                        </div>
                    @empty
                        <div class="text-muted">No activity recorded yet.</div>
                    @endforelse
                    <a href="{{ route('admin.profile.activity') }}" class="btn btn-link ps-0">View full activity log</a>
                </div>
            </div>
        </div>
    </div>
@endsection
