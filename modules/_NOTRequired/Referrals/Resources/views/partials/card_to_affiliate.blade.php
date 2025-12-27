
    <!--begin::Engage widget 1-->
    <div class="card bg-black mb-4" dir="ltr">
        <!--begin::Body-->
        <div class="card-body d-flex flex-column flex-center">
            <!--begin::Heading-->
            <div class="mb-2">
                <!--begin::Title-->
                <span class="fw-bolder">
                    @if(isset($referrals['data']['subscription_reward_amount']) && is_numeric($referrals['data']['subscription_reward_amount']))
                        ¡{{ __('referrals.title_to_affiliate') }} {{ Number::currency($referrals['data']['subscription_reward_amount']) }}!
                    @else
                        ¡{{ __('referrals.title_to_affiliate') }} {{ Number::currency(0) }}!
                    @endif
                </span>
                <p class="fw-semibold text-white text-center">{{ __('referrals.paragraph_to_affiliate') }}</p>
                <!--end::Title-->

                <!--begin::Illustration-->
                <div class="py-10 text-center">
                    <img src="{{asset('Metronic/assets/media/svg/illustrations/easy/1.svg')}}" class="theme-light-show w-200px" alt="">
                    <img src="{{asset('Metronic/assets/media/svg/illustrations/easy/1-dark.svg')}}" class="theme-dark-show w-200px" alt="">
                </div>
                <!--end::Illustration-->
            </div>
            <!--end::Heading-->

            <div class="text-center">
                <a class="btn btn-sm bg-white btn-color-gray-800 me-2" href="{{route('referrals.index')}}">{{ __('referrals.Get_Started') }}</a>
                <!--end::Link-->

                <!--begin::Link-->
                <a class="btn btn-sm bg-white btn-color-white bg-opacity-20"
                    data-fslightbox="lightbox-youtube"
                    href="https://www.youtube.com/watch?v=SnUBb-FAlCY"
                >{{ __('referrals.Quick_Guide') }}</a>
                <!--end::Link-->

            </div>
            <!--end::Illustration-->
        </div>
    </div>
    <!--end::Body-->

<!--end::Engage widget 1-->
<script>
    window.addEventListener("DOMContentLoaded", (event) => {
        function loadScript() {
            var script = document.createElement('script');
            script.type = 'text/javascript';
            script.src = '{{ asset('Metronic/assets') }}/plugins/custom/fslightbox/fslightbox.bundle.js';
            document.body.appendChild(script);
        }

        loadScript();
    });
</script>

