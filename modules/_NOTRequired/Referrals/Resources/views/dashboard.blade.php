@hasrole('owner')
    @section('dashboard_content2')
        @if ($referrals['data']['showBtnToAffiliate'])
            @include('referrals::partials.card_to_affiliate')
        @else
            @include('referrals::partials.dashboard_card_info_statics')
        @endif
    @endsection
@endhasrole
