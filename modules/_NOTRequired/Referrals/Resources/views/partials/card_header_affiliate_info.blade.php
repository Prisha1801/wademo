<!--begin::Body-->
<div class="card-body py-10">
    <h2 class="mb-9">
        {{ __('referrals.Referral_Program') }}
    </h2>

    {{-- Mensajes del controlador --}}
    @if (session()->has('status'))
        <div class="alert alert-dismissible bg-light-success d-flex flex-column flex-sm-row w-100 p-5 mb-10" bis_skin_checked="1">
            <i class="ki-duotone ki-pencil fs-2hx text-success me-4 mb-5 mb-sm-0"><span class="path1"></span><span class="path2"></span></i>

            <div class="d-flex flex-column pe-0 pe-sm-10" bis_skin_checked="1">
                <h4 class="fw-semibold">Info</h4>
                <span>{{ session('status') }}</span>
            </div>

            <button type="button" class="position-absolute position-sm-relative m-2 m-sm-0 top-0 end-0 btn btn-icon ms-sm-auto" data-bs-dismiss="alert">
                <i class="ki-duotone ki-cross fs-1 text-success"><span class="path1"></span><span class="path2"></span></i>
            </button>
        </div>
    @endif

    {{-- Mensajes de error --}}
    @if ($errors->any())
        <div class="alert alert-dismissible bg-light-danger d-flex flex-column flex-sm-row w-100 p-5 mb-10" bis_skin_checked="1">
            <i class="ki-duotone ki-pencil fs-2hx text-danger me-4 mb-5 mb-sm-0"><span class="path1"></span><span class="path2"></span></i>

            <div class="d-flex flex-column pe-0 pe-sm-10" bis_skin_checked="1">
                <h4 class="fw-semibold text-danger">{{__('referrals.Errors')}}</h4>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="text-danger">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

            <button type="button" class="position-absolute position-sm-relative m-2 m-sm-0 top-0 end-0 btn btn-icon ms-sm-auto" data-bs-dismiss="alert">
                <i class="ki-duotone ki-cross fs-1 text-danger"><span class="path1"></span><span class="path2"></span></i>
            </button>
        </div>   
    @endif 

    <!--begin::Overview-->
    <div class="row mb-10">
        <!--begin::Col-->
        <div class="col-xl-6 mb-15 mb-xl-0 pe-5">
            <h4 class="mb-0">{{ __('referrals.How_to_use_Referral_Program') }}</h4>

            <p class="fs-6 fw-semibold text-gray-600 py-4 m-0">
                {!! __('referrals.How_to_use_Referral_Program_description') !!}
            </p>

            <a href="#" class="btn btn-light btn-active-light-primary fw-bold"  data-bs-toggle="modal" data-bs-target="#kt_modal_scrollable_1">{{ __('referrals.Get_Started') }}</a>
        </div>
        <!--end::Col-->

        <!--begin::Col-->
        <div class="col-xl-6">
            <h4 class="text-gray-800 mb-0">
                {{ __('referrals.Your_Referral_Link') }}
            </h4>

            <p class="fs-6 fw-semibold text-gray-600 py-4 m-0">
                {!! __('referrals.Your_Referral_Link_description') !!}
            </p>

            <div class="d-flex">
                <input id="kt_referral_link_input" type="text" class="form-control form-control-solid me-3 flex-grow-1" name="search" value="{{ $referralLink }}">

                <button id="kt_referral_program_link_copy_btn" class="btn btn-light btn-active-light-primary fw-bold flex-shrink-0" data-clipboard-target="#kt_referral_link_input">{{ __('referrals.Copy_Link') }}</button>
            </div>
        </div>
        <!--end::Col-->
    </div>
    <!--end::Overview-->

    <!--begin::Stats-->
    @include('referrals::partials.index_statics')
    <!--end::Stats-->

    <!--begin::Info-->
    <p class="fs-5 fw-semibold text-gray-600 py-6">
        {{__('referrals.statics_desciption_long')}}
    </p>
    <!--end::Info-->

    {{-- accounts receivable --}}
    @include('referrals::partials.index_accounts')

    {{-- Withdraw section --}}
    @include('referrals::partials.index_withdraw')

</div>

{{-- @include('referrals::partials.index_referrals_list') --}}

<div class="modal fade" tabindex="-1" id="kt_modal_scrollable_1">
    <div class="modal-dialog modal-dialog-scrollable">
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
                <h5>¡Maximiza tus ganancias con nuestro programa de referidos!</h5>
                <p>¿Quieres ganar dinero extra y ayudar a tus amigos a descubrir whatbox? ¡Nuestro programa de referidos es para ti! Sigue estos sencillos pasos para empezar:</p>
                <p>Obtén tu enlace único: Accede a tu cuenta y copia tu enlace de referido personalizado. Este enlace es tu puerta de entrada a grandes recompensas.</p>
                <p>Comparte tu enlace: ¡Cuéntale a todo el mundo sobre whatbox! Comparte tu enlace en tus redes sociales, por correo electrónico, en grupos de WhatsApp, o incluso en tus historias.</p>
                <p>Sé específico: En lugar de solo compartir el enlace, explica por qué te encanta whatbox y cómo ha mejorado tu vida. ¡Las recomendaciones personales son las más poderosas!</p>
                <p>Crea contenido atractivo: Utiliza imágenes, videos o infografías para hacer que tu enlace destaque en tus publicaciones.</p>
                <p>Ofrece un incentivo adicional: ¿Por qué no organizar un sorteo o concurso entre tus referidos? Esto puede generar más interés y participación.</p>
                <p>Únete a comunidades relevantes: Busca grupos en línea donde puedas compartir tu enlace de forma natural y sin ser demasiado promocional.</p>
                <p>Personaliza tus mensajes: Adapta tu mensaje a cada persona o grupo. ¡Demuestra que realmente te importa!</p>
                <p>¡Recuerda! Cada vez que alguien se registre a través de tu enlace y realice una compra, ¡tú ganarás!</p>                    
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>                    
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.11/clipboard.min.js"></script>
<script>
    // Select elements
    const target = document.getElementById('kt_referral_link_input');
    const button = target.nextElementSibling;

    var clipboard = new ClipboardJS(button, {
        target: target,
        text: function() {
            return target.value;
        }
    });

    // Success action handler
    clipboard.on('success', function(e) {
        const currentLabel = button.innerHTML;

        // Exit label update when already in progress
        if(button.innerHTML === "{{ __('referrals.Copied') }}"){
            return;
        }

        // Update button label
        button.innerHTML = "{{ __('referrals.Copied') }}";

        // Revert button label after 3 seconds
        setTimeout(function(){
            button.innerHTML = currentLabel;
        }, 3000)
    });
</script>