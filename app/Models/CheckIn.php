<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckIn extends Model
{
    protected $fillable = [
        'user_id',
        'date'
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if user has already checked in today
     */
    public static function hasCheckedInToday(int $userId): bool
    {
        return self::where('user_id', $userId)
            ->whereDate('date', today())
            ->exists();
    }

    /**
     * Get user's check-in streak
     */
    public static function getStreak(int $userId): int
    {
        $checkIns = self::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->pluck('date')
            ->toArray();

        if (empty($checkIns)) {
            return 0;
        }

        $streak = 0;
        $currentDate = today();
        
        foreach ($checkIns as $checkInDate) {
            if ($checkInDate->equalTo($currentDate)) {
                $streak++;
                $currentDate = $currentDate->subDay();
            } else {
                break;
            }
        }

        return $streak;
    }

    /**
     * Get total check-ins this month
     */
    public static function getMonthlyCount(int $userId): int
    {
        return self::where('user_id', $userId)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->count();
    }
}
