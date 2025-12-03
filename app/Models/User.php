<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, TwoFactorAuthenticatable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'password',
        'birthday',
        'address',
        'gender',
    ];

    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birthday' => 'datetime',
        ];
    }

    public const ROLE_ADMIN = '_ADMIN_';

    public const ROLE_PUBLIC = '_PUBLIC_';

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function readableRole()
    {
        return ucfirst(strtolower(str_replace('_', '', $this->role)));
    }

    public function isAdmin()
    {
        return $this->role == self::ROLE_ADMIN;
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscriptions()
    {
        return $this->subscriptions()
            ->where('start_at', '<=', now())
            ->where('expired_at', '>=', now())
            ->get();
    }

    public function hasActiveSubscription(): bool
    {
        return $this->subscriptions()
            ->where('start_at', '<=', now())
            ->where('expired_at', '>=', now())
            ->exists();
    }

    public function checkIns()
    {
        return $this->hasMany(CheckIn::class);
    }

    public function scopeMembers(Builder $query)
    {
        return $query->where('role', User::ROLE_PUBLIC);
    }

    public function scopeActiveSubscriptions(Builder $query)
    {
        return $query->with('subscriptions')->whereHas('subscriptions', function(Builder $q) {
            return $q->where('start_at', '<=', now())->where('expired_at', '>=', now());
        });
    }

    public function hasCheckedInToday(): bool
    {
        return CheckIn::hasCheckedInToday($this->id);
    }

    public function getCheckInStreak(): int
    {
        return CheckIn::getStreak($this->id);
    }

    public function getMonthlyCheckIns(): int
    {
        return CheckIn::getMonthlyCount($this->id);
    }

    public function events()
    {
        return $this->belongsToMany(Event::class, 'event_users')->withTimestamps();
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
