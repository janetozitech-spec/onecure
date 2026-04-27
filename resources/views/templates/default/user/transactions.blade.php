@extends($activeTemplate.'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-md-12">
            @include($activeTemplate.'partials.report_nav')
    
            <div class="table-responsive text-nowrap">
                <table class="table custom--table">
                    <thead>
                        <tr>
                            <th>@lang('Date')</th>
                            <th>@lang('Transaction')</th>
                            <th>@lang('Amount')</th>
                            @if (request()->routeIs('user.report.transactions'))
                            <th>@lang('Charge')</th>
                            @endif
                            <th>@lang('Post Balance')</th>
                            <th class="text-end">@lang('Details')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)

                            <tr>
                                <td data-label="@lang('Date')">{{ $transaction->created_at ? $transaction->created_at->format('d M, Y') : '' }}</td>
                                <td data-label="@lang('Transaction')">#{{ $transaction->trx }}</td>
                                <td data-label="@lang('Amount')" class="{{ $transaction->trx_type == '+' ? 'text--success' : 'text--danger' }}">{{ $transaction->trx_type }} {{ showAmount($transaction->amount) }} {{ $general->cur_text }}</td>
                                @if (request()->routeIs('user.report.transactions'))
                                <td data-label="@lang('Charge')">{{ showAmount($transaction->charge) }} {{ $general->cur_text }}</td>
                                @endif
                                <td data-label="@lang('Post Balance')">{{ showAmount($transaction->post_balance) }} {{ $general->cur_text }}</td>
                                <td data-label="@lang('Detail')" class="text-end">{{ $transaction->details }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $transactions->links() }}
        </div>
    </div>
@endsection
