<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Session extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'phone_number',
        'access_token',
        'status',
        'qr_code'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($session) {
            if (!$session->session_id) {
                $session->session_id = 'session_' . Str::random(7);
            }
            if (!$session->access_token) {
                $session->access_token = 'tk_' . Str::random(10);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messageLogs()
    {
        return $this->hasMany(MessageLog::class);
    }
}
