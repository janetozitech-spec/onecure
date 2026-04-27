@php
    $faqContent = getContent('faq.content',true);
    $faqItem = getContent('faq.element',false,null,true);
@endphp

 <!-- FAQ  -->
    <div class="section">
        <div class="section__head">
          <div class="container">
            <div class="row justify-content-md-center">
              <div class="col-md-8 col-xl-6">
                <div class="text-md-center">
                  <span class="section__subtitle">{{ __($faqContent->data_values->title) }}</span>
                  <h2 class="mt-3">{{ __($faqContent->data_values->heading) }}</h2>
                  <p class="t-short-para mb-0 mx-md-auto">
                    {{ __($faqContent->data_values->sub_heading) }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row g-4">
            <div class="col-md-6">
              <div class="accordion custom--accordion" id="accordionExample">
                @foreach($faqItem as $item)
                @if($loop->even)
                    @continue
                @endif
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingOne">
                    <button
                      class="accordion-button collapsed"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#collapse{{ $loop->index }}"
                      aria-expanded="false"
                      aria-controls="collapseOne"
                    >
                    {{ __($item->data_values->question) }}
                    </button>
                  </h2>
                  <div
                    id="collapse{{ $loop->index }}"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingOne"
                    data-bs-parent="#accordionExample"
                  >
                    <div class="accordion-body">
                        {{ __($item->data_values->answer) }}
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
            <div class="col-md-6">
              <div class="accordion custom--accordion" id="accordionExample2">
                @foreach($faqItem as $item)
                @if($loop->odd)
                    @continue
                @endif
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingOne">
                    <button
                      class="accordion-button collapsed"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#collapse{{ $loop->index }}2"
                      aria-expanded="false"
                    >
                    {{ __($item->data_values->question) }}
                    </button>
                  </h2>
                  <div
                    id="collapse{{ $loop->index }}2"
                    class="accordion-collapse collapse"
                    data-bs-parent="#accordionExample2"
                  >
                    <div class="accordion-body">
                        {{ __($item->data_values->answer) }}
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- FAQ End -->
