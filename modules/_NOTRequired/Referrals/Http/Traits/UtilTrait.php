<?php

namespace Modules\Referrals\Http\Traits;

trait UtilTrait 
{
    public function getMenuAdminTabs($key_active)
    {
        $menus = [
            "settings" => [
                "label" => trans('referrals.settings'),
                "route" => "referrals_settings.index",
                "active" => ""
            ],
            "account_types" => [
                "label" => trans('referrals.account_types'),
                "route" => "referrals_account_type.index",
                "active" => ""
            ],
            "withdraws" => [
                "label" => trans('referrals.withdraws_requests'),
                "route" => "referrals_withdraws.index",
                "active" => ""
            ],
            // "referrals" => [
            //     "label" => trans('referrals.referrals'),
            //     "route" => "referrals.index",
            //     "active" => ""
            // ]
        ];

        $menus[$key_active]["active"] = "active";

        return $menus; 
    }

    public function authAdminChecker()
    {        
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }
    }

    public function authOwnerChecker()
    {        
        if (!auth()->user()->hasRole('owner')) {
            abort(403, 'Unauthorized action.');
        }
    }
}