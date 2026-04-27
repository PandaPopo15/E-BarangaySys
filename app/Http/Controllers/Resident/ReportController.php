<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function create()
    {
        return view('resident.reports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type'    => 'required|in:bug_report,complaint,suggestion',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        $user = auth()->user();

        Feedback::create([
            'type'    => $request->type,
            'name'    => $user->name,
            'email'   => $user->email,
            'user_id' => $user->id,
            'subject' => $request->subject,
            'message' => $request->message,
            'status'  => 'new',
        ]);

        return redirect()->route('resident.reports.create')
            ->with('success', 'Your report has been submitted. The barangay staff will review it shortly.');
    }
}
