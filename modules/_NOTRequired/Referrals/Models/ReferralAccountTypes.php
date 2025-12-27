<?php

namespace Modules\Referrals\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReferralAccountTypes extends Model
{
    use HasFactory;

    protected $table = 'referral_account_types';
    protected $guarded = [];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Referrals\Database\Factories\ReferralAccountTypes::new();
    }
}
