<div class="card mb-5 mb-xl-10" bis_skin_checked="1">
    <!--begin::Tab content-->
    <div id="kt_billing_payment_tab_content" class="card-body tab-content" bis_skin_checked="1">
        <!--begin::Tab panel-->
        <div id="kt_billing_creditcard" class="tab-pane fade show active" role="tabpanel" bis_skin_checked="1" aria-labelledby="kt_billing_creditcard_tab">
            <!--begin::Title-->
            <h3 class="mb-5">{{__('referrals.Accounts')}}</h3>
            <!--end::Title-->

            <!--begin::Row-->
            <div class="row gx-9 gy-6" bis_skin_checked="1">
                @if ($accounts != null)
                    @foreach ($accounts as $account)                        
                        <div class="col-xl-6" data-kt-billing-element="card" bis_skin_checked="1">
                            <!--begin::Card-->
                            <div class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6" bis_skin_checked="1">
                                <div class="d-flex flex-column py-2" bis_skin_checked="1">
                                    <!--begin::Owner-->
                                    <div class="d-flex align-items-center fs-4 fw-bold mb-5" bis_skin_checked="1">
                                        {{ $account->referralAccountType->name }}                                        
                                    </div>
                                    <!--end::Owner-->

                                    <!--begin::Wrapper-->
                                    <div class="d-flex align-items-center" bis_skin_checked="1">
                                        <!--begin::Icon-->
                                        <img src="{{ asset($account->referralAccountType->logo) }}" alt="" class="me-4" style="max-width: 2.5rem;">
                                        <!--end::Icon-->
                                        
                                        <!--begin::Details-->
                                        <div bis_skin_checked="1">
                                            @if ($account->bank_name != null)
                                                <div class="fs-4 fw-bold" bis_skin_checked="1">{{$account->bank_name}}</div>
                                            @elseif (($account->bank_number != null))
                                                <div class="fs-4 fw-bold" bis_skin_checked="1">{{$account->bank_number}}</div>
                                            @elseif (($account->email != null))
                                                <div class="fs-4 fw-bold" bis_skin_checked="1">{{$account->email}}</div>    
                                            @endif                                            
                                        </div>
                                        <!--end::Details-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>

                                <div class="d-flex align-items-center py-2" bis_skin_checked="1">
                                    <form id="deleteAccount_{{$account->id}}" action="{{route('referrals_accounts.destroy', [ 'id' => $account->id])}}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button data-id="{{$account->id}}" class="btn btn-sm btn-light btn-active-light-primary me-3" data-kt-billing-action="card-delete">
                                            <span class="indicator-label" data-id="{{$account->id}}">{{__('referrals.delete')}}</span>
                                            <span class="indicator-progress">{{__('referrals.please_wait')}}<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                        </button>
                                    </form>
                                    <button id="editAccount_{{$account->id}}" data-id="{{$account->id}}" data-uri="{{route('referrals_accounts.update', [ 'id' => $account->id])}}" class="btn btn-sm btn-light btn-active-light-primary" >{{__('referrals.edit')}}</button>
                                </div>
                            </div>
                        </div>                    
                    @endforeach
                @endif

                <div class="col-xl-6" bis_skin_checked="1">
                    <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed h-lg-100 p-6" bis_skin_checked="1">
                        <div class="d-flex flex-stack flex-grow-1 flex-wrap flex-md-nowrap" bis_skin_checked="1">
                            <div class="mb-3 mb-md-0 fw-semibold" bis_skin_checked="1">
                                    <h4 class="text-gray-900 fw-bold">{{__('referrals.Important_Note')}}</h4>
                
                                    <div class="fs-6 text-gray-700 pe-7" bis_skin_checked="1">{!!__('referrals.Important_Note_description')!!}</div>
                            </div>
                            
                            <a href="#" id="add_new_account" class="btn btn-primary px-6 align-self-center text-nowrap">{{__('referrals.add_account')}}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Tab panel-->
    </div>
    <!--end::Tab content-->
</div>

<div class="modal fade" id="kt_modal_new_card" tabindex="-1" bis_skin_checked="1" style="display: none;" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px" bis_skin_checked="1">
        <!--begin::Modal content-->
        <div class="modal-content" bis_skin_checked="1">
            <!--begin::Modal header-->
            <div class="modal-header" bis_skin_checked="1">
                <h2 id="title_modal_account">{{__('referrals.add_account')}}</h2>

                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal" bis_skin_checked="1">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>                </div>
            </div>
            <!--end::Modal header-->

            <!--begin::Modal body-->
            <div class="modal-body scroll-y mx-5" bis_skin_checked="1">
                <!--begin::Form-->
                <form id="kt_modal_new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" action="{{ route('referrals_accounts.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="client_id" value="{{ auth()->user()->id }}">
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container" bis_skin_checked="1">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span class="required">{{__('referrals.account_types')}}</span>
                            <span class="ms-1" data-bs-toggle="tooltip" aria-label="Specify a card holder's name" data-bs-original-title="Specify a card holder's name" data-kt-initialized="1">                            
                        </label>
                    
                        <select id="account_type_id" name="account_type_id" class="form-select form-select-solid">
                            <option value="">--{{__('referrals.Please_choose_an_account_type')}}--</option>
                            @foreach ($accounts_types as $account_type)
                                <option value="{{$account_type->id}}">{{$account_type->name}}</option>
                            @endforeach                            
                        </select>
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" bis_skin_checked="1"></div>
                    </div>
                    <div id="name_div" style="display: none !important;" class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container" bis_skin_checked="1">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span id="name_label" class="required">Name</span>
                        </label>
                    
                        <input type="text" class="form-control form-control-solid" placeholder="" name="name" id="name">
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" bis_skin_checked="1"></div>
                    </div>
                    <div id="email_div" style="display: none !important;" class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container" bis_skin_checked="1">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span id="email_div" class="required">Email</span>
                        </label>
                    
                        <input type="text" class="form-control form-control-solid" placeholder="" name="email" id="email">
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" bis_skin_checked="1"></div>
                    </div>
                    <div id="dni_div" style="display: none !important;" class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container" bis_skin_checked="1">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span id="dni_label" class="required">DNI</span>
                        </label>
                    
                        <input type="text" class="form-control form-control-solid" placeholder="" name="dni" id="dni">
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" bis_skin_checked="1"></div>
                    </div>
                    <div id="bank_name_div" style="display: none !important;" class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container" bis_skin_checked="1">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span id="bank_name_label" class="required">Bank name</span>
                        </label>
                    
                        <input type="text" class="form-control form-control-solid" placeholder="" name="bank_name" id="bank_name">
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" bis_skin_checked="1"></div>
                    </div>
                    <div id="bank_number_div" style="display: none !important;" class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container" bis_skin_checked="1">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span id="bank_number_label" class="required">Bank number</span>
                            <span class="ms-1" data-bs-toggle="tooltip" aria-label="Specify a card holder's name" data-bs-original-title="Specify a card holder's name" data-kt-initialized="1">
                        </label>
                    
                        <input type="text" class="form-control form-control-solid" placeholder="" name="bank_number" id="bank_number">
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" bis_skin_checked="1"></div>
                    </div>
                    <div id="routing_number_div" style="display: none !important;" class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container" bis_skin_checked="1">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span id="routing_number_label" class="required">Routing number</span>
                        </label>
                    
                        <input type="text" class="form-control form-control-solid" placeholder="" name="routing_number" id="routing_number">
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" bis_skin_checked="1"></div>
                    </div>
                    <div class="text-center pt-15" bis_skin_checked="1">
                        <button type="reset" id="kt_modal_new_card_cancel" class="btn btn-light me-3">
                            {{__('referrals.Discard')}}
                        </button>

                        <button type="submit" id="kt_modal_new_card_submit" class="btn btn-primary">
                            <span class="indicator-label">
                                {{__('referrals.Submit')}}
                            </span>
                            <span class="indicator-progress">
                                {{__('referrals.please_wait')}} <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                </form>
                <!--end::Form-->
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>

<script id="script{{strtotime("now")}}" language="JavaScript" >

window.addEventListener("DOMContentLoaded", (event) => {
  
"use strict";
var KTModalNewCard = function() {
    var t, e, n, r, o, i;
    return {
        init: function() {
            var accountTypeObject = null;
            var accountObject = null;
            
            var account_types = JSON.parse('{!! $accounts_types !!}');
            var accounts = JSON.parse('{!! $accounts !!}');
            var fieldsToValidate = [];

            r = document.querySelector("#kt_modal_new_card_form");
            n = FormValidation.formValidation(r, {           
                fields:{
                    account_type_id: {
                        validators: {
                            notEmpty: {
                                message: "Account type is required"
                            }
                        }
                    },
                    name: {
                        validators: {
                            notEmpty: {
                                message: "Name is required"
                            },
                            stringLength: {
                                min: 3,
                                max: 255,
                                message: "Name must contain 3 to 255 digits only"
                            }
                        }
                    },
                    email: {
                        validators: {
                            notEmpty: {
                                message: "Email is required"
                            },
                            emailAddress: {
                                message: "The value is not a valid email address"
                            },
                            stringLength: {
                                min: 3,
                                max: 255,
                                message: "Email must contain 3 to 255 digits only"
                            }
                        }
                    },
                    dni: {
                        validators: {
                            notEmpty: {
                                message: "DNI is required"
                            },
                            stringLength: {
                                min: 3,
                                max: 255,
                                message: "DNI must contain 3 to 255 digits only"
                            }
                        }
                    },
                    bank_name: {
                        validators: {
                            notEmpty: {
                                message: "Bank name is required"
                            },
                            stringLength: {
                                min: 3,
                                max: 255,
                                message: "Bank name must contain 3 to 255 digits only"
                            }
                        }
                    },
                    bank_number: {
                        validators: {
                            notEmpty: {
                                message: "Bank number is required"
                            },
                            stringLength: {
                                min: 3,
                                max: 255,
                                message: "Bank number must contain 3 to 255 digits only"
                            }
                        }
                    },
                    routing_number: {
                        validators: {
                            notEmpty: {
                                message: "Routing number is required"
                            },
                            stringLength: {
                                min: 3,
                                max: 255,
                                message: "Routing number must contain 3 to 255 digits only"
                            }
                        }
                    }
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
            n.disableValidator('name');
            n.disableValidator('email');
            n.disableValidator('dni');
            n.disableValidator('bank_name');
            n.disableValidator('bank_number');
            n.disableValidator('routing_number');

            $('#account_type_id').change(function() {
                var selectedValue = $(this).val();

                //USA
                if(selectedValue == 2){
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
                
                accountTypeObject = getobjectAccountTypeById(account_types, selectedValue);
                
                showsInputsBytype();
            });

            function getobjectAccountTypeById(arr, id) {        
                const object_account = arr.find(object => object.id == id);
                return object_account || null;
            }

            function getobjectAccountById(arr, id) {        
                const object_account = arr.find(object => object.id == id);
                return object_account || null;
            }

            function showsInputsBytype(){
                showOrHide('#name_div', 'contains_name', 'name');
                showOrHide('#email_div', 'contains_email', 'email');
                showOrHide('#dni_div', 'contains_dni', 'dni');
                showOrHide('#bank_name_div', 'contains_bank_name', 'bank_name');
                showOrHide('#bank_number_div', 'contains_bank_number', 'bank_number');
                showOrHide('#routing_number_div', 'contains_routing_number', 'routing_number');
            }

            function showOrHide(id_div, key_object, field){
                if(accountTypeObject[key_object]==1){
                    $(id_div).css('display', 'flex')
                    n.enableValidator(field);
                }else{
                    $(id_div).attr("style", "display: none !important");
                    n.disableValidator(field);
                }
            }

            (i = document.querySelector("#kt_modal_new_card")) && (o = new bootstrap.Modal(i),
            t = document.getElementById("kt_modal_new_card_submit"),
            e = document.getElementById("kt_modal_new_card_cancel"),
            t.addEventListener("click", (function(e) {
                e.preventDefault(),

                n.validate().then(function(status) {
                    if(status == 'Valid'){
                        t.disabled = !0;
                        t.setAttribute("data-kt-indicator", "on")
                        document.getElementById("kt_modal_new_card_form").submit();
                    }
                });
            }
            )),
            e.addEventListener("click", (function(t) {
                t.preventDefault(),
                Swal.fire({
                    target: document.getElementById('kt_modal_new_card'),
                    text: "{{__('referrals.are_you_sure_you_would_like_to_cancel')}}",
                    icon: "warning",
                    showCancelButton: !0,
                    buttonsStyling: !1,
                    confirmButtonText: "{{__('referrals.Yes_cancel_it')}}",
                    cancelButtonText: "{{__('referrals.No_return')}}",
                    customClass: {
                        confirmButton: "btn btn-primary",
                        cancelButton: "btn btn-active-light"
                    }
                }).then((function(t) {
                    t.value ? (r.reset(),
                    o.hide()) : "cancel" === t.dismiss && Swal.fire({
                        target: document.getElementById('kt_modal_new_card'),
                        text: "{{__('referrals.Your_form_has_not_been_cancelled')}}",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: "{{__('referrals.Ok_got_it')}}",
                        customClass: {
                            confirmButton: "btn btn-primary"
                        }
                    })
                }
                ))
            }
            )))

            function editAccount(e){

                //title modal
                $('#title_modal_account').html('{{__("referrals.edit_account")}}');
                
                // get btn for get id account
                var btn = e.srcElement;
                                
                accountObject = getobjectAccountById(accounts, btn.dataset.id);
                accountTypeObject = getobjectAccountTypeById(account_types, accountObject.account_type_id);

                //change url action
                $('#kt_modal_new_card_form').attr('action', btn.dataset.uri);

                //set values account on inputs
                $('#account_type_id').attr('disabled', 'disabled');
                $('#account_type_id').val(accountObject.account_type_id);
                $('#name').val(accountObject.name);
                $('#email').val(accountObject.email);
                $('#dni').val(accountObject.dni);
                $('#bank_name').val(accountObject.bank_name);
                $('#bank_number').val(accountObject.bank_number);
                $('#routing_number').val(accountObject.routing_number);

                //show input by account type 
                showsInputsBytype();

                //show modal
                $('#kt_modal_new_card').modal('show'); 
            }

            function newAccount(e){

                //title modal
                $('#title_modal_account').html('{{__("referrals.add_account")}}');

                //change url action
                $('#kt_modal_new_card_form').attr('action', '{{route('referrals_accounts.store')}}');

                //disable validators
                n.disableValidator('name');
                n.disableValidator('email');
                n.disableValidator('dni');
                n.disableValidator('bank_name');
                n.disableValidator('bank_number');
                n.disableValidator('routing_number');
                
                //accountTypeObject = getobjectAccountTypeById(account_types, accountObject.account_type_id);

                //fields reset
                $('#account_type_id').removeAttr('disabled');;
                $('#account_type_id').val();
                $('#name').val();
                $('#email').val();
                $('#dni').val();
                $('#bank_name').val();
                $('#bank_number').val();
                $('#routing_number').val();

                //hide inputs
                $('#name_div').attr("style", "display: none !important");
                $('#email_div').attr("style", "display: none !important");
                $('#dni_div').attr("style", "display: none !important");
                $('#bank_name_div').attr("style", "display: none !important");
                $('#bank_name_div').attr("style", "display: none !important");
                $('#bank_number_div').attr("style", "display: none !important");
                $('#routing_number_div').attr("style", "display: none !important");
                
                //show modal
                $('#kt_modal_new_card').modal('show'); 
            }

            //listener for edit buttons
            @if ($accounts != null)
                @foreach ($accounts as $account)
                    var editAccount_{{$account->id}} = document.getElementById("editAccount_{{$account->id}}");
                    editAccount_{{$account->id}}.addEventListener("click", editAccount);
                @endforeach
            @endif  

            var add_new_account = document.getElementById("add_new_account");
            add_new_account.addEventListener("click", newAccount);
        }
    }
}();
KTUtil.onDOMContentLoaded((function() {
    KTModalNewCard.init()
}
));


"use strict";
var KTAccountBillingGeneral = function() {
    var t;
    return {
        init: function() {
            (t = document.querySelector("#kt_account_billing_cancel_subscription_btn")) && t.addEventListener("click", (function(t) {
                t.preventDefault(),
                swal.fire({
                    text: "Are you sure you would like to cancel your subscription ?",
                    icon: "warning",
                    buttonsStyling: !1,
                    showDenyButton: !0,
                    confirmButtonText: "Yes",
                    denyButtonText: "No",
                    customClass: {
                        confirmButton: "btn btn-primary",
                        denyButton: "btn btn-light-danger"
                    }
                }).then((t => {
                    t.isConfirmed && Swal.fire({
                        text: "Your subscription has been canceled.",
                        icon: "success",
                        confirmButtonText: "Ok",
                        buttonsStyling: !1,
                        customClass: {
                            confirmButton: "btn btn-light-primary"
                        }
                    })
                }
                ))
            }
            )),
            KTUtil.on(document.body, '[data-kt-billing-action="card-delete"]', "click", (function(t) {
                t.preventDefault();
                var n = this;
                
                // get btn for get id account
                var btn = t.srcElement;                
                
                swal.fire({
                    text: "{{__('referrals.Are_you_sure_you_would_like_to_delete_this_account')}}",
                    icon: "warning",
                    buttonsStyling: !1,
                    showDenyButton: !0,
                    confirmButtonText: "{{__('referrals.yes')}}",
                    denyButtonText: "{{__('referrals.no')}}",
                    customClass: {
                        confirmButton: "btn btn-primary",
                        denyButton: "btn btn-light-danger"
                    }
                }).then((t => {
                    console.log(t)
                    if(t.isConfirmed){
                        n.disabled = !0;                        
                        $('#deleteAccount_'+btn.dataset.id).submit();    
                    }
                    
                }
                ))
            }
            )),
            KTUtil.on(document.body, '[data-kt-billing-action="address-delete"]', "click", (function(t) {
                t.preventDefault();
                var n = this;
                swal.fire({
                    text: "Are you sure you would like to delete selected address ?",
                    icon: "warning",
                    buttonsStyling: !1,
                    showDenyButton: !0,
                    confirmButtonText: "Yes",
                    denyButtonText: "No",
                    customClass: {
                        confirmButton: "btn btn-primary",
                        denyButton: "btn btn-light-danger"
                    }
                }).then((t => {
                    t.isConfirmed && (n.setAttribute("data-kt-indicator", "on"),
                    n.disabled = !0,
                    setTimeout((function() {
                        Swal.fire({
                            text: "Your selected address has been successfully deleted",
                            icon: "success",
                            confirmButtonText: "Ok",
                            buttonsStyling: !1,
                            customClass: {
                                confirmButton: "btn btn-light-primary"
                            }
                        }).then((t => {
                            n.closest('[data-kt-billing-element="address"]').remove()
                        }
                        ))
                    }
                    ), 2e3))
                }
                ))
            }
            ))
        }
    }
}();
KTUtil.onDOMContentLoaded((function() {
    KTAccountBillingGeneral.init()
}
));


});

    

</script>