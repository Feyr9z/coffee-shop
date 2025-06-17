<?php

namespace App\Providers;

use App\Services\PaymentService;
use App\Services\ReservationDepositService;
use Illuminate\Support\ServiceProvider;

class ReservationServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(ReservationDepositService::class, function ($app) {
            return new ReservationDepositService();
        });
    }

    public function boot()
    {
        //
    }
}
