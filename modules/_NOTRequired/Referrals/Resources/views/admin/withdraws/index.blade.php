@extends('layouts.app', ['title' => __('referrals.referrals')])

@section('content')
    @include('referrals::admin.partials.check_style')  
    <div class="header  pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1 class="mb-3 mt--3">{{__('referrals.referrals')}} - {{__('referrals.withdraws_requests')}}</h1>
                <div class="row align-items-center pt-2">
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">
                    <div class="card-header border-0">
                        {{-- Menus --}}
                        @include('referrals::admin.partials.tabs')                        
                    </div>
                    <div class="card-body">
                        {{-- Account types table --}}
                        <br>
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h4 class="display-4 mb-0">💰 {{__('referrals.withdraws_requests')}}</h4>
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive">
                            <table class="table table-row-bordered align-middle gy-6">
                                <!--begin::Thead-->
                                <thead class="border-bottom border-gray-200 fs-6 fw-bold bg-lighten">
                                    <tr>
                                        <th class="min-w-125px">{{__('referrals.Account')}}</th>
                                        <th class="min-w-125px">{{__('referrals.Date')}}</th>
                                        <th class="min-w-125px">{{__('referrals.Amount_requested')}}</th>
                                        <th class="min-w-125px">{{__('referrals.Withdrawal_fee')}}</th>
                                        <th class="min-w-125px">{{__('referrals.Total_amount')}}</th>
                                        <th class="min-w-125px">{{__('referrals.Status')}}</th>                            
                                        <th class="min-w-125px">{{__('referrals.Actions')}}</th>
                                    </tr>
                                </thead>
                                <!--end::Thead-->
            
                                <!--begin::Tbody-->
                                <tbody class="fs-6 fw-semibold text-gray-600">
                                    @use('Modules\Referrals\Models\ReferralAccountTypes')
                                    @forelse ($referrals_withdraws as $referrals_withdraw)
                                        <tr>
                                            <td style="width: 1rem" class="text-center">
                                                @php
                                                    $account_type = ReferralAccountTypes::where('id', $referrals_withdraw->referralAccountsData->account_type_id)->first();
                                                @endphp
                                                <img style="max-width: 2.5rem;" src="{{ asset($account_type->logo) }}" 
                                                    data-bs-toggle="popover" data-bs-placement="top" 
                                                    data-bs-html="true" data-bs-trigger="hover focus"
                                                    title="<b>{{$account_type->name}}</b>" 
                                                    data-bs-content="{{$referrals_withdraw->referralAccountsData->bank_name !== null ? $referrals_withdraw->referralAccountsData->bank_name : '' }} {{$referrals_withdraw->referralAccountsData->bank_number !== null ? $referrals_withdraw->referralAccountsData->bank_number : '' }} {{$referrals_withdraw->referralAccountsData->email !== null ? $referrals_withdraw->referralAccountsData->email : '' }} {{$referrals_withdraw->referralAccountsData->name !== null ? $referrals_withdraw->referralAccountsData->name : '' }}" />
                                            </td> 
                                            <td class="ps-9">{{$referrals_withdraw->created_at->format('d-m-Y')}}</td>
                                            <td>{{ Number::currency($referrals_withdraw->withdraw_amount) }}</td> 
                                            <td>{{ Number::currency($referrals_withdraw->withdrawal_commission) }}</td> 
                                            <td>{{ Number::currency($referrals_withdraw->withdraw_amount_total) }}</td> 
                                            <td>{{$referrals_withdraw->status->name}}</td>
                                            <td>
                                                <a href="{{route('referrals_withdraws.edit', ['id' => $referrals_withdraw->id])}}" class="btn btn-sm btn-primary">Editar solicitud de retiro</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="text-center">
                                            <td>Aún no hay solicitudes de retiro de dinero!!</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <!--end::Tbody-->
                            </table>
                            {{ $referrals_withdraws->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
          console.log("Hello World!");
        })
        function toggleAccountType(route){
            const data = {
                _method: 'PUT',
                _token: $('meta[name="csrf-token"]').attr('content'),
                is_toggle_account_type: true
            }
            $.post(route, data, function(res) {
                console.log(res);
            })
        }
    </script>
@endsection
