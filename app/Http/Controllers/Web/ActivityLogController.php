<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ActivityLogController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of activity logs.
     */
    public function index()
    {
        $this->authorize('viewAny', ActivityLog::class);
        
        $activityLogs = ActivityLog::with('user')
            ->latest('fecha')
            ->paginate(20);

        return view('activity-logs.index', compact('activityLogs'));
    }

    /**
     * Display the specified activity log.
     */
    public function show(ActivityLog $activityLog)
    {
        $this->authorize('view', $activityLog);
        
        $modelInstance = $activityLog->getModelInstance();

        return view('activity-logs.show', compact('activityLog', 'modelInstance'));
    }

    /**
     * Filter activity logs by model
     */
    public function byModel(Request $request)
    {
        $this->authorize('viewAny', ActivityLog::class);
        
        $model = $request->query('model');
        
        $activityLogs = ActivityLog::where('model', $model)
            ->with('user')
            ->latest('fecha')
            ->paginate(20);

        return view('activity-logs.index', compact('activityLogs', 'model'));
    }

    /**
     * Filter activity logs by action
     */
    public function byAction(Request $request)
    {
        $this->authorize('viewAny', ActivityLog::class);
        
        $action = $request->query('action');
        
        $activityLogs = ActivityLog::where('action', $action)
            ->with('user')
            ->latest('fecha')
            ->paginate(20);

        return view('activity-logs.index', compact('activityLogs', 'action'));
    }

    /**
     * Filter activity logs by user
     */
    public function byUser(Request $request)
    {
        $this->authorize('viewAny', ActivityLog::class);
        
        $userId = $request->query('user_id');
        
        $activityLogs = ActivityLog::where('user_id', $userId)
            ->with('user')
            ->latest('fecha')
            ->paginate(20);

        return view('activity-logs.index', compact('activityLogs', 'userId'));
    }

    /**
     * Get activity logs as JSON (API)
     */
    public function api(Request $request)
    {
        $this->authorize('viewAny', ActivityLog::class);
        
        $query = ActivityLog::with('user');

        if ($request->has('model')) {
            $query->where('model', $request->query('model'));
        }

        if ($request->has('action')) {
            $query->where('action', $request->query('action'));
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->query('user_id'));
        }

        return response()->json(
            $query->latest('fecha')->paginate(20)
        );
    }
}





