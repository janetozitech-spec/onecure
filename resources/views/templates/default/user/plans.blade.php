@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="row g-4 justify-content-center mt-4 pb-5">
       
        @foreach ($plans as $plan)
        <div class="col-md-6 col-lg-4">
                @if (auth()->user()->plan_id >= $plan->id)
                <div class="price-card" style="background:{{($plan->id == auth()->user()->plan_id) ? '#275090' : 'gray'}}">
                    <div class="price-card__header">
                        <h6 class="price-card__title">{{ __($plan->name) }}</h6>
                        <h2 class="price-card__price text--white mb-0">{{ $general->cur_sym }}{{ showAmount($plan->price) }}</h2>
                    </div>
                    <div class="price-card__body">
                        <ul class="list list--column list--base">
                            <li class="list--column__item">
                                {{-- <p class="text--white sm-text mb-0">
                                    {{ showAmount($plan->referral_commission) }} {{ $general->cur_text }} - @lang('Reference Bonus')
                                </p> --}}
                            </li>
                            <li class="list--column__item">
                                <p class="text--white sm-text mb-0">
                                    {{ showAmount($plan->tree_commission) }} {{ $general->cur_text }} - @lang('Tree Bonus')
                                </p>
                            </li>
                            <li class="list--column__item">
                                <p class="text--white sm-text mb-0">
                                    {{ showAmount($plan->bv) }} - @lang('Business Value') @lang('(BV)')
                                </p>
                            </li>
                            <li class="list--column__item">
                                <p class="text--white sm-text mb-0">
                                    @lang('Validity Life Time')
                                </p>
                            </li>
                        </ul>
                    </div>
                    <div class="price-card__footer">
                     @if ($plan->id == auth()->user()->plan_id)
                      <h4 class="text-center text-white"><b>Current Plan</b></h4>
                    @endif
                    </div>
                </div>              
                @else
                <div class="price-card">
                    <div class="price-card__header">
                        <h6 class="price-card__title">{{ __($plan->name) }}</h6>
                        <h2 class="price-card__price text--white mb-0">{{ $general->cur_sym }}{{ showAmount($plan->price) }}</h2>
                    </div>
                    <div class="price-card__body">
                        <ul class="list list--column list--base">
                            <li class="list--column__item">
                                {{-- <p class="text--white sm-text mb-0">
                                    {{ showAmount($plan->referral_commission) }} {{ $general->cur_text }} - @lang('Reference Bonus')
                                </p> --}}
                            </li>
                            <li class="list--column__item">
                                <p class="text--white sm-text mb-0">
                                    {{ showAmount($plan->tree_commission) }} {{ $general->cur_text }} - @lang('Tree Bonus')
                                </p>
                            </li>
                            <li class="list--column__item">
                                <p class="text--white sm-text mb-0">
                                    {{ showAmount($plan->bv) }} - @lang('Business Value') @lang('(BV)')
                                </p>
                            </li>
                            <li class="list--column__item">
                                <p class="text--white sm-text mb-0">
                                    @lang('Validity Life Time')
                                </p>
                            </li>
                        </ul>
                    </div>
                    <div class="price-card__footer">
                        <a style="background: #FF7101" class="btn text-white py-2 @if (auth()->user()->plan_id < $plan->id) subscribeBtn @endif" data-id="{{ $plan->id }}" href="javascript:void(0)" @if (auth()->check() && auth()->user()->plan_id >= $plan->id) disabled @endif>
                         
                                @lang('Upgrade Plan')                          
                           
                        </a>
                    </div>
                </div>
                @endif
            </div>
        @endforeach
    </div>
    <div class="modal custom--modal fade" id="subscribePlan">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mt-0">@lang('Subscription Confirmation')</h5>
                    <button class="btn btn--danger" data-bs-dismiss="modal" type="button"><span>×</span></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0 text-center">@lang('Are you sure to upgrade this plan?')</p>
                </div>
                <form method="post" action="{{ route('user.plan.purchase') }}">
                    @csrf
                    <input name="plan_id" type="hidden">
                    <div class="modal-footer">
                        <button style="background: #FF7101" class="btn btn-block btn" type="submit"><i class="fa fa-send"></i>
                            @lang('Upgrade Now')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection


@push('script')
    <script>
        (function($) {
            "use strict"
            $('.subscribeBtn').on('click', function() {
                var modal = $('#subscribePlan');
                modal.find('[name=plan_id]').val($(this).data('id'));
                modal.modal('show');
            })
        })(jQuery);
    </script>
@endpush
