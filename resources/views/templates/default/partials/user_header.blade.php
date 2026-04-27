


    <!-- Dashboard Nav Small Screen  -->
    <div class="dashboard__nav-container">
        @include($activeTemplate.'partials.user_menu')
    </div>
      <!-- Dashboard Nav Small Screen End -->



    <!-- Header -->
    <header class="py-2 bg--accent d-lg-none">
        <div class="container">
          <div class="row g-0 align-items-center">
            <div class="col-6 col-lg-2">
              <!-- Logo  -->
              <a href="{{ route('home') }}" class="logo">
                <img
                  src="{{ getImage(fileManager()->logoIcon()->path.'/logo.png') }}"
                  class="img-fluid logo__is"
                />
              </a>
              <!-- Logo End -->
            </div>
            <div class="col-6 col-lg-10">
              <div class="nav-container">
                <!-- Navigation Toggler  -->
                <div class="d-flex justify-content-end align-items-center">
                  <button
                    type="button"
                    class="btn btn--sqr btn--base dash-nav-toggler text--white"
                  >
                    <i class="las la-bars"></i>
                  </button>
                </div>
                <!-- Navigation Toggler End -->
              </div>
            </div>
          </div>
        </div>
      </header>
    <!-- Header End -->
