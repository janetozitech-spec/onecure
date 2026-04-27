@extends($activeTemplate.'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-md-8">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card custom--card">
                        <div class="card-body text-center border-bottom">
                            <img src="{{ getImage(fileManager()->profile()->user->path.'/'.$user->image) }}" alt="profile-image" class="user-image w-100">
                            <h5 class="card-title mt-3 text-white">{{ $user->fullname }}</h5>
                        </div>
                        <div class="card-body">
                            <p class="clearfix">
                                <span class="float-start">@lang('Username')</span>
                                <span class="float-end fw-bold">{{ $user->username }}</span>
                            </p>
                            <p class="clearfix">
                                <span class="float-start">@lang('E-mail')</span>
                                <span class="float-end">{{ $user->email }}</span>
                            </p>
                            <p class="clearfix">
                                <span class="float-start">@lang('Phone')</span>
                                <span class="float-end">{{ '+'.$user->mobile ?: 'Not available'}}</span>
                            </p>
                            <p class="clearfix">
                                <span class="float-start">@lang('Balance')</span>
                                <span class="float-end">{{ $general->cur_sym }}{{ showAmount($user->balance) }}</span>
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div class="col-md-12 mt-4">
            <div class="table-responsive--md">
                <table class="table custom--table">
                    <thead>
                        <tr>
                            <th>@lang('Paid left') </th>
                            <th>@lang('Paid right') </th>
                            <th>@lang('Free left') </th>
                            <th>@lang('Free right') </th>
                            <th>@lang('Bv left') </th>
                            <th>@lang('Bv right') </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td data-label="@lang('Paid left')">{{$logs->paid_left}}</td>
                            <td data-label="@lang('Paid right')">{{$logs->paid_right}}</td>
                            <td data-label="@lang('Free left')">{{$logs->free_left}}</td>
                            <td data-label="@lang('Free right')">{{$logs->free_right}}</td>
                            <td data-label="@lang('Bv left')">{{showAmount($logs->bv_left)}}</td>
                            <td data-label="@lang('Bv right')">{{showAmount($logs->bv_right)}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
