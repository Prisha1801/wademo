@extends('general.index-client')    

@section('title')
    {{ __('referrals.referrals') }}
    <x-button-links />
@endsection

@section('content')
    @hasrole('owner')
        @include('referrals::partials.card_header_info')
    @endrole
@endsection

@section('js')
    @include('common.delete-script')
    @include('profile.components.scripts')
@endsection
