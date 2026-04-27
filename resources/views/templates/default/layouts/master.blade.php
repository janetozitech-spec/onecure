@extends($activeTemplate . 'layouts.app')
@section('panel')
    @include($activeTemplate . 'partials.user_header')

    <!-- Dashboard  -->
    <div class="dashboard">
        @include($activeTemplate . 'partials.sidebar')
        <div class="dashboard__body">
            @include($activeTemplate . 'partials.user_breadcrumb')
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
        @include($activeTemplate . 'partials.rightbar')
    </div>

    <!-- Footer  -->
    <footer class="footer">
        <div class="footer-copyright">
            <p class="mb-0 sm-text text--white text-center">
                &copy; @lang('All Rights Reserved') {{ date('Y') }}
                <a href="{{ route('home') }}" class="t-link t-link--base text--base">{{ $general->sitename }}</a>
            </p>
        </div>
    </footer>
    <!-- Footer End -->

    <!-- Back To Top -->
    <div class="back-to-top">
        <span class="back-top">
            <i class="las la-angle-double-up"></i>
        </span>
    </div>
    <!-- Back To Top End -->
@endsection
