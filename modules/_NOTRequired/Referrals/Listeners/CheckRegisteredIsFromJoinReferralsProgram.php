<?php

namespace Modules\Referrals\Listeners;

use Illuminate\Http\Request;
use App\Traits\SendMailTrait;
use Illuminate\Auth\Events\Registered;

use Modules\Referrals\Models\Referrals;
use Modules\Referrals\Models\GlobalSettings;
use Modules\Referrals\Models\ReferralsAccountBalances;

use Exception;

class CheckRegisteredIsFromJoinReferralsProgram
{
    use SendMailTrait;

    protected $request;
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Handle the event.
     *
     * @param Registered $event
     * @return void
     */
    public function handle(Registered $event)
    {   
        if($this->request->session()->has('joinToReferralProgram')){
            //Se busca el referente por el hash
            $referent = Referrals::where('referral_hash', $this->request->session()->get('joinToReferralProgram'))->first();

            //Se verifica que el referente exista
            if($referent !== null)
            {
                //Asignando el id al referente
                Referrals::create([
                    "client_id" => $event->user->id,
                    "referral_by" => $referent->id
                ]);
                
                $this->request->session()->forget('joinToReferralProgram');

                //TODO enviar correo
                try {                    
                    $data = [
                        "referent" => $referent, 
                        "referrer" => $event->user
                    ];
                    if (isMailSetupValid()) {
                        $this->sendmail($referent->email, 'referrals::emails.new_referral_mail', $data);
                    }
                } catch (Exception $e) {
                    info($e);
                }
            }            
        }
    }
}
