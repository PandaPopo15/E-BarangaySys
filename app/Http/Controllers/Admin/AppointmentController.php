<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['resident', 'documentRequest.documentType'])->latest();

        if ($request->date) $query->whereDate('appointment_date', $request->date);
        if ($request->status) $query->where('status', $request->status);

        $appointments = $query->paginate(15)->withQueryString();
        return view('admin.appointments.index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['resident', 'documentRequest.documentType']);
        return view('admin.appointments.show', compact('appointment'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status'           => 'required|in:scheduled,confirmed,completed,cancelled,lapsed',
            'appointment_date' => 'nullable|date',
            'appointment_time' => 'nullable|string|max:20',
            'notes'            => 'nullable|string|max:500',
        ]);

        $data = ['status' => $request->status];
        if ($request->appointment_date) $data['appointment_date'] = $request->appointment_date;
        if ($request->appointment_time) {
            try {
                $data['appointment_time'] = \Carbon\Carbon::createFromFormat('g:i A', strtoupper(trim($request->appointment_time)))->format('H:i:s');
            } catch (\Exception $e) {
                $data['appointment_time'] = $request->appointment_time;
            }
        }
        if ($request->has('notes')) $data['notes'] = $request->notes;

        $appointment->update($data);
        return back()->with('success', 'Appointment updated.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('admin.appointments.index')->with('success', 'Appointment deleted.');
    }
}
