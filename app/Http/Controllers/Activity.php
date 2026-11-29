<?php

namespace App\Http\Controllers;

use App\Models\User;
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
                'error' => $this->errorMessage($e)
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
    public function userActivities(Request $request, $userId)
{
    // Get user info (fail if not found)
    $user = DB::table('users')->where('id', $userId)->first();

    if (!$user) {
        abort(404, 'User not found.');
    }

    // Get search query
    $search = $request->get('search');
    
    // Build query with search
    $query = DB::table('activities')
        ->where('user_id', $userId);
    
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('action', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('type', 'like', "%{$search}%");
        });
    }
    
    $activities = $query->orderBy('created_at', 'desc')->paginate(20);
    
    // Add row numbers
    $activities->getCollection()->transform(function ($activity, $key) use ($activities) {
        $activity->row_number = ($activities->currentPage() - 1) * $activities->perPage() + $key + 1;
        return $activity;
    });

    return view('UserUpdate.user-activities', compact('user', 'activities', 'search'));
}

public function getUserActivitiesJson(Request $request, $userId)
{
    $search = $request->get('search');
    
    // Build query with search
    $query = DB::table('activities')
        ->where('user_id', $userId);
    
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('action', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('type', 'like', "%{$search}%");
        });
    }
    
    $activities = $query->orderBy('created_at', 'desc')->paginate(20);
    
    // Add row numbers
    $activitiesWithNumbers = $activities->getCollection()->map(function ($activity, $key) use ($activities) {
        $activity->row_number = ($activities->currentPage() - 1) * $activities->perPage() + $key + 1;
        return $activity;
    });

    return response()->json([
        'activities' => $activitiesWithNumbers,
        'pagination' => [
            'current_page' => $activities->currentPage(),
            'last_page' => $activities->lastPage(),
            'per_page' => $activities->perPage(),
            'total' => $activities->total(),
            'has_more' => $activities->hasMorePages()
        ]
    ]);
}
}
