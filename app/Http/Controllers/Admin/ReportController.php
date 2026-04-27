<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\Payment;
use App\Models\Resident;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $year = request('year', now()->year);

        $monthly_docs = DocumentRequest::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )->whereYear('created_at', $year)->groupBy('month')->orderBy('month')->get()
            ->keyBy('month');

        $monthly_revenue = Payment::select(
            DB::raw('MONTH(paid_at) as month'),
            DB::raw('SUM(amount) as total')
        )->where('status', 'paid')->whereYear('paid_at', $year)
            ->groupBy('month')->orderBy('month')->get()->keyBy('month');

        $doc_type_stats = DocumentRequest::select('document_type_id', DB::raw('COUNT(*) as count'))
            ->with('documentType')->groupBy('document_type_id')->get();

        $demographics = [
            'male' => Resident::where('sex', 'Male')->count(),
            'female' => Resident::where('sex', 'Female')->count(),
            'senior' => Resident::where('is_senior', true)->count(),
            'pwd' => Resident::where('is_pwd', true)->count(),
            'indigent' => Resident::where('is_indigent', true)->count(),
            'voter' => Resident::where('is_voter', true)->count(),
        ];

        return view('admin.reports.index', compact('monthly_docs', 'monthly_revenue', 'doc_type_stats', 'demographics', 'year'));
    }

    public function exportPdf(Request $request)
    {
        $year = $request->year ?? now()->year;
        $type = $request->type ?? 'summary';

        $data = DocumentRequest::with(['resident', 'documentType', 'payment', 'processedBy.role'])
            ->whereYear('created_at', $year)->get();

        $chroot = is_dir(base_path('public_html')) ? base_path('public_html') : base_path('public');

        $pdf = Pdf::setOptions([
            'chroot'               => $chroot,
            'isRemoteEnabled'      => false,
            'isHtml5ParserEnabled' => true,
            'defaultFont'          => 'Arial',
        ])->loadView('admin.reports.pdf', compact('data', 'year', 'type'));

        return $pdf->download("report-{$year}.pdf");
    }
}
