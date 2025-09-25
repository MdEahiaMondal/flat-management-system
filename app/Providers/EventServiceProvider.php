<?php

namespace App\Providers;

use App\Events\BillCreated;
use App\Events\BillPaid;
use App\Listeners\SendBillCreatedNotification;
use App\Listeners\SendBillPaidNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        BillCreated::class => [
            SendBillCreatedNotification::class,
        ],
        BillPaid::class => [
            SendBillPaidNotification::class,
        ],
    ];

    public function boot(): void
    {
        //
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
