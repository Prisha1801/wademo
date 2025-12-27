<?php

namespace Modules\Referrals\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveReferralAccountTypes extends FormRequest
{    
    public function rules()
    {
        $rules = [];
        
        if($this->method() === 'POST'){
            $rules = [
                'name' => 'required|string|max:250',
                'logo' => 'required|image|mimes:png,jpg,jpeg|max:5120',
                'description' => 'required|string',
            ];
        }

        if($this->method() === 'PUT' || $this->method() === 'PATCH'){
            $rules = [
                'name' => 'sometimes|string|max:250',
                'logo' => 'sometimes|image|mimes:png,jpg,jpeg|max:5120',
                'description' => 'sometimes|string',
            ];
        }

        return $rules;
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
            'name' => trans('referrals.name'),
            'logo' => trans('referrals.logo'),
            'description' => trans('referrals.description'),
        ];
    }
}
