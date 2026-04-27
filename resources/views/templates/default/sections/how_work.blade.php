@php
    $workProcessContent = getContent('how_work.content',true);
    $workProcesses = getContent('how_work.element',false,null,true);
@endphp

    <!-- How It Works  -->
    <div class="section work-step-section">
        <div class="section__head">
          <div class="container">
            <div class="row g-4 align-items-end">
              <div class="col-md-6">
                <span class="section__subtitle"> {{ __($workProcessContent->data_values->title) }} </span>
                <h2 class="mt-3 mb-0 text--white">{{ __($workProcessContent->data_values->heading) }}</h2>
              </div>
              <div class="col-md-6">
                <p class="mb-0 text--white t-short-para">
                  {{ __($workProcessContent->data_values->sub_heading) }}
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row g-4 g-lg-3 g-xxl-4">
            @foreach($workProcesses as $workProcess)
            <div class="col-md-6 col-lg-3">
              <div class="step-card">
                <div class="step-card__icon">
                  @php echo $workProcess->data_values->icon @endphp
                </div>
                <div class="step-card__body">
                  <span class="step-card__counter">{{ $loop->iteration }}</span>
                  <h5 class="text--white">{{ __($workProcess->data_values->title) }}</h5>
                  <p class="mb-0 text--white">
                    {{ __($workProcess->data_values->content) }}
                  </p>
                  <div class="d-inline-block xxl-text mt-4 text--base">
                    <i class="las la-long-arrow-alt-right"></i>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      <!-- How It Works End -->
