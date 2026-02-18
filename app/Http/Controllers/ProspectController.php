<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProspectController extends Controller
{
    /**
     * Display a listing of prospects based on KPI filters.
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        $dateFrom = $request->get('from', now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('to', now()->format('Y-m-d'));
        
        // Base Query (Same as HomeController KPI)
        $query = DB::table('sales_prospect')
            ->join('sales_company', 'sales_company.companyid', '=', 'sales_prospect.codeid')
            ->select(
                'sales_prospect.*', 
                'sales_company.compname', 
                'sales_company.city'
            );

        // Permission Logic (Same as HomeController)
        $user = Auth::user();
        if ($user->mlevel == 4) { // Sales level
            $query->join('sales_user', 'sales_user.employeeid', '=', 'sales_company.cdempl')
                ->where(function($q) use ($user) {
                    $q->where('sales_company.cdempl', '=', $user->employeeid)
                      ->orWhere('sales_user.csupv', '=', $user->employeeid);
                });
        }

        // Filter Logic based on KPI Type
        $title = 'Prospect List';
        
        switch ($type) {
            case 'won':
                $title = 'Deals Won';
                $query->whereBetween('sales_prospect.stdate6', [$dateFrom, $dateTo]);
                break;

            case 'win_rate':
                $title = 'Win Rate (Closed Dates)';
                // Win Rate includes both Won (6) and Lost (9)
                $query->where(function($q) use ($dateFrom, $dateTo) {
                    $q->whereBetween('sales_prospect.stdate6', [$dateFrom, $dateTo])
                      ->orWhereBetween('sales_prospect.stdate9', [$dateFrom, $dateTo]);
                });
                break;

            case 'new':
                $title = 'New Leads';
                $query->whereBetween('sales_prospect.cretime', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59']);
                break;

            case 'pipeline':
                $title = 'Active Pipeline';
                $query->whereIn('sales_prospect.status', ['1','2','3','4','5'])
                      ->where(function($p){ 
                          $p->whereNull('sales_prospect.ffinish')
                            ->orWhere('sales_prospect.ffinish','=',0); 
                      });
                break;

            case 'visits':
                $title = 'Upcoming Visits (Before '.$dateTo.')';
                $query->whereDate('sales_prospect.dnxtvisit', '<', $dateTo)
                      ->where(function($p){ 
                          $p->whereNull('sales_prospect.ffinish')
                            ->orWhere('sales_prospect.ffinish','=',0); 
                      });
                break;

            case 'followups':
                $dhari = $request->get('dhari', 90);
                $title = 'Follow-ups (Need Attention)';
                $query->where(function($a) use($dhari){
                    $a->where('sales_prospect.dldat','<=',now()->subDays($dhari))
                    ->orWhere(function($b) use ($dhari){
                        $b->where('sales_prospect.cretime','<=',now()->subDays($dhari))
                          ->whereNull('sales_prospect.dldat');
                    });
                })
                ->where(function($p){
                    $p->whereNull('sales_prospect.ffinish')
                    ->orWhere('sales_prospect.ffinish','=',0);
                });
                break;
                
            default:
                // Fallback or 'all'
                break;
        }

        // Get results (paginated)
        $prospects = $query->orderBy('sales_prospect.cretime', 'desc')->paginate(20)->withQueryString();

        return view('prospect.index', compact('prospects', 'title', 'type', 'dateFrom', 'dateTo'));
    }
}
