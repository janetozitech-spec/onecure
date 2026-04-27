@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-md-12">
            @include($activeTemplate . 'partials.report_nav')

            <div class="table-responsive--md">
                <table class="custom--table table">
                    <thead>
                        <tr>
                            <th>@lang('Name')</th>
                            <th>@lang('Date')</th>
                            <th>@lang('Quantity')</th>
                            <th>@lang('Price')</th>
                            <th>@lang('Order Amount')</th>
                            <th>@lang('Order From')</th>
                            <th>@lang('Status')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td data-label="@lang('Name')">{{ __($order->product->name) }}</td>
                                <td data-label="@lang('Date')">{{ showDateTime($order->order_date, 'd M,Y') }}</td>
                                <td data-label="@lang('Quantity')">{{ $order->quantity }}</td>
                                <td data-label="@lang('Price')">{{ showAmount($order->amount) }} {{ $general->cur_text }}</td>
                                <td data-label="@lang('Order Amount')">{{ showAmount($order->amount * $order->quantity) }} {{ $general->cur_text }}</td>
                                <td data-label="@lang('Order From')">{{ $order->soldby->username }} </td>
                                <td data-label="@lang('Status')">
                                    @if ($order->status==1)
                                        <span class="badge badge--success">@lang('Success')</span>
                                    @elseif($order->status==9)
                                        <span class="badge badge--danger">@lang('Rejected')</span>
                                    @else
                                        <span class="badge badge--warning">@lang('Pending')</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        </div>
    </div>
@endsection
