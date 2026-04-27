@php
    $videoPresentation = getContent('video_presentation.content',true);
@endphp

    <!-- Video Section  -->
    <div class="section about-section">
        <!-- Elements  -->
        <span class="shape shape-1 shape--base"></span>
        <span class="shape shape-2 shape--accent"></span>
        <!-- Elements End -->
        <div class="container">
          <div class="row g-4 g-xl-5">
            <div class="col-lg-6">
              <div class="video-image">
                <a
                  href="{{ __($videoPresentation->data_values->youtube_link) }}"
                  class="t-link border-0 video-image__link show-video"
                >
                  <span class="video-image__icon">
                    <i class="las la-play"></i>
                  </span>
                </a>
                <div class="video-image__container">
                  <img
                    src="{{ getImage('assets/images/frontend/video_presentation/'.$videoPresentation->data_values->image,'625x640') }}"
                    alt="mlmking"
                    class="video-image__img"
                  />

                  <div class="video-image__info">
                    <div class="video-image__info-icon lh-1">
                        @php echo $videoPresentation->data_values->support_icon @endphp
                    </div>
                    <div class="video-image__info-content">
                      <span class="d-block sm-text text--white">
                        {{ __($videoPresentation->data_values->support_title) }}
                      </span>
                      <h5 class="mt-1 mb-0 lh-1 text--base">{{ __($videoPresentation->data_values->support_content) }}</h5>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <span class="section__subtitle"> {{ __($videoPresentation->data_values->title) }} </span>
              <h2 class="mt-3">{{ __($videoPresentation->data_values->heading) }}</h2>
              @php echo $videoPresentation->data_values->content @endphp
              <div class="d-flex justify-content-between">
                <div class="user__img user__img--lg">
                  <img
                    src="{{ getImage('assets/images/frontend/video_presentation/'.$videoPresentation->data_values->ceo,'50x50') }}"
                    alt="mlmking"
                    class="user__img-is"
                  />
                </div>
                <div class="ms-3 flex-grow-1">
                  <h5 class="mt-0 mb-1 heading-clr">{{ __($videoPresentation->data_values->ceo_name) }}</h5>
                  <span class="sm-text t-heading-font">
                    {{ __($videoPresentation->data_values->designation) }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Video Section End -->
