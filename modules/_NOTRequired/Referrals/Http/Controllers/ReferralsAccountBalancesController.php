<?php

namespace Modules\Referrals\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

use Modules\Referrals\Models\GlobalSettings;
use Modules\Referrals\Models\ReferralsWithdraws;
use Modules\Referrals\Models\ReferralsWithdrawsStatus;
use Modules\Referrals\Models\ReferralsAccountBalances;
use Modules\Referrals\Http\Requests\ReferralsWithdrawRequest;

class ReferralsAccountBalancesController extends Controller
{    
    public function index()
    {
        return view('referrals::index');
    }
    
    public function create()
    {
        return view('referrals::create');
    }

    public function store(ReferralsWithdrawRequest $request)
    {
        $withdrawal_commission = GlobalSettings::getConfig("withdrawal_commission");

        $data = [
            'accounts_data_id' => $request->accounts_data_id,
            'withdraw_amount' => $request->amount,
            'withdrawal_commission' => $withdrawal_commission,
            'withdraw_amount_total' => $request->amount - $withdrawal_commission,
            'client_id' => auth()->user()->id,
            'status_id' => ReferralsWithdrawsStatus::getStatusId('Recibida'),            
        ];

        $model = ReferralsWithdraws::create($data);

        ReferralsAccountBalances::create([
            "client_id" => $model->client_id,
            "amount" => $request->amount,
            "type" => 'Payment',
            "status" => 'Pending',
            "referrals_withdraws_id" => $model->id,
        ]);

        return redirect()->route('referrals.index')->with('status', 'Withdrawal request was added');
    }

    public function show($id)
    {
        return view('referrals::show');
    }

    public function edit($id)
    {
        return view('referrals::edit');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
