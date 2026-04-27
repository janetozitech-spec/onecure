    @php
        $aboutContent = getContent('about_us.content',true);
        $aboutElement = getContent('about_us.element',false,null,true);
    @endphp

    <!-- About Us  -->
    <div class="section about-section">
        <!-- Elements  -->
        <span class="shape shape-1 shape--base"></span>
        <span class="shape shape-2 shape--accent"></span>

        <span class="shape shape-4 shape--base"></span>
        <span class="shape shape-5 shape--accent"></span>
        <!-- Elements End -->

        <div class="section__head">
          <div class="container">
            <div class="row justify-content-md-center">
              <div class="col-md-8 col-xl-6">
                <div class="text-md-center">
                  <span class="section__subtitle">{{ __($aboutContent->data_values->title) }} </span>
                  <h2 class="mt-3">{{ __($aboutContent->data_values->heading) }}</h2>
                  <p class="t-short-para mb-0 mx-md-auto">
                    {{ __($aboutContent->data_values->sub_heading) }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container px-xxl-5">
          <div class="row g-4 gx-xxl-5 align-items-center">
            <div class="col-md-6">
              <img src="{{ getImage('assets/images/frontend/about_us/'.$aboutContent->data_values->image,'590x460') }}" alt="" class="img-fluid" />
            </div>
            <div class="col-md-6">
              <div class="row g-4 gy-xl-5">
                @foreach($aboutElement as $aboutItem)
                <div class="col-lg-6">
                  <div class="d-flex justify-content-between">
                    <div class="default-card__icon flex-shrink-0">
                      @php echo $aboutItem->data_values->icon @endphp
                    </div>
                    <div class="ms-3 flex-grow-1">
                      <h5 class="mt-0 mb-1 heading-clr">
                        {{ __($aboutItem->data_values->title) }}
                      </h5>
                    </div>
                  </div>
                  <p class="mb-0 mt-2">
                    {{ __($aboutItem->data_values->content) }}
                  </p>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- About Us End -->
