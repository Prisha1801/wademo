<?php

namespace Modules\Referrals\Models;

use App\Models\User;
use App\Models\Subscription_Info;
use Modules\Referrals\Models\GlobalSettings;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReferralsAccountBalances extends Model
{
    use HasFactory;

    protected $table = 'referrals_account_balances';
    protected $guarded = [];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Referrals\Database\Factories\ReferralsAccountBalances::new();
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function referralsWithdraws(): BelongsTo
    {
        return $this->belongsTo(ReferralsWithdraws::class, 'referrals_withdraws_id');
    }

    public function subscriptionInfo(): BelongsTo
    {
        return $this->belongsTo(Subscription_Info::class, 'subscriptions_info_id');
    }

    protected static function statisticsProfits()
    {
        $data = [];
        $data['total'] = ReferralsAccountBalances::where('client_id', auth()->user()->id)->where('type', "Entry")->get()->sum("amount");
        $data['balance'] = $data['total'] - ReferralsAccountBalances::where('client_id', auth()->user()->id)->where('type', "Payment")->get()->sum("amount");
        //$data['avg'] = ReferralsAccountBalances::where('client_id', 2)->where('type', "Entry")->whereYear('created_at', Carbon::now()->year)->whereMonth('created_at', Carbon::now()->month)->get()->sum("amount");
        //TODO Promedio mensual de ganancias generadas por comisiones de los referidos.
        $data['mbr'] = self::mbr();
        //TODO Muestra el total ganado del mes actual por comisiones de los referidos.
        $data['arr'] = self::arr();
        return $data;
    }

    protected static function balance()
    {
        $total = ReferralsAccountBalances::where('client_id', auth()->user()->id)->where('type', "Entry")->get()->sum("amount");
        $total -= ReferralsAccountBalances::where('client_id', auth()->user()->id)->where('type', "Payment")->get()->sum("amount");
        
        return $total;
    }

    //MonthlyRevenue (MRR)
    public static function mbr()
    {
        $referent = Referrals::where('client_id', auth()->user()->id)->first();

        $referrals = Referrals::where('referral_by', $referent->id)->get();

        $mbr = 0;
        foreach($referrals as $referral)
        {
            $client = User::where('id', $referral->client_id)->first();

            if ($client->activeSubscription) {
                // period = 1 --> plan mensual
                if($client->plan->period == 1)
                {
                    //Calcular recompensa en base al porcentaje de comision
                    $amount = $client->activeSubscription->price;
                    $percentage = GlobalSettings::getConfig("commission_percentage");
                    
                    $mbr += (($amount * $percentage) / 100);
                }
            }            
        }
        return $mbr;
    }

    //Annual Revenue (ARR)
    public static function arr()
    {
        $referent = Referrals::where('client_id', auth()->user()->id)->first();

        $referrals = Referrals::where('referral_by', $referent->id)->get();

        $mbr = 0;
        foreach($referrals as $referral)
        {
            $client = User::where('id', $referral->client_id)->first();

            if ($client->activeSubscription) 
            {
                //Calcular recompensa en base al porcentaje de comision
                $amount = $client->activeSubscription->price;
                $percentage = GlobalSettings::getConfig("commission_percentage");

                // period = 1 --> plan mensual
                if($client->plan->period == 1){   
                    $mbr += ( (($amount * $percentage) / 100) * 12);
                } 
                // period = 2 --> plan anual
                else if($client->plan->period == 2){
                    $mbr += (($amount * $percentage) / 100);
                }
            }            
        }
        return $mbr;
    }
}
