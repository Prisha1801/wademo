<?php

namespace Modules\Referrals\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Auth\Events\Registered;

use App\Events\SubscriptionInfoCreatedEvent;
use Modules\Referrals\Listeners\SubscriptionInfoCreatedListener;

use Modules\Referrals\Listeners\CheckRegisteredIsFromJoinReferralsProgram;

class Event extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            CheckRegisteredIsFromJoinReferralsProgram::class,
        ],
        SubscriptionInfoCreatedEvent::class => [
            SubscriptionInfoCreatedListener::class,
        ]
    ];

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return true;
    }
}