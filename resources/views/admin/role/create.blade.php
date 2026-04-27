@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.role.store', @$role->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Name')</label>
                                    <input class="form-control" name="name" type="text"
                                        value="{{ old('name', @$role->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Status')</label>
                                    <input name="status" data-width="100%" data-size="large" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-height="35"
                                        data-on="@lang('Active')" data-off="@lang('Inactive')" type="checkbox"
                                        {{ old('status', @$role->status) ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Super admin')</label>
                                    <input name="superadmin" data-width="100%" data-size="large" data-onstyle="-success"
                                        data-offstyle="-danger" data-toggle="toggle" data-height="35"
                                        data-on="@lang('Yes')" data-off="@lang('No')" type="checkbox"
                                        {{ old('superadmin', @$role->superadmin) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                        <div class="accessibility d-none">
                            <div class="border-line-area mt-4"> <strong class="border-line-title"> @lang('Accessibility')
                                </strong> </div>
                            <label class="fw-bold">
                                <input name="check_all" type="checkbox"> @lang('Select all')
                            </label>
                            <div class="row">
                                @foreach ($chunkedPermissions as $rolePermissions)
                                    <div class="col-lg-4">
                                        @foreach ($rolePermissions as $menu)
                                            <div class="access-wrapper">
                                                <label class="fw-bold">
                                                    <input class="access-wrapper-value" name="access[]" type="checkbox"
                                                        value="{{ @$menu->value }}"> {{ __(@$menu->title) }}
                                                </label>
                                                @foreach (@$menu->submenu ?? [] as $submenu)
                                                    <div class="submenu d-none">
                                                        <label class="submenu__label fw-bold">
                                                            <input class="submenu-value" name="access[]" type="checkbox"
                                                                value="{{ @$submenu->value }}"> {{ __(@$submenu->title) }}
                                                        </label>
                                                        @if (@$submenu->subsubmenu)
                                                            <div class="subsubmenu d-none">
                                                                @foreach ($submenu->subsubmenu ?? [] as $subsubmenu)
                                                                    <label class="subsubmenu__label fw-bold">
                                                                        <input class="subsubmenu-value" name="access[]"
                                                                            type="checkbox"
                                                                            value="{{ @$subsubmenu->value }}">
                                                                        {{ __(@$subsubmenu->title) }}
                                                                    </label>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach

                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <button class="btn btn-block btn--primary h-45 w-100" type="submit">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a class="btn btn-outline--primary" href="{{ route('admin.role.index') }}">
        <i class="las la-undo"></i>@lang('Back')
    </a>
@endpush
@push('style-lib')
    <link href="{{ asset('assets/admin/css/role.css') }}" rel="stylesheet">
@endpush


@push('script')
    <script>
        (function($) {
            "use strict";
            // old value start
            let oldValues = @json(@$role->permissions ?? []),
                checkBoxSelector = null;

            $.each(oldValues, function(i, v) {
                checkBoxSelector = `[value="${v}"]${checkBoxSelector ? `,${checkBoxSelector}`:''}`;
            });
            $(`${checkBoxSelector}`).prop('checked', true);
            $.each($('.access-wrapper-value'), function(i, e) {
                if ($(e).prop('checked')) {
                    $(e).closest('.access-wrapper').find('.submenu').removeClass('d-none');

                } else {
                    $(e).closest('.access-wrapper').find('.submenu').addClass('d-none');
                }
            });
            $.each($('.submenu-value'), function(i, e) {
                if ($(e).prop('checked')) {
                    $(e).closest('.submenu').find('.subsubmenu').removeClass('d-none');
                } else {
                    $(e).closest('.submenu').find('.subsubmenu').addClass('d-none');
                }
            });
            if ($('[name="access[]"]').filter(':not(:checked)').length > 0) {
                $('[name="check_all"]').prop('checked', false);

            } else {
                $('[name="check_all"]').prop('checked', true);
            }

            // old value end

            $('.access-wrapper-value').on('change', function() {
                if ($(this).prop('checked')) {
                    $(this).closest('.access-wrapper').find('.submenu').removeClass('d-none');
                    $(this).closest('.access-wrapper').find('.submenu-value').prop('checked', true);
                    $(this).closest('.access-wrapper').find('.submenu-value').change();

                } else {
                    $(this).closest('.access-wrapper').find('.submenu').addClass('d-none');
                    $(this).closest('.access-wrapper').find('.submenu-value').prop('checked', false);
                }
            });
            $('.submenu-value').on('change', function() {
                if ($(this).prop('checked')) {
                    $(this).closest('.submenu').find('.subsubmenu').removeClass('d-none');
                    $(this).closest('.submenu').find('.subsubmenu-value').prop('checked', true);
                } else {
                    $(this).closest('.submenu').find('.subsubmenu').addClass('d-none');
                    $(this).closest('.submenu').find('.subsubmenu-value').prop('checked', false);
                }
            });
            $('[name="superadmin"]').on('change', function() {
                if ($(this).prop('checked')) {
                    $('.accessibility').addClass('d-none');
                } else {
                    $('.accessibility').removeClass('d-none');
                }
            }).change();
            $('[name="check_all"]').on('change', function() {
                if ($(this).prop('checked')) {
                    $('[name="access[]"]').prop('checked', true);
                    $('[name="access[]"]').change();
                } else {
                    $('[name="access[]"]').prop('checked', false);
                    $('[name="access[]"]').change();
                }
            });
            $('[name="access[]"]').on('change', function() {
                if ($('[name="access[]"]').filter(':not(:checked)').length > 0) {
                    $('[name="check_all"]').prop('checked', false);

                } else {
                    $('[name="check_all"]').prop('checked', true);
                }
            });
        })(jQuery);
    </script>
@endpush
