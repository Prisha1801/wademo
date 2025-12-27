<?php

namespace Modules\Referrals\Http\Controllers;

use App\Models\User;
use Modules\Contacts\Models\Contact;
use Modules\Contacts\Models\Country;
use App\Models\SubscriptionTransactionLog;
use App\Http\Controllers\SubscriptionController;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

use Modules\Referrals\Http\Resources\ReferralResource;
use Modules\Referrals\Http\Resources\ReferralsWithdrawsResource;

use Modules\Referrals\Models\Referrals;
use Modules\Referrals\Models\GlobalSettings;
use Modules\Referrals\Models\ReferralsWithdraws;
use Modules\Referrals\Models\ReferralAccountTypes;
use Modules\Referrals\Models\ReferralAccountsData;
use Modules\Referrals\Models\ReferralsAccountBalances;

use Modules\Referrals\Http\Traits\UtilTrait;

class ReferralController extends Controller
{
    use UtilTrait;

    protected $subscriptionController;

    public function __construct(SubscriptionController $subscriptionController)
    {
        $this->subscriptionController = $subscriptionController;
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        //The current logged in user
        $currentUser = auth()->user();

        $data = [];
        
        if ($currentUser->hasRole('owner')) 
        {
            $referent = Referrals::where('client_id', $currentUser->id)->whereNotNull('referral_hash')->first();
            
            //client is affiliated with the referral system TODO
            $data['isUserAffiliate'] = $referent !== null ? true : false;

            $data['subs_data'] = $this->getUserProfileInfo();
            $data['user'] = $currentUser;
            $data['countries'] = Country::all();

            $data["minimum_withdrawal_amount"] = GlobalSettings::getConfig("minimum_withdrawal_amount");
            $data["subscription_reward_amount"] = GlobalSettings::getConfig("subscription_reward_amount");
            $data["commission_percentage"] = GlobalSettings::getConfig("commission_percentage");
            $data["withdrawal_commission"] = GlobalSettings::getConfig("withdrawal_commission");

            if($referent !== null){
                //Statics balances
                $data['statics'] = ReferralsAccountBalances::statisticsProfits();

                //Referral Link
                $data['referralLink'] = route('referrals.referrallink', ['refid' => $referent->referral_hash ]);

                $data['accounts'] = ReferralAccountsData::where('client_id', $currentUser->id)->get();
                $data['accounts_types'] = ReferralAccountTypes::where('enable', true)->get();


                $data["minimum_withdrawal_amount"] = GlobalSettings::getConfig("minimum_withdrawal_amount");
                $data["subscription_reward_amount"] = GlobalSettings::getConfig("subscription_reward_amount");
                $data["commission_percentage"] = GlobalSettings::getConfig("commission_percentage");

                $data["withdrawal_commission"] = GlobalSettings::getConfig("withdrawal_commission");
                
                $data["minimum_withdrawal_amount"] = GlobalSettings::getConfig("minimum_withdrawal_amount");
                $data["subscription_reward_amount"] = GlobalSettings::getConfig("subscription_reward_amount");
                $data["commission_percentage"] = GlobalSettings::getConfig("commission_percentage");

                $data["withdrawal_commission"] = GlobalSettings::getConfig("withdrawal_commission");
                $data['max_withdrawal_amount'] = ReferralsAccountBalances::balance();

                //habilita el retiro de dinero                
                $data['withdraw_enable'] = ReferralsAccountBalances::balance() > $data["minimum_withdrawal_amount"] && $data['accounts']->count() > 0 ? 'enable' : 'disabled';
                
                $data['withdraw_msj'] = ReferralsAccountBalances::balance() < $data["minimum_withdrawal_amount"] ? trans('referrals.earnings_minimum_withdrawal') : '';
                $data['withdraw_msj'] .= count($data['accounts']) == 0 ? '<br/> ' . trans('referrals.you_must_add_a_bank_account') : '';                

                //referidos del cliente
                $referrals = Referrals::query();
                $referrals->where('referral_by', $referent->id);
                $data['referrals'] = ReferralResource::collection($referrals->paginate(10, '*', 'referrals'));

                //solicitudes de retiro 
                $referralsWithdraws = ReferralsWithdraws::query();
                $referralsWithdraws->where('client_id', $currentUser->id);
                $data['referrals_withdraws'] = ReferralsWithdrawsResource::collection($referralsWithdraws->paginate(10, '*', 'referrals'));
            }

            return view('referrals::referrals.index', $data);
        }

        if ($currentUser->hasRole('admin'))
        {
            $data['tabs'] = $this->getMenuAdminTabs('settings');
            return view('referrals::admin.referrals.index', $data);
        }
    }

    public function joinToReferralProgram()
    {
        $this->authOwnerChecker();
        
        $currentUser = auth()->user();

        //verifica si el usuario es un referido
        $model = Referrals::where('client_id', $currentUser->id)->first();

        //no es referido ni referente -- crear afiliación
        if($model === null){
            $model = Referrals::create([
                "client_id" => $currentUser->id,
                "referral_hash" =>  str()->random() 
            ]);
        }

        if(GlobalSettings::getConfig("enable_reward_for_joining") == 'true'){
            ReferralsAccountBalances::create([
                "client_id" => $currentUser->id,
                "amount" => GlobalSettings::getConfig("subscription_reward_amount"),
                "type" => "Entry",
                "status" => 'Complete',
                "transaction_detail" => trans("referrals.subscription_reward_amount")
            ]);
        }

        return redirect()->route('referrals.index');
    }

    public function proccessReferralLink(Request $request)
    {        
        $referent = Referrals::where('referral_hash', $request->refid)->first();
       
        if($referent !== null){            
            
            $request->session()->put('joinToReferralProgram', $referent->referral_hash);
           
        }else{
            abort(404);
        }        

        return redirect()->route('register');
    }

    private function getUserProfileInfo(){        
        $company            = auth()->user()->getCurrentCompany();
        $Subscription       = $company->activeSubscription;
        $billingHistory = [];
        if ($company->stripe_customer_id) {
            $billingHistory = $this->subscriptionController->getCustomerPaymentsAndInvoice($company->stripe_customer_id);
        }
        $log_details        = SubscriptionTransactionLog::where('company_id', $company->id)->latest()->paginate(10);
        $total_team         = User::where('company_id', $company->id)->where('status', 1)->count();
        $total_contacts     = Contact::where('company_id', $company->id)->where('status', 1)->count();
        $teams_remaining    = $Subscription->team_limit ?? 0    - $total_team;
        $contacts_remaining = $Subscription->contact_limit ?? 0 - $total_contacts;
        
        $data               = [
            'company'             => $company,
            'team_remaining'      => $teams_remaining,
            'contact_remaining'   => $contacts_remaining,
            'active_subscription' => $company->activeSubscription,
            'log_detail'          => $log_details,
            'billingHistory'      => $billingHistory,
        ];

        return $data;
    }
}
