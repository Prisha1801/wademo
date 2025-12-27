@extends('layouts.app', ['title' => __('referrals.referrals')]) 

@section('content')
    <div class="header  pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1 class="mb-3 mt--3">{{__('referrals.referrals')}}</h1>
                <div class="row align-items-center pt-2">
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">
                    <div class="card-body">
                        {{-- Menus --}}
                        @include('referrals::admin.partials.tabs')
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

