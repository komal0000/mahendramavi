@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item active">User Manual</li>
@endsection
@section('content')
    <div class="card shadow">
        <div class="card-body">
            <p class="mb-1">How to use the website admin section — every feature, in order.</p>
            <p class="text-muted mb-3">Use the header search (top right) or the box below to find a topic.</p>

            <form method="get" action="{{ route('admin.manual.index') }}" class="mb-4">
                <div class="input-group" style="max-width:520px">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search manual… e.g. popup, menu, gallery, notice">
                    <button class="btn btn-primary">Search</button>
                    @if($search !== '')
                        <a href="{{ route('admin.manual.index') }}" class="btn btn-outline-secondary">Clear</a>
                    @endif
                </div>
            </form>

            @if($search !== '')
                <p class="text-muted">{{ count($sections) }} result(s) for “{{ $search }}”</p>
            @endif

            <div class="row">
                @forelse ($sections as $key => $section)
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('admin.manual.show', $key) }}" class="text-decoration-none">
                            <div class="border rounded p-3 h-100">
                                <div class="mb-2"><i class="material-icons" style="font-size:28px">{{ $section['icon'] }}</i></div>
                                <div class="fw-bold">{{ $section['title'] }}</div>
                                <div class="small text-muted">{{ Str::limit(strip_tags($section['html']), 110) }}</div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-muted">No manual topics match your search.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
