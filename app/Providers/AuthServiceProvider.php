<?php

namespace App\Providers;

use App\Models\BaseDeConnaissance;
use App\Models\Intervention;
use App\Policies\BaseDeConnaissancePolicy;
use App\Policies\InterventionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Intervention::class => InterventionPolicy::class,
        BaseDeConnaissance::class => BaseDeConnaissancePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
    }
}
