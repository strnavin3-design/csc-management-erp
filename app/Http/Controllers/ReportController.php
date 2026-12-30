<?php

namespace App\Http\Controllers;

use App\Exports\GenericReportExport;
use App\Models\Branch;
use App\Models\Setting;
use App\Services\AuditService;
use App\Services\ReportService;
use App\Support\BranchContext;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function exportPdf(Request $request, string $type): Response
    {
        $branchId = $this->resolveBranchId($request);
        $from = $request->query('from');
        $to = $request->query('to');
        $customerId = $request->query('customer_id') ? (int) $request->query('customer_id') : null;

        $report = ReportService::buildExport($type, $branchId, $from, $to, $customerId);
        $branchLabel = $branchId ? (Branch::query()->find($branchId)?->name ?? 'Branch') : 'All Branches';

        $pdf = Pdf::loadView('pdf.generic-report', [
            'report' => $report,
            'companyName' => Setting::getValue('company_name', config('app.name')),
            'branchLabel' => $branchLabel,
            'fromDate' => $from,
            'toDate' => $to,
            'generatedBy' => $request->user()?->name ?? 'System',
        ])->setPaper('a4', 'landscape');

        AuditService::log('exported', 'reports', "Exported PDF report: {$report['title']}", branchId: $branchId);

        return $pdf->download("csc-report-{$type}-" . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request, string $type): BinaryFileResponse
    {
        $branchId = $this->resolveBranchId($request);
        $from = $request->query('from');
        $to = $request->query('to');
        $customerId = $request->query('customer_id') ? (int) $request->query('customer_id') : null;

        $report = ReportService::buildExport($type, $branchId, $from, $to, $customerId);

        AuditService::log('exported', 'reports', "Exported Excel report: {$report['title']}", branchId: $branchId);

        $export = new GenericReportExport($report['title'], $report['headings'], $report['rows']);

        return Excel::download($export, "csc-report-{$type}-" . now()->format('Ymd-His') . '.xlsx');
    }

    private function resolveBranchId(Request $request): ?int
    {
        $reqBranch = $request->query('branch_id');
        if (BranchContext::canAccessAllBranches($request->user())) {
            if ($reqBranch === 'all' || $reqBranch === '' || $reqBranch === null) {
                return BranchContext::activeBranchId($request->user());
            }
            return (int) $reqBranch;
        }

        if ($reqBranch && BranchContext::allowedBranchIds($request->user())->contains((int) $reqBranch)) {
            return (int) $reqBranch;
        }

        return BranchContext::requiredBranchId($request->user());
    }
}
