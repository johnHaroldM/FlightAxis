<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Announcement extends Controller
{
 public function getAnnouncements()
    {
        try {
            // Assuming you have an announcements table
            $announcements = DB::table('announcements')
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $announcements,
                'message' => 'Announcements retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve announcements',
                'error' => $this->errorMessage($e)
            ], 500);
        }
    }
}
