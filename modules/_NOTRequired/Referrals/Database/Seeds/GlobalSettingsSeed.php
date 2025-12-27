<?php

namespace Modules\Referrals\Database\Seeds;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Modules\Referrals\Models\GlobalSettings;

class GlobalSettingsSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();        

        GlobalSettings::create(['key' => 'minimum_withdrawal_amount', 'value' => '100']);
        GlobalSettings::create(['key' => 'subscription_reward_amount', 'value' => '20']);
        GlobalSettings::create(['key' => 'commission_percentage', 'value' => '10']);
        GlobalSettings::create(['key' => 'withdrawal_commission', 'value' => '15']);
        GlobalSettings::create(['key' => 'enable_reward_for_joining', 'value' => 'true']);

        Model::reguard();
    }
}

