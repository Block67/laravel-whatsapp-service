<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'api_key'];

    protected $hidden = ['password'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (!$user->api_key) {
                $user->api_key = 'wa_' . Str::random(15);
            }
        });
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }
}
