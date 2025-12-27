<?php

namespace Modules\Referrals\Database\Seeds;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class ReferralsDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call(GlobalSettingsSeed::class);
        $this->call(ReferralsWithdrawsStatusSeed::class);
        $this->call(ReferralAccountTypesSeed::class);
        //$this->call(ReferralsAccountBalancesSeed::class);

        Model::reguard();
    }
}
