    @php
        $cta = getContent('cta.content',true);
    @endphp

    <!-- CTA Section  -->
    <div class="section--sm section--bottom">
        <div class="container">
          <div class="row">
            <div class="col-12">
              <div class="cta">
                <span class="shape shape-1 shape--base"></span>
                <span class="shape shape-2 shape--accent"></span>
                <span class="shape shape-3 shape--accent"></span>
                <div class="section cta__container">
                  <h3 class="my-0 text--white cta__title">
                    {{ __($cta->data_values->heading) }}
                  </h3>
                  <a
                    href="{{ __($cta->data_values->button_url) }}"
                    class="btn btn--xxl btn--base d-inline-block flex-shrink-0"
                  >
                    {{ __($cta->data_values->button_name) }}
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- CTA Section End -->
