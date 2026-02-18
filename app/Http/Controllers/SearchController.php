<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    /**
     * Search companies and prospects via AJAX.
     */
    public function search(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $results = [];
        $searchTerm = '%' . $query . '%';
        $user = Auth::user();

        // Search companies
        $companies = DB::table('sales_company')
            ->where(function ($q) use ($searchTerm) {
                $q->where('compname', 'LIKE', $searchTerm)
                  ->orWhere('companyid', 'LIKE', $searchTerm);
            })
            ->when($user->mlevel == 4, function ($q) use ($user) {
                // Salesman can only see own companies
                return $q->where('cdempl', $user->employeeid);
            })
            ->select('companyid', 'compname', 'city')
            ->limit(6)
            ->get();

        foreach ($companies as $company) {
            $results[] = [
                'type' => 'Company',
                'title' => $company->compname,
                'subtitle' => $company->companyid . ($company->city ? ' · ' . $company->city : ''),
                'url' => url('/company/show/' . $company->companyid),
                'icon' => 'building',
            ];
        }

        // Search prospects
        $prospects = DB::table('sales_prospect')
            ->join('sales_company', 'sales_prospect.codeid', '=', 'sales_company.companyid')
            ->where(function ($q) use ($searchTerm) {
                $q->where('sales_prospect.prospectid', 'LIKE', $searchTerm)
                  ->orWhere('sales_company.compname', 'LIKE', $searchTerm);
            })
            ->when($user->mlevel == 4, function ($q) use ($user) {
                return $q->where('sales_prospect.employeeid', $user->employeeid);
            })
            ->select('sales_prospect.prospectid', 'sales_company.compname', 'sales_prospect.codeid')
            ->limit(4)
            ->get();

        foreach ($prospects as $prospect) {
            $results[] = [
                'type' => 'Prospect',
                'title' => $prospect->compname,
                'subtitle' => 'Prospect: ' . $prospect->prospectid,
                'url' => url('/visit/show/' . $prospect->prospectid),
                'icon' => 'user',
            ];
        }

        return response()->json($results);
    }
}
