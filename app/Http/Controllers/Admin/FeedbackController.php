<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $query = Feedback::with('user')->latest();

        if ($request->type)   $query->where('type', $request->type);
        if ($request->status) $query->where('status', $request->status);

        $feedbacks = $query->paginate(15)->withQueryString();
        $counts = [
            'new'      => Feedback::where('status', 'new')->count(),
            'total'    => Feedback::count(),
        ];

        return view('admin.feedbacks.index', compact('feedbacks', 'counts'));
    }

    public function update(Request $request, Feedback $feedback)
    {
        $request->validate([
            'status'      => 'required|in:new,read,resolved',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $feedback->update([
            'status'      => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', 'Feedback updated.');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();
        return back()->with('success', 'Feedback deleted.');
    }
}
