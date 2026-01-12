<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientRequest extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'message', 'request_type', 'status', 'order_details'];

    protected $casts = [
        'status' => 'string',
        'order_details' => 'json',
    ];
}
