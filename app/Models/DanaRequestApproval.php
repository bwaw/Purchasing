<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanaRequestApproval extends Model
{
    protected $fillable = ['dana_request_id', 'user_id', 'status', 'action_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
