<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Company;
use App\Models\Prospect;
use App\Models\Transfer;
use Illuminate\Support\Str;
// use ConsoleTVs\Charts\Facades\Charts;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Date range filtering
        $dateTo = $request->get('to', now()->format('Y-m-d'));
        $dateFrom = $request->get('from', now()->subDays(30)->format('Y-m-d'));

        // Logic to update passwords for users with fchange=1 (Legacy logic preserved)
        // $data = User::where('fchange',1)->get();
        // foreach ($data as $dt) {
        //     User::where('id', $dt->id)
        //     ->update([
        //         'password'=>bcrypt($dt->mpaswrd),
        //     ]);
        // }

        if(Auth::user()->mlevel==4)
        {
            $dataAdd = DB::table('sales_edit_company')
            ->join('sales_company','sales_company.companyid','=','sales_edit_company.companyid')
            ->join('sales_user','sales_user.employeeid','=','sales_company.cdempl')
            ->select('sales_edit_company.*','sales_company.cdempl','sales_company.compname','sales_user.firstname','sales_user.midname')
            ->where('sales_edit_company.fstatus',0)
            ->where(function($q){
                $q->where('sales_company.cdempl','=',Auth::user()->employeeid)
                ->orWhere('sales_user.csupv','=',Auth::user()->employeeid);
            })
            ->get();
        } else {
            $dataAdd = DB::table('sales_edit_company')
            ->join('sales_company','sales_company.companyid','=','sales_edit_company.companyid')
            ->join('sales_user','sales_user.employeeid','=','sales_company.cdempl')
            ->select('sales_edit_company.*','sales_company.cdempl','sales_company.compname','sales_user.firstname','sales_user.midname')
            ->where('sales_edit_company.fstatus',0)
            ->get();
        }
        

        if(Auth::user()->mlevel<=4)
        {
            $datac = DB::table('sales_company_temporary')
            ->join('sales_user','sales_user.employeeid','=','sales_company_temporary.cdempl')
            ->select('sales_company_temporary.*','sales_user.firstname','sales_user.midname')
            ->where('sales_company_temporary.fstatus',0)
            ->where(function($q){
                $q->where('sales_company.cdempl','=',Auth::user()->employeeid)
                ->orWhere('sales_user.csupv','=',Auth::user()->employeeid);
            })
            ->get();
        }
        else if(Auth::user()->mlevel==5)
        {
            $datac = DB::table('sales_company_temporary')
            ->join('sales_user','sales_user.employeeid','=','sales_company_temporary.cdempl')
            ->select('sales_company_temporary.*','sales_user.firstname','sales_user.midname')
            ->where('sales_company_temporary.fstatus',0)
            ->where('sales_company_temporary.creby','=',Auth::user()->employeeid)
            ->get();
        }  
        else if(Auth::user()->mlevel==6 || Auth::user()->mlevel==7)
        {
            $datac = DB::table('sales_company_temporary')
            ->join('sales_user','sales_user.employeeid','=','sales_company_temporary.cdempl')
            ->select('sales_company_temporary.*','sales_user.firstname','sales_user.midname')
            ->where('sales_company_temporary.fstatus',0)
            ->where('sales_company_temporary.id_brc','=',Auth::user()->id_brc)
            ->get();
        }       
        else
        {
            $datac = DB::table('sales_company_temporary')
            ->join('sales_user','sales_user.employeeid','=','sales_company_temporary.cdempl')
            ->select('sales_company_temporary.*','sales_user.firstname','sales_user.midname')
            ->where('sales_company_temporary.fstatus',0)
            ->get();
        }
        
        if(Auth::user()->mlevel==4)
        {
            $datan = DB::table('sales_prospect')
            ->join('sales_company','sales_company.companyid','=','sales_prospect.codeid')
            ->join('sales_user','sales_user.employeeid','=','sales_company.cdempl')
            ->select('sales_prospect.*','sales_company.compname') 
            ->whereDate('sales_prospect.dnxtvisit','<',$dateTo)
            ->where(function($q){
                $q->where('sales_company.cdempl','=',Auth::user()->employeeid)
                ->orWhere('sales_user.csupv','=',Auth::user()->employeeid);
            })
            ->where(function($p){
                $p->whereNull('sales_prospect.ffinish')
                ->orWhere('sales_prospect.ffinish','=',0);
            })
            ->get();
        } else {
            $datan = DB::table('sales_prospect')
            ->join('sales_company','sales_company.companyid','=','sales_prospect.codeid')
            ->select('sales_prospect.*','sales_company.compname')  
            ->whereDate('sales_prospect.dnxtvisit','<',$dateTo)
            ->where(function($p){
                $p->whereNull('sales_prospect.ffinish')
                ->orWhere('sales_prospect.ffinish','=',0);
            })
            ->get();  
        }

        $nHot = Company::where('category',1)->count();
        $nProspect = Company::where('category',2)->count();
        $nNone = Company::where('category',3)->count();
        $nBad = Company::where('category',4)->count();

        // Charts commented out for now
        // $donut  =	 Charts::create('donut', 'highcharts')
        // 		    ->title('Company Donut Chart')
        // 		    ->labels(['Hot Prospect','Prospect','None','Bad Customer'])				    
        //             ->colors(['#f39c12','#00a65a','#00c0ef','#f56954'])
        //             ->values([$nHot, $nProspect, $nNone, $nBad])
        // 		    ->dimensions(500,500)
        // 		    ->responsive(false);

        $nOrder = Prospect::where('status','6')->count();
        $nCancel = Prospect::where('status','9')->count();

        // $pie  =	 Charts::create('pie', 'highcharts')
        // 		    ->title('Prospect Pie Chart')
        // 		    ->labels(['Deal','No Deal'])				    
        //             ->colors(['#00c0ef','#f56954'])
        //             ->values([$nOrder, $nCancel])
        // 		    ->dimensions(500,500)
        // 		    ->responsive(false);
        
        // Placeholder for charts to avoid view errors
        $donut = null;
        $pie = null;

        if(is_null($request->dhari))
        {
            $dhari=90;
        } else {
            $dhari=$request->dhari;
        }


        $dataf = DB::table('sales_prospect')
        ->join('sales_company','sales_company.companyid','=','sales_prospect.codeid')
        ->select('sales_prospect.*','sales_company.compname') 
        ->where(function($a) use($dhari){
            $a->where('sales_prospect.dldat','<=',now()->subDays($dhari))
            ->orWhere(function($b) use ($dhari){
                $b->where('sales_prospect.cretime','<=',now()->subDays($dhari))
                  ->whereNull('sales_prospect.dldat');
            });
        })
        ->where(function($p){
            $p->whereNull('sales_prospect.ffinish')
            ->orWhere('sales_prospect.ffinish','=',0);
        })
        ->get();
        

        if(Auth::user()->mlevel==7)
        {
            $datag=DB::table('sales_transfer')
            ->join('sales_company','sales_company.companyid','=','sales_transfer.companyid')
            ->select('sales_transfer.*','sales_company.compname')
            ->where('sales_transfer.fstatus',0)
            ->where('sales_transfer.id_brc',Auth::user()->id_brc)
            ->where('sales_transfer.id_brc_requester',Auth::user()->id_brc)
            ->get();
        }
        elseif(Auth::user()->mlevel==8)
        {
            $datag=DB::table('sales_transfer')
            ->join('sales_company','sales_company.companyid','=','sales_transfer.companyid')
            ->select('sales_transfer.*','sales_company.compname')
            ->where('sales_transfer.fstatus',0)
            ->where('sales_transfer.mlevel',7)
            ->where('sales_transfer.id_brc','!=','sales_transfer.id_brc_requester')
            ->where(function($p){
                return $p ->whereNull('sales_transfer.dapprove1')
                         ->orWhere(function($q){
                            return $q->whereNotNull('sales_transfer.dapprove1')
                                    ->where('sales_transfer.approval1','!=',Auth::user()->employeeid)
                                    ->where('sales_transfer.fstatus',0);
                        });
            })
            ->get();
        }
        elseif(Auth::user()->mlevel==9)
        {
            $datag=DB::table('sales_transfer')
            ->join('sales_company','sales_company.companyid','=','sales_transfer.companyid')
            ->select('sales_transfer.*','sales_company.compname')
            ->where('sales_transfer.fstatus',0)
            ->get();
        }else{
            $datag="";
        }

        // --- KPI Calculations ---
        $kpiBase = DB::table('sales_prospect')->join('sales_company', 'sales_company.companyid', '=', 'sales_prospect.codeid');
        
        if (Auth::user()->mlevel == 4) {
             $kpiBase->join('sales_user', 'sales_user.employeeid', '=', 'sales_company.cdempl')
                ->where(function($q) {
                    $q->where('sales_company.cdempl', '=', Auth::user()->employeeid)
                      ->orWhere('sales_user.csupv', '=', Auth::user()->employeeid);
                });
        }

        // 1. Deals Won (Status 6/Car Delivery date in range)
        $kpiWon = (clone $kpiBase)->whereBetween('sales_prospect.stdate6', [$dateFrom, $dateTo])->count();
        
        // 2. Lost Sales (Status 9/Lost date in range) - for Win Rate calc
        $kpiLost = (clone $kpiBase)->whereBetween('sales_prospect.stdate9', [$dateFrom, $dateTo])->count();
        $winRate = ($kpiWon + $kpiLost) > 0 ? round(($kpiWon / ($kpiWon + $kpiLost)) * 100, 1) : 0;

        // 3. New Leads (Created in range)
        $kpiNew = (clone $kpiBase)->whereBetween('sales_prospect.cretime', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])->count();

        // 4. Active Pipeline (Status 1-5, not finished)
        $kpiPipe = (clone $kpiBase)->whereIn('sales_prospect.status', ['1','2','3','4','5'])
                    ->where(function($p){ $p->whereNull('sales_prospect.ffinish')->orWhere('sales_prospect.ffinish','=',0); })
                    ->count();

        return view('dashboard', ['datac'=>$datac,'dataAdd'=>$dataAdd,'datan'=>$datan,'dataf'=>$dataf,'datag'=>$datag,'dateTo'=>$dateTo,'dateFrom'=>$dateFrom,'pie'=>$pie,'donut'=>$donut,'dhari'=>$dhari,
            'kpiWon'=>$kpiWon, 'winRate'=>$winRate, 'kpiNew'=>$kpiNew, 'kpiPipe'=>$kpiPipe
        ]);
    }

    /**
     * Return dashboard stat counts as JSON for auto-refresh polling
     */
    public function stats(Request $request)
    {
        $user = Auth::user();
        $dateTo = $request->get('to', now()->format('Y-m-d'));
        $dhari = $request->get('dhari', 90);

        // Pending transfers
        $pendingTransfers = 0;
        if ($user->mlevel >= 7) {
            $query = DB::table('sales_transfer')
                ->where('fstatus', 0);
            if ($user->mlevel == 7) {
                $query->where('id_brc', $user->id_brc)
                      ->where('id_brc_requester', $user->id_brc);
            }
            $pendingTransfers = $query->count();
        }

        // Changed companies
        $changedCompanies = 0;
        if ($user->mlevel == 4) {
            $changedCompanies = DB::table('sales_edit_company')
                ->join('sales_company', 'sales_company.companyid', '=', 'sales_edit_company.companyid')
                ->join('sales_user', 'sales_user.employeeid', '=', 'sales_company.cdempl')
                ->where('sales_edit_company.fstatus', 0)
                ->where(function ($q) use ($user) {
                    $q->where('sales_company.cdempl', $user->employeeid)
                      ->orWhere('sales_user.csupv', $user->employeeid);
                })->count();
        } elseif ($user->mlevel == 9) {
            $changedCompanies = DB::table('sales_edit_company')->where('fstatus', 0)->count();
        }

        // Upcoming visits
        $upcomingVisits = DB::table('sales_prospect')
            ->join('sales_company', 'sales_company.companyid', '=', 'sales_prospect.codeid')
            ->whereDate('sales_prospect.dnxtvisit', '<', $dateTo)
            ->where(function ($p) {
                $p->whereNull('sales_prospect.ffinish')
                  ->orWhere('sales_prospect.ffinish', 0);
            })
            ->when($user->mlevel == 4, function ($q) use ($user) {
                return $q->join('sales_user', 'sales_user.employeeid', '=', 'sales_company.cdempl')
                    ->where(function ($sub) use ($user) {
                        $sub->where('sales_company.cdempl', $user->employeeid)
                            ->orWhere('sales_user.csupv', $user->employeeid);
                    });
            })->count();

        // Follow-ups
        $followUps = DB::table('sales_prospect')
            ->where(function ($a) use ($dhari) {
                $a->where('sales_prospect.dldat', '<=', now()->subDays($dhari))
                  ->orWhere(function ($b) use ($dhari) {
                      $b->where('sales_prospect.cretime', '<=', now()->subDays($dhari))
                        ->whereNull('sales_prospect.dldat');
                  });
            })
            ->where(function ($p) {
                $p->whereNull('sales_prospect.ffinish')
                  ->orWhere('sales_prospect.ffinish', 0);
            })->count();

        // --- KPI Stats (Auto-refresh) ---
        $kpiBase = DB::table('sales_prospect')->join('sales_company', 'sales_company.companyid', '=', 'sales_prospect.codeid');
        if ($user->mlevel == 4) {
             $kpiBase->join('sales_user', 'sales_user.employeeid', '=', 'sales_company.cdempl')
                ->where(function($q) use ($user) {
                    $q->where('sales_company.cdempl', $user->employeeid)
                      ->orWhere('sales_user.csupv', $user->employeeid);
                });
        }
        
        $kpiWon = (clone $kpiBase)->whereBetween('sales_prospect.stdate6', [$dateFrom ?? now()->subDays(30)->format('Y-m-d'), $dateTo ?? now()->format('Y-m-d')])->count();
        $kpiLost = (clone $kpiBase)->whereBetween('sales_prospect.stdate9', [$dateFrom ?? now()->subDays(30)->format('Y-m-d'), $dateTo ?? now()->format('Y-m-d')])->count();
        $winRate = ($kpiWon + $kpiLost) > 0 ? round(($kpiWon / ($kpiWon + $kpiLost)) * 100, 1) : 0;
        $kpiNew = (clone $kpiBase)->whereBetween('sales_prospect.cretime', [($dateFrom ?? now()->subDays(30)->format('Y-m-d')).' 00:00:00', ($dateTo ?? now()->format('Y-m-d')).' 23:59:59'])->count();
        $kpiPipe = (clone $kpiBase)->whereIn('sales_prospect.status', ['1','2','3','4','5'])
                    ->where(function($p){ $p->whereNull('sales_prospect.ffinish')->orWhere('sales_prospect.ffinish','=',0); })
                    ->count();

        return response()->json([
            'pendingTransfers' => $pendingTransfers,
            'changedCompanies' => $changedCompanies,
            'upcomingVisits' => $upcomingVisits,
            'followUps' => $followUps,
            'kpiWon' => $kpiWon,
            'winRate' => $winRate,
            'kpiNew' => $kpiNew,
            'kpiPipe' => $kpiPipe,
            'timestamp' => now()->format('H:i:s'),
        ]);
    }
}
