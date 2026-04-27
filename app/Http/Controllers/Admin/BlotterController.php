<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlotterReport;
use App\Models\Resident;
use Illuminate\Http\Request;

class BlotterController extends Controller
{
    public function index(Request $request)
    {
        $query = BlotterReport::with(['complainant', 'handledBy'])->latest();

        if ($request->status) $query->where('status', $request->status);
        if ($request->search) {
            $query->where('blotter_number', 'like', "%{$request->search}%")
                ->orWhere('respondent_name', 'like', "%{$request->search}%");
        }

        $blotters = $query->paginate(15)->withQueryString();
        return view('admin.blotters.index', compact('blotters'));
    }

    public function create()
    {
        $residents = Resident::orderBy('last_name')->get();
        return view('admin.blotters.create', compact('residents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'complainant_id' => 'required|exists:residents,id',
            'respondent_name' => 'required|string|max:200',
            'respondent_address' => 'nullable|string|max:500',
            'incident_description' => 'required|string',
            'incident_location' => 'required|string|max:300',
            'incident_datetime' => 'required|date',
        ]);

        $data['blotter_number'] = 'BLT-' . now()->format('Y') . '-' . str_pad(BlotterReport::count() + 1, 4, '0', STR_PAD_LEFT);
        $data['handled_by'] = auth()->id();

        BlotterReport::create($data);

        return redirect()->route('admin.blotters.index')->with('success', 'Blotter report filed.');
    }

    public function show(BlotterReport $blotter)
    {
        $blotter->load(['complainant', 'handledBy']);
        return view('admin.blotters.show', compact('blotter'));
    }

    public function update(Request $request, BlotterReport $blotter)
    {
        $data = $request->validate([
            'status' => 'required|in:filed,under_mediation,settled,escalated,closed',
            'resolution' => 'nullable|string',
        ]);

        $blotter->update($data);

        return back()->with('success', 'Blotter status updated.');
    }

    public function destroy(BlotterReport $blotter)
    {
        $blotter->delete();
        return redirect()->route('admin.blotters.index')->with('success', 'Blotter deleted.');
    }
}
