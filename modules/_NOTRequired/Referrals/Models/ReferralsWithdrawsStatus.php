<?php

namespace Modules\Referrals\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReferralsWithdrawsStatus extends Model
{
    use HasFactory;

    protected $table = 'referrals_withdraws_status';
    protected $guarded = [];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Referrals\Database\Factories\ReferralsWithdrawsStatus::new();
    }

    protected static function getStatusId($name)
    {
        $model = ReferralsWithdrawsStatus::where('name',$name)->first();
        return $model->id;
    }
}
