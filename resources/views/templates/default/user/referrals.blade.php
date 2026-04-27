@extends($activeTemplate.'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-md-12">
            <div class="table-responsive text-nowrap">
            <table class="table custom--table">
                <thead>
                    <tr>
                        <th>@lang('Name')</th>
                        <th>@lang('Username')</th>
                        <th>@lang('Email')</th>
                        <th>@lang('Plan')</th>
                        <th>@lang('Join date')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($referrals as $referral)
                        <tr>
                            <td data-label="@lang('Name')">{{$referral->fullname}}</td>
                            <td data-label="@lang('Username')">{{$referral->username}}</td>
                            <td data-label="@lang('Email')">{{$referral->email}}</td>
                            <td data-label="@lang('Plan')">{{ @$referral->plan->name ?? 'N/A' }}</td>
                            <td data-label="@lang('Join date')">{{showDatetime($referral->created_at)}}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            {{ $referrals->links() }}
        </div>
    </div>
@endsection
