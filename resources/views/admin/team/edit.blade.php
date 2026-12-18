@extends('admin.layout.app')
@section('css')
    <link rel="stylesheet" href="{{ vasset('admin/plugins/drophify/css/dropify.min.css') }}">
    <style>
        .col-md-3 {
            margin-bottom: 10px;
        }

        label {
            font-weight: 600;
            font-size: 1.1rem;
            /* margin-bottom: 5px; */
            color: black;
            margin-top: 5px;
        }

        .form-control,
        .tox {
            border-radius: 5px !important;
        }

    </style>
@endsection
@section('page-option')
@endsection
@section('s-title')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.team.type.index') }}">Teams</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ $team->type ? route('admin.team.index', ['type' => $team->type->id]) : route('admin.team.type.index') }}">{{ $team->type ? $team->type->name : 'Manage' }}</a>
    </li>
    <li class="breadcrumb-item">
            {{$team->name}}
    </li>
    <li class="breadcrumb-item active">
        Edit
    </li>
@endsection
@section('content')

    <div class="card shadow mb-3">
        <div class="card-body">
            <form action="{{ route('admin.team.edit', ['team' => $team->id]) }}" method="post" enctype="multipart/form-data"
                id="add-team">

                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <input type="file" name="image" id="image" class="photo" accept="image/*" @if(!empty($team->image)) data-default-file="{{asset($team->image)}}" @endif>
                    </div>
                    
                    <div class="col-md-12"></div>
                    <div class="col-md-6">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" required class="form-control" value="{{$team->name}}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" required class="form-control" required value="{{$team->email}}">
                    </div>
                    <div class="col-md-3">
                            <label for="phone">Phone No</label>
                            <input type="tel" name="phone" id="phone" required class="form-control" value="{{$team->phone}}" required>
                    </div>
                   
                    <div class="col-md-3">
                        <label for="designation">Designation</label>
                        <input type="text" name="designation" id="designation"  class="form-control" required value="{{$team->designation}}">
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="addr">Address</label>
                        <input type="text" name="addr" id="addr"  class="form-control" value="{{$team->addr}}">
                    </div>
                    <div class="col-md-4">
                        <label for="fb">Facebook URL</label>
                        <input type="text" name="fb" id="fb" value="{{$team->fb}}" class="form-control" >
                    </div>
                    <div class="col-md-4">
                        <label for="tw">Twitter URL</label>
                        <input type="text" name="tw" id="tw"  value="{{$team->tw}}" class="form-control" >
                    </div>
                    <div class="col-md-4">
                        <label for="li">Linkedin URL</label>
                        <input type="text" name="li" id="li" value="{{$team->li}}"  class="form-control" >
                    </div>
                    <div class="col-md-12 mb-2">
                        <label for="desc">Description</label>
                        <textarea name="desc" id="desc"  rows="4" class="form-control desc">{!! $team->desc !!}</textarea>
                    </div>
                    <div class="col-md-2">
                        <input type="number" value="{{$team->sn}}" name="SN" placeholder="SN" id="sn" min="0" class="form-control">
                    </div>
                    <div class="col-md-6 py-2">
                        <button class="btn btn-primary">Save Member</button>

                        <a href="{{ $team->type ? route('admin.team.index',['type'=>$team->type->id]) : route('admin.team.type.index') }}" class="btn btn-danger">Cancel</a>

                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/tinymce@5.10.9/tinymce.min.js"
        referrerpolicy="origin"></script>
    @include('admin.partials.tinymce-upload')
    <script src="{{ vasset('admin/plugins/drophify/js/dropify.min.js') }}"></script>
    <script>
        var state = false;
      
        $(function() {
            $('.photo').dropify();
            pusoeInitTinyMCE('.desc');
            $('#add-team').submit(function (e) { 
                e.preventDefault();
                if (window.tinymce) {
                    tinymce.triggerSave();
                }
                axios.post(this.action,new FormData(this))
                .then((res)=>{
                    toastr.success('Member Updated Sucessfully');


                })
                .catch((err)=>{
                    toastr.error('Member Not Updated: ' + ((err.response && err.response.data && err.response.data.message) ? err.response.data.message : 'Some Error Occured'));
                });
            });
        });
    </script>
@endsection
