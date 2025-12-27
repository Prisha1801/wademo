@extends('layouts.app', ['title' => __('referrals.referrals')]) 

@section('content')
    @include('referrals::admin.partials.check_style')  
    <div class="header  pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1 class="mb-3 mt--3">{{__('referrals.referrals')}} - {{__('referrals.account_types')}}</h1>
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
                                <h4 class="display-4 mb-0">💰 {{__('referrals.account_types')}}</h4>
                            </div>
                            <div class="col-4 text-right">
                                <a href="{{route('referrals_account_type.create')}}" class="btn btn-sm btn-primary">Agregar tipo de cuenta</a>
                            </div>
                        </div>                        
                        <hr>
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">Nombre</th>
                                        <th scope="col">Logo</th>
                                        <th scope="col">Descripción</th>
                                        <th scope="col">Activo</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($account_types as $account_type)
                                    <tr>
                                        <td>{{ $account_type->name }}</td>
                                        <td><img src="{{asset($account_type->logo)}}" style="width: 3rem; height: 3rem;"></td>
                                        <td>{{ $account_type->description }}</td>
                                        <td>
                                            <label class="switch">
                                                <input type="checkbox" name="enable" 
                                                    onChange="toggleAccountType('{{ route('referrals_account_type.update', ['id' => $account_type->id]) }}')" {{$account_type->enable ? 'checked' : ''}}>
                                                <span class="slider round"></span>
                                            </label>                                            
                                        </td>
                                        <td>
                                            <a href="{{route('referrals_account_type.edit', ['id' => $account_type->id])}}" class="btn btn-sm btn-primary">Editar tipo de cuenta</a>
                                        </td>
                                    </tr>    
                                    @endforeach                                    
                                </tbody>
                            </table>
                            {{ $account_types->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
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

