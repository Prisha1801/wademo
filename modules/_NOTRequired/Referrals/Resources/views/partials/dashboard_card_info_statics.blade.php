    <!--begin::Card widget 18-->
    <div class="card card-flush mb-4">
        <!--begin::Body-->
        <div class="card-body py-9">
            <!--begin::Row-->
            <div class="row gx-9 h-100">
                <!--begin::Col-->
                <div class="col-12">
                    <!--begin::Wrapper-->
                    <div class="d-flex flex-column h-100">
                        <!--begin::Header-->
                        <div class="mb-7">
                            <div class="d-flex flex-stack mb-6">
                                <div class="flex-shrink-0 me-5">
                                    <span class="text-gray-800 fs-1 fw-bold">{{ __('referrals.Referral_Program') }}</span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between flex-wrap d-grid gap-2">
                                <!--begin::Item-->
                                <div class="d-flex align-items-center me-5 me-xl-13">
                                    <!--begin::Symbol-->
                                    <div class="symbol symbol-30px symbol-circle me-3">
                                        <span class="symbol-label bg-primary text-white">
                                            <i class="bi bi-cash-stack text-white"></i>
                                        </span>
                                    </div>
                                    <!--end::Symbol-->

                                    <!--begin::Info-->

                                    <div class="m-0">
                                        <span class="fw-semibold text-gray-500 d-block fs-8">{{ __('referrals.Balance') }}</span>
                                        <span class="fw-bold text-gray-800 fs-7">{{ Number::currency($referrals['data']['statics']['balance']) }}</span>
                                    </div>
                                    <!--end::Info-->
                                </div>
                                <!--end::Item-->

                                <!--begin::Item-->
                                <div class="d-flex align-items-center">
                                    <!--begin::Symbol-->
                                    <div class="symbol symbol-30px symbol-circle me-3">
                                        <span class="symbol-label bg-success">
                                            <i class="bi bi-graph-up text-white"></i>
                                        </span>
                                    </div>
                                    <!--end::Symbol-->

                                    <!--begin::Info-->

                                    <div class="m-0">
                                        <span class="fw-semibold text-gray-500 d-block fs-8">{{ __('referrals.Net_Earnings') }}</span>

                                        <span class="fw-bold text-gray-800 fs-7">{{ Number::currency($referrals['data']['statics']['balance']) }}</span>
                                    </div>
                                    <!--end::Info-->
                                </div>
                                <!--end::Item-->
                            </div>
                            <!--end::Items-->
                        </div>
                        <!--end::Header-->

                        <!--begin::Body-->
                        <div class="mb-6">
                            <!--begin::Text-->
                            <div class="d-flex flex-column mb-3 border border-gray-300 border-dashed rounded p-2">
                                <h4 class="text-gray-800 mb-0">
                                    {{ __('referrals.Your_Referral_Link') }}
                                </h4>

                                <p class="fs-6 fw-semibold text-gray-600 py-4 m-0">
                                    {!! __('referrals.Your_Referral_Link_description') !!}
                                </p>

                                <button id="kt_referral_program_link_copy_btn" class="btn btn-light-primary btn-active-primary fw-bold flex-shrink-0" data-clipboard-target="#kt_referral_link_input">{{ __('referrals.Copy_Link') }}</button>


                                <div class="d-flex">
                                    <input id="kt_referral_link_input" type="text" class="form-control form-control-solid me-3 flex-grow-1" name="search" value="{{ $referrals['data']['referralLink'] }}">
                                </div>
                            </div>
                            <!--end::Text-->

                            <!--begin::Stats-->
                            <div class="d-flex">
                                <!--begin::Stat-->
                                <div class="border border-gray-300 border-dashed rounded min-w-100px w-100 py-2 px-4 me-6 mb-3">
                                    <!--begin::Date-->
                                    <span class="fs-6 text-gray-700 fw-bold">{{ Number::currency($referrals['data']['statics']['mbr']) }}</span>
                                    <!--end::Date-->

                                    <!--begin::Label-->
                                    <div class="fw-semibold text-gray-500">{{ __('referrals.Monthly_Revenue') }}</div>
                                    <!--end::Label-->
                                </div>
                                <!--end::Stat-->

                                <!--begin::Stat-->
                                <div class="border border-gray-300 border-dashed rounded min-w-100px w-100 py-2 px-4 mb-3 text-end">
                                    <!--begin::Number-->
                                    <span class="fs-6 text-gray-700 fw-bold">{{ Number::currency($referrals['data']['statics']['arr']) }}</span>
                                    <!--end::Number-->

                                    <!--begin::Label-->
                                    <div class="fw-semibold text-gray-500">{{ __('referrals.Annual_Revenue') }}</div>
                                    <!--end::Label-->
                                </div>
                                <!--end::Stat-->
                            </div>
                            <!--end::Stats-->
                        </div>
                        <!--end::Body-->

                        <!--begin::Footer-->
                        <div class="col-12 d-flex justify-content-end mt-auto bd-highlight">

                            <!--begin::Actions-->
                            <a href="{{route('referrals.index')}}" class="text-primary opacity-75-hover fs-6 fw-semibold">
                                {{ __('referrals.View_Referral_Program') }}

                                <i class="ki-duotone ki-exit-right-corner fs-4 ms-1"><span class="path1"></span><span class="path2"></span></i>
                            </a>
                            <!--end::Actions-->
                        </div>
                        <!--end::Footer-->
                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->
        </div>
        <!--end::Body-->
    </div>
    <!--end::Card widget 18-->



<script>
window.addEventListener("DOMContentLoaded", (event) => {
    function loadScript() {
        var script = document.createElement('script');
        script.type = 'text/javascript';
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.11/clipboard.min.js';
        document.body.appendChild(script);
    }

    // Select elements
    const target = document.getElementById('kt_referral_link_input');
    const button = document.getElementById('kt_referral_program_link_copy_btn');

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
        if(button.innerHTML === '{{ __("referrals.Copied") }}'){
            return;
        }

        // Update button label
        button.innerHTML = '{{ __("referrals.Copied") }}';

        // Revert button label after 3 seconds
        setTimeout(function(){
            button.innerHTML = currentLabel;
        }, 3000)
    });

    loadScript();
});
</script>
