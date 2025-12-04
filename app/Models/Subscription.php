<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use SoftDeletes;

    public const MEMBER_VISIT = 'visit';

    public const MEMBER_STUDENT = 'student';

    public const MEMBER_REGULAR = 'regular';

    protected $fillable = [
        'user_id', 'membership', 'start_at', 'expired_at',
    ];

    protected function casts() {
        return [
            'start_at' => 'datetime',
            'expired_at' => 'datetime'
        ];
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function getPlan($plan)
    {
        return match ($plan) {
            Subscription::MEMBER_VISIT => [
                'name' => 'Visit',
                'price' => 35000,
                'duration' => '1 Hari',
                'description' => 'Akses gym seharian penuh.',
            ],
            Subscription::MEMBER_STUDENT => [
                'name' => 'Pelajar',
                'price' => 150000,
                'duration' => '1 Bulan',
                'description' => 'Membership khusus pelajar (9AM - 5PM).',
            ],
            Subscription::MEMBER_REGULAR => [
                'name' => 'Reguler',
                'price' => 180000,
                'duration' => '1 Bulan',
                'description' => 'Akses full time untuk umum.',
            ],
            default => []
        };
    }

    public static function getPlans(): array
    {
        return [
            self::MEMBER_VISIT => self::getPlan(self::MEMBER_VISIT),
            self::MEMBER_STUDENT => self::getPlan(self::MEMBER_STUDENT),
            self::MEMBER_REGULAR => self::getPlan(self::MEMBER_REGULAR),
        ];
    }

    /**
     * Create subscription after successful payment
     * 
     * @param Order $order
     * @return Subscription
     */
    public static function createSubscription(Order $order): Subscription
    {
        $plan = $order->payload['plan'];

        $expiredAt = match ($plan) {
            Subscription::MEMBER_VISIT => now()->addDay(),
            default => now()->addMonth(),
        };

        return Subscription::create([
            'user_id' => $order->user_id,
            'membership' => $plan,
            'start_at' => now(),
            'expired_at' => $expiredAt,
        ]);
    }
}
