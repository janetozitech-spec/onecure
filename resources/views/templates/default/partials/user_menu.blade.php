<nav class="dashboard__nav">
    <ul class="list list--column">
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.home') }}" href="{{ route('user.home') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-tachometer-alt"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Dashboard') </span>
            </a>
        </li>
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.plans') }}" href="{{ route('user.plans') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-list"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Plan Upgrade') </span>
            </a>
        </li>
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.product') }}" href="{{ route('user.product') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-tshirt"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Product') </span>
            </a>
        </li>
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.recharge') }}" href="{{ route('user.recharge') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-comments-dollar"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Recharge') </span>
            </a>
        </li>
        {{-- <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.deposit') }}" href="{{ route('user.deposit') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-money-check-alt"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Deposit') </span>
            </a>
        </li> --}}
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.withdraw') }}"
                href="{{ route('user.withdraw') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-wallet"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Withdraw') </span>
            </a>
        </li>
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.binary.tree') }}"
                href="{{ route('user.binary.tree') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-tree"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('My Tree') </span>
            </a>
        </li>
        {{-- <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.board.stracture') }}"
                href="{{ route('user.board.stracture') }}?board={{ auth()->user()->board_id }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-clipboard"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Board Structure') </span>
            </a>
        </li> --}}
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.dynamic-compression.stage') }}"
                href="{{ route('user.dynamic-compression') }}?board={{ auth()->user()->board_id }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-clipboard"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Board Structure') </span>
            </a>
        </li>
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.balance.transfer') }}"
                href="{{ route('user.balance.transfer') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-exchange-alt"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Transfer Balance') </span>
            </a>
        </li>
        {{-- <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.pin.transfer') }}"
                href="{{ route('user.pin.transfer') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-thumbtack"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Transfer PIN') </span>
            </a>
        </li> --}}
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.transactions') }}"
                href="{{ route('user.transactions') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-exchange-alt"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Transaction Log') </span>
            </a>
        </li>
        @php
            $user = auth()->user();
        @endphp
        @if ($user->stockiest)
            <li class="list__item">
                <a class="t-link dashboard__nav-link {{ menuActive('user.order.manage') }}"
                    href="{{ route('user.order.manage') }}">
                    <span class="dashboard__nav-icon me-3">
                        <i class="las la-shopping-basket"></i>
                    </span>
                    <span class="dashboard__nav-text"> @lang('Manage Orders') </span>
                </a>
            </li>
        @endif

        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive(['user.bv.log', 'user.referral.commission', 'user.binary.commission', 'user.pin.used', 'user.order.details']) }}"
                href="{{ route('user.transactions') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-chart-line"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Report') </span>
            </a>
        </li>

        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.binary.summery') }}"
                href="{{ route('user.binary.summery') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-users"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Binary Summery') </span>
            </a>
        </li>
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.referrals') }}"
                href="{{ route('user.referrals') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-link"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Referrals') </span>
            </a>
        </li>

        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('ticket') }}" href="{{ route('ticket') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-headset"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Support Ticket') </span>
            </a>
        </li>
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.twofactor') }}"
                href="{{ route('user.twofactor') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-shield-alt"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('2FA Security') </span>
            </a>
        </li>
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.profile.setting') }}"
                href="{{ route('user.profile.setting') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-user"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Profile') </span>
            </a>
        </li>
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.password.setting') }}"
                href="{{ route('user.password.setting') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-key"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Change Password') </span>
            </a>
        </li>
        <li class="list__item">
            <a class="t-link dashboard__nav-link {{ menuActive('user.logout') }}" href="{{ route('user.logout') }}">
                <span class="dashboard__nav-icon me-3">
                    <i class="las la-sign-out-alt"></i>
                </span>
                <span class="dashboard__nav-text"> @lang('Logout') </span>
            </a>
        </li>
    </ul>
</nav>
