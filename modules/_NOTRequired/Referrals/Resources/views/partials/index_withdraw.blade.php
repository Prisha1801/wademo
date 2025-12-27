 <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-6 mb-5 mb-xl-10">    
    <i class="ki-duotone ki-bank fs-2tx text-primary me-4"><span class="path1"></span><span class="path2"></span></i>
    
    <div id="withdraw_money_div" class="d-flex flex-stack flex-grow-1 flex-wrap flex-md-nowrap">
        <div class="mb-3 mb-md-0 fw-semibold">
            <h4 class="text-gray-900 fw-bold">{{__('referrals.withdraw_title_green_div')}}</h4>
            <div class="fs-6 text-gray-700 pe-7">
                @php
                    $withdrawal_commission = $withdrawal_commission ?? 0;
                    $minimum_withdrawal_amount = $minimum_withdrawal_amount ?? 0;
                    @endphp
                
                {{__('referrals.withdraw_description_green_div', ['attr1' => Number::currency($withdrawal_commission), 'attr2' => Number::currency($minimum_withdrawal_amount)])}}
            </div>
        </div>
    
        <button 
            type="button" id="withdraw_money_btn" 
            data-withdraw-enable="{{ $withdraw_enable }}" data-msj="{{ $withdraw_msj }}" 
            class="btn btn-primary px-6 align-self-center text-nowrap {{ $withdraw_enable }}"
            >
            {{__('referrals.Withdraw_money')}}
        </button>
    </div>
</div>

<div class="card" bis_skin_checked="1">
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
                    <thead class="border-bottom border-gray-200 fs-6 fw-bold bg-lighten text-center">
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
                    <tbody class="fs-6 fw-semibold text-gray-600 text-center">
                        @use('Modules\Referrals\Models\ReferralAccountTypes')
                        @forelse ($referrals_withdraws as $referrals_withdraw)
                            <tr>
                                <td style="width: 1rem" class="text-center">
                                    @php
                                        $account_type = ReferralAccountTypes::where('id', $referrals_withdraw->referralAccountsData->account_type_id)->first();
                                    @endphp
                                    <img style="max-width: 2.5rem;"
                                        src="{{ asset($account_type->logo) }}" 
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
                                    <button onclick="getShowWitdraw('{{ route('referrals_withdraws.show',[ 'id' => $referrals_withdraw->id]) }}')" class="btn btn-primary px-6 align-self-center text-nowrap">
                                        {{__('referrals.show_detail')}}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr class="text-center">
                                <td colspan="7">{{__('referrals.not_withdraw')}}</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <!--end::Tbody-->
                </table>
                {{--  --}}
                <!--end::Table-->
                {{ $referrals_withdraws->links() }}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_create_balance_form" tabindex="-1" bis_skin_checked="1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px" bis_skin_checked="1">
        <div class="modal-content" bis_skin_checked="1">
            <div class="modal-header" bis_skin_checked="1">
                <h2 id="title_modal_account">{{__('referrals.Create_withdrawal_request')}}</h2>

                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal" bis_skin_checked="1">
                <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>                </div>
            </div>

            <div class="modal-body scroll-y mx-5" bis_skin_checked="1">
                {{-- modal_create_form --}}
                <form id="create_balance_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" action="{{ route('referrals_accounts_balances.store') }}" method="POST">
                    @csrf

                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container" bis_skin_checked="1">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span class="required">{{__('referrals.Account')}}</span>
                            <span class="ms-1" data-bs-toggle="tooltip" aria-label="Specify a card holder's name" data-bs-original-title="Specify a card holder's name" data-kt-initialized="1">                            
                        </label>
                    
                        <select id="accounts_data_id" name="accounts_data_id" class="form-select form-select-solid">
                            <option value="">--{{__('referrals.Please_choose_an_account')}}--</option>
                            @foreach ($accounts as $account)
                                <option value="{{$account->id}}"><strong>{{ $account->referralAccountType->name }}</strong> - {{$account->bank_name !== null ? $account->bank_name : '' }} {{$account->bank_number !== null ? $account->bank_number : '' }} {{$account->email !== null ? $account->email : '' }} {{$account->name !== null ? $account->name : '' }}</option>
                            @endforeach                            
                        </select>
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" bis_skin_checked="1"></div>
                    </div>
                    <div id="amount_div" class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container" bis_skin_checked="1">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span class="required">{{__('referrals.Amount')}}</span>
                        </label>
                    
                        <input type="number" min="{{ $minimum_withdrawal_amount }}" max="{{ $max_withdrawal_amount }}" step="1" class="form-control form-control-solid" placeholder="{{__('referrals.please_enter_the_amount_to_withdraw')}}" name="amount" id="amount">
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" bis_skin_checked="1"></div>
                    </div>
                    <div>
                        <p>{{__('referrals.Minimum_withdrawal_amount')}} <span class="text-primary">{{ Number::currency($minimum_withdrawal_amount) }}</span></p>
                        <p>{{__('referrals.Maximum_withdrawal_amount')}} <span class="text-primary">{{ Number::currency($max_withdrawal_amount) }}</span></p>
                    </div>
                    <hr>
                    <div id="amount_table_witdraw_info" style="visibility: hidden">
                        <table class="table table-row-bordered align-middle gy-6">
                            <tbody class="fs-6 fw-semibold text-gray-600">
                                <tr>
                                    <td class="pt-0">{{__('referrals.Amount')}}</td>
                                    <td class="pt-0 text-gray-700 text-end">$<span id="amount_subtotal"></span></td>
                                </tr>
                                <tr>
                                    <td class="pt-0">{{__('referrals.withdrawal_commission')}}: </td>
                                    <td class="pt-0 text-danger text-end">- <span id="withdrawal_commission_span">{{ Number::currency($withdrawal_commission) }}</span></td>
                                </tr>
                                <tr>
                                    <td class="pt-0">{{__('referrals.Amount_to_receive')}} </td>
                                    <td class="pt-0 text-primary text-end">$<span id="amount_total"></span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center pt-15" bis_skin_checked="1">
                        <button type="reset" id="create_balance_form_cancel" class="btn btn-light me-3" data-bs-dismiss="modal">
                            {{__('referrals.Discard')}} 
                        </button>

                        <button type="submit" id="create_balance_form_submit" class="btn btn-primary">
                            <span class="indicator-label">
                                {{__('referrals.Submit')}} 
                            </span>
                            <span class="indicator-progress">
                                {{__('referrals.please_wait')}} <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_show_account_data" style="display: none;">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content" id="modal-content-account-data">
        </div>
    </div>
</div>

<script id="script{{strtotime("now")}}" language="JavaScript">
    window.addEventListener("DOMContentLoaded", (event) => {    

        $('#status_id').on('change', function() {
            //status complete
            if(this.value == 3){
                $('#form-group-voucher_of_payment').css('display', 'block'); 
            }else{
                $('#form-group-voucher_of_payment').css('display', 'none'); 
            }
            
        }); 

        
        var selectedValue = ;
        
        //USA
        if(selectedValue == 2){
            $('#name_label').html('Name in account');
            $('#bank_name_label').html('Bank name');
            $('#bank_number_label').html('Account Number');
            $('#routing_number_label').html('Rauting Number');
        }
        //Dominicana
        if(selectedValue == 3){
            $('#name_label').html('Nombre completo');
            $('#dni_label').html('Cédula o RNC');
            $('#bank_name_label').html('Banco');
            $('#bank_number_label').html('Número de cuenta');
        }
    });
</script>

<script id="script{{strtotime("now")}}" language="JavaScript">

function getShowWitdraw(route){
    
    const data = {        
        _token: $('meta[name="csrf-token"]').attr('content'),
        is_toggle_account_type: true
    }
    $.get(route, data, function(res) {
        $('#modal-content-account-data').html(res);

        $('#modal_show_account_data').modal('show');       
    })
}

window.addEventListener("DOMContentLoaded", (event) => {

    var form_withdrawal = document.querySelector("#create_balance_form");
    var form_validate = FormValidation.formValidation(form_withdrawal, {
        fields:{
            accounts_data_id: {
                validators: {
                    notEmpty: {
                        message: "Account is required"
                    }
                }
            },
            amount: {
                validators: {
                    notEmpty: {
                        message: "Amount is required"
                    },
                    between: {
                        inclusive: true,
                        min: {{ Number::format($minimum_withdrawal_amount) }},
                        max: {{ Number::format($max_withdrawal_amount) }},
                        message: 'The amount must be between {{ Number::format($minimum_withdrawal_amount)}} and {{ Number::format($max_withdrawal_amount) }}',
                    }
                }
            },
        },  
        plugins: {
            trigger: new FormValidation.plugins.Trigger,
            bootstrap: new FormValidation.plugins.Bootstrap5({
                rowSelector: ".fv-row",
                eleInvalidClass: "",
                eleValidClass: ""
            })
        }
    });

    function handle_change_withdraw_money(e){        

        var amount_val = Number.parseFloat($('#amount').val());
        var withdrawal_commission = {{ $withdrawal_commission }};

        if(amount_val <= {{$max_withdrawal_amount}} && amount_val >= {{$minimum_withdrawal_amount}}){
            // valid amount
            $('#amount_table_witdraw_info').css('visibility', 'visible');
            $('#amount_subtotal').text(amount_val);
            $('#amount_total').text(amount_val - withdrawal_commission);
        }else{
            // invalid amount
            $('#amount_subtotal').text(amount_val);
            $('#amount_total').text('--');
        }
    }

    function handdle_withdraw_money_btn_click(e){      
        // show modal  
        $('#modal_create_balance_form').modal('show'); 

        // amount calculate and control submit
        $('#amount').keyup($.debounce(150, handle_change_withdraw_money))
    }

    //muestra alerta cuando esta desabilitado el retiro, mostrando las causas
    function handdle_withdraw_money_div(e){
        if($('#withdraw_money_btn').attr('data-withdraw-enable') == 'disabled'){
            Swal.fire({
                html:$('#withdraw_money_btn').attr('data-msj'),
                icon: "info",
                buttonsStyling: false,
                confirmButtonText: "Aceptar",
                customClass: {
                    confirmButton: "btn btn-primary"
                }
            });
        }        
    }

    //add debounce library
    function loadScript() {
        var script = document.createElement('script');
        script.type = 'text/javascript';
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/jquery-throttle-debounce/1.1/jquery.ba-throttle-debounce.min.js';
        document.body.appendChild(script);
    }
    
    var withdraw_money_div = document.getElementById("withdraw_money_div");
    var withdraw_money_btn = document.getElementById("withdraw_money_btn");
    var create_balance_form_submit = document.getElementById("create_balance_form_submit");

    var amount_input = document.getElementById("amount");
    withdraw_money_btn.addEventListener("click", handdle_withdraw_money_btn_click);
    withdraw_money_div.addEventListener("click", handdle_withdraw_money_div);

    create_balance_form_submit.addEventListener("click", (function(e) {
        e.preventDefault(),

        form_validate.validate().then(function(status) {
            if(status == 'Valid'){
                document.getElementById("create_balance_form").submit();                
            }
        });
    }));
    
    loadScript();
});
</script>