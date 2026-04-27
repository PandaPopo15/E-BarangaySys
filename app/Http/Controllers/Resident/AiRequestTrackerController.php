<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use Illuminate\Support\Facades\Http;

class AiRequestTrackerController extends Controller
{
    public function analyze()
    {
        $resident = auth()->user()->resident;

        if (!$resident) {
            return response()->json(['insight' => 'No resident profile found.']);
        }

        $requests = DocumentRequest::where('resident_id', $resident->id)
            ->with('documentType')
            ->latest()
            ->limit(10)
            ->get();

        if ($requests->isEmpty()) {
            return response()->json(['insight' => "You haven't made any requests yet. You can start by requesting a Barangay Clearance or Certificate of Residency from the portal."]);
        }

        $summary = $requests->map(fn($r) => sprintf(
            '- %s | Status: %s | Filed: %s%s',
            $r->documentType->name ?? 'Unknown',
            ucfirst($r->status),
            $r->created_at->format('M d, Y'),
            $r->remarks ? ' | Remarks: ' . $r->remarks : ''
        ))->implode("\n");

        $stats = [
            'pending'    => $requests->where('status', 'pending')->count(),
            'processing' => $requests->where('status', 'processing')->count(),
            'approved'   => $requests->where('status', 'approved')->count(),
            'rejected'   => $requests->where('status', 'rejected')->count(),
            'released'   => $requests->where('status', 'released')->count(),
        ];

        $prompt = <<<PROMPT
You are a helpful barangay assistant. A resident named {$resident->first_name} has the following document request history:

{$summary}

Summary counts: Pending={$stats['pending']}, Processing={$stats['processing']}, Approved={$stats['approved']}, Released={$stats['released']}, Rejected={$stats['rejected']}.

Based on this data, provide a short, friendly, and actionable insight (2-3 sentences max). Mention:
- The current state of their requests
- Any action they may need to take (e.g., follow up, pick up a document, re-apply if rejected)
- An encouraging note if everything looks good

Be concise and speak directly to the resident.
PROMPT;

        $apiKey = config('services.openai.key');

        if (!$apiKey) {
            return response()->json(['insight' => $this->fallbackInsight($stats, $resident->first_name)]);
        }

        $response = Http::withToken($apiKey)
            ->timeout(15)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model'      => 'gpt-4o-mini',
                'max_tokens' => 200,
                'messages'   => [
                    ['role' => 'system', 'content' => 'You are a concise and friendly barangay document assistant.'],
                    ['role' => 'user',   'content' => $prompt],
                ],
            ]);

        if ($response->failed()) {
            return response()->json(['insight' => $this->fallbackInsight($stats, $resident->first_name)]);
        }

        $insight = $response->json('choices.0.message.content') ?? $this->fallbackInsight($stats, $resident->first_name);

        return response()->json(['insight' => trim($insight)]);
    }

    private function fallbackInsight(array $stats, string $name): string
    {
        if ($stats['rejected'] > 0) {
            return "Hi {$name}, you have {$stats['rejected']} rejected request(s). Please review the remarks and consider re-filing with the correct information.";
        }
        if ($stats['approved'] > 0) {
            return "Hi {$name}, you have {$stats['approved']} approved document(s) ready for pick-up at the barangay hall. Please bring a valid ID.";
        }
        if ($stats['pending'] > 0 || $stats['processing'] > 0) {
            return "Hi {$name}, your request(s) are currently being processed. Please check back soon for updates.";
        }
        if ($stats['released'] > 0) {
            return "Hi {$name}, all your requests have been released. You're all set! Feel free to make a new request anytime.";
        }
        return "Hi {$name}, your requests are up to date. Everything looks good!";
    }
}
