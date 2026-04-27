@extends($activeTemplate.'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-lg-12 ">
            <div class="card custom--card">
                <div class="card-body mt-4">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <form action="{{route('user.withdraw.submit')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                @if($withdraw->method->user_data)
                                @foreach($withdraw->method->user_data as $k => $v)
                                <div class="form-group">
                                    <label><strong>{{__($v->field_level)}} @if($v->validation == 'required') <span class="text-danger">*</span> @endif</strong></label>
                                    @if($v->type == "text")
                                        <input type="text" name="{{$k}}" class="form-control form--control" value="{{old($k)}}" placeholder="{{__($v->field_level)}}" @if($v->validation == "required") required @endif>
                                    @elseif($v->type == "textarea")
                                        <textarea name="{{$k}}"  class="form-control form--control"  placeholder="{{__($v->field_level)}}" rows="3" @if($v->validation == "required") required @endif>{{old($k)}}</textarea>
                                    @elseif($v->type == "file")
                                        <input type="file" name="{{$k}}" class="form-control form--control" @if($v->validation == "required") required @endif>
                                    @endif
                                    @if ($errors->has($k))
                                        <span class="text-danger">{{ __($errors->first($k)) }}</span>
                                    @endif
                                </div>
                                @endforeach
                                @endif
                                @if(auth()->user()->ts)
                                <div class="form-group">
                                    <label>@lang('Google Authenticator Code')</label>
                                    <input type="text" name="authenticator_code" class="form-control form--control" required>
                                </div>
                                @endif
                                <div class="form-group">
                                    <button type="submit" class="btn btn--base btn-block">@lang('Submit')</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

