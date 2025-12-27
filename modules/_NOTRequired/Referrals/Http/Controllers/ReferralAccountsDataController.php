<?php

namespace Modules\Referrals\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

use Modules\Referrals\Models\ReferralAccountsData;

class ReferralAccountsDataController extends Controller
{

    public function index()
    {
        return view('referrals::index');
    }

    public function store(Request $request)
    {   
        ReferralAccountsData::create($request->only(['account_type_id', 'name', 'email', 'dni', 'bank_name', 'bank_number', 'routing_number', 'client_id']));
        
        return redirect()->route('referrals.index')->with('status', 'New account was added');;
    }


    public function update(Request $request, $id)
    {
        $model = ReferralAccountsData::where('id', $id)->where('client_id', auth()->user()->id)->first();        
        
        if($model !== null){
            $model->update($request->only(['name', 'email', 'dni', 'bank_name', 'bank_number', 'routing_number']));
        }
        
        return redirect()->route('referrals.index')->with('status', 'Account was updated');
    }


    public function destroy($id)
    {
        $model = ReferralAccountsData::where('id', $id)->where('client_id', auth()->user()->id)->first();        
        
        if($model !== null){
            $model->delete();
        }
        
        return redirect()->route('referrals.index');
    }
}
