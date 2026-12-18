{{-- <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script> --}}
<link rel="stylesheet" href="{{vasset('admin/css/toastr.css')}}">
<script src="{{vasset('admin/js/toastr.js')}}"></script>
@if (Session::has('message') || Session::has('error') || Session::has('warning') || Session::has('info'))
    <script>
        @if (Session::has('message'))
            toastr.options =
            {
            "closeButton" : true,
            "progressBar" : true
            }
            toastr.success("{{ session('message') }}");
        @endif

        @if (Session::has('error'))
            toastr.options =
            {
            "closeButton" : true,
            "progressBar" : true
            }
            toastr.error("{{ session('error') }}");
        @endif

        @if (Session::has('info'))
            toastr.options =
            {
            "closeButton" : true,
            "progressBar" : true
            }
            toastr.info("{{ session('info') }}");
        @endif

        @if (Session::has('warning'))
            toastr.options =
            {
            "closeButton" : true,
            "progressBar" : true
            }
            toastr.warning("{{ session('warning') }}");
        @endif
    </script>
@endif
@if ($errors->any())
    <script>
        @foreach ($errors->all() as $error)
            toastr.options =
            {
            "closeButton" : true,
            "progressBar" : true,
            "timeOut" : 8000
            }
            toastr.error(@json($error));
        @endforeach
    </script>
@endif
