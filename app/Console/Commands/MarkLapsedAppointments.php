<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use Illuminate\Console\Command;

class MarkLapsedAppointments extends Command
{
    protected $signature   = 'appointments:mark-lapsed';
    protected $description = 'Mark past unattended appointments as lapsed';

    public function handle(): void
    {
        $count = Appointment::whereIn('status', ['scheduled', 'confirmed'])
            ->whereDate('appointment_date', '<', today())
            ->update(['status' => 'lapsed']);

        $this->info("Marked {$count} appointment(s) as lapsed.");
    }
}
