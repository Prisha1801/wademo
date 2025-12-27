<?php

namespace Modules\Referrals\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Referrals\Models\GlobalSettings;
use Modules\Referrals\Models\ReferralsAccountBalances;

class ReferralsWithdrawRequest extends FormRequest
{
    public function rules()
    {
        $rules = [];
        
        $min_withdrawal_amount = GlobalSettings::getConfig("minimum_withdrawal_amount");
        $max_withdrawal_amount = ReferralsAccountBalances::balance();        

        if($this->method() === 'POST'){
            $rules = [
                'accounts_data_id' => 'required|integer|exists:referral_accounts_data,id',
                'amount' => "required|numeric|between:{$min_withdrawal_amount},{$max_withdrawal_amount}",
            ];
        }

        if($this->method() === 'PUT' || $this->method() === 'PASH'){
            $rules = [
                'status_id' => 'sometimes|integer|exists:referrals_withdraws_status,id',
                'voucher_of_payment' => 'sometimes|mimes:png,jpg,jpeg,pdf|max:5120',
                'note' => 'nullable|string',
            ];    
        }

        return $rules;
    }


    public function authorize()
    {
        return true;
    }

}
