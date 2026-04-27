<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ResidentApproved;
use App\Mail\ResidentRejected;
use App\Models\Household;
use App\Models\Resident;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'active');

        $query = Resident::with(['household', 'user'])->latest();

        if ($filter === 'pending') {
            $query->where('status', 'pending');
        } else {
            $query->where(function ($q) {
                $q->where('status', 'active')
                  ->orWhereNull('status');
            });
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('contact_number', 'like', "%{$request->search}%");
            });
        }
        if ($request->purok) $query->where('purok', $request->purok);

        $residents = $query->paginate(15)->withQueryString();
        $puroks    = Resident::distinct()->pluck('purok')->filter()->sort()->values();
        $pending   = Resident::where('status', 'pending')->count();

        return view('admin.residents.index', compact('residents', 'puroks', 'pending', 'filter'));
    }

    public function approve(Resident $resident)
    {
        // Create the User account
        $user = User::create([
            'name'     => $resident->full_name,
            'email'    => $resident->email,
            'password' => $resident->password, // already hashed
            'phone'    => $resident->contact_number,
            'address'  => $resident->address,
            'avatar'   => $resident->avatar,
            'father_name' => $resident->father_name,
            'mother_name' => $resident->mother_name,
            'siblings'    => $resident->siblings,
            'valid_id_path' => $resident->valid_id_path,
            'psa_path'      => $resident->psa_path,
            'role_id'  => Role::where('name', 'resident')->value('id'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $resident->update(['status' => 'active', 'user_id' => $user->id]);

        try {
            Mail::to($resident->email)->send(new ResidentApproved($resident));
        } catch (\Exception $e) {
            \Log::warning('Mail failed (ResidentApproved): ' . $e->getMessage());
        }

        activity()->causedBy(auth()->user())->performedOn($resident)
            ->log('Approved resident registration: ' . $resident->full_name);

        return back()->with('success', "{$resident->full_name}'s account has been approved. A confirmation email has been sent.");
    }

    public function reject(Request $request, Resident $resident)
    {
        $request->validate(['reason' => 'nullable|string|max:500']);

        try {
            Mail::to($resident->email)->send(new ResidentRejected($resident, $request->reason ?? ''));
        } catch (\Exception $e) {
            \Log::warning('Mail failed (ResidentRejected): ' . $e->getMessage());
        }

        activity()->causedBy(auth()->user())
            ->log('Rejected resident registration: ' . $resident->full_name);

        $resident->forceDelete();

        return back()->with('success', "Registration for {$resident->full_name} has been rejected and removed.");
    }

    public function create()
    {
        $households = Household::all();
        return view('admin.residents.create', compact('households'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'suffix' => 'nullable|string|max:10',
            'birthdate' => 'required|date|before:today',
            'birthplace' => 'nullable|string|max:200',
            'sex' => 'required|in:Male,Female',
            'civil_status' => 'required|in:Single,Married,Widowed,Separated,Divorced',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'address' => 'required|string|max:500',
            'purok' => 'nullable|string|max:50',
            'household_id' => 'nullable|exists:households,id',
            'is_voter' => 'boolean',
            'is_indigent' => 'boolean',
            'is_pwd' => 'boolean',
            'is_senior' => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('residents', 'public');
        }

        $resident = Resident::create($data);

        activity()->causedBy(auth()->user())->performedOn($resident)
            ->log('Created resident profile for ' . $resident->full_name);

        return redirect()->route('admin.residents.show', $resident)->with('success', 'Resident added successfully.');
    }

    public function show(Resident $resident)
    {
        $resident->load(['household', 'documentRequests.documentType', 'appointments', 'blotterReports']);
        return view('admin.residents.show', compact('resident'));
    }

    public function edit(Resident $resident)
    {
        $households = Household::all();
        return view('admin.residents.edit', compact('resident', 'households'));
    }

    public function update(Request $request, Resident $resident)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'suffix' => 'nullable|string|max:10',
            'birthdate' => 'required|date|before:today',
            'sex' => 'required|in:Male,Female',
            'civil_status' => 'required|in:Single,Married,Widowed,Separated,Divorced',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'address' => 'required|string|max:500',
            'purok' => 'nullable|string|max:50',
            'household_id' => 'nullable|exists:households,id',
            'is_voter' => 'boolean',
            'is_indigent' => 'boolean',
            'is_pwd' => 'boolean',
            'is_senior' => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('residents', 'public');
        }

        $resident->update($data);

        return redirect()->route('admin.residents.show', $resident)->with('success', 'Resident updated.');
    }

    public function destroy(Resident $resident)
    {
        $resident->delete();
        return redirect()->route('admin.residents.index')->with('success', 'Resident removed.');
    }
}
