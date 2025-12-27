<div class="modal-header" bis_skin_checked="1">
    <h2 id="title_modal_account">Gestión de solicitud de retiro de dinero</h2>

    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal" bis_skin_checked="1">
    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>                </div>
</div>
<div class="modal-body scroll-y mx-5" bis_skin_checked="1">
    <div class="row">
        <div class="row pb-6">
            @if ($referrals_withdraw->voucher_of_payment !== null)
                <div class="col-6 mb-2">
                    <div style="min-height: 6.5rem;" class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6 justify-content-center" bis_skin_checked="1">
                        <a class="btn btn-secondary" href="{{ Storage::url($referrals_withdraw->voucher_of_payment) }}" target="_blank">Ver Combrobante</a>
                    </div>
                    {{-- @php
                    $rutaArchivo = $referrals_withdraw->voucher_of_payment;
                    $extension = pathinfo($rutaArchivo, PATHINFO_EXTENSION);
                    @endphp
                    <div style="min-height: 6.5rem;" class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6" bis_skin_checked="1">
                        @if ($extension === 'pdf')
                            <a class="btn btn-secondary my-2" href="{{ Storage::url($referrals_withdraw->voucher_of_payment) }}" target="_blank">Ver Combrobante</a>
                        @else
                            <a class="btn btn-secondary my-2" href="{{ Storage::url($referrals_withdraw->voucher_of_payment) }}" target="_blank">
                                <img style="max-width: 2.5rem;" src="{{ Storage::url($referrals_withdraw->voucher_of_payment) }}" style="width: 3rem; height: 3rem;" />
                                <br>
                                <span>Ver Combrobante</span>
                            </a>
                        @endif 
                    </div>                                  --}}
                </div>
                <div class="col-6 mb-2">
                    <div style="min-height: 6.5rem;" class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6" bis_skin_checked="1">
                        <img style="max-width: 2.5rem;" src="{{ asset($account_data->referralAccountType->logo) }}" alt="{{ $account_data->referralAccountType->name }}"> 
                        <br><span class="pl-3">{{ $account_data->referralAccountType->name }}</span>    
                    </div>                
                </div>
            @else
            <div class="col-12 mb-2">
                <div style="min-height: 6.5rem;" class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6" bis_skin_checked="1">
                    <img style="max-width: 2.5rem;" src="{{ asset($account_data->referralAccountType->logo) }}" alt="{{ $account_data->referralAccountType->name }}"> 
                    <br><span class="pl-3">{{ $account_data->referralAccountType->name }}</span>    
                </div>                
            </div>
            @endif
        </div>
        
        <div class="col-12">
            <table class="table table-row-bordered align-middle ">
                <thead class="border-bottom border-gray-200 fs-6 fw-bold bg-lighten">
                    <tr>                                    
                        <th class="p-0">Client</th>
                        <th class="p-0">Date</th>
                        <th class="p-0">Status</th>                                                                                                                                                             
                    </tr>
                </thead>
                <tbody class="fs-6 fw-semibold text-gray-600">                                
                    <tr>     
                        <td class="px-0">{{ $client->name }}</td>                               
                        <td class="px-0">{{$referrals_withdraw->created_at->format('d-m-Y')}}</td>
                        <td class="px-0">{{$referrals_withdraw->status->name}}</td>                                            
                    </tr>
                </tbody>
            </table>

            <table class="table table-row-bordered align-middle mt-3">
                <thead class="border-bottom border-gray-200 fs-6 fw-bold bg-lighten">
                    <tr>                                    
                        <th class="p-0">Amount requested</th>
                        <th class="p-0">Withdrawal fee</th>
                        <th class="p-0">Total amount</th>                                                                                                                   
                    </tr>
                </thead>
                <tbody class="fs-6 fw-semibold text-gray-600">                                
                    <tr>
                        <td class="px-0">{{ Number::currency($referrals_withdraw->withdraw_amount) }}</td> 
                        <td class="px-0 text-danger">{{ Number::currency($referrals_withdraw->withdrawal_commission) }}</td> 
                        <td class="px-0 text-primary">{{ Number::currency($referrals_withdraw->withdraw_amount_total) }}</td>                                             
                    </tr>                                
                </tbody>
            </table>

            <table class="table table-row-bordered align-middle mt-6">
                <thead class="border-bottom border-gray-200 fs-6 fw-bold bg-lighten">
                    <tr>                        
                        @if ($account_data->bank_name !== null)
                            <th class="px-0"><span id="bank_name_label_show">Bank name</span></th>
                        @endif
                        @if ($account_data->bank_number !== null)
                            <th class="px-0"><span id="bank_number_label_show">Bank number</span></th>
                        @endif
                        @if ($account_data->routing_number !== null)
                            <th class="px-0"><span id="routing_number_label_show">Routing number</span></th>   
                        @endif
                        @if ($account_data->dni !== null)
                            <th class="px-0"><span id="dni_label_show">DNI</span></th>
                        @endif
                        @if ($account_data->name !== null)
                            <th class="px-0"> <span id="name_label_show">Name</span></th>                                        
                        @endif
                        @if ($account_data->email !== null)
                            <th class="px-0"><span id="email_div">Email</span></th>                                        
                        @endif
                    </tr>
                </thead>
                <tbody class="fs-6 fw-semibold text-gray-600">
                    <tr>
                        @if ($account_data->bank_name !== null)
                            <td> {{ $account_data->bank_name }} </td>
                        @endif
                        @if ($account_data->bank_number !== null)
                            <td> {{ $account_data->bank_number }} </td>
                        @endif
                        @if ($account_data->routing_number !== null)
                            <td> {{ $account_data->routing_number }} </td>
                        @endif
                        @if ($account_data->dni !== null)
                            <td> {{ $account_data->dni }} </td>
                        @endif
                        @if ($account_data->name !== null)
                            <td> {{ $account_data->name }} </td>
                        @endif
                        @if ($account_data->email !== null)
                            <td> {{ $account_data->email }} </td>
                        @endif
                    </tr>                                
                </tbody>
            </table>

            <table class="table table-row-bordered align-middle  mt-3">
                <thead class="border-bottom border-gray-200 fs-6 fw-bold bg-lighten">
                    <tr>
                        <th>Fecha</th>
                        <th>Nota</th>
                    </tr>
                </thead>
                <tbody class="fs-6 fw-semibold text-gray-600">                                   
                    @forelse ($referrals_withdraw->notes()->latest()->get() as $note)
                        <tr> 
                            <td>{{ $note->created_at->format('d-m-Y') }}</td>                                            
                            <td>{{ $note->note }}</td>
                        </tr>   
                    @empty
                        <tr>
                            <td>No hay notas en esta solicitud</td>
                        </tr> 
                    @endforelse                                
                </tbody>
            </table>
        </div>
    </div>
</div>
<script id="script{{strtotime("now")}}" language="JavaScript">
    var selectedValue = {{  $account_data->account_type_id }};
    if(selectedValue == 2){
            $('#name_label_show').html('Name in account');
            $('#bank_name_label_show').html('Bank Name');
            $('#bank_number_label_show').html('Account Number');
            $('#routing_number_label_show').html('Rauting Number');
        }
        //Dominicana
        if(selectedValue == 3){
            $('#name_label_show').html('Nombre completo');
            $('#dni_label_show').html('Cédula o RNC');
            $('#bank_name_label_show').html('Banco');
            $('#bank_number_label_show').html('Número de cuenta');
        }
</script>
