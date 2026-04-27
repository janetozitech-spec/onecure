@extends($activeTemplate.'layouts.app')
@section('panel')
    @include($activeTemplate.'partials.header')

    @if(!request()->routeIs('home'))
    @include($activeTemplate.'partials.breadcrumb')
    @endif

    @yield('content')


    @include($activeTemplate.'partials.footer')

    <!-- Back To Top -->
    <div class="back-to-top">
        <span class="back-top">
          <i class="las la-angle-double-up"></i>
        </span>
    </div>
      <!-- Back To Top End -->




@php
    $cookie = App\Models\Frontend::where('data_keys','cookie.data')->first();
@endphp
@if(($cookie->data_values->status == 1) && !\Cookie::get('gdpr_cookie'))
    <!-- cookies dark version start -->
    <div class="cookies-card text-center hide">
      <div class="cookies-card__icon bg--base">
        <i class="las la-cookie-bite"></i>
      </div>
      <p class="mt-4 cookies-card__content">{{ $cookie->data_values->short_desc }} <a href="{{ route('cookie.policy') }}" target="_blank">@lang('learn more')</a></p>
      <div class="cookies-card__btn mt-4">
        <a href="javascript:void(0)" class="btn btn--base btn-block policy">@lang('Allow')</a>
      </div>
    </div>
  <!-- cookies dark version end -->
  @endif
@endsection
