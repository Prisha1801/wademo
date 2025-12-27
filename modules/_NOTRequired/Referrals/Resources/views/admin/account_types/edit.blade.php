@extends('layouts.app', ['title' => __('referrals.referrals')]) 

@section('content')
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
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Gestión de tipos de cuentas</h3>
                            </div>
                            <div class="col-4 text-right">
                                <a href="{{route('referrals_account_type.index')}}" class="btn btn-sm btn-primary">Volver a tipos de cuentas</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <br>
                        <h4 class="display-4 mb-0">{{__('referrals.global_settings')}}</h4>
                        <hr>
                        <form action="{{ route('referrals_account_type.update', ['id' => $model->id]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div id="form-group-name" class="form-group focused">
                                <label class="fs-6 fw-semibold form-label mt-3" for="name">{{__('referrals.name')}}</label>
                                <div class="input-group">
                                    <input type="text" name="name" value="{{ $model->name }}" id="name" class="form-control form-control" placeholder="">
                                </div>                               
                                @error('name')
                                    <div style="color: red">{{ $message }}</div>
                                @enderror
                            </div>

                            <div id="form-group-logo" class="form-group focused">
                                <label class="fs-6 fw-semibold form-label mt-3" for="logo">{{__('referrals.logo')}}</label>
                                <div class="row">
                                    <div class="col-1 align-items-center">
                                        <img src="{{asset($model->logo)}}" style="width: 3rem; height: 3rem;" />
                                    </div>
                                    <div class="col-11">
                                        <div class="input-group">                                    
                                            <input type="file" class="form-control form-control" name="logo" value="{{ $model->logo }}" id="logo" accept="image/x-png,image/png,image/jpeg"/>
                                        </div>
                                    </div>
                                </div>
                                @error('logo')
                                    <div style="color: red">{{ $message }}</div>
                                @enderror
                            </div>

                            <div id="form-group-description" class="form-group focused">
                                <label class="fs-6 fw-semibold form-label mt-3" for="description">{{__('referrals.description')}}</label>
                                <div class="input-group">
                                    <textarea type="text" name="description" id="description" class="form-control form-control" placeholder="" rows="4" cols="50">{{ $model->description }}</textarea>
                                </div>
                                @error('description')
                                    <div style="color: red">{{ $message }}</div>
                                @enderror
                            </div>

                            <h3 class="mb-2">{{__('referrals.account_type_form_config')}}</h3>
                            <div class="row">
                                <div class="col-6">
                                    <div id="form-group-contains_name" class="form-group focused">                                
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" value="{{ $model->contains_name }}" name="contains_name" id="contains_name" class="custom-control-input" {{ $model->contains_name == 1 ? 'checked' : '' }}/>
                                            <label class="custom-control-label" for="contains_name">{{__('referrals.contains_name')}}</label>
                                        </div> 
                                        @error('contains_name')
                                            <div style="color: red">{{ $message }}</div>
                                        @enderror
                                    </div>
        
                                    <div id="form-group-contains_email" class="form-group focused">                                
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" value="{{ $model->contains_email }}"  name="contains_email" id="contains_email" class="custom-control-input" {{ $model->contains_email == 1 ? 'checked' : '' }}/>
                                            <label class="custom-control-label" for="contains_email">{{__('referrals.contains_email')}}</label>
                                        </div>                                
                                        @error('contains_email')
                                            <div style="color: red">{{ $message }}</div>
                                        @enderror
                                    </div>
        
                                    <div id="form-group-contains_dni" class="form-group focused">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" value="{{ $model->contains_dni }}" name="contains_dni" id="contains_dni" class="custom-control-input" {{ $model->contains_dni == 1 ? 'checked' : '' }} />
                                            <label class="custom-control-label" for="contains_dni">{{__('referrals.contains_dni')}}</label>
                                        </div>  
                                        @error('contains_dni')
                                            <div style="color: red">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div id="form-group-contains_bank_name" class="form-group focused">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" value="{{ $model->contains_bank_name }}" name="contains_bank_name" id="contains_bank_name" class="custom-control-input" {{ $model->contains_bank_name == 1 ? 'checked' : '' }} />
                                            <label class="custom-control-label" for="contains_bank_name">{{__('referrals.contains_bank_name')}}</label>
                                        </div>  
                                        @error('contains_bank_name')
                                            <div style="color: red">{{ $message }}</div>
                                        @enderror
                                    </div>
        
                                    <div id="form-group-contains_bank_number" class="form-group focused">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" value="{{ $model->contains_bank_number }}" name="contains_bank_number" id="contains_bank_number" class="custom-control-input" {{ $model->contains_bank_number == 1 ? 'checked' : '' }} />
                                            <label class="custom-control-label" for="contains_bank_number">{{__('referrals.contains_bank_number')}}</label>
                                        </div>  
                                        @error('contains_bank_number')
                                            <div style="color: red">{{ $message }}</div>
                                        @enderror
                                    </div>
        
                                    <div id="form-group-contains_routing_number" class="form-group focused">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" value="{{ $model->contains_routing_number }}" name="contains_routing_number" id="contains_routing_number" class="custom-control-input" {{ $model->contains_routing_number == 1 ? 'checked' : '' }} />
                                            <label class="custom-control-label" for="contains_routing_number">{{__('referrals.contains_routing_number')}}</label>
                                        </div>  
                                        @error('contains_routing_number')
                                            <div style="color: red">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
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
@endsection