@extends($activeTemplate.'layouts.app')
@section('panel')
@php
    $login = getContent('login.content',true);
@endphp

    <!-- Login -->
    <div class="login">
        <div class="login__container">
          <div class="container-fluid p-md-0">
            <div class="row g-md-0">
              <div class="col-12">
                <div class="login__content">
                  <div class="row g-4 g-md-0">
                    <div class="col-lg-6">
                        <div class="login__left" style="background-image: url({{ getImage('assets/images/frontend/login/'.$login->data_values->image,'960x940') }});">
                            <div class="login__left-content">
                                <div class="row g-4 g-md-0">
                                    <div class="col-12">
                                        <a href="{{ route('home') }}" class="logo">
                                            <img src="{{ getImage(fileManager()->logoIcon()->path.'/logo.png') }}" alt="mlmking" class="img-fluid logo__is" />
                                        </a>
                                    </div>
                                    <div class="col-12">
                                        <span class="section__subtitle mt-3"> {{ __($login->data_values->title) }} </span>
                                        <h3 class="mt-3 login__left-text">{{ __($login->data_values->heading) }}</h3>
                                        <p class="t-short-para login__left-para">
                                            {{ __($login->data_values->sub_heading) }}
                                        </p>
                                    </div>
                                    <div class="col-12">
                                        <p class="login__left-text lg-text t-heading-font fw-md mb-2">
                                            @lang('Haven\'t an account?')
                                        </p>
                                        <a href="{{ route('user.register') }}" class="btn btn--sm btn--base">
                                            @lang('Sign Up')
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="login__right">
                        <h2 class="mt-0 login__right-text">@lang('Sign In')</h2>
                        <form
                          action="{{ route('user.login') }}"
                          class="login__form row g-3 verify-gcaptcha"
                          autocomplete="off"
                          method="post"
                        >
                        @csrf
                          <div class="col-12">
                            <label
                              for="username"
                              class="form-label sm-text t-heading-font text--white fw-md"
                              >@lang('Username or Email')</label
                            >
                            <input
                              type="text"
                              class="form-control form--control"
                              name="username"
                              id="username"
                              value="{{ old('username') }}"
                              required
                            />
                          </div>
                          <div class="col-12">
                            <label
                              for="password"
                              class="form-label sm-text t-heading-font text--white fw-md"
                              >@lang('Password')</label
                            >
                            <input
                              type="password"
                              class="form-control form--control"
                              name="password"
                              id="password"
                              required
                            />
                          </div>
                          <div class="col-md-12">
                            <x-captcha></x-captcha>
                        </div>
                          <div class="col-6">
                            <div class="form-check">
                              <input
                                class="form-check-input custom--check"
                                type="checkbox"
                                name="remember"
                                id="rememberMe"
                                {{ old('remember') ? 'checked' : '' }}
                              />
                              <label
                                class="form-check-label sm-text t-heading-font text--white fw-md"
                                for="rememberMe"
                              >
                              @lang('Remember Me')
                              </label>
                            </div>
                          </div>
                          <div class="col-6">
                            <a href="{{route('user.password.request')}}" class="t-link d-block text-end t-link--base text--white">
                                @lang('Forgot Password?')
                            </a>
                          </div>
                          <div class="col-12">
                            <button type="submit" class="btn btn--xl btn--base">
                              @lang('Sign In')
                            </button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Login End-->

@endsection
