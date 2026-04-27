@extends($activeTemplate . 'layouts.master')
@section('content')

    <div class="card custom--card mt-4 mb-4 p-0 m-0">
        <div class="card-body">

            <ul class="nav nav-tabs" id="myTab" role="tablist">
                @foreach ($boards as $board)
                    <li class="nav-item">
                        <a href="{{ route('user.board.stracture') }}?board={{ $board->id }}" class="nav-link {{ $board->id == request()->board ? 'active' : '' }}">{{ __(removeBoardWord($board->name)) }}</a>
                    </li>
                @endforeach
            </ul>

            @if (request()->board <= auth()->user()->board_id)
                @php
                    $loopNumber = 1;
                    $totalLoop = 0;
                @endphp

                @for ($i = 1; $i <= 4; $i++)
                    <div class="row text-center justify-content-center llll">
                        @for ($in = 1; $in <= $loopNumber; $in++)
                            <div class="w-{{ $loopNumber }}">
                                @php echo $boardStucture->showSingleUserinTree($tree[$boardStucture->getHands()[$totalLoop]], request()->board); @endphp
                            </div>
                            @php
                                $totalLoop++;
                            @endphp
                        @endfor
                    </div>
                    @php
                        $loopNumber = $loopNumber * 2;
                    @endphp
                @endfor
            @else
                <div class="text-center py-5">
                    <h4 class="card-title font-weight-normal text-white">@lang('You are not eligible for this board.')</h4>
                </div>
            @endif

        </div>
    </div>

@endsection

@push('style')
    <link href="{{ asset('assets/global/css/tree.css') }}" rel="stylesheet">
    <style>
        .user {
            display: block;
        }

        .user-name:hover {
            color: #33BDFF;
        }

        .nav-item a {
            border-radius: 0.25rem;
            color: white;
        }

        .nav-tabs {
            border-bottom: 1px solid #ffffff29;
            margin-bottom: 16px;
            padding-bottom: 16px;
            margin: -6px;
        }

        .nav-tabs .nav-link {
            border: 0 !important;
            background-color: #ffffff14 !important;
            color: #ddd;
            font-size: 14px;
        }

        .nav-tabs .nav-link:hover {
            background-color: #ffffff2f !important;
            color: #fff;
        }

        .nav-item {
            padding: 6px;
        }

        .nav-item:last-child {
            padding-right: 0;
        }

        .nav-tabs .nav-item.show .nav-link,
        .nav-tabs .nav-link.active {
            background-color: rgba(var(--r), var(--g), var(--b)) !important;
            color: var(--white) !important;
        }

        @media (max-width: 575px) {
            .nav-tabs {
                margin: -4px; 
            }
            .nav-tabs .nav-link {
                font-size: 12px;
                padding: 6px 8px;
            }

            .nav-item {
                padding: 4px;
                width: 50%;
            }

            .custom--card .card-body {
                padding: 24px 14px;
            }
        }
    </style>
@endpush
