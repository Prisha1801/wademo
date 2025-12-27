<?php

namespace Modules\Referrals\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

use Modules\Referrals\Http\Requests\GlobalSettingsRequest;
use Modules\Referrals\Http\Traits\UtilTrait;
use Modules\Referrals\Models\GlobalSettings;

class GlobalSettingsController extends Controller
{
    use UtilTrait;

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $this->authAdminChecker();

        //Minimum withdrawal amount
        return view('referrals::admin.settings',[
            "tabs" => $this->getMenuAdminTabs('settings'),
            "minimum_withdrawal_amount" => GlobalSettings::getConfig("minimum_withdrawal_amount"),
            "subscription_reward_amount" => GlobalSettings::getConfig("subscription_reward_amount"),
            "commission_percentage" => GlobalSettings::getConfig("commission_percentage"),
            "withdrawal_commission" => GlobalSettings::getConfig("withdrawal_commission"),
            "enable_reward_for_joining" => GlobalSettings::getConfig("enable_reward_for_joining"),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(GlobalSettingsRequest $request)
    {
        $this->authAdminChecker();
        
        GlobalSettings::setConfig("minimum_withdrawal_amount", $request["minimum_withdrawal_amount"]);
        GlobalSettings::setConfig("subscription_reward_amount", $request["subscription_reward_amount"]);
        GlobalSettings::setConfig("commission_percentage", $request["commission_percentage"]);
        GlobalSettings::setConfig("withdrawal_commission", $request["withdrawal_commission"]);
        GlobalSettings::setConfig("enable_reward_for_joining", $request["enable_reward_for_joining"]);  

        return redirect()->route('referrals_settings.index');
    }
    
}
