@extends($activeTemplate.'layouts.frontend')
@section('content')
<div class="section bg--accent-dark">
    <div class="container-fluid container-restricted">
      <div class="row gy-5">
        <div class="col-lg-8 col-xxl-9">
          <div class="blog-post p-xxl-5">
            <div class="blog-post__img">
              <img src="{{ getImage('assets/images/frontend/blog/'.$blog->data_values->image,'990x750') }}" class="blog-post__img-is-xl">
            </div>

            <div class="blog-post__body">
              <h3 class="fw-md text--white">
                {{ __($blog->data_values->title) }}.
              </h3>
              @php echo $blog->data_values->description @endphp
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-xxl-3">
          <aside class="sidebar">
            <ul class="list list--column">
              <li class="list--column__item">
                <div class="widget bg--accent">
                  <h4 class="widget__title mb-4 text--white">@lang('Recent News')</h4>
                  <ul class="list list--column widget-category">
                    @foreach($recentBlogs as $blog)
                    <li class="list--column__item widget-category__item">
                      <div class="d-flex pb-3">
                        <div class="me-3 flex-shrink-0">
                          <div class="user__img user__img--md">
                            <img src="{{ getImage('assets/images/frontend/blog/thumb_'.$blog->data_values->image,'330x250') }}" alt="mlmking" class="user__img-is">
                          </div>
                        </div>
                        <div class="article">
                          <h5 class="blog-post__title fw-md mt-0 mb-2">
                            <a href="{{ route('blog.details',[slug($blog->data_values->title),$blog->id]) }}" class="t-link d-block text--white t-link--base">
                                {{ __($blog->data_values->title) }}
                            </a>
                          </h5>
                          <ul class="list list--row align-items-center">
                            <li class="list--row__item">
                              <p class="mb-0 sm-text t-heading-font text--base">
                                {{ $blog->created_at->format('M d, Y') }}
                              </p>
                            </li>
                          </ul>
                        </div>
                      </div>
                    </li>
                    @endforeach
                  </ul>
                </div>
              </li>
            </ul>
          </aside>
        </div>
      </div>
    </div>
  </div>
@endsection
