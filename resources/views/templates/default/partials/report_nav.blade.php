<div class="mb-2 text-end report-menu">
    <a href="{{ route('user.transactions') }}" class="btn btn--base btn-sm mb-2 {{ menuActive('user.transactions') }}">
        @lang('Transactions')
    </a>
    <a href="{{ route('user.pin.used') }}" class="btn btn--base btn-sm mb-2 {{ menuActive('user.pin.used') }}">
        @lang('Used Pin')
    </a>
    <a href="{{ route('user.bv.log') }}" class="btn btn--base btn-sm mb-2 {{ menuActive('user.bv.log') }}">
        @lang('BV Logs')
    </a>
    <a href="{{ route('user.referral.commission') }}" class="btn btn--base btn-sm mb-2 {{ menuActive('user.referral.commission') }}">
        @lang('Referral Commission')
    </a>
    <a href="{{ route('user.binary.commission') }}" class="btn btn--base btn-sm mb-2 {{ menuActive('user.binary.commission') }}">
        @lang('Binary Commission')
    </a>
    <a href="{{ route('user.order.details') }}" class="btn btn--base btn-sm mb-2 {{ menuActive('user.order.details') }}">
        @lang('Order History')
    </a>
    
</div>

@push('style')
    <style>
        .report-menu .btn.active{
            opacity: 0.6;
        }
    </style>
@endpush
