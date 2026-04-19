<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RabCalculation extends Model
{
    protected $fillable = ['session_key', 'input_data', 'result_data'];

    protected $casts = [
        'input_data' => 'array',
        'result_data' => 'array',
    ];
}
