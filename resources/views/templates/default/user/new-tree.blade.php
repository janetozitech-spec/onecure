@extends($activeTemplate . 'layouts.master')
@section('content')
    @php
        $policies = getContent('policy_pages.element', false, null, true);
    @endphp

    <div class="card custom--card mt-4 mb-4">
        <div class="card-body">
            <h4 class="card-title font-weight-normal text-white">@lang('Join left')</h4>
            <form id="copyBoard">
                <div class="row align-items-center">
                    <div class="col-md-10 my-1">
                        <input value="{{ route('home') }}?reference={{ auth()->user()->username }}&position=left" type="url" id="ref" class="form-control form--control" readonly>
                    </div>
                    <div class="col-md-2 my-1">
                        <button type="button" @click="copyBtnClick" data-copytarget="#ref" id="copybtn" class="btn btn--base btn-block"> <i class="fa fa-copy"></i> @lang('Copy')</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body">
            <h4 class="card-title font-weight-normal text-white">@lang('Join right')</h4>
            <form id="copyBoard2">
                <div class="row align-items-center">
                    <div class="col-md-10 my-1">
                        <input value="{{ route('home') }}?reference={{ auth()->user()->username }}&position=right" type="url" id="ref2" class="form-control form--control" readonly>
                    </div>
                    <div class="col-md-2 my-1">
                        <button type="button" @click="copyBtnClick" data-copytarget="#ref2" id="copybtn2" class="btn btn--base btn-block"> <i class="fa fa-copy"></i> @lang('Copy')</button>
                    </div>
                </div>
            </form>
        </div>

        

        <div class="box binary-section">
            <div class="binary-tree" id="binary-tree-full-container">
                <div class="each-tree">
                    <div class="each-user-level">
                        <div class="row">
                            <div class="col-12 each-user">
                                <div class="vert-line top-line d-none"></div>
                                <div class="vert-line left-line d-none"></div>
                                <div class="hor-line d-none"></div>
                                <x-binary-info :user="$binaryBuilder['root'] ?: ''" isMoreIcon="false" position="top" treePosition="''" />
                            </div>
                        </div>
                    </div>

                    <div class="each-user-level level-2">
                        <div class="row">
                            <div class="col-6 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootLeft']) ? $binaryBuilder['rootLeft']->username: 'no-user' }}">
                                <div class="vert-line top-line"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line"></div>
                                <x-binary-info :parent="$binaryBuilder['root']" parentPosition="left" :user="isset($binaryBuilder['rootLeft']) ? $binaryBuilder['rootLeft']: ''" isMoreIcon="true" position="top" newPageLocationClase="new-user-level-2" treePosition="left" />
                            </div>
                            <div class="col-6 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootRight']) ? $binaryBuilder['rootRight']->username: 'no-user' }}">
                                <div class="vert-line top-line"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line hor-left"></div>
                                <x-binary-info :parent="$binaryBuilder['root']" parentPosition="right" :user="isset($binaryBuilder['rootRight']) ? $binaryBuilder['rootRight']: ''" isMoreIcon="true" position="top" newPageLocationClase="new-user-level-2" treePosition="right" />
                            </div>
                        </div>
                    </div>

                    <div class="each-user-level level-3">
                        <div class="row">
                            <div class="col-3 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootLeftLeft']) ? $binaryBuilder['rootLeftLeft']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootLeft']))
                                <div class="vert-line top-line"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line"></div>
                                <x-binary-info :parent="$binaryBuilder['rootLeft']" parentPosition="left" :user="isset($binaryBuilder['rootLeftLeft']) ? $binaryBuilder['rootLeftLeft']: ''" isMoreIcon="true" position="''" newPageLocationClase="new-user-level-3" treePosition="left" />
                                @endif
                            </div>
                            <div class="col-3 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootLeftRight']) ? $binaryBuilder['rootLeftRight']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootLeft']))
                                <div class="vert-line top-line d-none"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line hor-left"></div>
                                <x-binary-info :parent="$binaryBuilder['rootLeft']" parentPosition="right" :user="isset($binaryBuilder['rootLeftRight']) ? $binaryBuilder['rootLeftRight'] : ''" isMoreIcon="true" position="''" newPageLocationClase="second-child-level-3" treePosition="left" />
                                @endif
                            </div>

                            <div class="col-3 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootRightLeft']) ? $binaryBuilder['rootRightLeft']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootRight']))
                                <div class="vert-line top-line"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line"></div>
                                <x-binary-info :parent="$binaryBuilder['rootRight']" parentPosition="left" :user="isset($binaryBuilder['rootRightLeft']) ? $binaryBuilder['rootRightLeft'] : ''" isMoreIcon="true" position="''" newPageLocationClase="second-child-level-3" treePosition="right" />
                                @endif
                            </div>
                            <div class="col-3 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootRightRight']) ? $binaryBuilder['rootRightRight']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootRight']))
                                <div class="vert-line top-line"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line hor-left"></div>
                                <x-binary-info :parent="$binaryBuilder['rootRight']" parentPosition="right" :user="isset($binaryBuilder['rootRightRight']) ? $binaryBuilder['rootRightRight'] : ''" isMoreIcon="true" position="''" newPageLocationClase="new-user-level-3" treePosition="right" />
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="each-user-level level-4">
                        <div class="row">
                            <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['leftLeftLeft']) ? $binaryBuilder['leftLeftLeft']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootLeftLeft']))
                                <div class="vert-line top-line"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line"></div>
                                <x-binary-info :parent="$binaryBuilder['rootLeftLeft']" parentPosition="left" :user="isset($binaryBuilder['leftLeftLeft']) ? $binaryBuilder['leftLeftLeft'] : ''" isMoreIcon="true" position="left-ward" newPageLocationClase="new-user-level-4" treePosition="left" />
                                @endif
                            </div>

                            <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['leftLeftRight']) ? $binaryBuilder['leftLeftRight']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootLeftLeft']))
                                <div class="vert-line top-line d-none"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line hor-left"></div>
                                <x-binary-info :parent="$binaryBuilder['rootLeftLeft']" parentPosition="right" :user="isset($binaryBuilder['leftLeftRight']) ? $binaryBuilder['leftLeftRight'] : ''" isMoreIcon="true" position="''" newPageLocationClase="second-child-level-4" treePosition="left" />
                                @endif
                            </div>

                            <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['leftRightLeft']) ? $binaryBuilder['leftRightLeft']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootLeftRight']))
                                <div class="vert-line top-line"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line"></div>
                                <x-binary-info :parent="$binaryBuilder['rootLeftRight']" parentPosition="left" :user="isset($binaryBuilder['leftRightLeft']) ? $binaryBuilder['leftRightLeft'] : ''" isMoreIcon="true" position="''" newPageLocationClase="third-child-level-4" treePosition="left" />
                                @endif
                            </div>

                            <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['leftRightRight']) ? $binaryBuilder['leftRightRight']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootLeftRight']))
                                <div class="vert-line top-line d-none"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line hor-left"></div>
                                <x-binary-info :parent="$binaryBuilder['rootLeftRight']" parentPosition="right" :user="isset($binaryBuilder['leftRightRight']) ? $binaryBuilder['leftRightRight'] : ''" isMoreIcon="true" position="''" newPageLocationClase="fourth-child-level-4" treePosition="left" />
                                @endif
                            </div>

                            <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['rightLeftLeft']) ? $binaryBuilder['rightLeftLeft']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootRightLeft']))
                                <div class="vert-line top-line"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line"></div>
                                <x-binary-info :parent="$binaryBuilder['rootRightLeft']" parentPosition="left" :user="isset($binaryBuilder['rightLeftLeft']) ? $binaryBuilder['rightLeftLeft']: ''" isMoreIcon="true" position="''" newPageLocationClase="fourth-child-level-4" treePosition="right" />
                                @endif
                            </div>
                            <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['rightLeftRight']) ? $binaryBuilder['rightLeftRight']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootRightLeft']))
                                <div class="vert-line top-line d-none"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line hor-left"></div>
                                <x-binary-info :parent="$binaryBuilder['rootRightLeft']" parentPosition="right" :user="isset($binaryBuilder['rightLeftRight']) ? $binaryBuilder['rightLeftRight'] : ''" isMoreIcon="true" position="''" newPageLocationClase="third-child-level-4" treePosition="right" />
                                @endif
                            </div>

                            <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['rightRightLeft']) ? $binaryBuilder['rightRightLeft']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootRightRight']))
                                <div class="vert-line top-line"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line"></div>
                                <x-binary-info :parent="$binaryBuilder['rootRightRight']" parentPosition="left"  :user="isset($binaryBuilder['rightRightLeft']) ? $binaryBuilder['rightRightLeft'] : ''" isMoreIcon="true" position="''" newPageLocationClase="second-child-level-4" treePosition="right" />
                                @endif
                            </div>
                            <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['rightRightRight']) ? $binaryBuilder['rightRightRight']->username: 'no-user' }}-1">
                                @if(isset($binaryBuilder['rootRightRight']))
                                <div class="vert-line top-line"></div>
                                <div class="vert-line left-line"></div>
                                <div class="hor-line hor-left"></div>
                                <x-binary-info :parent="$binaryBuilder['rootRightRight']" parentPosition="right" :user="isset($binaryBuilder['rightRightRight']) ? $binaryBuilder['rightRightRight'] : ''" position="left-ward" isMoreIcon="true" position="right-ward" newPageLocationClase="new-user-level-4" treePosition="right" />
                                @endif
                            </div>
                        </div>
                    </div>
                </div>





            </div>
        </div>
    </div>
   
<script>
    let binaryPage = 1;
    let openedTree = [];
    function addTree(username, position, treePosition, isMoreIcon, newPageLocationClase, page) {
        binaryPage = page;
        let tempContainer = [];
        let spinnerControl = document.getElementById("spinner-"+username);
        const loadmore = document.getElementById("load-more-arrow-"+username);
        if (spinnerControl) { spinnerControl.style.display = "block"; }
        if (loadmore) { loadmore.style.display = "none"; }
    
        const url = "{{ route('user.binary-branches') }}?username="+username+"&depth=3";
        fetch(url, {method: "GET", headers: { "Content-Type": "application/json" }})
        .then((response) => response.json())
        .then((data) => {
            for (let index = 0; index < openedTree.length; index++) {
                const row = openedTree[index];
                const newPageNum = row.page+1;
                if (page <= row.page) {
                    const custmHide = document.getElementById("custom-hide-user-"+row.username+'-'+row.page)
                    if(custmHide) { custmHide.classList.remove("hide-user"); }
                    const loadMoreIcon = document.getElementById("load-more-arrow-"+row.username);
                    if (loadMoreIcon) { loadMoreIcon.style.display = "block"; }
                    const binaryPage = document.getElementById("binary-page-"+newPageNum);
                    if (binaryPage) { binaryPage.remove(); }
                    // openedTree.splice(index);
                } else { tempContainer.push(row); }
            }
            openedTree = tempContainer;
            openedTree.push({ page : +binaryPage, username : username });
            const custmHide = document.getElementById("custom-hide-user-"+data.root.username+'-'+binaryPage)
            if(custmHide) { custmHide.classList.add("hide-user"); }
            // Create new tree
            const eachTreeHTML = fullTeam(data, newPageLocationClase, data.root.username);
            var container = document.getElementById('binary-tree-full-container');
                container.insertAdjacentHTML(
                'beforeend', eachTreeHTML
            );
            spinnerControl.style.display = "none";
            
            const binaryPageD = document.getElementById("new-tree-"+data.root.username);
            if (binaryPageD) {
                let newTree = document.getElementById(binaryPageD.parentElement.id);
                newTree.style.display = "block";
            }
    
            let horLine = document.getElementById(data.root.username+"-"+binaryPage);
            if (horLine) {
                if (treePosition == 'left') {
                    horLine.style.left = "unset";
                    horLine.style.right = "50%";
                }
                else {
                    horLine.style.right = "unset";
                    horLine.style.left = "50%";
                }
            }
        })
        .catch((error) => { console.log('error', error) });
    }
    
    function fullTeam(data, newPageLocationClase, username) {
        binaryPage++;
        const html = `<div class="each-tree new-tree" id="binary-page-`+binaryPage+`" style="display: block;">`+
            levelOne(data, newPageLocationClase)+
            levelTwo(data)+
            levelThree(data)+
            levelFour(data, username)+
        `</div>`;
    
        return html
    }
    
    function levelOne(data, newPageLocationClase) {
        return `<div class="each-user-level" id="new-tree-`+data.root.username+`">
            <div class="row">
                <div class="col-12 each-user `+newPageLocationClase+`">
                    <div class="vert-line top-line d-none"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line hor-left" id="`+data.root.username+`-`+binaryPage+`"></div>
                    <div class="user-info">
                        <i class="fa fa-arrow-up" style="font-size: 20px;" onclick="hideTree('`+data.root.username+`', `+binaryPage+`)"></i>
                        <div class="img-cont">
                            <div class="img-sizer">
                                <img src="`+photo(data.root.photo)+`" alt="`+data.root.username+`" />
                            </div>
                        </div>
                        <div class="user-name" style="margin-bottom: 20px;">
                        `+data.root.username+`
                        </div>
                        `+hoverInfo(data.root, '')+`
                    </div>
                </div>
            </div>
        </div>`;
    }
    
    function levelTwo(data) {
        return `<div class="each-user-level level-2">
            <div class="row">
                <div class="col-6 each-user" id="custom-hide-user-`+existName(data, 'rootLeft')+'-'+binaryPage+`">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line"></div>
                    `+binaryInfo(existData(data, 'root'), 'left', existData(data, 'rootLeft'), '', 'left', 'true', 'new-user-level-2')+`
                </div>
                
                <div class="col-6 each-user" id="custom-hide-user-`+existName(data, 'rootRight')+'-'+binaryPage+`">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line hor-left"></div>
                    `+binaryInfo(existData(data, 'root'), 'right', existData(data, 'rootRight'), '', 'right', 'true', 'new-user-level-2')+`
                </div>
            </div>
        </div>`;
    }
    
    function levelThree(data) {
        let html = `<div class="each-user-level level-3"><div class="row">`;
    
        if (data.rootLeft && data.rootLeft.username != undefined) {
            html = html+`<div class="col-3 each-user" id="custom-hide-user-`+existName(data, 'rootLeftLeft')+'-'+binaryPage+`">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line"></div>
                    `+binaryInfo(existData(data, 'rootLeft'), 'left', existData(data, 'rootLeftLeft'), 'right-ward', 'left', 'true', 'new-user-level-3')+`
                </div>
    
                <div class="col-3 each-user" id="custom-hide-user-`+existName(data, 'rootLeftRight')+'-'+binaryPage+`">
                    <div class="vert-line top-line d-none"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line hor-left"></div>
                    `+binaryInfo(existData(data, 'rootLeft'), 'right', existData(data, 'rootLeftRight'), '', 'left', 'true', 'second-child-level-3')+`
                </div>`
        }
        else {
            html = html+`<div class="col-3 each-user" id="custom-hide-user-`+binaryPage+`"></div>
            <div class="col-3 each-user" id="custom-hide-user-`+binaryPage+`"></div>`;
        }
    
        if (data.rootRight && data.rootRight.username != undefined) {
            html = html+`<div class="col-3 each-user" id="custom-hide-user-`+existName(data, 'rootRightLeft')+'-'+binaryPage+`">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line"></div>
                    `+binaryInfo(existData(data, 'rootRight'), 'left', existData(data, 'rootRightLeft'), '', 'right', 'true', 'second-child-level-3')+`
                </div>
    
                <div class="col-3 each-user" id="custom-hide-user-`+existName(data, 'rootRightRight')+'-'+binaryPage+`">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line hor-left"></div>
                    `+binaryInfo(existData(data, 'rootRight'), 'right', existData(data, 'rootRightRight'), 'left-ward', 'right', 'true', 'new-user-level-3')+`
                </div>`;
        }
        else {
            html = html+`<div class="col-3 each-user" id="custom-hide-user-`+binaryPage+`"></div>
            <div class="col-3 each-user" id="custom-hide-user-`+binaryPage+`"></div>`;
        }
    
        return html+'</div></div>'
    }
    
    function levelFour(data, username) {
        let htmlFour = `<div class="each-user-level level-4"><div class="row">`;
        if (data.rootLeftLeft && data.rootLeftLeft.username != undefined) {
            htmlFour = htmlFour+`<div class="col each-user" id="custom-hide-user-`+existName(data, 'leftLeftLeft')+'-'+binaryPage+`">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line"></div>
                    `+binaryInfo(existData(data, 'rootLeftLeft'), 'left', existData(data, 'leftLeftLeft'), 'right-ward', 'left', 'true', 'new-user-level-4')+`
                </div>
    
                <div class="col each-user" id="custom-hide-user-`+existName(data, 'leftLeftRight')+'-'+binaryPage+`">
                    <div class="vert-line top-line d-none"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line hor-left"></div>
                    `+binaryInfo(existData(data, 'rootLeftLeft'), 'right', existData(data, 'leftLeftRight'), '', 'left', 'true', 'second-child-level-4')+`
                </div>`;
        }
        else {
            htmlFour = htmlFour+`<div class="col each-user" id="custom-hide-user-`+binaryPage+`"></div>
            <div class="col each-user" id="custom-hide-user-`+binaryPage+`"></div>`;
        }
    
        if (data.rootLeftRight && data.rootLeftRight.username != undefined) {
            htmlFour = htmlFour+`<div class="col each-user" id="custom-hide-user-`+existName(data, 'leftRightLeft')+'-'+binaryPage+`">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line"></div>
                    `+binaryInfo(existData(data, 'rootLeftRight'), 'left', existData(data, 'leftRightLeft'), '', 'left', 'true', 'third-child-level-4')+`
                </div>
    
                <div class="col each-user" id="custom-hide-user-`+existName(data, 'leftRightRight')+'-'+binaryPage+`">
                    <div class="vert-line top-line d-none"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line hor-left"></div>
                    `+binaryInfo(existData(data, 'rootLeftRight'), 'right', existData(data, 'leftRightRight'), '', 'left', 'true', 'fourth-child-level-4')+`
                </div>`;
        }
        else {
            htmlFour = htmlFour+`<div class="col each-user" id="custom-hide-user-`+binaryPage+`"></div>
            <div class="col each-user" id="custom-hide-user-`+binaryPage+`"></div>`;
        }
    
        if (data.rootRightLeft && data.rootRightLeft.username != undefined) {
            htmlFour = htmlFour+`<div class="col each-user" id="custom-hide-user-`+existName(data, 'rightLeftLeft')+'-'+binaryPage+`">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line"></div>
                    `+binaryInfo(existData(data, 'rootRightLeft'), 'left', existData(data, 'rightLeftLeft'), '', 'right', 'true', 'fourth-child-level-4')+`
                </div>
    
                <div class="col each-user" id="custom-hide-user-`+existName(data, 'rightLeftRight')+'-'+binaryPage+`">
                    <div class="vert-line top-line d-none"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line hor-left"></div>
                    `+binaryInfo(existData(data, 'rootRightLeft'), 'right', existData(data, 'rightLeftRight'), '', 'right', 'true', 'third-child-level-4')+`
                </div>`;
        }
        else {
            htmlFour = htmlFour+`<div class="col each-user" id="custom-hide-user-`+binaryPage+`"></div>
            <div class="col each-user" id="custom-hide-user-`+binaryPage+`"></div>`;
        }
    
        if (data.rootRightRight && data.rootRightRight.username != undefined) {
            htmlFour = htmlFour+`<div class="col each-user" id="custom-hide-user-`+existName(data, 'rightRightLeft')+'-'+binaryPage+`">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line"></div>
                    `+binaryInfo(existData(data, 'rootRightRight'), 'left', existData(data, 'rightRightLeft'), '', 'right', 'true', 'second-child-level-4')+`
                </div>
    
                <div class="col each-user" id="custom-hide-user-`+existName(data, 'rightRightRight')+'-'+binaryPage+`">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line hor-left"></div>
                    `+binaryInfo(existData(data, 'rootRightRight'), 'right', existData(data, 'rightRightRight'), 'left-ward', 'right', 'true', 'new-user-level-4')+`
                </div>`;
        }
        else {
            htmlFour = htmlFour+`<div class="col each-user" id="custom-hide-user-`+binaryPage+`"></div>
            <div class="col each-user" id="custom-hide-user-`+binaryPage+`"></div>`;
        }
    
        return htmlFour = htmlFour+`</div></div>`;
    }
    
    function binaryInfo(parent, parentPosition, user, position, treePosition, isMoreIcon, newPageLocationClase) {
        console.log('binary info',user)
        if (user && user !='' && user.username != undefined) {
            return `<div class="user-info">
                <div class="img-cont">
                    <div class="img-sizer">
                        <img src="`+photo(user?.photo)+`" alt="`+user?.username+`" />
                    </div>
                </div>
                <div class="user-name">`+user?.username+`</div>
        
                <div style="display: none;" id="spinner-`+user?.username+`" class="spinner-border text-secondary spinner-border-sm" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <svg
                    id="load-more-arrow-`+user?.username+`"
                    width="17"
                    height="17"
                    viewBox="0 0 17 17"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    onclick="addTree(
                        '`+user.username+`', 
                        '`+position+`', 
                        '`+treePosition+`',
                        '`+isMoreIcon+`',
                        '`+newPageLocationClase+`',
                        '`+binaryPage+`'
                    )"
                >
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4733 0.292969H4.59832V7.57422L0.6604 7.57422L8.53582 16.8555L16.4112 7.57422L12.4733 7.57422V0.292969Z" fill="#00321C"></path>
                </svg>
                `+hoverInfo(user, position)+`        
            </div>`;
        }
        else {
            const newRoute = "{{ route('user.binary.new-user', ['HOLDER', 'HOLDER2']) }}";
            const url = newRoute.replace('HOLDER', parent.username).replace('HOLDER2', parentPosition);
            return `<div class="no-user">
                <div class="bg-cont">
                    <a href="`+url+`" target="_blank" rel="noopener noreferrer">
                        <img src="{{ asset('assets/images/no-user.png') }}" alt="No user" />
                    </a>
                </div>
            </div>`;
        }
    }
    
    function hoverInfo(user, position) {
        console.log('hoverinfo',user)
        return `<div class="user-info-detail `+position+`">
            <div class="head-detail">
                <div class="img-cont">
                    <div class="img-sizer">
                        <img src="`+photo(user?.photo)+`" alt="`+user?.username+`" />
                    </div>
                </div>
                <div><b>`+user?.username+`</b></div>
            </div>
            <div class="bottom">
                <div class="each-detail">
                    <div>Left Matching PV:</div>
                    <div class="grey-text"> `+formatNum(user?.user_extra?.left_pv)+`</div>
                </div>
                <div class="each-detail">
                    <div>Right Matching PV:</div>
                    <div class="grey-text"> `+formatNum(user?.user_extra?.right_pv)+`</div>
                </div>
                <div class="each-detail">
                    <div>Left Plan PV:</div>
                    <div class="grey-text"> `+formatNum(user?.user_extra?.left_team_pv)+`</div>
                </div>
                <div class="each-detail">
                    <div>Right Plan PV:</div>
                    <div class="grey-text"> `+formatNum(user?.user_extra?.right_team_pv)+`</div>
                </div>
                <div class="each-detail">
                    <div>Left Plan BV:</div>
                    <div class="grey-text"> `+formatNum(user?.user_extra?.plan_left_team_bv)+`</div>
                </div>
                <div class="each-detail">
                    <div>Right Plan BV:</div>
                    <div class="grey-text"> `+formatNum(user?.user_extra?.plan_right_team_bv)+`</div>
                </div>
                <div class="each-detail">
                    <div>Left Order BV:</div>
                    <div class="grey-text"> `+formatNum(user?.user_extra?.left_team_bv)+`</div>
                </div>
                <div class="each-detail">
                    <div>Right Order BV:</div>
                    <div class="grey-text"> `+formatNum(user?.user_extra?.right_team_bv)+`</div>
                </div>
             
               
            </div>
        </div>`;
    }
    
    function existData(data, key) {
        return (data && data[key]) ? data[key] : 'no-user';
    }
    
    function existName(data, key) {
        return (data && data[key]) ? data[key].username : 'no-user';
    }
    
    function hideTree(username, page, treePosition) {
        let tempContainer = [];
        for (let index = 0; index < openedTree.length; index++) {
            const row = openedTree[index];
            const newPageNum = row.page+1;
            if (page <= newPageNum) {
                const custmHide = document.getElementById("custom-hide-user-"+row.username+'-'+row.page)
                if(custmHide) { custmHide.classList.remove("hide-user"); }
                const loadMoreIcon = document.getElementById("load-more-arrow-"+row.username);
                if (loadMoreIcon) { loadMoreIcon.style.display = "block"; }
                const binaryPage = document.getElementById("binary-page-"+newPageNum);
                if (binaryPage) { binaryPage.remove(); }
                // openedTree.splice(index);
            } else { tempContainer.push(row); }
        }
        openedTree = tempContainer;
    }
    
    function formatNum(num) {
        return num ? Number(num).toFixed(1).replace(/\d(?=(\d{3})+\.)/g, '$&,') : 0;
    }
    
    function photo(photo) {
        return photo || "{{ asset('assets/images/user_small.png') }}";
    }
    
</script>
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";

           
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