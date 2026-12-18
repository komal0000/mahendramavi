@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item"><a href="{{ route('admin.manual.index') }}">User Manual</a></li>
    <li class="breadcrumb-item active">{{ $data['title'] }}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Manual Contents</h6>
                    <div class="list-group list-group-flush">
                        @foreach ($sections as $key => $item)
                            <a href="{{ route('admin.manual.show', $key) }}"
                               class="list-group-item list-group-item-action {{ $key === $section ? 'active' : '' }}">
                                <i class="material-icons align-middle me-1" style="font-size:18px">{{ $item['icon'] }}</i>
                                {{ $item['title'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card shadow">
                <div class="card-body">
                    <h4 class="mb-3">{{ $data['title'] }}</h4>
                    <div class="manual-body">
                        {!! $data['html'] !!}
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <div>
                            @if($prev)
                                <a href="{{ route('admin.manual.show', $prev['key']) }}" class="btn btn-outline-secondary btn-sm">
                                    ← Previous: {{ $prev['title'] }}
                                </a>
                            @endif
                        </div>
                        <div>
                            @if($next)
                                <a href="{{ route('admin.manual.show', $next['key']) }}" class="btn btn-primary btn-sm">
                                    Next: {{ $next['title'] }} →
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .manual-body h6 { margin-top: 1.25rem; margin-bottom: .5rem; }
        .manual-body p, .manual-body li { line-height: 1.7; }
        .manual-body pre { background: #f4f6f8; border: 1px solid #e3e8ee; border-radius: 6px; padding: 10px 12px; }
    </style>
@endsection
