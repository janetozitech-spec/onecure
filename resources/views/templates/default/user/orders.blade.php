@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-md-12">

            <div class="table-responsive text-nowrap">
                <table class="custom--table table">
                    <thead>
                        <tr>
                            <th>@lang('Name')</th>
                            <th>@lang('Date')</th>
                            <th>@lang('Quantity')</th>
                            <th>@lang('Price')</th>
                            <th>@lang('Order Amount')</th>
                            <th>@lang('Order User')</th>
                            <th>@lang('Plan Order')</th>
                            <th>@lang('Status')</th>
                            <th>@lang('Actions')</th>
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
                                <td data-label="@lang('Order User')">{{ $order->orderby->username }} </td>
                                <td data-label="@lang('Plan Order')">
                                    @if ($order->order_using_plan)
                                        <span class="badge badge--success">@lang('Yes')</span>
                                    @else
                                        <span class="badge badge--info">@lang('No')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Status')">
                                    @if ($order->status == 1)
                                        <span class="badge badge--success">@lang('Success')</span>
                                    @elseif($order->status == 9)
                                        <span class="badge badge--danger">@lang('Rejected')</span>
                                    @else
                                        <span class="badge badge--warning">@lang('Pending')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Actions')">
                                    <div class="dropdown">
                                        <button class="btn btn--base btn-sm dropdown-toggle" id="dropdownMenuButton2" data-bs-toggle="dropdown" type="button" aria-expanded="false">
                                            @lang('Actions')
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dropdownMenuButton2">
                                            <li><a class="dropdown-item" href="{{ route('user.order.manage.details', $order->id) }}"> <i class="las la-desktop"></i> @lang('Details')</a></li>
                                            @if (!$order->status)
                                                <li><button class="dropdown-item orderApprove" data-url="{{ route('user.order.approved', $order->id) }}"> <i class="las la-check-circle"></i> @lang('Approved')</button></li>
                                                <li><button class="dropdown-item orderRejected" data-url="{{ route('user.order.rejected', $order->id) }}"> <i class="las la-times-circle"></i> @lang('Rejected')</button></li>
                                            @endif
                                        </ul>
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

    <div class="modal custom--modal fade" id="confirm_modal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Confirmation Alert !') </h5>
                    <button class="btn btn--danger" data-bs-dismiss="modal" type="button"><span>×</span></button>
                </div>
                <form method="POST">
                    @csrf
                    <div class="modal-body text-center">
                        <p class="question"></p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--danger" data-bs-dismiss="modal" type="button">@lang('Close')</button>
                        <button class="btn btn--base h-45" id="editBtn" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection



@push('script')
    <script>
        (function($) {
            "use strict";
            let modal = $('#confirm_modal');
            $('.orderRejected').on('click', function() {
                let url = $(this).data('url');
                modal.find('form').attr('action', url)
                modal.find('.question').text('Are you sure to rejected this order ?');
                modal.modal('show')
            });

            $('.orderApprove').on('click', function() {
                let url = $(this).data('url');
                modal.find('.question').text('Are you sure to approve this order ?');
                modal.find('form').attr('action', url)
                modal.modal('show')
            });
        })(jQuery);
    </script>
@endpush
