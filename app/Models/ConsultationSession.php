<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationSession extends Model
{
    protected $fillable = [
        'user_id', 'consultant_id', 'package_id', 'topic', 'status',
        'payment_status', 'payment_token', 'payment_method',
        'duration_minutes', 'price_paid', 'started_at', 'ended_at',
        'paid_at', 'rating', 'review',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at'   => 'datetime',
        'paid_at'    => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function consultant()
    {
        return $this->belongsTo(Consultant::class);
    }

    public function package()
    {
        return $this->belongsTo(ConsultationPackage::class, 'package_id');
    }

    public function messages()
    {
        return $this->hasMany(ConsultationMessage::class, 'session_id')->orderBy('created_at');
    }

    public function getRemainingSecondsAttribute()
    {
        if (!$this->started_at || $this->status !== 'active') {
            return 0;
        }
        $endTime = $this->started_at->addMinutes($this->duration_minutes);
        return max(0, now()->diffInSeconds($endTime, false));
    }
}
