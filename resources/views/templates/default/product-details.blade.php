@extends($activeTemplate.'layouts.frontend')
@section('content')
@php
$imageData = fileManager()->product();
@endphp
<div class="section bg--accent-dark">
    <div class="container-fluid container-restricted">
        <div class="row g-3 justify-content-center">
            <div class="col-md-12 col-lg-6">
                <div class="price-card">
                    <img class="card-img-top" src="{{ getImage($imageData->path . '/' . @$product->image, $imageData->size) }}" alt="{{ $product->name }}">
                    <div class="card-body">
                        <h6 class="text--base">{{ __($product->name) }}</h6>
                        <p class="text--white">
                            {{ shortDescription($product->description) }}
                        </p>
                        <h5 class="text--base">@lang('Price :') {{ showAmount($product->price) }} {{ $general->cur_text }}</h5>
                        <h5 class="text--base">@lang('PV :') {{ number_format($product->bv) }}</h5>
                    </div>
                    <div class="price-card__footer">
                        <a class="t-link price-card__link btn" style="background-color: #FF7101" href="{{ route('our-products') }}">
                            <span class="d-block ms-2 xl-text lh-1">
                                <i class="las la-long-arrow-alt-left"></i>
                            </span>
                            Products
                            
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>


@endsection
