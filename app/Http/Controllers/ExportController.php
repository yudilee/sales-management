<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\CompanyExport;
use App\Exports\ProspectExport;
use App\Exports\VisitExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExportController extends Controller
{

    /**
     * Export companies as Excel or PDF
     */
    public function exportCompanies(Request $request, $format = 'xlsx')
    {
        $from = $request->get('from');
        $to = $request->get('to');

        if ($format === 'pdf') {
            return $this->exportPdf('companies', $from, $to);
        }

        $filename = 'companies_' . now()->format('Y-m-d_His') . '.xlsx';
        return Excel::download(new CompanyExport($from, $to), $filename);
    }

    /**
     * Export prospects as Excel or PDF
     */
    public function exportProspects(Request $request, $format = 'xlsx')
    {
        $from = $request->get('from');
        $to = $request->get('to');

        if ($format === 'pdf') {
            return $this->exportPdf('prospects', $from, $to);
        }

        $filename = 'prospects_' . now()->format('Y-m-d_His') . '.xlsx';
        return Excel::download(new ProspectExport($from, $to), $filename);
    }

    /**
     * Export visits as Excel or PDF
     */
    public function exportVisits(Request $request, $format = 'xlsx')
    {
        $from = $request->get('from');
        $to = $request->get('to');

        if ($format === 'pdf') {
            return $this->exportPdf('visits', $from, $to);
        }

        $filename = 'visits_' . now()->format('Y-m-d_His') . '.xlsx';
        return Excel::download(new VisitExport($from, $to), $filename);
    }

    /**
     * Generate styled PDF report
     */
    protected function exportPdf($type, $from, $to)
    {
        ini_set('memory_limit', '512M');
        $maxPdfRows = 500; // dompdf is memory-intensive with large tables

        $user = Auth::user();
        $data = [];
        $title = '';
        $headings = [];

        switch ($type) {
            case 'companies':
                $title = 'Company Report';
                $headings = ['Company ID', 'Company Name', 'City', 'Category', 'Salesman', 'Contact', 'Phone', 'Email'];
                $data = DB::table('sales_company')
                    ->where('isDelete', 0)
                    ->when($user->mlevel == 4, fn($q) => $q->where('cdempl', $user->employeeid))
                    ->when($from, fn($q) => $q->whereDate('cretime', '>=', $from))
                    ->when($to, fn($q) => $q->whereDate('cretime', '<=', $to))
                    ->select(
                        'companyid', 'compname', 'city',
                        DB::raw("CASE category WHEN 1 THEN 'A' WHEN 2 THEN 'B' WHEN 3 THEN 'C' ELSE '-' END as category"),
                        'cdempl as salesman', 'contname as contact', 'workphone as phone', 'emailname as email'
                    )
                    ->orderBy('compname')
                    ->limit($maxPdfRows)
                    ->get()
                    ->toArray();
                break;

            case 'prospects':
                $title = 'Prospect Report';
                $headings = ['Prospect ID', 'Company', 'City', 'Status', 'Progress', 'Next Visit', 'Salesman', 'Payment'];
                $data = DB::table('sales_prospect')
                    ->join('sales_company', 'sales_prospect.codeid', '=', 'sales_company.companyid')
                    ->where('sales_prospect.isDelete', 0)
                    ->when($user->mlevel == 4, fn($q) => $q->where('sales_prospect.employeeid', $user->employeeid))
                    ->when($from, fn($q) => $q->whereDate('sales_prospect.cretime', '>=', $from))
                    ->when($to, fn($q) => $q->whereDate('sales_prospect.cretime', '<=', $to))
                    ->select(
                        'sales_prospect.prospectid', 'sales_company.compname', 'sales_company.city',
                        DB::raw("CASE sales_prospect.status WHEN 0 THEN 'Open' WHEN 1 THEN 'Won' WHEN 2 THEN 'Lost' ELSE '-' END as status"),
                        DB::raw("CONCAT(sales_prospect.progress, '%') as progress"),
                        'sales_prospect.dnxtvisit as next_visit',
                        'sales_prospect.employeeid as salesman',
                        DB::raw("CASE sales_prospect.paymntype WHEN 'C' THEN 'Cash' WHEN 'L' THEN 'Leasing' WHEN 'K' THEN 'Credit' ELSE '-' END as payment")
                    )
                    ->orderBy('sales_prospect.prospectid', 'desc')
                    ->limit($maxPdfRows)
                    ->get()
                    ->toArray();
                break;

            case 'visits':
                $title = 'Visit Report';
                $headings = ['Visit Date', 'Prospect ID', 'Company', 'Progress', 'Memo', 'Salesman'];
                $data = DB::table('sales_visit')
                    ->join('sales_prospect', 'sales_visit.prospectid', '=', 'sales_prospect.prospectid')
                    ->join('sales_company', 'sales_prospect.codeid', '=', 'sales_company.companyid')
                    ->when($user->mlevel == 4, fn($q) => $q->where('sales_visit.employeeid', $user->employeeid))
                    ->when($from, fn($q) => $q->whereDate('sales_visit.datevisit', '>=', $from))
                    ->when($to, fn($q) => $q->whereDate('sales_visit.datevisit', '<=', $to))
                    ->select(
                        'sales_visit.datevisit as visit_date',
                        'sales_visit.prospectid',
                        'sales_company.compname',
                        DB::raw("CONCAT(sales_visit.fprogress, '%') as progress"),
                        'sales_visit.memovisit as memo',
                        'sales_visit.employeeid as salesman'
                    )
                    ->orderBy('sales_visit.datevisit', 'desc')
                    ->limit($maxPdfRows)
                    ->get()
                    ->toArray();
                break;
        }

        $pdf = Pdf::loadView('exports.report', [
            'title' => $title,
            'headings' => $headings,
            'data' => $data,
            'from' => $from,
            'to' => $to,
            'exportedBy' => $user->name ?? $user->username,
            'exportedAt' => now()->format('d M Y H:i'),
        ]);

        $pdf->setPaper('A4', 'landscape');

        $filename = $type . '_' . now()->format('Y-m-d_His') . '.pdf';
        return $pdf->download($filename);
    }
}
