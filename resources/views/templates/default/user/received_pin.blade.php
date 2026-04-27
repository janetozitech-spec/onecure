@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-md-12">
            <div class="mb-2 text-end report-menu">
                <a href="{{ route('user.transferred.pin') }}"
                    class="btn btn--base btn-sm mb-2 {{ menuActive('user.transferred.pin') }}">
                    @lang('Transferred Recharge Pin')
                </a>
            </div>
            <div class="table-responsive--md">
                <table class="custom--table table">
                    <thead>
                        <tr>
                            <th>@lang('Sender')</th>
                            <th>@lang('Pin No')</th>
                            <th>@lang('Time')</th>
                            <th>@lang('Amount')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pins as $pin)
                            <tr>
                                <td data-label="@lang('Sender')">{{ $pin->sender->username }}</td>
                                <td data-label="@lang('Pin No')">{{ $pin->recharge->pin_no }}</td>
                                <td data-label="@lang('Date')">{{ diffForHumans($pin->created_at) }}</td>
                                <td data-label="@lang('Amount')">
                                    {{ showAmount($pin->recharge->amount) }} {{ $general->cur_text }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pins->links() }}
        </div>
    </div>
@endsection
