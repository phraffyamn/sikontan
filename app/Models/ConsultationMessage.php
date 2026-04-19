<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationMessage extends Model
{
    protected $fillable = ['session_id', 'user_id', 'message', 'sender_type', 'is_read'];

    protected $casts = ['is_read' => 'boolean'];

    public function session()
    {
        return $this->belongsTo(ConsultationSession::class, 'session_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
