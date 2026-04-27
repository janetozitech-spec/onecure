@extends($activeTemplate . 'layouts.master')
@section('content')
    @php
        $imageData = fileManager()->product();
    @endphp

    <div class="card custom--card mt-5">

        <div class="d-flex flex-wrap p-4">
            <img class="cardImage" src="{{ getImage($imageData->path . '/' . @$product->image, $imageData->size) }}"
                alt="{{ $product->name }}">
            <div class="product-content">
                <h4 class="title text--base">{{ $product->name }}</h4>
                <div class="desc">
                    {{ $product->description }}
                </div>
                <h5 class="title text--base">@lang('Price : ') {{ showAmount($product->price) }} {{ $general->cur_text }}
                </h5>
                <h5 class="text--base">@lang('BV :') {{ number_format($product->bv) }}</h5>
                <select class="form-control select2-basic" name="stockiest_id">
                    <option selected>@lang('Select Stockiest')</option>
                    @foreach ($stockiest as $item)
                        <option value="{{ $item->id }}" @if ($item->id === auth()->user()->stockiest_user_id) selected @endif>
                            {{ $item->username }}</option>
                    @endforeach
                </select>
                <div class="buttons mt-3">
                    <div class="quantity clearfix">
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button class="quantity-btn minus" type="button">_</button>
                        <input class="quantity-input input-text" name="quantity" type="number" value="1">
                        <button class="quantity-btn plus" type="button">+</button>
                    </div>
                    <button class="btn btn--base buyNow" data-price="{{ $product->price }}"><i
                            class="fas fa-cart-arrow-down"></i> @lang('Buy Now')</button>

                   {{-- @if (auth()->user()->rem_plan_price >= $product->price || $product->bv > 0)
                        <button class="btn btn--base claimProduct" data-price="{{ $product->price }}"><i
                                class="fas fa-coins"></i> @lang('Claim Product')</button>
                    @endif --}}
                   @if ($plan->price >= $product->price || $product->bv > 0)
                        <button class="btn btn--base claimProduct" data-price="{{ $product->price }}"><i
                                class="fas fa-coins"></i> @lang('Claim Product')</button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div id="laramin_modal" class="modal custom--modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Confirmation Alert !') </h5>
                    <button type="button" class="btn btn--danger" data-bs-dismiss="modal"><span>×</span></button>
                </div>
                <form method="POST" action="{{ route('user.product.order') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body text-center">
                        <h5 class="deductText"></h5>
                        <p>@lang('Are you sure to buy this product ? ')</p>
                        <input type="hidden" name="quantity">
                        <input type="hidden" name="product_id">
                        <input type="hidden" name="stockiest_id">
                    </div>
                    <div class="modal-footer ">
                        <button type="button" class="btn btn--danger" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--base h-45" id="editBtn">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="claimModal" class="modal custom--modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Confirmation Alert !') </h5>
                    <button type="button" class="btn btn--danger" data-bs-dismiss="modal"><span>×</span></button>
                </div>
                <form method="POST" action="{{ route('user.product.claim.order') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body text-center">
                        <p>@lang('Are you sure to claim this product ? ')</p>
                        <input type="hidden" name="claim_product_quantity">
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="claim_product_stockiest_id">
                    </div>
                    <div class="modal-footer ">
                        <button type="button" class="btn btn--danger" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--base h-45" id="editBtn">@lang('Submit')</button>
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
            $('.select2-basic').select2();
            let modal = $('#laramin_modal');

            let cur_text = "{{ $general->cur_text }}"
            $('.buyNow').on('click', function() {
                let price = parseFloat($(this).data('price'))
                let productId = $('[name=product_id]').val();
                let quantity = $('[name=quantity]').val();
                let stokiestId = $('select[name="stockiest_id"]').val();
                let totalAmount = price * parseFloat(quantity);
                let html = `<p class="text--danger">${totalAmount} ${cur_text} deducted from your account</p>`;
                modal.find('.deductText').html(html);
                modal.find('[name=product_id]').val(productId);
                modal.find('[name=quantity]').val(quantity);
                modal.find('[name=stockiest_id]').val(stokiestId);
                modal.modal('show')
            });
            $('.quantity-btn.minus').click(function() {
                var input = $(this).siblings('.quantity-input');
                var value = parseInt(input.val());
                if (value > 1) {
                    value--;
                }
                input.val(value);
            });

            $('.quantity-btn.plus').click(function() {
                var input = $(this).siblings('.quantity-input');
                var value = parseInt(input.val());
                value++;
                input.val(value);
            });

            $('.claimProduct').on('click', function() {
                let modal = $('#claimModal');
                modal.find('[name=claim_product_quantity]').val($('[name=quantity]').val());
                modal.find('[name=claim_product_stockiest_id]').val($('select[name="stockiest_id"]').val());
                modal.modal('show');
            });


        })(jQuery);
    </script>
@endpush

@push('style')
    <style>
        .select2-container .select2-selection--single {
            height: 48px;
            border: 1px solid #ffab01;
            background-color: transparent;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 48px;
            color: #fff;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #bdb7b7 transparent transparent transparent;
        }
    </style>
@endpush
