<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'status', 'admin_reply', 'replied_at'];

    protected $casts = [
        'replied_at' => 'datetime',
    ];
}
