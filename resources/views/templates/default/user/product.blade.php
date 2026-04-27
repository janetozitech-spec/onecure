@extends($activeTemplate . 'layouts.master')
@section('content')
    @php
        $imageData = fileManager()->product();
    @endphp
    <div class="row g-4 justify-content-center mt-4 pb-5">
        @foreach ($products as $product)
            <div class="col-md-6 col-lg-4">
                <div class="price-card">
                    <img class="card-img-top" src="{{ getImage($imageData->path . '/' . @$product->image, $imageData->size) }}" alt="{{ $product->name }}">
                    <div class="card-body">
                        <h6 class="text--base">{{ __($product->name) }}</h6>
                        <p class="text--white">
                            {{ shortDescription($product->description) }}
                        </p>
				<h5 class="text--base">@lang('Price :') {{ showAmount($product->price) }} {{ $general->cur_text }}</h5>
				<h5 class="text--base">@lang('BV :') {{ number_format($product->bv) }}</h5>
                    </div>
                    <div class="price-card__footer">
                        <a class="t-link price-card__link" href="{{ route('user.product.details',$product->id) }}"> @lang('View Details')
                            <span class="d-block ms-2 xl-text lh-1">
                                <i class="las la-long-arrow-alt-right"></i>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
   {{ $products->links() }}
@endsection

@push('style')
    <style>
        .price-card__footer {
            padding: 20px 30px;
        }
    </style>
@endpush
