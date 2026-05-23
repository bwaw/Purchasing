<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanaRequestItem extends Model
{
    protected $fillable = ['dana_request_id', 'item_name', 'quantity', 'unit', 'price', 'total'];
}
