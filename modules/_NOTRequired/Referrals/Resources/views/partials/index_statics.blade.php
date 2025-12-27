<div class="row">
    <!--begin::Col-->
    <div class="col">
        <div class="card card-dashed flex-center min-w-175px my-3 p-6">
            <span class="fs-4 fw-semibold text-info pb-1 px-2">{{__('referrals.Net_Earnings')}}</span>
            <span class="fs-lg-2tx fw-bold d-flex justify-content-center">
                <span data-kt-countup="true" data-kt-countup-value="{{ $statics['total'] }}" class="counted" data-kt-initialized="1">{{ Number::currency($statics['total']) }}</span>
            </span>
        </div>
    </div>
    <!--end::Col-->

    <!--begin::Col-->
    <div class="col">
        <div class="card card-dashed flex-center min-w-175px my-3 p-6">
            <span class="fs-4 fw-semibold text-success pb-1 px-2">{{__('referrals.Balance')}}</span>
            <span class="fs-lg-2tx fw-bold d-flex justify-content-center">
                <span data-kt-countup="true" data-kt-countup-value="{{ $statics['balance'] }}" class="counted" data-kt-initialized="1">{{ Number::currency($statics['balance']) }}</span>
            </span>
        </div>
    </div>
    <!--end::Col-->

    <!--begin::Col-->
    <div class="col">
        <div class="card card-dashed flex-center min-w-175px my-3 p-6">
            <span class="fs-4 fw-semibold text-danger pb-1 px-2">{{__('referrals.Monthly_Revenue')}}</span>
            <span class="fs-lg-2tx fw-bold d-flex justify-content-center">
                <span data-kt-countup="true" data-kt-countup-value="{{ $statics['mbr'] }}" class="counted" data-kt-initialized="1">{{ Number::currency($statics['mbr']) }}</span>
            </span>
        </div>
    </div>
    <!--end::Col-->

    <!--begin::Col-->
    <div class="col">
        <div class="card card-dashed flex-center min-w-175px my-3 p-6">
            <span class="fs-4 fw-semibold text-primary pb-1 px-2">{{__('referrals.Monthly_Revenue')}}</span>
            <span class="fs-lg-2tx fw-bold d-flex justify-content-center">
                <span data-kt-countup="true" data-kt-countup-value="{{ $statics['arr'] }}" class="counted" data-kt-initialized="1">{{ Number::currency($statics['arr']) }}</span>
            </span>
        </div>
    </div>
    <!--end::Col-->
</div>