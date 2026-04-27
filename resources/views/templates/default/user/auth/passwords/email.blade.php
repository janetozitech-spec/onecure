@extends($activeTemplate.'layouts.frontend')
@section('content')
<section class="section section--dark">
    <div class="container">
        <div class="row justify-content-center mt-4">
            <div class="col-md-6">
                <div class="card custom--card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('user.password.email') }}">
                            @csrf
                            <div class="form-group">
                                <label>@lang('Select One')</label>
                                <select class="form-control form--control" name="type">
                                    <option value="email">@lang('E-Mail Address')</option>
                                    <option value="username">@lang('Username')</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="my_value"></label>
                                <input type="text" class="form-control form--control @error('value') is-invalid @enderror" name="value" value="{{ old('value') }}" required autofocus="off">
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn--base btn-block">
                                    @lang('Submit')
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@push('script')
<script>

    (function($){
        "use strict";

        myVal();
        $('select[name=type]').on('change',function(){
            myVal();
        });
        function myVal(){
            $('.my_value').text($('select[name=type] :selected').text());
        }
    })(jQuery)
</script>
@endpush
