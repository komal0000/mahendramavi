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
        <a href="{{ route('admin.faq.index') }}">Faqs</a>
    </li>
   
    <li class="breadcrumb-item active">
        Add
    </li>
@endsection
@section('content')

    <div class="card shadow mb-3">
        <div class="card-body">
            <form action="{{ route('admin.faq.add') }}" method="post" enctype="multipart/form-data"
                id="add-faq">

                @csrf
                <div class="row">
                    
                    
                    <div class="col-md-12">
                        <label for="q">Question</label>
                        <input type="text" name="q" id="q" required class="form-control" required>
                    </div>
                  
                    <div class="col-md-12 mb-2">
                        <label for="a">Answer</label>
                        <textarea name="a" id="a"  rows="4" class="form-control desc"></textarea>
                    </div>
                   
                    <div class="col-md-6 py-2">
                        <button class="btn btn-primary">Save Faq</button>

                        <a href="{{route('admin.faq.index')}}" class="btn btn-danger">Cancel</a>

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
    <script>
        var state = false;
      
        $(function() {
            pusoeInitTinyMCE('.desc');
            $('#add-faq').submit(function (e) { 
                e.preventDefault();
                if (window.tinymce) {
                    tinymce.triggerSave();
                }
                axios.post(this.action,new FormData(this))
                .then((res)=>{
                    toastr.success('Faq Saved Sucessfully');
                    this.reset();
                    if (window.tinymce && tinymce.activeEditor) {
                        tinymce.activeEditor.setContent('');
                    }
                })
                .catch((err)=>{
                    toastr.error('Faq Not Saved, Some Error Occured');
                });
            });
        });
    </script>
@endsection
