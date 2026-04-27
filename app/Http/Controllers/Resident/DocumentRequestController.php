<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Mail\DocumentRequestReceived;
use App\Models\DocumentRequest;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class DocumentRequestController extends Controller
{
    public function index()
    {
        $resident = auth()->user()->resident;
        $requests = DocumentRequest::where('resident_id', $resident->id)
            ->with('documentType')->latest()->paginate(10);

        return view('resident.requests.index', compact('requests'));
    }

    public function create()
    {
        $documentTypes = DocumentType::where('is_active', true)->get();
        return view('resident.requests.create', compact('documentTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_type_id' => 'required|exists:document_types,id',
            'purpose' => 'required|string|max:500',
        ]);

        $resident = auth()->user()->resident;

        $docRequest = DocumentRequest::create([
            'control_number' => 'REQ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'resident_id' => $resident->id,
            'document_type_id' => $request->document_type_id,
            'purpose' => $request->purpose,
            'status' => 'pending',
        ]);

        $docRequest->load(['documentType', 'resident']);
        try {
            Mail::to(auth()->user()->email)->send(new DocumentRequestReceived($docRequest));
        } catch (\Exception $e) {
            \Log::warning('Mail failed (DocumentRequestReceived): ' . $e->getMessage());
        }

        return redirect()->route('resident.requests.show', $docRequest)
            ->with('success', 'Request submitted! Control #: ' . $docRequest->control_number . '. A confirmation email has been sent.');
    }

    public function show(DocumentRequest $documentRequest)
    {
        $this->authorize('view', $documentRequest);
        $documentRequest->load(['documentType', 'payment', 'appointment']);
        $appointment = $documentRequest->appointment;
        return view('resident.requests.show', compact('documentRequest', 'appointment'));
    }

    public function download(DocumentRequest $documentRequest)
    {
        $this->authorize('view', $documentRequest);

        if ($documentRequest->status !== 'released' || !$documentRequest->document_path) {
            return back()->with('error', 'Document not yet available for download.');
        }

        return \Storage::download('public/' . $documentRequest->document_path);
    }
}
