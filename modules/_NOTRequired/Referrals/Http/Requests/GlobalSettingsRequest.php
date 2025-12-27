<?php

namespace Modules\Referrals\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GlobalSettingsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "minimum_withdrawal_amount" => "required|numeric|between:0,9999999999.99", 
            // "subscription_reward_amount" => "required|numeric|between:0,9999999999.99", 
            "commission_percentage" => "required|numeric|between:0,100.00",
            "withdrawal_commission" => "required|numeric|between:0,9999999999.99",
            "enable_reward_for_joining" => "required"
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function attributes()
    {
        return [
            "minimum_withdrawal_amount" => trans('referrals.minimum_withdrawal_amount'), 
            "subscription_reward_amount" => trans('referrals.subscription_reward_amount'), 
            "commission_percentage" => trans('referrals.commission_percentage'),
            "withdrawal_commission" => trans('referrals.withdrawal_commission'),
            "enable_reward_for_joining" => trans('referrals.enable_reward_for_joining')
        ];
    }
}
