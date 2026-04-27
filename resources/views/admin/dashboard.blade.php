@extends('admin.layouts.app')
@section('panel')
    @if ($general->sys_version)
        <div class="row">
            <div class="col-md-12">
                @if (@$general->sys_version->body->notice)
                    @foreach ($general->sys_version->body->notice as $notice)
                        <div class="alert alert-warning p-3">@php echo $notice @endphp</div>
                    @endforeach
                @endif
                @if ($general->sys_version->body->version->number > systemDetails()['version'])
                    @if (@$general->sys_version->body->version->details)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="float-start mb-0">V-{{ $general->sys_version->body->version->number }}
                                    @lang('is available now')</h5>
                                <div class="float-end">
                                    <a class="btn btn-outline--primary btn-sm"
                                        href="{{ $general->sys_version->body->version->url }}" target="_blank"><i
                                            class="las la-download"></i>@lang('Download now')</a>
                                </div>
                            </div>
                            <div class="card-body">
                                @php echo $general->sys_version->body->version->details @endphp
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    @endif

    @if (\Carbon\Carbon::parse($general->last_cron)->diffInSeconds() >= 900 || !$general->last_cron)
        <div class="alert alert-warning" role="alert">
            <p class="alert__message">@lang('You have to set the cron job to automate/work the matching bonus of BV. For this setting to take effect, your cron should be configured to run every minimum possible time. We recommend setting it to run every 5 minutes while anything below that is even better.') <button class="btn btn-outline--info btn-sm insBtn"> <i
                        class="las la-info-circle"></i>@lang('View Instruction')</button></p>
        </div>
    @endif

    @if (checkPermission('1.1'))
        <div class="row gy-4 row-info-badge-area">
            <span class="row-info-badge">@lang('User')</span>
            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-w1 bg--1 b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-users dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="fa fa-users text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Total')</span>
                            <h3 class="amount fw-medium text-white">{{ $widget['total_users'] }}</h3>
                        </div>
                    </div>
                    <div class="right">
                        <a class="btn btn-sm text--small bg--white text--black box--shadow3"
                            href="{{ route('admin.users.all') }}">@lang('View All')</a>
                    </div>
                </div>
            </div><!-- dashboard-w1 end -->
            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-w1 bg--green b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-users dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="fa fa-users text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Active')</span>
                            <h3 class="amount fw-medium text-white">{{ $widget['active_users'] }}</h3>
                        </div>
                    </div>
                    <div class="right">
                        <a class="btn btn-sm text--small bg--white text--black box--shadow3"
                            href="{{ route('admin.users.active') }}">@lang('View All')</a>
                    </div>
                </div>
            </div><!-- dashboard-w1 end -->
            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-w1 bg--2 b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-envelope dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="fa fa-envelope text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Email Unverified')</span>
                            <h3 class="amount fw-medium text-white">{{ $widget['email_unverified_users'] }}</h3>
                        </div>
                    </div>
                    <div class="right">
                        <a class="btn btn-sm text--small bg--white text--black box--shadow3"
                            href="{{ route('admin.users.email.unverified') }}">@lang('View All')</a>
                    </div>
                </div>
            </div><!-- dashboard-w1 end -->
            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-w1 bg--9 b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-shopping-cart dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="fa fa-shopping-cart text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('SMS Unverified')</span>
                            <h3 class="amount fw-medium text-white">{{ $widget['sms_unverified_users'] }}</h3>
                        </div>
                    </div>
                    <div class="right">
                        <a class="btn btn-sm text--small bg--white text--black box--shadow3"
                            href="{{ route('admin.users.sms.unverified') }}">@lang('View All')</a>
                    </div>
                </div>
            </div><!-- dashboard-w1 end -->
        </div><!-- row end-->
    @endif
    @if (checkPermission('1.2'))
        <div class="row gy-4 row-info-badge-area mt-4">
            <span class="row-info-badge">@lang('Deposit')</span>
            <div class="col-xl-3 col-sm-6">
                <div class="widget-four box--shadow2 b-radius--5 bg-white">
                    <div class="widget-four__content">
                        <p class="text--small">@lang('Total')</p>
                        <h3 class="numbers">{{ showAmount($payment['total_deposit_amount']) }} {{ $general->cur_text }}
                        </h3>
                    </div>
                    <div class="widget-four__icon text--teal text--shadow">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="widget-four box--shadow2 b-radius--5 bg-white">
                    <div class="widget-four__content">
                        <p class="text--small">@lang('Pending')</p>
                        <h3 class="numbers">{{ showAmount($payment['total_deposit_pending']) }} {{ $general->cur_text }}
                        </h3>
                    </div>
                    <div class="widget-four__icon text-color--19 text--shadow">
                        <i class="fas fa-spinner"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="widget-four box--shadow2 b-radius--5 bg-white">
                    <div class="widget-four__content">
                        <p class="text--small">@lang('Rejected')</p>
                        <h3 class="numbers">{{ showAmount($payment['total_deposit_rejected']) }} {{ $general->cur_text }}
                        </h3>
                    </div>
                    <div class="widget-four__icon text--danger text--shadow">
                        <i class="fas fa-ban"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="widget-four box--shadow2 b-radius--5 bg-white">
                    <div class="widget-four__content">
                        <p class="text--small">@lang('Charge')</p>
                        <h3 class="numbers">{{ showAmount($payment['total_deposit_charge']) }} {{ $general->cur_text }}
                        </h3>
                    </div>
                    <div class="widget-four__icon text--primary text--shadow">
                        <i class="fas fa-percentage"></i>
                    </div>
                </div>
            </div>
        </div><!-- row end -->
    @endif
    @if (checkPermission('1.3'))
        <div class="row gy-4 row-info-badge-area mt-4">
            <span class="row-info-badge">@lang('Withdraw')</span>
            <div class="col-xl-3 col-sm-6">
                <div class="widget-four box--shadow2 b-radius--5 bg-white">
                    <div class="widget-four__content">
                        <p class="text--small">@lang('Total')</p>
                        <h3 class="numbers">{{ showAmount($paymentWithdraw['total_withdraw_amount']) }}
                            {{ $general->cur_text }}</h3>
                    </div>
                    <div class="widget-four__icon text-color--7 text--shadow">
                        <i class="far fa-credit-card"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="widget-four box--shadow2 b-radius--5 bg-white">
                    <div class="widget-four__content">
                        <p class="text--small">@lang('Pending')</p>
                        <h3 class="numbers">{{ showAmount($paymentWithdraw['total_withdraw_pending']) }}
                            {{ $general->cur_text }}</h3>
                    </div>
                    <div class="widget-four__icon text-color--18 text--shadow">
                        <i class="fas fa-sync"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="widget-four box--shadow2 b-radius--5 bg-white">
                    <div class="widget-four__content">
                        <p class="text--small">@lang('Rejected')</p>
                        <h3 class="numbers">{{ showAmount($paymentWithdraw['total_withdraw_rejected']) }}
                            {{ $general->cur_text }}</h3>
                    </div>
                    <div class="widget-four__icon text--danger text--shadow">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="widget-four box--shadow2 b-radius--5 bg-white">
                    <div class="widget-four__content">
                        <p class="text--small">@lang('Charge')</p>
                        <h3 class="numbers">{{ showAmount($paymentWithdraw['total_withdraw_charge']) }}
                            {{ $general->cur_text }}</h3>
                    </div>
                    <div class="widget-four__icon text--light-blue text--shadow">
                        <i class="fas fa-percent"></i>
                    </div>
                </div>
            </div>
        </div><!-- row end -->
    @endif

    @if (checkPermission('1.4'))
        <div class="row gy-4 row-info-badge-area mt-4">
            <span class="row-info-badge">@lang('MLM')</span>
            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-w1 bg--primary b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-shopping-basket dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="fa fa-shopping-basket text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Plan Subscription')</span>
                            <h3 class="amount fw-medium text-white">{{ showAmount($widget['total_subscription']) }}
                                {{ $general->cur_text }}</h3>
                        </div>
                    </div>
                </div>
            </div><!-- dashboard-w1 end -->
            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-w1 bg--indigo b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-link dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="fa fa-link text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Referral Commission')</span>
                            <h3 class="amount fw-medium text-white">{{ showAmount($widget['referral_commission']) }}
                                {{ $general->cur_text }}</h3>
                        </div>
                    </div>
                </div>
            </div><!-- dashboard-w1 end -->
            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-w1 bg--teal b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-tree dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="fa fa-tree text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Tree Commission')</span>
                            <h3 class="amount fw-medium text-white">{{ showAmount($widget['tree_commission']) }}
                                {{ $general->cur_text }}</h3>
                        </div>
                    </div>
                </div>
            </div><!-- dashboard-w1 end -->
            <div class="col-xl-3 col-sm-6">
                <div class="dashboard-w1 bg--green b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-users-cog dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="fa fa-users-cog text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Free Users')</span>
                            <h3 class="amount fw-medium text-white">{{ $widget['free_users'] }}</h3>
                        </div>
                    </div>
                </div>
            </div><!-- dashboard-w1 end -->
        </div>
    @endif
    @if (checkPermission('1.6'))
        <div class="row gy-4 row-info-badge-area mt-4">
            <span class="row-info-badge">@lang('PIN')</span>
            <div class="col-md-4 col-sm-6">
                <div class="dashboard-w1 bg--primary b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-shopping-basket dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="fas fa-thumbtack text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Pin Generated in 24 Hours')</span>
                            <h3 class="amount fw-medium text-white">{{ getAmount($widget['pin_generated']) }}</h3>
                        </div>
                    </div>
                </div>
            </div><!-- dashboard-w1 end -->
            <div class="col-md-4 col-sm-6">
                <div class="dashboard-w1 bg--indigo b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-link dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="far fa-money-bill-alt text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Total Used Pin Amount')</span>
                            <h3 class="amount fw-medium text-white">{{ showAmount($widget['used_pin_amount']) }}
                                {{ $general->cur_text }}</h3>
                        </div>
                    </div>
                </div>
            </div><!-- dashboard-w1 end -->
            <div class="col-md-4 col-sm-6">
                <div class="dashboard-w1 bg--teal b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-tree dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="fas fa-money-bill-wave text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Total Unused Pin Amount')</span>
                            <h3 class="amount fw-medium text-white">{{ showAmount($widget['unused_pin_amount']) }}
                                {{ $general->cur_text }}</h3>
                        </div>
                    </div>
                </div>
            </div><!-- dashboard-w1 end -->
            <div class="col-md-4 col-sm-6">
                <div class="dashboard-w1 bg--info b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-users-cog dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="las la-hand-holding-usd text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Total Bonus Payed Out')</span>
                            <h3 class="amount fw-medium text-white">
                                {{ $general->cur_sym }}{{ showAmount($widget['total_bonus']) }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="dashboard-w1 bg--success b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-users-cog dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="las la-money-bill-alt text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Total Add Balance')</span>
                            <h3 class="amount fw-medium text-white">
                                {{ $general->cur_sym }}{{ showAmount($widget['total_add_balance']) }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="dashboard-w1 bg--danger b-radius--10 box-shadow d-flex align-items-center flex-wrap">
                    <i class="fa fa-users-cog dw1-icon"></i>
                    <div class="left d-flex align-items-center flex-wrap">
                        <i class="las la-money-bill text-white"></i>
                        <div class="content">
                            <span class="text--small text-white">@lang('Total Subtract Balance')</span>
                            <h3 class="amount fw-medium text-white">
                                {{ $general->cur_sym }}{{ showAmount($widget['total_sub_balance']) }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if (checkPermission('1.5'))
        <div class="row gy-4 mt-4">
            <div class="col-xl-4 col-lg-6">
                <div class="card overflow-hidden">
                    <div class="card-body">
                        <h5 class="card-title">@lang('Login By Browser')</h5>
                        <canvas id="userBrowserChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">@lang('Login By OS')</h5>
                        <canvas id="userOsChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">@lang('Login By Country')</h5>
                        <canvas id="userCountryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Cron Modal --}}
    <div class="modal fade" id="cronModal" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> @lang('Cron Job Setting Instruction')</h5>
                    <button class="close bg--danger text-white" data-bs-dismiss="modal" type="button"
                        aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>

                <div class="modal-body">
                    <label class="fw-bold">@lang('Cron Command')</label>
                    <div class="input-group mb-3">
                        <input class="form-control" type="text" value="curl -s {{ route('cron') }}" readonly>
                        <button class="btn btn--primary copyBtn" type="button"><i class="la la-copy"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <span class="fw-bold badge badge--primary py-2">@lang('Last cron run'):
        {{ \Carbon\Carbon::parse($general->last_cron)->diffForHumans() }}</span>
@endpush

@push('script')
    <script src="{{ asset('assets/admin/js/vendor/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vendor/chart.js.2.8.0.js') }}"></script>

    <script>
        var cronModal = $('#cronModal');

        $('.insBtn').on('click', function() {
            cronModal.modal('show');
        });

        $('.copyBtn').on('click', function() {
            var copyText = $(this).parent().find('input')[0];
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            /*For mobile devices*/
            document.execCommand("copy");
            copyText.blur();
            this.classList.add('copied');
        });

        var ctx = document.getElementById('userBrowserChart');
        var myChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: @json($chart['user_browser_counter']->keys()),
                datasets: [{
                    data: {{ $chart['user_browser_counter']->flatten() }},
                    backgroundColor: [
                        '#ff7675',
                        '#6c5ce7',
                        '#ffa62b',
                        '#ffeaa7',
                        '#D980FA',
                        '#fccbcb',
                        '#45aaf2',
                        '#05dfd7',
                        '#FF00F6',
                        '#1e90ff',
                        '#2ed573',
                        '#eccc68',
                        '#ff5200',
                        '#cd84f1',
                        '#7efff5',
                        '#7158e2',
                        '#fff200',
                        '#ff9ff3',
                        '#08ffc8',
                        '#3742fa',
                        '#1089ff',
                        '#70FF61',
                        '#bf9fee',
                        '#574b90'
                    ],
                    borderColor: [
                        'rgba(231, 80, 90, 0.75)'
                    ],
                    borderWidth: 0,

                }]
            },
            options: {
                aspectRatio: 1,
                responsive: true,
                maintainAspectRatio: true,
                elements: {
                    line: {
                        tension: 0 // disables bezier curves
                    }
                },
                scales: {
                    xAxes: [{
                        display: false
                    }],
                    yAxes: [{
                        display: false
                    }]
                },
                legend: {
                    display: false,
                }
            }
        });



        var ctx = document.getElementById('userOsChart');
        var myChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: @json($chart['user_os_counter']->keys()),
                datasets: [{
                    data: {{ $chart['user_os_counter']->flatten() }},
                    backgroundColor: [
                        '#ff7675',
                        '#6c5ce7',
                        '#ffa62b',
                        '#ffeaa7',
                        '#D980FA',
                        '#fccbcb',
                        '#45aaf2',
                        '#05dfd7',
                        '#FF00F6',
                        '#1e90ff',
                        '#2ed573',
                        '#eccc68',
                        '#ff5200',
                        '#cd84f1',
                        '#7efff5',
                        '#7158e2',
                        '#fff200',
                        '#ff9ff3',
                        '#08ffc8',
                        '#3742fa',
                        '#1089ff',
                        '#70FF61',
                        '#bf9fee',
                        '#574b90'
                    ],
                    borderColor: [
                        'rgba(0, 0, 0, 0.05)'
                    ],
                    borderWidth: 0,

                }]
            },
            options: {
                aspectRatio: 1,
                responsive: true,
                elements: {
                    line: {
                        tension: 0 // disables bezier curves
                    }
                },
                scales: {
                    xAxes: [{
                        display: false
                    }],
                    yAxes: [{
                        display: false
                    }]
                },
                legend: {
                    display: false,
                }
            },
        });


        // Donut chart
        var ctx = document.getElementById('userCountryChart');
        var myChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: @json($chart['user_country_counter']->keys()),
                datasets: [{
                    data: {{ $chart['user_country_counter']->flatten() }},
                    backgroundColor: [
                        '#ff7675',
                        '#6c5ce7',
                        '#ffa62b',
                        '#ffeaa7',
                        '#D980FA',
                        '#fccbcb',
                        '#45aaf2',
                        '#05dfd7',
                        '#FF00F6',
                        '#1e90ff',
                        '#2ed573',
                        '#eccc68',
                        '#ff5200',
                        '#cd84f1',
                        '#7efff5',
                        '#7158e2',
                        '#fff200',
                        '#ff9ff3',
                        '#08ffc8',
                        '#3742fa',
                        '#1089ff',
                        '#70FF61',
                        '#bf9fee',
                        '#574b90'
                    ],
                    borderColor: [
                        'rgba(231, 80, 90, 0.75)'
                    ],
                    borderWidth: 0,

                }]
            },
            options: {
                aspectRatio: 1,
                responsive: true,
                elements: {
                    line: {
                        tension: 0 // disables bezier curves
                    }
                },
                scales: {
                    xAxes: [{
                        display: false
                    }],
                    yAxes: [{
                        display: false
                    }]
                },
                legend: {
                    display: false,
                }
            }
        });
    </script>
@endpush
