<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckOverdueVisits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sales:check-overdue-visits';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for overdue visits and notify salesmen';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = \Carbon\Carbon::now()->format('Y-m-d');
        
        $overdueProspects = \Illuminate\Support\Facades\DB::table('sales_prospect')
            ->join('sales_company', 'sales_company.companyid', '=', 'sales_prospect.codeid')
            ->join('sales_user', 'sales_user.employeeid', '=', 'sales_company.cdempl') // Join to get user
            ->whereDate('sales_prospect.dnxtvisit', '<', $today)
            ->where(function($query) {
                 $query->whereNull('sales_prospect.ffinish')
                       ->orWhere('sales_prospect.ffinish', 0);
            })
            ->where('sales_prospect.isDelete', 0) // Ensure not deleted
            ->select('sales_prospect.*', 'sales_company.compname', 'sales_user.id as user_id', 'sales_user.employeeid')
            ->get();

        $count = 0;

        foreach ($overdueProspects as $prospect) {
            $user = \App\Models\User::find($prospect->user_id);

            if ($user) {
                // Check if already notified today for this prospect
                $alreadyNotified = $user->notifications()
                    ->where('type', \App\Notifications\OverdueVisitNotification::class)
                    ->where('data->prospect_id', $prospect->prospectid)
                    ->whereDate('created_at', $today)
                    ->exists();

                if (!$alreadyNotified) {
                    $visitData = [
                        'prospect_id' => $prospect->prospectid,
                        'company_name' => $prospect->compname,
                        'visit_date' => $prospect->dnxtvisit,
                    ];

                    $user->notify(new \App\Notifications\OverdueVisitNotification($visitData));
                    $count++;
                }
            }
        }

        $this->info("Sent {$count} overdue visit notifications.");
    }
}
