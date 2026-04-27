@extends($activeTemplate.'layouts.frontend')
@section('content')
@php
    $contactContent = getContent('contact.content',true);
    $contactInfo = getContent('contact.element',false,null,true);
@endphp
<div class="section contact-section">
    <div class="container">
      <div class="row gy-5">
        <div class="col-lg-4 col-xl-3">
          <div class="sidebar">
            <div class="row justify-content-center gy-5">
                @foreach($contactInfo as $info)
              <div class="col-md-6 col-lg-12">
                <div class="default-card-container">
                  <div class="default-card">
                    <div class="default-card__head mb-3">
                      <div class="default-card__icon me-3">
                        @php echo $info->data_values->icon @endphp
                      </div>
                      <h5 class="m-0 default-card__title text--white">
                        {{ __($info->data_values->title) }}
                      </h5>
                    </div>
                    <div class="default-card__body">
                        <p class="mb-0 text--white">
                            {{ __($info->data_values->content) }}
                        </p>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
        </div>
        <div class="col-lg-8 col-xl-9">
          <div class="contact-section__content">
            <div class="row gy-5">
              <div class="col-xxl-10">
                <div class="contact-section__content-img">
                  <img src="{{ getImage('assets/images/frontend/contact/'.$contactContent->data_values->image,'775x300') }}" alt="mlmking" class="contact-section__content-img-is">
                </div>
              </div>
              <div class="col-xxl-10">
                <span class="section__subtitle"> {{ __($contactContent->data_values->title) }} </span>
                <h2 class="mt-3 text--white">{{ __($contactContent->data_values->heading) }}</h2>
                <p class="t-short-para mb-0 contact-section__content-text">
                  {{ __($contactContent->data_values->sub_heading) }}
                </p>
              </div>
              <div class="col-xxl-10">
                <form action="" class="row g-4 verify-gcaptcha" method="post">
                    @csrf
                  <div class="col-md-12">
                    <input type="text" name="name" class="form-control form--control" placeholder="@lang('Your Name')" required>
                  </div>
                  <div class="col-xxl-12">
                    <input type="email" name="email" class="form-control form--control" placeholder="@lang('Email Address')" required>
                  </div>
                  <div class="col-xxl-12">
                    <input type="text" name="subject" class="form-control form--control" placeholder="@lang('Subject')" required>
                  </div>
                  <div class="col-xxl-12">
                    <textarea name="message" class="form-control form--control-textarea" rows="10" placeholder="@lang('Your Message')" required></textarea>
                  </div>
                  <x-captcha></x-captcha>
                  <div class="col-xxl-12">
                    <button type="submit" class="btn btn--xxl btn--base">
                      @lang('Submit Now')
                    </button>
                  </div>
                </form>
              </div>
              <div class="col-xxl-10">
                <div class="g-map">
                  @php echo $contactContent->data_values->map_iframe_url @endphp
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


  @if($sections->secs != null)
@foreach(json_decode($sections->secs) as $sec)
    @include($activeTemplate.'sections.'.$sec)
@endforeach
@endif

@endsection
