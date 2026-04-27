@extends($activeTemplate.'layouts.master')
@section('content')
    <div class="row justify-content-center mt-4 pb-4">
        <div class="col-md-12">
            @include($activeTemplate.'partials.report_nav')
            <div class="table-responsive--md">
                <table class="table custom--table">
                    <thead>
                        <tr>
                            <th>@lang('Sl')</th>
                            <th>@lang('BV')</th>
                            <th>@lang('Position')</th>
                            <th>@lang('Detail')</th>
                            <th>@lang('Date')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $key => $log)
                            <tr>
                                <td data-label="@lang('Sl')">{{$logs->firstItem()+$key}}</td>
                                <td data-label="@lang('BV')">{{showAmount($log->amount)}}</td>
                                <td data-label="@lang('Position')">
                                    <div>
                                    @if ($log->position == 1)
                                        <span class="badge badge--success">@lang('Left')</span>
                                    @else
                                        <span class="badge badge--info">@lang('Right')</span>
                                    @endif
                                    </div>

                                </td>
                                <td data-label="@lang('Detail')">{{$log->details}}</td>
                                <td data-label="@lang('Date')">{{$log->created_at != ''? date('d/m/y  g:i A',strtotime($log->created_at)): __('Not Assign')}}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $logs->links() }}
        </div>
    </div>
@endsection
