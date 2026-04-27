<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'email'             => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:residents,email'],
            'phone'             => ['required', 'string', 'max:20'],
            'birthdate'         => ['required', 'date', 'before:today'],
            'province'          => ['required', 'string', 'max:100'],
            'city'              => ['required', 'string', 'max:100'],
            'barangay'          => ['required', 'string', 'max:100'],
            'street'            => ['nullable', 'string', 'max:255'],
            'address'           => ['required', 'string', 'max:500'],
            'father_name'       => ['required', 'string', 'max:255'],
            'mother_name'       => ['required', 'string', 'max:255'],
            'siblings'          => ['nullable', 'array'],
            'siblings.*.name'   => ['required_with:siblings.*', 'string', 'max:255'],
            'siblings.*.age'    => ['required_with:siblings.*', 'integer', 'min:0', 'max:120'],
            'valid_id'          => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'psa'               => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'avatar'            => ['nullable', 'image', 'max:2048'],
            'password'          => ['required', 'confirmed', Rules\Password::defaults()],
            'terms'             => ['accepted'],
        ], [
            'terms.accepted'    => 'You must agree to the Terms and Conditions and Data Privacy Policy.',
            'email.unique'      => 'This email is already registered.',
            'birthdate.before'  => 'Birthdate must be a past date.',
        ]);

        $validIdPath = $request->hasFile('valid_id')
            ? $request->file('valid_id')->store('registrations/valid_ids', 'public') : null;
        $psaPath = $request->hasFile('psa')
            ? $request->file('psa')->store('registrations/psa', 'public') : null;
        $avatarPath = $request->hasFile('avatar')
            ? $request->file('avatar')->store('avatars', 'public') : null;

        $siblings = collect($request->siblings ?? [])
            ->filter(fn($s) => !empty($s['name']))->values()->toArray();

        // Parse full name into first/last
        $parts      = explode(' ', trim($request->name));
        $firstName  = array_shift($parts);
        $lastName   = count($parts) ? array_pop($parts) : $firstName;
        $middleName = count($parts) ? implode(' ', $parts) : null;

        Resident::create([
            'first_name'     => $firstName,
            'middle_name'    => $middleName,
            'last_name'      => $lastName,
            'email'          => $request->email,
            'contact_number' => $request->phone,
            'address'        => $request->address,
            'purok'          => $request->barangay,
            'father_name'    => $request->father_name,
            'mother_name'    => $request->mother_name,
            'siblings'       => $siblings,
            'valid_id_path'  => $validIdPath,
            'psa_path'       => $psaPath,
            'avatar'         => $avatarPath,
            'password'       => Hash::make($request->password),
            'status'         => 'pending',
            'sex'            => 'Male',
            'civil_status'   => 'Single',
            'birthdate'      => $request->birthdate,
            'nationality'    => 'Filipino',
        ]);

        return redirect()->route('login')
            ->with('status', 'Registration submitted! Barangay staff will review your application and notify you by email once approved.');
    }
}
