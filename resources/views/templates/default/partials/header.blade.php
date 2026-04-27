<!-- Header -->
<header class="header-fixed header--primary">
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
            <div class="d-flex justify-content-end align-items-center d-lg-none">
              <button type="button" class="btn btn--sqr btn--base nav--toggle text--white">
                <i class="las la-bars"></i>
              </button>
            </div>
            <!-- Navigation Toggler End -->

            <!-- Navigation  -->
            <nav class="navs">
              <!-- Primary Menu  -->
              <ul class="list primary-menu">
                <li class="primary-menu__list">
                    <a
                      href="{{route('home')}}"
                      class="primary-menu__link text-capitalize"
                    >
                    @lang('Home')
                    </a>
                </li>
                @foreach($pages as $k => $data)
                <li class="primary-menu__list">
                  <a
                    href="{{route('pages',[$data->slug])}}"
                    class="primary-menu__link text-capitalize"
                  >
                  {{__($data->name)}}
                  </a>
                </li>
                @endforeach
                <li class="primary-menu__list">
                    <a
                      href="{{route('our-products')}}"
                      class="primary-menu__link text-capitalize"
                    >
                    @lang('Products')
                    </a>
                </li>
                <li class="primary-menu__list">
                    <a
                      href="{{route('blogs')}}"
                      class="primary-menu__link text-capitalize"
                    >
                    @lang('Blog')
                    </a>
                </li>
                <li class="primary-menu__list">
                    <a
                      href="{{route('contact')}}"
                      class="primary-menu__link text-capitalize"
                    >
                    @lang('Contact')
                    </a>
                </li>
              </ul>
              <!-- Primary Menu End -->
              <!-- User Login  -->
              <div class="mx-3 ms-lg-auto me-lg-0">
                <ul class="list primary-menu primary-menu--alt align-items-center">

                    <li class="primary-menu__list text-center">
                        <div class="form--select-container">
                            <select class="form-select form--select-sm langSel">
                            @foreach($language as $item)
                            <option value="{{$item->code}}" @if(session('lang') == $item->code) selected  @endif>{{ __($item->name) }}</option>
                            @endforeach
                            </select>
                        </div>
                    </li>

                  @guest
                  <li class="primary-menu__list text-center">
                    <a href="{{ route('user.login') }}" class="btn btn--md btn--base w-100">
                      @lang('Sign In')
                    </a>
                  </li>
                  <li class="primary-menu__list text-center">
                    <a href="{{ route('user.register') }}" class="btn btn--md btn--base w-100">
                      @lang('Sign Up')
                    </a>
                  </li>
                  @else
                  <li class="primary-menu__list text-center">
                    <a href="{{ route('user.home') }}" class="btn btn--md btn--base w-100">
                      @lang('Dashboard')
                    </a>
                  </li>
                  <li class="primary-menu__list text-center">
                    <a href="{{ route('user.logout') }}" class="btn btn--md btn--base w-100">
                      @lang('Logout')
                    </a>
                  </li>
                  @endguest
                </ul>
              </div>

              <!-- User Login End -->
            </nav>
            <!-- Navigation End -->
          </div>
        </div>
      </div>
    </div>
</header>
  <!-- Header End -->
