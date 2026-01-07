<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        return ActivityLog::with('user')
            ->when($request->user_id, fn ($q) =>
                $q->where('user_id', $request->user_id)
            )
            ->when($request->activity_type, fn ($q) =>
                $q->where('activity_type', $request->activity_type)
            )
            ->when($request->status, fn ($q) =>
                $q->where('status', $request->status)
            )
            ->latest('created_at')
            ->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'activity_type' => 'required|string|max:50',
            'activity' => 'required|string|max:100',
            'description' => 'nullable|string',
            'details' => 'nullable|array',
            'status' => 'nullable|in:success,failed,warning,info',
            'severity' => 'nullable|in:low,medium,high,critical',
            'metadata' => 'nullable|array',
        ]);

        return ActivityLog::log($data);
    }

    public function show(ActivityLog $activityLog)
    {
        return $activityLog->load('user');
    }

    public function destroy(ActivityLog $activityLog)
    {
        $activityLog->delete();
        return response()->noContent();
    }
}