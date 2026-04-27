<!doctype html>
<html lang="en" itemscope itemtype="http://schema.org/WebPage">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{ $general->sitename(__($pageTitle)) }}</title>
    @include('partials.seo')
    <!-- Bootstrap  -->
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/lib/bootstrap.min.css') }}" />
    <!-- Font Awesome  -->
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/lib/font-awesome.css') }}" />
    <!-- Line Awesome  -->
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/lib/line-awesome.css') }}" />
    <!-- Slick  -->
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/lib/slick.css') }}" />
    <!-- Nice Select  -->
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/lib/nice-select.css') }}" />
    <!-- Magnific Popup  -->
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/lib/magnific-popup.css') }}" />
    <!-- Stylesheet Link -->
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/style.css') }}" />
    <link rel="stylesheet" href="{{asset('assets/admin/css/vendor/select2.min.css')}}">

    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/custom.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/binary-tree.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/color.php')}}?color={{ $general->base_color}}">
    @stack('style-lib')

    @include($activeTemplate.'partials.custom_css_lib')

    @stack('style')
</head>
<body>

    <!-- Preloader  -->
    <div class="preloader">
        <div class="preloader__loader">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <!-- Preloader End -->

    @yield('panel')

    <!-- Scripts  -->
<script src="{{ asset($activeTemplateTrue.'js/jquery.js') }}"></script>
<script src="{{ asset($activeTemplateTrue.'js/jquery.nice-select.js') }}"></script>
<script src="{{ asset($activeTemplateTrue.'js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset($activeTemplateTrue.'js/slick.js') }}"></script>
<script src="{{ asset($activeTemplateTrue.'js/jquery.magnific-popup.js') }}"></script>
<script src="{{ asset($activeTemplateTrue.'js/app.js') }}"></script>
<script src="{{asset('assets/admin/js/vendor/select2.min.js')}}"></script>

<script src="{{asset($activeTemplateTrue.'js/custom.js')}}"></script>

@stack('script-lib')

@include($activeTemplate.'partials.custom_js_lib')

@include('partials.notify')

@stack('script')

<script>
    (function ($) {
        "use strict";
        $(".langSel").on("change", function() {
            window.location.href = "{{route('home')}}/change/"+$(this).val() ;
        });

        $('.policy').on('click',function(){
            $.get('{{route('cookie.accept')}}', function(response){
                $('.cookies-card').addClass('d-none');
            });
        });

        setTimeout(function(){
            $('.cookies-card').removeClass('hide')
        },2000);
    })(jQuery);
</script>


</body>
</html>
