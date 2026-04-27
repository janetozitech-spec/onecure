<div class="user-info">
    @if($user)
        <div class="img-cont">
            <div class="img-sizer">
                <img 
                    src="{{ $user ? ($user->photo ? $user->photo : asset('assets/images/user_small.png')) : asset('assets/images/no-user.png') }}" 
                    alt="{{ ucfirst($user ? $user->username : 'No usereeettttt') }}" 
                />
            </div>
        </div>
        <div class="user-name">{{ ucfirst($user ? $user->username : 'No user') }}</div>
        
        @if($isMoreIcon == 'true')
            <div style="display: none;" id="spinner-{{ $user ? $user->username : 'no-user' }}" class="spinner-border text-secondary spinner-border-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <svg 
                id="load-more-arrow-{{ $user ? $user->username : 'no-user' }}"
                width="17" 
                height="17" 
                viewBox="0 0 17 17" 
                fill="none" 
                xmlns="http://www.w3.org/2000/svg"
                onclick='addTree(
                    `{{ $user ? $user->username : "no-user" }}`, 
                    `{{ $position }}`, 
                    `{{ $treePosition}}`, 
                    `{{ $isMoreIcon}}`,
                    `{{ $newPageLocationClase}}`,
                    1
                )'
            >
                <path 
                    fill-rule="evenodd" 
                    clip-rule="evenodd" 
                    d="M12.4733 0.292969H4.59832V7.57422L0.6604 7.57422L8.53582 16.8555L16.4112 7.57422L12.4733 7.57422V0.292969Z" 
                    fill="#00321C"
                ></path>
            </svg>
        @endif

        <div class="user-info-detail {{ $position }}">
            <div class="head-detail">
                <div class="img-cont">
                    <div class="img-sizer">
                        <img 
                            src="{{ ($user && $user->photo) ? $user->photo : asset('assets/images/user_small.png') }}" 
                            alt="{{ ucfirst($user ? $user->username : 'No usereeee') }}" 
                        />
                    </div>
                </div>
                <div><b>{{ ucfirst($user ? $user->username : 'No user') }}</b></div>
            </div>
            
            <div class="bottom">
                <div class="each-detail">
                    <div>Left Matching PV: </div>
                    <div class="grey-text"> {{ $user->userExtra ? number_format($user->userExtra->left_pv,2,".",",") : 0 }}</div>
                </div>
                <div class="each-detail">
                    <div>Right Matching PV:</div>
                    <div class="grey-text"> {{ $user->userExtra ? number_format($user->userExtra->right_pv,2,".",",") : 0 }}</div>
                </div>

                <div class="each-detail">
                    <div>Left Plan PV : </div>
                    <div class="grey-text"> {{ $user->userExtra ? number_format($user->userExtra->left_team_pv,2,".",",") : 0 }}</div>
                </div>
                <div class="each-detail">
                    <div>Right Plan PV :</div>
                    <div class="grey-text"> {{ $user->userExtra ? number_format($user->userExtra->right_team_pv,2,".",",") : 0 }}</div>
                </div>
                <div class="each-detail">
                    <div>Left Plan BV : </div>
                    <div class="grey-text"> {{ $user->userExtra ? number_format($user->userExtra->plan_left_team_bv,2,".",",") : 0 }}</div>
                </div>
                <div class="each-detail">
                    <div>Right Plan BV :</div>
                    <div class="grey-text"> {{ $user->userExtra ? number_format($user->userExtra->plan_right_team_bv,2,".",",") : 0 }}</div>
                </div>
                <div class="each-detail">
                    <div>Left Order BV : </div>
                    <div class="grey-text"> {{ $user->userExtra ? number_format($user->userExtra->left_team_bv,2,".",",") : 0 }}</div>
                </div>
                <div class="each-detail">
                    <div>Right Order BV :</div>
                    <div class="grey-text"> {{ $user->userExtra ? number_format($user->userExtra->right_team_bv,2,".",",") : 0 }}</div>
                </div>
                {{-- <div class="each-detail">
                    <div>Purchase BV :</div>
                    <div class="grey-text"> {{ $user->userExtra ? ($user->userExtra->order_bv) : 0 }}</div>
                </div> --}}
            </div>
        </div>

    @else
    <div class="no-user">
        <div class="bg-cont">
            <a href="{{route('user.binary.new-user',[$parent->username, $parentPosition]) }}" >
                <img src="{{ asset('assets/images/no-user.png') }}" alt="No user" />
            </a>
        </div>
    </div>
    @endif
   
</div>