@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10">
                <div class="card-body">
                    <form action="{{ route('admin.board.bonus.store', $board->id) }}" method="post">
                        @csrf
                        <div class="row">
                            @php
                                if ($board->id == 1) {
                                    $bonus = 1;
                                } else {
                                    $bonus = $board->matrix;
                                }
                                
                                $col = $bonus;
                                if ($col == 2) {
                                    $col_md = 'col-md-6';
                                } elseif ($col == 3) {
                                    $col_md = 'col-md-4';
                                } elseif ($col == 1) {
                                    $col_md = 'col-md-12';
                                }
                            @endphp

                            @for ($i = 1; $i <= $bonus; $i++)
                                <div class="{{ $col_md }}">
                                    <div class="form-group">
                                        <label>
                                            @if ($col != 1)
                                                @lang('Level ') {{ $i }}
                                            @endif @lang('Bonus')
                                        </label>
                                        <div class="input-group mb-3">
                                            <input class="form-control" name="bonus[{{ $i }}]" type="number"
                                                value="{{ @$board->bonus[$i] }}" required>
                                            <span class="input-group-text">{{ $general->cur_text }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                        <div>
                            <button class="btn btn--primary h-45 w-100">@lang('Submit')</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('admin.board.index') }}" class="btn btn-outline--primary h-45 ">
        <i class="las la-undo"></i></i>@lang('Back')
    </a>
@endpush
