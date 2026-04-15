<?php

namespace App\Providers;

use App\Events\AppointmentCreated;
use App\Events\AppointmentStatusChanged;
use App\Listeners\NotifyStatusChange;
use App\Listeners\SendAppointmentConfirmation;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(AppointmentCreated::class, SendAppointmentConfirmation::class);
        Event::listen(AppointmentStatusChanged::class, NotifyStatusChange::class);
    }
}
