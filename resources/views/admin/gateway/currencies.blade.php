@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table--light style--two custom-data-table table">
                            <thead>
                                <tr>
                                    <th>@lang('Currency')</th>
                                    <th>@lang('Limit')</th>
                                    <th>@lang('Charge')</th>
                                    <th>@lang('Total Deposit')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($currencies as $currency)
                                    <tr>
                                        <td>
                                            {{ $currency->name }} - <span class="fw-bold">{{ $currency->currency }}</span>
                                        </td>
                                        <td>
                                            @lang('Minimum'): <span class="fw-bold text--primary">{{ showAmount($currency->min_amount) }} {{ $general->cur_text }}</span><br>
                                            @lang('Maximum'): <span class="fw-bold text--primary">{{ showAmount($currency->max_amount) }} {{ $general->cur_text }}</span>
                                        </td>
                                        <td>
                                            @lang('Fixed'): <span class="fw-bold text--primary">{{ showAmount($currency->fixed_charge) }} {{ $general->cur_text }}</span><br>
                                            @lang('Percent'): <span class="fw-bold text--primary">{{ showAmount($currency->percent_charge) }}%</span>
                                        </td>
                                        <td>
                                            @lang('Amount'): <span class="fw-bold text--primary">{{ showAmount($currency->method->deposits->where('method_currency', $currency->currency)->sum('amount')) }} {{ $general->cur_text }}</span><br>
                                            @lang('Charge'): <span class="fw-bold text--primary">{{ showAmount($currency->method->deposits->where('method_currency', $currency->currency)->sum('charge')) }} {{ $general->cur_text }}</span>
                                        </td>
                                        <td>
                                            @if (checkPermission('6.7'))
                                                <button class="btn btn-sm btn-outline--primary editBtn" data-resource="{{ $currency }}" data-action="{{ route('admin.gateway.automatic.currency.update', $currency->id) }}" data-configs="{{ $currency->gateway_parameter }}"><i class="las la-pen"></i> @lang('Edit')</button>
                                            @endif

                                            @if (checkPermission('6.8'))
                                                <button class="btn btn-sm btn-outline--danger removeBtn" data-resource="{{ $currency }}" data-action="{{ route('admin.gateway.automatic.currency.remove', $currency->id) }}" data-configs="{{ $currency->gateway_parameter }}"><i class="las la-trash"></i> @lang('Delete')</button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">@lang('Currency not added yet')</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- ADD CURRENCY MODAL --}}
    <div class="modal fade" id="currencyModal">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add New Currency')</h5>
                    <button class="close bg--danger text-white" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.gateway.automatic.currency.add') }}" method="POST">
                    @csrf
                    <input name="gateway_id" type="hidden" value="{{ $gateway->id }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Currency')</label>
                            <select class="form-control" name="currency">
                                <option value="">@lang('Select currency')</option>
                                @forelse($supportedCurrencies as $currency => $symbol)
                                    <option data-symbol="{{ $symbol }}" value="{{ $currency }}">{{ __($currency) }} </option>
                                @empty
                                    <option value="">@lang('No more currency available')</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group">
                            <label>@lang('Name')</label>
                            <input class="form-control" name="name" type="text" required>
                        </div>
                        <div class="border-line-area mt-4">
                            <h6 class="border-line-title">@lang('Limit')</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Minimum')</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ __($general->cur_sym) }}</span>
                                        <input class="form-control" name="minimum" type="text" placeholder="0" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Maximum')</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ __($general->cur_sym) }}</span>
                                        <input class="form-control" name="maximum" type="text" placeholder="0" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-line-area mt-4">
                            <h6 class="border-line-title">@lang('Charge')</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Fixed Charge')</label>
                                    <div class="input-group">
                                        <input class="form-control" name="fixed_charge" type="text" placeholder="0" required />
                                        <span class="input-group-text">{{ __($general->cur_text) }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Percent Charge')</label>
                                    <div class="input-group">
                                        <input class="form-control" name="percent_charge" type="text" placeholder="0" required />
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-line-area mt-4">
                            <h6 class="border-line-title">@lang('Currency')</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Currency')</label>
                                    <input class="form-control currency" type="text" readonly />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Symbol')</label>
                                    <input class="form-control" name="symbol" type="text" required />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('Rate')</label>
                                    <div class="input-group">
                                        <span class="input-group-text">1 {{ __($general->cur_text) }} = </span>
                                        <input class="form-control" name="rate" type="text" placeholder="0" required />
                                        <span class="input-group-text currency_symbol"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if ($parameters->where('global', false)->count() != 0)
                            <h6>@lang('Configuration')</h6>
                            <div class="row">
                                @foreach ($parameters->where('global', false) as $key => $param)
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>{{ __($param->title) }}</label>
                                            <div class="input-group">
                                                <input class="form-control" name="{{ $key }}" type="text" required />
                                                <span class="input-group-text">{{ __($general->cur_text) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary btn-block" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- EDIT CURRENCY MODAL --}}
    <div class="modal fade" id="currencyEditModal" aria-hidden="true" tabindex="-1">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Edit Currency')</h5>
                    <button class="close bg--danger text-white" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Name')</label>
                            <input class="form-control" name="name" type="text" required>
                        </div>
                        <div class="border-line-area mt-4">
                            <h6 class="border-line-title">@lang('Limit')</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Minimum')</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ __($general->cur_sym) }}</span>
                                        <input class="form-control" name="minimum" type="text" placeholder="0" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Maximum')</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ __($general->cur_sym) }}</span>
                                        <input class="form-control" name="maximum" type="text" placeholder="0" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-line-area mt-4">
                            <h6 class="border-line-title">@lang('Charge')</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Fixed Charge')</label>
                                    <div class="input-group">
                                        <input class="form-control" name="fixed_charge" type="text" placeholder="0" required />
                                        <span class="input-group-text">{{ __($general->cur_text) }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Percent Charge')</label>
                                    <div class="input-group">
                                        <input class="form-control" name="percent_charge" type="text" placeholder="0" required />
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-line-area mt-4">
                            <h6 class="border-line-title">@lang('Currency')</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Currency')</label>
                                    <input class="form-control currency" name="currency" type="text" readonly />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Symbol')</label>
                                    <input class="form-control" name="symbol" type="text" required />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('Rate')</label>
                                    <div class="input-group">
                                        <span class="input-group-text">1 {{ __($general->cur_text) }} = </span>
                                        <input class="form-control" name="rate" type="text" placeholder="0" required />
                                        <span class="input-group-text currency_symbol"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if ($parameters->where('global', false)->count() != 0)
                            <h6>@lang('Configuration')</h6>
                            <div class="row">
                                @foreach ($parameters->where('global', false) as $key => $param)
                                    <div class="form-group col-md-12">
                                        <label>{{ __($param->title) }}</label>
                                        <input class="form-control {{ $key }}" name="param[{{ $key }}]" type="text" required />
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary btn-block" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- REMOVE METHOD MODAL --}}
    <div class="modal fade" id="currencyRemoveModal" aria-hidden="true" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Delete Currency')</h5>
                    <button class="close bg--danger text-white" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <h4 class="text-center">@lang('Are you sure to delete this?')</h4>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--dark" data-bs-dismiss="modal" type="button">@lang('No')</button>
                        <button class="btn btn--primary" type="submit">@lang('Yes')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('breadcrumb-plugins')
    @if (checkPermission('6.2'))
        <button class="btn btn-sm btn-outline--primary currencyBtn" data-bs-toggle="modal" data-bs-target="#currencyModal"><i class="las la-plus"></i> @lang('Add Currency')</button>
    @endif
@endpush

@push('script')
    <script>
        $('input[name=symbol]').on('input', function() {
            $('.currency_symbol').text($(this).val());
        });

        $('select[name=currency]').change(function() {
            $('.currency').val($(this).val())
        });

        $('.currencyBtn').click(function() {
            var modal = $('#currencyModal');
            modal.find('form').trigger("reset");
            $('.currency_symbol').text('');
        })

        $('.editBtn').click(function() {
            var modal = $('#currencyEditModal');
            var currency = $(this).data('resource');
            var float = 2;
            modal.find('input[name=name]').val(currency.name);
            modal.find('.currency').val(currency.currency);
            modal.find('input[name=fixed_charge]').val(parseFloat(currency.fixed_charge).toFixed(float));
            modal.find('input[name=percent_charge]').val(parseFloat(currency.percent_charge).toFixed(float));
            modal.find('input[name=rate]').val(parseFloat(currency.rate).toFixed(float));
            modal.find('input[name=symbol]').val(currency.symbol);
            modal.find('input[name=minimum]').val(parseFloat(currency.min_amount).toFixed(float));
            modal.find('input[name=maximum]').val(parseFloat(currency.max_amount).toFixed(float));
            modal.find('.currency_symbol').text(currency.currency);
            modal.find('form').attr('action', $(this).data('action'));
            var configs = $(this).data('configs');
            if (configs) {
                for (const [key, value] of Object.entries(configs)) {
                    modal.find(`.${key}`).val(value);
                }
            }
            modal.modal('show');
        });

        $('.removeBtn').click(function() {
            var modal = $('#currencyRemoveModal');
            modal.find('form').attr('action', $(this).data('action'));
            modal.modal('show');
        });
    </script>
@endpush
