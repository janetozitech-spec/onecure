@extends($activeTemplate.'layouts.frontend')
@section('content')

<div class="section bg--accent-dark">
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
          {{ $blogs->links() }}
    </div>
</div>

@if($sections->secs != null)
@foreach(json_decode($sections->secs) as $sec)
    @include($activeTemplate.'sections.'.$sec)
@endforeach
@endif
@endsection
