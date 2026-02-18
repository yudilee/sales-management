<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Transfer;

class TransferController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = DB::table('sales_transfer')
            ->join('sales_company', 'sales_company.companyid', '=', 'sales_transfer.companyid')
            ->select('sales_transfer.*', 'sales_company.compname')
            ->where('sales_transfer.fstatus', 0);

        if ($user->mlevel == 7) {
            $query->where('sales_transfer.id_brc', $user->id_brc)
                  ->where('sales_transfer.id_brc_requester', $user->id_brc);
        } elseif ($user->mlevel == 8) {
            $query->where('sales_transfer.mlevel', 7)
                  ->where('sales_transfer.id_brc', '!=', 'sales_transfer.id_brc_requester')
                  ->where(function($p) use ($user) {
                      return $p->whereNull('sales_transfer.dapprove1')
                               ->orWhere(function($q) use ($user) {
                                   return $q->whereNotNull('sales_transfer.dapprove1')
                                           ->where('sales_transfer.approval1', '!=', $user->employeeid)
                                           ->where('sales_transfer.fstatus', 0);
                               });
                  });
        } elseif ($user->mlevel == 9) {
            // Admin sees all
        } else {
             // Other roles (e.g. Sales) generally shouldn't see this based on current stats logic,
             // but if they access it, they get an empty list or we can abort.
             // Staying consistent with stats() which only counts for mlevel >= 7
             if ($user->mlevel < 7) {
                 abort(403, 'Unauthorized');
             }
        }

        $transfers = $query->orderBy('sales_transfer.id', 'desc')->paginate(20);

        return view('transfer.index', compact('transfers'));
    }
}
