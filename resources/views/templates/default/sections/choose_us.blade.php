@php
    $chooseContent = getContent('choose_us.content',true);
    $chooses = getContent('choose_us.element',false,null,true);
@endphp
    <!-- Why Choose Us  -->
    <div class="section choose-us-section">
        <div class="container">
          <div class="row gy-5">
            <div class="col-md-6 col-lg-4">
              <span class="section__subtitle"> {{ __($chooseContent->data_values->title) }} </span>
              <h2 class="mt-3">{{ __($chooseContent->data_values->heading) }}</h2>
              <p class="t-short-para mb-0">
                {{ __($chooseContent->data_values->sub_heading) }}
              </p>
            </div>
            @foreach($chooses as $chooseItem)
            <div class="col-md-6 col-lg-4">
              <div class="default-card-container">
                <div class="default-card default-card--animate">
                  <div class="default-card__head mb-4">
                    <div
                      class="default-card__icon default-card__icon--outline me-4"
                    >
                      @php echo $chooseItem->data_values->icon @endphp
                    </div>
                    <h5 class="m-0 default-card__title text--white">
                      {{ __($chooseItem->data_values->title) }}
                    </h5>
                  </div>
                  <div class="default-card__body">
                    <p class="mb-0 default-card__body-text">
                      {{ __($chooseItem->data_values->content) }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
    </div>
    <!-- Why Choose Us End -->
