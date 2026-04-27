@extends('admin.layouts.app')
@tsknav('order')
@section('panel')
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('S.N')</th>
                                    <th>@lang('Stockiest')</th>
                                    <th>@lang('Order form')</th>
                                    <th>@lang('Quantity')</th>
                                    <th>@lang('Price')</th>
                                    <th>@lang('Total Amount')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>
                                            <span class="d-block">{{ @$order->soldby->username }}</span>
                                            <span class="d-block">{{ @$order->soldby->email }}</span>
                                            <span class="d-block">{{ @$order->soldby->mobile }}</span>
                                        </td>
                                        <td>
                                            <span class="d-block">{{ @$order->orderby->username }}</span>
                                            <span class="d-block">{{ @$order->orderby->email }}</span>
                                            <span class="d-block">{{ @$order->orderby->mobile }}</span>
                                        </td>
                                        <td>
                                            {{ showAmount($order->quantity) }}
                                        </td>
                                        <td>
                                            {{ showAmount($order->amount) }} {{ $general->cur_text }}

                                        </td>
                                        <td>
                                            {{ showAmount($order->amount * $order->quantity) }} {{ $general->cur_text }}

                                        </td>
                                        <td>
                                            @if ($order->status == 1)
                                                <span class="badge badge--success">@lang('Success')</span>
                                            @elseif($order->status == 9)
                                                <span class="badge badge--danger">@lang('Rejected')</span>
                                            @else
                                                <span class="badge badge--warning">@lang('Pending')</span>
                                            @endif

                                        </td>
                                        <td>
                                            <button class="btn btn-outline--primary showDetails" data-order="{{ $order }}">
                                                <i class="las la-desktop"></i> @lang('Details')
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table><!-- table end -->
                    </div>

                </div>
                @if ($orders->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($orders) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="modal custom--modal fade" id="detailsModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Order Details')</h5>
                    <button class="close" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-center">@lang('User Details')</h5>
                            <hr>
                            <div class="user_details"></div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-center">@lang('Sockiest Details')</h5>
                            <hr>
                            <div class="stockiest_details"></div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-center">@lang('Product Details')</h4>
                        <div class="table-responsive">

                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end gap-2">
                    <button class="btn btn--dark" data-bs-dismiss="modal" type="button">@lang('Cancel')</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";
            let modal           = $('#detailsModal');
		let cur_text         = "{{ $general->cur_text }}"
            $('.showDetails').on('click', function() {
                let order       = $(this).data('order');
                let userDetails = `
		          <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
						<span>@lang('Name')</span>
						<span>${order.orderby.username}</span>
					</li>
                                <li class="list-group-item d-flex justify-content-between">
						<span>@lang('Email')</span>
						<span>${order.orderby.email}</span>
					</li>
                                <li class="list-group-item d-flex justify-content-between">
						<span>@lang('Mobile')</span>
						<span>${order.orderby.mobile}</span>
					</li>
                                <li class="list-group-item d-flex justify-content-between">
						<span>@lang('Address')</span>
						<span>${order.orderby.address.address ?? 'N/A'}</span>
					</li>
                                <li class="list-group-item d-flex justify-content-between">
						<span>@lang('City')</span>
						<span>${order.orderby.address.city ?? 'N/A'}</span>
					</li>
					  <li class="list-group-item d-flex justify-content-between">
						<span>@lang('State')</span>
						<span>${order.orderby.address.state ?? 'N/A'}</span>
					</li>
					  <li class="list-group-item d-flex justify-content-between">
						<span>@lang('Zip')</span>
						<span>${order.orderby.address.zip ?? 'N/A'}</span>
					</li>
                           </ul>`;


                let stockiestDetails = `
		          <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
						<span>@lang('Name')</span>
						<span>${order.soldby.username}</span>
					</li>
                                <li class="list-group-item d-flex justify-content-between">
						<span>@lang('Email')</span>
						<span>${order.soldby.email}</span>
					</li>
                                <li class="list-group-item d-flex justify-content-between">
						<span>@lang('Mobile')</span>
						<span>${order.soldby.mobile}</span>
					</li>
                                <li class="list-group-item d-flex justify-content-between">
						<span>@lang('Address')</span>
						<span>${order.soldby.address.address ?? 'N/A'}</span>
					</li>
                                <li class="list-group-item d-flex justify-content-between">
						<span>@lang('City')</span>
						<span>${order.soldby.address.city ?? 'N/A'}</span>
					</li>
					  <li class="list-group-item d-flex justify-content-between">
						<span>@lang('State')</span>
						<span>${order.soldby.address.state ?? 'N/A'}</span>
					</li>
					  <li class="list-group-item d-flex justify-content-between">
						<span>@lang('Zip')</span>
						<span>${order.soldby.address.zip ?? 'N/A'}</span>
					</li>
                           </ul>`;

                let productDetails = `
		  <table class="table">
                                <thead>
                                    <tr>
                                        <th>@lang('Name')</th>
                                        <th>@lang('Quantity')</th>
                                        <th>@lang('Price')</th>
                                        <th>@lang('Total Amount')</th>
                                    </tr>
                                </thead>
                                <tbody>    
		                      <tr>
						<td>${order.product.name}</td>
						<td>${order.quantity}</td>
						<td>${parseFloat(order.amount).toFixed(2)} ${cur_text}</td>
						<td>${parseFloat(order.total_amount).toFixed(2)} ${cur_text}</td>
					   </tr>
				       </tbody>
                        </table>`
                modal.find('.table-responsive').html(productDetails);
                modal.find('.user_details').html(userDetails);
                modal.find('.stockiest_details').html(stockiestDetails);
                console.log(order);
                modal.modal('show');
            })

        })(jQuery);
    </script>
@endpush
