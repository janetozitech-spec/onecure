@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="card custom--card mt-4 mb-4 p-0 m-0">
    <div class="card-body">

        <ul class="nav nav-tabs" id="myTab" role="tablist">
            @foreach ($matrixSettings as $matrixS)
            <li class="nav-item">
                <a href="{{ route('user.dynamic-compression.stage', $matrixS->name_slug) }}" class="nav-link {{ $matrixS->name == $stage->name ? 'active' : '' }}">{{ __(removeBoardWord($matrixS->name)) }}</a>
            </li>
            @endforeach
        </ul>
        {{-- Matrix tree here --}}
        <div style="margin-top: 40px">
            {{-- <h1 class="text-center">{{ $stage->name }}</h1> --}}
            <div class="box binary-section">
                @if(isset($binaryBuilder['root']))
                <div class="binary-tree" id="binary-tree-full-container">
                    <div class="each-tree">
                        <div class="each-user-level">
                            <div class="row">
                                <div class="col-12 each-user">
                                    <div class="vert-line top-line d-none"></div>
                                    <div class="vert-line left-line d-none"></div>
                                    <div class="hor-line d-none"></div>
                                    <x-dynamic-binary-info :user="$binaryBuilder['root'] ?: ''" isMoreIcon="false" position="top" treePosition="''" />
                                </div>
                            </div>
                        </div>

                        <div class="each-user-level level-2">
                            <div class="row">
                                <div class="col-6 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootLeft']) ? $binaryBuilder['rootLeft']->username: 'no-user' }}">
                                    <div class="vert-line top-line"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['rootLeft']) ? $binaryBuilder['rootLeft']: ''" isMoreIcon="false" position="top" newPageLocationClase="new-user-level-2" treePosition="left" />
                                </div>
                                <div class="col-6 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootRight']) ? $binaryBuilder['rootRight']->username: 'no-user' }}">
                                    <div class="vert-line top-line"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line hor-left"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['rootRight']) ? $binaryBuilder['rootRight']: ''" isMoreIcon="false" position="top" newPageLocationClase="new-user-level-2" treePosition="right" />
                                </div>
                            </div>
                        </div>

                        @if(isset($stage->matrix) && $stage->matrix > 1)
                        <div class="each-user-level level-3">
                            <div class="row">
                                <div class="col-3 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootLeftLeft']) ? $binaryBuilder['rootLeftLeft']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootLeft']))
                                    <div class="vert-line top-line"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['rootLeftLeft']) ? $binaryBuilder['rootLeftLeft']: ''" isMoreIcon="false" position="''" newPageLocationClase="new-user-level-3" treePosition="left" />
                                    @endif
                                </div>
                                <div class="col-3 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootLeftRight']) ? $binaryBuilder['rootLeftRight']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootLeft']))
                                    <div class="vert-line top-line d-none"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line hor-left"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['rootLeftRight']) ? $binaryBuilder['rootLeftRight'] : ''" isMoreIcon="false" position="''" newPageLocationClase="second-child-level-3" treePosition="left" />
                                    @endif
                                </div>

                                <div class="col-3 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootRightLeft']) ? $binaryBuilder['rootRightLeft']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootRight']))
                                    <div class="vert-line top-line"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['rootRightLeft']) ? $binaryBuilder['rootRightLeft'] : ''" isMoreIcon="false" position="''" newPageLocationClase="second-child-level-3" treePosition="right" />
                                    @endif
                                </div>
                                <div class="col-3 each-user" id="custom-hide-user-{{ isset($binaryBuilder['rootRightRight']) ? $binaryBuilder['rootRightRight']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootRight']))
                                    <div class="vert-line top-line"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line hor-left"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['rootRightRight']) ? $binaryBuilder['rootRightRight'] : ''" isMoreIcon="false" position="''" newPageLocationClase="new-user-level-3" treePosition="right" />
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif

                        @if (isset($stage->matrix) && $stage->matrix > 2)
                        <div class="each-user-level level-4">
                            <div class="row">
                                <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['leftLeftLeft']) ? $binaryBuilder['leftLeftLeft']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootLeftLeft']))
                                    <div class="vert-line top-line"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['leftLeftLeft']) ? $binaryBuilder['leftLeftLeft'] : ''" isMoreIcon="false" position="right-ward" newPageLocationClase="new-user-level-4" treePosition="left" />
                                    @endif
                                </div>

                                <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['leftLeftRight']) ? $binaryBuilder['leftLeftRight']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootLeftLeft']))
                                    <div class="vert-line top-line d-none"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line hor-left"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['leftLeftRight']) ? $binaryBuilder['leftLeftRight'] : ''" isMoreIcon="false" position="''" newPageLocationClase="second-child-level-4" treePosition="left" />
                                    @endif
                                </div>

                                <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['leftRightLeft']) ? $binaryBuilder['leftRightLeft']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootLeftRight']))
                                    <div class="vert-line top-line"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['leftRightLeft']) ? $binaryBuilder['leftRightLeft'] : ''" isMoreIcon="false" position="''" newPageLocationClase="third-child-level-4" treePosition="left" />
                                    @endif
                                </div>

                                <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['leftRightRight']) ? $binaryBuilder['leftRightRight']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootLeftRight']))
                                    <div class="vert-line top-line d-none"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line hor-left"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['leftRightRight']) ? $binaryBuilder['leftRightRight'] : ''" isMoreIcon="false" position="''" newPageLocationClase="fourth-child-level-4" treePosition="left" />
                                    @endif
                                </div>

                                <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['rightLeftLeft']) ? $binaryBuilder['rightLeftLeft']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootRightLeft']))
                                    <div class="vert-line top-line"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['rightLeftLeft']) ? $binaryBuilder['rightLeftLeft']: ''" isMoreIcon="false" position="''" newPageLocationClase="fourth-child-level-4" treePosition="right" />
                                    @endif
                                </div>
                                <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['rightLeftRight']) ? $binaryBuilder['rightLeftRight']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootRightLeft']))
                                    <div class="vert-line top-line d-none"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line hor-left"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['rightLeftRight']) ? $binaryBuilder['rightLeftRight'] : ''" isMoreIcon="false" position="''" newPageLocationClase="third-child-level-4" treePosition="right" />
                                    @endif
                                </div>

                                <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['rightRightLeft']) ? $binaryBuilder['rightRightLeft']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootRightRight']))
                                    <div class="vert-line top-line"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['rightRightLeft']) ? $binaryBuilder['rightRightLeft'] : ''" isMoreIcon="false" position="''" newPageLocationClase="second-child-level-4" treePosition="right" />
                                    @endif
                                </div>
                                <div class="col each-user" id="custom-hide-user-{{ isset($binaryBuilder['rightRightRight']) ? $binaryBuilder['rightRightRight']->username: 'no-user' }}-1">
                                    @if(isset($binaryBuilder['rootRightRight']))
                                    <div class="vert-line top-line"></div>
                                    <div class="vert-line left-line"></div>
                                    <div class="hor-line hor-left"></div>
                                    <x-dynamic-binary-info :user="isset($binaryBuilder['rightRightRight']) ? $binaryBuilder['rightRightRight'] : ''" position="left-ward" isMoreIcon="false" position="right-ward" newPageLocationClase="new-user-level-4" treePosition="right" />
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @else
                {{-- <h4 style="margin: auto; font-style: italic">{{ $stage->name }} stage is empty</h4> --}}
                <div class="text-center py-5">
                    <h4 class="card-title font-weight-normal text-white">@lang('You are not eligible for this board.')</h4>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

@endsection

<script>
    let binaryPage = 1;
    let openedTree = [];

    function addTree(username, position, treePosition, isMoreIcon, newPageLocationClase, page) {
        binaryPage = page;
        let tempContainer = [];
        let spinnerControl = document.getElementById("spinner-" + username);
        const loadmore = document.getElementById("load-more-arrow-" + username);
        if (spinnerControl) {
            spinnerControl.style.display = "block";
        }
        if (loadmore) {
            loadmore.style.display = "none";
        }

        const url = "{{ route('user.dynamic-compression.load-more') }}?username=" + 
                        username + "&depth=3" + "&slug=" + "{{ $stage->name_slug }}";
        fetch(url, {
                method: "GET",
                headers: {
                    "Content-Type": "application/json"
                }
            })
            .then((response) => response.json())
            .then((data) => {
                for (let index = 0; index < openedTree.length; index++) {
                    const row = openedTree[index];
                    const newPageNum = row.page + 1;
                    if (page <= row.page) {
                        const custmHide = document.getElementById("custom-hide-user-" + row.username + '-' + row
                            .page)
                        if (custmHide) {
                            custmHide.classList.remove("hide-user");
                        }
                        const loadMoreIcon = document.getElementById("load-more-arrow-" + row.username);
                        if (loadMoreIcon) {
                            loadMoreIcon.style.display = "block";
                        }
                        const binaryPage = document.getElementById("binary-page-" + newPageNum);
                        if (binaryPage) {
                            binaryPage.remove();
                        }
                        // openedTree.splice(index);
                    } else {
                        tempContainer.push(row);
                    }
                }
                openedTree = tempContainer;
                openedTree.push({
                    page: +binaryPage,
                    username: username
                });
                const custmHide = document.getElementById("custom-hide-user-" + data.root.username + '-' +
                    binaryPage)
                if (custmHide) {
                    custmHide.classList.add("hide-user");
                }
                // Create new tree
                const eachTreeHTML = fullTeam(data, newPageLocationClase, data.root.username);
                var container = document.getElementById('binary-tree-full-container');
                container.insertAdjacentHTML(
                    'beforeend', eachTreeHTML
                );
                spinnerControl.style.display = "none";

                const binaryPageD = document.getElementById("new-tree-" + data.root.username);
                if (binaryPageD) {
                    let newTree = document.getElementById(binaryPageD.parentElement.id);
                    newTree.style.display = "block";
                }

                let horLine = document.getElementById(data.root.username + "-" + binaryPage);
                if (horLine) {
                    if (treePosition == 'left') {
                        horLine.style.left = "unset";
                        horLine.style.right = "50%";
                    } else {
                        horLine.style.right = "unset";
                        horLine.style.left = "50%";
                    }
                }
            })
            .catch((error) => {
                console.log('error', error)
            });
    }

    function fullTeam(data, newPageLocationClase, username) {
        binaryPage++;
        const html = `<div class="each-tree new-tree" id="binary-page-` + binaryPage + `" style="display: block;">` +
            levelOne(data, newPageLocationClase) +
            levelTwo(data) +
            levelThree(data) +
            levelFour(data, username) +
            `</div>`;

        return html
    }

    function levelOne(data, newPageLocationClase) {
        return `<div class="each-user-level" id="new-tree-` + data.root.username + `">
            <div class="row">
                <div class="col-12 each-user ` + newPageLocationClase + `">
                    <div class="vert-line top-line d-none"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line hor-left" id="` + data.root.username + `-` + binaryPage + `"></div>
                    <div class="user-info">
                        <i class="fa fa-arrow-up" style="font-size: 20px;" onclick="hideTree('` + data.root.username +
                `', ` + binaryPage + `)"></i>
                        <div class="img-cont">
                            <div class="img-sizer">
                                <img src="` + photo(data.root.photo) + `" alt="` + data.root.username + `" />
                            </div>
                        </div>
                        <div class="user-name" style="margin-bottom: 20px;">
                        ` + data.root.username + `
                        </div>
                        ` + hoverInfo(data.root, '') + `
                    </div>
                </div>
            </div>
        </div>`;
    }

    function levelTwo(data) {
        return `<div class="each-user-level level-2">
            <div class="row">
                <div class="col-6 each-user" id="custom-hide-user-` + existName(data, 'rootLeft') + '-' + binaryPage + `">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line"></div>
                    ` + binaryInfo(existData(data, 'rootLeft'), '', 'left', 'true', 'new-user-level-2') + `
                </div>
                
                <div class="col-6 each-user" id="custom-hide-user-` + existName(data, 'rootRight') + '-' + binaryPage + `">
                    <div class="vert-line top-line"></div>
                    <div class="vert-line left-line"></div>
                    <div class="hor-line hor-left"></div>
                    ` + binaryInfo(existData(data, 'rootRight'), '', 'right', 'true', 'new-user-level-2') + `
                </div>
            </div>
        </div>`;
    }

    function levelThree(data) {
        let html = `<div class="each-user-level level-3"><div class="row">`;

        if (data.rootLeft && data.rootLeft.username != undefined) {
            html = html + `<div class="col-3 each-user" id="custom-hide-user-` + existName(data, 'rootLeftLeft') + '-' +
                binaryPage + `">
                <div class="vert-line top-line"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line"></div>
                ` + binaryInfo(existData(data, 'rootLeftLeft'), 'right-ward', 'left', 'true', 'new-user-level-3') + `
            </div>

            <div class="col-3 each-user" id="custom-hide-user-` + existName(data, 'rootLeftRight') + '-' +
                binaryPage + `">
                <div class="vert-line top-line d-none"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line hor-left"></div>
                ` + binaryInfo(existData(data, 'rootLeftRight'), '', 'left', 'true', 'second-child-level-3') + `
            </div>`
        } else {
            html = html + `<div class="col-3 each-user" id="custom-hide-user-` + binaryPage + `"></div>
        <div class="col-3 each-user" id="custom-hide-user-` + binaryPage + `"></div>`;
        }

        if (data.rootRight && data.rootRight.username != undefined) {
            html = html + `<div class="col-3 each-user" id="custom-hide-user-` + existName(data, 'rootRightLeft') +
                '-' + binaryPage + `">
                <div class="vert-line top-line"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line"></div>
                ` + binaryInfo(existData(data, 'rootRightLeft'), '', 'right', 'true', 'second-child-level-3') + `
            </div>

            <div class="col-3 each-user" id="custom-hide-user-` + existName(data, 'rootRightRight') + '-' +
                binaryPage + `">
                <div class="vert-line top-line"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line hor-left"></div>
                ` + binaryInfo(existData(data, 'rootRightRight'), 'left-ward', 'right', 'true',
                'new-user-level-3') + `
            </div>`;
        } else {
            html = html + `<div class="col-3 each-user" id="custom-hide-user-` + binaryPage + `"></div>
        <div class="col-3 each-user" id="custom-hide-user-` + binaryPage + `"></div>`;
        }

        return html + '</div></div>'
    }

    function levelFour(data, username) {
        let htmlFour = `<div class="each-user-level level-4"><div class="row">`;
        if (data.rootLeftLeft && data.rootLeftLeft.username != undefined) {
            htmlFour = htmlFour + `<div class="col each-user" id="custom-hide-user-` + existName(data, 'leftLeftLeft') +
                '-' + binaryPage + `">
                <div class="vert-line top-line"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line"></div>
                ` + binaryInfo(existData(data, 'leftLeftLeft'), 'right-ward', 'left', 'true', 'new-user-level-4') + `
            </div>

            <div class="col each-user" id="custom-hide-user-` + existName(data, 'leftLeftRight') + '-' +
                binaryPage + `">
                <div class="vert-line top-line d-none"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line hor-left"></div>
                ` + binaryInfo(existData(data, 'leftLeftRight'), '', 'left', 'true', 'second-child-level-4') + `
            </div>`;
        } else {
            htmlFour = htmlFour + `<div class="col each-user" id="custom-hide-user-` + binaryPage + `"></div>
        <div class="col each-user" id="custom-hide-user-` + binaryPage + `"></div>`;
        }

        if (data.rootLeftRight && data.rootLeftRight.username != undefined) {
            htmlFour = htmlFour + `<div class="col each-user" id="custom-hide-user-` + existName(data,
                'leftRightLeft') + '-' + binaryPage + `">
                <div class="vert-line top-line"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line"></div>
                ` + binaryInfo(existData(data, 'leftRightLeft'), '', 'left', 'true', 'third-child-level-4') + `
            </div>

            <div class="col each-user" id="custom-hide-user-` + existName(data, 'leftRightRight') + '-' +
                binaryPage + `">
                <div class="vert-line top-line d-none"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line hor-left"></div>
                ` + binaryInfo(existData(data, 'leftRightRight'), '', 'left', 'true', 'fourth-child-level-4') + `
            </div>`;
        } else {
            htmlFour = htmlFour + `<div class="col each-user" id="custom-hide-user-` + binaryPage + `"></div>
        <div class="col each-user" id="custom-hide-user-` + binaryPage + `"></div>`;
        }

        if (data.rootRightLeft && data.rootRightLeft.username != undefined) {
            htmlFour = htmlFour + `<div class="col each-user" id="custom-hide-user-` + existName(data,
                'rightLeftLeft') + '-' + binaryPage + `">
                <div class="vert-line top-line"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line"></div>
                ` + binaryInfo(existData(data, 'rightLeftLeft'), '', 'right', 'true', 'fourth-child-level-4') + `
            </div>

            <div class="col each-user" id="custom-hide-user-` + existName(data, 'rightLeftRight') + '-' +
                binaryPage + `">
                <div class="vert-line top-line d-none"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line hor-left"></div>
                ` + binaryInfo(existData(data, 'rightLeftRight'), '', 'right', 'true', 'third-child-level-4') + `
            </div>`;
        } else {
            htmlFour = htmlFour + `<div class="col each-user" id="custom-hide-user-` + binaryPage + `"></div>
        <div class="col each-user" id="custom-hide-user-` + binaryPage + `"></div>`;
        }

        if (data.rootRightRight && data.rootRightRight.username != undefined) {
            htmlFour = htmlFour + `<div class="col each-user" id="custom-hide-user-` + existName(data,
                'rightRightLeft') + '-' + binaryPage + `">
                <div class="vert-line top-line"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line"></div>
                ` + binaryInfo(existData(data, 'rightRightLeft'), '', 'right', 'true', 'second-child-level-4') + `
            </div>

            <div class="col each-user" id="custom-hide-user-` + existName(data, 'rightRightRight') + '-' +
                binaryPage + `">
                <div class="vert-line top-line"></div>
                <div class="vert-line left-line"></div>
                <div class="hor-line hor-left"></div>
                ` + binaryInfo(existData(data, 'rightRightRight'), 'left-ward', 'right', 'true',
                    'new-user-level-4') + `
            </div>`;
        } else {
            htmlFour = htmlFour + `<div class="col each-user" id="custom-hide-user-` + binaryPage + `"></div>
        <div class="col each-user" id="custom-hide-user-` + binaryPage + `"></div>`;
        }

        return htmlFour = htmlFour + `</div></div>`;
    }

    function binaryInfo(user, position, treePosition, isMoreIcon, newPageLocationClase) {
        if (user && user != '' && user.username != undefined) {
            return `<div class="user-info">
            <div class="img-cont">
                <div class="img-sizer">
                    <img src="` + photo(user?.photo) + `" alt="` + user?.username + `" />
                </div>
            </div>
            <div class="user-name">` + user?.username + `</div>
    
            <div style="display: none;" id="spinner-` + user?.username + `" class="spinner-border text-secondary spinner-border-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <svg
                id="load-more-arrow-` + user?.username + `"
                width="17"
                height="17"
                viewBox="0 0 17 17"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                onclick="addTree(
                    '` + user.username + `', 
                    '` + position + `', 
                    '` + treePosition + `',
                    '` + isMoreIcon + `',
                    '` + newPageLocationClase + `',
                    '` + binaryPage + `'
                )"
            >
                <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4733 0.292969H4.59832V7.57422L0.6604 7.57422L8.53582 16.8555L16.4112 7.57422L12.4733 7.57422V0.292969Z" fill="#00321C"></path>
            </svg>
            ` + hoverInfo(user, position) + `        
        </div>`;
        } else {
            return `<div class="no-user">
            <div class="bg-cont">
                <img src="{{ asset('images/no-user.png') }}" alt="No user" />
            </div>
        </div>`;
        }
    }

    function hoverInfo(user, position) {
        return `<div class="user-info-detail ` + position + `">
            <div class="head-detail">
                <div class="img-cont">
                    <div class="img-sizer">
                        <img src="` + photo(user?.photo) + `" alt="` + user?.username + `" />
                    </div>
                </div>
                <div><b>` + user?.username + `</b></div>
                <div>Rank - ` + user?.rank + `</div>
            </div>
            <div class="bottom">
                <div class="each-detail">
                    <div>Left Pairing Points :</div>
                    <div class="grey-text"> ` + formatNum(user?.binary_wallet?.left_bv) + `</div>
                </div>
                <div class="each-detail">
                    <div>Right Pairing Points :</div>
                    <div class="grey-text"> ` + formatNum(user?.binary_wallet?.right_bv) + `</div>
                </div>
                <div class="each-detail">
                    <div>Left Team BV :</div>
                    <div class="grey-text"> ` + formatNum(user?.binary_wallet?.left_team_bv) + `</div>
                </div>
                <div class="each-detail">
                    <div>Right Team BV :</div>
                    <div class="grey-text"> ` + formatNum(user?.binary_wallet?.right_team_bv) + `</div>
                </div>
                <div class="each-detail">
                    <div>Total Order BV :</div>
                    <div class="grey-text"> ` + formatNum(user?.binary_wallet?.order_bv) + `</div>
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
            const newPageNum = row.page + 1;
            if (page <= newPageNum) {
                const custmHide = document.getElementById("custom-hide-user-" + row.username + '-' + row.page)
                if (custmHide) {
                    custmHide.classList.remove("hide-user");
                }
                const loadMoreIcon = document.getElementById("load-more-arrow-" + row.username);
                if (loadMoreIcon) {
                    loadMoreIcon.style.display = "block";
                }
                const binaryPage = document.getElementById("binary-page-" + newPageNum);
                if (binaryPage) {
                    binaryPage.remove();
                }
                // openedTree.splice(index);
            } else {
                tempContainer.push(row);
            }
        }
        openedTree = tempContainer;
    }

    function formatNum(num) {
        return num ? Number(num).toFixed(1).replace(/\d(?=(\d{3})+\.)/g, '$&,') : 0;
    }

    function photo(photo) {
        return photo || "{{ asset('images/vector.png') }}";
    }
</script>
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
