@extends($activeTemplate . 'layouts.master')
@section('content')

    <div class="card custom--card mt-4 mb-4">
        <div class="card-body">
            <h4 class="card-title font-weight-normal text-white">@lang('Join left')</h4>
            <form id="copyBoard">
                <div class="row align-items-center">
                    <div class="col-md-10 my-1">
                        <input value="{{ route('home') }}?reference={{ auth()->user()->username }}&position=left"
                            type="url" id="ref" class="form-control form--control" readonly>
                    </div>
                    <div class="col-md-2 my-1">
                        <button type="button" @click="copyBtnClick" data-copytarget="#ref" id="copybtn"
                            class="btn btn--base btn-block"> <i class="fa fa-copy"></i> @lang('Copy')</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body">
            <h4 class="card-title font-weight-normal text-white">@lang('Join right')</h4>
            <form id="copyBoard2">
                <div class="row align-items-center">
                    <div class="col-md-10 my-1">
                        <input value="{{ route('home') }}?reference={{ auth()->user()->username }}&position=right"
                            type="url" id="ref2" class="form-control form--control" readonly>
                    </div>
                    <div class="col-md-2 my-1">
                        <button type="button" @click="copyBtnClick" data-copytarget="#ref2" id="copybtn2"
                            class="btn btn--base btn-block"> <i class="fa fa-copy"></i> @lang('Copy')</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card custom--card mt-4 mb-4">
        <div class="card-body">
            @php
                $loopNumber = 1;
                $totalLoop = 0;
            @endphp
            @for ($i = 1; $i <= 4; $i++)
                <div class="row text-center justify-content-center llll">
                    @for ($in = 1; $in <= $loopNumber; $in++)
                        <div class="w-{{ $loopNumber }}">
                            @php echo $mlm->showSingleUserinTree($tree[$mlm->getHands()[$totalLoop]]); @endphp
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
        </div>
    </div>

    <div class="modal custom--modal fade user-details-modal-area" id="exampleModalCenter" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">@lang('User Details')</h5>
                    <button type="button" class="btn btn--danger" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="user-details-modal">
                        <div class="user-details-header ">
                            <div class="thumb"><img src="#" alt="*" class="tree_image"
                                    style="width: 100%; height: 100%;">
                            </div>
                            <div class="content">
                                <a class="user-name tree_url tree_name text--primary" href=""></a>
                                <span class="user-status tree_status"></span>
                                <span class="user-status tree_plan"></span>
                            </div>
                        </div>
                        <div class="user-details-body text-center">
                            <h6 class="my-3">@lang('Referred By') : <span class="tree_ref"></span></h6>
                            <table class="table table-bordered">
                                <tr>
                                    <th>&nbsp;</th>
                                    <th class="text-white">@lang('LEFT')</th>
                                    <th class="text-white">@lang('RIGHT')</th>
                                </tr>
                                <tr>
                                    <td>@lang('Current BV')</td>
                                    <td><span class="lbv"></span></td>
                                    <td><span class="rbv"></span></td>
                                </tr>
                                <tr>
                                    <td>@lang('Free Member')</td>
                                    <td><span class="lfree"></span></td>
                                    <td><span class="rfree"></span></td>
                                </tr>
                                <tr>
                                    <td>@lang('Paid Member')</td>
                                    <td><span class="lpaid"></span></td>
                                    <td><span class="rpaid"></span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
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
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            $('.subscribeBtn').on('click', function() {
                var modal = $('#subscribePlan');
                modal.find('input[name=plan_id]').val($(this).data('id'));
                modal.modal('show');
            })

            $('.showDetails').on('click', function() {
                var modal = $('#exampleModalCenter');
                $('.tree_name').text($(this).data('name'));
                $('.tree_url').attr({
                    "href": $(this).data('treeurl')
                });
                $('.tree_status').text($(this).data('status'));
                $('.tree_plan').text($(this).data('plan'));
                $('.tree_image').attr({
                    "src": $(this).data('image')
                });
                $('.user-details-header').removeClass('Paid');
                $('.user-details-header').removeClass('Free');
                $('.user-details-header').addClass($(this).data('status'));
                $('.tree_ref').text($(this).data('refby'));
                $('.lbv').text($(this).data('lbv'));
                $('.rbv').text($(this).data('rbv'));
                $('.lpaid').text($(this).data('lpaid'));
                $('.rpaid').text($(this).data('rpaid'));
                $('.lfree').text($(this).data('lfree'));
                $('.rfree').text($(this).data('rfree'));
                $('#exampleModalCenter').modal('show');
            });


            $('.refModal').on('click', function() {
                alert(123);
            })


            document.body.addEventListener('click', copy, true);

            function copy(e) {
                var
                    t = e.target,
                    c = t.dataset.copytarget,
                    inp = (c ? document.querySelector(c) : null);
                if (inp && inp.select) {
                    inp.select();
                    try {
                        document.execCommand('copy');
                        inp.blur();
                        notify('success', 'Referral link copied');
                    } catch (err) {
                        alert(`Please press Ctrl/Cmd+C to copy`);
                    }
                }
            }


        })(jQuery);
    </script>
@endpush
