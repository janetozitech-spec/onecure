@extends($activeTemplate . 'layouts.master')
@section('content')
    @php
        $notice = getContent('user_notice.content', true);
    @endphp


    <div class="row g-4 g-md-3 g-lg-2 mt-4">
        <div class="col-md-12">
            <div class="alert alert--primary mb-3" role="alert">
                <p class="mb-0">{{ __($notice->data_values->global_notice) }}</p>
            </div>
            @if (auth()->user()->plan_id == 0)
                <div class="alert alert--warning mb-3" role="alert">
                    <p class="mb-0">{{ __($notice->data_values->free_notice) }}</p>
                </div>
            @endif
        </div>
     
        <div class="col-md-12">
              <div class="card  custom--card">
                <div class="card-body">
                    <h5 class="text--white">@lang('Board Name : ') {{ $stage->name ?? 'N/A' }}</h5>
                    <h5 class="text--base ">@lang('Board Member of You') : {{ $stageDownlineCount }} </h5>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4 col-xxl-3">
            <div class="step-card p-3">
                <div class="step-card__icon">
                    <i class="las la-wallet"></i>
                </div>
                <div class="step-card__body">
                    <h5 class="text--white">@lang('Deposit')</h5>
                    <h5 class="text--base mt-0">{{ $general->cur_sym }}{{ showAmount($deposits) }}</h5>
                    <a class="t-link t-link--base d-flex align-items-center xxl-text text--base lh-1" href="{{ route('user.deposit.history') }}"><span class="d-inlin-block sm-text fw-bold me-2">@lang('View')</span>
                        <i class="las la-long-arrow-alt-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4 col-xxl-3">
            <div class="step-card p-3">
                <div class="step-card__icon">
                    <i class="las la-piggy-bank"></i>
                </div>
                <div class="step-card__body">
                    <h5 class="text--white">@lang('Withdrawals')</h5>
                    <h5 class="text--base mt-0">{{ $general->cur_sym }}{{ showAmount($withdrawals) }}</h5>
                    <a class="t-link t-link--base d-flex align-items-center xxl-text text--base lh-1" href="{{ route('user.withdraw.history') }}"><span class="d-inlin-block sm-text fw-bold me-2">@lang('View')</span>
                        <i class="las la-long-arrow-alt-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4 col-xxl-3">
            <div class="step-card p-3">
                <div class="step-card__icon">
                    <i class="las la-hand-holding-usd"></i>
                </div>
                <div class="step-card__body">
                    <h5 class="text--white">@lang('Referral Commission')</h5>
                    <h5 class="text--base mt-0">{{ $general->cur_sym }}{{ showAmount($referralCommission) }}</h5>
                    <a class="t-link t-link--base d-flex align-items-center xxl-text text--base lh-1" href="{{ route('user.referral.commission') }}"><span class="d-inlin-block sm-text fw-bold me-2">@lang('View')</span>
                        <i class="las la-long-arrow-alt-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4 col-xxl-3">
            <div class="step-card p-3">
                <div class="step-card__icon">
                    <i class="las la-money-bill-wave-alt"></i>
                </div>
                <div class="step-card__body">
                    <h5 class="text--white">@lang('Tree Commission')</h5>
                    <h5 class="text--base mt-0">{{ $general->cur_sym }}{{ showAmount($treeCommission) }}</h5>
                    <a class="t-link t-link--base d-flex align-items-center xxl-text text--base lh-1" href="{{ route('user.binary.commission') }}"><span class="d-inlin-block sm-text fw-bold me-2">@lang('View')</span>
                        <i class="las la-long-arrow-alt-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4 col-xxl-3">
            <div class="step-card p-3">
                <div class="step-card__icon">
                    <i class="las la-comments-dollar"></i>
                </div>
                <div class="step-card__body">
                    <h5 class="text--white">@lang('Paid Left')</h5>
                    <h5 class="text--base mt-0">{{ @$user->userExtra->paid_left }}</h5>
                    <a class="t-link t-link--base d-flex align-items-center xxl-text text--base lh-1" href="{{ route('user.binary.summery') }}"><span class="d-inlin-block sm-text fw-bold me-2">@lang('View')</span>
                        <i class="las la-long-arrow-alt-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4 col-xxl-3">
            <div class="step-card p-3">
                <div class="step-card__icon">
                    <i class="las la-exclamation-triangle"></i>
                </div>
                <div class="step-card__body">
                    <h5 class="text--white">@lang('Paid Right')</h5>
                    <h5 class="text--base mt-0">{{ @$user->userExtra->paid_right }}</h5>
                    <a class="t-link t-link--base d-flex align-items-center xxl-text text--base lh-1" href="{{ route('user.binary.summery') }}"><span class="d-inlin-block sm-text fw-bold me-2">@lang('View')</span>
                        <i class="las la-long-arrow-alt-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4 col-xxl-3">
            <div class="step-card p-3">
                <div class="step-card__icon">
                    <i class="las la-coins"></i>
                </div>
                <div class="step-card__body">
                    <h5 class="text--white">@lang('Free Left')</h5>
                    <h5 class="text--base mt-0">{{ @$user->userExtra->free_left }}</h5>
                    <a class="t-link t-link--base d-flex align-items-center xxl-text text--base lh-1" href="{{ route('user.binary.summery') }}"><span class="d-inlin-block sm-text fw-bold me-2">@lang('View')</span>
                        <i class="las la-long-arrow-alt-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4 col-xxl-3">
            <div class="step-card p-3">
                <div class="step-card__icon">
                    <i class="las la-file-invoice-dollar"></i>
                </div>
                <div class="step-card__body">
                    <h5 class="text--white">@lang('Free Right')</h5>
                    <h5 class="text--base mt-0">{{ @$user->userExtra->free_right }}</h5>
                    <a class="t-link t-link--base d-flex align-items-center xxl-text text--base lh-1" href="{{ route('user.binary.summery') }}"><span class="d-inlin-block sm-text fw-bold me-2">@lang('View')</span>
                        <i class="las la-long-arrow-alt-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-5 pb-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <span class="section__subtitle">@lang('Latest Commission Log')</span>
                    <div id="chart"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script-lib')
    <script src="{{ asset($activeTemplateTrue . 'js/apexcharts.js') }}"></script>
@endpush


@push('script')
    <script>
        "use strict";

        var options = {
            series: [{
                name: "Commissions",
                data: @json($commissions['per_day_amount']->flatten()),
            }],
            chart: {
                type: "bar",
                height: 450,
                toolbar: {
                    show: false,
                },
                foreColor: '#fff',
                options: {
                    colors: ['white', '#ffab01']
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: "55%",
                    endingShape: "rounded",
                },
            },
            dataLabels: {
                enabled: false,
            },
            stroke: {
                show: true,
                width: 2,
                colors: ["transparent"],
            },
            xaxis: {
                categories: @json($commissions['per_day']->flatten()),
            },
            fill: {
                opacity: 1,
                colors: ['#{{ $general->base_color }}']
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return "$ " + val + " thousands";
                    },
                },
                theme: "dark",
            },
            grid: {
                show: false,
            },
            legend: {
                markers: {
                    fillColors: ['#0148b9', '#ffab01']
                }
            }
        };
        let balanceChart = document.querySelector("#chart");
        if (balanceChart) {
            var chart = new ApexCharts(balanceChart, options);
            chart.render();
        }
    </script>
@endpush
