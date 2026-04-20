<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = ['message', 'sender_id'];

    public function users()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}