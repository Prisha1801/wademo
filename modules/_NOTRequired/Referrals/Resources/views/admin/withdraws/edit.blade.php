@extends('layouts.app', ['title' => __('referrals.referrals')]) 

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
                <div class="card bg-secondary shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Gestión de solicitud de retiro de dinero</h3>
                            </div>
                            <div class="col-4 text-right">
                                <a href="{{route('referrals_withdraws.index')}}" class="btn btn-sm btn-primary">Volver a solicitudes de retiros de dinero</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <br>
                        <h4 class="display-4 mb-0">{{__('referrals.withdraws_requests')}}</h4>
                        <hr>
                        <div class="row">
                            <div class="col-lg-12 col-xl-3">
                                <h4 class="display-4 mb-0">Cambiar Estado</h4>
                                <form action="{{ route('referrals_withdraws.update', ['id' => $referrals_withdraw->id]) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3" bis_skin_checked="1">
                                        <label for="status_id" class="form-label">Status</label>
                                        <select class="form-control form-control-alternative" id="status_id" name="status_id" value="{{ $referrals_withdraw->status_id }}" {{ $referrals_withdraw->status_id === 3 ? 'readonly' : '' }}>
                                            @foreach ($statuses as $status)
                                                <option value="{{ $status->id }}" {{ $referrals_withdraw->status_id === $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('status_id')
                                            <div style="color: red">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div {{ $referrals_withdraw->status_id === 3 ? 'style="display: none !important"' : '' }} id="form-group-voucher_of_payment" class="form-group focused">
                                        <label class="fs-6 fw-semibold form-label mt-3" for="voucher_of_payment">Voucher of payment</label>
                                        <div class="row">
                                            @if ($referrals_withdraw->voucher_of_payment !== null)
                                                <div class="col-12 align-items-center text-center mb-2">
                                                    @php
                                                    $rutaArchivo = $referrals_withdraw->voucher_of_payment;
                                                    $extension = pathinfo($rutaArchivo, PATHINFO_EXTENSION);
                                                    @endphp

                                                    @if ($extension === 'pdf')
                                                        <a href="{{ Storage::url($referrals_withdraw->voucher_of_payment) }}" target="_blank">Ver Combrobante</a>
                                                    @else                                                
                                                        <a href="{{ Storage::url($referrals_withdraw->voucher_of_payment) }}" target="_blank">
                                                            <img style="max-width: 2.5rem;" src="{{ Storage::url($referrals_withdraw->voucher_of_payment) }}" style="width: 3rem; height: 3rem;" />
                                                            <br>
                                                            <span>Ver Combrobante</span>
                                                        </a>
                                                    @endif                                        
                                                </div>
                                            @endif
                                            <div class="col-12">
                                                <div class="input-group">                                    
                                                    <input type="file" class="form-control form-control" name="voucher_of_payment" value="{{ $referrals_withdraw->voucher_of_payment }}" id="voucher_of_payment" accept="image/x-png,image/png,image/jpeg,application/pdf"/>
                                                </div>
                                            </div>
                                        </div>
                                        @error('voucher_of_payment')
                                            <div style="color: red">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div id="form-group-note" class="form-group focused">
                                        <label class="fs-6 fw-semibold form-label mt-3" for="note">Note</label>
                                        <div class="input-group">
                                            <textarea type="text" name="note" id="note" class="form-control form-control" placeholder="" rows="4" cols="50"></textarea>
                                        </div>
                                        @error('note')
                                            <div style="color: red">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-success mt-4">{{__('SAVE')}}</button>
                                    </div>
                                </form>
                            </div>
                        
                            <div class="col-lg-12 col-xl-9">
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
            $('#form-group-voucher_of_payment').css('display', 'none');
            
            var selectedValue = {{ $account_data->account_type_id }};
            
            //USA
            if(selectedValue == 2){
                $('#bank_name_label').html('Name in account');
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


