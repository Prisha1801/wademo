<?php

namespace Modules\Referrals\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReferralsWithdraws extends Model
{
    use HasFactory;

    protected $table = 'referrals_withdraws';
    protected $guarded = [];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Referrals\Database\Factories\ReferralsWithdraws::new();
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(ReferralsWithdrawsStatus::class, 'status_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function referralAccountsData(): BelongsTo
    {
        return $this->belongsTo(ReferralAccountsData::class, 'accounts_data_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ReferralsWithdrawsNotes::class, 'referrals_withdraws_id', 'id');
    }

}
