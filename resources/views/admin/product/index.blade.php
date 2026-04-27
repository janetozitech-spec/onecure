@extends('admin.layouts.app')
@tsknav('product')
@section('panel')
    @php
        $imageData = fileManager()->product();
    @endphp
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('S.N.')</th>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Price')</th>
                                    <th>@lang('BV')</th>
                                    <th>@lang('Image')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td>
                                            {{ $loop->index + 1 }}
                                        </td>
                                        <td>
                                            {{ __($product->name) }}
                                        </td>
                                        <td>
                                            {{ showAmount($product->price) }} {{ $general->cur_text }}
                                        </td>
                                        <td>
                                            {{ getAmount($product->bv) }}
                                        </td>
                                        <td>
                                            <img src="{{ getImage($imageData->path . '/' . @$product->image, $imageData->size) }}"
                                                alt="image" class="product_image">

                                        </td>
                                        <td>
                                            @if ($product->status)
                                                <span class="badge badge--success">@lang('Active')</span>
                                            @else
                                                <span class="badge badge--danger">@lang('Inactive')</span>
                                            @endif

                                        </td>
                                        <td>
                                            @if ($product->status)
                                                <button class="btn btn-outline--danger statusChange"
                                                    data-url="{{ route('admin.product.status', $product->id) }}"> <i
                                                        class="fas fa-times-circle"></i> @lang('Inactive')</button>
                                            @else
                                                <button class="btn btn-outline--success statusChange"
                                                    data-url="{{ route('admin.product.status', $product->id) }}"><i
                                                        class="fas fa-check-circle"></i> @lang('Active')</button>
                                            @endif

                                            <a href="{{ route('admin.product.create', $product->id) }}"
                                                class="btn btn-outline--primary"> <i class="la la-pencil"></i>
                                                @lang('Edit')
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($products->hasPages())
                    <div class="card-footer">
                        {{ $products->links() }}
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
    @if (checkPermission('10.1'))
        <a class="btn btn-outline--primary h-45" href="{{ route('admin.product.create') }}">
            <i class="las la-plus"></i>@lang('Add New')
        </a>
    @endif
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            $('.statusChange').on('click', function() {
                let confirmModal = $('#confirm_modal');
                let id = $(this).data('id');
                let url = $(this).data('url');

                confirmModal.find('form').attr('action', url)
                confirmModal.modal('show');
            })

        })(jQuery);
    </script>
@endpush

@push('style')
    <style>
        .product_image {
            width: 100px;
            height: 100px;
        }
    </style>
@endpush
