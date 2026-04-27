@php
    $achievementContent = getContent('achievement.content',true);
    $achievementElement = getContent('achievement.element',false,null,true);
@endphp

    <!-- Our Achievement -->
    <div class="section achievement-section">
        <!-- Elements  -->
        <span class="shape shape-1 shape--base"></span>
        <span class="shape shape-2 shape--accent"></span>
        <span class="shape shape-3 shape--dark"></span>

        <span class="shape shape-4 shape--base"></span>
        <span class="shape shape-5 shape--accent"></span>
        <!-- Elements End -->

        <div class="section__head">
          <div class="container">
            <div class="row g-4 align-items-end">
              <div class="col-md-6 col-lg-5">
                <span class="section__subtitle"> {{ __($achievementContent->data_values->title) }} </span>
                <h2 class="mt-3 mb-0">{{ __($achievementContent->data_values->heading) }}</h2>
              </div>
              <div class="col-md-6 col-lg-7">
                <p class="mb-0 t-short-para">
                  {{ __($achievementContent->data_values->sub_heading) }}
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row align-items-center g-4">
            <div class="col-md-6 col-lg-5">
              <img src="{{ getImage('assets/images/frontend/achievement/'.$achievementContent->data_values->image,'525x645') }}" alt="" class="img-fluid" />
            </div>
            <div class="col-md-6 col-lg-7">
              <div class="row g-4 gy-xl-5">
                @foreach($achievementElement as $achievementItem)
                <div class="col-lg-6">
                  <div class="d-flex justify-content-between">
                    <div class="me-3 flex-grow-1">
                      <h5 class="mt-0 mb-1 heading-clr">
                        {{ __($achievementItem->data_values->title) }}
                      </h5>
                    </div>
                    <h5 class="my-0 text--base flex-shrink-0">{{ __($achievementItem->data_values->year) }}</h5>
                  </div>
                  <p class="mb-0 mt-3">
                    {{ __($achievementItem->data_values->content) }}
                  </p>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Our Achievement End -->
