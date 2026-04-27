@extends($activeTemplate.'layouts.frontend')
@section('content')
@php
    $banner = getContent('banner.content',true);
    $brands = getContent('brand.element',false,null,true);
@endphp

<!-- Hero  -->

<section class="hero" style="background-image: url({{ getImage('assets/images/frontend/banner/'.$banner->data_values->image,'1920x1080') }})">
    <div class="hero__content">
        <div class="container">
            <div class="row g-3 align-items-center">
                <div class="col-lg-7 col-xxl-6 text-center text-lg-start">
                    <h1 class="hero__content-title text-capitalize text--white">
                        {{ __($banner->data_values->heading) }}
                    </h1>
                    <p class="text--white t-short-para mx-auto ms-lg-0">
                        {{ __($banner->data_values->sub_heading) }}
                    </p>
                    <div class="mx-auto">
                        <a href="{{ __($banner->data_values->button_url) }}" class="btn btn--xxl btn--base mt-3">
                            {{ __($banner->data_values->button_name) }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Hero End -->
    <!-- Client Section  -->
    <div class="client-section">
        <div class="container">
          <div class="row">
            <div class="col-12">
              <div class="client-slider">
                @foreach($brands as $brand)
                <a href="javascript:void(0)" class="t-link client-slider__item">
                  <img
                    src="{{ getImage('assets/images/frontend/brand/'.$brand->data_values->image,'150x50') }}"
                    alt="mlmking"
                    class="client-slider__img"
                  />
                </a>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Client Section End -->



@if($sections->secs != null)
    @foreach(json_decode($sections->secs) as $sec)
        @include($activeTemplate.'sections.'.$sec)
    @endforeach
@endif
@endsection
