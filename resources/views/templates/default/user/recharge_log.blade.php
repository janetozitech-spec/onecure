@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-md-12">
            @include($activeTemplate . 'partials.report_nav')
            <div class="table-responsive--md">
                <table class="custom--table table">
                    <thead>
                        <tr>
                            <th>@lang('Pin No')</th>
                            <th>@lang('Time')</th>
                            <th>@lang('Amount')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recharges as $recharge)
                            <tr>
                                <td data-label="@lang('Pin No')">{{ $recharge->pin_no }}</td>
                                <td data-label="@lang('Date')">{{ diffForHumans($recharge->used_date) }}</td>
                                <td data-label="@lang('Amount')"> {{ showAmount($recharge->amount) }} {{ $general->cur_text }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $recharges->links() }}
        </div>
    </div>
@endsection
