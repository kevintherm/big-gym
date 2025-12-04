<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Event extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime'
        ];
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'event_users')->withTimestamps();
    }

    public function eventUsers()
    {
        return $this->hasMany(EventUser::class);
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function (Event $event) {
            $event->slug = Str::slug($event->name . '-' . $event->start_at->year);
        });
        static::updating(function (Event $event) {
            $event->slug = Str::slug($event->name . '-' . $event->start_at->year);
        });
    }
}
