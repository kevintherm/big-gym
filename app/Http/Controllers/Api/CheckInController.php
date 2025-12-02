<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function store(Request $request)
    {
        $user = auth()->user();
        
        if ($user->hasCheckedInToday()) {
            return response()->json([
                'success' => false,
                'message' => 'Already checked in today'
            ], 400);
        }

        CheckIn::create([
            'user_id' => $user->id,
            'date' => today(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Check-in successful',
            'data' => [
                'streak' => $user->getCheckInStreak(),
                'monthly_count' => $user->getMonthlyCheckIns()
            ]
        ]);
    }

    public function status(Request $request)
    {
        $user = auth()->user();
        
        return response()->json([
            'has_checked_in' => $user->hasCheckedInToday(),
            'streak' => $user->getCheckInStreak(),
            'monthly_count' => $user->getMonthlyCheckIns()
        ]);
    }
}