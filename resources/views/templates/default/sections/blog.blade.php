@php
    $blogContent = getContent('blog.content',true);
    $varss = getContent('key.element');
    $blogs = getContent('blog.element',false,4);
@endphp

    <!-- Blog Section  -->
    <div class="section--sm section--top blog-section">
        <div class="section__head">
          <div class="container">
            <div class="row justify-content-md-center">
              <div class="col-md-8 col-xl-6">
                <div class="text-md-center">
                  <span class="section__subtitle">{{ __($blogContent->data_values->title) }} </span>
                  <h2 class="mt-3">{{ __($blogContent->data_values->heading) }}</h2>
                  <p class="t-short-para mb-0 mx-md-auto">
                    {{ __($blogContent->data_values->sub_heading) }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container-fluid container-restricted">
          <div class="row g-3 justify-content-center">
            @foreach($blogs as $blog)
            <div class="col-md-6 col-lg-4 col-xxl-3">
              <div class="blog-post">
                <a href="{{ route('blog.details',[slug($blog->data_values->title),$blog->id]) }}" class="t-link blog-post__img">
                  <img
                    src="{{ getImage('assets/images/frontend/blog/thumb_'.$blog->data_values->image,'330x250') }}"
                    alt="mlmking"
                    class="blog-post__img-is img-fluid"
                  />
                </a>
                <div class="blog-post__body">
                  <h5 class="mt-0 blog-post__title">
                    <a href="{{ route('blog.details',[slug($blog->data_values->title),$blog->id]) }}" class="t-link blog-post__title-link">
                        {{ __($blog->data_values->title) }}
                    </a>
                  </h5>
                  <ul class="list list--row align-items-center mb-3">
                    <li class="list--row__item">
                      <p class="mb-0 sm-text t-heading-font text--white">
                        {{ $blog->created_at->format('M d, Y') }}
                      </p>
                    </li>
                  </ul>
                  <p class="blog-post__para text--white sm-text">
                    {{ __(shortDescription(strip_tags($blog->data_values->description))) }}
                  </p>
                  <a href="{{ route('blog.details',[slug($blog->data_values->title),$blog->id]) }}" class="btn btn--sm btn--base sm-text"> @lang('Read More') </a>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      <!-- Blog Section End -->
