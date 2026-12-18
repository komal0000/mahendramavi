@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection
@section('css')
<style>
    .teacher-card { display:block; text-decoration:none !important; min-height:120px; }
    .teacher-card .card-body { padding: 22px; }
    .teacher-card-icon { font-size: 44px; line-height: 1; color: #5FD0A5; }
    @media (max-width: 767px){ .page-content{ padding:10px !important; } .card-body{ padding:14px !important; } }
</style>
@endsection
@section('content')
    @php
        try { $todayBs = \App\Services\NepaliCalendar::formatBs($today); } catch (\Throwable $e) { $todayBs = null; }
    @endphp

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <div>
            <h4 class="mb-1">Welcome, {{ auth()->user()->name }}</h4>
            <div class="text-muted">Today: {{ $today }}@if ($todayBs) ({{ $todayBs }})@endif</div>
        </div>
        <form method="POST" action="{{ route('teacher.logout') }}">
            @csrf
            <button class="btn btn-outline-danger">Logout</button>
        </form>
    </div>

    @if ($holiday)
        <div class="alert alert-warning">📅 Holiday today: <strong>{{ $holiday->name }}</strong> — attendance may still be recorded.</div>
    @endif

    @if (config('app.attendance', true))
    <div class="row">
        <div class="col-12 col-md-6 mb-3">
            <a class="card shadow teacher-card h-100" href="{{ route('teacher.my-attendance.index') }}">
                <div class="card-body d-flex align-items-center">
                    <i class="material-icons teacher-card-icon mr-3">person</i>
                    <div>
                        <h5 class="mb-1">My Attendance</h5>
                        <p class="text-muted mb-0">
                            @if ($myPresentToday === null) Not marked for today yet
                            @elseif ($myPresentToday) Present today ✅
                            @else Marked absent today @endif
                        </p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 mb-3">
            <a class="card shadow teacher-card h-100" href="{{ route('teacher.attendance.index') }}">
                <div class="card-body d-flex align-items-center">
                    <i class="material-icons teacher-card-icon mr-3">groups</i>
                    <div>
                        <h5 class="mb-1">Student Attendance</h5>
                        <p class="text-muted mb-0">
                            @if ($classes->isEmpty()) No class assigned yet
                            @else {{ $classes->count() }} assigned {{ \Illuminate\Support\Pluralizer::plural('class', $classes->count()) }} @endif
                        </p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <h5>My Assigned Classes</h5>
            @forelse ($classes as $class)
                <span class="badge badge-info" style="font-size:14px">{{ $class['label'] }}</span>
            @empty
                <span class="text-muted">None assigned yet — please ask the administrator.</span>
            @endforelse
        </div>
    </div>
@endsection
