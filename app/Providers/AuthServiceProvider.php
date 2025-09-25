<?php

namespace App\Providers;

use App\Models\Bill;
use App\Models\BillCategory;
use App\Models\Building;
use App\Models\Flat;
use App\Policies\BillCategoryPolicy;
use App\Policies\BillPolicy;
use App\Policies\BuildingPolicy;
use App\Policies\FlatPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Building::class => BuildingPolicy::class,
        Flat::class => FlatPolicy::class,
        BillCategory::class => BillCategoryPolicy::class,
        Bill::class => BillPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
