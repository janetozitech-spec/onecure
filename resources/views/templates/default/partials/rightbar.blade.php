@php
    $user = auth()->user();
    $loginLogs = $user->loginLogs->count();
    if ($loginLogs > 1) {
        $message = 'Welcome Back';
    } else {
        $message = 'Welcome';
    }
    $latestTransactions = App\Models\Transaction::where('user_id', $user->id)
        ->orderBy('id', 'desc')
        ->limit(10)
        ->get();
@endphp
@if (!Route::is('user.binary.tree') && !Route::is('user.dynamic-compression.stage'))
    <div class="dashboard__sidebar">
        <div class="testimonial-slider__item px-0">
            <div class="bg--accent-light py-4 px-3 rounded">
                <div class="d-flex align-items-center mb-3">
                    <div class="user__img user__img--lg">
                        <img src="{{ getImage(fileManager()->profile()->user->path . '/' . $user->image) }}"
                            alt="mlmking" class="user__img-is" />
                    </div>
                    <div class="ms-3">
                        <p class="mb-1 sm-text t-heading-font fw-md text--base">
                            {{ __($message) }}!
                        </p>
                        <h5 class="m-0 text--white"><small>({{ $user->username }})</small>
                            {{-- <small>{{ $user->unique_id }}</small> --}}
                        </h5>
                    </div>
                </div>
                <div class="profile-balance">
                    <p class="text--white mb-1 sm-text">@lang('Balance')</p>
                    <h5 class="text--base m-0">{{ $general->cur_sym }}{{ showAmount($user->balance) }}</h5>
                </div>
                <div class="profile-balance">
                    <p class="text--white mb-1 sm-text">@lang('Commission')</p>
                    <h5 class="text--base m-0">{{ $general->cur_sym }}{{ showAmount($user->commission_wallet) }}</h5>
                </div>
            </div>
        </div>
        @if ($latestTransactions->count() > 0)
            <div class="dashboard__activity mt-5">
                <h5 class="mt-0 mb-4 text--white">@lang('Recent Activity')</h5>
                <ul class="list list--column">
                    @foreach ($latestTransactions as $trx)
                        <li class="list--column__item-xl">
                            <div class="d-flex">
                                <div class="default-card__icon flex-shrink-0 me-3">
                                    <i class="las la-money-bill-alt"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="m-0 t-heading-font fw-md">
                                        <span class="t-link t-link--base d-block text--white" title="{{$trx->details}}">
                                            {{ shortDescription(__($trx->details), 20) }}
                                        </span>
                                    </h6>
                                    <h5 class="text--base mt-2 mb-0">
                                        {{ $general->cur_sym }}{{ number_format($trx->amount,4,".",",") }}
                                    </h5>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
