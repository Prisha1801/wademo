<!--begin::Body-->
<div class="card-body py-10 px-5 bg-secondary">
    <h2 class="mb-9">
        {{ __('referrals.Referral_Program') }}
    </h2>

    <!--begin::Overview-->
    <div class="row mb-10">
        <!--begin::Col-->
        <div class="col-xl-12 mb-15 mb-xl-0 pe-5">
            <h4 class="mb-0">{{ __('referrals.How_to_use_Referral_Program') }}</h4>

            <p class="fs-6 fw-semibold text-gray-600 py-4 m-0">
                {!! __('referrals.How_to_use_Referral_Program_description') !!}
            </p>

            <a href="#" class="btn btn-light btn-active-light-primary fw-bold" data-bs-toggle="modal" data-bs-target="#kt_modal_scrollable_1">{{ __('referrals.Get_Started') }}</a>
        </div>        
        <!--end::Col-->
    </div>
    <!--end::Overview-->
   
    <div class="row">
        <!--begin::Col-->
        <div class="col">
            <div class="card card-dashed flex-center min-w-175px my-3 p-6 bg-secondary">
                <span class="fs-4 fw-semibold text-gray pb-1 px-2">{{__('referrals.Net_Earnings')}}</span>                    
                <span class="fs-lg-2tx fw-bold d-flex justify-content-center">
                    <span data-kt-countup="true" data-kt-countup-value="" class="counted text-gray" data-kt-initialized="1">$0</span>
                </span>
            </div>
        </div>
        <!--end::Col-->
    
        <!--begin::Col-->
        <div class="col">
            <div class="card card-dashed flex-center min-w-175px my-3 p-6 bg-secondary">
                <span class="fs-4 fw-semibold text-gray pb-1 px-2">{{__('referrals.Balance')}}</span>                    
                <span class="fs-lg-2tx fw-bold d-flex justify-content-center">
                    <span data-kt-countup="true" data-kt-countup-value="" class="counted text-gray" data-kt-initialized="1">$0</span>
                </span>
            </div>
        </div>
        <!--end::Col-->
    
        <!--begin::Col-->
        <div class="col ">
            <div class="card card-dashed flex-center min-w-175px my-3 p-6 bg-secondary">
                <span class="fs-4 fw-semibold text-gray pb-1 px-2">{{__('referrals.Monthly_Revenue')}}</span>                    
                <span class="fs-lg-2tx fw-bold d-flex justify-content-center">
                    <span data-kt-countup="true" data-kt-countup-value="" class="counted text-gray" data-kt-initialized="1">$0</span>
                </span>
            </div>
        </div>
        <!--end::Col-->
    
        <!--begin::Col-->
        <div class="col">
            <div class="card card-dashed flex-center min-w-175px my-3 p-6 bg-secondary">
                <span class="fs-4 fw-semibold text-gray pb-1 px-2">{{__('referrals.Monthly_Revenue')}}</span>                    
                <span class="fs-lg-2tx fw-bold text-gray d-flex justify-content-center">
                    <span data-kt-countup="true" data-kt-countup-value="" class="counted text-gray" data-kt-initialized="1">$0</span>
                </span>
            </div>
        </div>
        <!--end::Col-->
    </div>

     <!--begin::Info-->
     <p class="fs-5 fw-semibold text-gray-600 py-6">
        {{__('referrals.statics_desciption_long')}}
    </p>
    <!--end::Info-->

    <div class="notice d-flex bg-secondary rounded border-gray border border-dashed p-6">    
        <i class="ki-duotone ki-bank fs-2tx text-gray me-4"><span class="path1"></span><span class="path2"></span></i>
        
        <div id="withdraw_money_div" class="d-flex flex-stack flex-grow-1 flex-wrap flex-md-nowrap">
            <div class="mb-3 mb-md-0 fw-semibold">
                <h4 class="text-gray-900 fw-bold">{{__('referrals.withdraw_title_green_div')}}</h4>
                <div class="fs-6 text-gray-700 pe-7">
                    @php
                    $withdrawal_commission = $withdrawal_commission ?? 0;
                    $minimum_withdrawal_amount = $minimum_withdrawal_amount ?? 0;
                    @endphp
                    
                    {{__('referrals.withdraw_description_green_div', ['attr1' => Number::currency($withdrawal_commission), 'attr2' => Number::currency($minimum_withdrawal_amount)])}}</div>
            </div>
        
            <button 
                type="button" id="withdraw_money_btn"                 
                class="btn btn-light px-6 align-self-center text-nowrap"
                >
                {{__('referrals.Withdraw_money')}}
            </button>
        </div>
    </div>

    <div class="card bg-secondary" bis_skin_checked="1">
        <div class="card-header card-header-stretch" bis_skin_checked="1">
            <div class="card-title" bis_skin_checked="1">
                <h3>{{__('referrals.Withdraw_money_requests')}}</h3>
            </div>       
        </div>
        
        <div id="kt_withdraw_content" class="tab-content" >
            <div id="kt_withdraw_1" class="card-body p-0 tab-pane fade show active" role="tabpanel" bis_skin_checked="1" aria-labelledby="kt_referrals_tab_1">
                <div class="table-responsive" bis_skin_checked="1">
                    <!--begin::Table-->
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
                            <tr class="text-center">
                                <td colspan="7">{{__('referrals.not_withdraw')}}</td>
                            </tr>
                        </tbody>
                        <!--end::Tbody-->
                    </table>                    
                    <!--end::Table-->
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-5 mb-xl-10 bg-secondary" bis_skin_checked="1">
        <!--begin::Tab content-->
        <div id="kt_billing_payment_tab_content" class="card-body tab-content" bis_skin_checked="1">
            <!--begin::Tab panel-->
            <div id="kt_billing_creditcard" class="tab-pane fade show active" role="tabpanel" bis_skin_checked="1" aria-labelledby="kt_billing_creditcard_tab">
                <!--begin::Title-->
                <h3 class="mb-5">{{__('referrals.Accounts')}}</h3>
                <!--end::Title-->
    
                <!--begin::Row-->
                <div class="row gx-9 gy-6" bis_skin_checked="1">
                    <div class="col-xl-6" bis_skin_checked="1">
                        <div class="notice d-flex bg-secondary rounded border-secondary border border-dashed h-lg-100 p-6" bis_skin_checked="1">
                            <div class="d-flex flex-stack flex-grow-1 flex-wrap flex-md-nowrap" bis_skin_checked="1">
                                <div class="mb-3 mb-md-0 fw-semibold" bis_skin_checked="1">
                                        <h4 class="text-gray-900 fw-bold">{{__('referrals.Important_Note')}}</h4>
                    
                                        <div class="fs-6 text-gray-700 pe-7" bis_skin_checked="1">{!!__('referrals.Important_Note_description')!!}</div>
                                </div>
                                
                                <a href="#" id="add_new_account" class="btn btn-light px-6 align-self-center text-nowrap">{{__('referrals.add_account')}}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Tab panel-->
        </div>
        <!--end::Tab content-->
    </div>
</div>

<div class="modal fade" tabindex="-1" id="kt_modal_scrollable_1">
    <div class="modal-dialog modal-dialog-scrollable"> 
        <form id="referrals_suscribe_form" class="form" action="{{ route('referrals.joinreferralprogram') }}" method="POST">
        @csrf       
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('referrals.Get_Started') }}</h5>

                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal">
                        <i class="ki-duotone ki-cross fs-2x"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                    <!--end::Close-->
                </div>

                <div class="modal-body">                
                    <h5>¿Quieres ganar recompensas mientras ayudas a tus amigos?</h5>
                    <p>¡Únete a nuestro programa de referidos! Al recomendar nuestros productos o servicios a tus contactos, 
                        ambos obtendrán increíbles beneficios. ¡Es una oportunidad única para ganar juntos! No esperes más y empieza a compartir tu experiencia con nosotros. 
                        ¡Regístrate ahora y comienza a ganar!
                    </p>
                    <div class="form-check form-check-custom form-check-solid">                        
                            <input onclick="toggleTermsCondictions({{ auth()->user()->id }})" class="form-check-input me-3" name="checkbox_input" type="checkbox" id="check_termn_and_conditions" value="false" />
                        
                            <label class="form-check-label" for="kt_docs_formvalidation_checkbox_option_3">
                                <div class="fw-semibold text-gray-600">
                                    <a href="#" class="fw-semibold text-gray-800">Aceptar terminos y servicios.</a>
                                </div>
                            </label>                        
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="referrals_suscribe_submit" class="btn btn-primary" disabled>Unirse</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleTermsCondictions(id){
        if($('#check_termn_and_conditions').is(":checked")){
            $("#referrals_suscribe_submit").removeAttr("disabled");
        }else{
            $("#referrals_suscribe_submit").attr("disabled", true);
        }
    }
</script>