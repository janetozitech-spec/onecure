@extends($activeTemplate.'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-md-8">
            <div class="custom--card card">
                <div class="card-body">
                    <form action="" method="post">
                        @csrf
                        <div class="form-group">
                            <label>@lang('Pin Number')</label>
                            <input type="text" name="pin_no" class="form--control form-control" autocomplete="off" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn--base btn-block">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

