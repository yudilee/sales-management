<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function insights(Request $request) 
    {
        // Only allow managers/supervisors
        if (Auth::user()->mlevel < 5) {
            return redirect()->route('dashboard');
        }

        $days = $request->get('days', 30);
        $startDate = now()->subDays($days)->startOfDay();
        $endDate = now()->endOfDay();

        // 1. Top Salesmen (by Visit Count)
        $topSalesmen = DB::table('sales_visit')
            ->join('sales_user', 'sales_visit.employeeid', '=', 'sales_user.employeeid')
            ->select(
                'sales_user.firstname', 
                'sales_user.midname',
                DB::raw('count(*) as total_visits'),
                DB::raw('count(distinct sales_visit.prospectid) as unique_companies')
            )
            ->whereBetween('sales_visit.datevisit', [$startDate, $endDate])
            ->groupBy('sales_user.employeeid', 'sales_user.firstname', 'sales_user.midname')
            ->orderByDesc('total_visits')
            ->limit(5)
            ->get();

        // 2. Visit Trends (Daily counts)
        $dailyVisits = DB::table('sales_visit')
            ->select(
                DB::raw('DATE(datevisit) as date'),
                DB::raw('count(*) as count')
            )
            ->whereBetween('datevisit', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Fill in missing dates for the chart
        $trendData = [];
        $current = $startDate->copy();
        while ($current <= $endDate) {
            $dateStr = $current->format('Y-m-d');
            $record = $dailyVisits->firstWhere('date', $dateStr);
            $trendData[] = [
                'date' => $current->format('d M'),
                'count' => $record ? $record->count : 0
            ];
            $current->addDay();
        }

        // 3. Activity Feed (Recent Visits)
        $recentActivities = DB::table('sales_visit')
            ->join('sales_user', 'sales_visit.employeeid', '=', 'sales_user.employeeid')
            ->join('sales_prospect', 'sales_visit.prospectid', '=', 'sales_prospect.prospectid')
            ->join('sales_company', 'sales_prospect.codeid', '=', 'sales_company.companyid')
            ->select(
                'sales_visit.*',
                'sales_visit.memovisit as note',
                'sales_user.firstname',
                'sales_user.midname',
                'sales_company.compname',
                'sales_prospect.progress'
            )
            ->orderByDesc('sales_visit.datevisit')
            ->limit(10)
            ->get();

        return view('manager.dashboard', compact('topSalesmen', 'trendData', 'recentActivities', 'days'));
    }
}
