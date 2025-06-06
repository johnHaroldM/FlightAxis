<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Activity extends Controller
{
     // API: Get recent activities for current user
    public function getRecentActivity()
    {
        try {
            // Get recent activities for the current user
            $activities = DB::table('activities')
                ->where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($activity) {
                    return [
                        'id' => $activity->id,
                        'type' => $activity->type,
                        'action' => $activity->action,
                        'title' => $this->getActivityTitle($activity),
                        'description' => $activity->description,
                        'created_at' => $activity->created_at
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $activities,
                'message' => 'Recent activity retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve recent activity',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function getActivityTitle($activity)
    {
        switch ($activity->type) {
            case 'task':
                return 'Task Activity';
            case 'invoice':
                return 'Invoice Activity';
            default:
                return 'Activity';
        }
    }
}
