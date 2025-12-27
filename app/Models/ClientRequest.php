<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientRequest extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'message', 'request_type', 'status'];

    protected $casts = [
        'status' => 'string',
    ];
}
