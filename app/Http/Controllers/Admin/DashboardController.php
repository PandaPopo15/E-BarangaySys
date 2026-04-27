<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Appointment;
use App\Models\BlotterReport;
use App\Models\DocumentRequest;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_residents' => Resident::count(),
            'pending_requests' => DocumentRequest::where('status', 'pending')->count(),
            'approved_today' => DocumentRequest::where('status', 'approved')->whereDate('approved_at', today())->count(),
            'total_revenue' => Payment::where('status', 'paid')->sum('amount'),
            'appointments_today' => Appointment::whereDate('appointment_date', today())->count(),
            'active_blotters' => BlotterReport::whereNotIn('status', ['settled', 'closed'])->count(),
        ];

        $recent_requests = DocumentRequest::with(['resident', 'documentType'])
            ->latest()->limit(10)->get();

        $monthly_requests = DocumentRequest::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )->whereYear('created_at', now()->year)
            ->groupBy('month')->orderBy('month')->get();

        $announcements = Announcement::active()->latest()->limit(5)->get();

        $pendingUsers = Resident::where('status', 'pending')->latest()->get();

        return view('admin.dashboard', compact('stats', 'recent_requests', 'monthly_requests', 'announcements', 'pendingUsers'));
    }
}
