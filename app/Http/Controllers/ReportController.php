<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Company;
use App\Models\Transfer;
use App\Models\CompanyEdit;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function rejectedCompanies()
    {
        // define rejected status as 2 based on other controllers
        $rejectedTransfers = DB::table('sales_transfer')
            ->join('sales_company', 'sales_transfer.companyid', '=', 'sales_company.companyid')
            ->join('sales_user', 'sales_transfer.emplnew', '=', 'sales_user.employeeid')
            ->select('sales_transfer.*', 'sales_company.compname', 'sales_user.firstname as new_salesman')
            ->where('sales_transfer.fstatus', 2)
            ->orderBy('sales_transfer.dapprove1', 'desc')
            ->get();

        $rejectedEdits = DB::table('sales_edit_company')
            ->join('sales_company', 'sales_edit_company.companyid', '=', 'sales_company.companyid')
            ->select('sales_edit_company.*', 'sales_company.compname')
            ->where('sales_edit_company.fstatus', 2)
            ->orderBy('sales_edit_company.modtime', 'desc')
            ->get();

        return view('report.rejected', compact('rejectedTransfers', 'rejectedEdits'));
    }

    public function transferableCompanies()
    {
        // Companies with no visits in the last 3 months (90 days)
        // And currently assigned to a salesman (not admin/system)
        
        $threeMonthsAgo = Carbon::now()->subMonths(3);

        $companies = DB::table('sales_company')
            ->join('sales_user', 'sales_company.cdempl', '=', 'sales_user.employeeid')
            ->leftJoin('sales_visit', function($join) {
                $join->on('sales_company.companyid', '=', 'sales_visit.prospectid'); 
            })
            ->select('sales_company.companyid', 'sales_company.compname', 'sales_company.address1', 'sales_company.city', 'sales_user.firstname as salesman', 'sales_user.employeeid')
            ->whereNotExists(function ($query) use ($threeMonthsAgo) {
                 $query->select(DB::raw(1))
                       ->from('sales_visit')
                       ->join('sales_prospect', 'sales_visit.prospectid', '=', 'sales_prospect.prospectid')
                       ->whereColumn('sales_prospect.codeid', 'sales_company.companyid')
                       ->where('sales_visit.datevisit', '>=', $threeMonthsAgo);
            });

        // Search
        if (request()->filled('search')) {
            $search = request()->search;
            $companies->where(function($q) use ($search) {
                $q->where('sales_company.companyid', 'like', "%{$search}%")
                  ->orWhere('sales_company.compname', 'like', "%{$search}%")
                  ->orWhere('sales_company.city', 'like', "%{$search}%")
                  ->orWhere('sales_user.firstname', 'like', "%{$search}%");
            });
        }

        // Sorting
        if (request()->filled('sort')) {
            $sort = request()->sort;
            $dir = request()->input('dir', 'asc');
            
            $map = [
                'id' => 'sales_company.companyid',
                'name' => 'sales_company.compname',
                'city' => 'sales_company.city', // Assuming city exists on company table (verified in other file)
                'salesman' => 'sales_user.firstname',
            ];

            if (isset($map[$sort])) {
                $companies->orderBy($map[$sort], $dir);
            } else {
                $companies->orderBy('sales_company.compname', $dir);
            }
        } else {
            $companies->orderBy('sales_company.compname');
        }

        $companies = $companies->paginate(50);

        return view('report.transferable', compact('companies'));
    }
}
