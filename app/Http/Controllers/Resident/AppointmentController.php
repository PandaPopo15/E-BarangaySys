<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DocumentRequest;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $resident = auth()->user()->resident;
        $appointments = Appointment::where('resident_id', $resident->id)
            ->with('documentRequest.documentType')->latest()->paginate(10);

        return view('resident.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $resident = auth()->user()->resident;
        $pendingRequests = DocumentRequest::where('resident_id', $resident->id)
            ->whereIn('status', ['pending', 'approved'])->with('documentType')->get();

        return view('resident.appointments.create', compact('pendingRequests'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required|string|max:20',
            'purpose'          => 'required|string|max:300',
            'document_request_id' => 'nullable|exists:document_requests,id',
            'notes'            => 'nullable|string|max:500',
        ]);

        // Convert 12-hour format (e.g. "1:00 PM") to 24-hour ("13:00") for MySQL
        try {
            $data['appointment_time'] = \Carbon\Carbon::createFromFormat('g:i A', strtoupper(trim($data['appointment_time'])))->format('H:i:s');
        } catch (\Exception $e) {
            // Already in H:i or H:i:s format, leave as-is
        }

        $data['resident_id'] = auth()->user()->resident->id;

        Appointment::create($data);

        return redirect()->route('resident.appointments.index')->with('success', 'Appointment booked.');
    }

    public function destroy(Appointment $appointment)
    {
        $this->authorize('delete', $appointment);
        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Appointment cancelled.');
    }
}
