@extends('admin.layouts.app')
@section('panel')
    @php
        $imageData = fileManager()->product();
    @endphp
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10">
                <form action="{{ route('admin.product.store', @$product->id) }}" enctype="multipart/form-data" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="image-upload admin-img-upload">
                                        <div class="thumb">
                                            <div class="avatar-preview">
                                                <div class="profilePicPreview"
                                                    style="background-image: url({{ getImage($imageData->path . '/' . @$product->image, $imageData->size) }})">
                                                    <button class="remove-image" type="button"><i
                                                            class="fa fa-times"></i></button>
                                                </div>
                                                <label class="upload-image" for="profilePicUpload1"><i
                                                        class="las la-camera"></i></label>
                                            </div>
                                            <input class="profilePicUpload" id="profilePicUpload1" name="image"
                                                type="file" accept=".png, .jpg, .jpeg">
                                            <small class="text-facebook mt-2">@lang('Supported files'): <b>@lang('jpeg'),
                                                    @lang('jpg').</b> @lang('Image will be resized into') {{ $imageData->size }} </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Name')</label>
                                            <input class="form-control" type="text" name="name"
                                                value="{{ old('name', @$product->name) }}" required>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Price')</label>
                                            <input class="form-control" step="any" type="number" name="price"
                                                value="{{ getAmount(old('price', @$product->price)) }}" required>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('BV')</label>
                                            <input class="form-control" step="any" type="number" name="bv"
                                                value="{{ getAmount(old('bv', @$product->bv)) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Stockiest Commission')</label>
                                            <div class="input-group">
                                                <input class="form-control" step="any" type="number"
                                                    name="stockiest_commission"
                                                    value="{{ getAmount(old('stockiest_commission', @$product->stockiest_commission)) }}"
                                                    required>
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>@lang('Descriptions')</label>
                                            <textarea name="description" class="form-control " rows="7">{{ old('description', @$product->description) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary w-100 h-45">@lang('Submit')</button>

                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
