@extends($activeTemplate.'layouts.frontend')
@section('content')
@php
$imageData = fileManager()->product();
@endphp
<div class="section bg--accent-dark">
    <div class="container-fluid container-restricted">
        <div class="row g-3 justify-content-center">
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
                        <h5 class="text--base">@lang('PV :') {{ number_format($product->bv) }}</h5>
                   
                  </div>
                  <div class="price-card__footer">
                      <a class="btn btn-block text-white p-3" style="background-color: #FF7101" href="{{ route('product-details',$product->id) }}"> @lang('View Details')
                         
                      </a>
                  </div>
              </div>
          </div>
      @endforeach
          </div>
          {{ $products->links() }}
    </div>
</div>


@endsection
