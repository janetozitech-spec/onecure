@extends('admin.layouts.app')

@section('panel')
    <div class="row gy-4">

        <div class="col-xl-12">
            <div class="row gy-4">
                <div class="col-xxl-4 col-xl-6 col-lg-12 col-sm-6">
                    <div
                        class="dashboard-w1 style--two bg--1 b-radius--10 box-shadow d-flex align-items-center has--link flex-wrap">
                        <a class="item--link" href="{{ route('admin.users.deposits', $user->id) }}"></a>
                        <i class="fa fa-credit-card dw1-icon"></i>
                        <div class="left d-flex align-items-center flex-wrap">
                            <i class="fa fa-credit-card text-white"></i>
                            <div class="content">
                                <h3 class="amount fw-medium text-white">
                                    {{ __($general->cur_sym) }}{{ showAmount($totalDeposit) }}</h3>
                                <span class="text--small text-white">@lang('Deposited')</span>
                            </div>
                        </div>
                    </div>
                </div><!-- dashboard-w1 end -->

                <div class="col-xxl-4 col-xl-6 col-lg-12 col-sm-6">
                    <div
                        class="dashboard-w1 style--two bg--2 b-radius--10 box-shadow d-flex align-items-center has--link flex-wrap">
                        <a class="item--link" href="{{ route('admin.users.withdrawals', $user->id) }}"></a>
                        <i class="fa fa-wallet dw1-icon"></i>
                        <div class="left d-flex align-items-center flex-wrap">
                            <i class="fa fa-wallet text-white"></i>
                            <div class="content">
                                <h3 class="amount fw-medium text-white">
                                    {{ __($general->cur_sym) }}{{ showAmount($totalWithdraw) }}</h3>
                                <span class="text--small text-white">@lang('Withdrawn')</span>
                            </div>
                        </div>
                    </div>
                </div><!-- dashboard-w1 end -->

                <div class="col-xxl-4 col-xl-6 col-lg-12 col-sm-6">
                    <div
                        class="dashboard-w1 style--two bg--18 b-radius--10 box-shadow d-flex align-items-center has--link flex-wrap">
                        <a class="item--link" href="{{ route('admin.users.transactions', $user->id) }}"></a>
                        <i class="la la-exchange-alt dw1-icon"></i>
                        <div class="left d-flex align-items-center flex-wrap">
                            <i class="la la-exchange-alt text-white"></i>
                            <div class="content">
                                <h3 class="amount fw-medium text-white">{{ $totalTransaction }}</h3>
                                <span class="text--small text-white">@lang('Transactions')</span>
                            </div>
                        </div>
                    </div>
                </div><!-- dashboard-w1 end -->
                <div class="col-xxl-4 col-xl-6 col-lg-12 col-sm-6">
                    <div
                        class="dashboard-w1 style--two bg--success b-radius--10 box-shadow d-flex align-items-center has--link flex-wrap">
                        <i class="la la-exchange-alt dw1-icon"></i>
                        <div class="left d-flex align-items-center flex-wrap">
                            <i class="las la-money-bill-wave text-white"></i>
                            <div class="content">
                                <h3 class="amount fw-medium text-white">
                                    {{ $general->cur_sym }}{{ showAmount($user->commission_wallet) }}</h3>
                                <span class="text--small text-white">@lang('Commission')</span>
                            </div>
                        </div>
                    </div>
                </div><!-- dashboard-w1 end -->

                <div class="col-xxl-4 col-xl-6 col-lg-12 col-sm-6">
                    <div
                        class="dashboard-w1 style--two bg--10 b-radius--10 box-shadow d-flex align-items-center has--link flex-wrap">
                        <a class="item--link" href="{{ route('admin.users.transactions', $user->id) }}"></a>
                        <i class="la la-money dw1-icon"></i>
                        <div class="left d-flex align-items-center flex-wrap">
                            <i class="la la-money text-white"></i>
                            <div class="content">
                                <h3 class="amount fw-medium text-white">
                                    {{ __($general->cur_sym) }}{{ showAmount($user->balance) }}</h3>
                                <span class="text--small text-white">@lang('Current Balance')</span>
                            </div>
                        </div>
                    </div>
                </div><!-- dashboard-w1 end -->
                <div class="col-xxl-4 col-xl-6 col-lg-12 col-sm-6">
                    <div
                        class="dashboard-w1 style--two bg--11 b-radius--10 box-shadow d-flex align-items-center has--link flex-wrap">
                        <i class="la la-money dw1-icon"></i>
                        <div class="left d-flex align-items-center flex-wrap">
                            <i class="las la-briefcase text-white"></i>
                            <div class="content">
                                <h3 class="amount fw-medium text-white">
                                    {{ showAmount($user->bv_amount) }} @lang('BV')</h3>
                                <span class="text--small text-white">@lang('Current BV')</span>
                            </div>
                        </div>
                    </div>
                </div><!-- dashboard-w1 end -->
            </div>

            <div class="row gy-4 mt-1">
                @if (checkPermission('5.8.2'))
                    <div class="col-lg-4 col-xl-2">
                        <button class="btn btn--success btn--shadow btn-block btn-lg bal-btn" data-bs-toggle="modal"
                            data-bs-target="#addSubModal" data-act="add">
                            <i class="las la-plus-circle"></i> @lang('Balance')
                        </button>
                    </div>
                    <div class="col-lg-4 col-xl-2">
                        <button class="btn btn--danger btn--shadow btn-block btn-lg bal-btn" data-bs-toggle="modal"
                            data-bs-target="#addSubModal" data-act="sub">
                            <i class="las la-minus-circle"></i> @lang('Balance')
                        </button>
                    </div>
                @endif
                @if (checkPermission('5.8.6'))
                    <div class="col-lg-4 col-xl-2">
                        <button class="btn btn--success btn--shadow btn-block btn-lg bv-btn" data-bs-toggle="modal"
                            data-bs-target="#addSubBvModal" data-act="add">
                            <i class="las la-plus-circle"></i> @lang('Add BV')
                        </button>
                    </div>
                @endif
                @if (checkPermission('5.8.7'))
                    <div class="col-lg-4 col-xl-2">
                        <button class="btn btn--danger btn--shadow btn-block btn-lg bv-btn" data-bs-toggle="modal"
                            data-bs-target="#addSubBvModal" data-act="sub">
                            <i class="las la-minus-circle"></i> @lang('Subtract BV')
                        </button>
                    </div>
                @endif

                <div class="col-lg-4 col-xl-2">
                    <a class="btn btn--primary btn--shadow btn-block btn-lg"
                        href="{{ route('admin.users.login.history.single', $user->id) }}">
                        <i class="las la-list-alt"></i>@lang('Logins')
                    </a>
                </div>
                @if (checkPermission('5.8.5'))
                    <div class="col-lg-4 col-xl-2">
                        <a class="btn btn--dark btn--shadow btn-block btn-lg"
                            href="{{ route('admin.users.notification.single', $user->id) }}">
                            <i class="las la-envelope"></i> @lang('Send Notification')
                        </a>
                    </div>
                @endif
                <div class="col-lg-4 col-xl-2">
                    <a class="btn btn--secondary btn--shadow btn-block btn-lg"
                        href="{{ route('admin.users.notification.log', $user->id) }}">
                        <i class="las la-bell"></i>@lang('Notifications')
                    </a>
                </div>
                @if (checkPermission('5.8.4'))
                    <div class="col-lg-4 col-xl-2">
                        <a class="btn btn--primary btn--gradi btn--shadow btn-block btn-lg"
                            href="{{ route('admin.users.login', $user->id) }}" target="_blank">
                            <i class="las la-sign-in-alt"></i>@lang('Login as User')
                        </a>
                    </div>
                @endif
            </div>

            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title border-bottom pb-2">@lang('User Profile')</h5>

                    <form action="{{ route('admin.users.update', [$user->id]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Username')</label>
                                    <input class="form-control" name="username" type="text"
                                        value="{{ $user->username }}" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('First Name')</label>
                                    <input class="form-control" name="firstname" type="text"
                                        value="{{ $user->firstname }}" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Last Name') </label>
                                    <input class="form-control" name="lastname" type="text"
                                        value="{{ $user->lastname }}" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Email') </label>
                                    <input class="form-control" name="email" type="email"
                                        value="{{ $user->email }}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Password') <span class="text--dark"
                                            title="@lang('User password will be reset by your present password.')"><i
                                                class="fas fa-question-circle"></i></span></label>
                                    <input class="form-control" name="password" type="text">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Telegram Username')</label>
                                    <input class="form-control" name="telegram_username"
                                        value="{{ $user->telegram_username }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Mobile Number') </label>
                                    <div class="input-group">
                                        <span class="input-group-text mobile-code"></span>
                                        <input class="form-control checkUser" id="mobile" name="mobile"
                                            type="number" value="{{ old('mobile') }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold required">@lang('Country')</label>
                                    <select class="form-control" id="country" name="country" required>
                                        @foreach ($countries as $key => $country)
                                            <option data-mobile_code="{{ $country->dial_code }}"
                                                value="{{ $key }}">{{ __($country->country) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('City') </label>
                                    <input class="form-control" name="city" type="text"
                                        value="{{ @$user->address->city }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('State') </label>
                                    <input class="form-control" name="state" type="text"
                                        value="{{ @$user->address->state }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Zip/Postal Code') </label>
                                    <input class="form-control" name="zip" type="text"
                                        value="{{ @$user->address->zip }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Address') </label>
                                    <input class="form-control" name="address" type="text"
                                        value="{{ @$user->address->address }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Status') </label>
                                    <input name="status" data-onstyle="-success" data-offstyle="-danger"
                                        data-toggle="toggle" data-on="@lang('Active')" data-off="@lang('Banned')"
                                        data-width="100%" data-height="50" type="checkbox"
                                        @if ($user->status) checked @endif>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Email Verification') </label>
                                    <input name="ev" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Verified')"
                                        data-off="@lang('Unverified')" type="checkbox"
                                        @if ($user->ev) checked @endif>
                                </div>

                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('SMS Verification') </label>
                                    <input name="sv" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Verified')"
                                        data-off="@lang('Unverified')" type="checkbox"
                                        @if ($user->sv) checked @endif>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('2FA Verification') </label>
                                    <input name="ts" data-width="100%" data-height="50" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-on="@lang('Enable')"
                                        data-off="@lang('Disable')" type="checkbox"
                                        @if ($user->ts) checked @endif>
                                </div>
                            </div>
                        </div>

                        @if (checkPermission('5.8.1'))
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button class="btn btn--primary btn-block btn-lg"
                                            type="submit">@lang('Submit')
                                        </button>
                                    </div>
                                </div>

                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Add Sub Balance MODAL --}}
    <div class="modal fade" id="addSubModal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><span class="type"></span> <span>@lang('Balance')</span></h5>
                    <button class="close bg--danger text-white" data-bs-dismiss="modal" type="button"
                        aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.users.add.sub.balance', $user->id) }}" method="POST">
                    @csrf
                    <input name="act" type="hidden">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Amount')</label>
                            <div class="input-group">
                                <input class="form-control" name="amount" type="text"
                                    placeholder="@lang('Please provide positive amount')">
                                <div class="input-group-text">{{ __($general->cur_text) }}</div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>@lang('Remark')</label>
                            <textarea class="form-control" name="remark" placeholder="@lang('Remark')" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary btn-block" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addSubBvModal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><span class="type"></span> <span>@lang('BV')</span></h5>
                    <button class="close bg--danger text-white" data-bs-dismiss="modal" type="button"
                        aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.users.add.sub.bv', $user->id) }}" method="POST">
                    @csrf
                    <input name="act" type="hidden">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Amount')</label>
                            <div class="input-group">
                                <input class="form-control" name="amount" type="text"
                                    placeholder="@lang('Please provide bv amount')">
                                <div class="input-group-text">@lang('BV')</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary btn-block" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script>
        $('.bal-btn').click(function() {
            var act = $(this).data('act');
            $('#addSubModal').find('input[name=act]').val(act);
            if (act == 'add') {
                $('.type').text('Add');
            } else {
                $('.type').text('Subtract');
            }
        });
        $('.bv-btn').click(function() {
            var act = $(this).data('act');
            $('#addSubBvModal').find('input[name=act]').val(act);
            if (act == 'add') {
                $('.type').text('Add');
            } else {
                $('.type').text('Subtract');
            }
        });


        let mobileElement = $('.mobile-code');
        $('select[name=country]').change(function() {
            mobileElement.text(`+${$('select[name=country] :selected').data('mobile_code')}`);
        });


        $('select[name=country]').val('{{ @$user->country_code }}');
        let dialCode = $('select[name=country] :selected').data('mobile_code');
        let mobileNumber = `{{ $user->mobile }}`;
        mobileNumber = mobileNumber.replace(dialCode, '');
        $('input[name=mobile]').val(mobileNumber);
        mobileElement.text(`+${dialCode}`);
    </script>
@endpush
