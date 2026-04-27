@php
    $socials = getContent('social_icon.element',false,null,true);
    $footer = getContent('footer.content',true);
    $policies = getContent('policy_pages.element',false,null,true);
    $subscribe = getContent('subscribe.content',true);
@endphp
<!-- Footer  -->
<footer class="footer">
    <span class="shape shape-1 shape--base"></span>
    <span class="shape shape-2 shape--accent"></span>
    <div class="section">
      <div class="container">
        <div class="row g-4">
          <div class="col-md-6 col-lg-3">
            <h4 class="mt-0 text--base">{{ __($footer->data_values->title) }}</h4>
            <p class="text--white">
              {{ __($footer->data_values->content) }}
            </p>
            <ul class="list list--row">
              @foreach($socials as $social)
              <li class="list--row__item">
                <a
                  href="{{ __($social->data_values->url) }}"
                  class="t-link t-link--accent icon icon--sm icon--circle bg--base text--accent"
                >
                    @php echo $social->data_values->social_icon @endphp
                </a>
              </li>
              @endforeach
            </ul>
          </div>
          <div class="col-md-6 col-lg-3">
            <h4 class="mt-0 text--base">@lang('Site Links')</h4>
            <ul class="list list--column">
              @foreach($pages as $k => $data)
              <li class="list--column__item">
                <a
                  href="{{route('pages',[$data->slug])}}"
                  class="t-link t-link--base text--white d-inline-block"
                >
                {{__($data->name)}}
                </a>
              </li>
              @endforeach
              <li class="list--column__item">
                <a
                  href="{{route('blogs')}}"
                  class="t-link t-link--base text--white d-inline-block"
                >
                    @lang('Blogs')
                </a>
              </li>
              <li class="list--column__item">
                <a
                  href="{{route('contact')}}"
                  class="t-link t-link--base text--white d-inline-block"
                >
                    @lang('Contact')
                </a>
              </li>
            </ul>
          </div>
          <div class="col-md-6 col-lg-3">
            <h4 class="mt-0 text--base">@lang('Important Links')</h4>
            <ul class="list list--column">
            @foreach($policies as $policy)
              <li class="list--column__item">
                <a
                  href="{{ route('policy.pages',[slug($policy->data_values->title),$policy->id]) }}"
                  class="t-link t-link--base text--white d-inline-block"
                >
                {{ __($policy->data_values->title) }}
                </a>
              </li>
              @endforeach
            </ul>
          </div>
          <div class="col-md-6 col-lg-3">
            <h4 class="mt-0 text--base">{{ __($subscribe->data_values->title) }}</h4>
            <p class="text--white">
              {{ __($subscribe->data_values->content) }}
            </p>
            <div class="newsletter rounded-pill">
                <form action="#" class="subscribe-form">
                    <div class="newsletter__container rounded-pill">
                        <input
                        type="email"
                        name="email"
                        required
                        autocomplete="off"
                        class="form-control form--control newsletter__input flex-grow-1 rounded-pill"
                        placeholder="Subscribe now.."
                        />
                        <button type="submit" class="btn btn--xl btn--base rounded-pill sm-text">
                        @lang('Subscribe')
                        </button>
                    </div>
                </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="footer-copyright">
      <p class="mb-0 sm-text text--white text-center">
        @lang('Copyright') &copy; {{ date('Y') }}. @lang('All Rights Reserved By')
        <a href="{{ route('home') }}" class="t-link t-link--base text--base">{{ __($general->sitename) }}</a>
      </p>
    </div>
</footer>
  <!-- Footer End -->
@push('script')
  <script>
    (function($){
    "use strict"
    $('.subscribe-form').on('submit',function(e){
        e.preventDefault();
        var email = $('input[name=email]').val();
        $.post('{{route('subscribe')}}',{email:email,_token:"{{ csrf_token() }}" }, function(response){
            if(response.errors){
                for (var i = 0; i < response.errors.length; i++) {
                    notify('error',response.errors[i]);
                }
            }else{
                notify('success',response.success);
            }
            $('[name=email]').val('');
        });
    });
    })(jQuery);
  </script>
@endpush
