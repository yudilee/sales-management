<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CalendarController extends Controller
{
    /**
     * Show the calendar view
     */
    public function index()
    {
        return view('calendar');
    }

    /**
     * Return JSON events for FullCalendar
     */
    public function events(Request $request)
    {
        $user = Auth::user();
        $start = $request->get('start');
        $end = $request->get('end');

        $events = [];

        // Scheduled visits (next visit dates from prospects)
        $scheduled = DB::table('sales_prospect')
            ->join('sales_company', 'sales_prospect.codeid', '=', 'sales_company.companyid')
            ->where('sales_prospect.isDelete', 0)
            ->whereNotNull('sales_prospect.dnxtvisit')
            ->when($start, fn($q) => $q->whereDate('sales_prospect.dnxtvisit', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('sales_prospect.dnxtvisit', '<=', $end))
            ->when($user->mlevel == 4, fn($q) => $q->where('sales_prospect.employeeid', $user->employeeid))
            ->select(
                'sales_prospect.prospectid',
                'sales_company.compname',
                'sales_prospect.dnxtvisit',
                'sales_prospect.employeeid',
                'sales_prospect.progress'
            )
            ->get();

        foreach ($scheduled as $item) {
            $events[] = [
                'id' => 'scheduled_' . $item->prospectid,
                'title' => $item->compname,
                'start' => $item->dnxtvisit,
                'url' => '/visit/show/' . $item->prospectid,
                'backgroundColor' => '#3B82F6',
                'borderColor' => '#2563EB',
                'extendedProps' => [
                    'type' => 'scheduled',
                    'salesman' => $item->employeeid,
                    'progress' => $item->progress . '%',
                ],
            ];
        }

        // Completed visits
        $completed = DB::table('sales_visit')
            ->join('sales_prospect', 'sales_visit.prospectid', '=', 'sales_prospect.prospectid')
            ->join('sales_company', 'sales_prospect.codeid', '=', 'sales_company.companyid')
            ->when($start, fn($q) => $q->whereDate('sales_visit.datevisit', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('sales_visit.datevisit', '<=', $end))
            ->when($user->mlevel == 4, fn($q) => $q->where('sales_visit.employeeid', $user->employeeid))
            ->select(
                'sales_visit.id',
                'sales_visit.prospectid',
                'sales_company.compname',
                'sales_visit.datevisit',
                'sales_visit.fprogress',
                'sales_visit.employeeid'
            )
            ->get();

        foreach ($completed as $item) {
            $events[] = [
                'id' => 'visit_' . $item->id,
                'title' => '✓ ' . $item->compname,
                'start' => $item->datevisit,
                'url' => '/visit/show/' . $item->prospectid,
                'backgroundColor' => '#10B981',
                'borderColor' => '#059669',
                'extendedProps' => [
                    'type' => 'completed',
                    'salesman' => $item->employeeid,
                    'progress' => $item->fprogress . '%',
                ],
            ];
        }

        return response()->json($events);
    }
    /**
     * Update event date (Drag and Drop)
     */
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|string',
            'start' => 'required|date',
        ]);

        $eventId = $request->input('id');
        $newDate = date('Y-m-d', strtotime($request->input('start')));

        // We only allow dragging "scheduled_" events (Prospect visits)
        if (str_starts_with($eventId, 'scheduled_')) {
            $prospectId = str_replace('scheduled_', '', $eventId);

            DB::table('sales_prospect')
                ->where('prospectid', $prospectId)
                ->update(['dnxtvisit' => $newDate]);

            return response()->json(['status' => 'success', 'message' => 'Visit rescheduled']);
        }

        return response()->json(['status' => 'error', 'message' => 'Cannot reschedule this event type'], 400);
    }

    /**
     * Generate iCal feed
     */
    public function feed($token)
    {
        $user = \App\Models\User::where('calendar_token', $token)->firstOrFail();

        // Fetch events (similar to events() but without date range limits initially, or limit to +/- 3 months)
        $start = now()->subMonths(3)->format('Y-m-d');
        $end = now()->addMonths(6)->format('Y-m-d');

        $scheduled = DB::table('sales_prospect')
            ->join('sales_company', 'sales_prospect.codeid', '=', 'sales_company.companyid')
            ->where('sales_prospect.isDelete', 0)
            ->whereNotNull('sales_prospect.dnxtvisit')
            ->whereDate('sales_prospect.dnxtvisit', '>=', $start)
            ->whereDate('sales_prospect.dnxtvisit', '<=', $end)
            ->when($user->mlevel == 4, fn($q) => $q->where('sales_prospect.employeeid', $user->employeeid))
            ->select('sales_prospect.prospectid', 'sales_company.compname', 'sales_prospect.dnxtvisit')
            ->get();

        $output = "BEGIN:VCALENDAR\r\n";
        $output .= "VERSION:2.0\r\n";
        $output .= "PRODID:-//SalesApp//NONSGML v1.0//EN\r\n";
        $output .= "CALSCALE:GREGORIAN\r\n";
        $output .= "METHOD:PUBLISH\r\n";
        $output .= "X-WR-CALNAME:Sales Visits\r\n";

        foreach ($scheduled as $event) {
            $dtStart = date('Ymd', strtotime($event->dnxtvisit));
            $dtEnd = date('Ymd', strtotime($event->dnxtvisit . ' +1 day'));
            
            $output .= "BEGIN:VEVENT\r\n";
            $output .= "UID:scheduled_" . $event->prospectid . "@salesapp\r\n";
            $output .= "DTSTART;VALUE=DATE:" . $dtStart . "\r\n";
            $output .= "DTEND;VALUE=DATE:" . $dtEnd . "\r\n";
            $output .= "SUMMARY:Visit: " . $this->escapeIcal($event->compname) . "\r\n";
            $output .= "DESCRIPTION:Scheduled sales visit\r\n";
            $output .= "END:VEVENT\r\n";
        }

        $output .= "END:VCALENDAR";

        return response($output, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="sales-visits.ics"',
        ]);
    }

    private function escapeIcal($text) {
        $text = str_replace("\\", "\\\\", $text);
        $text = str_replace(",", "\,", $text);
        $text = str_replace(";", "\;", $text);
        $text = str_replace("\n", "\\n", $text);
        return $text;
    }

    /**
     * Show the map view
     */
    public function map()
    {
        $user = Auth::user();
        $salesmen = collect();

        if ($user->mlevel > 4) {
            $salesmen = DB::table('sales_user')
                ->where('dnactive', '>=', now()->subYear()->format('Y-m-d'))
                ->select('employeeid', 'firstname', 'midname')
                ->orderBy('firstname')
                ->get();
        }

        return view('map', compact('salesmen'));
    }

    /**
     * Return JSON data for map markers (with filters)
     */
    public function mapData(Request $request)
    {
        $user = Auth::user();

        $from = $request->get('from', now()->subMonths(3)->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));
        $salesman = $request->get('salesman');

        $visits = DB::table('sales_visit')
            ->join('sales_prospect', 'sales_visit.prospectid', '=', 'sales_prospect.prospectid')
            ->join('sales_company', 'sales_prospect.codeid', '=', 'sales_company.companyid')
            ->join('sales_user', 'sales_visit.employeeid', '=', 'sales_user.employeeid')
            ->whereNotNull('sales_visit.latitude')
            ->where('sales_visit.latitude', '!=', 0)
            ->whereDate('sales_visit.datevisit', '>=', $from)
            ->whereDate('sales_visit.datevisit', '<=', $to)
            ->when($user->mlevel == 4, fn($q) => $q->where('sales_visit.employeeid', $user->employeeid))
            ->when($salesman, fn($q) => $q->where('sales_visit.employeeid', $salesman))
            ->select(
                'sales_visit.latitude as lat',
                'sales_visit.longitude as lng',
                'sales_company.compname as company',
                'sales_visit.datevisit as date',
                'sales_visit.address',
                'sales_visit.prospectid as prospect_id',
                'sales_user.firstname as salesman',
                DB::raw("'completed' as type")
            )
            ->orderBy('sales_visit.datevisit', 'DESC')
            ->limit(500)
            ->get();

        return response()->json($visits);
    }
}

