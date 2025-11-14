<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'to',
        'type',
        'content',
        'status'
    ];

    public function session()
    {
        return $this->belongsTo(Session::class);
    }
}
