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
                                    <th>@lang('Name')</th>
                                    <th>@lang('Total Staff')</th>
                                    <th>@lang('Status')</th>
                                    @if (checkPermission('10.2'))
                                        <th>@lang('Action')</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($roles as $role)
                                    <tr>
                                        <td>
                                            {{ $roles->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            {{ $role->name }}
                                        </td>
                                        <td>
                                            {{ $role->staffs_count }}
                                        </td>
                                        <td>
                                            @php
                                                echo $role->statusBadge;
                                            @endphp
                                        </td>
                                        @if (checkPermission('10.2'))
                                            <td>
                                                <a class="btn btn-outline--primary" href="{{ route('admin.role.create', $role->id) }}">
                                                    <i class="las la-pen"></i>
                                                    @lang('Edit')
                                                </a>
                                            </td>
                                        @endif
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
                @if ($roles->hasPages())
                    <div class="card-footer">
                        {{ $roles->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    @if (checkPermission('10.1'))
        <a class="btn btn-outline--primary h-45" href="{{ route('admin.role.create') }}">
            <i class="las la-plus"></i>@lang('Add New')
        </a>
    @endif
@endpush
