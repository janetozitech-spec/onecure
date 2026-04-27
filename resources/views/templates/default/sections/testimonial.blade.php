    @php
        $testimonialContent = getContent('testimonial.content',true);
        $testimonials = getContent('testimonial.element',false,null,true);
    @endphp

    <!-- Testimonial Section  -->
    <div class="section testimonial-section">
        <span class="shape shape-1 shape--base"></span>
        <span class="shape shape-2 shape--accent"></span>
        <div class="section__head">
          <div class="container">
            <div class="row justify-content-md-center">
              <div class="col-md-8 col-xl-6">
                <div class="text-md-center">
                  <span class="section__subtitle">{{ __($testimonialContent->data_values->title) }} </span>
                  <h2 class="mt-3 text--white">{{ __($testimonialContent->data_values->heading) }}</h2>
                  <p class="t-short-para mb-0 text--white mx-md-auto">
                    {{ __($testimonialContent->data_values->sub_heading) }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row">
            <div class="col-12">
              <div class="testimonial-slider">
                @foreach($testimonials as $testimonial)
                <div class="testimonial-slider__item">
                  <div class="testimonial-slider__body">
                    <div class="d-flex align-items-center mb-4">
                      <div class="user__img user__img--lg">
                        <img
                          src="{{ getImage('assets/images/frontend/testimonial/'.$testimonial->data_values->image,'50x50') }}"
                          alt="mlmking"
                          class="user__img-is"
                        />
                      </div>
                      <div class="ms-3">
                        <h5 class="m-0 text--white">{{ __($testimonial->data_values->name) }}</h5>
                        <p class="mb-0 sm-text t-heading-font fw-md text--base">
                          {{ __($testimonial->data_values->designation) }}
                        </p>
                      </div>
                    </div>
                    <p class="text--white fst-italic">
                      {{ __($testimonial->data_values->comment) }}
                    </p>
                    <ul class="list list--row list--row-sm">
                      @for($i = 0; $i<5;$i++)
                      <li class="list--row__item">
                        <span class="d-inline-block text--warning">
                          <i class="@if($i < $testimonial->data_values->star) las @else lar @endif  la-star"></i>
                        </span>
                      </li>
                      @endfor
                    </ul>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Testimonial Section End -->
