@php
    $paymentContent = getContent('payment_method.content',true);
    $methods = getContent('payment_method.element',false,null,true);
@endphp

    <!-- Payment Accept  -->
    <div class="section payment-section">
        <span class="shape shape-1 shape--base"></span>
        <span class="shape shape-2 shape--accent"></span>
        <div class="section__head">
          <div class="container">
            <div class="row justify-content-md-center">
              <div class="col-md-8 col-xl-6">
                <div class="text-md-center">
                  <span class="section__subtitle">{{ __($paymentContent->data_values->title) }} </span>
                  <h2 class="mt-3 text--white">{{ __($paymentContent->data_values->heading) }}</h2>
                  <p class="t-short-para mb-0 text--white mx-md-auto">
                    {{ __($paymentContent->data_values->sub_heading) }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row g-4 justify-content-center">
            <div class="col-xl-8">
              <ul class="list list--row justify-content-center">
                  @foreach($methods as $method)
                <li class="list--row__item">
                  <a href="javascript:void(0)" class="t-link payment-card">
                    <img
                      src="{{ getImage('assets/images/frontend/payment_method/'.$method->data_values->image,'75x75') }}"
                      alt="mlmking"
                      class="payment-card__img"
                    />
                  </a>
                </li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
      </div>
      <!-- Payment Accept End -->
