@extends('admin.layouts.app')
@tsknav('report')
@section('panel')
<div class="row">

    <div class="col-lg-12">
        <div class="card b-radius--10 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Date')</th>
                                <th>@lang('TRX')</th>
                                <th>@lang('Username')</th>
                                <th>@lang('Amount')</th>
                                <th>@lang('Post Balance')</th>
                                <th>@lang('Detail')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($commissions as $commission)
                            <tr>
                                <td data-label="@lang('Date')">{{ showDateTime($commission->created_at) }}</td>
                                <td data-label="@lang('TRX')" class="font-weight-bold">{{ strtoupper($commission->trx) }}</td>
                                <td data-label="@lang('Username')"><a href="{{ route('admin.users.detail', $commission->user_id) }}">{{ @$commission->user->username }}</a></td>
                                <td data-label="@lang('Amount')">{{showAmount($commission->amount)}} {{$general->cur_text}}</td>
                                <td data-label="@lang('Post Balance')">{{ $general->cur_sym }} {{ showAmount($commission->post_balance) }} </td>
                                <td data-label="@lang('Detail')">{{ $commission->details }}</td>
                            </tr>
                           @empty
                           <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table><!-- table end -->
                </div>
            </div>
            @if($commissions->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($commissions) }}
            </div>
            @endif
        </div><!-- card end -->
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<form action="" method="GET" class="form-inline float-sm-right bg--white">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="@lang('TRX / Username')" value="{{ $search ?? '' }}">
        <button class="input-group-text bg--primary text-white" type="submit"><i class="fa fa-search"></i></button>
    </div>
</form>
@endpush
