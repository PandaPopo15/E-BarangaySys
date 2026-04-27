<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Appointment;
use App\Models\DocumentRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $resident = auth()->user()->resident;

        if (!$resident) {
            return redirect()->route('resident.profile.setup')
                ->with('info', 'Please complete your profile first.');
        }

        $requests = DocumentRequest::where('resident_id', $resident->id)
            ->with('documentType')->latest()->limit(5)->get();

        $appointments = Appointment::where('resident_id', $resident->id)
            ->where('appointment_date', '>=', today())
            ->orderBy('appointment_date')->limit(3)->get();

        $announcements = Announcement::active()->latest()->limit(5)->get();

        $stats = [
            'pending'  => DocumentRequest::where('resident_id', $resident->id)->where('status', 'pending')->count(),
            'approved' => DocumentRequest::where('resident_id', $resident->id)->where('status', 'approved')->count(),
            'released' => DocumentRequest::where('resident_id', $resident->id)->where('status', 'released')->count(),
            'total'    => DocumentRequest::where('resident_id', $resident->id)->count(),
        ];

        return view('resident.dashboard', compact('resident', 'requests', 'appointments', 'announcements', 'stats'));
    }
}
