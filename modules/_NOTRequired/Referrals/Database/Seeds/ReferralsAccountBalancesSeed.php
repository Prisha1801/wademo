<?php

namespace Modules\Referrals\Database\Seeds;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Modules\Referrals\Models\Referrals;
use Modules\Referrals\Models\ReferralsAccountBalances;

class ReferralsAccountBalancesSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        //creando referente
        $referral = Referrals::create([
            "client_id" => 2,
            "referral_hash" =>  str()->random() 
        ]);

        //creando referidos
        Referrals::create([
            "client_id" => 42,
            "referral_by" => $referral->id
        ]);
        Referrals::create([
            "client_id" => 45,
            "referral_by" => $referral->id
        ]);
        Referrals::create([
            "client_id" => 44,
            "referral_by" => $referral->id
        ]);

        //ingresos
        ReferralsAccountBalances::create([
            "client_id" => 2,
            "referral_id" => 45,
            "amount" => 10.00,
            "type" => 'Entry',
            "status" => 'Complete',
        ]);

        ReferralsAccountBalances::create([
            "client_id" => 2,
            "referral_id" => 44,
            "amount" => 25.00,
            "type" => 'Entry',
            "status" => 'Complete',
        ]);

        ReferralsAccountBalances::create([
            "client_id" => 2,
            "referral_id" => 42,
            "amount" => 15.00,
            "type" => 'Entry',
            "status" => 'Complete',
        ]);

        ReferralsAccountBalances::create([
            "client_id" => 2,
            "referral_id" => 45,
            "amount" => 25.00,
            "type" => 'Entry',
            "status" => 'Complete',
        ]);

        ReferralsAccountBalances::create([
            "client_id" => 2,
            "referral_id" => 44,
            "amount" => 10.00,
            "type" => 'Entry',
            "status" => 'Complete',
        ]);

        Model::reguard();
    }
}
