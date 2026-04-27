@extends('admin.layouts.app')
@tsknav('setting')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <form action="" method="post">
                @csrf
                <div class="card-body">
                    <div class="row justify-content-between mb-5">
                        <div class="col-md-4">
                            <div class="input-group">
                                <input type="text" class="form-control" value="{{getAmount($general->total_bv)}}" name="total_bv" required>
                                <span class="input-group-text">@lang('BV')</span>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <h2 class="text-center">=</h2>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group">
                                <input type="text" class="form-control" name="bv_price" value="{{getAmount($general->bv_price)}}" required>
                                <span class="input-group-text">{{$general->cur_text}}</span>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="input-group mb-3">
                                <span class="input-group-text">@lang('Max')</span>
                                <input type="text" class="form-control" value="{{getAmount($general->max_bv)}}" name="max_bv" required>
                                <span class="input-group-text">@lang('BV')</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <label>@lang('Carry/ Flush')</label>
                            <select class="form-control form-control-lg" name="cary_flash" required>
                                <option value="0">@lang('Carry (Cut Only Paid BV)')</option>
                                <option value="1">@lang('Flush (Cut Weak Leg Value)')</option>
                                <option value="2">@lang('Flush (Cut All BV and reset to 0)')</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>@lang('Matching Bonus Time')</label>
                            <select name="matching_bonus_time" class="form-control form-control-lg">
                                <option value="daily">@lang('Daily')</option>
                                <option value="weekly">@lang('Weekly')</option>
                                <option value="monthly">@lang('Monthly')</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4" id="daily_time" style="display:none;">
                            <label>@lang('Daily Time')</label>
                            <select name="daily_time" class="form-control form-control-lg">
                                @for($i = 0; $i <= 23; $i++)
                                    <option value="{{ $i }}">@if($i <=9){{ '0' }}@endif{{ $i }}:00</option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group col-md-4" id="weekly_time" style="display:none;">
                            <label>@lang('Weekly Time')</label>
                            <select name="weekly_time" class="form-control form-control-lg">
                                <option value="sat">@lang('Saturday')</option>
                                <option value="sun">@lang('Sunday')</option>
                                <option value="mon">@lang('Monday')</option>
                                <option value="tue">@lang('Tuesday')</option>
                                <option value="wed">@lang('Wednesday')</option>
                                <option value="thu">@lang('Thursday')</option>
                                <option value="fri">@lang('Friday')</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4" id="monthly_time" style="display:none;">
                            <label>@lang('Monthly Time')</label>
                            <select name="monthly_time" class="form-control form-control-lg">
                                <option value="1">@lang('1st Day Month')</option>
                                <option value="15">@lang('15th Day of Month')</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="form-group col-md-12 text-center">
                        <button type="submit" class="btn btn-block btn--primary">@lang('Update')</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


@push('script')
    <script>
        (function ($) {
            'use strict';
            $("select[name=cary_flash]").val("{{ $general->cary_flash}}");
            $("select[name=matching_bonus_time]").val("{{ $general->matching_bonus_time}}");
            $("select[name=weekly_time]").val("{{ $general->matching_when}}");
            $("select[name=monthly_time]").val("{{ $general->matching_when}}");
            $("select[name=daily_time]").val("{{ $general->matching_when}}");
            $('select[name=matching_bonus_time]').on('change', function () {
                var matching_bonus_time = $(this).val();
                if (matching_bonus_time == 'daily') {
                    document.getElementById('weekly_time').style.display = 'none';
                    document.getElementById('monthly_time').style.display = 'none'
                    document.getElementById('daily_time').style.display = 'block'
                } else if (matching_bonus_time == 'weekly') {
                    document.getElementById('weekly_time').style.display = 'block';
                    document.getElementById('monthly_time').style.display = 'none'
                    document.getElementById('daily_time').style.display = 'none'
                } else if (matching_bonus_time == 'monthly') {
                    document.getElementById('weekly_time').style.display = 'none';
                    document.getElementById('monthly_time').style.display = 'block'
                    document.getElementById('daily_time').style.display = 'none'
                }
            }).change();
        })(jQuery);
    </script>
@endpush
