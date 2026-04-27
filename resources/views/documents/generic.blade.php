<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 20px; }
        .header { border-bottom: 2px solid #1a3c6e; padding-bottom: 12px; margin-bottom: 20px; }
        .republic { font-size: 10px; color: #555; margin: 0 0 2px; text-align:center; }
        .brgy-name { color: #1a3c6e; margin: 2px 0; font-size: 16px; font-weight: bold; text-transform: uppercase; text-align:center; }
        .address { margin: 2px 0; color: #555; font-size: 10px; text-align:center; }
        .doc-title { text-align: center; font-size: 18px; font-weight: bold; text-transform: uppercase;
            letter-spacing: 2px; margin: 20px 0; color: #1a3c6e; }
        .control-no { text-align: right; font-size: 10px; color: #888; margin-bottom: 15px; }
        .body-text { line-height: 1.8; text-align: justify; margin: 15px 0; }
        .resident-name { font-weight: bold; text-transform: uppercase; }
        .footer { margin-top: 20px; font-size: 10px; color: #888; text-align: center; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td width="70" align="left" valign="middle">
                    @if($logoBase64)
                    <img src="{{ $logoBase64 }}" width="65" height="65" alt="Logo">
                    @endif
                </td>
                <td align="center" valign="middle">
                    <p class="republic">Republic of the Philippines</p>
                    <p class="brgy-name">{{ strtoupper($page->barangay_name ?? 'Barangay Sample') }}</p>
                    <p class="address">{{ $page->municipality ?? 'Municipality of Sample' }}, {{ $page->province ?? 'Province of Sample' }}</p>
                    @if($page->contact_phone || $page->contact_email)
                    <p class="address">
                        @if($page->contact_phone)Tel: {{ $page->contact_phone }}@endif
                        @if($page->contact_phone && $page->contact_email) | @endif
                        @if($page->contact_email)Email: {{ $page->contact_email }}@endif
                    </p>
                    @endif
                </td>
                <td width="70" align="right" valign="middle">
                    @if($bagongPilipinasLogo)
                    <img src="{{ $bagongPilipinasLogo }}" width="65" height="65" alt="Bagong Pilipinas">
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="control-no">Control No.: {{ $documentRequest->control_number }}</div>

    <div class="doc-title">{{ $documentRequest->documentType->name }}</div>

    <div class="body-text">
        <p>TO WHOM IT MAY CONCERN:</p>
        <p>
            This is to certify that <span class="resident-name">{{ $documentRequest->resident->full_name }}</span>,
            {{ $documentRequest->resident->age }} years old, {{ $documentRequest->resident->civil_status }},
            {{ $documentRequest->resident->sex }}, is a bonafide resident of
            <strong>{{ $documentRequest->resident->address }}</strong>,
            this Barangay, as per records on file in this office.
        </p>
        <p>
            This certification is issued upon the request of the above-named person for the purpose of
            <strong>{{ $documentRequest->purpose }}</strong>.
        </p>
        <p>
            Issued this <strong>{{ now()->format('jS') }}</strong> day of
            <strong>{{ now()->format('F Y') }}</strong> at {{ $page->barangay_name ?? 'Barangay Sample' }}.
        </p>
    </div>

    {{-- SIGNATURE + APPROVER BLOCK --}}
    <br><br>
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:30px">
        <tr>
            {{-- Left: signature line --}}
            <td width="45%" valign="bottom">
                <br><br><br><br>
                <table width="200" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="border-top:1px solid #000;padding-top:5px;text-align:center">
                            <strong>{{ strtoupper($captain?->full_name ?? 'BARANGAY CAPTAIN') }}</strong><br>
                            <span style="font-size:10px">{{ $captain?->position ?? 'Punong Barangay' }}</span>
                        </td>
                    </tr>
                </table>
            </td>

            {{-- Right: approver info box --}}
            <td width="55%" valign="bottom" align="right">
                <table cellpadding="0" cellspacing="0" width="240" align="right"
                    style="background:#f0f4fa;border:1px solid #c8d6e8;border-radius:4px">
                    <tr>
                        <td style="padding:8px 12px">
                            <p style="font-size:9px;color:#888;text-transform:uppercase;letter-spacing:.05em;margin:0 0 4px 0">
                                &#10003; Approved / Processed by
                            </p>
                            <p style="font-size:11px;font-weight:bold;color:#1a3c6e;margin:0">
                                {{ $documentRequest->processedBy?->name ?? '—' }}
                            </p>
                            <p style="font-size:9px;color:#555;margin:2px 0 0 0">
                                {{ $documentRequest->processedBy?->role?->display_name ?? 'Staff' }}
                            </p>
                            @if($documentRequest->approved_at)
                            <p style="font-size:9px;color:#555;margin:4px 0 0 0">
                                Approved: {{ $documentRequest->approved_at->format('M j, Y g:i A') }}
                            </p>
                            @endif
                            <p style="font-size:9px;color:#555;margin:2px 0 0 0">
                                Released: {{ $releasedAt->format('M j, Y g:i A') }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- QR CODE --}}
    <br><br>
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="right">
                <table cellpadding="0" cellspacing="0" align="right">
                    <tr>
                        <td align="center">
                            <img src="data:image/svg+xml;base64,{{ $qrCode }}" width="80" height="80">
                            <br>
                            <span style="font-size:9px;color:#888">Scan to verify</span><br>
                            <span style="font-size:9px;color:#888">{{ $documentRequest->control_number }}</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="footer">
        This document is electronically generated and verified. Scan QR code to verify authenticity.
    </div>

</body>
</html>
