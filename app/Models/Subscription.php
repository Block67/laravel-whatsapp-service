<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan',
        'max_sessions',
        'messages_per_day',
        'is_active',
        'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function getPlanLimits($plan)
    {
        return match ($plan) {
            'basic' => ['max_sessions' => 1, 'messages_per_day' => 500],
            'pro' => ['max_sessions' => 5, 'messages_per_day' => 5000],
            'entreprise' => ['max_sessions' => 20, 'messages_per_day' => 50000],
            default => ['max_sessions' => 1, 'messages_per_day' => 100],
        };
    }
}
