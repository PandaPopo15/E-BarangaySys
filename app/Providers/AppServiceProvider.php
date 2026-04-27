<?php

namespace App\Providers;

use App\Models\DocumentRequest;
use App\Models\Appointment;
use App\Policies\DocumentRequestPolicy;
use App\Policies\AppointmentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::policy(DocumentRequest::class, DocumentRequestPolicy::class);
        Gate::policy(Appointment::class, AppointmentPolicy::class);
    }
}
