<?php

namespace Modules\Referrals\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

use Modules\Referrals\Http\Traits\UtilTrait;

use App\Models\User;

use Modules\Referrals\Models\ReferralsWithdraws;
use Modules\Referrals\Models\ReferralAccountsData;
use Modules\Referrals\Models\ReferralsWithdrawsNotes;
use Modules\Referrals\Models\ReferralsWithdrawsStatus;
use Modules\Referrals\Http\Requests\ReferralsWithdrawRequest;

class ReferralsWithdrawsController extends Controller
{
    use UtilTrait;
    
    public function index()
    {
        $this->authAdminChecker();

        $model = ReferralsWithdraws::query();

        return view('referrals::admin.withdraws.index',[
            "tabs" => $this->getMenuAdminTabs('withdraws'),
            "referrals_withdraws" => $model->latest()->paginate()
        ]);
    }

    public function show(Request $request, $id)
    {        
        $model = ReferralsWithdraws::findOrFail($id);

        if($model->client_id != auth()->user()->id){
            abort(403, 'Unauthorized action.');
        }

        $data = [            
            'referrals_withdraw' => $model,
            'client' => User::findOrFail($model->client_id),
            'account_data' => ReferralAccountsData::findOrFail($model->accounts_data_id),
            'statuses' => ReferralsWithdrawsStatus::all(),
        ];
        

        return view('referrals::withdraws.show_modal', $data);
    }


    public function edit($id)
    {
        $this->authAdminChecker();

        $model = ReferralsWithdraws::findOrFail($id);

        return view('referrals::admin.withdraws.edit', [
            'referrals_withdraw' => $model,
            'client' => User::findOrFail($model->client_id),
            'account_data' => ReferralAccountsData::findOrFail($model->accounts_data_id),
            'statuses' => ReferralsWithdrawsStatus::all(),
        ]);
    }

    public function update(ReferralsWithdrawRequest $request, $id)
    {
        $this->authAdminChecker();

        $model = ReferralsWithdraws::findOrFail($id);

        $data = [];
        $data['status_id'] = $request->status_id;

        if($request->has('voucher_of_payment')){
            //status complete
            if($request->status_id == 3){
                $fileName = time().'.'.$request->voucher_of_payment->extension();
                $filePath = $request->voucher_of_payment->storeAs('public', $fileName);
                $data['voucher_of_payment'] = $filePath;
            }
        }

        $model->update($data);
        
        if($request->has('note')){
            if($request->note !== null){
                $data = [
                    'referrals_withdraws_id' => $id,
                    'user_id' => auth()->user()->id,
                    'note' => $request->note
                ];
                ReferralsWithdrawsNotes::create($data);
            }            
        }

        return redirect()->route('referrals_withdraws.edit',['id' => $id])->with('status', 'Withdrawal request was updated');
    }

}
