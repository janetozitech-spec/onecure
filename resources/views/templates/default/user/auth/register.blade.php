@extends($activeTemplate . 'layouts.app')
@section('panel')
    @php
        $register = getContent('register.content', true);
        $policies = getContent('policy_pages.element', false, null, true);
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
                                    <div class="login__left"
                                        style="background-image: url({{ getImage('assets/images/frontend/register/' . $register->data_values->image, '960x940') }});">
                                        <div class="login__left-content">
                                            <div class="row g-4 g-md-0">
                                                <div class="col-12">
                                                    <a class="logo" href="{{ route('home') }}">
                                                        <img class="img-fluid logo__is"
                                                            src="{{ getImage(fileManager()->logoIcon()->path . '/logo.png') }}"
                                                            alt="mlmking" />
                                                    </a>
                                                </div>
                                                <div class="col-12">
                                                    <span class="section__subtitle mt-3">
                                                        {{ __($register->data_values->title) }} </span>
                                                    <h3 class="login__left-text mt-3">
                                                        {{ __($register->data_values->heading) }}</h3>
                                                    <p class="t-short-para login__left-para">
                                                        {{ __($register->data_values->sub_heading) }}
                                                    </p>
                                                </div>
                                                <div class="col-12">
                                                    <p class="login__left-text lg-text t-heading-font fw-md mb-2">
                                                        @lang('Already Have an account?')
                                                    </p>
                                                    <a class="btn btn--sm btn--base" href="{{ route('user.login') }}">
                                                        @lang('Sign In')
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="login__right">
                                        <h2 class="login__right-text mt-0">@lang('Sign Up')</h2>
                                        <form class="login__form row g-3 verify-gcaptcha"
                                            action="{{ route('user.register') }}" method="post" autocomplete="off">
                                            @csrf
                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Referred By')</label>
                                                <input class="form-control form--control referral" name="refer_by"
                                                    type="text" value="{{ session()->get('reference') }}"
                                                    @if (session()->get('reference')) readonly @endif required>
                                                <small class="text--danger" id="ref"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Position')</label>
                                                @if (session()->get('position'))
                                                    <input class="form-control form--control" type="text"
                                                        value="{{ session()->get('position') }}" readonly>
                                                    <input name="position" type="hidden"
                                                        value="{{ session()->get('position') == 'left' ? 'left' : 'right'}}">
                                                    @php echo $joining; @endphp
                                                @else
                                                    <select class="form--control form-control position" id="position"
                                                        name="position" @if (session()->get('position')) readonly @endif
                                                        required>
                                                        @foreach (getMlmPosition()['positions'] as $k => $v)
                                                            <option value="{{ $k }}"
                                                                @if (ucfirst(session()->get('position')) == $v) selected @endif>
                                                                @lang($v)</option>
                                                        @endforeach
                                                    </select>
                                                    <small id="position-test"><span
                                                            class="text--danger">@lang('Please choose referral username first')</span></small>
                                                @endif
                                            </div>
                                            <div class="col-md-12">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Recharge Pin Code')</label>
                                                <input class="form-control form--control rechargePinCode"
                                                    name="recharge_pin" type="text" value="{{ old('recharge_pin') }}"
                                                    required />
                                                <small class="text--danger d-none pin-status"></small>

                                            </div>
                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Plan')</label>
                                                <select class="form--control form-control planInfo" name="plan_id" required>
                                                    <option value=""> @lang('Select plan')</option>
                                                    @foreach ($plans as $plan)
                                                        <option value="{{ $plan->id }}"
                                                            data-price="{{ showAmount($plan->price) }}">
                                                            {{ __($plan->name) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Stockiest')</label>
                                                <select class="form--control form-control" name="stockiest" required>
                                                    <option value=""> @lang('Select stockiest')</option>
                                                    @foreach ($stockiests as $user)
                                                        <option value="{{ $user->id }}">
                                                            {{ __($user->username) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('First Name')</label>
                                                <input class="form-control form--control" name="firstname" type="text"
                                                    value="{{ old('firstname') }}" required />
                                            </div>
                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Last Name')</label>
                                                <input class="form-control form--control" name="lastname" type="text"
                                                    value="{{ old('lastname') }}" required />
                                            </div>
                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Country')</label>
                                                <select class="form-control form--control" id="country" name="country"
                                                    required>
                                                    @foreach ($countries as $key => $country)
                                                        <option data-mobile_code="{{ $country->dial_code }}"
                                                            value="{{ $key }}">{{ __($country->country) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Mobile')</label>
                                                <div class="input-group">
                                                    <span class="input-group-text mobile-code"></span>
                                                    <input name="mobile_code" type="hidden">
                                                    <input name="country_code" type="hidden">
                                                    <input class="form--control form-control" id="mobile"
                                                        name="mobile" type="number" value="{{ old('mobile') }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Email')</label>
                                                <input class="form-control form--control" name="email"
                                                    type="email" value="{{ old('email') }}" required />
                                            </div>
                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Username')</label>
                                                <input class="form-control form--control checkUser" name="username"
                                                    type="text" value="{{ old('username') }}" required />
                                                <small class="text--danger usernameExist"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Password')</label>
                                                <div class="hover-input-popup">
                                                    <input class="form-control form--control" name="password"
                                                        type="password" required />
                                                    @if ($general->secure_password)
                                                        <div class="input-popup">
                                                            <p class="error lower">@lang('1 small letter minimum')</p>
                                                            <p class="error capital">@lang('1 capital letter minimum')</p>
                                                            <p class="error number">@lang('1 number minimum')</p>
                                                            <p class="error special">@lang('1 special character minimum')</p>
                                                            <p class="error minimum">@lang('6 character password')</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label
                                                    class="form-label sm-text t-heading-font text--white fw-md">@lang('Confirm Password')</label>
                                                <input class="form-control form--control" name="password_confirmation"
                                                    type="password" required />
                                            </div>

                                            <div class="col-md-12">
                                                <x-captcha></x-captcha>
                                            </div>

                                            @if ($general->agree)
                                                <div class="col-12">
                                                    <div class="form-check">
                                                        <input class="form-check-input custom--check" id="agree"
                                                            name="agree" type="checkbox" required />
                                                        <label
                                                            class="form-check-label sm-text t-heading-font text--white fw-md"
                                                            for="agree">
                                                            @lang('I agree with') @foreach ($policies as $policy)
                                                                <a class="text--base"
                                                                    href="{{ route('policy.pages', [slug($policy->data_values->title), $policy->id]) }}">{{ __($policy->data_values->title) }}</a>
                                                                @if (!$loop->last)
                                                                    ,
                                                                @endif
                                                            @endforeach
                                                        </label>
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="col-12">
                                                <button class="btn btn--xl btn--base btn-block" type="submit">
                                                    @lang('Register')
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
@push('style')
    <style>
        .country-code .input-group-prepend .input-group-text {
            background: #fff !important;
        }

        .country-code select {
            border: none;
        }

        .country-code select:focus {
            border: none;
            outline: none;
        }
    </style>
@endpush
@push('script-lib')
    <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
@endpush
@push('script')
    <script>
        (function($) {
            "use strict";
            @if ($mobile_code)
                $(`option[data-code={{ $mobile_code }}]`).attr('selected', '');
            @endif
            let mobileElement = $('.mobile-code');
            $('select[name=country]').change(function() {
                mobileElement.text(`+${$('select[name=country] :selected').data('mobile_code')}`);
            });

            mobileElement.text(`+ ${$('select[name=country] :selected').data('mobile_code')}`);
            $('.checkUser').on('focusout', function(e) {
                let url = '{{ route('user.checkUser') }}';
                let value = $(this).val();
                let column = $(this).attr('name');
                let data = {
                    _token: '{{ csrf_token() }}'
                }
                if (column == 'mobile') {
                    value = `${mobileElement.text().substr(1)}${value}`;
                }
                data.value = value;
                data.column = column;
                if (value && column) {
                    $.post(url, data, function(response) {
                        if (response.status == 'exists') {
                            if (column == 'email') {
                                $('#existModalCenter').modal('show');
                            } else {
                                $(`.${column}Exist`).text(response.message);
                            }
                        }
                    });
                }
            });

            @if ($general->secure_password)
                $('input[name=password]').on('input', function() {
                    secure_password($(this));
                });
            @endif


            var not_select_msg = $('#position-test').html();
            $(document).on('focusout', '[name=refer_by]', function() {
                checkReferral()
            });

            @if (session()->get('reference'))
                checkReferral()
            @endif

            function checkReferral() {
                var referrer = $('[name=refer_by]').val();
                var token = "{{ csrf_token() }}";
                $.ajax({
                    type: "POST",
                    url: "{{ route('check.referral') }}",
                    data: {
                        'referrer': referrer,
                        '_token': token
                    },
                    success: function(data) {
                        if (data.success) {
                            $('select[name=position]').removeAttr('disabled');
                            $('#position-test').text('');
                        } else {
                            $('select[name=position]').attr('disabled', true);
                            $('#position-test').html(not_select_msg);
                        }
                        $("#ref").html(data.msg);
                    }
                });
            }

            $(document).change('#position', function() {
                updateHand();
            }).change();

            @if (session()->get('reference'))
                updateHand();
            @endif

            function updateHand() {
                var pos = $('[name=position]').val();
                var referrer = $('[name=refer_by]').val();
                var token = "{{ csrf_token() }}";
                $.ajax({
                    type: "POST",
                    url: "{{ route('get.user.position') }}",
                    data: {
                        'referrer': referrer,
                        'position': pos,
                        '_token': token
                    },
                    success: function(data) {
                        $("#position-test").html(data.msg);
                    }
                });
            }

            //*plan manage*//
            $('.rechargePinCode').on('focusout', function() {
                var rechargePin = $(this).val();
                var planId = $('select[name=plan_id]').find(':selected').val();
                if (!planId) {
                    return notify('warning', 'Please select a plan.')
                }
                purchasePlanByRPIN(rechargePin, planId);
            });

            $('select[name="plan_id"]').on('change', function() {
                var rechargePin = $('input[name="recharge_pin"]').val();
                var planId = $(this).find(':selected').val();
                purchasePlanByRPIN(rechargePin, planId);
            });


            function purchasePlanByRPIN(rechargePin, planId) {
                var token = "{{ csrf_token() }}";
                $(".pin-status").addClass('d-none');
                $.ajax({
                    type: "POST",
                    url: "{{ route('check.recharge.pin') }}",
                    data: {
                        'recharge_pin': rechargePin,
                        'plan_id': planId,
                        '_token': token
                    },
                    success: function(data) {
                        if (data.success) {
                            $(".pin-status").removeClass('d-none text--danger').addClass('text--success')
                                .html(data.msg);
                        } else {
                            $(".pin-status").removeClass('d-none text--success').addClass('text--danger')
                                .html(data.msg);
                        }

                    }
                });
            }


        })(jQuery);
    </script>
@endpush
