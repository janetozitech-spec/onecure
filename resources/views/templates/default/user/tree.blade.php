@extends($activeTemplate . 'layouts.master')
@section('content')
    @php
        $policies = getContent('policy_pages.element', false, null, true);
    @endphp
    <div class="card custom--card mt-4 mb-4">
        <div class="card-body">
            <h4 class="card-title font-weight-normal text-white">@lang('Join left')</h4>
            <form id="copyBoard">
                <div class="row align-items-center">
                    <div class="col-md-10 my-1">
                        <input value="{{ route('home') }}?reference={{ auth()->user()->username }}&position=left" type="url" id="ref" class="form-control form--control" readonly>
                    </div>
                    <div class="col-md-2 my-1">
                        <button type="button" @click="copyBtnClick" data-copytarget="#ref" id="copybtn" class="btn btn--base btn-block"> <i class="fa fa-copy"></i> @lang('Copy')</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body">
            <h4 class="card-title font-weight-normal text-white">@lang('Join right')</h4>
            <form id="copyBoard2">
                <div class="row align-items-center">
                    <div class="col-md-10 my-1">
                        <input value="{{ route('home') }}?reference={{ auth()->user()->username }}&position=right" type="url" id="ref2" class="form-control form--control" readonly>
                    </div>
                    <div class="col-md-2 my-1">
                        <button type="button" @click="copyBtnClick" data-copytarget="#ref2" id="copybtn2" class="btn btn--base btn-block"> <i class="fa fa-copy"></i> @lang('Copy')</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card custom--card">
        <div class="row text-center justify-content-center llll">
            <div class="w-1">
                @php echo showSingleUserinTree($tree['a']); @endphp
            </div>
        </div>
        <div class="row text-center justify-content-center llll">
            <div class="w-2">
                @php echo showSingleUserinTree($tree['b'],$tree['a'],'left'); @endphp
            </div>
            <div class="w-2 ">
                @php echo showSingleUserinTree($tree['c'],$tree['a'],'right'); @endphp
            </div>
        </div>
        <div class="row text-center justify-content-center llll">
            <div class="w-4 ">
                @php echo showSingleUserinTree($tree['d'],$tree['b'],'left'); @endphp
            </div>
            <div class="w-4 ">
                @php echo showSingleUserinTree($tree['e'],$tree['b'],'right'); @endphp
            </div>
            <div class="w-4 ">
                @php echo showSingleUserinTree($tree['f'],$tree['c'],'left'); @endphp
            </div>
            <div class="w-4 ">
                @php echo showSingleUserinTree($tree['g'],$tree['c'],'right'); @endphp
            </div>

        </div>
        <div class="row text-center justify-content-center llll">
            <div class="w-8">
                @php echo showSingleUserinTree($tree['h'],$tree['d'],'left'); @endphp
            </div>
            <div class="w-8">
                @php echo showSingleUserinTree($tree['i'],$tree['d'],'right'); @endphp
            </div>
            <div class="w-8">
                @php echo showSingleUserinTree($tree['j'],$tree['e'],'left'); @endphp
            </div>
            <div class="w-8">
                @php echo showSingleUserinTree($tree['k'],$tree['e'],'right'); @endphp
            </div>
            <div class="w-8">
                @php echo showSingleUserinTree($tree['l'],$tree['f'],'left'); @endphp
            </div>
            <div class="w-8">
                @php echo showSingleUserinTree($tree['m'],$tree['f'],'right'); @endphp
            </div>
            <div class="w-8">
                @php echo showSingleUserinTree($tree['n'],$tree['g'],'left'); @endphp
            </div>
            <div class="w-8">
                @php echo showSingleUserinTree($tree['o'],$tree['g'],'right'); @endphp
            </div>
        </div>
    </div>

    <div class="modal custom--modal fade user-details-modal-area" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">@lang('User Details')</h5>
                    <button class="btn btn--danger" data-bs-dismiss="modal" type="button"><span>×</span></button>
                </div>
                <div class="modal-body">
                    <div class="user-details-modal">
                        <div class="user-details-header ">
                            <div class="thumb"><img src="#" alt="*" class="tree_image" style="width: 100%; height: 100%;">
                            </div>
                            <div class="content">
                                <a class="user-name tree_url tree_name text--primary" href=""></a>
                                <span class="user-status tree_status"></span>
                                <span class="user-status tree_plan"></span>
                            </div>
                        </div>
                        <div class="user-details-body text-center">
                            <h6 class="my-3">@lang('Referred By') : <span class="tree_ref"></span></h6>
                            <table class="table table-bordered">
                                <tr>
                                    <th>&nbsp;</th>
                                    <th class="text-white">@lang('LEFT')</th>
                                    <th class="text-white">@lang('RIGHT')</th>
                                </tr>
                                <tr>
                                    <td>@lang('Current BV')</td>
                                    <td><span class="lbv"></span></td>
                                    <td><span class="rbv"></span></td>
                                </tr>
                                <tr>
                                    <td>@lang('Free Member')</td>
                                    <td><span class="lfree"></span></td>
                                    <td><span class="rfree"></span></td>
                                </tr>
                                <tr>
                                    <td>@lang('Paid Member')</td>
                                    <td><span class="lpaid"></span></td>
                                    <td><span class="rpaid"></span></td>
                                </tr>
                                <tr>
                                    <td>@lang('PV')</td>
                                    <td><span class="lpv"></span></td>
                                    <td><span class="rpv"></span></td>
                                </tr>
                                <tr>
                                    <td>@lang('Team PV')</td>
                                    <td><span class="tlpv"></span></td>
                                    <td><span class="trpv"></span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal custom--modal fade" id="referralModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">@lang('Tree Wise Register/Referral Link')</h5>
                    <button class="btn btn--danger" data-bs-dismiss="modal" type="button"><span>×</span></button>
                </div>

                <div class="modal-body">

                    <form class="row g-3 verify-gcaptcha" action="{{ route('user.add.position') }}" method="post" autocomplete="off">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Referred By')</label>
                            <input type="text" class="form-control form--control referral" id="ref_name" name="referral" readonly required>
                        </div>
                        <div class="col-md-6">
                            <input type="hidden" name="pos_id">
                            <label class="form-label sm-text t-heading-font text--white fw-md">@lang('Position')</label>
                            <input type="text" class="form-control form--control" id="position" name="position" readonly required>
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
        </div>
    </div>
@endsection

@push('style')
    <link href="{{ asset('assets/global/css/tree.css') }}" rel="stylesheet">
    <style>
        .user {
            display: block;
        }

        .free-user {
            border: 5px solid #f1c40f !important;
        }

        .user-name:hover {
            color: #33BDFF;
        }
    </style>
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
