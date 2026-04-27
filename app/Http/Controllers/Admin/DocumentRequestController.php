<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\DocumentApproved;
use App\Mail\DocumentRejected;
use App\Mail\DocumentReleased;
use App\Mail\DocumentRequestReceived;
use App\Models\DocumentRequest;
use App\Models\DocumentType;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DocumentRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = DocumentRequest::with(['resident', 'documentType', 'processedBy'])
            ->latest();

        if ($request->status) $query->where('status', $request->status);
        if ($request->search) {
            $query->where('control_number', 'like', "%{$request->search}%")
                ->orWhereHas('resident', fn($q) => $q->where('last_name', 'like', "%{$request->search}%")
                    ->orWhere('first_name', 'like', "%{$request->search}%"));
        }

        $requests = $query->paginate(15)->withQueryString();
        $documentTypes = DocumentType::where('is_active', true)->get();

        return view('admin.requests.index', compact('requests', 'documentTypes'));
    }

    public function show(DocumentRequest $documentRequest)
    {
        $documentRequest->load(['resident', 'documentType', 'processedBy', 'payment']);
        return view('admin.requests.show', compact('documentRequest'));
    }

    public function approve(Request $request, DocumentRequest $documentRequest)
    {
        $request->validate(['remarks' => 'nullable|string|max:500']);

        $documentRequest->update([
            'status' => 'approved',
            'processed_by' => auth()->id(),
            'remarks' => $request->remarks,
            'approved_at' => now(),
        ]);

        activity()->causedBy(auth()->user())->performedOn($documentRequest)
            ->log('Approved document request ' . $documentRequest->control_number);

        // Notify resident by email
        $email = $documentRequest->resident->user?->email;
        if ($email) {
            try { Mail::to($email)->send(new DocumentApproved($documentRequest)); } catch (\Exception $e) { \Log::warning('Mail failed (DocumentApproved): ' . $e->getMessage()); }
        }

        return back()->with('success', 'Request approved. Resident has been notified by email.');
    }

    public function reject(Request $request, DocumentRequest $documentRequest)
    {
        $request->validate(['remarks' => 'required|string|max:500']);

        $documentRequest->update([
            'status' => 'rejected',
            'processed_by' => auth()->id(),
            'remarks' => $request->remarks,
        ]);

        activity()->causedBy(auth()->user())->performedOn($documentRequest)
            ->log('Rejected document request ' . $documentRequest->control_number);

        // Notify resident by email
        $email = $documentRequest->resident->user?->email;
        if ($email) {
            try { Mail::to($email)->send(new DocumentRejected($documentRequest)); } catch (\Exception $e) { \Log::warning('Mail failed (DocumentRejected): ' . $e->getMessage()); }
        }

        return back()->with('success', 'Request rejected. Resident has been notified by email.');
    }

    public function generatePdf(DocumentRequest $documentRequest)
    {
        $documentRequest->load(['resident', 'documentType', 'appointment', 'processedBy.role']);

        // Get the Punong Barangay from officials table for the certificate signature
        $captain = \App\Models\BarangayOfficial::captain();

        $qrData = route('verify.document', $documentRequest->control_number);
        $qrCode = base64_encode(QrCode::format('svg')->size(100)->generate($qrData));

        // Load barangay logo as base64 for DomPDF (can't use URLs)
        $page = \App\Models\LandingPage::settings();
        $logoBase64 = null;
        if ($page->logo) {
            $logoPath = storage_path('app/public/' . $page->logo);
            if (file_exists($logoPath)) {
                $mime = mime_content_type($logoPath);
                $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
            }
        }

        // Resolve public directory for both localhost and shared hosting
        $publicDir = is_dir(base_path('public_html')) ? base_path('public_html') : base_path('public');

        // Load Bagong Pilipinas logo as base64 (use pre-resized small JPEG to avoid DomPDF size limits)
        $bagongPilipinasLogo = null;
        $bpPath = $publicDir . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'bp-small.jpg';
        if (file_exists($bpPath)) {
            $bagongPilipinasLogo = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($bpPath));
        }

        $view = 'documents.' . strtolower(str_replace(' ', '_', $documentRequest->documentType->code));
        if (!view()->exists($view)) $view = 'documents.generic';

        // Set timestamps before rendering so they appear in the PDF
        $releasedAt = now();
        $documentRequest->released_at = $releasedAt;

        // Resolve chroot for both localhost (public/) and shared hosting (public_html/)
        $chroot = is_dir(base_path('public_html')) ? base_path('public_html') : base_path('public');

        $pdf = Pdf::setOptions([
            'chroot'               => $chroot,
            'isRemoteEnabled'      => false,
            'isHtml5ParserEnabled' => true,
            'defaultFont'          => 'Arial',
        ])->loadView($view, compact('documentRequest', 'qrCode', 'logoBase64', 'page', 'bagongPilipinasLogo', 'releasedAt', 'captain'));

        $path = 'documents/' . $documentRequest->control_number . '.pdf';

        // Always overwrite — never serve a stale cached file
        \Storage::put('public/' . $path, $pdf->output());

        $documentRequest->update(['document_path' => $path, 'status' => 'released', 'released_at' => $releasedAt]);

        if ($documentRequest->appointment) {
            $documentRequest->appointment->update(['status' => 'completed']);
        }

        $email = $documentRequest->resident->user?->email;
        if ($email) {
            try { Mail::to($email)->send(new DocumentReleased($documentRequest)); } catch (\Exception $e) { \Log::warning('Mail failed (DocumentReleased): ' . $e->getMessage()); }
        }

        return $pdf->download($documentRequest->control_number . '.pdf');
    }
}
