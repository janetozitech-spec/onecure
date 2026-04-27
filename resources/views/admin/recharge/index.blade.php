@extends('admin.layouts.app')
@tsknav('recharge')
@section('panel')
    <div class="row gy-4 justify-content-center">
        <div class="col-md-12">
            <div class="card b-radius--10 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Sl #')</th>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Used By')</th>
                                    <th>@lang('Status')</th>

                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recharges as $recharge)
                                    <tr>
                                        <td>{{ $loop->index + 1 }} </td>
                                        <td>{{ __($recharge->pin_no) }} </td>
                                        <td>{{ $general->cur_sym }}{{ showAmount($recharge->amount) }}</td>
                                        <td>
                                            @if (isset($recharge->used_date) && $recharge->used_by)
                                                <span class="d-block">{{ @$recharge->user->username }}</span>
                                                <span>@lang('Used date :') {{ showDateTime($recharge->used_date) }}</span>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            @if (!$recharge->status)
                                                <span class="badge badge--danger">@lang('Unused')</span>
                                            @else
                                                <span class="badge badge--success">@lang('Used')</span>
                                            @endif
                                        </td>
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
                @if ($recharges->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($recharges) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="modal fade" id="laramin_modal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button class="close" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label> @lang('Amount')</label>
                            <div class="input-group">
                                <input class="form-control" name="amount" type="number" required step=".1">
                                <span class="input-group-text">{{ $general->cur_text }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label> @lang('Total Number of Pin')</label>
                            <input class="form-control" name="number" type="text" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary w-100 h-45" id="editBtn" type="submit">@lang('Submit')</button>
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
        <form class="form-inline float-sm-right bg--white mb-2">
            <div class="input-group bg-white">
                <input type="text" name="search" class="form-control" placeholder="@lang('Enter Pin/ Used By')" value="{{ request()->search }}">
                <button type="submit" class="input-group-text bg--primary text-white"><i class="fa fa-search"></i></button>
            </div>
        </form>
        @if (checkPermission('4.1'))
        <button class="btn btn-outline--primary h-45 addPin" style="height: 45px">
            <i class="las la-plus"></i>@lang('Add New')
        </button>
        @endif
@endpush


@push('script')
    <script>
        (function($) {
            "use strict";
            let modal = $('#laramin_modal');
            let confirmModal = $('#confirm_modal');
            let bonusModal = $('#laramin_bonus');

            $('.addPin').on('click', function() {
                let title = `@lang('Create Pin')`;
                let url = `{{ route('admin.recharge.create') }}`;
                modal.modal('show');
                modal.find('form')[0].reset();
                modal.find('.modal-title').text(title)
                modal.find('form').attr('action', url);
            });
        })(jQuery);
    </script>
@endpush
