<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body  { font-family: Arial, sans-serif; font-size: 10px; margin: 0; padding: 16px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #1a3c6e; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { color: #1a3c6e; font-size: 15px; margin: 0 0 3px; }
        .header p  { color: #64748b; font-size: 9px; margin: 0; }

        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary-table td { padding: 5px 10px; font-size: 10px; }
        .summary-box { background: #f0f4fa; border: 1px solid #c8d6e8; border-radius: 3px; text-align: center; padding: 6px 4px; }
        .summary-box .val { font-size: 16px; font-weight: bold; color: #1a3c6e; }
        .summary-box .lbl { font-size: 8px; color: #64748b; text-transform: uppercase; letter-spacing: .04em; }

        .section-title { font-size: 11px; font-weight: bold; color: #1a3c6e; border-bottom: 1px solid #c8d6e8;
            padding-bottom: 4px; margin: 14px 0 8px; text-transform: uppercase; letter-spacing: .05em; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data thead tr { background: #1a3c6e; }
        table.data thead th { color: #fff; padding: 5px 6px; text-align: left; font-size: 9px;
            text-transform: uppercase; letter-spacing: .04em; }
        table.data tbody td { padding: 4px 6px; border-bottom: 1px solid #e8edf5; font-size: 9px; vertical-align: top; }
        table.data tbody tr:nth-child(even) td { background: #f8fafc; }

        .badge { display: inline; padding: 1px 5px; border-radius: 3px; font-size: 8px; font-weight: bold; }
        .badge-approved   { background: #dcfce7; color: #166534; }
        .badge-released   { background: #dbeafe; color: #1e40af; }
        .badge-pending    { background: #fef9c3; color: #92400e; }
        .badge-rejected   { background: #fee2e2; color: #991b1b; }
        .badge-processing { background: #f3e8ff; color: #6b21a8; }

        .footer { margin-top: 18px; font-size: 8px; color: #94a3b8; text-align: center;
            border-top: 1px solid #e8edf5; padding-top: 8px; }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <h1>E-Barangay System &mdash; Annual Report {{ $year }}</h1>
        <p>Generated on {{ now()->format('F j, Y \a\t g:i A') }} &nbsp;|&nbsp; All document requests for the year {{ $year }}</p>
    </div>

    {{-- SUMMARY BOXES --}}
    @php
        $total      = $data->count();
        $released   = $data->where('status', 'released')->count();
        $approved   = $data->where('status', 'approved')->count();
        $pending    = $data->where('status', 'pending')->count();
        $rejected   = $data->where('status', 'rejected')->count();
        $revenue    = $data->sum(fn($r) => $r->payment?->amount ?? 0);
    @endphp
    <table class="summary-table">
        <tr>
            <td><div class="summary-box"><div class="val">{{ $total }}</div><div class="lbl">Total Requests</div></div></td>
            <td><div class="summary-box"><div class="val">{{ $released }}</div><div class="lbl">Released</div></div></td>
            <td><div class="summary-box"><div class="val">{{ $approved }}</div><div class="lbl">Approved</div></div></td>
            <td><div class="summary-box"><div class="val">{{ $pending }}</div><div class="lbl">Pending</div></div></td>
            <td><div class="summary-box"><div class="val">{{ $rejected }}</div><div class="lbl">Rejected</div></div></td>
            <td><div class="summary-box"><div class="val">&#8369;{{ number_format($revenue, 2) }}</div><div class="lbl">Revenue</div></div></td>
        </tr>
    </table>

    {{-- DETAIL TABLE --}}
    <div class="section-title">Document Request Details</div>
    <table class="data">
        <thead>
            <tr>
                <th>Control #</th>
                <th>Resident</th>
                <th>Document Type</th>
                <th>Status</th>
                <th>Processed By</th>
                <th>Role</th>
                <th>Approved</th>
                <th>Fee</th>
                <th>Date Filed</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $req)
            <tr>
                <td>{{ $req->control_number }}</td>
                <td>{{ $req->resident->full_name }}</td>
                <td>{{ $req->documentType->name }}</td>
                <td>
                    <span class="badge badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span>
                </td>
                <td>{{ $req->processedBy?->name ?? '—' }}</td>
                <td>{{ $req->processedBy?->role?->display_name ?? '—' }}</td>
                <td>{{ $req->approved_at?->format('M d, Y') ?? '—' }}</td>
                <td>&#8369;{{ number_format($req->documentType->fee, 2) }}</td>
                <td>{{ $req->created_at->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center;color:#94a3b8;padding:12px">No records found for {{ $year }}.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        This report is system-generated by the E-Barangay Portal &mdash; {{ now()->format('Y') }}
    </div>

</body>
</html>
