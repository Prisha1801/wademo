@extends('layouts.app', ['title' => __('referrals.referrals')]) 

@section('content')
@include('referrals::admin.partials.check_style') 
    <div class="header  pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1 class="mb-3 mt--3">{{__('referrals.referrals')}} - {{__('referrals.settings')}}</h1>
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
                        {{-- globals settings --}}
                        <br>
                        <h4 class="display-4 mb-0">{{__('referrals.global_settings')}}</h4>
                        <hr>
                        
                        <form action="{{ route('referrals_settings.store') }}" method="POST" >
                            @csrf
                            
                            <div id="form-group-minimum_withdrawal_amount" class="form-group focused">
                                <label class="fs-6 fw-semibold form-label mt-3 mr-3" for="minimum_withdrawal_amount">{{__('referrals.enable_reward_for_joining')}}</label>
                                <label class="switch">                                    
                                    <input type="hidden" id="enable_reward_for_joining" name="enable_reward_for_joining" value="{{$enable_reward_for_joining}}">
                                    <input type="checkbox" id="enable_reward_for_joining_check"
                                        {{$enable_reward_for_joining == 'true' ? 'checked' : ''}}>
                                    <span class="slider round"></span>
                                </label>                                 
                                @error('minimum_withdrawal_amount')
                                    <div style="color: red">{{ $message }}</div>
                                @enderror
                            </div>
                            <div id="form-group-minimum_withdrawal_amount" class="form-group focused">
                                <label class="fs-6 fw-semibold form-label mt-3" for="minimum_withdrawal_amount">{{__('referrals.minimum_withdrawal_amount')}}</label>
                                <div class="input-group">
                                    <input type="text" name="minimum_withdrawal_amount" id="minimum_withdrawal_amount" class="form-control form-control" placeholder="" value="{{$minimum_withdrawal_amount}}">
                                </div>
                                @error('minimum_withdrawal_amount')
                                    <div style="color: red">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- <div id="form-group-subscription_reward_amount" class="form-group focused">
                                <label class="fs-6 fw-semibold form-label mt-3" for="subscription_reward_amount">{{__('referrals.subscription_reward_amount')}}</label>
                                <div class="input-group">
                                    <input type="text" name="subscription_reward_amount" id="subscription_reward_amount" class="form-control form-control" placeholder="" value="{{$subscription_reward_amount}}">
                                </div>
                                @error('subscription_reward_amount')
                                    <div style="color: red">{{ $message }}</div>
                                @enderror
                            </div> --}}
                            <div id="form-group-commission_percentage" class="form-group focused">
                                <label class="fs-6 fw-semibold form-label mt-3" for="commission_percentage">{{__('referrals.commission_percentage')}}</label>
                                <div class="input-group">
                                    <input type="text" name="commission_percentage" id="commission_percentage" class="form-control form-control" placeholder="" value="{{$commission_percentage}}">
                                </div>
                                @error('commission_percentage')
                                    <div style="color: red">{{ $message }}</div>
                                @enderror
                            </div>
                            <div id="form-group-withdrawal_commission" class="form-group focused">
                                <label class="fs-6 fw-semibold form-label mt-3" for="withdrawal_commission">{{__('referrals.withdrawal_commission')}}</label>
                                <div class="input-group">
                                    <input type="text" name="withdrawal_commission" id="withdrawal_commission" class="form-control form-control" placeholder="" value="{{$withdrawal_commission}}">
                                </div>
                                @error('withdrawal_commission')
                                    <div style="color: red">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-success mt-4">{{__('SAVE')}}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script id="script{{strtotime("now")}}" language="JavaScript">
        window.addEventListener("DOMContentLoaded", (event) => {
            $('#enable_reward_for_joining_check').on('change', function() {
                if($('#enable_reward_for_joining').val() == 'true'){
                    $('#enable_reward_for_joining').val('false');
                }else{
                    $('#enable_reward_for_joining').val('true');
                }
            });
        });
    </script>

@endsection
