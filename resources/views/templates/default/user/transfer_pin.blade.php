{{-- @extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-md-8">
            <div class="mb-2 text-end report-menu">
                <a href="{{ route('user.transferred.pin') }}"
                    class="btn btn--base btn-sm mb-2 {{ menuActive('user.transferred.pin') }}">
                    @lang('Transferred Recharge Pin')
                </a>
                <a href="{{ route('user.received.pin') }}"
                    class="btn btn--base btn-sm mb-2 {{ menuActive('user.received.pin') }}">
                    @lang('Received Recharge Pin')
                </a>
            </div>
            <div class="custom--card card">
                <div class="card-body">
                    <form action="" method="post">
                        @csrf
                        <div class="form-group">
                            <label>@lang('Username')</label>
                            <input type="text" name="username" class="form--control form-control" autocomplete="off"
                                required>
                        </div>
                        <div class="form-group">
                            <label>@lang('PIN Number')</label>
                            <input type="text" class="form--control form-control" name="pin_number" autocomplete="off"
                                required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn--base btn-block">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection --}}
