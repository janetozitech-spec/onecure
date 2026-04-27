@extends($activeTemplate.'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-md-8">
            <div class="custom--card card">
                <div class="card-body">
                    <form action="" method="post">
                        @csrf
                        <div class="form-group">
                            <label>@lang('Username')</label>
                            <input type="text" name="username" class="form--control form-control" autocomplete="off" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Amount') <small class="text--base">(@lang('Charge'): {{ showAmount($general->bal_trans_fixed_charge) }} {{ $general->cur_text }} + {{ showAmount($general->bal_trans_per_charge) }}%)</small></label>
                            <input type="text" name="amount" class="form--control form-control" autocomplete="off" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('After Charge')</label>
                            <input type="text" class="form--control form-control after-charge" readonly autocomplete="off" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn--base btn-block">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($){
        "use strict"
            $('[name=amount]').on('input',function(){
                var amount = parseFloat($(this).val());
                if(!amount){
                    $('.after-charge').val('');
                    return false;
                }
                var percent = {{ getAmount($general->bal_trans_per_charge) }};
                var fixed = {{ showAmount($general->bal_trans_fixed_charge) }};
                var charge = (amount * percent / 100) +  fixed;
                var withCharge = amount + charge;
                $('.after-charge').val(withCharge.toFixed(2));
            })
        })(jQuery);
    </script>
@endpush
