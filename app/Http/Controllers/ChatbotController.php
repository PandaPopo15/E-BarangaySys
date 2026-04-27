<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\DocumentRequest;
use App\Models\LandingPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function reply(Request $request)
    {
        $request->validate(['message' => ['required', 'string', 'max:500']]);

        $page     = LandingPage::settings();
        $resident = auth()->check() ? auth()->user()->resident : null;

        $residentContext = $this->buildResidentContext($resident);
        $systemPrompt    = $this->buildSystemPrompt($page, $residentContext);

        $apiKey = config('services.openai.key');

        if (!$apiKey) {
            return response()->json(['reply' => $this->fallback($request->message, $resident)]);
        }

        $response = Http::withToken($apiKey)
            ->timeout(15)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model'      => 'gpt-4o-mini',
                'max_tokens' => 350,
                'messages'   => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user',   'content' => $request->message],
                ],
            ]);

        if ($response->failed()) {
            return response()->json(['reply' => $this->fallback($request->message, $resident)]);
        }

        $reply = $response->json('choices.0.message.content') ?? $this->fallback($request->message, $resident);

        return response()->json(['reply' => trim($reply)]);
    }

    // ─────────────────────────────────────────────────────────────
    // Build resident-specific context string
    // ─────────────────────────────────────────────────────────────
    private function buildResidentContext($resident): string
    {
        if (!$resident) {
            return "The user is not logged in or has no resident profile.";
        }

        $requests = DocumentRequest::where('resident_id', $resident->id)
            ->with('documentType')
            ->latest()
            ->limit(10)
            ->get();

        $appointments = Appointment::where('resident_id', $resident->id)
            ->where('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->limit(5)
            ->get();

        $lines = ["Resident: {$resident->full_name} (Purok: {$resident->purok})"];

        if ($requests->isEmpty()) {
            $lines[] = "Document Requests: None yet.";
        } else {
            $lines[] = "Document Requests (latest 10):";
            foreach ($requests as $r) {
                $line = "  - [{$r->control_number}] {$r->documentType->name} | Status: " . ucfirst($r->status) . " | Filed: {$r->created_at->format('M d, Y')}";
                if ($r->remarks) $line .= " | Remarks: {$r->remarks}";
                if ($r->status === 'approved' && !$r->released_at) $line .= " ← READY FOR PICK-UP";
                $lines[] = $line;
            }
        }

        if ($appointments->isEmpty()) {
            $lines[] = "Upcoming Appointments: None.";
        } else {
            $lines[] = "Upcoming Appointments:";
            foreach ($appointments as $a) {
                $lines[] = "  - {$a->appointment_date->format('M d, Y')} at {$a->appointment_time} | {$a->purpose} | Status: " . ucfirst($a->status);
            }
        }

        return implode("\n", $lines);
    }

    // ─────────────────────────────────────────────────────────────
    // Build full system prompt
    // ─────────────────────────────────────────────────────────────
    private function buildSystemPrompt($page, string $residentContext): string
    {
        return <<<PROMPT
You are a smart and friendly barangay assistant chatbot for {$page->barangay_name}, {$page->municipality}, {$page->province}.

== BARANGAY INFO ==
- Name: {$page->barangay_name}
- Location: {$page->municipality}, {$page->province}
- Email: {$page->contact_email}
- Phone: {$page->contact_phone}
- Address: {$page->address}

== RESIDENT DATA (real-time) ==
{$residentContext}

== SERVICES ==
- Barangay Clearance – general purpose clearance letter
- Certificate of Residency – proof of address in the barangay
- Certificate of Indigency – for low-income residents
- Business Clearance – for business permit applications
- Blotter Report – file an incident/complaint
- Appointment Booking – schedule a visit to the barangay hall

== PROCESS ==
1. Register on the portal and wait for staff approval.
2. Once approved, log in and go to Document Requests to file.
3. Pay any required fee at the barangay hall upon release.
4. Documents are QR-verified for authenticity.
5. Processing typically takes 1–3 business days.

== FAQ ==
Q: How long does processing take?
A: Usually 1–3 business days after filing.

Q: How do I know if my document is ready?
A: You will receive an email notification. You can also check your dashboard or ask me — I can see your request status in real time.

Q: What do I need to bring when picking up?
A: Bring a valid government-issued ID and the control number of your request.

Q: Can I request multiple documents at once?
A: Yes, submit a separate request for each document type.

Q: How do I cancel a request?
A: Visit the barangay hall or contact staff directly. Cancellations cannot be done online at this time.

Q: What if my request was rejected?
A: Check the remarks on your request for the reason, correct the issue, and re-file.

Q: Is there a fee?
A: Some documents have a small processing fee paid upon release. Indigency certificates are usually free.

== INSTRUCTIONS ==
- When the resident asks about their requests or status, use the RESIDENT DATA above to give a specific, accurate answer.
- If a request is approved and not yet released, remind them to pick it up at the barangay hall with a valid ID.
- If a request was rejected, mention the remarks if available and encourage them to re-file.
- For FAQs, answer directly and concisely.
- Keep all responses short (2–4 sentences max), friendly, and in plain language.
- If you don't know something specific, advise them to visit or call the barangay hall.
PROMPT;
    }

    // ─────────────────────────────────────────────────────────────
    // Fallback (no API key or API failure)
    // ─────────────────────────────────────────────────────────────
    private function fallback(string $message, $resident): string
    {
        $msg  = strtolower($message);
        $name = $resident ? $resident->first_name : 'there';

        // ── Request tracking ──────────────────────────────────────
        if ($resident && (str_contains($msg, 'status') || str_contains($msg, 'request') || str_contains($msg, 'track') || str_contains($msg, 'my document') || str_contains($msg, 'control'))) {
            $requests = DocumentRequest::where('resident_id', $resident->id)
                ->with('documentType')->latest()->limit(5)->get();

            if ($requests->isEmpty()) {
                return "Hi {$name}! You don't have any document requests yet. You can file one from your dashboard under **Document Requests**.";
            }

            $lines = ["Here are your latest requests, {$name}:"];
            foreach ($requests as $r) {
                $statusLabel = ucfirst($r->status);
                $note = match($r->status) {
                    'approved'   => ' ✅ Ready for pick-up! Bring a valid ID.',
                    'rejected'   => ' ❌ Rejected' . ($r->remarks ? ": {$r->remarks}" : '. Please re-file.'),
                    'processing' => ' 🔄 Being processed.',
                    'released'   => ' 📄 Already released.',
                    default      => ' ⏳ Pending review.',
                };
                $lines[] = "• [{$r->control_number}] {$r->documentType->name} — {$statusLabel}{$note}";
            }
            return implode("\n", $lines);
        }

        // ── Appointment tracking ──────────────────────────────────
        if ($resident && str_contains($msg, 'appointment')) {
            $appts = Appointment::where('resident_id', $resident->id)
                ->where('appointment_date', '>=', today())
                ->orderBy('appointment_date')->limit(3)->get();

            if ($appts->isEmpty()) {
                return "You have no upcoming appointments, {$name}. You can book one from the **Appointments** section in your dashboard.";
            }
            $lines = ["Your upcoming appointments, {$name}:"];
            foreach ($appts as $a) {
                $lines[] = "• {$a->appointment_date->format('M d, Y')} at {$a->appointment_time} — {$a->purpose} (" . ucfirst($a->status) . ")";
            }
            return implode("\n", $lines);
        }

        // ── FAQs ──────────────────────────────────────────────────
        if (str_contains($msg, 'how long') || str_contains($msg, 'processing time') || str_contains($msg, 'when will')) {
            return "Document requests are typically processed within **1–3 business days**. You'll receive an email once it's ready, or you can check your dashboard anytime.";
        }
        if (str_contains($msg, 'pick up') || str_contains($msg, 'pickup') || str_contains($msg, 'collect') || str_contains($msg, 'claim')) {
            return "To pick up your document, visit the barangay hall and bring a **valid government-issued ID** and your **control number**. Office hours are usually Monday–Friday, 8AM–5PM.";
        }
        if (str_contains($msg, 'fee') || str_contains($msg, 'cost') || str_contains($msg, 'payment') || str_contains($msg, 'bayad')) {
            return "Some documents have a small processing fee paid upon release at the barangay hall. **Certificate of Indigency** is usually free. Ask the staff for the exact amount.";
        }
        if (str_contains($msg, 'reject') || str_contains($msg, 'denied')) {
            return "If your request was rejected, check the **remarks** on your request for the reason. Correct the issue and re-file a new request from your dashboard.";
        }
        if (str_contains($msg, 'cancel')) {
            return "To cancel a request, please visit the barangay hall or contact staff directly. Online cancellation is not available at this time.";
        }
        if (str_contains($msg, 'clearance') || str_contains($msg, 'certificate') || str_contains($msg, 'document') || str_contains($msg, 'indigency') || str_contains($msg, 'residency')) {
            return "You can request documents like **Barangay Clearance**, **Certificate of Residency**, **Certificate of Indigency**, and more from the **Document Requests** section in your dashboard.";
        }
        if (str_contains($msg, 'blotter') || str_contains($msg, 'report') || str_contains($msg, 'complaint')) {
            return "You can file a **Blotter Report** through the portal once logged in, or visit the barangay hall in person for urgent matters.";
        }
        if (str_contains($msg, 'register') || str_contains($msg, 'sign up') || str_contains($msg, 'account')) {
            return "Click **Register** on the portal to create an account. Your registration will be reviewed and approved by barangay staff before you can log in.";
        }
        if (str_contains($msg, 'contact') || str_contains($msg, 'phone') || str_contains($msg, 'email') || str_contains($msg, 'address')) {
            return "You can find our contact details in the **Contact Us** section of the public page, or check the barangay information on the portal.";
        }
        if (str_contains($msg, 'qr') || str_contains($msg, 'verify') || str_contains($msg, 'authentic')) {
            return "All documents issued through the portal have a **QR code** for authenticity verification. Anyone can scan it at the public verify page to confirm it's genuine.";
        }
        if (str_contains($msg, 'hello') || str_contains($msg, 'hi') || str_contains($msg, 'hey') || str_contains($msg, 'good morning') || str_contains($msg, 'good afternoon')) {
            return "Hello, {$name}! 👋 I'm your barangay assistant. I can help you track your requests, answer questions about services, fees, and more. What do you need help with?";
        }

        return "Hi {$name}! I can help you **track your document requests**, check **appointments**, or answer questions about barangay services. What would you like to know?";
    }
}
