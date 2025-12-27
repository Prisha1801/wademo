<?php

namespace Modules\Referrals\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Referrals\Models\Referrals;
use Modules\Referrals\Models\GlobalSettings;
use Modules\Referrals\Models\ReferralsAccountBalances;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        //The current logged in user
        $currentUser = auth()->user();

        $data = [];

        if ($currentUser->hasRole('admin')) 
        {

        } 

        if ($currentUser->hasRole('owner')) 
        {
            $referent = Referrals::where('client_id', $currentUser->id)->first();

            //client is not affiliated with the referral system
            $data['showBtnToAffiliate'] = $referent === null ? true : false;

            if($referent !== null){
                //Statics balances
                $data['statics'] = ReferralsAccountBalances::statisticsProfits();

                //Referral Link
                $data['referralLink'] = route('referrals.referrallink', ['refid' => $referent->referral_hash ]);
            }else{
                //subscription reward amount
                $data['subscription_reward_amount'] = GlobalSettings::getConfig('subscription_reward_amount');
            }
            
        } 


        return [
            'data' => $data
        ];
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('referrals::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('referrals::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('referrals::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
