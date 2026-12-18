<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @includeIf('theme1.includes.meta')
    <link rel="shortcut icon" href="{{asset(getSetting('top_fabicon',true)??'')}}" type="image/x-icon">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ vasset('theme1/css/main.css') }}">
    <title>{{ config('app.name') }} @yield('title')</title>

    @yield('style')

</head>

<body>

    @includeIf('theme1.includes.header')
    @yield('content')
    @includeIf('front.layout.footer')




    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="https://kit.fontawesome.com/43f4dfae9c.js" crossorigin="anonymous"></script>
    <script src="{{ vasset('front/vendor/owl/owl.carousel.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 0,
                nav: true,
                items: 1,
                autoHeight:true
            });
            if ($('#popupModal').length) {
                $('#popupModal').modal('show');
            }


            window.addEventListener('scroll', function() {
                var header = document.getElementById('header-container') || document.querySelector('.header-container');
                if (!header) { return; }
                var top = header.querySelector('.header-top');
                var middle = header.querySelector('.header-middle');
                var bottom = header.querySelector('.header-bottom');
                if (!top || !middle || !bottom) { return; }


                var headerHeight = header.offsetHeight;
                var scrolled = window.scrollY;

                if (scrolled > headerHeight) {
                    header.style.position="sticky";
                    top.style.height='0px';
                    middle.style.height='0px';
                    top.style.padding='0px';
                    middle.style.padding='0px';
                    bottom.classList.add('st');
                    
                } else {
                    header.style.position="absolute";
                    top.style.height='auto';
                    middle.style.height='auto';
                    top.style.padding='5px 70px';
                    middle.style.padding='5px 70px';
                    bottom.classList.remove('st');

                }
            });

        });
    </script>
   @yield('script')
</body>

</html>
