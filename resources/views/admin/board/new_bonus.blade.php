@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-md-12">
        <div class="card b-radius--10">
            <div class="card-body">
                <form action="{{ route('admin.board.bonus.store', $board->id) }}" method="post">
                    @csrf
                    <div class="row">                      

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>                                   
                                    @lang('Level Bonus')
                                </label> <br>
                                <span for="">Use Vertical pipe <code>|</code> to seperate the level you want to reward</span>
                                <div class="input-group mb-3">
                                    <input class="form-control" name="bonus" type="text" value="{{ @$board->level_bonus }}" required>
                                    <span class="input-group-text">{{ $general->cur_text }}</span>
                                </div>
                            </div>
                                <button class="btn btn--primary h-45 w-50">@lang('Submit')</button>
                        </div>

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
