<?php

namespace Modules\Referrals\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReferralAccountsData extends Model
{
    use HasFactory;

    protected $table = 'referral_accounts_data';
    protected $guarded = [];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Referrals\Database\Factories\ReferralAccountsData::new();
    }

    public function referralAccountType(): BelongsTo
    {
        return $this->belongsTo(ReferralAccountTypes::class, 'account_type_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
