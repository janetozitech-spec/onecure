@extends($activeTemplate.'layouts.master')
@section('content')
        <div class="row justify-content-center mt-4 mb-4">
            <div class="col-md-12">
                <div class="card custom--card">
                    <form  action="{{route('ticket.store')}}"  method="post" enctype="multipart/form-data">
                        <div class="card-body">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="name">@lang('Name')</label>
                                    <input type="text" name="name" value="{{@$user->firstname . ' '.@$user->lastname}}" class="form-control form--control" placeholder="@lang('Enter your name')" readonly>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="email">@lang('Email address')</label>
                                    <input type="email"  name="email" value="{{@$user->email}}" class="form-control form--control" placeholder="@lang('Enter your email')" readonly>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="website">@lang('Subject')</label>
                                    <input type="text" name="subject" value="{{old('subject')}}" class="form-control form--control">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="priority">@lang('Priority')</label>
                                    <select name="priority" class="form-control form--control">
                                        <option value="3">@lang('High')</option>
                                        <option value="2">@lang('Medium')</option>
                                        <option value="1">@lang('Low')</option>
                                    </select>
                                </div>
                                <div class="col-12 form-group">
                                    <label for="inputMessage">@lang('Message')</label>
                                    <textarea name="message" id="inputMessage" rows="6" class="form-control form--control-textarea ">{{old('message')}}</textarea>
                                </div>
                            </div>
                            <div class="file-upload">
                                <div class="d-flex justify-content-between mb-3 align-items-center">
                                    <label for="inputAttachments">@lang('Attachments')</label>

                                    <button type="button" class="btn btn--base btn-sm addFile d-block">
                                        <i class="fa fa-plus"></i> @lang('Add More')
                                    </button>
                                </div>
                                <input type="file" name="attachments[]" id="inputAttachments" accept=".jpg, .jpeg, .png, .pdf, .doc, .docx" class="form--control form-control mb-2" />
                                <div id="fileUploadsContainer"></div>
                                <p class="ticket-attachments-message">
                                    @lang('Allowed File Extensions'): .@lang('jpg'), .@lang('jpeg'), .@lang('png'), .@lang('pdf'), .@lang('doc'), .@lang('docx')
                                </p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button class="btn btn--base btn-block" type="submit">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection


@push('script')
    <script>
        (function ($) {
            "use strict";
            $('.addFile').on('click',function(){
                $("#fileUploadsContainer").append(`
                    <div class="input-group my-3">
                        <input type="file" name="attachments[]" class="form-control form-control form--control" accept=".jpg, .jpeg, .png, .pdf, .doc, .docx" required />
                        <button class="btn btn--danger support-btn remove-btn"><i class="fas fa-times"></i></button>
                    </div>
                `)
            });
            $(document).on('click','.remove-btn',function(){
                $(this).closest('.input-group').remove();
            });
        })(jQuery);
    </script>
@endpush
