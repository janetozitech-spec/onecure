@extends('admin.layouts.app')
@tsknav('user')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--5 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('User')</th>
                                    <th>@lang('Unique Id')</th>
                                    <th>@lang('Contact Info')</th>
                                    <th>@lang('Country')</th>
                                    <th>@lang('Member Since')</th>
                                    <th>@lang('Balance')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr>
                                        <td data-label="@lang('User')">
                                            <span class="fw-bold">{{ $user->fullname }}</span>
                                            <br>
                                            <span class="small">
                                                <a
                                                    href="{{ route('admin.users.detail', $user->id) }}"><span>@</span>{{ $user->username }}</a>
                                            </span>
                                        </td>

                                        <td data-label="@lang('Unique Id')">
                                            {{ $user->unique_id }}
                                        </td>
                                        <td data-label="@lang('Contact Info')">
                                            {{ $user->email }}<br>+{{ $user->mobile }}
                                        </td>

                                        <td data-label="@lang('Country')">
                                            {{ $user->country_code }} <br> {{ @$user->address->country }}
                                        </td>

                                        <td data-label="@lang('Member Since')">
                                            {{ showDateTime($user->created_at) }} <br>
                                            {{ diffForHumans($user->created_at) }}
                                        </td>

                                        <td data-label="@lang('Balance')">
                                            <span class="fw-bold">
                                                {{ $general->cur_sym }}{{ showAmount($user->balance) }}
                                            </span>
                                        </td>

                                        <td data-label="@lang('Action')">
                                            @if ($user->stockiest)
                                                <button class="btn btn-sm makeStockiest btn-outline--danger"
                                                    data-url="{{ route('admin.user.makeStockiest', $user->id) }}"
                                                    data-code="{{ $user->stockiest_code }}"
                                                    data-stockiest="{{ $user->stockiest }}">
                                                    <i class="las la-user-times"></i> @lang('Remove Stockiest')
                                                </button>
                                            @else
                                                <button class="btn btn-sm makeStockiest btn-outline--success"
                                                    data-url="{{ route('admin.user.makeStockiest', $user->id) }}"
                                                    data-code="{{ $user->stockiest_code }}">
                                                    <i class="las la-user-check"></i>
                                                    @lang('Make Stockiest')
                                                </button>
                                            @endif
                                            @if (checkPermission('5.8'))
                                                <a href="{{ route('admin.users.detail', $user->id) }}"
                                                    class="btn btn-sm btn-outline--primary">
                                                    <i class="las la-desktop text--shadow"></i> @lang('Details')
                                                </a>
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
                @if ($users->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($users) }}
                    </div>
                @endif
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
                        <h6 class="message text-center"> @lang('Are you sure to change this stockiest ? ')</h6>

                        <div class="form-group">
                            <label class="fw-bold">@lang('Code')</label>
                            <div class="input-group">
                                <input class="form-control" name="stockiest_code" type="text" value="" required>
                                <button type="button" class="input-group-text generate">@lang('Generate')</button>
                            </div>
                        </div>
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
    <form action="{{ route('admin.users.search',$scope ??str_replace('admin.users.','',request()->route()->getName())) }}"
        method="GET" class="form-inline float-sm-right bg--white">
        <div class="input-group bg-white">
            <input type="text" name="search" class="form-control" placeholder="@lang('Username or email')"
                value="{{ $search ?? '' }}">
            <button type="submit" class="input-group-text bg--primary text-white"><i class="fa fa-search"></i></button>
        </div>
    </form>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            let confirmModal = $('#confirm_modal');

            $('.makeStockiest').on('click', function() {
                let url = $(this).data('url');
                let code = $(this).data('code');
                let stockiest = $(this).data('stockiest');
                if (stockiest) {
                    confirmModal.find('[name="stockiest_code"]').attr('readonly', true);
                    confirmModal.find('.message').text('Are you sure to remove the stockiest ?');
                } else {
                    confirmModal.find('[name="stockiest_code"]').attr('readonly', false);
                    confirmModal.find('.message').text('Are you sure to make the stockiest ?');
                }
                confirmModal.find('[name="stockiest_code"]').val(code);
                confirmModal.find('form').attr('action', url)
                confirmModal.modal('show');
            });

            $(".generate").on('click', function() {
                function makecode() {
                    var code = "";
                    var target = "0123456789";
                    for (var i = 0; i < 5; i++)
                        code += target.charAt(Math.floor(Math.random() * target.length));
                    return 'SC' + code;
                }
                $("[name=stockiest_code]").val(makecode())
            });

        })(jQuery);
    </script>
@endpush
