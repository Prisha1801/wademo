<?php

namespace Modules\Referrals\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReferralsWithdrawsNotes extends Model
{
    use HasFactory;

    protected $table = 'referrals_withdraws_notes';
    protected $guarded = [];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Referrals\Database\Factories\ReferralsWithdrawsNotes::new();
    }

    public function referralsWithdraws(): BelongsTo
    {
        return $this->belongsTo(ReferralsWithdraws::class, 'referrals_withdraws_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
