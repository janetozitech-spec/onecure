@extends($activeTemplate . 'layouts.master')
@section('content')
@php
$policies = getContent('policy_pages.element', false, null, true);
@endphp

<div class="card custom--card mt-4 mb-4">
    <div class="card-body">
        <h4 class="card-title font-weight-normal text-white">@lang('Join right')</h4>
        <form class="row g-3 verify-gcaptcha" action="{{ route('user.add.position') }}" method="post" autocomplete="off">
            @csrf
            <div class="col-md-6">
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Referred By')</label>
                <input type="text" class="form-control form--control referral" id="ref_name" value="{{ucfirst($user->username)}}" name="referral" readonly required>
                <input type="hidden" value="{{ucfirst($placement)}}" name="placement">
            </div>
            <div class="col-md-6">
                <input type="hidden" name="pos_id">
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Position')</label>
                <input type="text" class="form-control form--control" value="{{$position}}" name="position" readonly required>
            </div>

            <div class="col-md-6">
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Plan')</label>
                <select class="form--control form-control planInfo" name="plan_id" required>
                    <option value=""> @lang('Select plan')</option>
                    @foreach ($plans as $plan)
                    <option value="{{ $plan->id }}" data-price="{{ showAmount($plan->price) }}">
                        {{ __($plan->name) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Stockiest')</label>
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
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('First Name')</label>
                <input class="form-control form--control" name="firstname" type="text" value="{{ old('firstname') }}" required />
            </div>
            <div class="col-md-6">
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Last Name')</label>
                <input class="form-control form--control" name="lastname" type="text" value="{{ old('lastname') }}" required />
            </div>
            <div class="col-md-6">
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Country')</label>
                <select class="form-control form--control" id="country" name="country" required>
                    @foreach ($countries as $key => $country)
                    <option data-mobile_code="{{ $country->dial_code }}" value="{{ $key }}">
                        {{ __($country->country) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Mobile')</label>
                <div class="input-group">
                    <span class="input-group-text mobile-code"></span>
                    <input name="mobile_code" type="hidden">
                    <input name="country_code" type="hidden">
                    <input class="form--control form-control" id="mobile" name="mobile" type="number" value="{{ old('mobile') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Email')</label>
                <input class="form-control form--control checkUser" name="email" type="email" value="{{ old('email') }}" required />
            </div>
            <div class="col-md-6">
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Username')</label>
                <input class="form-control form--control checkUser" name="username" type="text" value="{{ old('username') }}" required />
            </div>
            <div class="col-md-6">
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Password')</label>
                <div class="hover-input-popup">
                    <input class="form-control form--control" name="password" type="password" required />
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Confirm Password')</label>
                <input class="form-control form--control" name="password_confirmation" type="password" required />
            </div>
            @if ($general->agree)
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input custom--check" id="agree" name="agree" type="checkbox" required />
                    <label class="form-check-label sm-text t-heading-font text--white fw-md" for="agree">
                        @lang('I agree with') @foreach ($policies as $policy)
                        <a class="text--base" href="{{ route('policy.pages', [slug($policy->data_values->title), $policy->id]) }}">{{ __($policy->data_values->title) }}</a>
                        @if (!$loop->last)
                        ,
                        @endif
                        @endforeach
                    </label>
                </div>
            </div>
            @endif

            <div class="col-md-12">
                <x-captcha />
            </div>

            <div class="col-12">
                <button class="btn btn--xl btn--base w-100" type="submit">
                    @lang('Register')
                </button>
            </div>
        </form>
    </div>



</div>

@endsection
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

            $('.showDetails').on('click', function() {
                var modal = $('#exampleModalCenter');


                $('.tree_name').text($(this).data('name'));
                $('.tree_url').attr({
                    "href": $(this).data('treeurl')
                });
                $('.tree_status').text($(this).data('status'));
                $('.tree_plan').text($(this).data('plan'));
                $('.tree_image').attr({
                    "src": $(this).data('image')
                });
                $('.user-details-header').removeClass('Paid');
                $('.user-details-header').removeClass('Free');
                $('.user-details-header').addClass($(this).data('status'));
                $('.tree_ref').text($(this).data('refby'));
                $('.lbv').text($(this).data('lbv'));
                $('.rbv').text($(this).data('rbv'));
                $('.lpaid').text($(this).data('lpaid'));
                $('.rpaid').text($(this).data('rpaid'));
                $('.lfree').text($(this).data('lfree'));
                $('.lpv').text($(this).data('lpv'));
                $('.rpv').text($(this).data('rpv'));
                $('.tlpv').text($(this).data('lpv'));
                $('.trpv').text($(this).data('rpv'));
                $('#exampleModalCenter').modal('show');
            });


            $('.refModal').click(function() {
                var modal = $('#referralModalCenter');
                var username = '{{ auth()->user()->username }}';
                var pos_id = $(this).data('pos_id');
                var side = $(this).data('side');
                modal.find('input[name=referral]').val(username);
                modal.find('input[name=pos_id]').val(pos_id);
                modal.find('input[name=position]').val(side);
                modal.modal('show');
            });


            document.body.addEventListener('click', copy, true);

            function copy(e) {
                var
                    t = e.target,
                    c = t.dataset.copytarget,
                    inp = (c ? document.querySelector(c) : null);
                if (inp && inp.select) {
                    inp.select();
                    try {
                        document.execCommand('copy');
                        inp.blur();
                        notify('success', 'Referral link copied');
                    } catch (err) {
                        alert(`Please press Ctrl/Cmd+C to copy`);
                    }
                }
            }


        })(jQuery);
    </script>
@endpush