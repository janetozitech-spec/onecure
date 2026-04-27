@extends('admin.layouts.app')
@tsknav('setting')
@section('panel')
    <div class="row mb-none-30">
        <div class="col-lg-12 col-md-12 mb-30">
            <div class="card">
                <form action="" method="POST">
                    <div class="card-body">
                        @csrf
                        <div class="row">
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold"> @lang('Site Title') </label>
                                    <input class="form-control " type="text" name="sitename"
                                        value="{{ $general->sitename }}">
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('Currency')</label>
                                    <input class="form-control " type="text" name="cur_text"
                                        value="{{ $general->cur_text }}">
                                </div>
                            </div>

                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('Currency Symbol') </label>
                                    <input class="form-control " type="text" name="cur_sym"
                                        value="{{ $general->cur_sym }}">
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold"> @lang('Timezone')</label>
                                    <select class="select2-basic" name="timezone">
                                        @foreach (timezone_identifiers_list() as $timezone)
                                            <option value="'{{ @$timezone }}'"
                                                @if (config('app.timezone') == $timezone) selected @endif>{{ __($timezone) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold"> @lang('Site Base Color')</label>
                                    <div class="input-group">
                                        <span class="input-group-addon ">
                                            <input type='text' class="form-control  colorPicker"
                                                value="{{ $general->base_color }}" />
                                        </span>
                                        <input type="text" class="form-control  colorCode" name="base_color"
                                            value="{{ $general->base_color }}" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold"> @lang('Balance Transfer Fixed Charge')</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="bal_trans_fixed_charge"
                                            value="{{ getAmount($general->bal_trans_fixed_charge) }}" />
                                        <span class="input-group-text">{{ $general->cur_text }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-3">
                                <div class="form-group">
                                    <label class=" fw-bold"> @lang('Balance Transfer Percent Charge')</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="bal_trans_per_charge"
                                            value="{{ getAmount($general->bal_trans_per_charge) }}" />
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-3">
                                <div class="form-group">
                                    <label class=" fw-bold"> @lang('User Id Prefix')</label>
                                    <input type="text" class="form-control" name="user_prefix"
                                        value="{{ $general->user_prefix }}">
                                </div>
                            </div>
                          <div class="row">
                            <div class="col-xxl-3 col-xl-3">
                                <div class="form-group">
                                    <label class="fw-bold"> @lang('Binary min point')</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="binary_min_point"
                                            value="{{ $general->binary_min_point }}" />
                                        <span class="input-group-text">{{ $general->cur_text }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-3">
                                <div class="form-group">
                                    <label class="fw-bold"> @lang('Binary Level Depth')</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="binary_depth"
                                            value="{{ $general->binary_depth }}" />
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Binary Bonus Daily Cap Flushing')</label>
                                    <div class="input-group">
                                       <select name="flush_caping" class="form-control">
                                        <option value="{{$general->flush_caping}}">{{ucfirst($general->flush_caping)}}</option>
                                        <hr>
                                        <option value="enabled">Enabled</option>
                                        <option value="disabled">Disabled</option>
                                       </select>
                                    </div>
                                </div>
                            </div>
                          </div>

                            <h5 class="my-3">@lang('Purchased Commission')</h5>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class=" fw-bold"> @lang('Direct Buyer') </label>
                                    <div class="input-group">
                                        <input class="form-control " type="number" step="any" name="direct_buyer"
                                            value="{{ getAmount($general->direct_buyer) }}">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-md-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('Caping Flushing')</label>
                                    <div class="input-group">
                                       <select name="flush_caping" id="">
                                        <option value="{{$general->flush_caping}}">{{ucfirst($general->flush_caping)}}</option>
                                        <option value="enable">Enable</option>
                                        <option value="disable">Disable</option>
                                       </select>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('Uplines Commisions')</label>
                                    <div class="input-group">
                                        <input class="form-control " type="text" step="any" name="upline_commission"
                                            value="{{ $general->upline_commission }}">
                                        <span class="input-group-text">Use | to separate commission</span>
                                    </div>
                                </div>
                            </div>

                           

                            <h5 class="my-3">@lang('Configuration')</h5>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('Force SSL')</label>
                                    <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')"
                                        data-off="@lang('Disabled')" name="force_ssl"
                                        @if ($general->force_ssl) checked @endif>
                                </div>
                            </div>


                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('User Registration')</label>
                                    <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')"
                                        data-off="@lang('Disabled')" name="registration"
                                        @if ($general->registration) checked @endif>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('Graduate Next Board')</label>
                                    <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Only Direct Referral')"
                                        data-off="@lang('Direct or Indirect Referral')" name="direct_referral"
                                        @if ($general->direct_referral) checked @endif>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('Force Secure Password')</label>
                                    <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')"
                                        data-off="@lang('Disabled')" name="secure_password"
                                        @if ($general->secure_password) checked @endif>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('Agree policy')</label>
                                    <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')"
                                        data-off="@lang('Disabled')" name="agree"
                                        @if ($general->agree) checked @endif>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold"> @lang('App Debug')</label>
                                    <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')"
                                        data-off="@lang('Disable')" name="debug"
                                        @if (config('app.debug') == true) checked @endif>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold"> @lang('Email Verification')</label>
                                    <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')"
                                        data-off="@lang('Disable')" name="ev"
                                        @if ($general->ev) checked @endif>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold"> @lang('SMS Verification')</label>
                                    <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')"
                                        data-off="@lang('Disable')" name="sv"
                                        @if ($general->sv) checked @endif>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('Email Notification')</label>
                                    <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')"
                                        data-off="@lang('Disable')" name="en"
                                        @if ($general->en) checked @endif>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('SMS Notification')</label>
                                    <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')"
                                        data-off="@lang('Disable')" name="sn"
                                        @if ($general->sn) checked @endif>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-4">
                                <div class="form-group">
                                    <label class=" fw-bold">@lang('Telegram Notification')</label>
                                    <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')"
                                        data-off="@lang('Disable')" name="tn"
                                        @if ($general->tn) checked @endif>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn--primary btn-block btn-lg">@lang('Update')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection



@push('script-lib')
    <script src="{{ asset('assets/admin/js/spectrum.js') }}"></script>
@endpush

@push('style-lib')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/spectrum.css') }}">
@endpush


@push('style')
    <style>
        .sp-replacer {
            padding: 0;
            border: 1px solid rgba(0, 0, 0, .125);
            border-radius: 5px 0 0 5px;
            border-right: none;
        }

        .sp-preview {
            width: 100px;
            height: 49px;
            border: 0;
        }

        .sp-preview-inner {
            width: 110px;
        }

        .sp-dd {
            display: none;
        }

        .select2-container .select2-selection--single,
        .select2-container--default .select2-selection--single .select2-selection__arrow,
        .select2-container .select2-selection--single {
            height: 50px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 50px;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            $('.colorPicker').spectrum({
                color: $(this).data('color'),
                change: function(color) {
                    $(this).parent().siblings('.colorCode').val(color.toHexString().replace(/^#?/, ''));
                }
            });

            $('.colorCode').on('input', function() {
                var clr = $(this).val();
                $(this).parents('.input-group').find('.colorPicker').spectrum({
                    color: clr,
                });
            });

            $('.select2-basic').select2({
                dropdownParent: $('.card-body')
            });

            $('select[name=timezone]').val();
        })(jQuery);
    </script>
@endpush
