@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th scope="col"> @lang('Name')</th>
                                    <th scope="col">  @lang('Price')</th>
                                    <th scope="col">@lang('BV')</th>
                                    <th scope="col">@lang('PV')</th>
                                    <th scope="col">
                                        @lang('Binary Perc (%)')
                                    </th>
                                    <th scope="col">
                                        @lang('Daily Match')
                                    </th>
                                    <th scope="col">@lang('Referral Commission')</th>
                                    <th scope="col">
                                        @lang('Tree Commission')
                                    </th>
                                    <th scope="col">
                                        @lang('Stockest Commission')
                                    </th>
                                    <th scope="col">
                                        @lang('Status')
                                    </th>
                                    @if (checkPermission('2.2'))
                                        <th scope="col">
                                            @lang('Action')
                                        </th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($plans as $plan)
                                    <tr>
                                        <td data-label="@lang('Name')">
                                            {{ __($plan->name) }}
                                        </td>
                                        <td data-label="@lang('Price')">
                                            {{ showAmount($plan->price) }} {{ $general->cur_text }}
                                        </td>
                                        <td data-label="@lang('BV')">
                                            {{ showAmount($plan->bv) }}
                                        </td>
                                        <td data-label="@lang('PV')">
                                            {{ showAmount($plan->pv) }}
                                        </td>
                                        <td data-label="@lang('Binary Percentage')">
                                            {{ $plan->binary_perc }} 
                                        </td>
                                        <td data-label="@lang('Daily Match')">
                                            {{ $plan->daily_match }} 
                                        </td>
                                        <td data-label="@lang('Referral Commission')">
                                            {{ $plan->referral_commission }}
                                        </td>
                                        <td data-label="@lang('Tree Commission')">
                                            {{ showAmount($plan->tree_commission) }} {{ $general->cur_text }}
                                        </td>
                                        <td data-label="@lang('Stockest Commission')">
                                            {{ showAmount($plan->stockiest_commission) }} {{ $general->cur_text }}
                                        </td>
                                      
                                        <td data-label="@lang('Status')">
                                            @if ($plan->status == 1)
                                                <span class="badge badge--success">@lang('Active')</span>
                                            @else
                                                <span class="badge badge--danger">@lang('Deactive')</span>
                                            @endif
                                        </td>
                                        @if (checkPermission('2.2'))
                                            <td data-label="@lang('Action')">

                                                <button class="btn btn-outline--primary btn-sm editBtn"
                                                    data-name="{{ $plan->name }}"
                                                    data-stockiest="{{ $plan->stockiest_commission }}"
                                                    data-price="{{ getAmount($plan->price) }}"
                                                    data-bv="{{ getAmount($plan->bv) }}"
                                                    data-pv="{{ getAmount($plan->pv) }}"
                                                    data-binary_perc="{{ $plan->binary_perc }}"
                                                    data-daily_match="{{ $plan->daily_match }}"
                                                    data-referral_commission="{{ $plan->referral_commission }}"
                                                    data-tree_commission="{{ getAmount($plan->tree_commission) }}"
                                                    data-status="{{ $plan->status }}"
                                                    data-action="{{ route('admin.plan.update', $plan->id) }}"><i
                                                        class="las la-pen"></i> @lang('Edit')</button>
                                                @if ($plan->status)
                                                    <button class="btn btn-sm btn-outline--danger statusChange"
                                                        data-url="{{ route('admin.plan.status', $plan->id) }}">
                                                        <i class="fas fa-times-circle"></i> @lang('Disable')
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline--success statusChange"
                                                        data-url="{{ route('admin.plan.status', $plan->id) }}">
                                                        <i class="fas fa-check-circle"></i> @lang('Enabled')
                                                    </button>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ $emptyMessage }}</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
            </div><!-- card end -->
        </div>
    </div>

    <div class="modal fade" id="addModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add New Plan')</h5>
                    <button class="close bg--danger text-white" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.plan.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>@lang('Name')</label>
                                <input class="form-control" name="name" type="text" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>@lang('Price')</label>
                                <div class="input-group">
                                    <input class="form-control" name="price" type="text" required>
                                    <div class="input-group-text">{{ $general->cur_text }}</div>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label>@lang('Business Volume (BV)') <span class="text--dark" title="@lang('When someone buys this plan, his tree\'s ancestors will get this BV which will be used for matching bonus.')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <input class="form-control" name="bv" type="text" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>@lang('Referral Commission') <span class="text--dark" title="@lang('A user with this plan will get this commission if his referees buy any plan.')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="referral_commission" type="text" required>
                                    <div class="input-group-text"></div>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label>@lang('Tree Commission') <span class="text--dark" title="@lang('When someone buys this plan, his tree\'s ancestors will get this commission.')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="tree_commission" type="text" required>
                                    <div class="input-group-text">{{ $general->cur_text }}</div>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label>@lang('Stockiest Commission') <span class="text--dark" title="@lang('When someone buys product from stockiest, Stockiest get this commission.')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="stockiest_commission" type="text" required>
                                    <div class="input-group-text">%</div>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label>@lang('PV') <span class="text--dark" title="@lang('When someone registers using this plan he/she get this PV with the uplines.')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="pv" type="number" required>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label>@lang('Binary Percentage') <span class="text--dark" title="@lang('Binary percentage')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="binary_perc" type="number" required>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label>@lang('Daily Match') <span class="text--dark" title="@lang('Daily Match')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="daily_match" type="number" required>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary btn-block" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Edit Plan')</h5>
                    <button class="close bg--danger text-white" data-bs-dismiss="modal" type="button"
                        aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>@lang('Name')</label>
                                <input class="form-control" name="name" type="text" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>@lang('Price')</label>
                                <div class="input-group">
                                    <input class="form-control" name="price" type="text" required>
                                    <div class="input-group-text">{{ $general->cur_text }}</div>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label>@lang('Business Volume (BV)') <span class="text--dark" title="@lang('When someone buys this plan, his tree\'s ancestors will get this BV which will be used for matching bonus.')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <input class="form-control" name="bv" type="text" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>@lang('Referral Commission') <span class="text--dark" title="@lang('A user with this plan will get this commission if his referees buy any plan.')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="referral_commission" type="text" required>
                                    <div class="input-group-text">{{ $general->cur_text }}</div>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label>@lang('Tree Commission') <span class="text--dark" title="@lang('When someone buys this plan, his tree\'s ancestors will get this commission.')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="tree_commission" type="text" required>
                                    <div class="input-group-text">{{ $general->cur_text }}</div>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label>@lang('Stockiest Commission') <span class="text--dark" title="@lang('When someone buys product from stockiest, Stockiest get this commission.')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="stockiest_commission" type="text" required>
                                    <div class="input-group-text">%</div>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label>@lang('PV') <span class="text--dark" title="@lang('When someone registers using this plan he/she get this PV with the uplines.')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="pv" type="number" required>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label>@lang('Binary Percentage') <span class="text--dark" title="@lang('Binary percentage')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="binary_perc" type="number" required>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label>@lang('Daily Match') <span class="text--dark" title="@lang('Daily Match')"><i
                                            class="fas fa-question-circle"></i></span></label>
                                <div class="input-group">
                                    <input class="form-control" name="daily_match" type="number" required>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary btn-block" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="confirm_modal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Confirmations alert !!')</h5>
                    <button class="close" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form method="POST">
                    @csrf
                    <div class="modal-body">
                        <p class="message text-center"> @lang('Are you sure to change this status ? ') </p>
                    </div>
                    <div class="modal-footer d-flex justify-content-end gap-2">
                        <button class="btn btn--dark" data-bs-dismiss="modal" type="button">@lang('Cancel')</button>
                        <button class="btn btn--primary" type="submit">@lang('Submit')</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
@push('breadcrumb-plugins')
    @if (checkPermission('2.1'))
        <button class="btn btn-outline--primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="las la-plus"></i> @lang('Add New')
        </button>
    @endif
@endpush
@push('script')
    <script>
        (function($) {
            "use strict"

            var modal = $('#editModal');
            let confirmModal = $('#confirm_modal');

            $('.statusChange').on('click', function() {
                let url = $(this).data('url');
                confirmModal.modal('show');
                confirmModal.find('form').attr('action', url);
            });

            $('.editBtn').on('click', function() {
                modal.find('input[name=name]').val($(this).data('name'));
                modal.find('input[name=price]').val($(this).data('price'));
                modal.find('input[name=binary_perc]').val($(this).data('binary_perc'));
                modal.find('input[name=daily_match]').val($(this).data('daily_match'));
                modal.find('input[name=referral_commission]').val($(this).data('referral_commission'));
                modal.find('input[name=tree_commission]').val($(this).data('tree_commission'));
                modal.find('input[name=stockiest_commission]').val(parseFloat($(this).data('stockiest'))
                    .toFixed(2));
                modal.find('input[name=bv]').val($(this).data('bv'));
                modal.find('input[name=pv]').val($(this).data('pv'));
                modal.find('form').attr('action', $(this).data('action'));
                modal.modal('show');
            });

        })(jQuery);
    </script>
@endpush
