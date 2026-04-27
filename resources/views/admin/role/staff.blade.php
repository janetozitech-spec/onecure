@extends('admin.layouts.app')
@tsknav('role')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Sl')</th>
                                    <th>@lang('User Name')</th>
                                    <th>@lang('Email')</th>
                                    <th>@lang('Asign Role')</th>
                                    <th>@lang('Super Admin')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($staffs as $staff)
                                    <tr>
                                        <td>
                                            {{ $staffs->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            {{ $staff->username }}
                                        </td>
                                        <td>
                                            {{ $staff->email }}
                                        </td>
                                        <td>
                                            @if ($staff->role_id)
                                                <a class="badge badge--primary" href="{{ route('admin.role.create', $staff->role_id) }}">
                                                    {{ @$staff->role->name }}
                                                </a>
                                            @else
                                                <span class="badge badge--success">@lang('Super Admin')</span>
                                            @endif


                                        </td>
                                        <td>
                                            {{ roleName($staff->role_id) }}
                                        </td>
                                        <td>
                                            @if ($staff->id != 1)
                                                <button class="btn btn-sm btn-outline--primary editStaff" data-staff="{{ $staff }}"> <i class="las la-pen"></i>@lang('Edit')</button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($staffs->hasPages())
                    <div class="card-footer">
                        {{ $staffs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="modal fade" id="laramin_modal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Asign Role')</h5>
                    <button class="close" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">

                            <label> @lang('Name')</label>
                            <select name="role_id" class="form-control">
                                <option>@lang('Select Role')</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ __($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary w-100 h-45" id="editBtn" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="staffModal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button class="close" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>

                <form method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Name')</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Email')</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Username')</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Password')</label>
                            <input type="text" class="form-control" name="password">
                        </div>
                        <div class="form-group">
                            <label> @lang('Role')</label>
                            <select name="role_id" class="form-control" required>
                                <option>@lang('Select Role')</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ __($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary w-100 h-45" id="editBtn" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@if (auth('admin')->id() == 1)
    @push('breadcrumb-plugins')
        <button class="btn btn-outline--primary addStaff h-45">
            <i class="las la-plus"></i>@lang('Add New')
        </button>
    @endpush
@endif




@push('script')
    <script>
        (function($) {
            "use strict";
            // $('.asignRole').on('click', function() {
            //     let modal = $('#laramin_modal');
            //     let staff = $(this).data('staff');
            //     let url = $(this).data('url')
            //     modal.find('form').attr('action', url);
            //     $('[name=role_id]').val(staff.role_id)
            //     modal.modal('show');
            // });

            let modal = $('#staffModal');
            let action = `{{ route('admin.role.staff.save') }}`;

            $('.addStaff').on('click', function() {
                modal.find('.modal-title').text(`@lang('Add New Staff')`);


                modal.find('form').attr('action', action);
                modal.modal('show');
            });

            $('.editStaff').on('click', function() {
                modal.find('.modal-title').text(`@lang('Update Staff')`);
                let staff = $(this).data('staff');
                modal.find('[name=name]').val(staff.name);
                modal.find('[name=email]').val(staff.email);
                modal.find('[name=username]').val(staff.username);
                modal.find('[name=role_id]').val(staff.role_id);
                modal.find('form').attr('action', `${action}/${staff.id}`);
                modal.modal('show');
            });

            modal.on('hidden.bs.modal', function() {
                modal.find('form')[0].reset();
            });

        })(jQuery);
    </script>
@endpush
