@php
    $planContent = getContent('plan.content',true);
    $plans = App\Models\Plan::where('status',1)->get();
@endphp

    <!-- Plan Section  -->
    <div class="section plan-section">
        <div class="section__head">
          <div class="container">
            <div class="row justify-content-md-center">
              <div class="col-md-8 col-xl-6">
                <div class="text-md-center">
                  <span class="section__subtitle">{{ __($planContent->data_values->title) }} </span>
                  <h2 class="mt-3 text--white">{{ __($planContent->data_values->heading) }}</h2>
                  <p class="t-short-para mb-0 text--white mx-md-auto">
                    {{ __($planContent->data_values->sub_heading) }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row g-4 justify-content-center">
            @foreach($plans as $plan)
            <div class="col-md-6 col-lg-4">
                <div class="price-card">
                    <div class="price-card__header">
                        <h6 class="price-card__title">{{ __($plan->name) }}</h6>
                        <h2 class="price-card__price text--white mb-0">{{ $general->cur_sym }}{{ showAmount($plan->price) }}</h2>
                    </div>
                    <div class="price-card__body">
                        <ul class="list list--column list--base">
                            <li class="list--column__item">
                            {{-- <p class="mb-0 text--white sm-text">
                                {{ ($plan->referral_commission) }} {{ $general->cur_text }} - @lang('Reference Bonus')
                            </p> --}}
                            </li>
                            <li class="list--column__item">
                            <p class="mb-0 text--white sm-text">
                                {{ showAmount($plan->tree_commission) }} {{ $general->cur_text }} - @lang('Tree Bonus')
                            </p>
                            </li>
                            <li class="list--column__item">
                            <p class="mb-0 text--white sm-text">
                                {{ showAmount($plan->bv) }} - @lang('Business Value') @lang('(BV)')
                            </p>
                            </li>
                            <li class="list--column__item">
                            <p class="mb-0 text--white sm-text">
                                @lang('Validity Life Time')
                            </p>
                            </li>
                        </ul>
                    </div>
                    <div class="price-card__footer">
                        <a href="javascript:void(0)" class="t-link price-card__link
                            @if(auth()->check())
                                @if(auth()->user()->plan_id < $plan->id)
                                    subscribeBtn
                                @endif
                            @else
                                subscribeBtn
                            @endif
                        " data-id="{{ $plan->id }}">
                            @if(auth()->check() && auth()->user()->plan_id >= $plan->id) @lang('Upgraded') @else  @lang('Upgrade Plan') @endif
                            <span class="d-block ms-2 xl-text lh-1">
                            <i class="las la-long-arrow-alt-right"></i>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      <!-- Plan Section End -->


      <div class="modal custom--modal fade" id="subscribePlan">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mt-0">@lang('Subscription Confirmation')</h5>
                    <button type="button" class="btn btn--danger" data-bs-dismiss="modal"><span>×</span></button>
                </div>
                <div class="modal-body">
                    <p class="text-center mb-0">@lang('Are you sure to upgrade this plan?')</p>
                </div>
                <form method="post" action="{{route('user.plan.purchase')}}">
                    @csrf
                    <input type="hidden" name="plan_id">
                    <div class="modal-footer">
                        @auth
                        <button type="submit" class="btn btn--base btn-block">
                            @lang('Upgrade Now')</button>
                        @else
                            <a href="{{ route('user.login') }}" class="btn btn--base btn-block">
                                @lang('Login Now')</a>
                        @endauth
                    </div>
                </form>
            </div>
        </div>
    </div>


@push('script')
    <script>
        (function($){
            "use strict"

            $('.subscribeBtn').on('click',function(){
                var modal = $('#subscribePlan');
                modal.find('[name=plan_id]').val($(this).data('id'));
                modal.modal('show');
            })

        })(jQuery);
    </script>
@endpush

