<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::orderByDesc('created_at');

        // Filter by action type
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by model type
        if ($request->filled('type')) {
            $query->where('model_type', $request->type);
        }

        // Filter by user
        if ($request->filled('user')) {
            $query->where('user_name', 'like', '%' . $request->user . '%');
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $logs = $query->paginate(50);

        // Get distinct action types and model types for filter dropdowns
        $actions = ActivityLog::distinct()->pluck('action')->filter()->sort();
        $modelTypes = ActivityLog::distinct()->pluck('model_type')->filter()->sort();

        return view('admin.activity.index', compact('logs', 'actions', 'modelTypes'));
    }
}
