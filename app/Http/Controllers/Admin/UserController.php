<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AccountApproved;
use App\Mail\AccountRejected;
use App\Models\Resident;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $residentRoleId = Role::where('name', 'resident')->value('id');

        $query = User::with('role')->latest();

        if ($request->filter === 'pending') {
            $query->where('is_active', false)
                  ->where('role_id', $residentRoleId);
        }

        $users   = $query->paginate(15)->withQueryString();
        $pending = User::where('is_active', false)
                       ->where('role_id', $residentRoleId)
                       ->count();

        return view('admin.users.index', compact('users', 'pending'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role_id'  => 'required|exists:roles,id',
            'phone'    => 'nullable|string|max:20',
        ]);

        $data['password']  = bcrypt($data['password']);
        $data['is_active'] = true;
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'role_id'   => 'required|exists:roles,id',
            'phone'     => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $data['password'] = bcrypt($request->password);
        }

        $wasInactive = !$user->is_active;
        $data['is_active'] = $request->boolean('is_active');

        $user->update($data);

        // Send approval email if account was just activated
        if ($wasInactive && $data['is_active']) {
            try { Mail::to($user->email)->send(new AccountApproved($user)); } catch (\Exception $e) { \Log::warning('Mail failed (AccountApproved/update): ' . $e->getMessage()); }
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function approve(User $user)
    {
        $user->update(['is_active' => true, 'email_verified_at' => now()]);

        // Create resident record if not already exists
        if (!$user->resident) {
            $nameParts  = explode(' ', trim($user->name));
            $firstName  = array_shift($nameParts);
            $lastName   = count($nameParts) ? array_pop($nameParts) : $firstName;
            $middleName = count($nameParts) ? implode(' ', $nameParts) : null;

            Resident::create([
                'user_id'        => $user->id,
                'first_name'     => $firstName,
                'middle_name'    => $middleName,
                'last_name'      => $lastName,
                'email'          => $user->email,
                'contact_number' => $user->phone,
                'address'        => $user->address ?? '',
                'civil_status'   => 'Single',
                'sex'            => 'Male',
                'birthdate'      => now()->subYears(18)->toDateString(),
                'nationality'    => 'Filipino',
            ]);
        }

        try { Mail::to($user->email)->send(new AccountApproved($user)); } catch (\Exception $e) { \Log::warning('Mail failed (AccountApproved): ' . $e->getMessage()); }

        activity()->causedBy(auth()->user())->performedOn($user)->log('Approved user account: ' . $user->email);

        return back()->with('success', "Account for {$user->name} has been approved. A confirmation email has been sent.");
    }

    public function reject(Request $request, User $user)
    {
        $request->validate(['reason' => 'nullable|string|max:500']);

        try { Mail::to($user->email)->send(new AccountRejected($user, $request->reason ?? '')); } catch (\Exception $e) { \Log::warning('Mail failed (AccountRejected): ' . $e->getMessage()); }

        // Delete linked resident record if exists
        $user->resident?->forceDelete();
        $user->delete();

        activity()->causedBy(auth()->user())->log('Rejected and deleted user account: ' . $user->email);

        return back()->with('success', "Account for {$user->name} has been rejected and removed.");
    }

    public function destroy(User $user)
    {
        // Delete linked resident record if exists
        $user->resident?->forceDelete();
        $user->delete();

        return back()->with('success', 'User deleted.');
    }
}
