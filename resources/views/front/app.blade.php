<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ vasset('front/css/main.css') }}">
    <title>{{ config('app.name') }} @yield('title')</title>
    <style>

    </style>
    @yield('style')
    <style>
        /* //TODO update fonts */
        .header-bottom .nav-item button,
        .header-bottom .nav-item a {
            font-size: 0.9rem;
        }

        .header-bottom .nav-item:hover .dropdown-menu {

            transform: translate(0px, 23px);
        }

        .header-bottom .nav-item .dropdown-menu {
            border-radius: 5px;
            box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.2);
        }

        .header-bottom .nav-item .dropdown-menu .dropdown-item {
            font-size: 0.9rem;
        }

        #mobMenu {
            width: 300px;

        }

        #mobMenu .nav-item {
            display: block;
            color: rgb(49, 49, 49);
            text-decoration: none;
            border-bottom: 1px solid rgba(49, 49, 49, 0.2);
            /* padding: 5px 0px; */
        }


        #mobMenu .collapse .nav-item.child:last-child{
            border-bottom: none;
        }

        #mobMenu .nav-item a {
            font-weight: 500;
            display: block;
            color: rgb(49, 49, 49);
            text-decoration: none;
            padding: 5px;

        }

        #mobMenu .nav-item a[data-bs-toggle="collapse"]::after {
            display: inline-block;
            margin-left: 0.255em;
            vertical-align: 0.255em;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
        }



        #mobMenu .nav-item>button {
            border: none;
            display: block;
            padding: 10px 0px;
            background: transparent;
            width: 100%;
            text-align: start;

        }

    </style>
</head>

<body>
    @includeIf('front.layout.top')

    @includeIf('front.layout.bottom')
    @yield('content')
    @includeIf('front.layout.footer')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="https://kit.fontawesome.com/43f4dfae9c.js" crossorigin="anonymous"></script>
    @yield('script')

</body>

</html>
