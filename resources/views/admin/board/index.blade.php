@extends('admin.layouts.app')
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
                                    <th>@lang('Matrix')</th>
                                    <th>@lang('Board Bonus')</th>
                                    <th>@lang('Top User Award')</th>
                                    {{-- <th>@lang('Level')</th> --}}
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($boards as $board)
                                    <tr>
                                        <td>{{ $loop->index + 1 }} </td>
                                        <td>{{ __($board->name) }} </td>
                                        <td>2X{{ $board->matrix }}</td>
                                        <td>{{ $general->cur_sym }}{{ showAmount($board->board_bonus) }}</td>
                                        <td>
                                            @if ($board->award)
                                                <span class="badge badge--success">{{ $board->award }}</span>
                                            @else
                                                <span class="badge badge--danger">@lang('No Award')</span>
                                            @endif
                                        </td>
                                        {{-- <td><span class="badge badge--primary">{{ $board->level }}</span></td> --}}
                                        <td>
                                            @php
                                                echo $board->statusBadge;
                                            @endphp

                                        </td>
                                        <td>
                                            @if (checkPermission('3.2'))
                                                <button class="btn btn-sm btn-outline--primary editBoard me-1" data-board="{{ $board }}" data-url="{{ route('admin.board.create', $board->id) }}">
                                                    <i class="las la-pen"></i> @lang('Edit')
                                                </button>
                                            @endif
                                            @if (checkPermission('3.3'))
                                                @if ($board->id != 1)
                                                    <a class="btn btn-sm btn-outline--info me-1" href="{{ route('admin.board.bonus', $board->id) }}">
                                                        <i class="las la-hand-holding-usd"></i>
                                                        @lang('Bonus')
                                                    </a>
                                                @endif
                                            @endif
                                            @if (checkPermission('3.4'))
                                                @if ($board->status)
                                                    <button class="btn btn-sm btn-outline--danger statusChange" data-url="{{ route('admin.board.status', $board->id) }}"> <i class="fas fa-times-circle"></i> @lang('Inactive')</button>
                                                @else
                                                    <button class="btn btn-sm btn-outline--success statusChange" data-url="{{ route('admin.board.status', $board->id) }}"><i class="fas fa-check-circle"></i> @lang('Active')</button>
                                                @endif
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
                @if ($boards->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($boards) }}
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
                            <label> @lang('Name')</label>
                            <input class="form-control" name="name" type="text" required>
                        </div>
                        <div class="form-group">
                            <label> @lang('Matrix')</label>
                            <div class="input-group">
                                <span class="input-group-text">2X</span>
                                <input class="form-control" name="matrix" type="number" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label> @lang('Board Bonus')</label>
                            <input class="form-control" name="board_bonus" type="number" step="any" min="0" required>
                        </div>
                        <div class="form-group">
                            <label> @lang('Top User Award')</label>
                            <input class="form-control" name="award" type="text">
                        </div>
                        {{-- <div class="form-group">
                            <label> @lang('Level')</label>
                            <input class="form-control" name="level" type="number" required>
                        </div> --}}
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
    @if (checkPermission('3.1'))
        <button class="btn btn-outline--primary h-45 addBroad">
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

            $('.addBroad').on('click', function() {
                let title = `@lang('Add Board')`;
                let url = `{{ route('admin.board.create') }}`;
                modal.modal('show');
                modal.find('form')[0].reset();
                modal.find('.modal-title').text(title)
                modal.find('form').attr('action', url);
            });

            $('.editBoard').on('click', function() {

                let url = $(this).data('url');
                let board = $(this).data('board');
                let title = `@lang('Update Board')`;
                modal.find('.modal-title').text(title);
                modal.find('[name=name]').val(board.name);
                modal.find('[name=matrix]').val(board.matrix);
                modal.find('[name=board_bonus]').val(parseFloat(board.board_bonus).toFixed(2));
                // modal.find('[name=level]').val(board.level);
                modal.find('[name=award]').val(board.award);
                modal.find('form').attr('action', url)
                modal.modal('show');
            });

            $('.statusChange').on('click', function() {
                let id = $(this).data('id');
                let url = $(this).data('url');

                confirmModal.find('form').attr('action', url)
                confirmModal.modal('show');
            })
        })(jQuery);
    </script>
@endpush
