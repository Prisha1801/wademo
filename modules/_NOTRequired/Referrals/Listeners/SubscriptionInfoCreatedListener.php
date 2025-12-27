<?php

namespace Modules\Referrals\Listeners;

use App\Models\Company;
use App\Events\SubscriptionInfoCreatedEvent;

use Modules\Referrals\Models\Referrals;
use Modules\Referrals\Models\GlobalSettings;
use Modules\Referrals\Models\ReferralsAccountBalances;

class SubscriptionInfoCreatedListener
{    
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(SubscriptionInfoCreatedEvent $event)
    {
        //obtener los datos de la subscricpcion 
        $company = Company::where('id', $event->subscription_Info->company_id)->first();
        $client = $company->user;

        //buscar el client id en la tabla referrals para ver si es un referido,
        $referral = Referrals::where('client_id', $client->id)->whereNotNull('referral_by')->first();

        //verifica que el pago venga de un referido
        if($referral != null){

            $referent = Referrals::where('id', $referral->referral_by)->first();
            
            if($referent != null){

                //Calcular recompensa en base al porcentaje de comision
                $amount = $event->subscription_Info->amount_paid;
                $percentage = GlobalSettings::getConfig("commission_percentage");
                
                $reward = ($amount * $percentage) / 100;

                // Guardar la recompensa del referente en la tabla referrals_account_balances
                ReferralsAccountBalances::create([
                    "client_id" => $referent->client_id,
                    "referral_id" => $client->id,
                    "amount" => $reward,
                    "type" => 'Entry',
                    "status" => 'Complete',
                    "subscriptions_info_id" => $event->subscription_Info->id
                ]);
            }
        }
    }
}
