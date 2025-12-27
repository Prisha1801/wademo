<?php

namespace Modules\Referrals\Database\Seeds;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Modules\Referrals\Models\ReferralsWithdrawsStatus;

class ReferralsWithdrawsStatusSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        ReferralsWithdrawsStatus::create([
            'name' => 'Recibida'
        ]);

        ReferralsWithdrawsStatus::create([
            'name' => 'En proceso'
        ]);

        ReferralsWithdrawsStatus::create([
            'name' => 'Completada'
        ]);

        Model::reguard();
    }
}
