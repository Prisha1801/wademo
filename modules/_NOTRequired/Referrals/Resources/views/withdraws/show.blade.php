@extends('general.index-client')

@section('content')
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
                <div class="card card-flush">
                    <div class="card-header align-items-center py-5 gap-2 gap-md-5" bis_skin_checked="1">
                        <div class="card-title" bis_skin_checked="1">
                            <div class="d-flex align-items-center position-relative my-1" bis_skin_checked="1">
                                Gestión de solicitud de retiro de dinero
                            </div>
                        </div>
                        <div class="card-toolbar flex-row-fluid justify-content-end gap-5" bis_skin_checked="1">
                            <a href="{{route('referrals.index')}}"  class="btn btn-primary">Volver a solicitudes de retiros de dinero</a>
                        </div>
                    </div>
                    <div class="card-body">                        
                        <div class="row">
                            @if ($referrals_withdraw->voucher_of_payment !== null)
                                <div class="col-12 align-items-center text-center mb-2">
                                    @php
                                    $rutaArchivo = $referrals_withdraw->voucher_of_payment;
                                    $extension = pathinfo($rutaArchivo, PATHINFO_EXTENSION);
                                    @endphp

                                    @if ($extension === 'pdf')
                                        <a class="display-6" href="{{ Storage::url($referrals_withdraw->voucher_of_payment) }}" target="_blank">Ver Combrobante</a>
                                    @else                                                
                                        <a class="display-6" href="{{ Storage::url($referrals_withdraw->voucher_of_payment) }}" target="_blank">
                                            <img style="max-width: 2.5rem;" src="{{ Storage::url($referrals_withdraw->voucher_of_payment) }}" style="width: 3rem; height: 3rem;" />
                                            <br>
                                            <span>Ver Combrobante</span>
                                        </a>
                                    @endif                                        
                                </div>
                            @endif
                            <div class="col-12">
                                <table class="table table-row-bordered align-middle ">
                                    <thead class="border-bottom border-gray-200 fs-6 fw-bold bg-lighten">
                                        <tr>                                    
                                            <th class="ps-9">Client</th>
                                            <th class="ps-9">Date</th>
                                            <th class="">Status</th>                                                                                                                                                             
                                        </tr>
                                    </thead>
                                    <tbody class="fs-6 fw-semibold text-gray-600">                                
                                        <tr>     
                                            <td>{{ $client->name }}</td>                               
                                            <td class="ps-9">{{$referrals_withdraw->created_at->format('d-m-Y')}}</td>
                                            <td>{{$referrals_withdraw->status->name}}</td>                                            
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-row-bordered align-middle mt-6">
                                    <thead class="border-bottom border-gray-200 fs-6 fw-bold bg-lighten">
                                        <tr>                                    
                                            <th class="px-0">Amount requested</th>
                                            <th class="px-0">Withdrawal fee</th>
                                            <th class="px-0">Total amount</th>                                                                                                                   
                                        </tr>
                                    </thead>
                                    <tbody class="fs-6 fw-semibold text-gray-600">                                
                                        <tr>
                                            <td>{{ Number::currency($referrals_withdraw->withdraw_amount) }}</td> 
                                            <td class="text-danger">{{ Number::currency($referrals_withdraw->withdrawal_commission) }}</td> 
                                            <td class="text-primary">{{ Number::currency($referrals_withdraw->withdraw_amount_total) }}</td>                                             
                                        </tr>                                
                                    </tbody>
                                </table>
        
                                <table class="table table-row-bordered align-middle mt-6">
                                    <thead class="border-bottom border-gray-200 fs-6 fw-bold bg-lighten">
                                        <tr>
                                            <th>Account type</th>
                                            @if ($account_data->bank_name !== null)
                                                <th class="px-0"><span id="bank_name_label">Bank name</span></th>
                                            @endif
                                            @if ($account_data->bank_number !== null)
                                                <th class="px-0"><span id="bank_number_label">Bank number</span></th>
                                            @endif
                                            @if ($account_data->routing_number !== null)
                                                <th class="px-0"><span id="routing_number_label">Routing number</span></th>   
                                            @endif
                                            @if ($account_data->dni !== null)
                                                <th class="px-0"><span id="dni_label">DNI</span></th>
                                            @endif
                                            @if ($account_data->name !== null)
                                                <th class="px-0"> <span id="name_label">Name</span></th>                                        
                                            @endif
                                            @if ($account_data->email !== null)
                                                <th class="px-0"><span id="email_div">Email</span></th>                                        
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody class="fs-6 fw-semibold text-gray-600">
                                        <tr>     
                                            <td>
                                                <img style="max-width: 2.5rem;" src="{{ asset($account_data->referralAccountType->logo) }}" alt="{{ $account_data->referralAccountType->name }}"> 
                                                <span class="pl-3">{{ $account_data->referralAccountType->name }}</span>
                                            </td>                                    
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
                </div>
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

            
            var selectedValue = {{ $account_data->account_type_id }};
            
            //USA
            if(selectedValue == 2){
                $('#bank_name_label').html('Name in account');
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
@endsection


