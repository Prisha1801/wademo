<div class="container-fluid px-4">
    <div class="card mb-6">
        @include('profile.components.card-header')
    </div>
    
    <div class="card mb-5 mb-xl-10">
        @if($isUserAffiliate)
            @include('referrals::partials.card_header_affiliate_info')
        @else    
            @include('referrals::partials.card_header_not_affiliate_info')
        @endif
    </div>
    
</div>