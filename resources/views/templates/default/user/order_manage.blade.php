@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="card custom--card mt-4 mb-4">
        <div class="card-body">
		{{-- @dump($order) --}}
            <div class="row">
                <div class="col-md-8">
                    <div class="card custom--card">
                        <div class="card-header fs-3 text-center">@lang('Order Details')</div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>@lang('Product Name')</span>
                                    <span>{{ __($order->product->name) }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>@lang('Product Quantity')</span>
                                    <span>{{ showAmount($order->quantity) }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>@lang('Product Price')</span>
                                    <span>{{ showAmount($order->amount) }} {{ $general->cur_text }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>@lang('Total Price')</span>
                                    <span>{{ showAmount($order->amount) }} {{ $general->cur_text }} X {{ showAmount($order->quantity) }}</span>
                                    <span> = {{ showAmount($order->total_amount) }} {{ $general->cur_text }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                @php
                  $address = $order->orderby->address;
                @endphp
                <div class="col-md-4">
                    <div class="card custom--card">
                        <div class="card-header fs-3 text-center">@lang('Customer Details')</div>
                        <div class="card-body">
					<ul class="list-group list-group-flush">
					<li class="list-group-item d-flex justify-content-between">
                        <span>@lang('Username')</span>
                        <span>{{ $order->orderby->username }}</span>
                    </li>
					<li class="list-group-item d-flex justify-content-between">
                        <span>@lang('Full Name')</span>
                        <span>{{ $order->orderby->fullname }}</span>
                    </li>
					<li class="list-group-item d-flex justify-content-between">
                        <span>@lang('Email')</span>
                        <span>{{ $order->orderby->email }}</span>
                    </li>
					<li class="list-group-item d-flex justify-content-between">
                        <span>@lang('Phone')</span>
                        <span>{{ $order->orderby->mobile }}</span>
                    </li>
					<li class="list-group-item d-flex justify-content-between">
                        <span>@lang('Address')</span>
                        <span>{{ @$address->address ?? "N/A" }}</span>
                    </li>
					<li class="list-group-item d-flex justify-content-between">
                        <span>@lang('City')</span>
                        <span>{{ @$address->city ?? "N/A" }}</span>
                    </li>
					<li class="list-group-item d-flex justify-content-between">
                        <span>@lang('State')</span>
                        <span>{{ @$address->state ?? "N/A" }}</span>
                    </li>
					<li class="list-group-item d-flex justify-content-between">
                        <span>@lang('Country')</span>
                        <span>{{ @$address->country ?? "N/A" }}</span>
                    </li>
					</ul>
                          
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
