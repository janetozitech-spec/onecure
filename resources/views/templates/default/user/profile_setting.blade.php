@extends($activeTemplate.'layouts.master')
@section('content')
        <div class="row justify-content-center mt-4 mb-4">
            <div class="col-md-12">
                <div class="card custom--card">
                    <div class="card-body">
                        <form class="register prevent-double-click" action="" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <label for="InputFirstname" class="col-form-label">@lang('First Name')</label>
                                    <input type="text" class="form-control form--control" id="InputFirstname" name="firstname" value="{{$user->firstname}}" minlength="3">
                                </div>
                                <div class="form-group col-sm-6">
                                    <label for="lastname" class="col-form-label">@lang('Last Name')</label>
                                    <input type="text" class="form-control form--control" id="lastname" name="lastname" value="{{$user->lastname}}" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-sm-4">
                                    <label for="email" class="col-form-label">@lang('E-mail Address')</label>
                                    <input class="form-control form--control" id="email" value="{{$user->email}}" readonly>
                                </div>
                                <div class="form-group col-sm-4">
                                    <label for="phone" class="col-form-label">@lang('Mobile Number')</label>
                                    <input class="form-control form--control" id="phone" value="{{$user->mobile}}" readonly>
                                </div>
                                <div class="form-group col-sm-4">
                                    <label for="telegram_username" class="col-form-label">@lang('Telegram Username') @if($general->tn) <a href="http://t.me/{{ $general->telegram_config->name }}" class="text--base" target="_blank">@lang('Get Telegram Notification')</a> @endif</label>
                                    <div class="input-group">
                                        <span class="input-group-text">@</span>
                                        <input class="form-control form--control" name="telegram_username" id="telegram_username" value="{{$user->telegram_username}}">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <label for="address" class="col-form-label">@lang('Address')</label>
                                    <input type="text" class="form-control form--control" id="address" name="address" placeholder="@lang('Address')" value="{{@$user->address->address}}" required="">
                                </div>
                                <div class="form-group col-sm-6">
                                    <label for="state" class="col-form-label">@lang('State')</label>
                                    <input type="text" class="form-control form--control" id="state" name="state" value="{{@$user->address->state}}" required="">
                                </div>
                            </div>


                            <div class="row">
                                <div class="form-group col-sm-4">
                                    <label for="zip" class="col-form-label">@lang('Zip Code')</label>
                                    <input type="text" class="form-control form--control" id="zip" name="zip" value="{{@$user->address->zip}}" required="">
                                </div>


                                <div class="form-group col-sm-4">
                                    <label for="city" class="col-form-label">@lang('City')</label>
                                    <input type="text" class="form-control form--control" id="city" name="city" value="{{@$user->address->city}}" required="">
                                </div>

                                <div class="form-group col-sm-4">
                                    <label class="col-form-label">@lang('Country')</label>
                                    <input class="form-control form--control" value="{{@$user->address->country}}" disabled>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <label class="col-form-label">@lang('Image')</label>
                                    <input type="file" class="form-control form--control form-control" name="image">
                                </div>
                            </div>
                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-block btn--base">@lang('Submit')</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
@endsection
